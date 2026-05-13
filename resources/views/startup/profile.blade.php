@extends('layouts.app')

@section('title', 'Startup Profile | BridgeX')

@section('content')
    @php
        $portfolioRows = old('portfolio', $profile?->portfolio ?? []);
        $projectRows = old('project_submissions', $profile?->project_submissions ?? []);
        $portfolioCount = max(count($portfolioRows), 2);
        $projectCount = max(count($projectRows), 2);
    @endphp

    <div class="max-w-5xl">
        <p class="text-sm font-semibold uppercase tracking-[0.18em] text-teal-700">Startup Profile</p>
        <h1 class="mt-2 text-3xl font-semibold tracking-normal text-stone-950">Keep your discovery profile current.</h1>

        <form method="POST" action="{{ route('startup.profile.update') }}" class="mt-8 grid gap-6">
            @csrf
            @method('PUT')

            <section class="glass-panel p-6">
                <h2 class="text-xl font-semibold text-stone-950">Company details</h2>
                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="name">Startup name</label>
                        <input id="name" name="name" value="{{ old('name', $profile?->name) }}">
                        @error('name') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="founder_name">Founder name</label>
                        <input id="founder_name" name="founder_name" value="{{ old('founder_name', $profile?->founder_name) }}">
                        @error('founder_name') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="industry">Industry</label>
                        <input id="industry" name="industry" value="{{ old('industry', $profile?->industry) }}">
                        @error('industry') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="funding_stage">Funding stage</label>
                        <input id="funding_stage" name="funding_stage" value="{{ old('funding_stage', $profile?->funding_stage) }}">
                        @error('funding_stage') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="6">{{ old('description', $profile?->description) }}</textarea>
                        @error('description') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                </div>
            </section>

            <section class="glass-panel p-6">
                <div class="flex items-center justify-between gap-4">
                    <h2 class="text-xl font-semibold text-stone-950">Portfolio proof</h2>
                    <span class="text-sm text-stone-500">Up to 8 items</span>
                </div>
                <div class="mt-5 grid gap-5">
                    @for ($i = 0; $i < $portfolioCount; $i++)
                        <div class="rounded-lg border border-stone-200 bg-white p-4">
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="portfolio_title_{{ $i }}">Portfolio title</label>
                                    <input id="portfolio_title_{{ $i }}" name="portfolio[{{ $i }}][title]" value="{{ data_get($portfolioRows, $i.'.title') }}">
                                    @error('portfolio.'.$i.'.title') <p class="field-error">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label for="portfolio_url_{{ $i }}">Portfolio URL</label>
                                    <input id="portfolio_url_{{ $i }}" name="portfolio[{{ $i }}][url]" value="{{ data_get($portfolioRows, $i.'.url') }}">
                                    @error('portfolio.'.$i.'.url') <p class="field-error">{{ $message }}</p> @enderror
                                </div>
                                <div class="sm:col-span-2">
                                    <label for="portfolio_summary_{{ $i }}">Summary</label>
                                    <textarea id="portfolio_summary_{{ $i }}" name="portfolio[{{ $i }}][summary]" rows="3">{{ data_get($portfolioRows, $i.'.summary', data_get($portfolioRows, $i.'.description')) }}</textarea>
                                    @error('portfolio.'.$i.'.summary') <p class="field-error">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>
                    @endfor
                </div>
            </section>

            <section class="glass-panel p-6">
                <div class="flex items-center justify-between gap-4">
                    <h2 class="text-xl font-semibold text-stone-950">Project submissions</h2>
                    <a href="{{ route('startup.projects.index') }}" class="subtle-link">Add from projects page</a>
                </div>
                <div class="mt-5 grid gap-5">
                    @for ($i = 0; $i < $projectCount; $i++)
                        <div class="rounded-lg border border-stone-200 bg-white p-4">
                            <input type="hidden" name="project_submissions[{{ $i }}][submitted_at]" value="{{ data_get($projectRows, $i.'.submitted_at') }}">
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="project_title_{{ $i }}">Project title</label>
                                    <input id="project_title_{{ $i }}" name="project_submissions[{{ $i }}][title]" value="{{ data_get($projectRows, $i.'.title') }}">
                                    @error('project_submissions.'.$i.'.title') <p class="field-error">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label for="project_status_{{ $i }}">Status</label>
                                    <input id="project_status_{{ $i }}" name="project_submissions[{{ $i }}][status]" value="{{ data_get($projectRows, $i.'.status', 'ready') }}">
                                    @error('project_submissions.'.$i.'.status') <p class="field-error">{{ $message }}</p> @enderror
                                </div>
                                <div class="sm:col-span-2">
                                    <label for="project_description_{{ $i }}">Description</label>
                                    <textarea id="project_description_{{ $i }}" name="project_submissions[{{ $i }}][description]" rows="3">{{ data_get($projectRows, $i.'.description') }}</textarea>
                                    @error('project_submissions.'.$i.'.description') <p class="field-error">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>
                    @endfor
                </div>
            </section>

            <button class="btn-gradient w-fit" type="submit">Save startup profile</button>
        </form>
    </div>
@endsection
