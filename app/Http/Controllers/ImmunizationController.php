<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreImmunizationRequest;
use App\Http\Requests\UpdateImmunizationRequest;
use App\Models\Balita;
use App\Models\Immunization;
use App\Models\ImmunizationSchedule;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ImmunizationController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Immunization::class, 'immunization', ['except' => ['index', 'show']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $status = $request->string('status')->toString();
        $jenis = $request->string('jenis_imunisasi')->trim()->toString();
        $sort = $request->string('sort')->toString();
        $user = $request->user();

        if ($user !== null) {
            $this->authorize('viewAny', Immunization::class);
        }

        $immunizations = Immunization::query()
            ->with('balita')
            ->whereHas('balita', function (Builder $query) use ($user): void {
                if ($user === null) {
                    $query->where('is_public', true);
                } elseif ($user->isKader()) {
                    $query->where('posyandu_id', $user->posyandu_id);

                    if ($user->posyandu_id === null) {
                        $query->whereRaw('1 = 0');
                    }
                } elseif ($user->isKeluarga()) {
                    $query->whereHas(
                        'familyUsers',
                        fn (Builder $familyQuery) => $familyQuery->whereKey($user->getKey()),
                    );
                }
            })
            ->when($search !== '', function (Builder $query) use ($search, $user): void {
                $query->where(function (Builder $query) use ($search, $user): void {
                    if ($user !== null) {
                        $query->whereHas('balita', function (Builder $balitaQuery) use ($search): void {
                            $balitaQuery->where('nama_anak', 'like', '%'.$search.'%')
                                ->orWhere('nik_anak', 'like', '%'.$search.'%');
                        });
                    }

                    $query->orWhere('nama_imunisasi', 'like', '%'.$search.'%')
                        ->orWhereDate('tanggal_pemberian', $search);
                });
            })
            ->when(in_array($status, ['Sudah Diberikan', 'Terjadwal', 'Terlambat'], true), function (Builder $query) use ($status): void {
                $query->where('status', $status);
            })
            ->when($jenis !== '', function (Builder $query) use ($jenis): void {
                $query->where('jenis_imunisasi', $jenis);
            })
            ->when($sort === 'jadwal', function (Builder $query): void {
                $query->orderBy('tanggal_imunisasi_berikutnya')->orderByDesc('id');
            }, function (Builder $query): void {
                $query->latest('tanggal_pemberian')->latest('id');
            })
            ->paginate(10)
            ->withQueryString();

        $jenisOptions = Immunization::query()
            ->whereHas('balita', function (Builder $query) use ($user): void {
                if ($user === null) {
                    $query->where('is_public', true);
                } elseif ($user->isKader()) {
                    $query->where('posyandu_id', $user->posyandu_id);

                    if ($user->posyandu_id === null) {
                        $query->whereRaw('1 = 0');
                    }
                } elseif ($user->isKeluarga()) {
                    $query->whereHas(
                        'familyUsers',
                        fn (Builder $familyQuery) => $familyQuery->whereKey($user->getKey()),
                    );
                }
            })
            ->select('jenis_imunisasi')
            ->distinct()
            ->orderBy('jenis_imunisasi')
            ->pluck('jenis_imunisasi');

        return view('immunizations.index', compact(
            'immunizations',
            'search',
            'status',
            'jenis',
            'sort',
            'jenisOptions',
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        $balitas = $this->visibleBalitas($request)->orderBy('nama_anak')->get();
        $selectedBalitaId = $request->integer('balita_id') ?: null;
        $selectedScheduleId = $request->integer('immunization_schedule_id') ?: null;
        $schedules = ImmunizationSchedule::query()
            ->where('is_active', true)
            ->whereHas('immunizationType', fn (Builder $query) => $query->where('category', 'balita'))
            ->with('immunizationType')
            ->orderBy('sort_order')
            ->get();
        $selectedSchedule = $schedules->firstWhere('id', $selectedScheduleId);
        $selectedBalita = $balitas->firstWhere('id', $selectedBalitaId);
        $suggestedScheduleDate = $selectedSchedule !== null && $selectedBalita !== null
            ? $this->scheduleDate($selectedBalita, $selectedSchedule)
            : null;

        return view('immunizations.create', compact(
            'balitas',
            'selectedBalitaId',
            'selectedScheduleId',
            'schedules',
            'suggestedScheduleDate',
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreImmunizationRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $balita = Balita::query()->findOrFail($data['balita_id']);
        $this->authorize('create', [Immunization::class, $balita]);
        $data = $this->applyScheduleAttributes($data);
        $immunization = Immunization::create($data);

        return redirect()
            ->route('immunizations.show', $immunization)
            ->with('success', 'Riwayat imunisasi berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Immunization $immunization): View
    {
        $immunization->load('balita');

        if ($request->user() === null) {
            abort_unless($immunization->balita?->is_public, 404);
        } else {
            $this->authorize('view', $immunization);
        }

        return view('immunizations.show', compact('immunization'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Immunization $immunization): View
    {
        $balitas = $this->visibleBalitas($request)->orderBy('nama_anak')->get();
        $selectedBalitaId = $immunization->balita_id;
        $selectedScheduleId = $immunization->immunization_schedule_id;
        $schedules = ImmunizationSchedule::query()
            ->where(function (Builder $query) use ($selectedScheduleId): void {
                $query->where('is_active', true)
                    ->when($selectedScheduleId !== null, fn (Builder $scheduleQuery) => $scheduleQuery->orWhereKey($selectedScheduleId));
            })
            ->whereHas('immunizationType', fn (Builder $query) => $query->where('category', 'balita'))
            ->with('immunizationType')
            ->orderBy('sort_order')
            ->get();
        $immunization->load('balita');
        $suggestedScheduleDate = null;

        return view('immunizations.edit', compact(
            'immunization',
            'balitas',
            'selectedBalitaId',
            'selectedScheduleId',
            'schedules',
            'suggestedScheduleDate',
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateImmunizationRequest $request, Immunization $immunization): RedirectResponse
    {
        $data = $request->validated();
        $balita = Balita::query()->findOrFail($data['balita_id']);
        $this->authorize('create', [Immunization::class, $balita]);
        $data = $this->applyScheduleAttributes($data);

        if (! $immunization->update($data)) {
            return back()
                ->withInput()
                ->with('error', 'Riwayat imunisasi gagal diperbarui. Silakan coba kembali.');
        }

        return redirect()
            ->route('immunizations.show', $immunization)
            ->with('success', 'Riwayat imunisasi berhasil diperbarui.');
    }

    public function markGiven(Immunization $immunization): RedirectResponse
    {
        $this->authorize('update', $immunization);

        if ($immunization->status === 'Sudah Diberikan' || $immunization->tanggal_pemberian !== null) {
            return redirect()
                ->route('reminders.index', ['tab' => 'balita'])
                ->with('error', 'Riwayat imunisasi ini sudah ditandai diberikan.');
        }

        if ($immunization->tanggal_jadwal === null && $immunization->tanggal_imunisasi_berikutnya === null) {
            return redirect()
                ->route('reminders.index', ['tab' => 'balita'])
                ->with('error', 'Jadwal imunisasi belum memiliki tanggal pelaksanaan.');
        }

        $immunization->loadMissing('balita');
        $attributes = [
            'tanggal_pemberian' => today()->toDateString(),
            'status' => 'Sudah Diberikan',
        ];

        if ($immunization->usia_pemberian === null && $immunization->balita !== null) {
            $age = $immunization->balita->tanggal_lahir->diff(today());
            $attributes['usia_pemberian'] = sprintf('%d bulan', ($age->y * 12) + $age->m);
        }

        $immunization->update($attributes);

        return redirect()
            ->route('reminders.index', ['tab' => 'balita'])
            ->with('success', 'Imunisasi balita ditandai sudah diberikan.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Immunization $immunization): RedirectResponse
    {
        if (! $immunization->delete()) {
            return redirect()
                ->route('immunizations.index')
                ->with('error', 'Riwayat imunisasi gagal dihapus. Silakan coba kembali.');
        }

        return redirect()
            ->route('immunizations.index')
            ->with('success', 'Riwayat imunisasi berhasil dihapus.');
    }

    private function visibleBalitas(Request $request): Builder
    {
        $user = $request->user();

        return Balita::query()
            ->when($user === null, fn (Builder $query) => $query->where('is_public', true))
            ->when($user?->isKader(), fn (Builder $query) => $query->where('posyandu_id', $user->posyandu_id))
            ->when($user?->isKader() && $user->posyandu_id === null, fn (Builder $query) => $query->whereRaw('1 = 0'))
            ->when($user?->isKeluarga(), fn (Builder $query) => $query->whereHas(
                'familyUsers',
                fn (Builder $familyQuery) => $familyQuery->whereKey($user->getKey()),
            ));
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function applyScheduleAttributes(array $data): array
    {
        if (empty($data['immunization_schedule_id'])) {
            return $data;
        }

        $schedule = ImmunizationSchedule::query()
            ->with('immunizationType')
            ->findOrFail($data['immunization_schedule_id']);
        $data['nama_imunisasi'] = $schedule->record_name;
        $data['jenis_imunisasi'] = $schedule->record_type;
        $data['dosis'] = $schedule->dose;

        return $data;
    }

    private function scheduleDate(Balita $balita, ImmunizationSchedule $schedule): Carbon
    {
        $date = $balita->tanggal_lahir->copy();

        return match ($schedule->age_unit) {
            'jam' => $date->addHours($schedule->age_value),
            'hari' => $date->addDays($schedule->age_value),
            'minggu' => $date->addWeeks($schedule->age_value),
            'bulan' => $date->addMonthsNoOverflow($schedule->age_value),
            'tahun' => $date->addYearsNoOverflow($schedule->age_value),
        };
    }
}
