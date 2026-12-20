<?php

namespace App\Services;

use App\Models\Consultation;
use App\Models\ConsultationAvailabilitySlot;
use App\Models\ConsultationSchedule;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ConsultationScheduleManager
{
    public function request(
        Consultation $consultation,
        ConsultationAvailabilitySlot $slot,
        ?User $requester,
        string $method,
    ): ConsultationSchedule {
        return DB::transaction(function () use ($consultation, $slot, $requester, $method): ConsultationSchedule {
            if ($slot->bidan_id !== $consultation->bidan_id) {
                throw ValidationException::withMessages([
                    'availability_slot_id' => 'Pilih slot dari bidan yang menangani konsultasi ini.',
                ]);
            }

            $claimed = ConsultationAvailabilitySlot::query()
                ->whereKey($slot->getKey())
                ->where('status', ConsultationAvailabilitySlot::STATUS_AVAILABLE)
                ->update(['status' => ConsultationAvailabilitySlot::STATUS_REQUESTED]);

            if ($claimed !== 1) {
                throw ValidationException::withMessages([
                    'availability_slot_id' => 'Slot tersebut baru saja dipesan. Pilih waktu lain.',
                ]);
            }

            return $consultation->schedules()->create([
                'availability_slot_id' => $slot->getKey(),
                'requested_by_user_id' => $requester?->getKey(),
                'starts_at' => $slot->starts_at,
                'ends_at' => $slot->ends_at,
                'method' => $method,
                'status' => ConsultationSchedule::STATUS_PENDING,
            ]);
        });
    }

    public function respond(
        ConsultationSchedule $schedule,
        User $responder,
        string $action,
        ?ConsultationAvailabilitySlot $replacementSlot = null,
        ?string $responseNote = null,
    ): ConsultationSchedule {
        return DB::transaction(function () use ($schedule, $responder, $action, $replacementSlot, $responseNote): ConsultationSchedule {
            $schedule = ConsultationSchedule::query()
                ->with('consultation')
                ->lockForUpdate()
                ->findOrFail($schedule->getKey());

            if ($schedule->status !== ConsultationSchedule::STATUS_PENDING) {
                throw ValidationException::withMessages([
                    'action' => 'Permintaan jadwal ini sudah ditanggapi.',
                ]);
            }

            if ($action === 'confirm') {
                $this->changeSlotStatus(
                    $schedule->availability_slot_id,
                    ConsultationAvailabilitySlot::STATUS_REQUESTED,
                    ConsultationAvailabilitySlot::STATUS_BOOKED,
                );
                $schedule->update([
                    'status' => ConsultationSchedule::STATUS_CONFIRMED,
                    'responded_by_user_id' => $responder->getKey(),
                    'responded_at' => now(),
                    'response_note' => $responseNote,
                ]);
                $schedule->consultation->update(['status' => Consultation::STATUS_SCHEDULED]);

                return $schedule->refresh();
            }

            if ($action === 'decline') {
                $this->changeSlotStatus(
                    $schedule->availability_slot_id,
                    ConsultationAvailabilitySlot::STATUS_REQUESTED,
                    ConsultationAvailabilitySlot::STATUS_AVAILABLE,
                );
                $schedule->update([
                    'status' => ConsultationSchedule::STATUS_DECLINED,
                    'responded_by_user_id' => $responder->getKey(),
                    'responded_at' => now(),
                    'response_note' => $responseNote,
                ]);

                return $schedule->refresh();
            }

            if (
                $action !== 'reschedule'
                || $replacementSlot === null
                || $replacementSlot->bidan_id !== $schedule->consultation->bidan_id
            ) {
                throw ValidationException::withMessages([
                    'availability_slot_id' => 'Pilih slot pengganti yang tersedia dari bidan ini.',
                ]);
            }

            $this->changeSlotStatus(
                $replacementSlot->getKey(),
                ConsultationAvailabilitySlot::STATUS_AVAILABLE,
                ConsultationAvailabilitySlot::STATUS_BOOKED,
            );
            $this->changeSlotStatus(
                $schedule->availability_slot_id,
                ConsultationAvailabilitySlot::STATUS_REQUESTED,
                ConsultationAvailabilitySlot::STATUS_AVAILABLE,
            );

            $schedule->update([
                'status' => ConsultationSchedule::STATUS_RESCHEDULED,
                'responded_by_user_id' => $responder->getKey(),
                'responded_at' => now(),
                'response_note' => $responseNote,
            ]);
            $replacementSchedule = $schedule->consultation->schedules()->create([
                'availability_slot_id' => $replacementSlot->getKey(),
                'requested_by_user_id' => $schedule->requested_by_user_id,
                'responded_by_user_id' => $responder->getKey(),
                'starts_at' => $replacementSlot->starts_at,
                'ends_at' => $replacementSlot->ends_at,
                'method' => $schedule->method,
                'status' => ConsultationSchedule::STATUS_CONFIRMED,
                'response_note' => $responseNote,
                'responded_at' => now(),
            ]);
            $schedule->consultation->update(['status' => Consultation::STATUS_SCHEDULED]);

            return $replacementSchedule;
        });
    }

    private function changeSlotStatus(int $slotId, string $from, string $to): void
    {
        $updated = ConsultationAvailabilitySlot::query()
            ->whereKey($slotId)
            ->where('status', $from)
            ->update(['status' => $to]);

        if ($updated !== 1) {
            throw ValidationException::withMessages([
                'availability_slot_id' => 'Status slot berubah. Muat ulang halaman dan coba kembali.',
            ]);
        }
    }
}
