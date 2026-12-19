<?php

namespace App\Policies;

use App\Models\Balita;
use App\Models\Immunization;
use App\Models\User;

class ImmunizationPolicy
{
    public function viewAny(User $user): bool
    {
        return ! $user->isBidan();
    }

    public function view(User $user, Immunization $immunization): bool
    {
        return $immunization->balita !== null && $user->canViewBalita($immunization->balita);
    }

    public function create(User $user, ?Balita $balita = null): bool
    {
        return $user->canManageBalita($balita);
    }

    public function update(User $user, Immunization $immunization): bool
    {
        return $immunization->balita !== null && $user->canManageBalita($immunization->balita);
    }

    public function delete(User $user, Immunization $immunization): bool
    {
        return $immunization->balita !== null && $user->canManageBalita($immunization->balita);
    }
}
