@extends('layouts.app')

@section('title', 'Browse Startups | BridgeX')

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-teal-700">Startup Discovery</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-normal text-stone-950">Build your partnership shortlist.</h1>
            <p class="mt-2 max-w-3xl text-sm leading-6 text-stone-500">Filter approved startups, save the strongest fits, then send a scoped collaboration request from the profile view.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('corporate.startups.index') }}" class="glass-panel mt-8 grid gap-4 p-5 md:grid-cols-4">
        <div>
            <label for="search">Search</label>
            <input id="search" name="search" value="{{ $filters['search'] ?? '' }}">
        </div>
        <div>
            <label for="industry">Industry</label>
            <select id="industry" name="industry">
                <option value="">All industries</option>
                @foreach ($industries as $industry)
                    <option value="{{ $industry }}" @selected(($filters['industry'] ?? '') === $industry)>{{ $industry }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="funding_stage">Funding stage</label>
            <select id="funding_stage" name="funding_stage">
                <option value="">All stages</option>
                @foreach ($fundingStages as $stage)
                    <option value="{{ $stage }}" @selected(($filters['funding_stage'] ?? '') === $stage)>{{ $stage }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-end">
            <button class="btn-gradient w-full" type="submit">Filter</button>
        </div>
    </form>

    <div class="mt-8 grid gap-5 md:grid-cols-2 xl:grid-cols-3">
        @forelse ($startups as $startup)
            @php
                $isSaved = in_array((string) $startup->getKey(), $savedIds, true);
            @endphp
            <article class="glass-panel p-6 transition hover:-translate-y-1 hover:shadow-lg">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-teal-700">{{ $startup->industry }}</p>
                        <h2 class="mt-2 text-xl font-semibold text-stone-950">{{ $startup->name }}</h2>
                    </div>
                    <x-status-badge :status="$startup->status" />
                </div>
                <p class="mt-4 line-clamp-3 text-sm leading-6 text-stone-600">{{ $startup->description }}</p>
                <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
                    <span class="rounded-lg bg-stone-100 px-3 py-1 text-xs font-semibold text-stone-700">{{ $startup->funding_stage }}</span>
                    <div class="flex items-center gap-2">
                        @if ($isSaved)
                            <form method="POST" action="{{ route('corporate.startups.unsave', $startup) }}">
                                @csrf
                                @method('DELETE')
                                <button class="rounded-lg border border-stone-200 bg-white px-3 py-2 text-xs font-semibold text-stone-700 transition hover:bg-stone-100" type="submit">Saved</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('corporate.startups.save', $startup) }}">
                                @csrf
                                <button class="rounded-lg border border-teal-200 bg-teal-50 px-3 py-2 text-xs font-semibold text-teal-700 transition hover:bg-teal-100" type="submit">Save</button>
                            </form>
                        @endif
                        <a href="{{ route('corporate.startups.show', $startup) }}" class="subtle-link">Open profile</a>
                    </div>
                </div>
            </article>
        @empty
            <div class="glass-panel p-6 md:col-span-2 xl:col-span-3">
                <p class="text-sm text-stone-500">No startups match the current filters.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $startups->links() }}
    </div>
@endsection
