<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Startup\StoreStartupProjectSubmissionRequest;
use App\Http\Requests\Startup\UpdateStartupProfileRequest;
use App\Services\DashboardService;
use App\Services\StartupProfileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StartupDashboardController extends Controller
{
    public function index(Request $request, DashboardService $dashboards): View
    {
        return view('startup.dashboard', $dashboards->startup($request->user()));
    }

    public function edit(Request $request, DashboardService $dashboards): View
    {
        return view('startup.profile', $dashboards->startup($request->user()));
    }

    public function update(UpdateStartupProfileRequest $request, StartupProfileService $profiles): RedirectResponse
    {
        $profiles->update($request->user(), $request->validated());

        return redirect()->route('startup.dashboard')->with('status', 'Startup profile updated.');
    }

    public function analytics(Request $request, DashboardService $dashboards): View
    {
        return view('startup.analytics', $dashboards->startup($request->user()));
    }

    public function requests(Request $request, DashboardService $dashboards): View
    {
        return view('startup.requests', $dashboards->startup($request->user()));
    }

    public function projects(Request $request, DashboardService $dashboards): View
    {
        return view('startup.projects', $dashboards->startup($request->user()));
    }

    public function storeProject(
        StoreStartupProjectSubmissionRequest $request,
        StartupProfileService $profiles,
    ): RedirectResponse {
        $profiles->addProjectSubmission($request->user(), $request->validated());

        return back()->with('status', 'Project submission added to your startup profile.');
    }

    public function notifications(Request $request): View
    {
        return view('startup.notifications');
    }
}
