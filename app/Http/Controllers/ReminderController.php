<?php

namespace App\Http\Controllers;

use App\Models\IbuImmunization;
use App\Models\Immunization;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ReminderController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        if ($user !== null) {
            $this->authorize('viewAny', Immunization::class);
        }

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'tab' => ['nullable', 'in:all,balita,ibu,history'],
            'status' => ['nullable', 'in:Jadwal Akan Datang,Sudah Diberikan,Terlewat,Belum Dijadwalkan'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);
        $tab = $filters['tab'] ?? 'all';
        $search = trim($filters['search'] ?? '');
        $status = $filters['status'] ?? '';
        $startDate = $filters['start_date'] ?? '';
        $endDate = $filters['end_date'] ?? '';
        $today = now()->startOfDay();
        $todayDate = $today->toDateString();

        $balitaReminders = Immunization::query()
            ->join('balitas', 'balitas.id', '=', 'immunizations.balita_id')
            ->when($user === null, fn (EloquentBuilder $query) => $query->where('balitas.is_public', true))
            ->when($user?->isKader(), function (EloquentBuilder $query) use ($user): void {
                if ($user->posyandu_id === null) {
                    $query->whereRaw('1 = 0');
                } else {
                    $query->where('balitas.posyandu_id', $user->posyandu_id);
                }
            })
            ->when($user?->isKeluarga(), fn (EloquentBuilder $query) => $query->whereExists(
                function (QueryBuilder $familyQuery) use ($user): void {
                    $familyQuery->selectRaw('1')
                        ->from('balita_user')
                        ->whereColumn('balita_user.balita_id', 'balitas.id')
                        ->where('balita_user.user_id', $user->getKey());
                },
            ))
            ->selectRaw("
                'balita' as kategori,
                immunizations.id as record_id,
                balitas.id as profile_id,
                balitas.nik_anak as nik,
                balitas.nama_anak as nama_peserta,
                balitas.tanggal_lahir as tanggal_lahir,
                NULL as status_kehamilan,
                NULL as hpht,
                immunizations.nama_imunisasi as jenis,
                immunizations.dosis as dosis,
                immunizations.tanggal_pemberian as tanggal_pemberian,
                COALESCE(immunizations.tanggal_jadwal, immunizations.tanggal_imunisasi_berikutnya) as tanggal_jadwal,
                immunizations.pengingat_hari as pengingat_hari,
                immunizations.lokasi_pemberian as lokasi,
                immunizations.status as stored_status,
                CASE WHEN immunizations.status = 'Sudah Diberikan'
                    THEN COALESCE(immunizations.tanggal_pemberian, immunizations.tanggal_jadwal, immunizations.tanggal_imunisasi_berikutnya)
                    ELSE COALESCE(immunizations.tanggal_jadwal, immunizations.tanggal_imunisasi_berikutnya)
                END as tanggal_filter
            ");
        $ibuReminders = IbuImmunization::query()
            ->join('ibu_hamils', 'ibu_hamils.id', '=', 'ibu_immunizations.ibu_hamil_id')
            ->when($user === null, fn (EloquentBuilder $query) => $query->where('ibu_hamils.is_public', true))
            ->when($user?->isKader(), function (EloquentBuilder $query) use ($user): void {
                if ($user->posyandu_id === null) {
                    $query->whereRaw('1 = 0');
                } else {
                    $query->where('ibu_hamils.posyandu_id', $user->posyandu_id);
                }
            })
            ->when($user?->isKeluarga(), fn (EloquentBuilder $query) => $query->whereExists(
                function (QueryBuilder $familyQuery) use ($user): void {
                    $familyQuery->selectRaw('1')
                        ->from('ibu_hamil_user')
                        ->whereColumn('ibu_hamil_user.ibu_hamil_id', 'ibu_hamils.id')
                        ->where('ibu_hamil_user.user_id', $user->getKey());
                },
            ))
            ->selectRaw("
                'ibu' as kategori,
                ibu_immunizations.id as record_id,
                ibu_hamils.id as profile_id,
                ibu_hamils.nik_ibu as nik,
                ibu_hamils.nama_ibu as nama_peserta,
                ibu_hamils.tanggal_lahir as tanggal_lahir,
                ibu_hamils.status_kehamilan as status_kehamilan,
                ibu_hamils.hpht as hpht,
                ibu_immunizations.nama_imunisasi as jenis,
                ibu_immunizations.dosis as dosis,
                ibu_immunizations.tanggal_pemberian as tanggal_pemberian,
                COALESCE(ibu_immunizations.tanggal_jadwal, ibu_immunizations.tanggal_imunisasi_berikutnya) as tanggal_jadwal,
                ibu_immunizations.pengingat_hari as pengingat_hari,
                ibu_immunizations.lokasi_pemberian as lokasi,
                ibu_immunizations.status as stored_status,
                CASE WHEN ibu_immunizations.status = 'Sudah Diberikan'
                    THEN COALESCE(ibu_immunizations.tanggal_pemberian, ibu_immunizations.tanggal_jadwal, ibu_immunizations.tanggal_imunisasi_berikutnya)
                    ELSE COALESCE(ibu_immunizations.tanggal_jadwal, ibu_immunizations.tanggal_imunisasi_berikutnya)
                END as tanggal_filter
            ");
        $recordsQuery = DB::query()->fromSub($balitaReminders->unionAll($ibuReminders), 'reminders');
        $filteredQuery = clone $recordsQuery;

        $filteredQuery
            ->when($search !== '', function (QueryBuilder $query) use ($search, $user): void {
                $query->where(function (QueryBuilder $query) use ($search, $user): void {
                    if ($user !== null) {
                        $query->where('nama_peserta', 'like', '%'.$search.'%')
                            ->orWhere('nik', 'like', '%'.$search.'%')
                            ->orWhere('jenis', 'like', '%'.$search.'%');
                    } else {
                        $query->where('jenis', 'like', '%'.$search.'%');
                    }
                });
            })
            ->when($tab === 'balita', fn (QueryBuilder $query) => $query->where('kategori', 'balita'))
            ->when($tab === 'ibu', fn (QueryBuilder $query) => $query->where('kategori', 'ibu'))
            ->when($tab === 'history', fn (QueryBuilder $query) => $query->where('stored_status', 'Sudah Diberikan'))
            ->when($startDate !== '', fn (QueryBuilder $query) => $query->whereDate('tanggal_filter', '>=', $startDate))
            ->when($endDate !== '', fn (QueryBuilder $query) => $query->whereDate('tanggal_filter', '<=', $endDate))
            ->when($status !== '', function (QueryBuilder $query) use ($status, $todayDate): void {
                if ($status === 'Sudah Diberikan') {
                    $query->where('stored_status', 'Sudah Diberikan');

                    return;
                }

                $query->where('stored_status', '!=', 'Sudah Diberikan');

                if ($status === 'Belum Dijadwalkan') {
                    $query->whereNull('tanggal_jadwal');
                } elseif ($status === 'Jadwal Akan Datang') {
                    $query->whereNotNull('tanggal_jadwal')->whereDate('tanggal_jadwal', '>=', $todayDate);
                } else {
                    $query->where(function (QueryBuilder $query) use ($todayDate): void {
                        $query->where('stored_status', 'Terlambat')
                            ->orWhereDate('tanggal_jadwal', '<', $todayDate);
                    });
                }
            });

        if ($tab === 'history') {
            $filteredQuery->orderByDesc('tanggal_pemberian')
                ->orderBy('kategori')
                ->orderBy('record_id');
        } else {
            $filteredQuery->orderByRaw('CASE WHEN tanggal_jadwal IS NULL THEN 1 ELSE 0 END')
                ->orderBy('tanggal_jadwal')
                ->orderBy('kategori')
                ->orderBy('record_id');
        }

        $reminders = $filteredQuery->paginate(15)->withQueryString();
        $reminders->getCollection()->transform(
            fn (object $reminder): object => $this->present($reminder, $today, $user === null),
        );

        $upcomingNotifications = $this->notifications(
            clone $recordsQuery,
            $today,
            $today->copy()->addDays(7),
            false,
            $user === null,
        );
        $overdueNotifications = $this->notifications(
            clone $recordsQuery,
            $today,
            $today,
            true,
            $user === null,
        );
        $balitaCounts = $this->scheduleCounts(
            Immunization::query()->whereHas('balita', fn (EloquentBuilder $query) => $this->scopeBalitas($query, $user)),
            $todayDate,
        );
        $ibuCounts = $this->scheduleCounts(
            IbuImmunization::query()->whereHas('ibuHamil', fn (EloquentBuilder $query) => $this->scopeIbuHamils($query, $user)),
            $todayDate,
        );
        $statistics = [
            ['label' => 'Total jadwal imunisasi balita', 'count' => $balitaCounts['total'], 'icon' => 'bi-emoji-smile', 'tone' => 'success'],
            ['label' => 'Total jadwal imunisasi ibu', 'count' => $ibuCounts['total'], 'icon' => 'bi-person-heart', 'tone' => 'warning'],
            ['label' => 'Jadwal akan datang', 'count' => $balitaCounts['upcoming'] + $ibuCounts['upcoming'], 'icon' => 'bi-calendar2-event', 'tone' => 'primary'],
            ['label' => 'Sudah diberikan', 'count' => $balitaCounts['given'] + $ibuCounts['given'], 'icon' => 'bi-shield-check', 'tone' => 'success'],
            ['label' => 'Jadwal terlewat', 'count' => $balitaCounts['overdue'] + $ibuCounts['overdue'], 'icon' => 'bi-exclamation-triangle', 'tone' => 'danger'],
        ];

        return view('reminders.index', compact(
            'reminders',
            'statistics',
            'upcomingNotifications',
            'overdueNotifications',
            'tab',
            'search',
            'status',
            'startDate',
            'endDate',
        ));
    }

    /**
     * @return Collection<int, object>
     */
    private function notifications(
        QueryBuilder $query,
        Carbon $today,
        Carbon $endDate,
        bool $overdue,
        bool $isPublicVisitor,
    ): Collection
    {
        $query->where('stored_status', '!=', 'Sudah Diberikan')
            ->whereNotNull('tanggal_jadwal');

        if ($overdue) {
            $query->whereDate('tanggal_jadwal', '<', $today->toDateString());
        } else {
            $query->whereDate('tanggal_jadwal', '>=', $today->toDateString())
                ->whereDate('tanggal_jadwal', '<=', $endDate->toDateString())
                ->where(function (QueryBuilder $query) use ($today): void {
                    foreach ([0, 1, 3, 7] as $daysBefore) {
                        $lastNotificationDate = $today->copy()->addDays($daysBefore)->toDateString();
                        $query->orWhere(function (QueryBuilder $query) use ($daysBefore, $today, $lastNotificationDate): void {
                            $query->where('pengingat_hari', $daysBefore)
                                ->whereDate('tanggal_jadwal', '>=', $today->toDateString())
                                ->whereDate('tanggal_jadwal', '<=', $lastNotificationDate);
                        });
                    }
                });
        }

        $records = $query->orderBy('tanggal_jadwal')->limit(10)->get()
            ->map(fn (object $reminder): object => $this->present($reminder, $today, $isPublicVisitor));

        return $records;
    }

    private function present(object $reminder, Carbon $today, bool $isPublicVisitor = false): object
    {
        $birthDate = Carbon::parse($reminder->tanggal_lahir);
        $age = $birthDate->diff(now());
        $reminder->umur = $age->y > 0
            ? sprintf('%d tahun %d bulan', $age->y, $age->m)
            : sprintf('%d bulan', $age->m);
        $reminder->tanggal_jadwal_tampil = $reminder->tanggal_jadwal
            ? Carbon::parse($reminder->tanggal_jadwal)->translatedFormat('d F Y')
            : null;
        $reminder->tanggal_lahir_tampil = $birthDate->translatedFormat('d F Y');
        $reminder->tanggal_pemberian_tampil = $reminder->tanggal_pemberian
            ? Carbon::parse($reminder->tanggal_pemberian)->translatedFormat('d F Y')
            : null;
        $reminder->days_until = $reminder->tanggal_jadwal
            ? $today->diffInDays(Carbon::parse($reminder->tanggal_jadwal), false)
            : null;

        if ($reminder->status_kehamilan === 'Hamil' && $reminder->hpht) {
            $pregnancyDays = max(0, (int) Carbon::parse($reminder->hpht)->diffInDays(now(), false));
            $reminder->usia_kehamilan = sprintf('%d minggu %d hari', intdiv($pregnancyDays, 7), $pregnancyDays % 7);
        } else {
            $reminder->usia_kehamilan = null;
        }

        if ($reminder->stored_status === 'Sudah Diberikan') {
            $reminder->display_status = 'Sudah Diberikan';
        } elseif ($reminder->stored_status === 'Terlambat'
            || ($reminder->tanggal_jadwal && Carbon::parse($reminder->tanggal_jadwal)->lt($today))) {
            $reminder->display_status = 'Terlewat';
        } elseif ($reminder->tanggal_jadwal) {
            $reminder->display_status = 'Jadwal Akan Datang';
        } else {
            $reminder->display_status = 'Belum Dijadwalkan';
        }

        $isChild = $reminder->kategori === 'balita';
        $reminder->edit_url = route($isChild ? 'immunizations.edit' : 'ibu-immunizations.edit', $reminder->record_id);
        $reminder->delete_url = route($isChild ? 'immunizations.destroy' : 'ibu-immunizations.destroy', $reminder->record_id);
        $reminder->complete_url = route($isChild ? 'immunizations.mark-given' : 'ibu-immunizations.mark-given', $reminder->record_id);
        $reminder->category_label = $isChild ? 'Balita' : 'Ibu';

        if ($isPublicVisitor) {
            $reminder->nama_peserta = 'Profil '.($isChild ? 'balita' : 'ibu').' terpublikasi';
            $reminder->nik = null;
            $reminder->tanggal_lahir_tampil = 'Disamarkan';
            $reminder->lokasi = null;
        }

        return $reminder;
    }

    /**
     * @return array{total: int, upcoming: int, given: int, overdue: int}
     */
    private function scheduleCounts(EloquentBuilder $records, string $today): array
    {
        $pending = (clone $records)->where('status', '!=', 'Sudah Diberikan');
        $dueDate = 'COALESCE(tanggal_jadwal, tanggal_imunisasi_berikutnya)';

        return [
            'total' => (clone $pending)->whereRaw($dueDate.' IS NOT NULL')->count(),
            'upcoming' => (clone $pending)->whereRaw($dueDate.' >= ?', [$today])->count(),
            'given' => (clone $records)->where('status', 'Sudah Diberikan')->count(),
            'overdue' => (clone $pending)->whereRaw($dueDate.' < ?', [$today])->count(),
        ];
    }

    private function scopeBalitas(EloquentBuilder $query, ?User $user): EloquentBuilder
    {
        if ($user === null) {
            return $query->where('is_public', true);
        }

        if ($user->isKader()) {
            return $user->posyandu_id === null
                ? $query->whereRaw('1 = 0')
                : $query->where('posyandu_id', $user->posyandu_id);
        }

        if ($user->isKeluarga()) {
            return $query->whereHas(
                'familyUsers',
                fn (EloquentBuilder $familyQuery) => $familyQuery->whereKey($user->getKey()),
            );
        }

        return $query;
    }

    private function scopeIbuHamils(EloquentBuilder $query, ?User $user): EloquentBuilder
    {
        if ($user === null) {
            return $query->where('is_public', true);
        }

        if ($user->isKader()) {
            return $user->posyandu_id === null
                ? $query->whereRaw('1 = 0')
                : $query->where('posyandu_id', $user->posyandu_id);
        }

        if ($user->isKeluarga()) {
            return $query->whereHas(
                'familyUsers',
                fn (EloquentBuilder $familyQuery) => $familyQuery->whereKey($user->getKey()),
            );
        }

        return $query;
    }
}
