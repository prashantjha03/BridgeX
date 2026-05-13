@extends('layouts.public')

@section('title', 'BridgeX | Startup Corporate Collaboration')

@section('content')
    <section class="relative overflow-hidden bg-stone-950 bg-cover bg-center text-white" style="background-image: linear-gradient(90deg, rgba(12,10,9,0.94), rgba(12,10,9,0.74) 42%, rgba(12,10,9,0.32)), url('{{ asset('images/hero-bridge-network.png') }}')">
        <div class="section-shell relative grid min-h-[calc(100svh-4rem)] items-center gap-10 py-16 lg:grid-cols-[0.95fr_1.05fr] lg:py-20">
            <div class="max-w-3xl">
                <p class="text-sm font-semibold uppercase tracking-[0.18em] text-teal-200">BridgeX Network</p>
                <h1 class="mt-5 text-5xl font-semibold tracking-normal text-white sm:text-6xl lg:text-7xl">BridgeX</h1>
                <p class="mt-6 max-w-2xl text-lg leading-8 text-stone-200">
                    A secure SaaS platform where high-potential startups and enterprise teams discover, qualify, and launch partnership opportunities.
                </p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('login') }}" class="btn-gradient">Enter the network</a>
                    <a href="{{ route('register.startup') }}" class="inline-flex items-center justify-center rounded-lg border border-white/20 bg-white/10 px-5 py-3 text-sm font-semibold text-white backdrop-blur transition hover:-translate-y-0.5 hover:bg-white/15">
                        Register as Startup
                    </a>
                    <a href="{{ route('register.corporate') }}" class="inline-flex items-center justify-center rounded-lg border border-white/20 bg-white/10 px-5 py-3 text-sm font-semibold text-white backdrop-blur transition hover:-translate-y-0.5 hover:bg-white/15">
                        Register as Corporate
                    </a>
                </div>
            </div>

            <div class="relative min-h-[430px]">
                <div class="dark-glass absolute right-0 top-0 w-full max-w-xl p-5">
                    <div class="flex items-center justify-between border-b border-white/10 pb-4">
                        <div>
                            <p class="text-sm text-stone-300">Opportunity pipeline</p>
                            <p class="mt-1 text-2xl font-semibold">38 qualified matches</p>
                        </div>
                        <span class="rounded-lg bg-emerald-400/15 px-3 py-1 text-xs font-semibold text-emerald-200 ring-1 ring-emerald-300/20">Live</span>
                    </div>
                    <div class="mt-5 grid gap-3">
                        @foreach ([
                            ['name' => 'FluxGrid AI', 'industry' => 'Climate Tech', 'score' => '94'],
                            ['name' => 'MedSupply Mesh', 'industry' => 'Health Tech', 'score' => '88'],
                            ['name' => 'LedgerLoop', 'industry' => 'FinTech', 'score' => '84'],
                        ] as $item)
                            <div class="rounded-lg border border-white/10 bg-white/10 p-4">
                                <div class="flex items-center justify-between gap-4">
                                    <div>
                                        <p class="font-semibold">{{ $item['name'] }}</p>
                                        <p class="mt-1 text-sm text-stone-300">{{ $item['industry'] }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-xs text-stone-400">Fit score</p>
                                        <p class="text-xl font-semibold text-teal-200">{{ $item['score'] }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="dark-glass absolute bottom-0 left-0 w-[82%] p-5">
                    <p class="text-sm font-medium text-stone-300">Collaboration request</p>
                    <p class="mt-3 text-xl font-semibold">Northstar Industries x FluxGrid AI</p>
                    <div class="mt-5 grid grid-cols-3 gap-3 text-center text-sm">
                        <div class="rounded-lg bg-white/10 p-3">
                            <p class="text-stone-400">Stage</p>
                            <p class="mt-1 font-semibold text-white">Discovery</p>
                        </div>
                        <div class="rounded-lg bg-white/10 p-3">
                            <p class="text-stone-400">Timeline</p>
                            <p class="mt-1 font-semibold text-white">8 weeks</p>
                        </div>
                        <div class="rounded-lg bg-white/10 p-3">
                            <p class="text-stone-400">Owner</p>
                            <p class="mt-1 font-semibold text-white">BD</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-shell grid gap-4 py-10 sm:grid-cols-3">
        <x-stat-card label="Approved startups" value="120+" hint="Curated by industry, traction, and readiness" />
        <x-stat-card label="Corporate programs" value="42" hint="Innovation, procurement, and venture teams" />
        <x-stat-card label="Pilot lanes" value="18" hint="From discovery to commercial partnership" />
    </section>

    <section class="border-y border-stone-200 bg-white py-16">
        <div class="section-shell grid gap-8 lg:grid-cols-3">
            @foreach ([
                ['title' => 'Qualified discovery', 'body' => 'Startups show portfolio, funding stage, and project submissions while corporates filter by real collaboration needs.'],
                ['title' => 'Controlled access', 'body' => 'Public accounts and internal teams use separate login surfaces backed by middleware-level role checks.'],
                ['title' => 'Operational dashboards', 'body' => 'Each role lands in a focused workspace with requests, approvals, saved startups, analytics, and system controls.'],
            ] as $feature)
                <article class="glass-panel p-6 transition hover:-translate-y-1 hover:shadow-lg">
                    <h2 class="text-xl font-semibold text-stone-950">{{ $feature['title'] }}</h2>
                    <p class="mt-4 text-sm leading-6 text-stone-600">{{ $feature['body'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <section class="section-shell grid gap-8 py-16 lg:grid-cols-[0.8fr_1.2fr]">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-teal-700">Built for partnership teams</p>
            <h2 class="mt-3 text-3xl font-semibold tracking-normal text-stone-950">From first signal to pilot approval.</h2>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            @foreach (['Startup approval queues', 'Saved corporate shortlists', 'Collaboration request tracking', 'Super admin role governance'] as $item)
                <div class="glass-panel p-5">
                    <p class="font-semibold text-stone-900">{{ $item }}</p>
                </div>
            @endforeach
        </div>
    </section>
@endsection
