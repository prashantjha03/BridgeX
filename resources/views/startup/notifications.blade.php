@extends('layouts.app')

@section('title', 'Notifications | BridgeX')

@section('content')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-teal-700">Notifications</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-normal text-stone-950">Stay Updated</h1>
        </div>
        <button class="btn-secondary px-4 py-2" onclick="alert('Mark all as read')">Mark All as Read</button>
    </div>

    <div class="mt-8">
        <section class="glass-panel p-6">
            <div class="space-y-3">
                <div class="rounded-lg bg-teal-50 border border-teal-200 p-4">
                    <div class="flex items-start gap-3">
                        <div class="rounded-full bg-teal-600 p-2">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <p class="font-semibold text-stone-900">Welcome to BridgeX!</p>
                            <p class="mt-1 text-sm text-stone-600">Complete your profile to start connecting with corporates.</p>
                            <p class="mt-2 text-xs text-stone-400">Just now</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-lg bg-stone-50 p-8 text-center">
                    <p class="text-sm font-medium text-stone-700">No more notifications</p>
                    <p class="mt-1 text-xs text-stone-500">You're all caught up!</p>
                </div>
            </div>
        </section>
    </div>
@endsection
