<?php

namespace App\Policies;

use App\Models\IbuHamil;
use App\Models\MaternalTetanusStatus;
use App\Models\User;

class MaternalTetanusStatusPolicy
{
    public function viewAny(User $user): bool
    {
        return ! $user->isBidan();
    }

    public function view(User $user, MaternalTetanusStatus $maternalTetanusStatus): bool
    {
        return $maternalTetanusStatus->ibuHamil !== null
            && $user->canViewIbuHamil($maternalTetanusStatus->ibuHamil);
    }

    public function create(User $user, IbuHamil $ibuHamil): bool
    {
        return $user->canManageIbuHamil($ibuHamil);
    }
}
