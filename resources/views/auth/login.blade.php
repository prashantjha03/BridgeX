@extends('layouts.public')

@section('title', 'Login | BridgeX')

@section('content')
    <section class="section-shell grid min-h-[calc(100svh-9rem)] items-center gap-10 py-12 lg:grid-cols-[0.8fr_1.2fr]">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-teal-700">Startup and Corporate Access</p>
            <h1 class="mt-3 text-4xl font-semibold tracking-normal text-stone-950">One workspace for both sides of the partnership table.</h1>
            <p class="mt-5 text-lg leading-8 text-stone-600">Use your startup or corporate credentials. Internal teams sign in through the secure admin route.</p>
            <a href="{{ route('admin.login') }}" class="subtle-link mt-6 inline-flex">Internal employee login</a>
        </div>

        <form method="POST" action="{{ route('login.store') }}" class="glass-panel p-6">
            @csrf

            <div class="grid gap-5">
                <div>
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" autofocus>
                    @error('email') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" autocomplete="current-password">
                    @error('password') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <label class="flex items-center gap-3">
                    <input class="size-4 rounded border-stone-300 text-teal-600 focus:ring-teal-500" type="checkbox" name="remember" value="1">
                    <span class="text-sm text-stone-600">Remember this device</span>
                </label>
            </div>

            <button class="btn-gradient mt-6 w-full" type="submit">Login</button>

            <div class="mt-6 text-center">
                <p class="text-sm text-stone-600">Don't have an account?</p>
                <div class="mt-2 flex gap-3">
                    <a href="{{ route('register.startup') }}" class="flex-1 rounded-lg border border-teal-200 bg-white px-4 py-2 text-sm font-semibold text-teal-700 transition hover:bg-teal-50">
                        Register as Startup
                    </a>
                    <a href="{{ route('register.corporate') }}" class="flex-1 rounded-lg border border-teal-200 bg-white px-4 py-2 text-sm font-semibold text-teal-700 transition hover:bg-teal-50">
                        Register as Corporate
                    </a>
                </div>
            </div>

            <div class="mt-6 rounded-lg bg-stone-100 px-4 py-3 text-sm text-stone-600">
                Demo accounts use <span class="font-semibold text-stone-900">password</span>: startup@bridgex.test and corporate@bridgex.test.
            </div>
        </form>
    </section>
@endsection
