<?php

namespace App\Policies;

use App\Models\ConsultationAvailabilitySlot;
use App\Models\User;

class ConsultationAvailabilitySlotPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || ($user->isBidan() && $user->bidan !== null);
    }

    public function view(User $user, ConsultationAvailabilitySlot $consultationAvailabilitySlot): bool
    {
        return $user->isAdmin()
            || ($user->isBidan() && $user->bidan?->getKey() === $consultationAvailabilitySlot->bidan_id);
    }

    public function create(User $user): bool
    {
        return $user->isAdmin()
            || ($user->isBidan()
                && $user->bidan?->status_aktif === 'Aktif');
    }

    public function delete(User $user, ConsultationAvailabilitySlot $consultationAvailabilitySlot): bool
    {
        return $consultationAvailabilitySlot->status === ConsultationAvailabilitySlot::STATUS_AVAILABLE
            && (
                $user->isAdmin()
                || ($user->isBidan() && $user->bidan?->getKey() === $consultationAvailabilitySlot->bidan_id)
            );
    }
}
