<?php

namespace App\Services;

use App\Enums\RequestStatus;
use App\Models\Collaboration;
use App\Models\CollaborationRequest;
use App\Models\Corporate;
use App\Models\Startup;
use App\Models\User;
use App\Repositories\CollaborationRepository;
use App\Repositories\CollaborationRequestRepository;
use App\Repositories\CorporateRepository;
use App\Repositories\StartupRepository;
use App\Repositories\UserRepository;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Throwable;

class DashboardService
{
    public function __construct(
        private readonly StartupRepository $startups,
        private readonly CorporateRepository $corporates,
        private readonly CollaborationRequestRepository $requests,
        private readonly CollaborationRepository $collaborations,
        private readonly UserRepository $users,
    ) {
    }

    public function startup(User $user): array
    {
        $profile = $this->startups->findByUser($user);
        $requests = $profile ? $this->requests->forStartup((string) $profile->getKey()) : collect();
        $collaborations = $profile ? $this->collaborations->forStartup((string) $profile->getKey()) : collect();
        $corporateIds = $requests
            ->pluck('corporate_id')
            ->merge($collaborations->pluck('corporate_id'))
            ->filter()
            ->unique()
            ->all();
        $corporatesById = $this->corporates->findMany($corporateIds)
            ->keyBy(fn ($corporate) => (string) $corporate->getKey());
        $requestRows = $requests->map(fn ($request) => [
            'request' => $request,
            'corporate' => $corporatesById->get((string) $request->corporate_id),
        ]);
        $collaborationRows = $collaborations->map(fn ($collaboration) => [
            'collaboration' => $collaboration,
            'corporate' => $corporatesById->get((string) $collaboration->corporate_id),
            'progress' => $this->milestoneProgress($collaboration),
        ]);
        $projectSubmissions = collect($profile?->project_submissions ?? []);
        $portfolioItems = collect($profile?->portfolio ?? []);
        $statusCounts = $this->requestStatusCounts($requests);
        $potentialCorporates = $profile ? $this->corporates->matchesForStartup($profile) : collect();

        return [
            'profile' => $profile,
            'completion' => $profile ? $this->completion([
                $profile->name,
                $profile->founder_name,
                $profile->industry,
                $profile->funding_stage,
                $profile->description,
                $profile->portfolio,
            ]) : 0,
            'requests' => $requests,
            'requestRows' => $requestRows,
            'pendingRequests' => $requestRows->filter(fn (array $row) => $row['request']->status === 'pending'),
            'interestedCorporates' => $corporatesById->values(),
            'collaborations' => $collaborations,
            'collaborationRows' => $collaborationRows,
            'profileTasks' => $this->startupTasks($profile),
            'projectSubmissions' => $projectSubmissions,
            'portfolioItems' => $portfolioItems,
            'requestStatusCounts' => $statusCounts,
            'potentialCorporates' => $potentialCorporates,
            'nextActions' => $this->startupNextActions($profile, $requestRows, $projectSubmissions),
            'recentActivity' => $this->startupActivity($profile, $requestRows, $collaborationRows, $projectSubmissions),
        ];
    }

