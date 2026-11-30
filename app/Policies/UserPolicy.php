<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('manageUsers');
    }

    public function update(User $user, User $target): bool
    {
        return $user->can('manageUsers');
    }

    public function delete(User $user, User $target): bool
    {
        return $user->can('manageUsers') && $user->id !== $target->id;
    }
}
