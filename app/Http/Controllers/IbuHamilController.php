<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreIbuHamilRequest;
use App\Http\Requests\UpdateIbuHamilRequest;
use App\Models\IbuHamil;
use App\Models\Posyandu;
use App\Services\GrowthChartPresenter;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class IbuHamilController extends Controller
{
    public function __construct(private readonly GrowthChartPresenter $chartPresenter)
    {
        $this->authorizeResource(IbuHamil::class, 'ibu_hamil', ['except' => ['index', 'show']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $status = $request->string('status')->toString();
        $kehamilanKe = $request->integer('kehamilan_ke');
        $sort = $request->string('sort')->toString();
        $user = $request->user();

        if ($user !== null) {
            $this->authorize('viewAny', IbuHamil::class);
        }

        $ibuHamils = IbuHamil::query()
            ->with([
                'posyandu',
                'ibuGrowthRecords' => function ($query): void {
                    $query->latest('tanggal_pemeriksaan')->latest('id');
                },
            ])
            ->when($user === null, fn (Builder $query) => $query->where('is_public', true))
            ->when($user?->isKader(), fn (Builder $query) => $query->where('posyandu_id', $user->posyandu_id))
            ->when($user?->isKader() && $user->posyandu_id === null, fn (Builder $query) => $query->whereRaw('1 = 0'))
            ->when($user?->isKeluarga(), fn (Builder $query) => $query->whereHas(
                'familyUsers',
                fn (Builder $familyQuery) => $familyQuery->whereKey($user->getKey()),
            ))
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('nama_ibu', 'like', '%'.$search.'%')
                        ->orWhere('nik_ibu', 'like', '%'.$search.'%');
                });
            })
            ->when(in_array($status, ['Hamil', 'Melahirkan', 'Selesai'], true), function (Builder $query) use ($status): void {
                $query->where('status_kehamilan', $status);
            })
            ->when($kehamilanKe > 0, function (Builder $query) use ($kehamilanKe): void {
                $query->where('kehamilan_ke', $kehamilanKe);
            })
            ->when($sort === 'nama_ibu', fn (Builder $query) => $query->orderBy('nama_ibu'))
            ->when($sort === 'usia_kehamilan', fn (Builder $query) => $query->orderBy('hpht'))
            ->when($sort === 'hpl', fn (Builder $query) => $query->orderBy('hpl'))
            ->when(! in_array($sort, ['nama_ibu', 'usia_kehamilan', 'hpl'], true), fn (Builder $query) => $query->latest('id'))
            ->paginate(7)
            ->withQueryString();

        return view('ibu_hamils.index', compact('ibuHamils', 'search', 'status', 'kehamilanKe', 'sort'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $posyandus = Posyandu::query()->orderBy('name')->get();

        return view('ibu_hamils.create', compact('posyandus'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreIbuHamilRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if (! $request->user()->isAdmin()) {
            $data['posyandu_id'] = $request->user()->posyandu_id;
        } else {
            $data['is_public'] = $request->boolean('is_public');
        }

        $ibuHamil = IbuHamil::create($data);

        return redirect()
            ->route('ibu-hamils.show', $ibuHamil)
            ->with('success', 'Data ibu hamil berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, IbuHamil $ibuHamil): View
    {
        if ($request->user() === null) {
            abort_unless($ibuHamil->is_public, 404);
        } else {
            $this->authorize('view', $ibuHamil);
        }

        $ibuHamil->load([
            'ibuGrowthRecords' => function (HasMany $query): void {
                $query->oldest('tanggal_pemeriksaan')->oldest('id');
            },
            'immunizations' => function (HasMany $query): void {
                $query->latest('tanggal_pemberian')->latest('id');
            },
        ]);

        $latestGrowthRecord = $ibuHamil->ibuGrowthRecords->last();
        $weightChart = $this->chartPresenter->points($ibuHamil->ibuGrowthRecords, 'berat_badan');
        $heightChart = $this->chartPresenter->points($ibuHamil->ibuGrowthRecords, 'tinggi_badan');

        return view('ibu_hamils.show', compact(
            'ibuHamil',
            'latestGrowthRecord',
            'weightChart',
            'heightChart',
        ));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(IbuHamil $ibuHamil): View
    {
        $posyandus = Posyandu::query()->orderBy('name')->get();

        return view('ibu_hamils.edit', compact('ibuHamil', 'posyandus'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateIbuHamilRequest $request, IbuHamil $ibuHamil): RedirectResponse
    {
        $data = $request->validated();

        if (! $request->user()->isAdmin()) {
            $data['posyandu_id'] = $request->user()->posyandu_id;
            unset($data['is_public']);
        } else {
            $data['is_public'] = $request->boolean('is_public', $ibuHamil->is_public);
        }

        $ibuHamil->update($data);

        return redirect()
            ->route('ibu-hamils.show', $ibuHamil)
            ->with('success', 'Data ibu hamil berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(IbuHamil $ibuHamil): RedirectResponse
    {
        if ($ibuHamil->maternalTetanusStatuses()->exists()) {
            return redirect()
                ->route('ibu-hamils.show', $ibuHamil)
                ->with('error', 'Profil tidak dapat dihapus karena masih memiliki riwayat skrining imunisasi.');
        }

        if (! $ibuHamil->delete()) {
            return redirect()
                ->route('ibu-hamils.index')
                ->with('error', 'Data ibu hamil gagal dihapus. Silakan coba kembali.');
        }

        return redirect()
            ->route('ibu-hamils.index')
            ->with('success', 'Data ibu hamil berhasil dihapus.');
    }
}
