<?php

namespace App\Repositories;

use App\Enums\StartupStatus;
use App\Models\Corporate;
use App\Models\Startup;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;

class StartupRepository
{
    public function find(string $id): ?Startup
    {
        return Startup::query()->find($id);
    }

    public function findByUser(User $user): ?Startup
    {
        return Startup::query()
            ->where('user_id', (string) $user->getKey())
            ->first();
    }

    public function pending(int $limit = 10): Collection
    {
        return Startup::query()
            ->where('status', StartupStatus::PENDING->value)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function approvedCount(): int
    {
        return Startup::query()
            ->where('status', StartupStatus::APPROVED->value)
            ->count();
    }

    public function pendingCount(): int
    {
        return Startup::query()
            ->where('status', StartupStatus::PENDING->value)
            ->count();
    }

    public function search(array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        $query = Startup::query()
            ->where('status', StartupStatus::APPROVED->value)
            ->orderBy('approved_at', 'desc');

        if (! empty($filters['industry'])) {
            $query->where('industry', $filters['industry']);
        }

        if (! empty($filters['funding_stage'])) {
            $query->where('funding_stage', $filters['funding_stage']);
        }

        $keywords = $this->keywords((string) ($filters['search'] ?? ''));

        if ($keywords !== []) {
            $query->whereIn('search_keywords', $keywords);
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function approve(Startup $startup, User $reviewer): Startup
    {
        $startup->forceFill([
            'status' => StartupStatus::APPROVED->value,
            'approved_at' => now(),
            'rejected_at' => null,
            'reviewed_by' => (string) $reviewer->getKey(),
        ])->save();

        return $startup->refresh();
    }

    public function reject(Startup $startup, User $reviewer): Startup
    {
        $startup->forceFill([
            'status' => StartupStatus::REJECTED->value,
            'approved_at' => null,
            'rejected_at' => now(),
            'reviewed_by' => (string) $reviewer->getKey(),
            'rejection_remark' => null,
        ])->save();

        return $startup->refresh();
    }

    public function rejectWithRemark(Startup $startup, User $reviewer, ?string $remark = null): Startup
    {
        $startup->forceFill([
            'status' => StartupStatus::REJECTED->value,
            'approved_at' => null,
            'rejected_at' => now(),
            'reviewed_by' => (string) $reviewer->getKey(),
            'rejection_remark' => $remark,
        ])->save();

        return $startup->refresh();
    }

    /**
     * @return array<int, string>
     */
    public function industries(): array
    {
        return Startup::query()
            ->where('status', StartupStatus::APPROVED->value)
            ->pluck('industry')
            ->filter()
            ->unique()
            ->sort()
            ->values()
            ->all();
    }

    /**
     * @return array<int, string>
     */
    public function fundingStages(): array
    {
        return Startup::query()
            ->where('status', StartupStatus::APPROVED->value)
            ->pluck('funding_stage')
            ->filter()
            ->unique()
            ->sort()
            ->values()
            ->all();
    }

    public function findMany(array $ids): Collection
    {
        if ($ids === []) {
            return new Collection();
        }

        return Startup::query()
            ->whereIn('_id', array_values(array_unique($ids)))
            ->get();
    }

    public function approved(int $limit = 6, array $excludeIds = []): Collection
    {
        $query = Startup::query()
            ->where('status', StartupStatus::APPROVED->value)
            ->orderBy('approved_at', 'desc')
            ->limit($limit);

        if ($excludeIds !== []) {
            $query->whereNotIn('_id', array_values(array_unique($excludeIds)));
        }

        return $query->get();
    }

    public function recommendedForCorporate(Corporate $corporate, int $limit = 6, array $excludeIds = []): SupportCollection
    {
        $query = Startup::query()
            ->where('status', StartupStatus::APPROVED->value)
            ->orderBy('approved_at', 'desc')
            ->limit(40);

        if ($excludeIds !== []) {
            $query->whereNotIn('_id', array_values(array_unique($excludeIds)));
        }

        $interestKeywords = $this->keywords((string) ($corporate->collaboration_interest ?? ''));
        $corporateIndustry = mb_strtolower((string) ($corporate->industry ?? ''));

        return $query->get()
            ->sortByDesc(function (Startup $startup) use ($corporateIndustry, $interestKeywords): int {
                $score = 0;

                if ($corporateIndustry !== '' && mb_strtolower((string) $startup->industry) === $corporateIndustry) {
                    $score += 20;
                }

                $startupKeywords = collect($startup->search_keywords ?? [])
                    ->map(fn (string $keyword) => mb_strtolower($keyword))
                    ->all();

                $score += count(array_intersect($startupKeywords, $interestKeywords)) * 3;

                return $score;
            })
            ->take($limit)
            ->values();
    }

    /**
     * @return array<int, array{label: string, count: int}>
     */
    public function approvedIndustryBreakdown(int $limit = 6): array
    {
        return Startup::query()
            ->where('status', StartupStatus::APPROVED->value)
            ->pluck('industry')
            ->filter()
            ->map(fn (string $industry) => trim($industry))
            ->filter()
            ->countBy()
            ->sortDesc()
            ->take($limit)
            ->map(fn (int $count, string $industry) => [
                'label' => $industry,
                'count' => $count,
            ])
            ->values()
            ->all();
    }

    /**
     * @return array<int, string>
     */
    private function keywords(string $value): array
    {
        return collect(preg_split('/\s+/', mb_strtolower($value)) ?: [])
            ->map(fn (string $word) => trim($word))
            ->filter(fn (string $word) => mb_strlen($word) >= 2)
            ->unique()
            ->values()
            ->all();
    }
}