    public function corporate(User $user): array
    {
        $profile = $this->corporates->findByUser($user);
        $requests = $profile ? $this->requests->forCorporate((string) $profile->getKey()) : collect();
        $collaborations = $profile ? $this->collaborations->forCorporate((string) $profile->getKey()) : collect();
        $savedIds = $profile?->saved_startup_ids ?? [];
        $startupIds = $requests
            ->pluck('startup_id')
            ->merge($collaborations->pluck('startup_id'))
            ->merge($savedIds)
            ->filter()
            ->unique()
            ->all();
        $startupsById = $this->startups->findMany($startupIds)
            ->keyBy(fn ($startup) => (string) $startup->getKey());
        $requestRows = $requests->map(fn ($request) => [
            'request' => $request,
            'startup' => $startupsById->get((string) $request->startup_id),
        ]);
        $savedStartups = $profile ? $this->startups->findMany($savedIds) : collect();
        $recommendedStartups = $profile ? $this->startups->recommendedForCorporate($profile, 6, $savedIds) : collect();
        $collaborationRows = $collaborations->map(fn ($collaboration) => [
            'collaboration' => $collaboration,
            'startup' => $startupsById->get((string) $collaboration->startup_id),
            'progress' => $this->milestoneProgress($collaboration),
        ]);
        $outreachStartups = $savedStartups
            ->merge($recommendedStartups)
            ->unique(fn ($startup) => (string) $startup->getKey())
            ->values();
        $statusCounts = $this->requestStatusCounts($requests);

        return [
            'profile' => $profile,
            'completion' => $profile ? $this->completion([
                $profile->company_name,
                $profile->representative_name,
                $profile->industry,
                $profile->collaboration_interest,
                $profile->requirements,
            ]) : 0,
            'requests' => $requests,
            'requestRows' => $requestRows,
            'pendingRequests' => $requestRows->filter(fn (array $row) => $row['request']->status === 'pending'),
            'savedStartups' => $savedStartups,
            'savedIds' => $savedIds,
            'recommendedStartups' => $recommendedStartups,
            'outreachStartups' => $outreachStartups,
            'collaborations' => $collaborations,
            'collaborationRows' => $collaborationRows,
            'profileTasks' => $this->corporateTasks($profile),
            'approvedStartups' => $this->startups->approvedCount(),
            'requestStatusCounts' => $statusCounts,
            'startupIndustryBreakdown' => $this->startups->approvedIndustryBreakdown(),
            'nextActions' => $this->corporateNextActions($profile, $savedStartups, $requestRows, $outreachStartups),
            'recentActivity' => $this->corporateActivity($profile, $requestRows, $collaborationRows, $savedStartups),
        ];
    }

    public function admin(): array
    {
        return [
            'totalUsers' => $this->users->count(),
            'roleCounts' => $this->users->countByRole(),
            'pendingApprovals' => $this->startups->pendingCount() + $this->corporates->pendingCount(),
            'pendingRequests' => $this->requests->pendingCount(),
            'activeCollaborations' => $this->collaborations->activeCount(),
            'pendingStartups' => $this->startups->pending(),
            'pendingCorporates' => $this->corporates->pending(),
        ];
    }

    public function employee(): array
    {
        return [
            'pendingApprovals' => $this->startups->pendingCount(),
            'pendingRequests' => $this->requests->pendingCount(),
            'recentCollaborations' => $this->collaborations->recent(),
            'pendingStartups' => $this->startups->pending(6),
        ];
    }

    private function completion(array $fields): int
    {
        $filled = collect($fields)
            ->filter(fn ($value) => is_array($value) ? $value !== [] : filled($value))
            ->count();

        return (int) round(($filled / max(count($fields), 1)) * 100);
    }

    private function startupTasks($profile): array
    {
        return [
            [
                'label' => 'Company profile',
                'done' => filled($profile?->name) && filled($profile?->founder_name),
                'hint' => 'Name, founder, and contact identity',
            ],
            [
                'label' => 'Market positioning',
                'done' => filled($profile?->industry) && filled($profile?->funding_stage),
                'hint' => 'Industry and funding stage',
            ],
            [
                'label' => 'Collaboration story',
                'done' => filled($profile?->description),
                'hint' => 'Clear problem, traction, and fit',
            ],
            [
                'label' => 'Portfolio proof',
                'done' => collect($profile?->portfolio ?? [])->isNotEmpty(),
                'hint' => 'Pilots, case studies, or product links',
            ],
        ];
    }

    private function corporateTasks($profile): array
    {
        return [
            [
                'label' => 'Company identity',
                'done' => filled($profile?->company_name) && filled($profile?->representative_name),
                'hint' => 'Company and owner information',
            ],
            [
                'label' => 'Focus area',
                'done' => filled($profile?->industry),
                'hint' => 'Discovery category and sector',
            ],
            [
                'label' => 'Partnership thesis',
                'done' => filled($profile?->collaboration_interest),
                'hint' => 'What kind of startup should engage',
            ],
            [
                'label' => 'Pilot requirements',
                'done' => collect($profile?->requirements ?? [])->isNotEmpty(),
                'hint' => 'Security, ROI, timeline, data access',
            ],
        ];
    }

