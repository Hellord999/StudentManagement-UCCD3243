<?php

namespace App\Policies;

use App\Models\Achievement;
use App\Models\User;

class AchievementPolicy
{
    public function view(User $user, Achievement $achievement): bool
    {
        return $user->is_admin || $user->id === $achievement->user_id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Achievement $achievement): bool
    {
        return $user->is_admin || $user->id === $achievement->user_id;
    }

    public function delete(User $user, Achievement $achievement): bool
    {
        return $user->is_admin || $user->id === $achievement->user_id;
    }
}
