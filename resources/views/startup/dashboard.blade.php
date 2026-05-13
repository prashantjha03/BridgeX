@extends('layouts.app')

@section('title', 'Startup Owner Dashboard | BridgeX')

@section('content')
    @php
        $profileName = $profile?->name ?? auth()->user()->name;
        $pendingCount = $pendingRequests->count();
        $acceptedCount = $requestStatusCounts['accepted'] ?? 0;
        $declinedCount = $requestStatusCounts['declined'] ?? 0;
    @endphp

    <section class="overflow-hidden rounded-lg bg-stone-950 text-white shadow-xl shadow-stone-200">
        <div class="grid gap-8 p-6 lg:grid-cols-[1.15fr_0.85fr] lg:p-8">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.18em] text-teal-200">Startup owner workspace</p>
                <h1 class="mt-3 text-3xl font-semibold tracking-normal sm:text-4xl">{{ $profileName }}</h1>
                <p class="mt-4 max-w-3xl text-sm leading-6 text-stone-300">
                    Track inbound corporate interest, submit project signals, respond to requests, and keep your profile ready for enterprise discovery.
                </p>
                <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('startup.profile.edit') }}" class="btn-gradient">Improve profile</a>
                    <a href="#quick-project" class="inline-flex items-center justify-center rounded-lg border border-white/15 bg-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/15">Add project</a>
                    <a href="#requests" class="inline-flex items-center justify-center rounded-lg border border-white/15 bg-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/15">Review requests</a>
                </div>
            </div>

            <div class="rounded-lg border border-white/10 bg-white/10 p-5">
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <p class="text-sm text-stone-300">Profile completion</p>
                        <p class="mt-2 text-4xl font-semibold">{{ $completion }}%</p>
                    </div>
                    <x-status-badge :status="$profile?->status ?? 'incomplete'" />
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
        <x-stat-card label="Interested corporates" :value="$interestedCorporates->count()" hint="Companies that reached out" />
        <x-stat-card label="Pending requests" :value="$pendingCount" hint="Needs accept or decline" />
        <x-stat-card label="Collaborations" :value="$collaborations->count()" hint="Accepted workspaces" />
        <x-stat-card label="Project submissions" :value="$projectSubmissions->count()" hint="Signals saved in profile" />
    </div>

    <div class="mt-8 grid gap-6 xl:grid-cols-[1.15fr_0.85fr]">
        <section id="requests" class="glass-panel p-6">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-xl font-semibold text-stone-950">Collaboration requests</h2>
                    <p class="mt-1 text-sm text-stone-500">Accept qualified opportunities to create a collaboration workspace.</p>
                </div>
                <a href="{{ route('startup.requests.index') }}" class="subtle-link">Open all</a>
            </div>

            <div class="mt-5 divide-y divide-stone-200">
                @forelse ($requestRows as $row)
                    @php
                        $requestModel = $row['request'];
                        $corporate = $row['corporate'];
                    @endphp
                    <div class="py-5 first:pt-0 last:pb-0">
                        <div class="grid gap-4 lg:grid-cols-[1fr_auto]">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <p class="font-semibold text-stone-950">{{ $corporate?->company_name ?? 'Corporate team' }}</p>
                                    <x-status-badge :status="$requestModel->status" />
                                </div>
                                <p class="mt-2 text-sm font-medium text-stone-700">{{ $requestModel->objective ?? 'Collaboration request' }}</p>
                                <p class="mt-2 text-sm leading-6 text-stone-500">{{ $requestModel->message }}</p>
                                <div class="mt-3 flex flex-wrap gap-2 text-xs font-semibold text-stone-600">
                                    <span class="rounded-lg bg-stone-100 px-3 py-1">{{ $corporate?->industry ?? 'Industry not set' }}</span>
                                    <span class="rounded-lg bg-stone-100 px-3 py-1">{{ $requestModel->timeline ?? 'Timeline to align' }}</span>
                                    <span class="rounded-lg bg-stone-100 px-3 py-1">{{ $requestModel->created_at?->diffForHumans() ?? 'Recently' }}</span>
                                </div>
                            </div>

                            <div class="flex items-start gap-2">
                                @if ($requestModel->status === 'pending')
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
                                @else
                                    <span class="rounded-lg bg-stone-100 px-3 py-2 text-xs font-semibold text-stone-600">Handled</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="rounded-lg border border-dashed border-stone-300 p-6 text-sm text-stone-500">
                        No corporate requests yet. A complete profile and project submissions improve discovery quality.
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

            <section id="quick-project" class="glass-panel p-6">
                <h2 class="text-xl font-semibold text-stone-950">Quick project submission</h2>
                <form method="POST" action="{{ route('startup.projects.store') }}" class="mt-5 grid gap-4">
                    @csrf
                    <div>
                        <label for="title">Project title</label>
                        <input id="title" name="title" value="{{ old('title') }}" placeholder="Pilot, use case, or product module">
                        @error('title') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="status">Status</label>
                        <select id="status" name="status">
                            @foreach (['ready' => 'Ready for review', 'pilot' => 'Pilot proposal', 'case_study' => 'Case study', 'draft' => 'Draft'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('status', 'ready') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('status') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="description">Short description</label>
                        <textarea id="description" name="description" rows="4" placeholder="What problem does this project solve?">{{ old('description') }}</textarea>
                        @error('description') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                    <button class="btn-gradient" type="submit">Save project</button>
                </form>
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
            <h2 class="text-xl font-semibold text-stone-950">Readiness checklist</h2>
            <div class="mt-5 divide-y divide-stone-200">
                @foreach ($profileTasks as $task)
                    <div class="flex items-start gap-3 py-4 first:pt-0 last:pb-0">
                        <span class="mt-0.5 grid size-6 shrink-0 place-items-center rounded-full {{ $task['done'] ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                            {{ $task['done'] ? 'OK' : '!' }}
                        </span>
                        <div>
                            <p class="font-semibold text-stone-900">{{ $task['label'] }}</p>
                            <p class="mt-1 text-sm text-stone-500">{{ $task['hint'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    <div class="mt-8 grid gap-6 xl:grid-cols-2">
        <section class="glass-panel p-6">
            <h2 class="text-xl font-semibold text-stone-950">Potential corporate matches</h2>
            <div class="mt-5 divide-y divide-stone-200">
                @forelse ($potentialCorporates as $corporate)
                    <div class="py-4 first:pt-0 last:pb-0">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="font-semibold text-stone-950">{{ $corporate->company_name }}</p>
                                <p class="mt-1 text-sm text-stone-500">{{ $corporate->industry ?? 'Industry not set' }}</p>
                                <p class="mt-2 text-sm leading-6 text-stone-500">{{ Str::limit($corporate->collaboration_interest, 120) }}</p>
                            </div>
                            <span class="rounded-lg bg-teal-50 px-3 py-1 text-xs font-semibold text-teal-700">Match</span>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-stone-500">No approved corporate matches yet.</p>
                @endforelse
            </div>
        </section>

        <section class="glass-panel p-6">
            <h2 class="text-xl font-semibold text-stone-950">Collaboration workspaces</h2>
            <div class="mt-5 divide-y divide-stone-200">
                @forelse ($collaborationRows as $row)
                    @php
                        $collaboration = $row['collaboration'];
                        $corporate = $row['corporate'];
                        $progress = $row['progress'];
                    @endphp
                    <div class="py-4 first:pt-0 last:pb-0">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="font-semibold text-stone-950">{{ $collaboration->title }}</p>
                                <p class="mt-1 text-sm text-stone-500">{{ $corporate?->company_name ?? 'Corporate partner' }}</p>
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
                    <p class="text-sm text-stone-500">Accepted requests will appear here as collaboration workspaces.</p>
                @endforelse
            </div>
        </section>
    </div>

    <section class="glass-panel mt-8 p-6">
        <div class="flex items-center justify-between gap-4">
            <h2 class="text-xl font-semibold text-stone-950">Project submissions</h2>
            <a href="{{ route('startup.projects.index') }}" class="subtle-link">Manage</a>
        </div>
        <div class="mt-5 grid gap-4 md:grid-cols-3">
            @forelse ($projectSubmissions as $project)
                <div class="rounded-lg border border-stone-200 bg-white p-4">
                    <div class="flex items-start justify-between gap-3">
                        <p class="font-semibold text-stone-950">{{ data_get($project, 'title', 'Untitled project') }}</p>
                        <x-status-badge :status="data_get($project, 'status', 'ready')" />
                    </div>
                    <p class="mt-2 text-sm text-stone-500">{{ Str::limit(data_get($project, 'description', 'No description added.'), 120) }}</p>
                    <p class="mt-3 text-xs text-stone-400">{{ data_get($project, 'submitted_at', 'Saved in profile') }}</p>
                </div>
            @empty
                <p class="text-sm text-stone-500">Add project submissions to help corporates understand where to engage.</p>
            @endforelse
        </div>
    </section>
@endsection
