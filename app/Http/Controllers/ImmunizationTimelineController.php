<?php

namespace App\Http\Controllers;

use App\Models\Balita;
use App\Models\Bidan;
use App\Models\IbuHamil;
use App\Models\IbuImmunization;
use App\Models\Immunization;
use App\Models\ImmunizationSchedule;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ImmunizationTimelineController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        if ($user !== null) {
            $this->authorize('viewAny', Immunization::class);
        }

        $filters = $request->validate([
            'tab' => ['nullable', 'in:balita,ibu'],
            'search' => ['nullable', 'string', 'max:100'],
            'sort' => ['nullable', 'in:nama,tanggal'],
        ]);
        $tab = $filters['tab'] ?? 'balita';
        $search = trim($filters['search'] ?? '');
        $sort = $filters['sort'] ?? 'nama';

        $balitaScope = function (Builder $query) use ($user): void {
            if ($user === null) {
                $query->where('is_public', true);
            } elseif ($user->isKader()) {
                $query->where('posyandu_id', $user->posyandu_id ?: -1);
            } elseif ($user->isKeluarga()) {
                $query->whereHas('familyUsers', fn (Builder $familyQuery) => $familyQuery->whereKey($user->getKey()));
            }
        };
        $ibuScope = function (Builder $query) use ($user): void {
            if ($user === null) {
                $query->where('is_public', true);
            } elseif ($user->isKader()) {
                $query->where('posyandu_id', $user->posyandu_id ?: -1);
            } elseif ($user->isKeluarga()) {
                $query->whereHas('familyUsers', fn (Builder $familyQuery) => $familyQuery->whereKey($user->getKey()));
            }
        };

        $childRecords = Immunization::query()->whereHas('balita', $balitaScope);
        $motherRecords = IbuImmunization::query()->whereHas('ibuHamil', $ibuScope);
        $balitaProfiles = Balita::query()
            ->where($balitaScope)
            ->when($search !== '', fn (Builder $query) => $query->where('nama_anak', 'like', '%'.$search.'%'))
            ->withCount([
                'immunizations',
                'immunizations as completed_immunizations_count' => fn (Builder $query) => $query->where('status', 'Sudah Diberikan'),
                'immunizations as overdue_immunizations_count' => fn (Builder $query) => $query
                    ->where('status', '!=', 'Sudah Diberikan')
                    ->where(function (Builder $query): void {
                        $query->where('status', 'Terlambat')
                            ->orWhere(function (Builder $dateQuery): void {
                                $dateQuery->whereDate('tanggal_jadwal', '<', today())
                                    ->orWhereDate('tanggal_imunisasi_berikutnya', '<', today());
                            });
                    }),
            ])
            ->when($sort === 'tanggal', fn (Builder $query) => $query
                ->orderByDesc(Balita::query()->selectRaw('MAX(tanggal_jadwal)')
                    ->from('immunizations')
                    ->whereColumn('immunizations.balita_id', 'balitas.id')))
            ->when($sort === 'nama', fn (Builder $query) => $query->orderBy('nama_anak'))
            ->paginate(10)
            ->withQueryString();
        $ibuProfiles = IbuHamil::query()
            ->where($ibuScope)
            ->when($search !== '', fn (Builder $query) => $query->where('nama_ibu', 'like', '%'.$search.'%'))
            ->withCount([
                'immunizations',
                'immunizations as completed_immunizations_count' => fn (Builder $query) => $query->where('status', 'Sudah Diberikan'),
                'immunizations as overdue_immunizations_count' => fn (Builder $query) => $query
                    ->where('status', '!=', 'Sudah Diberikan')
                    ->where(function (Builder $query): void {
                        $query->where('status', 'Terlambat')
                            ->orWhere(function (Builder $dateQuery): void {
                                $dateQuery->whereDate('tanggal_jadwal', '<', today())
                                    ->orWhereDate('tanggal_imunisasi_berikutnya', '<', today());
                            });
                    }),
            ])
            ->when($sort === 'tanggal', fn (Builder $query) => $query
                ->orderByDesc(IbuHamil::query()->selectRaw('MAX(tanggal_jadwal)')
                    ->from('ibu_immunizations')
                    ->whereColumn('ibu_immunizations.ibu_hamil_id', 'ibu_hamils.id')))
            ->when($sort === 'nama', fn (Builder $query) => $query->orderBy('nama_ibu'))
            ->paginate(10)
            ->withQueryString();
        $statistics = [
            'child_records' => (clone $childRecords)->count(),
            'mother_records' => (clone $motherRecords)->count(),
            'upcoming' => (clone $childRecords)
                ->where('status', 'Terjadwal')
                ->where(fn (Builder $query) => $query
                    ->whereDate('tanggal_jadwal', '>=', today())
                    ->orWhereDate('tanggal_imunisasi_berikutnya', '>=', today()))
                ->count()
                + (clone $motherRecords)
                    ->where('status', 'Terjadwal')
                    ->where(fn (Builder $query) => $query
                        ->whereDate('tanggal_jadwal', '>=', today())
                        ->orWhereDate('tanggal_imunisasi_berikutnya', '>=', today()))
                    ->count(),
            'completed' => (clone $childRecords)->where('status', 'Sudah Diberikan')->count()
                + (clone $motherRecords)->where('status', 'Sudah Diberikan')->count(),
            'follow_up' => (clone $childRecords)
                ->where(fn (Builder $query) => $query
                    ->where('status', 'Terlambat')
                    ->orWhere(fn (Builder $dateQuery) => $dateQuery
                        ->where('status', 'Terjadwal')
                        ->where(function (Builder $dateQuery) {
                            $dateQuery->whereDate('tanggal_jadwal', '<', today())
                                ->orWhereDate('tanggal_imunisasi_berikutnya', '<', today());
                        })))
                ->count()
                + (clone $motherRecords)
                    ->where(fn (Builder $query) => $query
                        ->where('status', 'Terlambat')
                        ->orWhere(fn (Builder $dateQuery) => $dateQuery
                            ->where('status', 'Terjadwal')
                            ->where(function (Builder $dateQuery) {
                                $dateQuery->whereDate('tanggal_jadwal', '<', today())
                                    ->orWhereDate('tanggal_imunisasi_berikutnya', '<', today());
                            })))
                    ->count(),
        ];

        return view('immunization_timelines.index', compact(
            'statistics',
            'tab',
            'search',
            'sort',
            'balitaProfiles',
            'ibuProfiles',
        ));
    }

    public function child(Request $request, Balita $balita): View
    {
        if ($request->user() === null) {
            abort_unless($balita->is_public, 404);
        } else {
            $this->authorize('view', $balita);
        }

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:Jadwal Akan Datang,Belum Diberikan,Sudah Diberikan,Terlewat,Perlu Tindak Lanjut,Perlu Verifikasi Riwayat,Belum Dijadwalkan'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);
        $search = trim($filters['search'] ?? '');
        $statusFilter = $filters['status'] ?? '';
        $from = isset($filters['from']) ? Carbon::parse($filters['from']) : null;
        $to = isset($filters['to']) ? Carbon::parse($filters['to']) : null;
        $balita->load([
            'posyandu',
            'immunizations' => fn (HasMany $query) => $query
                ->with('immunizationSchedule')
                ->latest('tanggal_pemberian')
                ->latest('id'),
        ]);
        $schedules = ImmunizationSchedule::query()
            ->where('is_active', true)
            ->whereHas('immunizationType', fn (Builder $query) => $query->where('category', 'balita'))
            ->where(function (Builder $query) use ($balita): void {
                $query->where('region', 'Nasional');

                if ($balita->posyandu?->code !== null) {
                    $query->orWhere('region', $balita->posyandu->code);
                }
            })
            ->with('immunizationType')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(function (ImmunizationSchedule $schedule) use ($balita): object {
                $record = $balita->immunizations->first(
                    fn (Immunization $immunization): bool => (int) $immunization->immunization_schedule_id === $schedule->id
                        || (
                            mb_strtolower(trim($immunization->nama_imunisasi)) === mb_strtolower(trim($schedule->record_name))
                            && ($immunization->dosis === null || (string) $immunization->dosis === $schedule->dose)
                        ),
                );
                $targetDate = $this->targetDate($balita, $schedule);
                $scheduledDate = $record?->tanggal_jadwal ?? $record?->tanggal_imunisasi_berikutnya;

                if ($record === null) {
                    $status = $targetDate->lt(today()) ? 'Perlu Verifikasi Riwayat' : 'Jadwal Akan Datang';
                } elseif ($record->status === 'Sudah Diberikan' || $record->tanggal_pemberian !== null) {
                    $status = 'Sudah Diberikan';
                } elseif ($record->status === 'Terlambat' || ($scheduledDate !== null && $scheduledDate->lt(today()))) {
                    $status = 'Terlewat';
                } elseif ($scheduledDate !== null) {
                    $status = 'Jadwal Akan Datang';
                } else {
                    $status = 'Belum Dijadwalkan';
                }

                return (object) [
                    'schedule' => $schedule,
                    'record' => $record,
                    'target_date' => $targetDate,
                    'status' => $status,
                ];
            })
            ->filter(function (object $item) use ($search, $statusFilter, $from, $to): bool {
                $scheduleDate = $item->record?->tanggal_jadwal
                    ?? $item->record?->tanggal_imunisasi_berikutnya
                    ?? $item->target_date;
                $matchesStatus = $statusFilter === ''
                    || $item->status === $statusFilter
                    || (($statusFilter === 'Belum Diberikan' || $statusFilter === 'Jadwal Akan Datang')
                        && $item->status === 'Jadwal Akan Datang')
                    || ($statusFilter === 'Perlu Tindak Lanjut'
                        && in_array($item->status, ['Perlu Verifikasi Riwayat', 'Terlewat'], true));

                return ($search === ''
                        || str_contains(mb_strtolower($item->schedule->record_name), mb_strtolower($search))
                        || str_contains(mb_strtolower($item->schedule->immunizationType->name), mb_strtolower($search)))
                    && $matchesStatus
                    && ($from === null || $scheduleDate->greaterThanOrEqualTo($from))
                    && ($to === null || $scheduleDate->lessThanOrEqualTo($to));
            })
            ->values();

        return view('immunization_timelines.child', compact(
            'balita',
            'schedules',
            'search',
            'statusFilter',
            'from',
            'to',
        ));
    }

    public function mother(Request $request, IbuHamil $ibuHamil): View
    {
        if ($request->user() === null) {
            abort_unless($ibuHamil->is_public, 404);
        } else {
            $this->authorize('view', $ibuHamil);
        }

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'jenis' => ['nullable', 'string', 'max:50'],
            'status' => ['nullable', 'in:Jadwal Akan Datang,Belum Diberikan,Sudah Diberikan,Terlewat,Perlu Tindak Lanjut,Belum Dijadwalkan'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'sort' => ['nullable', 'in:tanggal,nama'],
        ]);
        $search = trim($filters['search'] ?? '');
        $jenisFilter = trim($filters['jenis'] ?? '');
        $statusFilter = $filters['status'] ?? '';
        $from = isset($filters['from']) ? Carbon::parse($filters['from']) : null;
        $to = isset($filters['to']) ? Carbon::parse($filters['to']) : null;
        $sort = $filters['sort'] ?? 'tanggal';

        $ibuHamil->load([
            'immunizations' => fn (HasMany $query) => $query->latest('tanggal_pemberian')->latest('id'),
            ...($request->user() !== null ? [
                'maternalTetanusStatuses.verifiedBidan',
                'maternalTetanusStatuses.recordedBy',
            ] : []),
        ]);
        $maternalImmunizations = $ibuHamil->immunizations
            ->filter(function (IbuImmunization $record) use ($search, $jenisFilter, $statusFilter, $from, $to): bool {
                $scheduledDate = $record->tanggal_jadwal ?? $record->tanggal_imunisasi_berikutnya;
                $displayStatus = $record->status === 'Sudah Diberikan' || $record->tanggal_pemberian !== null
                    ? 'Sudah Diberikan'
                    : ($record->status === 'Terlambat' || ($scheduledDate !== null && $scheduledDate->lt(today()))
                        ? 'Terlewat'
                        : ($scheduledDate !== null
                            ? 'Belum Diberikan'
                            : 'Belum Dijadwalkan'));
                $matchesStatus = $statusFilter === ''
                    || $displayStatus === $statusFilter
                    || ($statusFilter === 'Perlu Tindak Lanjut' && $displayStatus === 'Terlewat');

                return ($search === '' || str_contains(mb_strtolower($record->nama_imunisasi), mb_strtolower($search)))
                    && ($jenisFilter === '' || $record->jenis_imunisasi === $jenisFilter)
                    && $matchesStatus
                    && ($from === null || ($scheduledDate !== null && $scheduledDate->greaterThanOrEqualTo($from)))
                    && ($to === null || ($scheduledDate !== null && $scheduledDate->lessThanOrEqualTo($to)));
            })
            ->sortBy(function (IbuImmunization $record) use ($sort): string {
                return $sort === 'nama'
                    ? mb_strtolower($record->nama_imunisasi)
                    : ($record->tanggal_jadwal?->toDateString()
                        ?? $record->tanggal_imunisasi_berikutnya?->toDateString()
                        ?? $record->tanggal_pemberian?->toDateString()
                        ?? '9999-12-31');
            })
            ->values();
        $ibuHamil->setRelation('immunizations', $maternalImmunizations);
        $jenisOptions = $ibuHamil->immunizations
            ->pluck('jenis_imunisasi')
            ->filter()
            ->unique()
            ->sort()
            ->values();
        $bidans = $request->user()?->canManageIbuHamil($ibuHamil)
            ? Bidan::query()->aktif()->orderBy('nama_bidan')->get()
            : collect();
        $latestAssessment = $request->user() !== null
            ? $ibuHamil->maternalTetanusStatuses->first()
            : null;
        $previousDoseDate = null;
        $tetanusHistory = $ibuHamil->immunizations
            ->filter(function (IbuImmunization $record): bool {
                $vaccine = mb_strtolower($record->nama_imunisasi.' '.$record->jenis_imunisasi);

                return str_contains($vaccine, 'td') || str_contains($vaccine, 'tetanus');
            })
            ->sortBy('tanggal_pemberian')
            ->values()
            ->map(function (IbuImmunization $record) use (&$previousDoseDate): object {
                $intervalDays = $record->tanggal_pemberian !== null && $previousDoseDate !== null
                    ? $previousDoseDate->diffInDays($record->tanggal_pemberian)
                    : null;

                if ($record->tanggal_pemberian !== null) {
                    $previousDoseDate = $record->tanggal_pemberian;
                }

                return (object) [
                    'record' => $record,
                    'interval_days' => $intervalDays,
                ];
            });

        return view('immunization_timelines.mother', compact(
            'ibuHamil',
            'bidans',
            'latestAssessment',
            'tetanusHistory',
            'search',
            'jenisFilter',
            'statusFilter',
            'from',
            'to',
            'sort',
            'jenisOptions',
        ));
    }

    private function targetDate(Balita $balita, ImmunizationSchedule $schedule): Carbon
    {
        $targetDate = $balita->tanggal_lahir->copy();

        return match ($schedule->age_unit) {
            'jam' => $targetDate->addHours($schedule->age_value),
            'hari' => $targetDate->addDays($schedule->age_value),
            'minggu' => $targetDate->addWeeks($schedule->age_value),
            'bulan' => $targetDate->addMonthsNoOverflow($schedule->age_value),
            'tahun' => $targetDate->addYearsNoOverflow($schedule->age_value),
        };
    }
}
