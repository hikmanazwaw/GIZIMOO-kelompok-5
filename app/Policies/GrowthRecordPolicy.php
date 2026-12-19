<?php

namespace App\Policies;

use App\Models\Balita;
use App\Models\GrowthRecord;
use App\Models\User;

class GrowthRecordPolicy
{
    public function viewAny(User $user): bool
    {
        return ! $user->isBidan();
    }

    public function view(User $user, GrowthRecord $growthRecord): bool
    {
        return $growthRecord->balita !== null && $user->canViewBalita($growthRecord->balita);
    }

    public function create(User $user, ?Balita $balita = null): bool
    {
        return $user->canManageBalita($balita);
    }

    public function update(User $user, GrowthRecord $growthRecord): bool
    {
        return $growthRecord->balita !== null && $user->canManageBalita($growthRecord->balita);
    }

    public function delete(User $user, GrowthRecord $growthRecord): bool
    {
        return $growthRecord->balita !== null && $user->canManageBalita($growthRecord->balita);
    }
}
