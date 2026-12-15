@props([
    'course',
    'index' => 0,
    'whatsappNumber',
])

@php
    $isDark = $index % 2 === 1;
    $photoRight = $index % 2 === 0;
    $waUrl = 'https://wa.me/' . $whatsappNumber . '?text=' . rawurlencode($course['whatsapp_message']);
    $hasImage = file_exists(public_path('images/' . $course['image_slug'] . '-1600.webp'));
    $img800 = asset('images/' . $course['image_slug'] . '-800.webp');
    $img1600 = asset('images/' . $course['image_slug'] . '-1600.webp');
@endphp

<article
    id="{{ $course['slug'] }}"
    class="{{ $isDark ? 'bg-[var(--green-900)] text-white' : 'bg-[var(--paper)] text-[var(--ink)]' }} py-12 sm:py-16"
>
    <div class="mx-auto grid max-w-6xl grid-cols-1 items-center gap-8 px-4 sm:px-6 lg:grid-cols-12 lg:gap-12 lg:px-8">
        {{-- Photo (or huge plate letter for Class A if motorbike-hero is not yet in assets/) --}}
        <div class="{{ $photoRight ? 'lg:order-2' : 'lg:order-1' }} lg:col-span-6">
            @if ($hasImage)
                <div class="photo-zoom overflow-hidden rounded border-2 {{ $isDark ? 'border-white/25' : 'border-[var(--ink)]' }} bg-white">
                    <img
                        src="{{ $img800 }}"
                        srcset="{{ $img800 }} 800w, {{ $img1600 }} 1600w"
                        sizes="(max-width: 1023px) 100vw, 50vw"
                        width="{{ $course['width'] }}"
                        height="{{ $course['height'] }}"
                        loading="lazy"
                        decoding="async"
                        alt="{{ $course['image_alt'] }}"
                        class="aspect-[3/2] w-full object-cover"
                    >
                </div>
            @else
                <div class="flex aspect-[3/2] w-full items-center justify-center rounded border-2 {{ $isDark ? 'border-white/30 bg-[var(--ink)] text-white' : 'border-[var(--ink)] bg-white text-[var(--ink)]' }}">
                    <div class="text-center">
                        <span class="font-display block text-[8rem] font-extrabold leading-none sm:text-[10rem]">
                            {{ $course['code'] }}
                        </span>
                        <span class="mt-2 block text-lg font-semibold {{ $isDark ? 'text-white/80' : 'text-[var(--green-900)]' }}">
                            {{ $course['name'] }} · {{ $course['vehicle_type'] }}
                        </span>
                    </div>
                </div>
            @endif
        </div>

        {{-- Course details --}}
        <div class="{{ $photoRight ? 'lg:order-1' : 'lg:order-2' }} space-y-6 lg:col-span-6">
            <div class="flex items-baseline gap-4">
                <span class="font-display text-7xl font-extrabold leading-none sm:text-8xl {{ $isDark ? 'text-white' : 'text-[var(--green-900)]' }}">
                    {{ $course['code'] }}
                </span>
                <div>
                    <h3 class="font-display text-3xl font-extrabold sm:text-4xl">
                        {{ $course['name'] }} — {{ $course['vehicle_type'] }}
                    </h3>
                    @if (!empty($course['location_note']))
                        <p class="mt-1 text-sm {{ $isDark ? 'text-white/80' : 'text-[var(--ink)]/80' }}">
                            {{ $course['location_note'] }}
                        </p>
                    @endif
                </div>
            </div>

            @if (!empty($course['includes']))
                <div class="flex flex-col gap-4 border-y {{ $isDark ? 'border-white/20' : 'border-[var(--line)]' }} py-4 sm:flex-row sm:items-center sm:justify-between">
                    <ul class="grid flex-1 grid-cols-1 gap-x-6 gap-y-2 text-base sm:grid-cols-2">
                        @foreach ($course['includes'] as $item)
                            <li class="{{ $isDark ? 'text-white/95' : 'text-[var(--ink)]' }}">
                                {{ $item }}
                            </li>
                        @endforeach
                    </ul>

                    @if (in_array($course['code'], ['C', 'D'], true) && file_exists(public_path('images/training/defensive-driving-800.webp')))
                        <div class="w-36 shrink-0 overflow-hidden rounded border {{ $isDark ? 'border-white/25' : 'border-[var(--ink)]' }} bg-white">
                            <img
                                src="{{ asset('images/training/defensive-driving-800.webp') }}"
                                srcset="{{ asset('images/training/defensive-driving-800.webp') }} 800w, {{ asset('images/training/defensive-driving-1600.webp') }} 1600w"
                                sizes="144px"
                                width="800"
                                height="533"
                                loading="lazy"
                                decoding="async"
                                alt="Car with front-end crash damage"
                                class="aspect-[3/2] w-full object-cover"
                            >
                        </div>
                    @endif
                </div>
            @else
                <p class="border-y {{ $isDark ? 'border-white/20 text-white/85' : 'border-[var(--line)] text-[var(--ink)]/85' }} py-4 text-base">
                    Contact us for Class B saloon car fees and training schedule.
                </p>
            @endif

            @if (!empty($course['vehicles']))
                <p class="text-sm font-semibold {{ $isDark ? 'text-white/85' : 'text-[var(--ink)]/85' }}">
                    Train on: {{ implode(' · ', $course['vehicles']) }}
                </p>
            @endif

            <div class="flex flex-wrap items-center justify-between gap-4 pt-1">
                <div>
                    <p class="font-display text-4xl font-extrabold sm:text-5xl">
                        {{ $course['price_label'] }}
                    </p>
                    @if (!empty($course['price_note']))
                        <p class="text-sm font-medium {{ $isDark ? 'text-white/80' : 'text-[var(--green-900)]' }}">
                            {{ $course['price_note'] }}
                        </p>
                    @endif
                </div>

                <a
                    href="{{ $waUrl }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center rounded px-6 py-3.5 text-base font-bold transition {{ $isDark ? 'bg-[var(--red-600)] text-white hover:bg-[#b51116]' : 'bg-[var(--green-600)] text-white hover:bg-[var(--green-900)]' }}"
                >
                    Enrol via WhatsApp
                </a>
            </div>
        </div>
    </div>
</article>
