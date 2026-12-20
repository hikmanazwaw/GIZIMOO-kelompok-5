<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGrowthRecordRequest;
use App\Http\Requests\UpdateGrowthRecordRequest;
use App\Models\Balita;
use App\Models\GrowthRecord;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class GrowthRecordController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(GrowthRecord::class, 'growth_record', ['except' => ['index', 'show']]);
    }

    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $status = $request->string('status')->toString();
        $filters = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);
        $startDate = $filters['start_date'] ?? '';
        $endDate = $filters['end_date'] ?? '';
        $statuses = GrowthRecord::STATUS_OPTIONS;
        $user = $request->user();

        if ($user !== null) {
            $this->authorize('viewAny', GrowthRecord::class);
        }

        $growthRecords = GrowthRecord::query()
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
                        })->orWhereDate('tanggal_pemeriksaan', $search);
                    } else {
                        $query->whereDate('tanggal_pemeriksaan', $search);
                    }
                });
            })
            ->when(in_array($status, $statuses, true), function (Builder $query) use ($status): void {
                $query->where('status_gizi', $status);
            })
            ->when($startDate !== '', fn (Builder $query) => $query->whereDate('tanggal_pemeriksaan', '>=', $startDate))
            ->when($endDate !== '', fn (Builder $query) => $query->whereDate('tanggal_pemeriksaan', '<=', $endDate))
            ->latest('tanggal_pemeriksaan')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('growth_records.index', compact('growthRecords', 'search', 'status', 'statuses', 'startDate', 'endDate'));
    }

    public function create(Request $request): View
    {
        $balitas = $this->visibleBalitas($request)->orderBy('nama_anak')->get();
        $selectedBalitaId = $request->integer('balita_id') ?: null;
        $growthRecord = null;

        return view('growth_records.create', compact('balitas', 'selectedBalitaId', 'growthRecord'));
    }

    public function store(StoreGrowthRecordRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $balita = Balita::query()->findOrFail($data['balita_id']);
        $this->authorize('create', [GrowthRecord::class, $balita]);
        $growthRecord = GrowthRecord::create($data);

        return redirect()
            ->route('growth-records.show', $growthRecord)
            ->with('success', 'Catatan gizi berhasil ditambahkan.');
    }

    public function show(Request $request, GrowthRecord $growthRecord): View
    {
        $growthRecord->load('balita');

        if ($request->user() === null) {
            abort_unless($growthRecord->balita?->is_public, 404);
        } else {
            $this->authorize('view', $growthRecord);
        }

        return view('growth_records.show', compact('growthRecord'));
    }

    public function edit(GrowthRecord $growthRecord): View
    {
        $balitas = Balita::query()
            ->where('posyandu_id', $growthRecord->balita?->posyandu_id)
            ->orderBy('nama_anak')
            ->get();
        $selectedBalitaId = $growthRecord->balita_id;

        return view('growth_records.edit', compact('growthRecord', 'balitas', 'selectedBalitaId'));
    }

    public function update(UpdateGrowthRecordRequest $request, GrowthRecord $growthRecord): RedirectResponse
    {
        $data = $request->validated();
        $balita = Balita::query()->findOrFail($data['balita_id']);
        $this->authorize('create', [GrowthRecord::class, $balita]);

        if (! $growthRecord->update($data)) {
            return back()
                ->withInput()
                ->with('error', 'Catatan gizi gagal diperbarui. Silakan coba kembali.');
        }

        return redirect()
            ->route('growth-records.show', $growthRecord)
            ->with('success', 'Catatan gizi berhasil diperbarui.');
    }

    public function destroy(GrowthRecord $growthRecord): RedirectResponse
    {
        if (! $growthRecord->delete()) {
            return redirect()
                ->route('growth-records.index')
                ->with('error', 'Catatan gizi gagal dihapus. Silakan coba kembali.');
        }

        return redirect()
            ->route('growth-records.index')
            ->with('success', 'Catatan gizi berhasil dihapus.');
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
}
