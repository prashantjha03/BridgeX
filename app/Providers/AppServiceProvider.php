<?php

namespace App\Providers;

use App\Models\CollaborationRequest;
use App\Models\Corporate;
use App\Models\Startup;
use App\Models\User;
use App\Policies\CollaborationRequestPolicy;
use App\Policies\CorporatePolicy;
use App\Policies\StartupPolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Startup::class, StartupPolicy::class);
        Gate::policy(Corporate::class, CorporatePolicy::class);
        Gate::policy(CollaborationRequest::class, CollaborationRequestPolicy::class);
    }
}
