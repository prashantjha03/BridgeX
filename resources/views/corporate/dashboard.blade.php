@extends('layouts.app')

@section('title', 'Corporate Owner Dashboard | BridgeX')

@section('content')
    @php
        $companyName = $profile?->company_name ?? auth()->user()->name;
        $pendingCount = $pendingRequests->count();
        $acceptedCount = $requestStatusCounts['accepted'] ?? 0;
        $declinedCount = $requestStatusCounts['declined'] ?? 0;
    @endphp

    <section class="overflow-hidden rounded-lg bg-stone-950 text-white shadow-xl shadow-stone-200">
        <div class="grid gap-8 p-6 lg:grid-cols-[1.1fr_0.9fr] lg:p-8">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.18em] text-cyan-200">Corporate owner workspace</p>
                <h1 class="mt-3 text-3xl font-semibold tracking-normal sm:text-4xl">{{ $companyName }}</h1>
                <p class="mt-4 max-w-3xl text-sm leading-6 text-stone-300">
                    Discover qualified startups, maintain a shortlist, send collaboration requests, and track accepted workspaces from one operational dashboard.
                </p>
                <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('corporate.startups.index') }}" class="btn-gradient">Find startups</a>
                    <a href="#new-outreach" class="inline-flex items-center justify-center rounded-lg border border-white/15 bg-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/15">Send request</a>
                    <a href="{{ route('corporate.profile.edit') }}" class="inline-flex items-center justify-center rounded-lg border border-white/15 bg-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/15">Edit thesis</a>
                </div>
            </div>

            <div class="rounded-lg border border-white/10 bg-white/10 p-5">
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <p class="text-sm text-stone-300">Profile completion</p>
                        <p class="mt-2 text-4xl font-semibold">{{ $completion }}%</p>
                    </div>
                    <span class="rounded-lg bg-cyan-300/15 px-3 py-1 text-xs font-semibold text-cyan-100 ring-1 ring-cyan-200/20">{{ $approvedStartups }} startups live</span>
                </div>
                <div class="mt-5 h-2 rounded-full bg-white/15">
                    <div class="h-2 rounded-full bg-gradient-to-r from-teal-300 to-indigo-300" style="width: {{ $completion }}%"></div>
                </div>
                <div class="mt-5 grid grid-cols-3 gap-3 text-center text-sm">
                    <div class="rounded-lg bg-white/10 p-3">
                        <p class="text-stone-400">Pending</p>
                        <p class="mt-1 text-xl font-semibold">{{ $pendingCount }}</p>
                    </div>
                    <div class="rounded-lg bg-white/10 p-3">
                        <p class="text-stone-400">Accepted</p>
                        <p class="mt-1 text-xl font-semibold">{{ $acceptedCount }}</p>
                    </div>
                    <div class="rounded-lg bg-white/10 p-3">
                        <p class="text-stone-400">Declined</p>
                        <p class="mt-1 text-xl font-semibold">{{ $declinedCount }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="mt-6 grid gap-4 md:grid-cols-4">
        <x-stat-card label="Saved startups" :value="$savedStartups->count()" hint="Shortlisted targets" />
        <x-stat-card label="Requests sent" :value="$requests->count()" hint="Total outreach" />
        <x-stat-card label="Pending replies" :value="$pendingCount" hint="Awaiting startup owner" />
        <x-stat-card label="Collaborations" :value="$collaborations->count()" hint="Accepted workspaces" />
    </div>

    <div class="mt-8 grid gap-6 xl:grid-cols-[1.2fr_0.8fr]">
        <section class="glass-panel p-6">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-xl font-semibold text-stone-950">Request pipeline</h2>
                    <p class="mt-1 text-sm text-stone-500">Track startup responses and accepted partnership workspaces.</p>
                </div>
                <a href="{{ route('corporate.requests.index') }}" class="subtle-link">Open all</a>
            </div>

            <div class="mt-5 divide-y divide-stone-200">
                @forelse ($requestRows as $row)
                    @php
                        $requestModel = $row['request'];
                        $startup = $row['startup'];
                    @endphp
                    <div class="py-5 first:pt-0 last:pb-0">
                        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <p class="font-semibold text-stone-950">{{ $startup?->name ?? 'Startup profile' }}</p>
                                    <x-status-badge :status="$requestModel->status" />
                                </div>
                                <p class="mt-2 text-sm font-medium text-stone-700">{{ $requestModel->objective ?? 'Collaboration request' }}</p>
                                <p class="mt-2 text-sm leading-6 text-stone-500">{{ $requestModel->message }}</p>
                                <div class="mt-3 flex flex-wrap gap-2 text-xs font-semibold text-stone-600">
                                    <span class="rounded-lg bg-stone-100 px-3 py-1">{{ $startup?->industry ?? 'Industry not set' }}</span>
                                    <span class="rounded-lg bg-stone-100 px-3 py-1">{{ $requestModel->timeline ?? 'Timeline to align' }}</span>
                                    <span class="rounded-lg bg-stone-100 px-3 py-1">{{ $requestModel->created_at?->diffForHumans() ?? 'Recently' }}</span>
                                </div>
                            </div>
                            @if ($startup)
                                <a href="{{ route('corporate.startups.show', $startup) }}" class="btn-secondary px-4 py-2">Open</a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="rounded-lg border border-dashed border-stone-300 p-6 text-sm text-stone-500">
                        No requests yet. Browse startups or use the outreach form to start a focused collaboration message.
                    </div>
                @endforelse
            </div>
        </section>

        <div class="grid gap-6">
            <section class="glass-panel p-6">
                <h2 class="text-xl font-semibold text-stone-950">Next actions</h2>
                <div class="mt-5 divide-y divide-stone-200">
                    @forelse ($nextActions as $action)
                        <a href="{{ $action['href'] }}" class="flex items-start gap-3 py-4 first:pt-0 last:pb-0">
                            <span class="mt-0.5 grid size-7 shrink-0 place-items-center rounded-full {{ $action['tone'] === 'teal' ? 'bg-teal-100 text-teal-700' : ($action['tone'] === 'amber' ? 'bg-amber-100 text-amber-700' : 'bg-stone-100 text-stone-700') }}">
                                {{ $loop->iteration }}
                            </span>
                            <span>
                                <span class="block font-semibold text-stone-900">{{ $action['label'] }}</span>
                                <span class="mt-1 block text-sm text-stone-500">{{ $action['hint'] }}</span>
                            </span>
                        </a>
                    @empty
                        <p class="text-sm text-stone-500">You are caught up.</p>
                    @endforelse
                </div>
            </section>

            <section id="new-outreach" class="glass-panel p-6">
                <h2 class="text-xl font-semibold text-stone-950">Launch outreach</h2>
                @if ($outreachStartups->isNotEmpty())
                    <form method="POST" action="{{ route('corporate.requests.store') }}" class="mt-5 grid gap-4">
                        @csrf
                        <div>
                            <label for="startup_id">Startup</label>
                            <select id="startup_id" name="startup_id">
                                @foreach ($outreachStartups as $startup)
                                    <option value="{{ $startup->getKey() }}" @selected(old('startup_id') === (string) $startup->getKey())>
                                        {{ $startup->name }} - {{ $startup->industry ?? 'Industry not set' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('startup_id') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="objective">Objective</label>
                            <input id="objective" name="objective" value="{{ old('objective') }}" placeholder="Pilot, procurement review, venture client">
                            @error('objective') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="timeline">Timeline</label>
                            <input id="timeline" name="timeline" value="{{ old('timeline') }}" placeholder="Example: 6 weeks">
                            @error('timeline') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="message">Message</label>
                            <textarea id="message" name="message" rows="5" placeholder="Explain the use case, stakeholder, and why this startup fits.">{{ old('message') }}</textarea>
                            @error('message') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                        <button class="btn-gradient" type="submit">Send request</button>
                    </form>
                @else
                    <div class="mt-5 rounded-lg border border-dashed border-stone-300 p-5 text-sm text-stone-500">
                        Save or discover approved startups before sending dashboard outreach.
                    </div>
                @endif
            </section>
        </div>
    </div>

    <div class="mt-8 grid gap-6 xl:grid-cols-3">
        <section class="glass-panel p-6 xl:col-span-2">
            <h2 class="text-xl font-semibold text-stone-950">Recent activity</h2>
            <div class="mt-5 divide-y divide-stone-200">
                @forelse ($recentActivity as $item)
                    <div class="flex items-start justify-between gap-4 py-4 first:pt-0 last:pb-0">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="font-semibold text-stone-950">{{ $item['title'] }}</p>
                                <x-status-badge :status="$item['status']" />
                            </div>
                            <p class="mt-1 text-sm text-stone-500">{{ Str::limit($item['meta'], 120) }}</p>
                        </div>
                        <span class="shrink-0 text-xs text-stone-400">{{ $item['dateLabel'] }}</span>
                    </div>
                @empty
                    <p class="text-sm text-stone-500">No activity yet.</p>
                @endforelse
            </div>
        </section>

        <section class="glass-panel p-6">
            <h2 class="text-xl font-semibold text-stone-950">Startup categories</h2>
            <div class="mt-5 divide-y divide-stone-200">
                @forelse ($startupIndustryBreakdown as $industry)
                    <div class="flex items-center justify-between gap-4 py-3 first:pt-0 last:pb-0">
                        <span class="text-sm font-medium text-stone-700">{{ $industry['label'] }}</span>
                        <span class="rounded-lg bg-stone-100 px-3 py-1 text-xs font-semibold text-stone-700">{{ $industry['count'] }}</span>
                    </div>
                @empty
                    <p class="text-sm text-stone-500">No approved startup categories yet.</p>
                @endforelse
            </div>
        </section>
    </div>

    <div class="mt-8 grid gap-6 xl:grid-cols-2">
        <section class="glass-panel p-6">
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-xl font-semibold text-stone-950">Saved startups</h2>
                <a href="{{ route('corporate.saved') }}" class="subtle-link">Manage</a>
            </div>
            <div class="mt-5 divide-y divide-stone-200">
                @forelse ($savedStartups as $startup)
                    <div class="flex flex-col gap-4 py-4 first:pt-0 last:pb-0 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="font-semibold text-stone-950">{{ $startup->name }}</p>
                            <p class="mt-1 text-sm text-stone-500">{{ $startup->industry }} / {{ $startup->funding_stage }}</p>
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('corporate.startups.show', $startup) }}" class="btn-secondary px-4 py-2">Open</a>
                            <form method="POST" action="{{ route('corporate.startups.unsave', $startup) }}">
                                @csrf
                                @method('DELETE')
                                <button class="rounded-lg border border-stone-200 bg-white px-4 py-2 text-sm font-semibold text-stone-700 transition hover:bg-stone-100" type="submit">Remove</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-stone-500">No saved startups yet. Save profiles from discovery to build your shortlist.</p>
                @endforelse
            </div>
        </section>

        <section class="glass-panel p-6">
            <h2 class="text-xl font-semibold text-stone-950">Recommended startups</h2>
            <div class="mt-5 divide-y divide-stone-200">
                @forelse ($recommendedStartups as $startup)
                    <div class="flex flex-col gap-4 py-4 first:pt-0 last:pb-0 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="font-semibold text-stone-950">{{ $startup->name }}</p>
                            <p class="mt-1 text-sm text-stone-500">{{ $startup->industry }} / {{ $startup->funding_stage }}</p>
                        </div>
                        <div class="flex gap-2">
                            <form method="POST" action="{{ route('corporate.startups.save', $startup) }}">
                                @csrf
                                <button class="btn-secondary px-4 py-2" type="submit">Save</button>
                            </form>
                            <a href="{{ route('corporate.startups.show', $startup) }}" class="subtle-link self-center">View</a>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-stone-500">No recommendations available yet.</p>
                @endforelse
            </div>
        </section>
    </div>

    <section class="glass-panel mt-8 p-6">
        <h2 class="text-xl font-semibold text-stone-950">Accepted collaborations</h2>
        <div class="mt-5 grid gap-4 md:grid-cols-2">
            @forelse ($collaborationRows as $row)
                @php
                    $collaboration = $row['collaboration'];
                    $startup = $row['startup'];
                    $progress = $row['progress'];
                @endphp
                <div class="rounded-lg border border-stone-200 bg-white p-4">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="font-semibold text-stone-950">{{ $collaboration->title }}</p>
                            <p class="mt-1 text-sm text-stone-500">{{ $startup?->name ?? 'Startup partner' }}</p>
                            <p class="mt-2 text-sm text-stone-500">{{ $collaboration->summary }}</p>
                            <div class="mt-3 h-2 rounded-full bg-stone-100">
                                <div class="h-2 rounded-full bg-teal-500" style="width: {{ $progress['percent'] }}%"></div>
                            </div>
                            <p class="mt-2 text-xs text-stone-500">{{ $progress['done'] }} of {{ $progress['total'] }} milestones complete</p>
                        </div>
                        <x-status-badge :status="$collaboration->status" />
                    </div>
                </div>
            @empty
                <p class="text-sm text-stone-500">Accepted startup requests will appear here.</p>
            @endforelse
        </div>
    </section>
@endsection
