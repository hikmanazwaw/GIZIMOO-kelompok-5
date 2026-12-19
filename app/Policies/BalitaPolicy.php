<?php

namespace App\Policies;

use App\Models\Balita;
use App\Models\User;

class BalitaPolicy
{
    public function viewAny(User $user): bool
    {
        return ! $user->isBidan();
    }

    public function view(User $user, Balita $balita): bool
    {
        return $user->canViewBalita($balita);
    }

    public function create(User $user): bool
    {
        return $user->canManageBalita();
    }

    public function update(User $user, Balita $balita): bool
    {
        return $user->canManageBalita($balita);
    }

    public function delete(User $user, Balita $balita): bool
    {
        return $user->canManageBalita($balita);
    }
}
