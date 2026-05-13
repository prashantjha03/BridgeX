<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Services\RoleRedirector;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardRedirectController extends Controller
{
    public function __invoke(Request $request, RoleRedirector $redirector): RedirectResponse
    {
        return redirect()->route($redirector->routeFor($request->user()));
    }

    public function accountSettings(Request $request): View
    {
        return view('common.account-settings', [
            'user' => $request->user(),
        ]);
    }

    public function help(): View
    {
        return view('common.help');
    }

    public function notifications(Request $request): View
    {
        return view('common.notifications', [
            'user' => $request->user(),
        ]);
    }
}
