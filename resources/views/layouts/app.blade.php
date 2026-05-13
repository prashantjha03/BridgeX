<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title', 'BridgeX Dashboard')</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <!-- Heroicons -->
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    </head>
    <body class="min-h-screen bg-stone-50">
        <div class="min-h-screen lg:grid lg:grid-cols-[17rem_1fr]">
            <aside class="border-b border-stone-200 bg-white lg:border-b-0 lg:border-r lg:h-screen lg:sticky lg:top-0 lg:overflow-y-auto">
                <div class="flex h-full flex-col gap-6 px-4 py-5">
                    <!-- Logo & User Info -->
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                        <span class="grid size-9 place-items-center rounded-lg bg-stone-950 text-sm font-bold text-white">BX</span>
                        <span>
                            <span class="block text-sm font-semibold text-stone-950">BridgeX</span>
                            <span class="block text-xs text-stone-500">{{ auth()->user()->roleEnum()?->label() ?? 'User' }}</span>
                        </span>
                    </a>

                    <!-- Navigation -->
                    <nav class="flex flex-col gap-1">
                        <!-- Dashboard -->
                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" icon="home">
                            Dashboard
                        </x-nav-link>

                        @if (auth()->user()->hasRole('startup'))
                            <!-- Startup Navigation -->
                            <div class="mt-4 mb-2">
                                <p class="px-3 text-xs font-semibold uppercase tracking-wider text-stone-400">Startup</p>
                            </div>
                            
                            <x-nav-link :href="route('startup.profile.edit')" :active="request()->routeIs('startup.profile.*')" icon="user">
                                My Profile
                            </x-nav-link>
                            
                            <x-nav-link :href="route('startup.analytics')" :active="request()->routeIs('startup.analytics')" icon="chart">
                                Analytics
                            </x-nav-link>
                            
                            <x-nav-link :href="route('startup.requests.index')" :active="request()->routeIs('startup.requests.*')" icon="briefcase">
                                Collaboration Requests
                            </x-nav-link>
                            
                            <x-nav-link :href="route('startup.projects.index')" :active="request()->routeIs('startup.projects.*')" icon="document">
                                Projects & Portfolio
                            </x-nav-link>
                            
                            <x-nav-link :href="route('startup.notifications')" :active="request()->routeIs('startup.notifications')" icon="bell">
                                Notifications
                            </x-nav-link>
                        @endif

                        @if (auth()->user()->hasRole('corporate'))
                            <!-- Corporate Navigation -->
                            <div class="mt-4 mb-2">
                                <p class="px-3 text-xs font-semibold uppercase tracking-wider text-stone-400">Corporate</p>
                            </div>
                            
                            <x-nav-link :href="route('corporate.startups.index')" :active="request()->routeIs('corporate.startups.index')" icon="search">
                                Discover Startups
                            </x-nav-link>
                            
                            <x-nav-link :href="route('corporate.saved')" :active="request()->routeIs('corporate.saved')" icon="bookmark">
                                Saved Startups
                            </x-nav-link>
                            
                            <x-nav-link :href="route('corporate.collaborations')" :active="request()->routeIs('corporate.collaborations')" icon="handshake">
                                Active Collaborations
                            </x-nav-link>
                            
                            <x-nav-link :href="route('corporate.requests.index')" :active="request()->routeIs('corporate.requests.*')" icon="mail">
                                Sent Requests
                            </x-nav-link>
                            
                            <x-nav-link :href="route('corporate.profile.edit')" :active="request()->routeIs('corporate.profile.*')" icon="building">
                                Company Profile
                            </x-nav-link>
                            
                            <x-nav-link :href="route('corporate.analytics')" :active="request()->routeIs('corporate.analytics')" icon="chart">
                                Analytics
                            </x-nav-link>
                            
                            <x-nav-link :href="route('corporate.notifications')" :active="request()->routeIs('corporate.notifications')" icon="bell">
                                Notifications
                            </x-nav-link>
                        @endif

                        @if (auth()->user()->hasRole('admin', 'super_admin'))
                            <!-- Admin Navigation -->
                            <div class="mt-4 mb-2">
                                <p class="px-3 text-xs font-semibold uppercase tracking-wider text-stone-400">Administration</p>
                            </div>
                            
                            <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" icon="chart">
                                Overview
                            </x-nav-link>
                            
                            <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')" icon="users">
                                User Management
                            </x-nav-link>
                            
                            <x-nav-link :href="route('admin.approvals')" :active="request()->routeIs('admin.approvals')" icon="check">
                                Pending Approvals
                            </x-nav-link>
                            
                            <x-nav-link :href="route('admin.startups.index')" :active="request()->routeIs('admin.startups.*')" icon="rocket">
                                Startups
                            </x-nav-link>
                            
                            <x-nav-link :href="route('admin.corporates.index')" :active="request()->routeIs('admin.corporates.*')" icon="building">
                                Corporates
                            </x-nav-link>
                            
                            <x-nav-link :href="route('admin.collaborations')" :active="request()->routeIs('admin.collaborations')" icon="handshake">
                                Collaborations
                            </x-nav-link>
                            
                            <x-nav-link :href="route('admin.reports')" :active="request()->routeIs('admin.reports')" icon="document">
                                Reports
                            </x-nav-link>
                            
                            <x-nav-link :href="route('admin.activity')" :active="request()->routeIs('admin.activity')" icon="bell">
                                Activity Log
                            </x-nav-link>
                        @endif

                        @if (auth()->user()->hasRole('super_admin'))
                            <!-- Super Admin Navigation -->
                            <div class="mt-4 mb-2">
                                <p class="px-3 text-xs font-semibold uppercase tracking-wider text-stone-400">System</p>
                            </div>
                            
                            <x-nav-link :href="route('super-admin.settings')" :active="request()->routeIs('super-admin.settings')" icon="cog">
                                System Settings
                            </x-nav-link>
                            
                            <x-nav-link :href="route('super-admin.security')" :active="request()->routeIs('super-admin.security')" icon="shield">
                                Security
                            </x-nav-link>
                            
                            <x-nav-link :href="route('super-admin.database')" :active="request()->routeIs('super-admin.database')" icon="database">
                                Database
                            </x-nav-link>
                            
                            <x-nav-link :href="route('super-admin.email-templates')" :active="request()->routeIs('super-admin.email-templates')" icon="mail">
                                Email Templates
                            </x-nav-link>
                        @endif

                        @if (auth()->user()->hasRole('employee'))
                            <!-- Employee Navigation -->
                            <div class="mt-4 mb-2">
                                <p class="px-3 text-xs font-semibold uppercase tracking-wider text-stone-400">Employee</p>
                            </div>
                            
                            <x-nav-link :href="route('employee.tasks')" :active="request()->routeIs('employee.tasks')" icon="briefcase">
                                My Tasks
                            </x-nav-link>
                            
                            <x-nav-link :href="route('employee.startups')" :active="request()->routeIs('employee.startups')" icon="rocket">
                                Startups
                            </x-nav-link>
                            
                            <x-nav-link :href="route('employee.collaborations')" :active="request()->routeIs('employee.collaborations')" icon="handshake">
                                Collaborations
                            </x-nav-link>
                            
                            <x-nav-link :href="route('employee.reports')" :active="request()->routeIs('employee.reports')" icon="document">
                                Reports
                            </x-nav-link>
                        @endif

                        <!-- Common Links -->
                        <div class="mt-4 mb-2">
                            <p class="px-3 text-xs font-semibold uppercase tracking-wider text-stone-400">Account</p>
                        </div>
                        
                        <x-nav-link :href="route('account.settings')" :active="request()->routeIs('account.settings')" icon="user">
                            Account Settings
                        </x-nav-link>
                        
                        <x-nav-link :href="route('help')" :active="request()->routeIs('help')" icon="help">
                            Help & Support
                        </x-nav-link>
                    </nav>

                    <!-- Logout Button -->
                    <form method="POST" action="{{ route('logout') }}" class="mt-auto pt-4 border-t border-stone-200">
                        @csrf
                        <button class="btn-secondary w-full px-4 py-2 flex items-center justify-center gap-2" type="submit">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            Logout
                        </button>
                    </form>
                </div>
            </aside>

            <main class="px-4 py-6 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-7xl">
                    @if (session('status'))
                        <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                            {{ session('status') }}
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </body>
</html>
