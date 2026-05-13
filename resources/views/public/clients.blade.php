@extends('layouts.public')

@section('title', 'Our Client | BridgeX')

@section('content')
    <section class="section-shell py-16">
        <div class="max-w-3xl">
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-teal-700">Our Client</p>
            <h1 class="mt-3 text-4xl font-semibold tracking-normal text-stone-950">Registered startups and corporates in the BridgeX network.</h1>
            <p class="mt-5 text-lg leading-8 text-stone-600">
                Clients are shown category wise from the startup and corporate records stored in the database.
            </p>
        </div>

        <div class="mt-8 grid gap-4 sm:grid-cols-2">
            <x-stat-card label="Startup clients" :value="$startups->count()" hint="Registered startup profiles" />
            <x-stat-card label="Corporate clients" :value="$corporates->count()" hint="Registered corporate profiles" />
        </div>
    </section>

    <section class="border-y border-stone-200 bg-white py-16">
        <div class="section-shell">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.18em] text-teal-700">Startup</p>
                    <h2 class="mt-3 text-3xl font-semibold tracking-normal text-stone-950">Startup Clients</h2>
                </div>
                <span class="text-sm font-medium text-stone-500">{{ $startups->count() }} registered</span>
            </div>

            <div class="mt-8 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @forelse ($startups as $startup)
                    <article class="glass-panel p-6">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h3 class="text-xl font-semibold text-stone-950">{{ $startup->name }}</h3>
                                <p class="mt-2 text-sm font-medium text-teal-700">{{ $startup->industry ?? 'Industry not added' }}</p>
                            </div>
                            @if ($startup->status)
                                <span class="rounded-lg bg-stone-100 px-3 py-1 text-xs font-semibold capitalize text-stone-700">{{ $startup->status }}</span>
                            @endif
                        </div>
                        <p class="mt-4 text-sm leading-6 text-stone-600">{{ $startup->description ?: 'This startup has registered on BridgeX and is part of the startup client category.' }}</p>
                        @if ($startup->funding_stage)
                            <p class="mt-5 inline-flex rounded-lg bg-teal-50 px-3 py-1 text-xs font-semibold text-teal-800">{{ $startup->funding_stage }}</p>
                        @endif
                    </article>
                @empty
                    <div class="glass-panel p-6 text-sm text-stone-600 md:col-span-2 lg:col-span-3">
                        No startup clients are registered yet.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="section-shell py-16">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.18em] text-teal-700">Corporate</p>
                <h2 class="mt-3 text-3xl font-semibold tracking-normal text-stone-950">Corporate Clients</h2>
            </div>
            <span class="text-sm font-medium text-stone-500">{{ $corporates->count() }} registered</span>
        </div>

        <div class="mt-8 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($corporates as $corporate)
                <article class="glass-panel p-6">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h3 class="text-xl font-semibold text-stone-950">{{ $corporate->company_name }}</h3>
                            <p class="mt-2 text-sm font-medium text-teal-700">{{ $corporate->industry ?? 'Industry not added' }}</p>
                        </div>
                        @if ($corporate->status)
                            <span class="rounded-lg bg-stone-100 px-3 py-1 text-xs font-semibold capitalize text-stone-700">{{ $corporate->status }}</span>
                        @endif
                    </div>
                    <p class="mt-4 text-sm leading-6 text-stone-600">{{ $corporate->collaboration_interest ?: 'This corporate has registered on BridgeX and is part of the corporate client category.' }}</p>
                </article>
            @empty
                <div class="glass-panel p-6 text-sm text-stone-600 md:col-span-2 lg:col-span-3">
                    No corporate clients are registered yet.
                </div>
            @endforelse
        </div>
    </section>
@endsection
