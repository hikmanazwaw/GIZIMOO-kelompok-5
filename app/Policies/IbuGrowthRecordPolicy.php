<?php

namespace App\Policies;

use App\Models\IbuGrowthRecord;
use App\Models\IbuHamil;
use App\Models\User;

class IbuGrowthRecordPolicy
{
    public function viewAny(User $user): bool
    {
        return ! $user->isBidan();
    }

    public function view(User $user, IbuGrowthRecord $ibuGrowthRecord): bool
    {
        return $ibuGrowthRecord->ibuHamil !== null && $user->canViewIbuHamil($ibuGrowthRecord->ibuHamil);
    }

    public function create(User $user, ?IbuHamil $ibuHamil = null): bool
    {
        return $user->canManageIbuHamil($ibuHamil);
    }

    public function update(User $user, IbuGrowthRecord $ibuGrowthRecord): bool
    {
        return $ibuGrowthRecord->ibuHamil !== null && $user->canManageIbuHamil($ibuGrowthRecord->ibuHamil);
    }

    public function delete(User $user, IbuGrowthRecord $ibuGrowthRecord): bool
    {
        return $ibuGrowthRecord->ibuHamil !== null && $user->canManageIbuHamil($ibuGrowthRecord->ibuHamil);
    }
}
