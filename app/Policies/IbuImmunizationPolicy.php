<?php

namespace App\Policies;

use App\Models\IbuHamil;
use App\Models\IbuImmunization;
use App\Models\User;

class IbuImmunizationPolicy
{
    public function viewAny(User $user): bool
    {
        return ! $user->isBidan();
    }

    public function view(User $user, IbuImmunization $ibuImmunization): bool
    {
        return $ibuImmunization->ibuHamil !== null && $user->canViewIbuHamil($ibuImmunization->ibuHamil);
    }

    public function create(User $user, ?IbuHamil $ibuHamil = null): bool
    {
        return $user->canManageIbuHamil($ibuHamil);
    }

    public function update(User $user, IbuImmunization $ibuImmunization): bool
    {
        return $ibuImmunization->ibuHamil !== null && $user->canManageIbuHamil($ibuImmunization->ibuHamil);
    }

    public function delete(User $user, IbuImmunization $ibuImmunization): bool
    {
        return $ibuImmunization->ibuHamil !== null && $user->canManageIbuHamil($ibuImmunization->ibuHamil);
    }
}
