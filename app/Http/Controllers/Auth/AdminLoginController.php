<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\AdminLoginRequest;
use App\Services\AuthenticationService;
use App\Services\RoleRedirector;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminLoginController extends Controller
{
    public function create(): View
    {
        return view('auth.admin-login');
    }

    public function store(
        AdminLoginRequest $request,
        AuthenticationService $auth,
        RoleRedirector $redirector,
    ): RedirectResponse {
        $user = $auth->attempt($request, $redirector->internalRoles());

        if (! $user) {
            throw ValidationException::withMessages([
                'email' => 'These credentials do not match an authorized internal account.',
            ]);
        }

        return redirect()->intended(route($redirector->routeFor($user)));
    }
}
