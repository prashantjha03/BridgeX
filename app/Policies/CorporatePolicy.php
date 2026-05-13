<?php

namespace App\Policies;

use App\Enums\CorporateStatus;
use App\Enums\UserRole;
use App\Models\Corporate;
use App\Models\User;

class CorporatePolicy
{
    public function view(User $user, Corporate $corporate): bool
    {
        return $user->hasRole(UserRole::ADMIN, UserRole::SUPER_ADMIN, UserRole::EMPLOYEE)
            || (string) $corporate->user_id === (string) $user->getKey();
    }

    public function update(User $user, Corporate $corporate): bool
    {
        return $this->view($user, $corporate);
    }

    public function approve(User $user, Corporate $corporate): bool
    {
        return $user->hasRole(UserRole::ADMIN, UserRole::SUPER_ADMIN);
    }

    public function reject(User $user, Corporate $corporate): bool
    {
        return $this->approve($user, $corporate);
    }
}
