<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Models\User;

class RoleRedirector
{
    public function routeFor(User $user): string
    {
        return $user->roleEnum()?->dashboardRoute() ?? 'home';
    }

    /**
     * @return array<int, string>
     */
    public function internalRoles(): array
    {
        return UserRole::internalValues();
    }

    /**
     * @return array<int, string>
     */
    public function publicRoles(): array
    {
        return UserRole::publicValues();
    }
}
