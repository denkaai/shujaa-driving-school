@props([
    'priceLabel',
    'priceNote' => null,
])

<div {{ $attributes->merge(['class' => 'price-sign inline-flex flex-col justify-center px-4 py-3 text-left']) }}>
    <span class="font-display text-2xl font-extrabold uppercase tracking-tight text-[var(--ink)] sm:text-3xl">
        {{ $priceLabel }}
    </span>
    @if ($priceNote)
        <span class="mt-0.5 text-xs font-semibold uppercase tracking-wide text-[var(--green-900)]">
            {{ $priceNote }}
        </span>
    @endif
</div>
