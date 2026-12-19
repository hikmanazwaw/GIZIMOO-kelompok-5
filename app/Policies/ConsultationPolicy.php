<?php

namespace App\Policies;

use App\Models\Consultation;
use App\Models\User;

class ConsultationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isBidan() || $user->isKeluarga();
    }

    public function view(User $user, Consultation $consultation): bool
    {
        return $user->isAdmin()
            || ($user->isKeluarga() && $consultation->family_user_id === $user->getKey())
            || ($user->isBidan() && $user->bidan?->getKey() === $consultation->bidan_id);
    }

    public function create(User $user): bool
    {
        return $user->isKeluarga();
    }

    public function update(User $user, Consultation $consultation): bool
    {
        return $this->respond($user, $consultation);
    }

    public function respond(User $user, Consultation $consultation): bool
    {
        return $user->isAdmin()
            || ($user->isBidan() && $user->bidan?->getKey() === $consultation->bidan_id);
    }

    public function sendMessage(User $user, Consultation $consultation): bool
    {
        return $consultation->status !== Consultation::STATUS_COMPLETED
            && $consultation->status !== Consultation::STATUS_DECLINED
            && (
                ($user->isKeluarga() && $consultation->family_user_id === $user->getKey())
                || ($user->isBidan() && $user->bidan?->getKey() === $consultation->bidan_id)
            );
    }

    public function requestSchedule(User $user, Consultation $consultation): bool
    {
        return $user->isKeluarga()
            && $consultation->family_user_id === $user->getKey()
            && in_array($consultation->status, [
                Consultation::STATUS_PENDING,
                Consultation::STATUS_ACCEPTED,
            ], true)
            && ! $consultation->schedules()
                ->whereIn('status', ['pending', 'confirmed'])
                ->exists();
    }
}
