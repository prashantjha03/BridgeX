@extends('layouts.app')

@section('title', 'Super Admin Dashboard | BridgeX')

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-teal-700">Super Admin</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-normal text-stone-950">Full system control</h1>
        </div>
        <a href="{{ route('super-admin.settings') }}" class="btn-gradient">Platform settings</a>
    </div>

    <div class="mt-8 grid gap-4 md:grid-cols-4">
        <x-stat-card label="Total users" :value="$totalUsers" />
        <x-stat-card label="Pending approvals" :value="$pendingApprovals" />
        <x-stat-card label="Pending requests" :value="$pendingRequests" />
        <x-stat-card label="Active collaborations" :value="$activeCollaborations" />
    </div>

    <section class="glass-panel mt-8 p-6">
        <h2 class="text-xl font-semibold text-stone-950">Role assignment matrix</h2>
        <div class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
            @foreach ($availableRoles as $role)
                <div class="rounded-lg bg-stone-100 p-4">
                    <p class="font-semibold text-stone-950">{{ $role->label() }}</p>
                    <p class="mt-2 text-sm text-stone-500">{{ $role->isInternal() ? 'Internal route access' : 'Public route access' }}</p>
                </div>
            @endforeach
        </div>
    </section>
@endsection
