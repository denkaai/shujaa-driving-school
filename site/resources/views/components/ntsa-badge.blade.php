@props([
    'variant' => 'dark',
])

@php
    $classes = $variant === 'light'
        ? 'border-[var(--green-900)] bg-white text-[var(--green-900)]'
        : 'border-white/75 bg-[var(--green-600)] text-white';
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded border-2 px-3 py-1 text-sm font-bold {$classes}"]) }}>
    {{ config('school.badge') }}
</span>
