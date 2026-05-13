<?php

namespace App\Http\Controllers\Auth;

use App\Enums\CorporateStatus;
use App\Enums\StartupStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterCorporateRequest;
use App\Http\Requests\Auth\RegisterStartupRequest;
use App\Models\Corporate;
use App\Models\Startup;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function showStartupForm(): View
    {
        return view('auth.register-startup');
    }

    public function showCorporateForm(): View
    {
        return view('auth.register-corporate');
    }

    public function registerStartup(RegisterStartupRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        try {
            // Create user account
            $user = User::create([
                'name' => $validated['founder_name'],
                'email' => Str::lower($validated['email']),
                'password' => Hash::make($validated['password']),
                'role' => UserRole::STARTUP->value,
                'status' => 'active',
                'email_verified_at' => now(),
            ]);

            // Create startup profile with pending status
            $keywords = $this->generateKeywords([
                $validated['name'],
                $validated['industry'],
                $validated['funding_stage'],
                $validated['description'] ?? '',
            ]);

            Startup::create([
                'user_id' => (string) $user->getKey(),
                'name' => $validated['name'],
                'founder_name' => $validated['founder_name'],
                'email' => Str::lower($validated['email']),
                'industry' => $validated['industry'],
                'funding_stage' => $validated['funding_stage'],
                'description' => $validated['description'] ?? null,
                'portfolio' => [],
                'project_submissions' => [],
                'search_keywords' => $keywords,
                'status' => StartupStatus::PENDING->value,
                'approved_at' => null,
                'rejected_at' => null,
                'reviewed_by' => null,
                'rejection_remark' => null,
            ]);

            // Log the user in
            Auth::login($user);
            $request->session()->regenerate();

            return redirect()->route('startup.dashboard')
                ->with('status', 'Registration successful! Your account is pending admin approval.');
        } catch (\Exception $e) {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['email' => 'Registration failed. Please try again.']);
        }
    }

    public function registerCorporate(RegisterCorporateRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        try {
            // Create user account
            $user = User::create([
                'name' => $validated['representative_name'],
                'email' => Str::lower($validated['email']),
                'password' => Hash::make($validated['password']),
                'role' => UserRole::CORPORATE->value,
                'status' => 'active',
                'email_verified_at' => now(),
            ]);

            // Create corporate profile with pending status
            $keywords = $this->generateKeywords([
                $validated['company_name'],
                $validated['industry'],
                $validated['collaboration_interest'] ?? '',
            ]);

            Corporate::create([
                'user_id' => (string) $user->getKey(),
                'company_name' => $validated['company_name'],
                'representative_name' => $validated['representative_name'],
                'email' => Str::lower($validated['email']),
                'industry' => $validated['industry'],
                'collaboration_interest' => $validated['collaboration_interest'] ?? null,
                'requirements' => [],
                'saved_startup_ids' => [],
                'search_keywords' => $keywords,
                'status' => CorporateStatus::PENDING->value,
                'approved_at' => null,
                'rejected_at' => null,
                'reviewed_by' => null,
                'rejection_remark' => null,
            ]);

            // Log the user in
            Auth::login($user);
            $request->session()->regenerate();

            return redirect()->route('corporate.dashboard')
                ->with('status', 'Registration successful! Your account is pending admin approval.');
        } catch (\Exception $e) {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['email' => 'Registration failed. Please try again.']);
        }
    }

    /**
     * Generate search keywords from text fields
     *
     * @param  array<int, string>  $fields
     * @return array<int, string>
     */
    private function generateKeywords(array $fields): array
    {
        $text = implode(' ', array_filter($fields));

        return collect(preg_split('/\s+/', mb_strtolower($text)) ?: [])
            ->map(fn (string $word) => trim($word))
            ->filter(fn (string $word) => mb_strlen($word) >= 2)
            ->unique()
            ->values()
            ->all();
    }
}
