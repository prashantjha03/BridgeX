<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Corporate\StoreDashboardCollaborationRequest;
use App\Http\Requests\Corporate\UpdateCorporateProfileRequest;
use App\Repositories\StartupRepository;
use App\Services\CollaborationService;
use App\Services\CorporateProfileService;
use App\Services\DashboardService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CorporateDashboardController extends Controller
{
    public function index(Request $request, DashboardService $dashboards): View
    {
        return view('corporate.dashboard', $dashboards->corporate($request->user()));
    }

    public function edit(Request $request, DashboardService $dashboards): View
    {
        return view('corporate.profile', $dashboards->corporate($request->user()));
    }

    public function update(UpdateCorporateProfileRequest $request, CorporateProfileService $profiles): RedirectResponse
    {
        $profiles->update($request->user(), $request->validated());

        return redirect()->route('corporate.dashboard')->with('status', 'Corporate profile updated.');
    }

    public function saved(Request $request, DashboardService $dashboards): View
    {
        return view('corporate.saved', $dashboards->corporate($request->user()));
    }

    public function collaborations(Request $request, DashboardService $dashboards): View
    {
        return view('corporate.collaborations', $dashboards->corporate($request->user()));
    }

    public function requests(Request $request, DashboardService $dashboards): View
    {
        return view('corporate.requests', $dashboards->corporate($request->user()));
    }

    public function storeRequest(
        StoreDashboardCollaborationRequest $request,
        StartupRepository $startups,
        CollaborationService $collaborations,
    ): RedirectResponse {
        $validated = $request->validated();
        $startup = $startups->find($validated['startup_id']);

        if (! $startup) {
            throw ValidationException::withMessages([
                'startup_id' => 'Choose a valid startup before sending a request.',
            ]);
        }

        $this->authorize('view', $startup);
        $collaborations->sendRequest($request->user(), $startup, $validated);

        return back()->with('status', 'Collaboration request sent.');
    }

    public function analytics(Request $request, DashboardService $dashboards): View
    {
        return view('corporate.analytics', $dashboards->corporate($request->user()));
    }

    public function notifications(Request $request): View
    {
        return view('corporate.notifications');
    }
}
