<?php

namespace App\Services;

use App\Enums\StartupStatus;
use App\Models\Startup;
use App\Models\User;
use App\Repositories\StartupRepository;
use Illuminate\Validation\ValidationException;

class StartupProfileService
{
    public function __construct(private readonly StartupRepository $startups)
    {
    }

    public function update(User $user, array $data): Startup
    {
        $data['portfolio'] = collect($data['portfolio'] ?? [])
            ->filter(fn (array $item) => filled($item['title'] ?? null))
            ->values()
            ->all();

        $data['project_submissions'] = collect($data['project_submissions'] ?? [])
            ->filter(fn (array $item) => filled($item['title'] ?? null))
            ->values()
            ->all();

        $startup = $this->startups->findByUser($user) ?? new Startup([
            'user_id' => (string) $user->getKey(),
            'status' => StartupStatus::PENDING->value,
        ]);

        $startup->fill($data + [
            'email' => $user->email,
            'search_keywords' => $this->keywords($data),
        ]);

        $startup->save();

        return $startup->refresh();
    }

    public function addProjectSubmission(User $user, array $data): Startup
    {
        $startup = $this->startups->findByUser($user);

        if (! $startup) {
            throw ValidationException::withMessages([
                'profile' => 'Create your startup profile before adding project submissions.',
            ]);
        }

        $submissions = collect($startup->project_submissions ?? [])
            ->push([
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'status' => $data['status'] ?? 'ready',
                'submitted_at' => now()->toDateTimeString(),
            ])
            ->take(-8)
            ->values()
            ->all();

        $startup->forceFill([
            'project_submissions' => $submissions,
        ])->save();

        return $startup->refresh();
    }

    private function keywords(array $data): array
    {
        $source = implode(' ', array_filter([
            $data['name'] ?? null,
            $data['industry'] ?? null,
            $data['funding_stage'] ?? null,
            $data['description'] ?? null,
        ]));

        return collect(preg_split('/\s+/', mb_strtolower($source)) ?: [])
            ->map(fn (string $word) => trim($word, " \t\n\r\0\x0B,."))
            ->filter(fn (string $word) => mb_strlen($word) >= 2)
            ->unique()
            ->values()
            ->all();
    }
}
