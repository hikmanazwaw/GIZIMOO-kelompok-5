<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreIbuImmunizationRequest;
use App\Http\Requests\UpdateIbuImmunizationRequest;
use App\Models\IbuHamil;
use App\Models\IbuImmunization;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class IbuImmunizationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $status = $request->string('status')->toString();
        $jenis = $request->string('jenis_imunisasi')->trim()->toString();
        $ibuHamilId = $request->integer('ibu_hamil_id');
        $sort = $request->string('sort')->toString();

        $ibuImmunizations = IbuImmunization::query()
            ->with('ibuHamil')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->whereHas('ibuHamil', function (Builder $ibuQuery) use ($search): void {
                        $ibuQuery->where('nama_ibu', 'like', '%'.$search.'%')
                            ->orWhere('nik_ibu', 'like', '%'.$search.'%');
                    })->orWhere('nama_imunisasi', 'like', '%'.$search.'%');
                });
            })
            ->when(in_array($status, ['Sudah Diberikan', 'Terjadwal', 'Terlambat'], true), fn (Builder $query) => $query->where('status', $status))
            ->when($jenis !== '', fn (Builder $query) => $query->where('jenis_imunisasi', $jenis))
            ->when($ibuHamilId > 0, fn (Builder $query) => $query->where('ibu_hamil_id', $ibuHamilId))
            ->when($sort === 'nama_ibu', function (Builder $query): void {
                $query->leftJoin('ibu_hamils', 'ibu_hamils.id', '=', 'ibu_immunizations.ibu_hamil_id')
                    ->orderBy('ibu_hamils.nama_ibu')
                    ->select('ibu_immunizations.*');
            })
            ->when($sort === 'nama_imunisasi', fn (Builder $query) => $query->orderBy('nama_imunisasi'))
            ->when($sort === 'tanggal_pemberian', fn (Builder $query) => $query->orderBy('tanggal_pemberian'))
            ->when(! in_array($sort, ['nama_ibu', 'nama_imunisasi', 'tanggal_pemberian'], true), fn (Builder $query) => $query->latest('tanggal_pemberian')->latest('id'))
            ->paginate(10)
            ->withQueryString();

        $jenisOptions = IbuImmunization::query()
            ->select('jenis_imunisasi')
            ->distinct()
            ->orderBy('jenis_imunisasi')
            ->pluck('jenis_imunisasi');
        $ibuHamils = IbuHamil::query()->orderBy('nama_ibu')->get();

        return view('ibu_immunizations.index', compact(
            'ibuImmunizations',
            'search',
            'status',
            'jenis',
            'ibuHamilId',
            'sort',
            'jenisOptions',
            'ibuHamils',
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        $ibuHamils = IbuHamil::query()->orderBy('nama_ibu')->get();
        $selectedIbuHamilId = $request->integer('ibu_hamil_id') ?: null;

        return view('ibu_immunizations.create', compact('ibuHamils', 'selectedIbuHamilId'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreIbuImmunizationRequest $request): RedirectResponse
    {
        $ibuImmunization = IbuImmunization::create($request->validated());

        return redirect()
            ->route('ibu-immunizations.show', $ibuImmunization)
            ->with('success', 'Imunisasi ibu hamil berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(IbuImmunization $ibuImmunization): View
    {
        $ibuImmunization->load('ibuHamil');

        return view('ibu_immunizations.show', compact('ibuImmunization'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(IbuImmunization $ibuImmunization): View
    {
        $ibuHamils = IbuHamil::query()->orderBy('nama_ibu')->get();
        $selectedIbuHamilId = $ibuImmunization->ibu_hamil_id;
        $ibuImmunization->load('ibuHamil');

        return view('ibu_immunizations.edit', compact('ibuImmunization', 'ibuHamils', 'selectedIbuHamilId'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateIbuImmunizationRequest $request, IbuImmunization $ibuImmunization): RedirectResponse
    {
        if (! $ibuImmunization->update($request->validated())) {
            return back()->withInput()->with('error', 'Imunisasi ibu hamil gagal diperbarui. Silakan coba kembali.');
        }

        return redirect()
            ->route('ibu-immunizations.show', $ibuImmunization)
            ->with('success', 'Imunisasi ibu hamil berhasil diperbarui.');
    }

    public function markGiven(IbuImmunization $ibuImmunization): RedirectResponse
    {
        if ($ibuImmunization->status === 'Sudah Diberikan' || $ibuImmunization->tanggal_pemberian !== null) {
            return redirect()
                ->route('reminders.index', ['tab' => 'ibu'])
                ->with('error', 'Riwayat imunisasi ini sudah ditandai diberikan.');
        }

        if ($ibuImmunization->tanggal_jadwal === null && $ibuImmunization->tanggal_imunisasi_berikutnya === null) {
            return redirect()
                ->route('reminders.index', ['tab' => 'ibu'])
                ->with('error', 'Jadwal vaksinasi belum memiliki tanggal pelaksanaan.');
        }

        $ibuImmunization->loadMissing('ibuHamil');
        $attributes = [
            'tanggal_pemberian' => today()->toDateString(),
            'status' => 'Sudah Diberikan',
        ];

        if ($ibuImmunization->usia_kehamilan_saat_imunisasi === null
            && $ibuImmunization->ibuHamil?->status_kehamilan === 'Hamil') {
            $attributes['usia_kehamilan_saat_imunisasi'] = $ibuImmunization->ibuHamil->usia_kehamilan;
        }

        $ibuImmunization->update($attributes);

        return redirect()
            ->route('reminders.index', ['tab' => 'ibu'])
            ->with('success', 'Imunisasi atau vaksinasi ibu ditandai sudah diberikan.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(IbuImmunization $ibuImmunization): RedirectResponse
    {
        if (! $ibuImmunization->delete()) {
            return redirect()
                ->route('ibu-immunizations.index')
                ->with('error', 'Imunisasi ibu hamil gagal dihapus. Silakan coba kembali.');
        }

        return redirect()
            ->route('ibu-immunizations.index')
            ->with('success', 'Imunisasi ibu hamil berhasil dihapus.');
    }
}
