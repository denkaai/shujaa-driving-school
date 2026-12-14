@props([
    'variant' => 'dark', // 'dark' (on hero/dark bg) or 'light' (on paper)
])

@php
    $classes = $variant === 'light'
        ? 'border-[var(--green-900)] bg-[#FFFFFF] text-[var(--green-900)]'
        : 'border-white/80 bg-[var(--green-900)] text-white';
    $checkColor = $variant === 'light' ? 'text-[var(--green-600)]' : 'text-white';
@endphp

<div {{ $attributes->merge(['class' => "inline-flex items-center gap-2 rounded border-2 px-3 py-1.5 text-xs font-bold uppercase tracking-wider {$classes}"]) }}>
    <svg class="h-4 w-4 shrink-0 {{ $checkColor }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
        <path d="m9 12 2 2 4-4" />
    </svg>
    <span>{{ config('school.badge') }}</span>
</div>
