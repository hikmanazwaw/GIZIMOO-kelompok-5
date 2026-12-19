<?php

namespace App\Policies;

use App\Models\ConsultationCategory;
use App\Models\User;

class ConsultationCategoryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, ConsultationCategory $consultationCategory): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, ConsultationCategory $consultationCategory): bool
    {
        return $user->isAdmin();
    }
}
