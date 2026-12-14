@props([
    'vehicle',
])

@php
    $img800 = asset('images/' . $vehicle['image_slug'] . '-800.webp');
    $img1600 = asset('images/' . $vehicle['image_slug'] . '-1600.webp');
    $showReviewBadge = app()->environment('local') && !empty($vehicle['review_note']);
@endphp

<figure class="w-72 shrink-0 snap-start sm:w-80">
    <div class="relative overflow-hidden rounded border border-[var(--line)] bg-white">
        <img
            src="{{ $img800 }}"
            srcset="{{ $img800 }} 800w, {{ $img1600 }} 1600w"
            sizes="(max-width: 639px) 288px, 320px"
            width="{{ $vehicle['width'] }}"
            height="{{ $vehicle['height'] }}"
            loading="lazy"
            decoding="async"
            alt="{{ $vehicle['name'] }} — {{ $vehicle['class'] }} training vehicle at Shujaa Driving School"
            class="aspect-[3/2] w-full object-cover"
        >

        @if ($showReviewBadge)
            <span
                title="{{ $vehicle['review_note'] }}"
                class="absolute top-2 left-2 rounded bg-[var(--red-600)] px-2 py-1 text-[10px] font-bold uppercase tracking-wide text-white"
            >
                PLACEHOLDER: replace before launch
            </span>
        @endif
    </div>
    <figcaption class="mt-2.5 flex items-baseline justify-between gap-2">
        <span class="font-semibold text-[var(--ink)]">{{ $vehicle['name'] }}</span>
        <span class="text-xs font-semibold uppercase tracking-wider text-[var(--green-900)]">
            {{ $vehicle['class'] }}
        </span>
    </figcaption>
</figure>
