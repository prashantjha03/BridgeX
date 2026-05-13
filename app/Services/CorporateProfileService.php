<?php

namespace App\Services;

use App\Models\Corporate;
use App\Models\User;
use App\Repositories\CorporateRepository;

class CorporateProfileService
{
    public function __construct(private readonly CorporateRepository $corporates)
    {
    }

    public function update(User $user, array $data): Corporate
    {
        $data['requirements'] = collect($data['requirements'] ?? [])
            ->filter(fn (?string $requirement) => filled($requirement))
            ->values()
            ->all();

        $corporate = $this->corporates->findByUser($user) ?? new Corporate([
            'user_id' => (string) $user->getKey(),
            'saved_startup_ids' => [],
        ]);

        $corporate->fill($data + [
            'email' => $user->email,
            'search_keywords' => $this->keywords($data),
        ]);

        $corporate->save();

        return $corporate->refresh();
    }

    private function keywords(array $data): array
    {
        $source = implode(' ', array_filter([
            $data['company_name'] ?? null,
            $data['industry'] ?? null,
            $data['collaboration_interest'] ?? null,
        ]));

        return collect(preg_split('/\s+/', mb_strtolower($source)) ?: [])
            ->map(fn (string $word) => trim($word, " \t\n\r\0\x0B,."))
            ->filter(fn (string $word) => mb_strlen($word) >= 2)
            ->unique()
            ->values()
            ->all();
    }
}
