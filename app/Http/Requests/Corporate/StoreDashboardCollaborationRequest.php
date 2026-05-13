<?php

namespace App\Http\Requests\Corporate;

use App\Models\CollaborationRequest;
use Illuminate\Foundation\Http\FormRequest;

class StoreDashboardCollaborationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', CollaborationRequest::class) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'startup_id' => ['required', 'string'],
            'objective' => ['nullable', 'string', 'max:160'],
            'timeline' => ['nullable', 'string', 'max:120'],
            'message' => ['required', 'string', 'min:30', 'max:1500'],
        ];
    }
}
