<?php

namespace App\Policies;

use App\Models\IbuHamil;
use App\Models\User;

class IbuHamilPolicy
{
    public function viewAny(User $user): bool
    {
        return ! $user->isBidan();
    }

    public function view(User $user, IbuHamil $ibuHamil): bool
    {
        return $user->canViewIbuHamil($ibuHamil);
    }

    public function create(User $user): bool
    {
        return $user->canManageIbuHamil();
    }

    public function update(User $user, IbuHamil $ibuHamil): bool
    {
        return $user->canManageIbuHamil($ibuHamil);
    }

    public function delete(User $user, IbuHamil $ibuHamil): bool
    {
        return $user->canManageIbuHamil($ibuHamil);
    }
}
