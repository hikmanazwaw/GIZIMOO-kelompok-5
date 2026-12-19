<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePosyanduRequest;
use App\Http\Requests\UpdatePosyanduRequest;
use App\Models\Posyandu;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class PosyanduController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Posyandu::class, 'posyandu');
    }

    public function index(): View
    {
        $posyandus = Posyandu::query()
            ->withCount(['users', 'balitas', 'ibuHamils'])
            ->orderBy('name')
            ->paginate(15);

        return view('admin.posyandus.index', compact('posyandus'));
    }

    public function create(): View
    {
        return view('admin.posyandus.create', ['posyandu' => new Posyandu]);
    }

    public function store(StorePosyanduRequest $request): RedirectResponse
    {
        Posyandu::create($request->validated());

        return redirect()->route('posyandus.index')->with('success', 'Data Posyandu berhasil ditambahkan.');
    }

    public function edit(Posyandu $posyandu): View
    {
        return view('admin.posyandus.edit', compact('posyandu'));
    }

    public function update(UpdatePosyanduRequest $request, Posyandu $posyandu): RedirectResponse
    {
        if (! $posyandu->update($request->validated())) {
            return back()->withInput()->with('error', 'Data Posyandu gagal diperbarui.');
        }

        return redirect()->route('posyandus.index')->with('success', 'Data Posyandu berhasil diperbarui.');
    }

    public function destroy(Posyandu $posyandu): RedirectResponse
    {
        if ($posyandu->users()->exists() || $posyandu->balitas()->exists() || $posyandu->ibuHamils()->exists()) {
            return redirect()
                ->route('posyandus.index')
                ->with('error', 'Posyandu yang masih digunakan oleh akun atau profil tidak dapat dihapus.');
        }

        if (! $posyandu->delete()) {
            return redirect()
                ->route('posyandus.index')
                ->with('error', 'Data Posyandu gagal dihapus.');
        }

        return redirect()->route('posyandus.index')->with('success', 'Data Posyandu berhasil dihapus.');
    }
}
