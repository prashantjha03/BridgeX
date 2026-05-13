<?php

namespace App\Http\Requests\Startup;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStartupProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasRole('startup') ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:160'],
            'founder_name' => ['required', 'string', 'max:160'],
            'industry' => ['required', 'string', 'max:120'],
            'funding_stage' => ['required', 'string', 'max:80'],
            'description' => ['required', 'string', 'min:40', 'max:2500'],
            'portfolio' => ['nullable', 'array', 'max:8'],
            'portfolio.*.title' => ['nullable', 'string', 'max:160'],
            'portfolio.*.url' => ['nullable', 'url', 'max:255'],
            'portfolio.*.summary' => ['nullable', 'string', 'max:400'],
            'project_submissions' => ['nullable', 'array', 'max:8'],
            'project_submissions.*.title' => ['nullable', 'string', 'max:160'],
            'project_submissions.*.description' => ['nullable', 'string', 'max:600'],
            'project_submissions.*.status' => ['nullable', 'string', 'max:80'],
            'project_submissions.*.submitted_at' => ['nullable', 'string', 'max:80'],
        ];
    }
}
