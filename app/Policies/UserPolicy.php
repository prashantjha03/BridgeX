<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(UserRole::ADMIN, UserRole::SUPER_ADMIN, UserRole::EMPLOYEE);
    }

    public function updateRole(User $user, User $target): bool
    {
        return $user->hasRole(UserRole::SUPER_ADMIN) && ! $user->is($target);
    }
}
