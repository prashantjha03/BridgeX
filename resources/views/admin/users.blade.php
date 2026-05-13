@extends('layouts.app')

@section('title', 'Users | BridgeX')

@section('content')
    <div>
        <p class="text-sm font-semibold uppercase tracking-[0.18em] text-teal-700">Users</p>
        <h1 class="mt-2 text-3xl font-semibold tracking-normal text-stone-950">Manage platform access.</h1>
    </div>

    <section class="glass-panel mt-8 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-stone-200 text-sm">
                <thead class="bg-stone-100 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">
                    <tr>
                        <th class="px-5 py-4">User</th>
                        <th class="px-5 py-4">Role</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4">Last login</th>
                        <th class="px-5 py-4">Controls</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200 bg-white/70">
                    @foreach ($users as $user)
                        <tr>
                            <td class="px-5 py-4">
                                <p class="font-semibold text-stone-950">{{ $user->name }}</p>
                                <p class="mt-1 text-stone-500">{{ $user->email }}</p>
                            </td>
                            <td class="px-5 py-4">{{ Illuminate\Support\Str::headline($user->roleValue() ?? 'unassigned') }}</td>
                            <td class="px-5 py-4"><x-status-badge :status="$user->status ?? 'active'" /></td>
                            <td class="px-5 py-4 text-stone-500">{{ $user->last_login_at?->diffForHumans() ?? 'Never' }}</td>
                            <td class="px-5 py-4">
                                @if (auth()->user()->hasRole('super_admin') && ! auth()->user()->is($user))
                                    <form method="POST" action="{{ route('super-admin.users.role.update', $user) }}" class="flex min-w-56 gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="role" class="py-2">
                                            @foreach (\App\Enums\UserRole::cases() as $role)
                                                <option value="{{ $role->value }}" @selected($user->roleValue() === $role->value)>{{ $role->label() }}</option>
                                            @endforeach
                                        </select>
                                        <button class="btn-secondary px-3 py-2" type="submit">Save</button>
                                    </form>
                                @else
                                    <span class="text-stone-400">View only</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <div class="mt-6">
        {{ $users->links() }}
    </div>
@endsection
