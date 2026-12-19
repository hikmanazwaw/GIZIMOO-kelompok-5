<?php

namespace App\Policies;

use App\Models\ImmunizationSchedule;
use App\Models\User;

class ImmunizationSchedulePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, ImmunizationSchedule $immunizationSchedule): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, ImmunizationSchedule $immunizationSchedule): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, ImmunizationSchedule $immunizationSchedule): bool
    {
        return $user->isAdmin() && ! $immunizationSchedule->immunizations()->exists();
    }
}
