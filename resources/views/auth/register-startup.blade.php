@extends('layouts.public')

@section('title', 'Startup Registration | BridgeX')

@section('content')
    <section class="section-shell grid min-h-[calc(100svh-9rem)] items-center gap-10 py-12 lg:grid-cols-[0.8fr_1.2fr]">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-teal-700">Startup Registration</p>
            <h1 class="mt-3 text-4xl font-semibold tracking-normal text-stone-950">Join BridgeX as a Startup</h1>
            <p class="mt-5 text-lg leading-8 text-stone-600">Create your startup account and connect with corporate partners. Your account will be reviewed by our admin team before activation.</p>
            <div class="mt-6 space-y-2">
                <p class="text-sm text-stone-600">Already have an account? <a href="{{ route('login') }}" class="subtle-link">Login here</a></p>
                <p class="text-sm text-stone-600">Are you a corporate? <a href="{{ route('register.corporate') }}" class="subtle-link">Register as Corporate</a></p>
            </div>
        </div>

        <form method="POST" action="{{ route('register.startup.store') }}" class="glass-panel p-6">
            @csrf

            <div class="grid gap-5">
                <div>
                    <label for="name">Startup Name <span class="text-rose-600">*</span></label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus>
                    @error('name') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="founder_name">Founder Name <span class="text-rose-600">*</span></label>
                    <input id="founder_name" name="founder_name" type="text" value="{{ old('founder_name') }}" required>
                    @error('founder_name') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email">Email Address <span class="text-rose-600">*</span></label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>
                    @error('email') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="industry">Industry <span class="text-rose-600">*</span></label>
                    <select id="industry" name="industry" required>
                        <option value="">Select Industry</option>
                        <option value="Technology" {{ old('industry') === 'Technology' ? 'selected' : '' }}>Technology</option>
                        <option value="Healthcare" {{ old('industry') === 'Healthcare' ? 'selected' : '' }}>Healthcare</option>
                        <option value="Finance" {{ old('industry') === 'Finance' ? 'selected' : '' }}>Finance</option>
                        <option value="Education" {{ old('industry') === 'Education' ? 'selected' : '' }}>Education</option>
                        <option value="E-commerce" {{ old('industry') === 'E-commerce' ? 'selected' : '' }}>E-commerce</option>
                        <option value="Manufacturing" {{ old('industry') === 'Manufacturing' ? 'selected' : '' }}>Manufacturing</option>
                        <option value="Energy" {{ old('industry') === 'Energy' ? 'selected' : '' }}>Energy</option>
                        <option value="Agriculture" {{ old('industry') === 'Agriculture' ? 'selected' : '' }}>Agriculture</option>
                        <option value="Real Estate" {{ old('industry') === 'Real Estate' ? 'selected' : '' }}>Real Estate</option>
                        <option value="Transportation" {{ old('industry') === 'Transportation' ? 'selected' : '' }}>Transportation</option>
                        <option value="Other" {{ old('industry') === 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('industry') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="funding_stage">Funding Stage <span class="text-rose-600">*</span></label>
                    <select id="funding_stage" name="funding_stage" required>
                        <option value="">Select Funding Stage</option>
                        <option value="Pre-seed" {{ old('funding_stage') === 'Pre-seed' ? 'selected' : '' }}>Pre-seed</option>
                        <option value="Seed" {{ old('funding_stage') === 'Seed' ? 'selected' : '' }}>Seed</option>
                        <option value="Series A" {{ old('funding_stage') === 'Series A' ? 'selected' : '' }}>Series A</option>
                        <option value="Series B" {{ old('funding_stage') === 'Series B' ? 'selected' : '' }}>Series B</option>
                        <option value="Series C+" {{ old('funding_stage') === 'Series C+' ? 'selected' : '' }}>Series C+</option>
                        <option value="Bootstrapped" {{ old('funding_stage') === 'Bootstrapped' ? 'selected' : '' }}>Bootstrapped</option>
                    </select>
                    @error('funding_stage') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="description">Description (Optional)</label>
                    <textarea id="description" name="description" rows="3" placeholder="Brief description of your startup">{{ old('description') }}</textarea>
                    @error('description') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password">Password <span class="text-rose-600">*</span></label>
                    <input id="password" name="password" type="password" autocomplete="new-password" required>
                    @error('password') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password_confirmation">Confirm Password <span class="text-rose-600">*</span></label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
                </div>
            </div>

            <button class="btn-gradient mt-6 w-full" type="submit">Create Startup Account</button>

            <div class="mt-6 rounded-lg bg-stone-100 px-4 py-3 text-sm text-stone-600">
                <strong>Note:</strong> Your account will be pending approval by our admin team. You'll be able to access your dashboard immediately, but full features will be available after approval.
            </div>
        </form>
    </section>
@endsection
