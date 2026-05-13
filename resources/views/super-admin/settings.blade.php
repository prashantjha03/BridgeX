@extends('layouts.app')

@section('title', 'Platform Settings | BridgeX')

@section('content')
    <div class="max-w-4xl">
        <p class="text-sm font-semibold uppercase tracking-[0.18em] text-teal-700">Platform Settings</p>
        <h1 class="mt-2 text-3xl font-semibold tracking-normal text-stone-950">Governance controls.</h1>

        <section class="glass-panel mt-8 p-6">
            <h2 class="text-xl font-semibold text-stone-950">Role boundaries</h2>
            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                @foreach ($roles as $role)
                    <div class="rounded-lg border border-stone-200 bg-white p-4">
                        <p class="font-semibold text-stone-950">{{ $role->label() }}</p>
                        <p class="mt-2 text-sm leading-6 text-stone-500">
                            {{ $role->isInternal() ? 'Uses the secure /admin/login surface and internal dashboards.' : 'Uses the shared startup and corporate login surface.' }}
                        </p>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
@endsection
