<?php

use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Corporate\StartupDiscoveryController;
use App\Http\Controllers\Dashboard\AdminDashboardController;
use App\Http\Controllers\Dashboard\CorporateDashboardController;
use App\Http\Controllers\Dashboard\DashboardRedirectController;
use App\Http\Controllers\Dashboard\EmployeeDashboardController;
use App\Http\Controllers\Dashboard\StartupDashboardController;
use App\Http\Controllers\Dashboard\SuperAdminDashboardController;
use App\Http\Controllers\Public\PublicPageController;
use App\Http\Controllers\Startup\StartupCollaborationRequestController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicPageController::class, 'home'])->name('home');
Route::get('/about-us', [PublicPageController::class, 'aboutUs'])->name('about');
Route::get('/our-client', [PublicPageController::class, 'clients'])->name('our-client');
Route::get('/team', [PublicPageController::class, 'team'])->name('team');
Route::get('/contact', [PublicPageController::class, 'contact'])->name('contact');
Route::post('/contact', [PublicPageController::class, 'storeContact'])->name('contact.store');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');

    Route::get('/register/startup', [RegisterController::class, 'showStartupForm'])->name('register.startup');
    Route::post('/register/startup', [RegisterController::class, 'registerStartup'])->name('register.startup.store');
    
    Route::get('/register/corporate', [RegisterController::class, 'showCorporateForm'])->name('register.corporate');
    Route::post('/register/corporate', [RegisterController::class, 'registerCorporate'])->name('register.corporate.store');

    Route::get('/admin/login', [AdminLoginController::class, 'create'])->name('admin.login');
    Route::post('/admin/login', [AdminLoginController::class, 'store'])->name('admin.login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', LogoutController::class)->name('logout');
    Route::get('/dashboard', DashboardRedirectController::class)->name('dashboard');

    Route::prefix('startup')
        ->name('startup.')
        ->middleware('role:startup')
        ->group(function (): void {
            Route::get('/dashboard', [StartupDashboardController::class, 'index'])->name('dashboard');
            Route::get('/profile', [StartupDashboardController::class, 'edit'])->name('profile.edit');
            Route::put('/profile', [StartupDashboardController::class, 'update'])->name('profile.update');
            Route::get('/analytics', [StartupDashboardController::class, 'analytics'])->name('analytics');
            Route::get('/requests', [StartupDashboardController::class, 'requests'])->name('requests.index');
            Route::patch('/requests/{collaborationRequest}/accept', [StartupCollaborationRequestController::class, 'accept'])->name('requests.accept');
            Route::patch('/requests/{collaborationRequest}/decline', [StartupCollaborationRequestController::class, 'decline'])->name('requests.decline');
            Route::get('/projects', [StartupDashboardController::class, 'projects'])->name('projects.index');
            Route::post('/projects', [StartupDashboardController::class, 'storeProject'])->name('projects.store');
            Route::get('/notifications', [StartupDashboardController::class, 'notifications'])->name('notifications');
        });

    Route::prefix('corporate')
        ->name('corporate.')
        ->middleware('role:corporate')
        ->group(function (): void {
            Route::get('/dashboard', [CorporateDashboardController::class, 'index'])->name('dashboard');
            Route::get('/profile', [CorporateDashboardController::class, 'edit'])->name('profile.edit');
            Route::put('/profile', [CorporateDashboardController::class, 'update'])->name('profile.update');
            Route::get('/startups', [StartupDiscoveryController::class, 'index'])->name('startups.index');
            Route::get('/startups/{startup}', [StartupDiscoveryController::class, 'show'])->name('startups.show');
            Route::post('/startups/{startup}/save', [StartupDiscoveryController::class, 'save'])->name('startups.save');
            Route::delete('/startups/{startup}/save', [StartupDiscoveryController::class, 'unsave'])->name('startups.unsave');
            Route::post('/startups/{startup}/requests', [StartupDiscoveryController::class, 'request'])->name('startups.request');
            Route::get('/saved', [CorporateDashboardController::class, 'saved'])->name('saved');
            Route::get('/collaborations', [CorporateDashboardController::class, 'collaborations'])->name('collaborations');
            Route::get('/requests', [CorporateDashboardController::class, 'requests'])->name('requests.index');
            Route::post('/requests', [CorporateDashboardController::class, 'storeRequest'])->name('requests.store');
            Route::get('/analytics', [CorporateDashboardController::class, 'analytics'])->name('analytics');
            Route::get('/notifications', [CorporateDashboardController::class, 'notifications'])->name('notifications');
        });

    Route::prefix('admin')
        ->name('admin.')
        ->middleware('role:admin,super_admin')
        ->group(function (): void {
            Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
            Route::get('/users', [AdminDashboardController::class, 'users'])->name('users.index');
            Route::get('/approvals', [AdminDashboardController::class, 'approvals'])->name('approvals');
            Route::get('/startups', [AdminDashboardController::class, 'startups'])->name('startups.index');
            Route::get('/corporates', [AdminDashboardController::class, 'corporates'])->name('corporates.index');
            Route::get('/collaborations', [AdminDashboardController::class, 'collaborations'])->name('collaborations');
            Route::get('/reports', [AdminDashboardController::class, 'reports'])->name('reports');
            Route::get('/activity', [AdminDashboardController::class, 'activity'])->name('activity');
            Route::patch('/startups/{startup}/approve', [AdminDashboardController::class, 'approve'])->name('startups.approve');
            Route::patch('/startups/{startup}/reject', [AdminDashboardController::class, 'reject'])->name('startups.reject');
            Route::patch('/corporates/{corporate}/approve', [AdminDashboardController::class, 'approveCorporate'])->name('corporates.approve');
            Route::patch('/corporates/{corporate}/reject', [AdminDashboardController::class, 'rejectCorporate'])->name('corporates.reject');
        });

    Route::prefix('super-admin')
        ->name('super-admin.')
        ->middleware('role:super_admin')
        ->group(function (): void {
            Route::get('/dashboard', [SuperAdminDashboardController::class, 'index'])->name('dashboard');
            Route::get('/settings', [SuperAdminDashboardController::class, 'settings'])->name('settings');
            Route::get('/security', [SuperAdminDashboardController::class, 'security'])->name('security');
            Route::get('/database', [SuperAdminDashboardController::class, 'database'])->name('database');
            Route::get('/email-templates', [SuperAdminDashboardController::class, 'emailTemplates'])->name('email-templates');
            Route::patch('/users/{user}/role', [SuperAdminDashboardController::class, 'updateRole'])->name('users.role.update');
        });

    Route::prefix('employee')
        ->name('employee.')
        ->middleware('role:employee')
        ->group(function (): void {
            Route::get('/dashboard', [EmployeeDashboardController::class, 'index'])->name('dashboard');
            Route::get('/tasks', [EmployeeDashboardController::class, 'tasks'])->name('tasks');
            Route::get('/startups', [EmployeeDashboardController::class, 'startups'])->name('startups');
            Route::get('/collaborations', [EmployeeDashboardController::class, 'collaborations'])->name('collaborations');
            Route::get('/reports', [EmployeeDashboardController::class, 'reports'])->name('reports');
        });
    
    // Common routes for all authenticated users
    Route::get('/account/settings', [DashboardRedirectController::class, 'accountSettings'])->name('account.settings');
    Route::get('/help', [DashboardRedirectController::class, 'help'])->name('help');
    Route::get('/notifications', [DashboardRedirectController::class, 'notifications'])->name('notifications');
});
