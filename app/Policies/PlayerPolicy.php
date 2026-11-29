<?php

namespace App\Policies;

use App\Models\Player;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PlayerPolicy
{
    public function create(User $user): bool
    {
        return $user->can('createPlayer');
    }

    public function update(User $user, Player $player): Response
    {
        if ($user->can('updatePlayer')) {
            return Response::allow();
        }

        return $user->can('updateOwnPlayer') && $player->user_id === $user->id
            ? Response::allow()
            : Response::deny('Редагувати можна лише власних гравців.');
    }

    public function delete(User $user, Player $player): bool
    {
        return $user->can('deletePlayer');
    }
}
