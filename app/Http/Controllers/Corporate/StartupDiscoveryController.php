<?php

namespace App\Http\Controllers\Corporate;

use App\Http\Controllers\Controller;
use App\Http\Requests\Corporate\StoreCollaborationRequest;
use App\Models\Startup;
use App\Repositories\CorporateRepository;
use App\Repositories\StartupRepository;
use App\Services\CollaborationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StartupDiscoveryController extends Controller
{
    public function index(
        Request $request,
        StartupRepository $startups,
        CorporateRepository $corporates,
    ): View {
        return view('corporate.startups', [
            'startups' => $startups->search($request->only(['industry', 'funding_stage', 'search'])),
            'industries' => $startups->industries(),
            'fundingStages' => $startups->fundingStages(),
            'filters' => $request->only(['industry', 'funding_stage', 'search']),
            'savedIds' => $corporates->findByUser($request->user())?->saved_startup_ids ?? [],
        ]);
    }

    public function show(Startup $startup, Request $request, CorporateRepository $corporates): View
    {
        $this->authorize('view', $startup);
        $corporate = $corporates->findByUser($request->user());

        return view('corporate.startup-show', [
            'startup' => $startup,
            'isSaved' => $corporates->hasSavedStartup($corporate, (string) $startup->getKey()),
        ]);
    }

    public function save(Startup $startup, Request $request, CorporateRepository $corporates): RedirectResponse
    {
        $this->authorize('view', $startup);
        $corporate = $corporates->findByUser($request->user());

        if ($corporate) {
            $corporates->saveStartup($corporate, (string) $startup->getKey());
        }

        return back()->with('status', 'Startup saved.');
    }

    public function unsave(Startup $startup, Request $request, CorporateRepository $corporates): RedirectResponse
    {
        $this->authorize('view', $startup);
        $corporate = $corporates->findByUser($request->user());

        if ($corporate) {
            $corporates->unsaveStartup($corporate, (string) $startup->getKey());
        }

        return back()->with('status', 'Startup removed from saved list.');
    }

    public function request(
        StoreCollaborationRequest $request,
        Startup $startup,
        CollaborationService $collaborations,
    ): RedirectResponse {
        $this->authorize('view', $startup);
        $collaborations->sendRequest($request->user(), $startup, $request->validated());

        return back()->with('status', 'Collaboration request sent.');
    }
}
