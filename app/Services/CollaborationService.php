<?php

namespace App\Services;

use App\Enums\RequestStatus;
use App\Models\CollaborationRequest;
use App\Models\Startup;
use App\Models\User;
use App\Repositories\CollaborationRepository;
use App\Repositories\CollaborationRequestRepository;
use App\Repositories\CorporateRepository;
use App\Repositories\StartupRepository;
use Illuminate\Validation\ValidationException;

class CollaborationService
{
    public function __construct(
        private readonly CorporateRepository $corporates,
        private readonly CollaborationRequestRepository $requests,
        private readonly StartupRepository $startups,
        private readonly CollaborationRepository $collaborations,
    ) {
    }

    public function sendRequest(User $user, Startup $startup, array $data): CollaborationRequest
    {
        $corporate = $this->corporates->findByUser($user);

        if (! $corporate) {
            throw ValidationException::withMessages([
                'profile' => 'Create a corporate profile before sending requests.',
            ]);
        }

        if ($this->requests->existsOpen((string) $startup->getKey(), (string) $corporate->getKey())) {
            throw ValidationException::withMessages([
                'startup' => 'An open collaboration request already exists for this startup.',
            ]);
        }

        return $this->requests->create([
            'startup_id' => (string) $startup->getKey(),
            'corporate_id' => (string) $corporate->getKey(),
            'requested_by' => (string) $user->getKey(),
            'message' => $data['message'],
            'objective' => $data['objective'] ?? null,
            'timeline' => $data['timeline'] ?? null,
            'status' => RequestStatus::PENDING->value,
            'metadata' => [
                'source' => 'corporate_dashboard',
            ],
        ]);
    }

    public function respondAsStartup(
        User $user,
        CollaborationRequest $request,
        RequestStatus $status,
    ): CollaborationRequest {
        $startup = $this->startups->findByUser($user);

        if (! $startup || (string) $startup->getKey() !== (string) $request->startup_id) {
            throw ValidationException::withMessages([
                'request' => 'You can only respond to requests for your startup.',
            ]);
        }

        if ($request->status !== RequestStatus::PENDING->value) {
            throw ValidationException::withMessages([
                'request' => 'This request has already been handled.',
            ]);
        }

        $updated = $this->requests->updateStatus($request, $status);

        if ($status === RequestStatus::ACCEPTED) {
            $corporate = $this->corporates->find((string) $request->corporate_id);

            if ($corporate) {
                $this->collaborations->createFromAcceptedRequest($updated, $startup, $corporate);
            }
        }

        return $updated;
    }
}
