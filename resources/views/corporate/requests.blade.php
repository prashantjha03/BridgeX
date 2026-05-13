@extends('layouts.app')

@section('title', 'Sent Requests | BridgeX')

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-teal-700">Collaboration Requests</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-normal text-stone-950">Track sent startup requests</h1>
        </div>
        <a href="{{ route('corporate.dashboard') }}#new-outreach" class="btn-gradient">Send request</a>
    </div>

    <div class="mt-8 grid gap-4 md:grid-cols-3">
        <x-stat-card label="Pending" :value="$requestStatusCounts['pending'] ?? 0" hint="Awaiting startup response" />
        <x-stat-card label="Accepted" :value="$requestStatusCounts['accepted'] ?? 0" hint="Workspace created" />
        <x-stat-card label="Declined" :value="$requestStatusCounts['declined'] ?? 0" hint="Closed requests" />
    </div>

    <section class="glass-panel mt-8 p-6">
        <h2 class="text-xl font-semibold text-stone-950">Sent request pipeline</h2>
        <div class="mt-5 divide-y divide-stone-200">
            @forelse ($requestRows as $row)
                @php
                    $requestModel = $row['request'];
                    $startup = $row['startup'];
                @endphp
                <div class="py-5 first:pt-0 last:pb-0">
                    <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="font-semibold text-stone-900">{{ $startup?->name ?? 'Startup profile' }}</p>
                                <x-status-badge :status="$requestModel->status" />
                            </div>
                            <p class="mt-2 text-sm font-medium text-stone-700">{{ $requestModel->objective ?? 'Collaboration request' }}</p>
                            <p class="mt-2 text-sm leading-6 text-stone-500">{{ $requestModel->message }}</p>
                            <div class="mt-3 flex flex-wrap gap-2 text-xs font-semibold text-stone-600">
                                <span class="rounded-lg bg-stone-100 px-3 py-1">{{ $startup?->industry ?? 'Industry not set' }}</span>
                                <span class="rounded-lg bg-stone-100 px-3 py-1">{{ $requestModel->timeline ?? 'Timeline to align' }}</span>
                                <span class="rounded-lg bg-stone-100 px-3 py-1">Sent {{ $requestModel->created_at?->diffForHumans() ?? 'recently' }}</span>
                            </div>
                        </div>
                        @if ($startup)
                            <a href="{{ route('corporate.startups.show', $startup) }}" class="btn-secondary px-4 py-2">Open startup</a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="rounded-lg border border-dashed border-stone-300 p-6 text-sm text-stone-500">
                    No requests sent yet. Use dashboard outreach or open a startup profile to send one.
                </div>
            @endforelse
        </div>
    </section>
@endsection
