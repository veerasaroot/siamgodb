<?php

namespace App\Policies;

use App\Models\Game;
use App\Models\User;

class GamePolicy
{
    /** เจ้าของเกมเท่านั้นที่แก้ไขได้ */
    public function update(User $user, Game $game): bool
    {
        return $user->id === $game->user_id;
    }

    /** เจ้าของเกมเท่านั้นที่ลบได้ */
    public function delete(User $user, Game $game): bool
    {
        return $user->id === $game->user_id;
    }
}
