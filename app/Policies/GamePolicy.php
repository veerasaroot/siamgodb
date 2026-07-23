<?php

namespace App\Policies;

use App\Models\Game;
use App\Models\User;

class GamePolicy
{
    /** เจ้าของเกมเท่านั้นที่แก้ไขได้ (เทียบแบบ cast เป็น int กัน MySQL คืนค่าเป็น string) */
    public function update(User $user, Game $game): bool
    {
        return (int) $user->id === (int) $game->user_id;
    }

    /** เจ้าของเกมเท่านั้นที่ลบได้ */
    public function delete(User $user, Game $game): bool
    {
        return (int) $user->id === (int) $game->user_id;
    }
}
