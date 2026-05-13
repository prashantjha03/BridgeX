@extends('layouts.app')

@section('title', 'Admin Dashboard | BridgeX')

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-teal-700">Admin Dashboard</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-normal text-stone-950">Platform operations</h1>
        </div>
        <a href="{{ route('admin.users.index') }}" class="btn-gradient">Manage users</a>
    </div>

    <div class="mt-8 grid gap-4 md:grid-cols-4">
        <x-stat-card label="Total users" :value="$totalUsers" />
        <x-stat-card label="Pending approvals" :value="$pendingApprovals" />
        <x-stat-card label="Pending requests" :value="$pendingRequests" />
        <x-stat-card label="Active collaborations" :value="$activeCollaborations" />
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-[0.8fr_1.2fr]">
        <section class="glass-panel p-6">
            <h2 class="text-xl font-semibold text-stone-950">Users by role</h2>
            <div class="mt-5 grid gap-3">
                @foreach ($roleCounts as $role => $count)
                    <div class="flex items-center justify-between rounded-lg bg-stone-100 px-4 py-3">
                        <span class="text-sm font-medium text-stone-700">{{ Illuminate\Support\Str::headline($role) }}</span>
                        <span class="text-sm font-semibold text-stone-950">{{ $count }}</span>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="glass-panel p-6">
            <h2 class="text-xl font-semibold text-stone-950">Pending startup approvals</h2>
            <div class="mt-5 divide-y divide-stone-200">
                @forelse ($pendingStartups as $startup)
                    <div class="py-4 first:pt-0 last:pb-0">
                        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                            <div>
                                <p class="font-semibold text-stone-900">{{ $startup->name }}</p>
                                <p class="mt-1 text-sm text-stone-500">{{ $startup->industry }} · {{ $startup->funding_stage }}</p>
                            </div>
                            <div class="flex gap-2">
                                <form method="POST" action="{{ route('admin.startups.approve', $startup) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn-secondary px-4 py-2" type="submit">Approve</button>
                                </form>
                                <button 
                                    onclick="openRejectModal('startup', '{{ $startup->_id }}', '{{ $startup->name }}')"
                                    class="rounded-lg border border-rose-200 bg-white px-4 py-2 text-sm font-semibold text-rose-700 transition hover:bg-rose-50" 
                                    type="button">
                                    Reject
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-stone-500">No startup approvals pending.</p>
                @endforelse
            </div>
        </section>
    </div>

    <div class="mt-6">
        <section class="glass-panel p-6">
            <h2 class="text-xl font-semibold text-stone-950">Pending corporate approvals</h2>
            <div class="mt-5 divide-y divide-stone-200">
                @forelse ($pendingCorporates as $corporate)
                    <div class="py-4 first:pt-0 last:pb-0">
                        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                            <div>
                                <p class="font-semibold text-stone-900">{{ $corporate->company_name }}</p>
                                <p class="mt-1 text-sm text-stone-500">{{ $corporate->industry }} · Representative: {{ $corporate->representative_name }}</p>
                            </div>
                            <div class="flex gap-2">
                                <form method="POST" action="{{ route('admin.corporates.approve', $corporate) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn-secondary px-4 py-2" type="submit">Approve</button>
                                </form>
                                <button 
                                    onclick="openRejectModal('corporate', '{{ $corporate->_id }}', '{{ $corporate->company_name }}')"
                                    class="rounded-lg border border-rose-200 bg-white px-4 py-2 text-sm font-semibold text-rose-700 transition hover:bg-rose-50" 
                                    type="button">
                                    Reject
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-stone-500">No corporate approvals pending.</p>
                @endforelse
            </div>
        </section>
    </div>

    <!-- Rejection Modal -->
    <div id="rejectModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black bg-opacity-50">
        <div class="glass-panel mx-4 w-full max-w-md p-6">
            <h3 class="text-xl font-semibold text-stone-950">Reject <span id="entityType"></span></h3>
            <p class="mt-2 text-sm text-stone-600">You are about to reject <strong id="entityName"></strong>. Please provide a reason for rejection.</p>
            
            <form id="rejectForm" method="POST" action="" class="mt-4">
                @csrf
                @method('PATCH')
                
                <div>
                    <label for="rejection_remark" class="block text-sm font-medium text-stone-700">Rejection Remark</label>
                    <textarea 
                        id="rejection_remark" 
                        name="rejection_remark" 
                        rows="4" 
                        class="mt-1 w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none focus:ring-1 focus:ring-teal-500"
                        placeholder="Enter reason for rejection (optional)"
                        maxlength="500"
                    ></textarea>
                    <p class="mt-1 text-xs text-stone-500">Maximum 500 characters</p>
                </div>

                <div class="mt-6 flex gap-3">
                    <button 
                        type="button" 
                        onclick="closeRejectModal()"
                        class="flex-1 rounded-lg border border-stone-300 bg-white px-4 py-2 text-sm font-semibold text-stone-700 transition hover:bg-stone-50">
                        Cancel
                    </button>
                    <button 
                        type="submit"
                        class="flex-1 rounded-lg border border-rose-200 bg-rose-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-rose-700">
                        Reject
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openRejectModal(type, id, name) {
            const modal = document.getElementById('rejectModal');
            const form = document.getElementById('rejectForm');
            const entityType = document.getElementById('entityType');
            const entityName = document.getElementById('entityName');
            
            entityType.textContent = type === 'startup' ? 'Startup' : 'Corporate';
            entityName.textContent = name;
            
            if (type === 'startup') {
                form.action = `/admin/startups/${id}/reject`;
            } else {
                form.action = `/admin/corporates/${id}/reject`;
            }
            
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeRejectModal() {
            const modal = document.getElementById('rejectModal');
            const textarea = document.getElementById('rejection_remark');
            
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            textarea.value = '';
        }

        // Close modal when clicking outside
        document.getElementById('rejectModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeRejectModal();
            }
        });

        // Close modal on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeRejectModal();
            }
        });
    </script>
@endsection
