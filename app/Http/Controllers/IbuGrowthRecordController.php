<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreIbuGrowthRecordRequest;
use App\Http\Requests\UpdateIbuGrowthRecordRequest;
use App\Models\IbuGrowthRecord;
use App\Models\IbuHamil;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class IbuGrowthRecordController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $status = $request->string('status')->toString();
        $ibuHamilId = $request->integer('ibu_hamil_id');
        $sort = $request->string('sort')->toString();

        $ibuGrowthRecords = IbuGrowthRecord::query()
            ->with('ibuHamil')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->whereHas('ibuHamil', function (Builder $ibuQuery) use ($search): void {
                    $ibuQuery->where('nama_ibu', 'like', '%'.$search.'%')
                        ->orWhere('nik_ibu', 'like', '%'.$search.'%');
                });
            })
            ->when(in_array($status, ['Normal', 'Risiko KEK', 'KEK'], true),
                fn (Builder $query) => $query->where('status_gizi', $status))
            ->when($ibuHamilId > 0,
                fn (Builder $query) => $query->where('ibu_hamil_id', $ibuHamilId))
            ->when($sort === 'nama_ibu', function (Builder $query): void {
                $query->leftJoin('ibu_hamils', 'ibu_hamils.id', '=', 'ibu_growth_records.ibu_hamil_id')
                    ->orderBy('ibu_hamils.nama_ibu')
                    ->select('ibu_growth_records.*');
            })
            ->when($sort === 'tanggal_terbaru', fn (Builder $query) => $query->latest('tanggal_pemeriksaan')->latest('id'))
            ->when($sort === 'tanggal_terlama', fn (Builder $query) => $query->oldest('tanggal_pemeriksaan')->oldest('id'))
            ->when($sort === 'berat_tertinggi', fn (Builder $query) => $query->orderByDesc('berat_badan'))
            ->when($sort === 'berat_terendah', fn (Builder $query) => $query->orderBy('berat_badan'))
            ->when(! in_array($sort, ['nama_ibu', 'tanggal_terbaru', 'tanggal_terlama', 'berat_tertinggi', 'berat_terendah'], true),
                fn (Builder $query) => $query->latest('tanggal_pemeriksaan')->latest('id'))
            ->paginate(10)
            ->withQueryString();

        $ibuHamils = IbuHamil::query()->orderBy('nama_ibu')->get();

        return view('ibu_growth_records.index', compact(
            'ibuGrowthRecords',
            'search',
            'status',
            'ibuHamilId',
            'sort',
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

        return view('ibu_growth_records.create', compact('ibuHamils', 'selectedIbuHamilId'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreIbuGrowthRecordRequest $request): RedirectResponse
    {
        $ibuGrowthRecord = IbuGrowthRecord::create($request->validated());

        return redirect()
            ->route('ibu-growth-records.show', $ibuGrowthRecord)
            ->with('success', 'Catatan gizi ibu hamil berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(IbuGrowthRecord $ibuGrowthRecord): View
    {
        $ibuGrowthRecord->load('ibuHamil');

        return view('ibu_growth_records.show', compact('ibuGrowthRecord'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(IbuGrowthRecord $ibuGrowthRecord): View
    {
        $ibuHamils = IbuHamil::query()->orderBy('nama_ibu')->get();
        $selectedIbuHamilId = $ibuGrowthRecord->ibu_hamil_id;
        $ibuGrowthRecord->load('ibuHamil');

        return view('ibu_growth_records.edit', compact(
            'ibuGrowthRecord',
            'ibuHamils',
            'selectedIbuHamilId',
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateIbuGrowthRecordRequest $request, IbuGrowthRecord $ibuGrowthRecord): RedirectResponse
    {
        if (! $ibuGrowthRecord->update($request->validated())) {
            return back()->withInput()->with('error', 'Catatan gizi ibu hamil gagal diperbarui. Silakan coba kembali.');
        }

        return redirect()
            ->route('ibu-growth-records.show', $ibuGrowthRecord)
            ->with('success', 'Catatan gizi ibu hamil berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(IbuGrowthRecord $ibuGrowthRecord): RedirectResponse
    {
        if (! $ibuGrowthRecord->delete()) {
            return redirect()
                ->route('ibu-growth-records.index')
                ->with('error', 'Catatan gizi ibu hamil gagal dihapus. Silakan coba kembali.');
        }

        return redirect()
            ->route('ibu-growth-records.index')
            ->with('success', 'Catatan gizi ibu hamil berhasil dihapus.');
    }
}
