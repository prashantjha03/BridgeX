@props(['status'])

@php
    $value = (string) $status;
    $classes = match ($value) {
        'approved', 'active', 'accepted' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'pending', 'discovery' => 'bg-amber-50 text-amber-700 ring-amber-200',
        'rejected', 'declined' => 'bg-rose-50 text-rose-700 ring-rose-200',
        default => 'bg-stone-100 text-stone-700 ring-stone-200',
    };
@endphp

<span class="inline-flex items-center rounded-lg px-2.5 py-1 text-xs font-semibold ring-1 {{ $classes }}">
    {{ Illuminate\Support\Str::headline($value) }}
</span>
