@props(['label', 'value', 'hint' => null])

<div class="glass-panel p-5">
    <p class="text-sm font-medium text-stone-500">{{ $label }}</p>
    <p class="mt-3 text-3xl font-semibold tracking-normal text-stone-950">{{ $value }}</p>
    @if ($hint)
        <p class="mt-2 text-sm text-stone-500">{{ $hint }}</p>
    @endif
</div>
