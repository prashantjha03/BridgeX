<?php

namespace App\Repositories;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class UserRepository
{
    public function findByEmail(string $email): ?User
    {
        return User::query()
            ->where('email', Str::lower($email))
            ->first();
    }

    public function find(string $id): ?User
    {
        return User::query()->find($id);
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return User::query()
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    public function count(): int
    {
        return User::query()->count();
    }

    /**
     * @return Collection<string, int>
     */
    public function countByRole(): Collection
    {
        return User::query()
            ->get()
            ->groupBy('role')
            ->map(fn (Collection $users) => $users->count());
    }

    public function updateRole(User $user, UserRole $role): User
    {
        $user->forceFill(['role' => $role->value])->save();

        return $user->refresh();
    }

    public function touchLastLogin(User $user): void
    {
        $user->forceFill(['last_login_at' => now()])->save();
    }
}
