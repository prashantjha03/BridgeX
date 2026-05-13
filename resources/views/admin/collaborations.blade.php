@extends('layouts.app')

@section('title', 'Collaborations | BridgeX')

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-teal-700">Collaboration Management</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-normal text-stone-950">Monitor all collaborations</h1>
        </div>
    </div>

    <div class="mt-8">
        <section class="glass-panel p-6">
            <div class="rounded-lg bg-stone-50 p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
                <p class="mt-4 text-sm font-medium text-stone-700">Collaborations Page</p>
                <p class="mt-1 text-xs text-stone-500">This feature is under development</p>
            </div>
        </section>
    </div>
@endsection
