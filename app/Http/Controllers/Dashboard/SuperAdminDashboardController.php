<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateUserRoleRequest;
use App\Models\User;
use App\Services\AdminUserService;
use App\Services\DashboardService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SuperAdminDashboardController extends Controller
{
    public function index(DashboardService $dashboards): View
    {
        return view('super-admin.dashboard', array_merge($dashboards->admin(), [
            'availableRoles' => UserRole::cases(),
        ]));
    }

    public function settings(): View
    {
        return view('super-admin.settings', [
            'roles' => UserRole::cases(),
        ]);
    }

    public function updateRole(
        UpdateUserRoleRequest $request,
        User $user,
        AdminUserService $users,
    ): RedirectResponse {
        $users->updateRole($request->user(), $user, UserRole::from($request->validated('role')));

        return back()->with('status', 'Role updated securely.');
    }

    public function security(): View
    {
        return view('super-admin.security');
    }

    public function database(): View
    {
        return view('super-admin.database');
    }

    public function emailTemplates(): View
    {
        return view('super-admin.email-templates');
    }
}
