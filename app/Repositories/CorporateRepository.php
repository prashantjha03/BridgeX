<?php

namespace App\Repositories;

use App\Enums\CorporateStatus;
use App\Models\Corporate;
use App\Models\Startup;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;

class CorporateRepository
{
    public function find(string $id): ?Corporate
    {
        return Corporate::query()->find($id);
    }

    public function findByUser(User $user): ?Corporate
    {
        return Corporate::query()
            ->where('user_id', (string) $user->getKey())
            ->first();
    }

    public function count(): int
    {
        return Corporate::query()->count();
    }

    public function pending(int $limit = 10): Collection
    {
        return Corporate::query()
            ->where('status', CorporateStatus::PENDING->value)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function pendingCount(): int
    {
        return Corporate::query()
            ->where('status', CorporateStatus::PENDING->value)
            ->count();
    }

    public function approvedCount(): int
    {
        return Corporate::query()
            ->where('status', CorporateStatus::APPROVED->value)
            ->count();
    }

    public function approve(Corporate $corporate, User $reviewer): Corporate
    {
        $corporate->forceFill([
            'status' => CorporateStatus::APPROVED->value,
            'approved_at' => now(),
            'rejected_at' => null,
            'reviewed_by' => (string) $reviewer->getKey(),
            'rejection_remark' => null,
        ])->save();

        return $corporate->refresh();
    }

    public function reject(Corporate $corporate, User $reviewer, ?string $remark = null): Corporate
    {
        $corporate->forceFill([
            'status' => CorporateStatus::REJECTED->value,
            'approved_at' => null,
            'rejected_at' => now(),
            'reviewed_by' => (string) $reviewer->getKey(),
            'rejection_remark' => $remark,
        ])->save();

        return $corporate->refresh();
    }

    public function findMany(array $ids): Collection
    {
        if ($ids === []) {
            return new Collection();
        }

        return Corporate::query()
            ->whereIn('_id', array_values(array_unique($ids)))
            ->get();
    }

    public function saveStartup(Corporate $corporate, string $startupId): Corporate
    {
        $saved = collect($corporate->saved_startup_ids ?? [])
            ->push($startupId)
            ->unique()
            ->values()
            ->all();

        $corporate->forceFill(['saved_startup_ids' => $saved])->save();

        return $corporate->refresh();
    }

    public function unsaveStartup(Corporate $corporate, string $startupId): Corporate
    {
        $saved = collect($corporate->saved_startup_ids ?? [])
            ->reject(fn (string $savedId) => $savedId === $startupId)
            ->values()
            ->all();

        $corporate->forceFill(['saved_startup_ids' => $saved])->save();

        return $corporate->refresh();
    }

    public function hasSavedStartup(?Corporate $corporate, string $startupId): bool
    {
        return $corporate
            && in_array($startupId, $corporate->saved_startup_ids ?? [], true);
    }

    public function matchesForStartup(Startup $startup, int $limit = 5): SupportCollection
    {
        $startupIndustry = mb_strtolower((string) ($startup->industry ?? ''));
        $startupKeywords = collect($startup->search_keywords ?? [])
            ->map(fn (string $keyword) => mb_strtolower($keyword))
            ->all();

        return Corporate::query()
            ->where('status', CorporateStatus::APPROVED->value)
            ->orderBy('approved_at', 'desc')
            ->limit(30)
            ->get()
            ->sortByDesc(function (Corporate $corporate) use ($startupIndustry, $startupKeywords): int {
                $score = 0;

                if ($startupIndustry !== '' && mb_strtolower((string) $corporate->industry) === $startupIndustry) {
                    $score += 20;
                }

                $corporateKeywords = collect($corporate->search_keywords ?? [])
                    ->map(fn (string $keyword) => mb_strtolower($keyword))
                    ->all();

                $score += count(array_intersect($corporateKeywords, $startupKeywords)) * 3;

                return $score;
            })
            ->take($limit)
            ->values();
    }
}
