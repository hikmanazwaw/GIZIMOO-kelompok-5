<?php

namespace App\Policies;

use App\Models\Bidan;
use App\Models\User;

class BidanPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Bidan $bidan): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Bidan $bidan): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Bidan $bidan): bool
    {
        return $user->isAdmin();
    }
}
