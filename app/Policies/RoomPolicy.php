<?php

namespace App\Policies;

use App\Models\Room;
use App\Models\User;

class RoomPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['manager', 'admin']);
    }

    public function create(User $user): bool
    {
        return $user->can('createRoom');
    }

    public function update(User $user, Room $room): bool
    {
        return $user->can('updateRoom');
    }

    public function delete(User $user, Room $room): bool
    {
        return $user->can('deleteRoom');
    }
}
