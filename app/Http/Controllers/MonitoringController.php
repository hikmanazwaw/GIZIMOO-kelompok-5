<?php

namespace App\Http\Controllers;

use App\Models\Balita;
use App\Models\Bidan;
use App\Models\GrowthRecord;
use App\Models\IbuGrowthRecord;
use App\Models\IbuHamil;
use App\Models\IbuImmunization;
use App\Models\Immunization;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class MonitoringController extends Controller
{
    public function nutritionCharts(Request $request): View
    {
        $filters = $request->validate([
            'category' => ['nullable', 'in:balita,ibu'],
            'profile' => ['nullable', 'integer'],
            'range' => ['nullable', 'in:all,1month,3months,6months,1year,custom'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $category = $filters['category'] ?? 'balita';
        $range = $filters['range'] ?? 'all';
        $from = $filters['from'] ?? null;
        $to = $filters['to'] ?? null;

        if ($range === 'custom' && ($from === null || $to === null)) {
            throw ValidationException::withMessages([
                'from' => 'Tanggal mulai dan tanggal akhir harus diisi untuk rentang khusus.',
                'to' => 'Tanggal mulai dan tanggal akhir harus diisi untuk rentang khusus.',
            ]);
        }

        $user = $request->user();
        $profileId = isset($filters['profile']) ? (int) $filters['profile'] : null;

        if ($category === 'balita') {
            $profiles = $this->visibleBalitas($user)->with('posyandu')->orderBy('nama_anak')->get();
            $selectedProfile = $this->findSelectedProfile($profiles, $profileId);

            if ($selectedProfile !== null) {
                $records = GrowthRecord::query()
                    ->where('balita_id', $selectedProfile->getKey())
                    ->when($range !== 'all', fn (Builder $query) => $this->applyDateRange($query, $range, $from, $to))
                    ->orderBy('tanggal_pemeriksaan')
                    ->orderBy('id')
                    ->get();

                $weightRecords = $records->filter(fn (GrowthRecord $record): bool => $record->berat_badan !== null)->values();
                $heightRecords = $records->filter(fn (GrowthRecord $record): bool => $record->tinggi_badan !== null)->values();
                $latestRecord = $records->last();
            } else {
                $weightRecords = collect();
                $heightRecords = collect();
                $latestRecord = null;
            }

            return view('monitoring.nutrition-charts', [
                'category' => $category,
                'range' => $range,
                'from' => $from,
                'to' => $to,
                'profiles' => $profiles,
                'selectedProfile' => $selectedProfile,
                'weightRecords' => $weightRecords,
                'heightRecords' => $heightRecords,
                'latestRecord' => $latestRecord,
            ]);
        }

        $profiles = $this->visibleIbuHamils($user)->with('posyandu')->orderBy('nama_ibu')->get();
        $selectedProfile = $this->findSelectedProfile($profiles, $profileId);

        if ($selectedProfile !== null) {
            $records = IbuGrowthRecord::query()
                ->where('ibu_hamil_id', $selectedProfile->getKey())
                ->when($range !== 'all', fn (Builder $query) => $this->applyDateRange($query, $range, $from, $to))
                ->orderBy('tanggal_pemeriksaan')
                ->orderBy('id')
                ->get();
            $weightRecords = $records->filter(fn (IbuGrowthRecord $record): bool => $record->berat_badan !== null)->values();
            $latestRecord = $records->last();
        } else {
            $weightRecords = collect();
            $latestRecord = null;
        }

        return view('monitoring.nutrition-charts', [
            'category' => $category,
            'range' => $range,
            'from' => $from,
            'to' => $to,
            'profiles' => $profiles,
            'selectedProfile' => $selectedProfile,
            'weightRecords' => $weightRecords,
            'heightRecords' => collect(),
            'latestRecord' => $latestRecord,
        ]);
    }

    public function index(Request $request): View
    {
        $user = $request->user();
        if ($user !== null) {
            $this->authorize('viewAny', Balita::class);
        }

        $balitas = $this->visibleBalitas($user);
        $ibuHamils = $this->visibleIbuHamils($user);
        $balitaProfiles = $balitas
            ->with(['growthRecords' => function ($query): void {
                $query->latest('tanggal_pemeriksaan')->latest('id');
            }])
            ->latest('id')
            ->limit(15)
            ->get();
        $maternalProfiles = $ibuHamils
            ->with(['ibuGrowthRecords' => function ($query): void {
                $query->latest('tanggal_pemeriksaan')->latest('id');
            }])
            ->latest('id')
            ->limit(7)
            ->get();
        $growthRecords = GrowthRecord::query()->whereHas(
            'balita',
            fn (Builder $query) => $this->applyBalitaScope($query, $user),
        );
        $ibuGrowthRecords = IbuGrowthRecord::query()->whereHas(
            'ibuHamil',
            fn (Builder $query) => $this->applyIbuHamilScope($query, $user),
        );
        $immunizations = Immunization::query()->whereHas(
            'balita',
            fn (Builder $query) => $this->applyBalitaScope($query, $user),
        );
        $ibuImmunizations = IbuImmunization::query()->whereHas(
            'ibuHamil',
            fn (Builder $query) => $this->applyIbuHamilScope($query, $user),
        );

        /** @var list<array{label: string, count: int, icon: string, route: string}> $statistics */
        $statistics = [
            [
                'label' => 'Balita terdaftar',
                'count' => $balitas->count(),
                'icon' => 'bi-emoji-smile',
                'route' => 'balita.index',
            ],
            [
                'label' => 'Ibu hamil terdaftar',
                'count' => $ibuHamils->count(),
                'icon' => 'bi-person-heart',
                'route' => 'ibu-hamils.index',
            ],
            [
                'label' => 'Catatan gizi balita',
                'count' => $growthRecords->count(),
                'icon' => 'bi-graph-up-arrow',
                'route' => 'growth-records.index',
            ],
            [
                'label' => 'Catatan gizi ibu',
                'count' => $ibuGrowthRecords->count(),
                'icon' => 'bi-heart-pulse',
                'route' => 'ibu-growth-records.index',
            ],
            [
                'label' => 'Imunisasi balita',
                'count' => $immunizations->count(),
                'icon' => 'bi-shield-check',
                'route' => 'immunizations.index',
            ],
            [
                'label' => 'Imunisasi ibu',
                'count' => $ibuImmunizations->count(),
                'icon' => 'bi-prescription2',
                'route' => 'ibu-immunizations.index',
            ],
            [
                'label' => 'Bidan terdaftar',
                'count' => Bidan::query()->count(),
                'icon' => 'bi-person-vcard',
                'route' => 'bidans.index',
            ],
        ];

        return view('monitoring.index', compact('statistics', 'balitaProfiles', 'maternalProfiles'));
    }

    public function immunizations(Request $request): View
    {
        $user = $request->user();

        if ($user !== null) {
            $this->authorize('viewAny', Immunization::class);
        }

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:Sudah Diberikan,Terjadwal,Terlambat'],
            'category' => ['nullable', 'in:balita,ibu'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);
        $search = trim($filters['search'] ?? '');
        $status = $filters['status'] ?? '';
        $category = $filters['category'] ?? '';
        $from = $filters['from'] ?? null;
        $to = $filters['to'] ?? null;
        $statuses = ['Sudah Diberikan', 'Terjadwal', 'Terlambat'];

        $immunizations = Immunization::query()
            ->with('balita')
            ->when($category === 'ibu', fn (Builder $query) => $query->whereRaw('1 = 0'))
            ->whereHas('balita', fn (Builder $query) => $this->applyBalitaScope($query, $user))
            ->when($search !== '', function (Builder $query) use ($search, $user): void {
                $query->where(function (Builder $query) use ($search, $user): void {
                    if ($user !== null) {
                        $query->whereHas('balita', function (Builder $balitaQuery) use ($search): void {
                            $balitaQuery->where('nama_anak', 'like', '%'.$search.'%')
                                ->orWhere('nik_anak', 'like', '%'.$search.'%');
                        });
                    }

                    $query->orWhere('nama_imunisasi', 'like', '%'.$search.'%');
                });
            })
            ->when(in_array($status, $statuses, true), function (Builder $query) use ($status): void {
                $query->where('status', $status);
            })
            ->when($from !== null, fn (Builder $query) => $query->whereDate('tanggal_pemberian', '>=', $from))
            ->when($to !== null, fn (Builder $query) => $query->whereDate('tanggal_pemberian', '<=', $to))
            ->latest('tanggal_pemberian')
            ->latest('id')
            ->paginate(10, ['*'], 'balita_page')
            ->withQueryString();

        $ibuImmunizations = IbuImmunization::query()
            ->with('ibuHamil')
            ->when($category === 'balita', fn (Builder $query) => $query->whereRaw('1 = 0'))
            ->whereHas('ibuHamil', fn (Builder $query) => $this->applyIbuHamilScope($query, $user))
            ->when($search !== '', function (Builder $query) use ($search, $user): void {
                $query->where(function (Builder $query) use ($search, $user): void {
                    if ($user !== null) {
                        $query->whereHas('ibuHamil', function (Builder $ibuHamilQuery) use ($search): void {
                            $ibuHamilQuery->where('nama_ibu', 'like', '%'.$search.'%')
                                ->orWhere('nik_ibu', 'like', '%'.$search.'%');
                        });
                    }

                    $query->orWhere('nama_imunisasi', 'like', '%'.$search.'%');
                });
            })
            ->when(in_array($status, $statuses, true), function (Builder $query) use ($status): void {
                $query->where('status', $status);
            })
            ->when($from !== null, fn (Builder $query) => $query->whereDate('tanggal_pemberian', '>=', $from))
            ->when($to !== null, fn (Builder $query) => $query->whereDate('tanggal_pemberian', '<=', $to))
            ->latest('tanggal_pemberian')
            ->latest('id')
            ->paginate(10, ['*'], 'ibu_page')
            ->withQueryString();

        return view('monitoring.immunizations', compact(
            'immunizations',
            'ibuImmunizations',
            'search',
            'status',
            'category',
            'from',
            'to',
            'statuses',
        ));
    }

    private function findSelectedProfile(Collection $profiles, ?int $profileId): ?object
    {
        if ($profileId !== null) {
            $profile = $profiles->first(fn (object $profile): bool => (int) $profile->getKey() === $profileId);

            abort_if($profile === null, 404);

            return $profile;
        }

        return $profiles->first();
    }

    private function applyDateRange(Builder $query, string $range, ?string $from, ?string $to): Builder
    {
        if ($range === 'custom') {
            return $query
                ->whereDate('tanggal_pemeriksaan', '>=', $from)
                ->whereDate('tanggal_pemeriksaan', '<=', $to);
        }

        $months = match ($range) {
            '1month' => 1,
            '3months' => 3,
            '6months' => 6,
            '1year' => 12,
            default => null,
        };

        return $months === null
            ? $query
            : $query->whereDate('tanggal_pemeriksaan', '>=', Carbon::now()->subMonths($months)->toDateString());
    }

    private function visibleBalitas(?User $user): Builder
    {
        return $this->applyBalitaScope(Balita::query(), $user);
    }

    private function visibleIbuHamils(?User $user): Builder
    {
        return $this->applyIbuHamilScope(IbuHamil::query(), $user);
    }

    private function applyBalitaScope(Builder $query, ?User $user): Builder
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
                fn (Builder $familyQuery) => $familyQuery->whereKey($user->getKey()),
            );
        }

        return $query;
    }

    private function applyIbuHamilScope(Builder $query, ?User $user): Builder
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
                fn (Builder $familyQuery) => $familyQuery->whereKey($user->getKey()),
            );
        }

        return $query;
    }
}
