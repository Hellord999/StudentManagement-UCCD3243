<?php

namespace App\Policies;

use App\Models\Merit;
use App\Models\User;

class MeritPolicy
{
    public function view(User $user, Merit $merit): bool
    {
        return $user->isAdmin() || $user->id === $merit->user_id;
    }

    public function update(User $user, Merit $merit): bool
    {
        return $user->isAdmin() || $user->id === $merit->user_id;
    }

    public function delete(User $user, Merit $merit): bool
    {
        return $user->isAdmin() || $user->id === $merit->user_id;
    }
}
