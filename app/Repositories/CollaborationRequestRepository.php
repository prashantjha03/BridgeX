<?php

namespace App\Repositories;

use App\Enums\RequestStatus;
use App\Models\CollaborationRequest;
use Illuminate\Database\Eloquent\Collection;

class CollaborationRequestRepository
{
    public function create(array $attributes): CollaborationRequest
    {
        return CollaborationRequest::query()->create($attributes);
    }

    public function existsPending(string $startupId, string $corporateId): bool
    {
        return CollaborationRequest::query()
            ->where('startup_id', $startupId)
            ->where('corporate_id', $corporateId)
            ->where('status', RequestStatus::PENDING->value)
            ->exists();
    }

    public function existsOpen(string $startupId, string $corporateId): bool
    {
        return CollaborationRequest::query()
            ->where('startup_id', $startupId)
            ->where('corporate_id', $corporateId)
            ->whereIn('status', [RequestStatus::PENDING->value, RequestStatus::ACCEPTED->value])
            ->exists();
    }

    public function forStartup(string $startupId, int $limit = 10): Collection
    {
        return CollaborationRequest::query()
            ->where('startup_id', $startupId)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function forCorporate(string $corporateId, int $limit = 10): Collection
    {
        return CollaborationRequest::query()
            ->where('corporate_id', $corporateId)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function pendingCount(): int
    {
        return CollaborationRequest::query()
            ->where('status', RequestStatus::PENDING->value)
            ->count();
    }

    public function updateStatus(CollaborationRequest $request, RequestStatus $status): CollaborationRequest
    {
        $request->forceFill([
            'status' => $status->value,
            'responded_at' => now(),
        ])->save();

        return $request->refresh();
    }
}
