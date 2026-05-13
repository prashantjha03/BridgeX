@extends('layouts.app')

@section('title', 'Startup Analytics | BridgeX')

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-teal-700">Startup Analytics</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-normal text-stone-950">Database-backed performance metrics</h1>
        </div>
    </div>

    <div class="mt-8 grid gap-4 md:grid-cols-4">
        <x-stat-card label="Requests received" :value="$requests->count()" hint="All inbound requests" />
        <x-stat-card label="Pending" :value="$requestStatusCounts['pending'] ?? 0" hint="Needs response" />
        <x-stat-card label="Collaborations" :value="$collaborations->count()" hint="Accepted workspaces" />
        <x-stat-card label="Profile completion" value="{{ $completion }}%" hint="Discovery readiness" />
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <section class="glass-panel p-6">
            <h2 class="text-xl font-semibold text-stone-950">Request status mix</h2>
            <div class="mt-5 grid gap-3">
                @foreach (['pending' => 'Pending', 'accepted' => 'Accepted', 'declined' => 'Declined'] as $status => $label)
                    @php
                        $count = $requestStatusCounts[$status] ?? 0;
                        $width = $requests->count() > 0 ? round(($count / max($requests->count(), 1)) * 100) : 0;
                    @endphp
                    <div>
                        <div class="mb-2 flex items-center justify-between text-sm">
                            <span class="font-medium text-stone-700">{{ $label }}</span>
                            <span class="text-stone-500">{{ $count }}</span>
                        </div>
                        <div class="h-2 rounded-full bg-stone-100">
                            <div class="h-2 rounded-full bg-teal-500" style="width: {{ $width }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="glass-panel p-6">
            <h2 class="text-xl font-semibold text-stone-950">Recent activity</h2>
            <div class="mt-5 divide-y divide-stone-200">
                @forelse ($recentActivity as $item)
                    <div class="flex items-start justify-between gap-4 py-4 first:pt-0 last:pb-0">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="font-semibold text-stone-900">{{ $item['title'] }}</p>
                                <x-status-badge :status="$item['status']" />
                            </div>
                            <p class="mt-1 text-sm text-stone-500">{{ Str::limit($item['meta'], 100) }}</p>
                        </div>
                        <span class="shrink-0 text-xs text-stone-400">{{ $item['dateLabel'] }}</span>
                    </div>
                @empty
                    <p class="text-sm text-stone-500">No activity yet.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection
