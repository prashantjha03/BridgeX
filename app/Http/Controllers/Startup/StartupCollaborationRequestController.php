<?php

namespace App\Http\Controllers\Startup;

use App\Enums\RequestStatus;
use App\Http\Controllers\Controller;
use App\Models\CollaborationRequest;
use App\Services\CollaborationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StartupCollaborationRequestController extends Controller
{
    public function accept(
        CollaborationRequest $collaborationRequest,
        Request $request,
        CollaborationService $collaborations,
    ): RedirectResponse {
        $this->authorize('respond', $collaborationRequest);
        $collaborations->respondAsStartup($request->user(), $collaborationRequest, RequestStatus::ACCEPTED);

        return back()->with('status', 'Request accepted and collaboration workspace created.');
    }

    public function decline(
        CollaborationRequest $collaborationRequest,
        Request $request,
        CollaborationService $collaborations,
    ): RedirectResponse {
        $this->authorize('respond', $collaborationRequest);
        $collaborations->respondAsStartup($request->user(), $collaborationRequest, RequestStatus::DECLINED);

        return back()->with('status', 'Request declined.');
    }
}
