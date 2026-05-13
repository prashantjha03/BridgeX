<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RejectAccountRequest;
use App\Models\Corporate;
use App\Models\Startup;
use App\Repositories\CorporateRepository;
use App\Repositories\StartupRepository;
use App\Repositories\UserRepository;
use App\Services\DashboardService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(DashboardService $dashboards): View
    {
        return view('admin.dashboard', $dashboards->admin());
    }

    public function users(UserRepository $users): View
    {
        return view('admin.users', [
            'users' => $users->paginate(),
        ]);
    }

    public function approve(Startup $startup, Request $request, StartupRepository $startups): RedirectResponse
    {
        $this->authorize('approve', $startup);
        $startups->approve($startup, $request->user());

        return back()->with('status', "{$startup->name} approved.");
    }

    public function reject(Startup $startup, RejectAccountRequest $request, StartupRepository $startups): RedirectResponse
    {
        $this->authorize('reject', $startup);
        
        $validated = $request->validated();

        $startups->rejectWithRemark($startup, $request->user(), $validated['rejection_remark'] ?? null);

        return back()->with('status', "{$startup->name} rejected.");
    }

    public function approveCorporate(Corporate $corporate, Request $request, CorporateRepository $corporates): RedirectResponse
    {
        $this->authorize('approve', $corporate);
        $corporates->approve($corporate, $request->user());

        return back()->with('status', "{$corporate->company_name} approved.");
    }

    public function rejectCorporate(Corporate $corporate, RejectAccountRequest $request, CorporateRepository $corporates): RedirectResponse
    {
        $this->authorize('reject', $corporate);
        
        $validated = $request->validated();

        $corporates->reject($corporate, $request->user(), $validated['rejection_remark'] ?? null);

        return back()->with('status', "{$corporate->company_name} rejected.");
    }

    public function approvals(): View
    {
        return view('admin.approvals');
    }

    public function startups(): View
    {
        return view('admin.startups');
    }

    public function corporates(): View
    {
        return view('admin.corporates');
    }

    public function collaborations(): View
    {
        return view('admin.collaborations');
    }

    public function reports(): View
    {
        return view('admin.reports');
    }

    public function activity(): View
    {
        return view('admin.activity');
    }
}
