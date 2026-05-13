<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Enums\RequestStatus;
use App\Models\CollaborationRequest;
use App\Models\Corporate;
use App\Models\Startup;
use App\Models\User;

class CollaborationRequestPolicy
{
    public function create(User $user): bool
    {
        return $user->hasRole(UserRole::CORPORATE);
    }

    public function view(User $user, CollaborationRequest $request): bool
    {
        if ($user->hasRole(UserRole::ADMIN, UserRole::SUPER_ADMIN, UserRole::EMPLOYEE)) {
            return true;
        }

        if ($user->hasRole(UserRole::CORPORATE)) {
            return Corporate::query()
                ->where('user_id', (string) $user->getKey())
                ->where('_id', $request->corporate_id)
                ->exists();
        }

        if ($user->hasRole(UserRole::STARTUP)) {
            return Startup::query()
                ->where('user_id', (string) $user->getKey())
                ->where('_id', $request->startup_id)
                ->exists();
        }

        return false;
    }

    public function respond(User $user, CollaborationRequest $request): bool
    {
        if (! $user->hasRole(UserRole::STARTUP) || $request->status !== RequestStatus::PENDING->value) {
            return false;
        }

        return Startup::query()
            ->where('user_id', (string) $user->getKey())
            ->where('_id', $request->startup_id)
            ->exists();
    }
}
