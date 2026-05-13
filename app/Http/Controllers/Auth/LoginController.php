<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\AuthenticationService;
use App\Services\RoleRedirector;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(
        LoginRequest $request,
        AuthenticationService $auth,
        RoleRedirector $redirector,
    ): RedirectResponse {
        $user = $auth->attempt($request, $redirector->publicRoles());

        if (! $user) {
            throw ValidationException::withMessages([
                'email' => 'These credentials do not match an active startup or corporate account.',
            ]);
        }

        return redirect()->intended(route($redirector->routeFor($user)));
    }
}
