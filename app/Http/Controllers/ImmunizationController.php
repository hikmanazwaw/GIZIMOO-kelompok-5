<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreImmunizationRequest;
use App\Http\Requests\UpdateImmunizationRequest;
use App\Models\Balita;
use App\Models\Immunization;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ImmunizationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $status = $request->string('status')->toString();
        $jenis = $request->string('jenis_imunisasi')->trim()->toString();
        $sort = $request->string('sort')->toString();

        $immunizations = Immunization::query()
            ->with('balita')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->whereHas('balita', function (Builder $balitaQuery) use ($search): void {
                        $balitaQuery->where('nama_anak', 'like', '%'.$search.'%')
                            ->orWhere('nik_anak', 'like', '%'.$search.'%');
                    })
                        ->orWhere('nama_imunisasi', 'like', '%'.$search.'%')
                        ->orWhereDate('tanggal_pemberian', $search);
                });
            })
            ->when(in_array($status, ['Sudah Diberikan', 'Terjadwal', 'Terlambat'], true), function (Builder $query) use ($status): void {
                $query->where('status', $status);
            })
            ->when($jenis !== '', function (Builder $query) use ($jenis): void {
                $query->where('jenis_imunisasi', $jenis);
            })
            ->when($sort === 'jadwal', function (Builder $query): void {
                $query->orderBy('tanggal_imunisasi_berikutnya')->orderByDesc('id');
            }, function (Builder $query): void {
                $query->latest('tanggal_pemberian')->latest('id');
            })
            ->paginate(10)
            ->withQueryString();

        $jenisOptions = Immunization::query()
            ->select('jenis_imunisasi')
            ->distinct()
            ->orderBy('jenis_imunisasi')
            ->pluck('jenis_imunisasi');

        return view('immunizations.index', compact(
            'immunizations',
            'search',
            'status',
            'jenis',
            'sort',
            'jenisOptions',
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        $balitas = Balita::query()->orderBy('nama_anak')->get();
        $selectedBalitaId = $request->integer('balita_id') ?: null;

        return view('immunizations.create', compact('balitas', 'selectedBalitaId'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreImmunizationRequest $request): RedirectResponse
    {
        $immunization = Immunization::create($request->validated());

        return redirect()
            ->route('immunizations.show', $immunization)
            ->with('success', 'Riwayat imunisasi berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Immunization $immunization): View
    {
        $immunization->load('balita');

        return view('immunizations.show', compact('immunization'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Immunization $immunization): View
    {
        $balitas = Balita::query()->orderBy('nama_anak')->get();
        $selectedBalitaId = $immunization->balita_id;
        $immunization->load('balita');

        return view('immunizations.edit', compact('immunization', 'balitas', 'selectedBalitaId'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateImmunizationRequest $request, Immunization $immunization): RedirectResponse
    {
        if (! $immunization->update($request->validated())) {
            return back()
                ->withInput()
                ->with('error', 'Riwayat imunisasi gagal diperbarui. Silakan coba kembali.');
        }

        return redirect()
            ->route('immunizations.show', $immunization)
            ->with('success', 'Riwayat imunisasi berhasil diperbarui.');
    }

    public function markGiven(Immunization $immunization): RedirectResponse
    {
        if ($immunization->status === 'Sudah Diberikan' || $immunization->tanggal_pemberian !== null) {
            return redirect()
                ->route('reminders.index', ['tab' => 'balita'])
                ->with('error', 'Riwayat imunisasi ini sudah ditandai diberikan.');
        }

        if ($immunization->tanggal_jadwal === null && $immunization->tanggal_imunisasi_berikutnya === null) {
            return redirect()
                ->route('reminders.index', ['tab' => 'balita'])
                ->with('error', 'Jadwal imunisasi belum memiliki tanggal pelaksanaan.');
        }

        $immunization->loadMissing('balita');
        $attributes = [
            'tanggal_pemberian' => today()->toDateString(),
            'status' => 'Sudah Diberikan',
        ];

        if ($immunization->usia_pemberian === null && $immunization->balita !== null) {
            $age = $immunization->balita->tanggal_lahir->diff(today());
            $attributes['usia_pemberian'] = sprintf('%d bulan', ($age->y * 12) + $age->m);
        }

        $immunization->update($attributes);

        return redirect()
            ->route('reminders.index', ['tab' => 'balita'])
            ->with('success', 'Imunisasi balita ditandai sudah diberikan.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Immunization $immunization): RedirectResponse
    {
        if (! $immunization->delete()) {
            return redirect()
                ->route('immunizations.index')
                ->with('error', 'Riwayat imunisasi gagal dihapus. Silakan coba kembali.');
        }

        return redirect()
            ->route('immunizations.index')
            ->with('success', 'Riwayat imunisasi berhasil dihapus.');
    }
}
