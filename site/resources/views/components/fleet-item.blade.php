@props([
    'vehicle',
])

@php
    $img800 = asset('images/' . $vehicle['image_slug'] . '-800.webp');
    $img1600 = asset('images/' . $vehicle['image_slug'] . '-1600.webp');
    $isLarge = !empty($vehicle['large']);
@endphp

<figure class="{{ $isLarge ? 'col-span-2 lg:col-span-2 lg:row-span-2' : 'col-span-1' }} flex flex-col">
    <div class="photo-zoom flex-1 overflow-hidden rounded border border-[var(--line)] bg-white">
        <img
            src="{{ $img800 }}"
            srcset="{{ $img800 }} 800w, {{ $img1600 }} 1600w"
            sizes="{{ $isLarge ? '(max-width: 1023px) 100vw, 50vw' : '(max-width: 1023px) 50vw, 25vw' }}"
            width="{{ $vehicle['width'] }}"
            height="{{ $vehicle['height'] }}"
            loading="lazy"
            decoding="async"
            alt="{{ $vehicle['name'] }} — {{ $vehicle['class'] }} training vehicle at Shujaa Driving School"
            class="h-full w-full object-cover {{ $isLarge ? 'aspect-[3/2] lg:aspect-auto' : 'aspect-[3/2]' }}"
        >
    </div>
    <figcaption class="mt-2 flex items-baseline justify-between gap-2 text-sm">
        <span class="font-bold text-[var(--ink)]">{{ $vehicle['name'] }}</span>
        <span class="font-medium text-[var(--green-900)]">{{ $vehicle['class'] }}</span>
    </figcaption>
</figure>
