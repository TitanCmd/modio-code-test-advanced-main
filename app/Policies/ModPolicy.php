<?php

namespace App\Policies;

use App\Models\Mod;
use App\Models\User;

class ModPolicy
{
    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Mod $mod): bool
    {
        return $user->id === $mod->user_id || $user->id === $mod->game->user_id;
    }

    public function delete(User $user, Mod $mod): bool
    {
        return $user->id === $mod->user_id || $user->id === $mod->game->user_id;
    }
}
