<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreImmunizationScheduleRequest;
use App\Http\Requests\UpdateImmunizationScheduleRequest;
use App\Models\ImmunizationSchedule;
use App\Models\ImmunizationType;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;

class ImmunizationScheduleController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', ImmunizationSchedule::class);

        $schedules = ImmunizationSchedule::query()
            ->with('immunizationType')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(25);

        return view('admin.immunization_schedules.index', compact('schedules'));
    }

    public function create(): View
    {
        $this->authorize('create', ImmunizationSchedule::class);

        return view('admin.immunization_schedules.create', [
            'schedule' => new ImmunizationSchedule([
                'region' => 'Nasional',
                'age_unit' => 'bulan',
                'record_type' => 'Dasar',
                'source_checked_at' => today(),
                'is_active' => true,
            ]),
            'types' => $this->childTypes(),
        ]);
    }

    public function store(StoreImmunizationScheduleRequest $request): RedirectResponse
    {
        ImmunizationSchedule::query()->create($request->validated());

        return redirect()
            ->route('immunization-schedules.index')
            ->with('success', 'Konfigurasi jadwal imunisasi berhasil ditambahkan.');
    }

    public function edit(ImmunizationSchedule $immunizationSchedule): View
    {
        $this->authorize('update', $immunizationSchedule);

        return view('admin.immunization_schedules.edit', [
            'schedule' => $immunizationSchedule,
            'types' => $this->childTypes(),
        ]);
    }

    public function update(
        UpdateImmunizationScheduleRequest $request,
        ImmunizationSchedule $immunizationSchedule,
    ): RedirectResponse {
        if (! $immunizationSchedule->update($request->validated())) {
            return back()
                ->withInput()
                ->with('error', 'Konfigurasi jadwal gagal diperbarui.');
        }

        return redirect()
            ->route('immunization-schedules.index')
            ->with('success', 'Konfigurasi jadwal imunisasi berhasil diperbarui.');
    }

    /**
     * @return Collection<int, ImmunizationType>
     */
    private function childTypes(): Collection
    {
        return ImmunizationType::query()
            ->where('category', 'balita')
            ->orderBy('name')
            ->get();
    }
}
