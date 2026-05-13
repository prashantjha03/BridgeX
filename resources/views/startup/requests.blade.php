@extends('layouts.app')

@section('title', 'Collaboration Requests | BridgeX')

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-teal-700">Collaboration Requests</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-normal text-stone-950">Manage inbound corporate requests</h1>
        </div>
        <a href="{{ route('startup.dashboard') }}" class="btn-secondary px-4 py-2">Back to dashboard</a>
    </div>

    <div class="mt-8 grid gap-4 md:grid-cols-3">
        <x-stat-card label="Pending" :value="$requestStatusCounts['pending'] ?? 0" hint="Needs a response" />
        <x-stat-card label="Accepted" :value="$requestStatusCounts['accepted'] ?? 0" hint="Workspace created" />
        <x-stat-card label="Declined" :value="$requestStatusCounts['declined'] ?? 0" hint="Closed requests" />
    </div>

    <section class="glass-panel mt-8 p-6">
        <h2 class="text-xl font-semibold text-stone-950">Pending requests</h2>
        <div class="mt-5 divide-y divide-stone-200">
            @forelse ($pendingRequests as $row)
                @php
                    $requestModel = $row['request'];
                    $corporate = $row['corporate'];
                @endphp
                <div class="py-5 first:pt-0 last:pb-0">
                    <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="font-semibold text-stone-900">{{ $corporate?->company_name ?? 'Unknown Corporate' }}</p>
                                <x-status-badge :status="$requestModel->status" />
                            </div>
                            <p class="mt-2 text-sm font-medium text-stone-700">{{ $requestModel->objective ?? 'Collaboration request' }}</p>
                            <p class="mt-2 text-sm leading-6 text-stone-500">{{ $requestModel->message }}</p>
                            <div class="mt-3 flex flex-wrap gap-2 text-xs font-semibold text-stone-600">
                                <span class="rounded-lg bg-stone-100 px-3 py-1">{{ $corporate?->industry ?? 'Industry not set' }}</span>
                                <span class="rounded-lg bg-stone-100 px-3 py-1">{{ $requestModel->timeline ?? 'Timeline to align' }}</span>
                                <span class="rounded-lg bg-stone-100 px-3 py-1">Received {{ $requestModel->created_at?->diffForHumans() ?? 'recently' }}</span>
                            </div>
                        </div>
                        <div class="flex gap-2">
                            <form method="POST" action="{{ route('startup.requests.accept', $requestModel) }}">
                                @csrf
                                @method('PATCH')
                                <button class="btn-gradient px-4 py-2" type="submit">Accept</button>
                            </form>
                            <form method="POST" action="{{ route('startup.requests.decline', $requestModel) }}">
                                @csrf
                                @method('PATCH')
                                <button class="rounded-lg border border-rose-200 bg-white px-4 py-2 text-sm font-semibold text-rose-700 transition hover:bg-rose-50" type="submit">Decline</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <p class="py-4 text-sm text-stone-500">No pending requests.</p>
            @endforelse
        </div>
    </section>

    <section class="glass-panel mt-6 p-6">
        <h2 class="text-xl font-semibold text-stone-950">Request history</h2>
        <div class="mt-5 divide-y divide-stone-200">
            @forelse ($requestRows->filter(fn ($row) => $row['request']->status !== 'pending') as $row)
                @php
                    $requestModel = $row['request'];
                    $corporate = $row['corporate'];
                @endphp
                <div class="flex items-start justify-between gap-4 py-4 first:pt-0 last:pb-0">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="font-semibold text-stone-900">{{ $corporate?->company_name ?? 'Unknown Corporate' }}</p>
                            <x-status-badge :status="$requestModel->status" />
                        </div>
                        <p class="mt-1 text-sm text-stone-500">{{ $requestModel->objective ?? 'Collaboration request' }}</p>
                    </div>
                    <span class="shrink-0 text-xs text-stone-400">{{ $requestModel->responded_at?->diffForHumans() ?? $requestModel->updated_at?->diffForHumans() }}</span>
                </div>
            @empty
                <p class="py-4 text-sm text-stone-500">No handled requests yet.</p>
            @endforelse
        </div>
    </section>
@endsection
