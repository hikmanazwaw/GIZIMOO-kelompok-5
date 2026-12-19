<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreConsultationScheduleRequest;
use App\Models\Consultation;
use App\Models\ConsultationAvailabilitySlot;
use App\Models\ConsultationSchedule;
use App\Notifications\ConsultationActivityNotification as ConsultationNotification;
use App\Services\ConsultationScheduleManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ConsultationScheduleController extends Controller
{
    public function store(
        StoreConsultationScheduleRequest $request,
        Consultation $consultation,
        ConsultationScheduleManager $scheduleManager,
    ): RedirectResponse {
        $slot = ConsultationAvailabilitySlot::query()->findOrFail($request->integer('availability_slot_id'));
        $scheduleManager->request($consultation, $slot, $request->user(), $request->validated('method'));
        $consultation->load('bidan.user');
        $consultation->bidan->user?->notify(new ConsultationNotification(
            'Permintaan waktu konsultasi baru',
            $consultation->getKey(),
        ));

        return back()->with('success', 'Permintaan jadwal tersimpan dan menunggu konfirmasi bidan.');
    }

    public function respond(
        Request $request,
        ConsultationSchedule $consultationSchedule,
        ConsultationScheduleManager $scheduleManager,
    ): RedirectResponse {
        $consultationSchedule->loadMissing('consultation');
        $this->authorize('respond', $consultationSchedule->consultation);
        $data = $request->validate([
            'action' => ['required', Rule::in(['confirm', 'decline', 'reschedule'])],
            'availability_slot_id' => [
                'required_if:action,reschedule',
                'nullable',
                'integer',
                Rule::exists('consultation_availability_slots', 'id')
                    ->where('status', ConsultationAvailabilitySlot::STATUS_AVAILABLE),
            ],
            'response_note' => ['nullable', 'string', 'max:1000'],
        ]);
        $replacementSlot = isset($data['availability_slot_id'])
            ? ConsultationAvailabilitySlot::query()->findOrFail($data['availability_slot_id'])
            : null;

        if (
            $replacementSlot !== null
            && $replacementSlot->bidan_id !== $consultationSchedule->consultation->bidan_id
        ) {
            throw ValidationException::withMessages([
                'availability_slot_id' => 'Pilih slot dari bidan yang menangani konsultasi ini.',
            ]);
        }

        $scheduleManager->respond(
            $consultationSchedule,
            $request->user(),
            $data['action'],
            $replacementSlot,
            $data['response_note'] ?? null,
        );
        $consultationSchedule->consultation->load('familyUser');
        $consultationSchedule->consultation->familyUser?->notify(new ConsultationNotification(
            'Jadwal konsultasi diperbarui',
            $consultationSchedule->consultation_id,
        ));

        return back()->with('success', 'Tanggapan jadwal berhasil disimpan.');
    }
}
