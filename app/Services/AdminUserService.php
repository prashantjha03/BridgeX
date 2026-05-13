<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Validation\ValidationException;

class AdminUserService
{
    public function __construct(private readonly UserRepository $users)
    {
    }

    public function updateRole(User $actor, User $target, UserRole $role): User
    {
        if ($actor->is($target)) {
            throw ValidationException::withMessages([
                'role' => 'You cannot change your own role from this screen.',
            ]);
        }

        if ($target->hasRole(UserRole::SUPER_ADMIN) && ! $actor->hasRole(UserRole::SUPER_ADMIN)) {
            throw ValidationException::withMessages([
                'role' => 'Only a super admin can modify another super admin.',
            ]);
        }

        return $this->users->updateRole($target, $role);
    }
}
