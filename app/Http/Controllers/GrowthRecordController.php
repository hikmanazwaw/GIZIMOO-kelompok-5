<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGrowthRecordRequest;
use App\Http\Requests\UpdateGrowthRecordRequest;
use App\Models\Balita;
use App\Models\GrowthRecord;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class GrowthRecordController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $status = $request->string('status')->toString();
        $statuses = ['Gizi baik', 'Gizi kurang', 'Gizi buruk', 'Gizi lebih'];

        $growthRecords = GrowthRecord::query()
            ->with('balita')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->whereHas('balita', function (Builder $balitaQuery) use ($search): void {
                        $balitaQuery->where('nama_anak', 'like', '%'.$search.'%')
                            ->orWhere('nik_anak', 'like', '%'.$search.'%');
                    })->orWhereDate('tanggal_pemeriksaan', $search);
                });
            })
            ->when(in_array($status, $statuses, true), function (Builder $query) use ($status): void {
                $query->where('status_gizi', $status);
            })
            ->latest('tanggal_pemeriksaan')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('growth_records.index', compact('growthRecords', 'search', 'status', 'statuses'));
    }

    public function create(Request $request): View
    {
        $balitas = Balita::query()->orderBy('nama_anak')->get();
        $selectedBalitaId = $request->integer('balita_id') ?: null;
        $growthRecord = null;

        return view('growth_records.create', compact('balitas', 'selectedBalitaId', 'growthRecord'));
    }

    public function store(StoreGrowthRecordRequest $request): RedirectResponse
    {
        $growthRecord = GrowthRecord::create($request->validated());

        return redirect()
            ->route('growth-records.show', $growthRecord)
            ->with('success', 'Catatan gizi berhasil ditambahkan.');
    }

    public function show(GrowthRecord $growthRecord): View
    {
        $growthRecord->load('balita');

        return view('growth_records.show', compact('growthRecord'));
    }

    public function edit(GrowthRecord $growthRecord): View
    {
        $balitas = Balita::query()->orderBy('nama_anak')->get();
        $selectedBalitaId = $growthRecord->balita_id;

        return view('growth_records.edit', compact('growthRecord', 'balitas', 'selectedBalitaId'));
    }

    public function update(UpdateGrowthRecordRequest $request, GrowthRecord $growthRecord): RedirectResponse
    {
        if (! $growthRecord->update($request->validated())) {
            return back()
                ->withInput()
                ->with('error', 'Catatan gizi gagal diperbarui. Silakan coba kembali.');
        }

        return redirect()
            ->route('growth-records.show', $growthRecord)
            ->with('success', 'Catatan gizi berhasil diperbarui.');
    }

    public function destroy(GrowthRecord $growthRecord): RedirectResponse
    {
        if (! $growthRecord->delete()) {
            return redirect()
                ->route('growth-records.index')
                ->with('error', 'Catatan gizi gagal dihapus. Silakan coba kembali.');
        }

        return redirect()
            ->route('growth-records.index')
            ->with('success', 'Catatan gizi berhasil dihapus.');
    }
}
