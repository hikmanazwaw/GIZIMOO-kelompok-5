<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreIbuHamilRequest;
use App\Http\Requests\UpdateIbuHamilRequest;
use App\Models\IbuHamil;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class IbuHamilController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $status = $request->string('status')->toString();
        $kehamilanKe = $request->integer('kehamilan_ke');
        $sort = $request->string('sort')->toString();

        $ibuHamils = IbuHamil::query()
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
            ->when(in_array($sort, ['nama_ibu', 'hpht', 'hpl'], true), function (Builder $query) use ($sort): void {
                $query->orderBy($sort);
            }, fn (Builder $query) => $query->latest('id'))
            ->paginate(10)
            ->withQueryString();

        return view('ibu_hamils.index', compact('ibuHamils', 'search', 'status', 'kehamilanKe', 'sort'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('ibu_hamils.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreIbuHamilRequest $request): RedirectResponse
    {
        $ibuHamil = IbuHamil::create($request->validated());

        return redirect()
            ->route('ibu-hamils.show', $ibuHamil)
            ->with('success', 'Data ibu hamil berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(IbuHamil $ibuHamil): View
    {
        $ibuHamil->load([
            'ibuGrowthRecords' => function (HasMany $query): void {
                $query->latest('tanggal_pemeriksaan')->latest('id');
            },
            'immunizations' => function (HasMany $query): void {
                $query->latest('tanggal_pemberian')->latest('id');
            },
        ]);

        return view('ibu_hamils.show', compact('ibuHamil'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(IbuHamil $ibuHamil): View
    {
        return view('ibu_hamils.edit', compact('ibuHamil'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateIbuHamilRequest $request, IbuHamil $ibuHamil): RedirectResponse
    {
        $ibuHamil->update($request->validated());

        return redirect()
            ->route('ibu-hamils.show', $ibuHamil)
            ->with('success', 'Data ibu hamil berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(IbuHamil $ibuHamil): RedirectResponse
    {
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
