@extends('layouts.app')

@section('title', 'Projects & Portfolio | BridgeX')

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-teal-700">Projects & Portfolio</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-normal text-stone-950">Showcase startup work</h1>
        </div>
        <a href="{{ route('startup.profile.edit') }}" class="btn-secondary px-4 py-2">Edit profile</a>
    </div>

    <div class="mt-8 grid gap-6 xl:grid-cols-[0.8fr_1.2fr]">
        <section class="glass-panel p-6">
            <h2 class="text-xl font-semibold text-stone-950">Add project submission</h2>
            <p class="mt-1 text-sm text-stone-500">Projects are saved to your startup profile and shown on the dashboard.</p>

            <form method="POST" action="{{ route('startup.projects.store') }}" class="mt-5 grid gap-4">
                @csrf
                <div>
                    <label for="title">Project title</label>
                    <input id="title" name="title" value="{{ old('title') }}" placeholder="AI workflow pilot">
                    @error('title') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        @foreach (['ready' => 'Ready for review', 'pilot' => 'Pilot proposal', 'case_study' => 'Case study', 'draft' => 'Draft'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', 'ready') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('status') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="description">Short description</label>
                    <textarea id="description" name="description" rows="5" placeholder="Describe the project, ideal corporate partner, and expected outcome.">{{ old('description') }}</textarea>
                    @error('description') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <button class="btn-gradient" type="submit">Save project</button>
            </form>
        </section>

        <section class="glass-panel p-6">
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-xl font-semibold text-stone-950">Project submissions</h2>
                <span class="text-sm text-stone-500">{{ $projectSubmissions->count() }} saved</span>
            </div>
            <div class="mt-5 grid gap-4 md:grid-cols-2">
                @forelse ($projectSubmissions as $submission)
                    <div class="rounded-lg border border-stone-200 bg-white p-4">
                        <div class="flex items-start justify-between gap-3">
                            <h3 class="font-semibold text-stone-900">{{ data_get($submission, 'title', 'Untitled Submission') }}</h3>
                            <x-status-badge :status="data_get($submission, 'status', 'ready')" />
                        </div>
                        <p class="mt-2 text-sm leading-6 text-stone-600">{{ data_get($submission, 'description', 'No description added.') }}</p>
                        <p class="mt-3 text-xs text-stone-400">Saved {{ data_get($submission, 'submitted_at', 'in profile') }}</p>
                    </div>
                @empty
                    <div class="rounded-lg border border-dashed border-stone-300 p-8 text-center md:col-span-2">
                        <p class="text-sm font-medium text-stone-700">No project submissions</p>
                        <p class="mt-1 text-xs text-stone-500">Add a project to show corporates where to start.</p>
                    </div>
                @endforelse
            </div>
        </section>
    </div>

    <section class="glass-panel mt-8 p-6">
        <div class="flex items-center justify-between gap-4">
            <h2 class="text-xl font-semibold text-stone-950">Portfolio proof</h2>
            <span class="text-sm text-stone-500">{{ $portfolioItems->count() }} item{{ $portfolioItems->count() === 1 ? '' : 's' }}</span>
        </div>
        <div class="mt-5 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($portfolioItems as $item)
                <div class="rounded-lg border border-stone-200 bg-white p-4">
                    <h3 class="font-semibold text-stone-900">{{ data_get($item, 'title', 'Untitled') }}</h3>
                    <p class="mt-2 text-sm text-stone-600">{{ data_get($item, 'summary', data_get($item, 'description', 'No description added.')) }}</p>
                    @if (data_get($item, 'url'))
                        <a href="{{ data_get($item, 'url') }}" target="_blank" class="subtle-link mt-3 inline-flex">
                            View project
                        </a>
                    @endif
                </div>
            @empty
                <div class="rounded-lg border border-dashed border-stone-300 p-8 text-center md:col-span-2 lg:col-span-3">
                    <p class="text-sm font-medium text-stone-700">No portfolio items yet</p>
                    <p class="mt-1 text-xs text-stone-500">Add portfolio proof from the profile page.</p>
                </div>
            @endforelse
        </div>
    </section>
@endsection
