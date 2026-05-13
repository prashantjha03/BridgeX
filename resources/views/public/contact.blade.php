@extends('layouts.public')

@section('title', 'Contact | BridgeX')

@section('content')
    <section class="section-shell grid gap-10 py-16 lg:grid-cols-[0.8fr_1.2fr]">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-teal-700">Contact</p>
            <h1 class="mt-3 text-4xl font-semibold tracking-normal text-stone-950">Start a qualified conversation.</h1>
            <p class="mt-5 text-lg leading-8 text-stone-600">Tell us where you sit in the ecosystem and what kind of partnership motion you want to run.</p>
        </div>

        <form method="POST" action="{{ route('contact.store') }}" class="glass-panel p-6">
            @csrf

            @if (session('status'))
                <div class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="name">Name</label>
                    <input id="name" name="name" value="{{ old('name') }}" autocomplete="name">
                    @error('name') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="email">Email</label>
                    <input id="email" name="email" value="{{ old('email') }}" autocomplete="email">
                    @error('email') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="company_type">Company type</label>
                    <select id="company_type" name="company_type">
                        @foreach (['startup' => 'Startup', 'corporate' => 'Corporate', 'partner' => 'Partner', 'other' => 'Other'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('company_type') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('company_type') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" rows="6">{{ old('message') }}</textarea>
                    @error('message') <p class="field-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <button class="btn-gradient mt-6" type="submit">Send message</button>
        </form>
    </section>
@endsection
