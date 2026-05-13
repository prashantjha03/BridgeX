<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title', 'BridgeX')</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <header class="sticky top-0 z-40 border-b border-white/60 bg-white/85 backdrop-blur-xl">
            <nav class="section-shell flex min-h-16 items-center justify-between gap-4">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <span class="grid size-9 place-items-center rounded-lg bg-stone-950 text-sm font-bold text-white">BX</span>
                    <span class="text-base font-semibold tracking-normal">BridgeX</span>
                </a>

                <div class="hidden items-center gap-1 md:flex">
                    <x-nav-link :href="route('about')" :active="request()->routeIs('about')">About Us</x-nav-link>
                    <x-nav-link :href="route('our-client')" :active="request()->routeIs('our-client')">Our Client</x-nav-link>
                    <x-nav-link :href="route('team')" :active="request()->routeIs('team')">Team</x-nav-link>
                    <x-nav-link :href="route('contact')" :active="request()->routeIs('contact')">Contact</x-nav-link>
                </div>

                <div class="flex items-center gap-2">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn-secondary px-4 py-2">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="subtle-link hidden sm:inline">Login</a>
                        <a href="{{ route('login') }}" class="btn-gradient px-4 py-2">Join BridgeX</a>
                    @endauth
                </div>
            </nav>
        </header>

        <main>
            @yield('content')
        </main>

        <footer class="border-t border-stone-200 bg-white">
            <div class="section-shell flex flex-col gap-4 py-8 text-sm text-stone-500 sm:flex-row sm:items-center sm:justify-between">
                <p>&copy; {{ date('Y') }} BridgeX. Startup-corporate collaboration infrastructure.</p>
                <div class="flex gap-4">
                    <a class="subtle-link" href="{{ route('about') }}">About</a>
                    <a class="subtle-link" href="{{ route('our-client') }}">Clients</a>
                    <a class="subtle-link" href="{{ route('team') }}">Team</a>
                    <a class="subtle-link" href="{{ route('admin.login') }}">Internal login</a>
                    <a class="subtle-link" href="{{ route('contact') }}">Contact</a>
                </div>
            </div>
        </footer>
    </body>
</html>
