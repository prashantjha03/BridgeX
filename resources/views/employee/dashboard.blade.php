@extends('layouts.app')

@section('title', 'Employee Dashboard | BridgeX')

@section('content')
    <div>
        <p class="text-sm font-semibold uppercase tracking-[0.18em] text-teal-700">Employee Dashboard</p>
        <h1 class="mt-2 text-3xl font-semibold tracking-normal text-stone-950">Partnership operations queue</h1>
    </div>

    <div class="mt-8 grid gap-4 md:grid-cols-3">
        <x-stat-card label="Pending approvals" :value="$pendingApprovals" />
        <x-stat-card label="Pending requests" :value="$pendingRequests" />
        <x-stat-card label="Recent collaborations" :value="$recentCollaborations->count()" />
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <section class="glass-panel p-6">
            <h2 class="text-xl font-semibold text-stone-950">Startup approval queue</h2>
            <div class="mt-5 divide-y divide-stone-200">
                @forelse ($pendingStartups as $startup)
                    <div class="py-4 first:pt-0 last:pb-0">
                        <p class="font-semibold text-stone-900">{{ $startup->name }}</p>
                        <p class="mt-1 text-sm text-stone-500">{{ $startup->industry }} · {{ $startup->funding_stage }}</p>
                    </div>
                @empty
                    <p class="text-sm text-stone-500">No approvals pending.</p>
                @endforelse
            </div>
        </section>

        <section class="glass-panel p-6">
            <h2 class="text-xl font-semibold text-stone-950">Recent collaborations</h2>
            <div class="mt-5 divide-y divide-stone-200">
                @forelse ($recentCollaborations as $collaboration)
                    <div class="py-4 first:pt-0 last:pb-0">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="font-semibold text-stone-900">{{ $collaboration->title }}</p>
                                <p class="mt-1 text-sm text-stone-500">{{ $collaboration->summary }}</p>
                            </div>
                            <x-status-badge :status="$collaboration->status" />
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-stone-500">No collaborations yet.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection
