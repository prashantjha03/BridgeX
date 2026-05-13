@extends('layouts.public')

@section('title', 'About Us | BridgeX')

@section('content')
    <section class="section-shell grid gap-10 py-16 lg:grid-cols-[0.85fr_1.15fr]">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-teal-700">About Us</p>
            <h1 class="mt-3 text-4xl font-semibold tracking-normal text-stone-950">BridgeX connects startups and corporates for real collaboration.</h1>
            <p class="mt-5 text-lg leading-8 text-stone-600">
                BridgeX is a startup-corporate collaboration platform that helps promising startups meet the right enterprise teams and helps corporates discover vetted innovation partners.
            </p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            @foreach ([
                ['title' => 'Startup discovery', 'body' => 'Startups can register, share their profile, and present their industry, stage, portfolio, and collaboration readiness.'],
                ['title' => 'Corporate matching', 'body' => 'Corporate teams can discover relevant startups, save profiles, and start collaboration requests from a focused workspace.'],
                ['title' => 'Approval workflows', 'body' => 'BridgeX keeps the network curated through admin approvals, status tracking, and role-based access.'],
                ['title' => 'Partnership operations', 'body' => 'The platform supports requests, dashboards, analytics, notifications, and collaboration management from one place.'],
            ] as $item)
                <article class="glass-panel p-6">
                    <h2 class="text-xl font-semibold text-stone-950">{{ $item['title'] }}</h2>
                    <p class="mt-4 text-sm leading-6 text-stone-600">{{ $item['body'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <section class="border-y border-stone-200 bg-white py-16">
        <div class="section-shell grid gap-8 lg:grid-cols-3">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.18em] text-teal-700">What BridgeX Does</p>
                <h2 class="mt-3 text-3xl font-semibold tracking-normal text-stone-950">A bridge between innovation supply and enterprise demand.</h2>
            </div>
            <div class="lg:col-span-2">
                <p class="text-lg leading-8 text-stone-600">
                    BridgeX gives startups a structured place to be seen by corporates and gives corporates a practical system for finding, evaluating, and contacting startup partners. The goal is simple: make collaboration easier to start, easier to qualify, and easier to manage.
                </p>
            </div>
        </div>
    </section>
@endsection
