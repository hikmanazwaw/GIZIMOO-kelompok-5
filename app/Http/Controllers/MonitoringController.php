<?php

namespace App\Http\Controllers;

use App\Models\Balita;
use App\Models\Bidan;
use App\Models\GrowthRecord;
use App\Models\IbuGrowthRecord;
use App\Models\IbuHamil;
use App\Models\IbuImmunization;
use App\Models\Immunization;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class MonitoringController extends Controller
{
    public function index(): View
    {
        /** @var list<array{label: string, count: int, icon: string, route: string}> $statistics */
        $statistics = [
            [
                'label' => 'Balita terdaftar',
                'count' => Balita::query()->count(),
                'icon' => 'bi-emoji-smile',
                'route' => 'balita.index',
            ],
            [
                'label' => 'Ibu hamil terdaftar',
                'count' => IbuHamil::query()->count(),
                'icon' => 'bi-person-heart',
                'route' => 'ibu-hamils.index',
            ],
            [
                'label' => 'Catatan gizi balita',
                'count' => GrowthRecord::query()->count(),
                'icon' => 'bi-graph-up-arrow',
                'route' => 'growth-records.index',
            ],
            [
                'label' => 'Catatan gizi ibu',
                'count' => IbuGrowthRecord::query()->count(),
                'icon' => 'bi-heart-pulse',
                'route' => 'ibu-growth-records.index',
            ],
            [
                'label' => 'Imunisasi balita',
                'count' => Immunization::query()->count(),
                'icon' => 'bi-shield-check',
                'route' => 'immunizations.index',
            ],
            [
                'label' => 'Imunisasi ibu',
                'count' => IbuImmunization::query()->count(),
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

        return view('monitoring.index', compact('statistics'));
    }

    public function immunizations(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $status = $request->string('status')->toString();
        $statuses = ['Sudah Diberikan', 'Terjadwal', 'Terlambat'];

        $immunizations = Immunization::query()
            ->with('balita')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->whereHas('balita', function (Builder $balitaQuery) use ($search): void {
                        $balitaQuery->where('nama_anak', 'like', '%'.$search.'%')
                            ->orWhere('nik_anak', 'like', '%'.$search.'%');
                    })
                        ->orWhere('nama_imunisasi', 'like', '%'.$search.'%');
                });
            })
            ->when(in_array($status, $statuses, true), function (Builder $query) use ($status): void {
                $query->where('status', $status);
            })
            ->latest('tanggal_pemberian')
            ->latest('id')
            ->paginate(10, ['*'], 'balita_page')
            ->withQueryString();

        $ibuImmunizations = IbuImmunization::query()
            ->with('ibuHamil')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->whereHas('ibuHamil', function (Builder $ibuHamilQuery) use ($search): void {
                        $ibuHamilQuery->where('nama_ibu', 'like', '%'.$search.'%')
                            ->orWhere('nik_ibu', 'like', '%'.$search.'%');
                    })
                        ->orWhere('nama_imunisasi', 'like', '%'.$search.'%');
                });
            })
            ->when(in_array($status, $statuses, true), function (Builder $query) use ($status): void {
                $query->where('status', $status);
            })
            ->latest('tanggal_pemberian')
            ->latest('id')
            ->paginate(10, ['*'], 'ibu_page')
            ->withQueryString();

        return view('monitoring.immunizations', compact(
            'immunizations',
            'ibuImmunizations',
            'search',
            'status',
            'statuses',
        ));
    }
}