    private function requestStatusCounts(Collection $requests): array
    {
        return [
            RequestStatus::PENDING->value => $requests->where('status', RequestStatus::PENDING->value)->count(),
            RequestStatus::ACCEPTED->value => $requests->where('status', RequestStatus::ACCEPTED->value)->count(),
            RequestStatus::DECLINED->value => $requests->where('status', RequestStatus::DECLINED->value)->count(),
        ];
    }

    private function milestoneProgress(Collaboration $collaboration): array
    {
        $milestones = collect($collaboration->milestones ?? []);
        $total = $milestones->count();
        $done = $milestones->filter(function (array $milestone): bool {
            return in_array(mb_strtolower((string) ($milestone['status'] ?? '')), ['done', 'complete', 'completed'], true);
        })->count();

        return [
            'done' => $done,
            'total' => $total,
            'percent' => $total > 0 ? (int) round(($done / $total) * 100) : 0,
        ];
    }

    private function startupNextActions(?Startup $profile, Collection $requestRows, Collection $projectSubmissions): array
    {
        if (! $profile) {
            return [[
                'label' => 'Create startup profile',
                'hint' => 'Add company details so corporates can evaluate fit.',
                'href' => route('startup.profile.edit'),
                'tone' => 'amber',
            ]];
        }

        $actions = [];

        if ($requestRows->where('request.status', RequestStatus::PENDING->value)->isNotEmpty()) {
            $actions[] = [
                'label' => 'Respond to pending requests',
                'hint' => 'Accept qualified opportunities or decline mismatched ones.',
                'href' => route('startup.requests.index'),
                'tone' => 'teal',
            ];
        }

        if ($this->completion([
            $profile->name,
            $profile->founder_name,
            $profile->industry,
            $profile->funding_stage,
            $profile->description,
            $profile->portfolio,
        ]) < 100) {
            $actions[] = [
                'label' => 'Complete profile proof',
                'hint' => 'Portfolio and detail-rich descriptions improve match quality.',
                'href' => route('startup.profile.edit'),
                'tone' => 'amber',
            ];
        }

        if ($projectSubmissions->isEmpty()) {
            $actions[] = [
                'label' => 'Add a project submission',
                'hint' => 'Show corporates where they can engage first.',
                'href' => '#quick-project',
                'tone' => 'stone',
            ];
        }

        if ($profile->status === 'pending') {
            $actions[] = [
                'label' => 'Await admin approval',
                'hint' => 'Your profile is saved and will become discoverable after approval.',
                'href' => route('startup.profile.edit'),
                'tone' => 'stone',
            ];
        }

        return array_slice($actions, 0, 4);
    }

    private function corporateNextActions(?Corporate $profile, Collection $savedStartups, Collection $requestRows, Collection $outreachStartups): array
    {
        if (! $profile) {
            return [[
                'label' => 'Create corporate profile',
                'hint' => 'Define your company and collaboration thesis.',
                'href' => route('corporate.profile.edit'),
                'tone' => 'amber',
            ]];
        }

        $actions = [];

        if ($this->completion([
            $profile->company_name,
            $profile->representative_name,
            $profile->industry,
            $profile->collaboration_interest,
            $profile->requirements,
        ]) < 100) {
            $actions[] = [
                'label' => 'Complete partnership thesis',
                'hint' => 'Requirements help startups understand the right entry point.',
                'href' => route('corporate.profile.edit'),
                'tone' => 'amber',
            ];
        }

        if ($savedStartups->isEmpty()) {
            $actions[] = [
                'label' => 'Build a startup shortlist',
                'hint' => 'Save promising startups before launching outreach.',
                'href' => route('corporate.startups.index'),
                'tone' => 'stone',
            ];
        }

        if ($requestRows->isEmpty() && $outreachStartups->isNotEmpty()) {
            $actions[] = [
                'label' => 'Send first collaboration request',
                'hint' => 'Use the outreach form to start a focused conversation.',
                'href' => '#new-outreach',
                'tone' => 'teal',
            ];
        }

        if ($requestRows->where('request.status', RequestStatus::PENDING->value)->isNotEmpty()) {
            $actions[] = [
                'label' => 'Monitor pending replies',
                'hint' => 'Pending requests are waiting for startup owner action.',
                'href' => route('corporate.requests.index'),
                'tone' => 'teal',
            ];
        }

        return array_slice($actions, 0, 4);
    }

