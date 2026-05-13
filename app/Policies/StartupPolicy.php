<?php

namespace App\Policies;

use App\Enums\StartupStatus;
use App\Enums\UserRole;
use App\Models\Startup;
use App\Models\User;

class StartupPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(UserRole::ADMIN, UserRole::SUPER_ADMIN, UserRole::EMPLOYEE, UserRole::CORPORATE);
    }

    public function view(User $user, Startup $startup): bool
    {
        if ($user->hasRole(UserRole::ADMIN, UserRole::SUPER_ADMIN, UserRole::EMPLOYEE)) {
            return true;
        }

        if ($user->hasRole(UserRole::STARTUP)) {
            return (string) $startup->user_id === (string) $user->getKey();
        }

        return $user->hasRole(UserRole::CORPORATE) && $startup->status === StartupStatus::APPROVED->value;
    }

    public function approve(User $user, Startup $startup): bool
    {
        return $user->hasRole(UserRole::ADMIN, UserRole::SUPER_ADMIN);
    }

    public function reject(User $user, Startup $startup): bool
    {
        return $this->approve($user, $startup);
    }

    public function update(User $user, Startup $startup): bool
    {
        return $user->hasRole(UserRole::ADMIN, UserRole::SUPER_ADMIN)
            || ((string) $startup->user_id === (string) $user->getKey());
    }
}
