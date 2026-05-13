<?php

namespace App\Repositories;

use App\Enums\CollaborationStatus;
use App\Models\Collaboration;
use App\Models\CollaborationRequest;
use App\Models\Corporate;
use App\Models\Startup;
use Illuminate\Database\Eloquent\Collection;

class CollaborationRepository
{
    public function activeCount(): int
    {
        return Collaboration::query()
            ->where('status', CollaborationStatus::ACTIVE->value)
            ->count();
    }

    public function recent(int $limit = 8): Collection
    {
        return Collaboration::query()
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function forStartup(string $startupId, int $limit = 8): Collection
    {
        return Collaboration::query()
            ->where('startup_id', $startupId)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function forCorporate(string $corporateId, int $limit = 8): Collection
    {
        return Collaboration::query()
            ->where('corporate_id', $corporateId)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function createFromAcceptedRequest(
        CollaborationRequest $request,
        Startup $startup,
        Corporate $corporate,
    ): Collaboration {
        return Collaboration::query()->updateOrCreate([
            'request_id' => (string) $request->getKey(),
        ], [
            'startup_id' => (string) $startup->getKey(),
            'corporate_id' => (string) $corporate->getKey(),
            'title' => "{$corporate->company_name} x {$startup->name}",
            'summary' => $request->objective ?: 'Accepted collaboration request',
            'status' => CollaborationStatus::DISCOVERY->value,
            'milestones' => [
                ['name' => 'Scope alignment', 'status' => 'Ready'],
                ['name' => 'Pilot plan', 'status' => 'Upcoming'],
                ['name' => 'Commercial review', 'status' => 'Upcoming'],
            ],
            'started_at' => now(),
        ]);
    }
}