    private function startupActivity(?Startup $profile, Collection $requestRows, Collection $collaborationRows, Collection $projectSubmissions): Collection
    {
        $items = collect();

        $requestRows->each(function (array $row) use ($items): void {
            /** @var CollaborationRequest $request */
            $request = $row['request'];
            $corporate = $row['corporate'];

            $items->push([
                'title' => ($corporate?->company_name ?? 'Corporate team').' sent a request',
                'meta' => $request->objective ?: 'Collaboration request',
                'status' => $request->status,
                'date' => $request->created_at,
                'dateLabel' => $this->dateLabel($request->created_at),
            ]);
        });

        $collaborationRows->each(function (array $row) use ($items): void {
            /** @var Collaboration $collaboration */
            $collaboration = $row['collaboration'];

            $items->push([
                'title' => 'Workspace created: '.$collaboration->title,
                'meta' => $collaboration->summary,
                'status' => $collaboration->status,
                'date' => $collaboration->started_at ?? $collaboration->created_at,
                'dateLabel' => $this->dateLabel($collaboration->started_at ?? $collaboration->created_at),
            ]);
        });

        $projectSubmissions->each(function (array $project) use ($items): void {
            $date = data_get($project, 'submitted_at');

            $items->push([
                'title' => 'Project added: '.data_get($project, 'title', 'Untitled project'),
                'meta' => data_get($project, 'description', 'Project submission'),
                'status' => data_get($project, 'status', 'ready'),
                'date' => $this->dateValue($date),
                'dateLabel' => $this->dateLabel($date),
            ]);
        });

        if ($profile?->updated_at) {
            $items->push([
                'title' => 'Profile updated',
                'meta' => 'Discovery profile and search keywords refreshed',
                'status' => $profile->status ?? 'profile',
                'date' => $profile->updated_at,
                'dateLabel' => $this->dateLabel($profile->updated_at),
            ]);
        }

        return $items->sortByDesc('date')->take(6)->values();
    }

    private function corporateActivity(?Corporate $profile, Collection $requestRows, Collection $collaborationRows, Collection $savedStartups): Collection
    {
        $items = collect();

        $requestRows->each(function (array $row) use ($items): void {
            /** @var CollaborationRequest $request */
            $request = $row['request'];
            $startup = $row['startup'];

            $items->push([
                'title' => 'Request sent to '.($startup?->name ?? 'startup profile'),
                'meta' => $request->objective ?: 'Collaboration request',
                'status' => $request->status,
                'date' => $request->created_at,
                'dateLabel' => $this->dateLabel($request->created_at),
            ]);
        });

        $collaborationRows->each(function (array $row) use ($items): void {
            /** @var Collaboration $collaboration */
            $collaboration = $row['collaboration'];

            $items->push([
                'title' => 'Workspace opened: '.$collaboration->title,
                'meta' => $collaboration->summary,
                'status' => $collaboration->status,
                'date' => $collaboration->started_at ?? $collaboration->created_at,
                'dateLabel' => $this->dateLabel($collaboration->started_at ?? $collaboration->created_at),
            ]);
        });

        $savedStartups->each(function (Startup $startup) use ($items): void {
            $items->push([
                'title' => 'Saved startup: '.$startup->name,
                'meta' => trim(($startup->industry ?? 'Industry not set').' / '.($startup->funding_stage ?? 'Stage not set')),
                'status' => 'saved',
                'date' => $startup->updated_at ?? $startup->created_at,
                'dateLabel' => $this->dateLabel($startup->updated_at ?? $startup->created_at),
            ]);
        });

        if ($profile?->updated_at) {
            $items->push([
                'title' => 'Profile updated',
                'meta' => 'Corporate thesis and requirements refreshed',
                'status' => $profile->status ?? 'profile',
                'date' => $profile->updated_at,
                'dateLabel' => $this->dateLabel($profile->updated_at),
            ]);
        }

        return $items->sortByDesc('date')->take(6)->values();
    }

    private function dateValue(mixed $date): Carbon
    {
        if ($date instanceof Carbon) {
            return $date;
        }

        try {
            return $date ? Carbon::parse((string) $date) : now();
        } catch (Throwable) {
            return now();
        }
    }

    private function dateLabel(mixed $date): string
    {
        return $this->dateValue($date)->diffForHumans();
    }
}
