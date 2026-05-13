@extends('layouts.app')

@section('title', 'Active Collaborations | BridgeX')

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-teal-700">Corporate Collaborations</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-normal text-stone-950">Manage ongoing partnerships</h1>
        </div>
        <a href="{{ route('corporate.dashboard') }}#new-outreach" class="btn-gradient">New outreach</a>
    </div>

    <div class="mt-8 grid gap-4 md:grid-cols-3">
        <x-stat-card label="Workspaces" :value="$collaborations->count()" hint="Accepted requests" />
        <x-stat-card label="Pending replies" :value="$requestStatusCounts['pending'] ?? 0" hint="Awaiting response" />
        <x-stat-card label="Saved startups" :value="$savedStartups->count()" hint="Future opportunities" />
    </div>

    <section class="glass-panel mt-8 p-6">
        <h2 class="text-xl font-semibold text-stone-950">Collaboration workspaces</h2>
        <div class="mt-5 grid gap-4 md:grid-cols-2">
            @forelse ($collaborationRows as $row)
                @php
                    $collaboration = $row['collaboration'];
                    $startup = $row['startup'];
                    $progress = $row['progress'];
                @endphp
                <article class="rounded-lg border border-stone-200 bg-white p-5">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="font-semibold text-stone-950">{{ $collaboration->title }}</p>
                            <p class="mt-1 text-sm text-stone-500">{{ $startup?->name ?? 'Startup partner' }}</p>
                        </div>
                        <x-status-badge :status="$collaboration->status" />
                    </div>
                    <p class="mt-3 text-sm leading-6 text-stone-600">{{ $collaboration->summary }}</p>
                    <div class="mt-4 h-2 rounded-full bg-stone-100">
                        <div class="h-2 rounded-full bg-teal-500" style="width: {{ $progress['percent'] }}%"></div>
                    </div>
                    <p class="mt-2 text-xs text-stone-500">{{ $progress['done'] }} of {{ $progress['total'] }} milestones complete</p>
                    @if ($collaboration->milestones)
                        <div class="mt-4 grid gap-2">
                            @foreach ($collaboration->milestones as $milestone)
                                <div class="flex items-center justify-between gap-3 rounded-lg bg-stone-50 px-3 py-2">
                                    <span class="text-sm font-medium text-stone-700">{{ data_get($milestone, 'name', 'Milestone') }}</span>
                                    <span class="text-xs font-semibold text-stone-500">{{ data_get($milestone, 'status', 'Upcoming') }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </article>
            @empty
                <div class="rounded-lg border border-dashed border-stone-300 p-8 text-center md:col-span-2">
                    <p class="text-sm font-medium text-stone-700">No active collaboration workspaces yet</p>
                    <p class="mt-1 text-xs text-stone-500">Accepted startup requests will appear here.</p>
                </div>
            @endforelse
        </div>
    </section>
@endsection
