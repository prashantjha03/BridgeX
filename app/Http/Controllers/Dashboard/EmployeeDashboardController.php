<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\View\View;

class EmployeeDashboardController extends Controller
{
    public function index(DashboardService $dashboards): View
    {
        return view('employee.dashboard', $dashboards->employee());
    }

    public function tasks(DashboardService $dashboards): View
    {
        return view('employee.tasks', $dashboards->employee());
    }

    public function startups(DashboardService $dashboards): View
    {
        return view('employee.startups', $dashboards->employee());
    }

    public function collaborations(DashboardService $dashboards): View
    {
        return view('employee.collaborations', $dashboards->employee());
    }

    public function reports(DashboardService $dashboards): View
    {
        return view('employee.reports', $dashboards->employee());
    }
}
