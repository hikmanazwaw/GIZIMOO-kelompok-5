<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBalitaRequest;
use App\Http\Requests\UpdateBalitaRequest;
use App\Models\Balita;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BalitaController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();

        $balitas = Balita::query()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('nama_anak', 'like', '%'.$search.'%')
                        ->orWhere('nik_anak', 'like', '%'.$search.'%');
                });
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('balita.index', compact('balitas', 'search'));
    }

    public function create(): View
    {
        return view('balita.create');
    }

    public function store(StoreBalitaRequest $request): RedirectResponse
    {
        $balita = Balita::create($request->validated());

        return redirect()
            ->route('balita.show', $balita)
            ->with('success', 'Profil balita berhasil ditambahkan.');
    }

    public function show(Balita $balita): View
    {
        $balita->load(['growthRecords' => function ($query): void {
            $query->with('balita')->latest('tanggal_pemeriksaan')->latest('id');
        }, 'immunizations']);

        return view('balita.show', compact('balita'));
    }

    public function edit(Balita $balita): View
    {
        return view('balita.edit', compact('balita'));
    }

    public function update(UpdateBalitaRequest $request, Balita $balita): RedirectResponse
    {
        $balita->update($request->validated());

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
