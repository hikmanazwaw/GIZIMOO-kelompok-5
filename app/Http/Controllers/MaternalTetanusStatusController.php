<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMaternalTetanusStatusRequest;
use App\Models\IbuHamil;
use App\Models\MaternalTetanusStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;

class MaternalTetanusStatusController extends Controller
{
    public function store(
        StoreMaternalTetanusStatusRequest $request,
        int $ibu_hamil,
    ): RedirectResponse {
        $ibuHamil = IbuHamil::query()->findOrFail($ibu_hamil);
        $this->authorize('create', [MaternalTetanusStatus::class, $ibuHamil]);

        $attributes = $request->validated();
        $attributes['ibu_hamil_id'] = $ibuHamil->getKey();
        $attributes['recorded_by_user_id'] = $request->user()->getKey();
        $attributes['verified_at'] = ! empty($attributes['verified_bidan_id'])
            ? Carbon::now()
            : null;

        MaternalTetanusStatus::query()->create($attributes);

        return redirect()
            ->route('immunization-timelines.mother', $ibuHamil)
            ->with('success', 'Skrining imunisasi tetanus berhasil dicatat.');
    }
}
