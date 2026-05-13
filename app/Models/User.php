<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Notifications\Notifiable;
use MongoDB\Laravel\Auth\User as Authenticatable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $connection = 'mongodb';

    protected $table = 'users';

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
        'email_verified_at',
        'last_login_at',
    ];

    /**
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function startupProfile(): HasOne
    {
        return $this->hasOne(Startup::class, 'user_id');
    }

    public function corporateProfile(): HasOne
    {
        return $this->hasOne(Corporate::class, 'user_id');
    }

    public function roleValue(): ?string
    {
        $role = $this->getAttribute('role');

        return is_string($role) && $role !== '' ? $role : null;
    }

    public function roleEnum(): ?UserRole
    {
        $role = $this->roleValue();

        return $role ? UserRole::tryFrom($role) : null;
    }

    public function hasRole(string|UserRole ...$roles): bool
    {
        $allowed = array_map(
            fn (string|UserRole $role) => $role instanceof UserRole ? $role->value : $role,
            $roles
        );

        return in_array($this->roleValue(), $allowed, true);
    }

    public function isInternal(): bool
    {
        return $this->roleEnum()?->isInternal() ?? false;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
