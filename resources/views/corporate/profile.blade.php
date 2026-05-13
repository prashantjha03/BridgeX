@extends('layouts.app')

@section('title', 'Corporate Profile | BridgeX')

@section('content')
    <div class="max-w-4xl">
        <p class="text-sm font-semibold uppercase tracking-[0.18em] text-teal-700">Corporate Profile</p>
        <h1 class="mt-2 text-3xl font-semibold tracking-normal text-stone-950">Define the collaboration motion.</h1>

        <form method="POST" action="{{ route('corporate.profile.update') }}" class="glass-panel mt-8 p-6">
            @csrf
            @method('PUT')

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="company_name">Company name</label>
                    <input id="company_name" name="company_name" value="{{ old('company_name', $profile?->company_name) }}">
                    @error('company_name') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="representative_name">Representative name</label>
                    <input id="representative_name" name="representative_name" value="{{ old('representative_name', $profile?->representative_name) }}">
                    @error('representative_name') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="industry">Industry</label>
                    <input id="industry" name="industry" value="{{ old('industry', $profile?->industry) }}">
                    @error('industry') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="collaboration_interest">Collaboration interest</label>
                    <textarea id="collaboration_interest" name="collaboration_interest" rows="6">{{ old('collaboration_interest', $profile?->collaboration_interest) }}</textarea>
                    @error('collaboration_interest') <p class="field-error">{{ $message }}</p> @enderror
                </div>
                @for ($i = 0; $i < 3; $i++)
                    <div>
                        <label for="requirement_{{ $i }}">Requirement {{ $i + 1 }}</label>
                        <input id="requirement_{{ $i }}" name="requirements[]" value="{{ old('requirements.'.$i, data_get($profile?->requirements, $i)) }}">
                    </div>
                @endfor
            </div>

            <button class="btn-gradient mt-6" type="submit">Save corporate profile</button>
        </form>
    </div>
@endsection
