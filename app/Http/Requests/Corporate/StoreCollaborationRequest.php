<?php

namespace App\Http\Requests\Corporate;

use Illuminate\Foundation\Http\FormRequest;

class StoreCollaborationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', \App\Models\CollaborationRequest::class) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'objective' => ['nullable', 'string', 'max:160'],
            'timeline' => ['nullable', 'string', 'max:120'],
            'message' => ['required', 'string', 'min:30', 'max:1500'],
        ];
    }
}
