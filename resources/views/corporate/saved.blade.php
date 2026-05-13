@extends('layouts.app')

@section('title', 'Saved Startups | BridgeX')

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-teal-700">Saved Startups</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-normal text-stone-950">Your Shortlist</h1>
        </div>
    </div>

    <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @forelse ($savedStartups as $startup)
            <div class="glass-panel p-6">
                <h3 class="text-lg font-semibold text-stone-900">{{ $startup->name }}</h3>
                <p class="mt-2 text-sm text-stone-600">{{ $startup->industry }} / {{ $startup->funding_stage }}</p>
                <p class="mt-3 text-sm text-stone-600">{{ Str::limit($startup->description, 100) }}</p>
                <div class="mt-4 flex gap-2">
                    <a href="{{ route('corporate.startups.show', $startup) }}" class="btn-secondary flex-1 px-4 py-2 text-center">View</a>
                    <form method="POST" action="{{ route('corporate.startups.unsave', $startup) }}">
                        @csrf
                        @method('DELETE')
                        <button class="rounded-lg border border-stone-200 bg-white px-4 py-2 text-sm font-semibold text-stone-700 transition hover:bg-stone-50" type="submit">Remove</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full glass-panel p-12 text-center">
                <p class="text-sm font-medium text-stone-700">No saved startups yet</p>
                <p class="mt-1 text-xs text-stone-500">Browse startups and save them for later</p>
                <a href="{{ route('corporate.startups.index') }}" class="btn-gradient mt-4 inline-block">Discover Startups</a>
            </div>
        @endforelse
    </div>
@endsection
