<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthenticationService
{
    public function __construct(private readonly UserRepository $users)
    {
    }

    /**
     * @param  array<int, string>  $allowedRoles
     */
    public function attempt(Request $request, array $allowedRoles): ?User
    {
        $email = Str::lower((string) $request->string('email'));
        $user = $this->users->findByEmail($email);

        if (! $user || ! in_array($user->roleValue(), $allowedRoles, true)) {
            return null;
        }

        if (! Hash::check((string) $request->string('password'), (string) $user->password)) {
            return null;
        }

        if (Hash::needsRehash((string) $user->password)) {
            $user->forceFill(['password' => Hash::make((string) $request->string('password'))])->save();
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();
        $this->users->touchLastLogin($user);

        return $user;
    }

    public function logout(Request $request): void
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }
}
