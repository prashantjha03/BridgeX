<?php

namespace Database\Seeders;

use App\Enums\CollaborationStatus;
use App\Enums\RequestStatus;
use App\Enums\StartupStatus;
use App\Enums\UserRole;
use App\Models\Collaboration;
use App\Models\CollaborationRequest;
use App\Models\Corporate;
use App\Models\Startup;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $password = Hash::make('password');

        $superAdmin = $this->user('Super Admin', 'super@bridgex.test', UserRole::SUPER_ADMIN, $password);
        $admin = $this->user('Platform Admin', 'admin@bridgex.test', UserRole::ADMIN, $password);
        $this->user('Partnership Analyst', 'employee@bridgex.test', UserRole::EMPLOYEE, $password);

        $startupUser = $this->user('Aarav Mehta', 'startup@bridgex.test', UserRole::STARTUP, $password);
        $secondStartupUser = $this->user('Maya Iyer', 'pending-startup@bridgex.test', UserRole::STARTUP, $password);
        $corporateUser = $this->user('Neha Kapoor', 'corporate@bridgex.test', UserRole::CORPORATE, $password);

        $startup = Startup::query()->updateOrCreate([
            'email' => $startupUser->email,
        ], [
            'user_id' => (string) $startupUser->getKey(),
            'name' => 'FluxGrid AI',
            'founder_name' => 'Aarav Mehta',
            'industry' => 'Climate Tech',
            'funding_stage' => 'Seed',
            'description' => 'FluxGrid AI forecasts industrial energy demand and recommends procurement actions that reduce peak usage without slowing operations.',
            'portfolio' => [
                [
                    'title' => 'Demand response pilot',
                    'url' => 'https://example.com/fluxgrid-pilot',
                    'summary' => 'Reduced peak consumption by 18 percent for a multi-site manufacturing group.',
                ],
            ],
            'project_submissions' => [
                [
                    'title' => 'Smart factory optimization',
                    'status' => 'Submitted',
                ],
            ],
            'search_keywords' => ['fluxgrid', 'climate', 'energy', 'ai', 'seed', 'manufacturing'],
            'status' => StartupStatus::APPROVED->value,
            'approved_at' => now()->subDays(12),
            'reviewed_by' => (string) $superAdmin->getKey(),
        ]);

        Startup::query()->updateOrCreate([
            'email' => $secondStartupUser->email,
        ], [
            'user_id' => (string) $secondStartupUser->getKey(),
            'name' => 'MedSupply Mesh',
            'founder_name' => 'Maya Iyer',
            'industry' => 'Health Tech',
            'funding_stage' => 'Pre-seed',
            'description' => 'MedSupply Mesh gives hospitals visibility into critical supply availability and vendor risk across regional procurement networks.',
            'portfolio' => [],
            'project_submissions' => [],
            'search_keywords' => ['medsupply', 'health', 'hospital', 'procurement', 'pre-seed'],
            'status' => StartupStatus::PENDING->value,
            'reviewed_by' => (string) $admin->getKey(),
        ]);

        $corporate = Corporate::query()->updateOrCreate([
            'email' => $corporateUser->email,
        ], [
            'user_id' => (string) $corporateUser->getKey(),
            'company_name' => 'Northstar Industries',
            'representative_name' => 'Neha Kapoor',
            'industry' => 'Manufacturing',
            'collaboration_interest' => 'Looking for applied AI and climate tech teams that can run paid pilots inside factory and supply chain operations.',
            'requirements' => [
                'Enterprise pilot readiness',
                'Clear data security posture',
                'Measurable ROI within 90 days',
            ],
            'saved_startup_ids' => [(string) $startup->getKey()],
            'search_keywords' => ['northstar', 'manufacturing', 'ai', 'climate', 'pilot'],
        ]);

        $request = CollaborationRequest::query()->updateOrCreate([
            'startup_id' => (string) $startup->getKey(),
            'corporate_id' => (string) $corporate->getKey(),
        ], [
            'requested_by' => (string) $corporateUser->getKey(),
            'objective' => 'Energy demand pilot',
            'timeline' => '8 weeks',
            'message' => 'We would like to evaluate FluxGrid AI across two manufacturing plants and align on integration scope, data access, and success metrics.',
            'status' => RequestStatus::PENDING->value,
            'metadata' => ['source' => 'seed'],
        ]);

        Collaboration::query()->updateOrCreate([
            'request_id' => (string) $request->getKey(),
        ], [
            'startup_id' => (string) $startup->getKey(),
            'corporate_id' => (string) $corporate->getKey(),
            'title' => 'Northstar demand intelligence pilot',
            'summary' => 'A discovery collaboration for AI-assisted energy planning across two plants.',
            'status' => CollaborationStatus::DISCOVERY->value,
            'milestones' => [
                ['name' => 'Security review', 'status' => 'In progress'],
                ['name' => 'Data extract', 'status' => 'Upcoming'],
            ],
            'started_at' => now()->subDays(3),
        ]);
    }

    private function user(string $name, string $email, UserRole $role, string $password): User
    {
        return User::query()->updateOrCreate([
            'email' => $email,
        ], [
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'role' => $role->value,
            'status' => 'active',
            'email_verified_at' => now(),
        ]);
    }
}
