@extends('layouts.public')

@section('title', 'Team | BridgeX')

@section('content')
    <section class="section-shell py-16">
        <div class="max-w-3xl">
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-teal-700">Team</p>
            <h1 class="mt-3 text-4xl font-semibold tracking-normal text-stone-950">Meet the BridgeX team.</h1>
            <p class="mt-5 text-lg leading-8 text-stone-600">
                The team behind BridgeX works on connecting startup innovation with corporate collaboration opportunities.
            </p>
        </div>

        <div class="mt-10 grid gap-5 md:grid-cols-3">
            @foreach ($members as $member)
                <article class="glass-panel p-6 text-center">
                    <div class="mx-auto grid size-20 place-items-center rounded-lg bg-stone-950 text-2xl font-semibold text-white">
                        {{ collect(explode(' ', $member))->map(fn ($name) => mb_substr($name, 0, 1))->join('') }}
                    </div>
                    <h2 class="mt-5 text-xl font-semibold text-stone-950">{{ $member }}</h2>
                    <p class="mt-2 text-sm font-medium text-teal-700">BridgeX Team Member</p>
                </article>
            @endforeach
        </div>
    </section>
@endsection
