<?php

namespace App\Http\Requests\Corporate;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCorporateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('corporate') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'company_name' => ['required', 'string', 'max:180'],
            'representative_name' => ['required', 'string', 'max:160'],
            'industry' => ['required', 'string', 'max:120'],
            'collaboration_interest' => ['required', 'string', 'min:20', 'max:1500'],
            'requirements' => ['nullable', 'array', 'max:10'],
            'requirements.*' => ['nullable', 'string', 'max:180'],
        ];
    }
}
