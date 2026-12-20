<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBalitaRequest;
use App\Http\Requests\UpdateBalitaRequest;
use App\Models\Balita;
use App\Models\Posyandu;
use App\Services\GrowthChartPresenter;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BalitaController extends Controller
{
    public function __construct(private readonly GrowthChartPresenter $chartPresenter)
    {
        $this->authorizeResource(Balita::class, 'balita', ['except' => ['index', 'show']]);
    }

    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $gender = $request->string('gender')->toString();
        $sort = $request->string('sort')->toString();
        $user = $request->user();

        if ($user !== null) {
            $this->authorize('viewAny', Balita::class);
        }

        $balitas = Balita::query()
            ->with([
                'posyandu',
                'growthRecords' => function ($query): void {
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
                    $query->where('nama_anak', 'like', '%'.$search.'%')
                        ->orWhere('nik_anak', 'like', '%'.$search.'%');
                });
            })
            ->when(in_array($gender, ['Laki-laki', 'Perempuan'], true), function (Builder $query) use ($gender): void {
                $query->where('jenis_kelamin', $gender);
            })
            ->when($sort === 'nama', fn (Builder $query) => $query->orderBy('nama_anak'))
            ->when($sort === 'usia', fn (Builder $query) => $query->orderBy('tanggal_lahir', 'desc'))
            ->when(! in_array($sort, ['nama', 'usia'], true), fn (Builder $query) => $query->latest('id'))
            ->paginate(10)
            ->withQueryString();

        return view('balita.index', compact('balitas', 'search', 'gender', 'sort'));
    }

    public function create(): View
    {
        $posyandus = Posyandu::query()->orderBy('name')->get();

        return view('balita.create', compact('posyandus'));
    }

    public function store(StoreBalitaRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if (! $request->user()->isAdmin()) {
            $data['posyandu_id'] = $request->user()->posyandu_id;
        } else {
            $data['is_public'] = $request->boolean('is_public');
        }

        $balita = Balita::create($data);

        return redirect()
            ->route('balita.show', $balita)
            ->with('success', 'Profil balita berhasil ditambahkan.');
    }

    public function show(Request $request, Balita $balita): View
    {
        if ($request->user() === null) {
            abort_unless($balita->is_public, 404);
        } else {
            $this->authorize('view', $balita);
        }

        $balita->load(['growthRecords' => function ($query): void {
            $query->with('balita')->oldest('tanggal_pemeriksaan')->oldest('id');
        }, 'immunizations']);

        $latestGrowthRecord = $balita->growthRecords->last();
        $previousGrowthRecord = $balita->growthRecords->count() >= 2
            ? $balita->growthRecords->get($balita->growthRecords->count() - 2)
            : null;
        $weightChart = $this->chartPresenter->points($balita->growthRecords, 'berat_badan');
        $heightChart = $this->chartPresenter->points($balita->growthRecords, 'tinggi_badan');
        $weightChange = $latestGrowthRecord !== null && $previousGrowthRecord !== null
            ? (float) $latestGrowthRecord->berat_badan - (float) $previousGrowthRecord->berat_badan
            : null;
        $heightChange = $latestGrowthRecord !== null && $previousGrowthRecord !== null
            ? (float) $latestGrowthRecord->tinggi_badan - (float) $previousGrowthRecord->tinggi_badan
            : null;

        return view('balita.show', compact(
            'balita',
            'latestGrowthRecord',
            'weightChart',
            'heightChart',
            'weightChange',
            'heightChange',
        ));
    }

    public function edit(Balita $balita): View
    {
        $posyandus = Posyandu::query()->orderBy('name')->get();

        return view('balita.edit', compact('balita', 'posyandus'));
    }

    public function update(UpdateBalitaRequest $request, Balita $balita): RedirectResponse
    {
        $data = $request->validated();

        if (! $request->user()->isAdmin()) {
            $data['posyandu_id'] = $request->user()->posyandu_id;
            unset($data['is_public']);
        } else {
            $data['is_public'] = $request->boolean('is_public', $balita->is_public);
        }

        $balita->update($data);

        return redirect()
            ->route('balita.show', $balita)
            ->with('success', 'Profil balita berhasil diperbarui.');
    }

    public function destroy(Balita $balita): RedirectResponse
    {
        if (! $balita->delete()) {
            return redirect()
                ->route('balita.index')
                ->with('error', 'Profil balita gagal dihapus. Silakan coba kembali.');
        }

        return redirect()
            ->route('balita.index')
            ->with('success', 'Profil balita berhasil dihapus.');
    }
}
