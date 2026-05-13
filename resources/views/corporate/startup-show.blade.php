@extends('layouts.app')

@section('title', $startup->name.' | BridgeX')

@section('content')
    <div class="grid gap-8 lg:grid-cols-[0.85fr_1.15fr]">
        <section>
            <a href="{{ route('corporate.startups.index') }}" class="subtle-link">Back to discovery</a>
            <h1 class="mt-4 text-3xl font-semibold tracking-normal text-stone-950">{{ $startup->name }}</h1>
            <div class="mt-4 flex flex-wrap gap-2">
                <span class="rounded-lg bg-teal-50 px-3 py-1 text-xs font-semibold text-teal-700">{{ $startup->industry }}</span>
                <span class="rounded-lg bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">{{ $startup->funding_stage }}</span>
                <x-status-badge :status="$startup->status" />
            </div>
            <p class="mt-6 text-base leading-7 text-stone-600">{{ $startup->description }}</p>

            <div class="mt-8 grid gap-3 sm:grid-cols-3">
                <div class="glass-panel p-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-stone-500">Founder</p>
                    <p class="mt-2 font-semibold text-stone-950">{{ $startup->founder_name }}</p>
                </div>
                <div class="glass-panel p-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-stone-500">Stage</p>
                    <p class="mt-2 font-semibold text-stone-950">{{ $startup->funding_stage }}</p>
                </div>
                <div class="glass-panel p-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-stone-500">Projects</p>
                    <p class="mt-2 font-semibold text-stone-950">{{ collect($startup->project_submissions ?? [])->count() }}</p>
                </div>
            </div>

            <div class="mt-8 grid gap-4">
                @forelse (($startup->portfolio ?? []) as $project)
                    <div class="glass-panel p-5">
                        <h2 class="font-semibold text-stone-950">{{ data_get($project, 'title') }}</h2>
                        <p class="mt-2 text-sm leading-6 text-stone-600">{{ data_get($project, 'summary') }}</p>
                    </div>
                @empty
                    <div class="glass-panel p-5 text-sm text-stone-500">No public portfolio items yet.</div>
                @endforelse
            </div>
        </section>

        <section class="glass-panel p-6">
            <div class="flex flex-col gap-3 sm:flex-row">
                @if ($isSaved)
                    <form method="POST" action="{{ route('corporate.startups.unsave', $startup) }}">
                        @csrf
                        @method('DELETE')
                        <button class="btn-secondary w-full sm:w-auto" type="submit">Remove from saved</button>
                    </form>
                @else
                    <form method="POST" action="{{ route('corporate.startups.save', $startup) }}">
                        @csrf
                        <button class="btn-secondary w-full sm:w-auto" type="submit">Save startup</button>
                    </form>
                @endif
            </div>

            <form method="POST" action="{{ route('corporate.startups.request', $startup) }}" class="mt-8">
                @csrf
                <h2 class="text-xl font-semibold text-stone-950">Send collaboration request</h2>
                <div class="mt-5 grid gap-5">
                    <div>
                        <label for="objective">Objective</label>
                        <input id="objective" name="objective" value="{{ old('objective') }}">
                        @error('objective') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="timeline">Timeline</label>
                        <input id="timeline" name="timeline" value="{{ old('timeline') }}">
                        @error('timeline') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="message">Message</label>
                        <textarea id="message" name="message" rows="7">{{ old('message') }}</textarea>
                        @error('message') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                </div>
                <button class="btn-gradient mt-6" type="submit">Send request</button>
            </form>
        </section>
    </div>
@endsection
