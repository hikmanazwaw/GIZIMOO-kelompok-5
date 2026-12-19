<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreConsultationAvailabilitySlotRequest;
use App\Models\Bidan;
use App\Models\ConsultationAvailabilitySlot;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ConsultationAvailabilitySlotController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', ConsultationAvailabilitySlot::class);
        $user = $request->user();
        $slotsQuery = ConsultationAvailabilitySlot::query()->with('bidan');

        if ($user->isBidan()) {
            $slotsQuery->where('bidan_id', $user->bidan->getKey());
        }

        $slots = $slotsQuery->orderBy('starts_at')->paginate(20)->withQueryString();
        $bidans = $user->isAdmin()
            ? Bidan::query()->aktif()->orderBy('nama_bidan')->get()
            : collect();

        return view('consultations.availability', compact('slots', 'bidans'));
    }

    public function store(StoreConsultationAvailabilitySlotRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $user = $request->user();
        $bidanId = $user->isAdmin()
            ? (int) $data['bidan_id']
            : (int) $user->bidan->getKey();

        DB::transaction(function () use ($data, $user, $bidanId): void {
            Bidan::query()->whereKey($bidanId)->lockForUpdate()->firstOrFail();
            $overlaps = ConsultationAvailabilitySlot::query()
                ->where('bidan_id', $bidanId)
                ->where('starts_at', '<', $data['ends_at'])
                ->where('ends_at', '>', $data['starts_at'])
                ->exists();

            if ($overlaps) {
                throw ValidationException::withMessages([
                    'starts_at' => 'Waktu ini bertumpang tindih dengan slot bidan yang sudah tersimpan.',
                ]);
            }

            ConsultationAvailabilitySlot::query()->create([
                'bidan_id' => $bidanId,
                'created_by_user_id' => $user->getKey(),
                'starts_at' => $data['starts_at'],
                'ends_at' => $data['ends_at'],
                'status' => ConsultationAvailabilitySlot::STATUS_AVAILABLE,
            ]);
        });

        return redirect()
            ->route('consultation-availability.index')
            ->with('success', 'Waktu konsultasi berhasil ditambahkan sebagai slot tersedia.');
    }

    public function destroy(
        Request $request,
        ConsultationAvailabilitySlot $consultationAvailabilitySlot,
    ): RedirectResponse {
        $this->authorize('delete', $consultationAvailabilitySlot);

        if (! $consultationAvailabilitySlot->delete()) {
            return back()->with('error', 'Slot waktu gagal dihapus.');
        }

        return back()->with('success', 'Slot yang belum dipesan berhasil dihapus.');
    }
}
