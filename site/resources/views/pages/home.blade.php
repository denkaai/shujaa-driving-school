@php
    $firstHeroSlide = $heroSlides[0] ?? null;
    $wideStart = $school['starting_from']['wide'];
    $stackedStarts = $school['starting_from']['stacked'];
    $defaultWaUrl = 'https://wa.me/' . $school['whatsapp_number'] . '?text=' . rawurlencode($school['whatsapp_default_message']);
@endphp

@extends('layouts.app', [
    'title' => $school['name'] . ' — ' . $school['tagline'],
    'description' => 'NTSA-approved driving school in Thika (Muguga). Practical and theory training for Class A, B, C, D and licence endorsements. Call or WhatsApp ' . $school['phone_display'] . '.',
    'firstHeroSlide' => $firstHeroSlide,
    'includeJsonLd' => true,
])

@section('content')
    {{-- 1. Split Hero --}}
    @if (count($heroSlides) > 0)
        <x-hero-slider
            :slides="$heroSlides"
            :autoplay-ms="$heroAutoplayMs"
            :whatsapp-number="$school['whatsapp_number']"
            :whatsapp-message="$school['whatsapp_default_message']"
        />
    @endif

    {{-- 2. "Where are you starting from?": 1 wide + 2 stacked photo panels --}}
    <section class="bg-[var(--paper)] py-12 sm:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <h2 class="font-display text-3xl font-extrabold text-[var(--ink)] sm:text-5xl">
                Where are you starting from?
            </h2>

            <div class="mt-6 grid grid-cols-1 gap-5 lg:grid-cols-12">
                <a
                    href="{{ $wideStart['route_param'] ? route($wideStart['route'], $wideStart['route_param']) : route($wideStart['route']) }}"
                    class="photo-zoom group overflow-hidden rounded border-2 border-[var(--ink)] bg-[var(--green-900)] text-white lg:col-span-7"
                >
                    <div class="aspect-[16/10] overflow-hidden">
                        <img
                            src="{{ asset('images/' . $wideStart['image_slug'] . '-960.webp') }}"
                            srcset="{{ asset('images/' . $wideStart['image_slug'] . '-960.webp') }} 960w, {{ asset('images/' . $wideStart['image_slug'] . '-1920.webp') }} 1920w"
                            sizes="(max-width: 1023px) 100vw, 58vw"
                            width="{{ $wideStart['width'] }}"
                            height="{{ $wideStart['height'] }}"
                            loading="lazy"
                            decoding="async"
                            alt="{{ $wideStart['title'] }} — {{ $wideStart['subtitle'] }}"
                            class="h-full w-full object-cover"
                        >
                    </div>
                    <div class="p-5 sm:p-6">
                        <h3 class="font-display text-3xl font-extrabold text-white">
                            {{ $wideStart['title'] }}
                        </h3>
                        <p class="mt-1 text-base font-semibold text-white/90">
                            {{ $wideStart['subtitle'] }}
                        </p>
                        <p class="mt-1 text-sm text-white/80">
                            {{ $wideStart['description'] }}
                        </p>
                    </div>
                </a>

                <div class="grid grid-cols-1 gap-5 lg:col-span-5">
                    @foreach ($stackedStarts as $panel)
                        <a
                            href="{{ $panel['route_param'] ? route($panel['route'], $panel['route_param']) : route($panel['route']) }}"
                            class="photo-zoom group grid grid-cols-1 overflow-hidden rounded border-2 border-[var(--ink)] bg-[var(--green-900)] text-white sm:grid-cols-5"
                        >
                            <div class="aspect-[3/2] overflow-hidden sm:col-span-2 sm:aspect-auto">
                                @if (!empty($panel['images']))
                                    <div class="grid h-full grid-cols-3 gap-1">
                                        @foreach ($panel['images'] as $panelImage)
                                            <img
                                                src="{{ asset('images/' . $panelImage . '-960.webp') }}"
                                                srcset="{{ asset('images/' . $panelImage . '-960.webp') }} 960w, {{ asset('images/' . $panelImage . '-1920.webp') }} 1920w"
                                                sizes="(max-width: 1023px) 33vw, 18vw"
                                                width="{{ $panel['width'] }}"
                                                height="{{ $panel['height'] }}"
                                                loading="lazy"
                                                decoding="async"
                                                alt="{{ $panel['title'] }} — {{ $panel['subtitle'] }}"
                                                class="h-full w-full object-cover"
                                            >
                                        @endforeach
                                    </div>
                                @else
                                    <img
                                        src="{{ asset('images/' . $panel['image_slug'] . '-960.webp') }}"
                                        srcset="{{ asset('images/' . $panel['image_slug'] . '-960.webp') }} 960w, {{ asset('images/' . $panel['image_slug'] . '-1920.webp') }} 1920w"
                                        sizes="(max-width: 1023px) 100vw, 20vw"
                                        width="{{ $panel['width'] }}"
                                        height="{{ $panel['height'] }}"
                                        loading="lazy"
                                        decoding="async"
                                        alt="{{ $panel['title'] }} — {{ $panel['subtitle'] }}"
                                        class="h-full w-full object-cover"
                                    >
                                @endif
                            </div>
                            <div class="flex flex-col justify-center p-5 sm:col-span-3">
                                <h3 class="font-display text-2xl font-extrabold text-white">
                                    {{ $panel['title'] }}
                                </h3>
                                <p class="mt-1 text-sm font-semibold text-white/90">
                                    {{ $panel['subtitle'] }}
                                </p>
                                <p class="mt-1 text-sm text-white/80">
                                    {{ $panel['description'] }}
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 3. Four class tiles --}}
    <section aria-label="Pick a licence class" class="border-t border-[var(--line)] bg-[var(--green-900)] py-12 text-white sm:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <h2 class="font-display text-3xl font-extrabold text-white sm:text-4xl">
                Pick your licence class
            </h2>

            <div class="mt-6 grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-4">
                @foreach ($school['courses'] as $course)
                    @php
                        $hasTileImg = file_exists(public_path('images/' . $course['image_slug'] . '-960.webp'));
                        $tileImg800 = asset('images/' . $course['image_slug'] . '-960.webp');
                        $tileImg1600 = asset('images/' . $course['image_slug'] . '-1920.webp');
                    @endphp
                    <a
                        href="{{ route('courses.show', $course['slug']) }}"
                        class="photo-zoom group block overflow-hidden rounded border-2 border-[var(--ink)] bg-[var(--paper)]"
                    >
                        <div class="relative aspect-[3/2] overflow-hidden bg-[var(--green-900)]">
                            @if ($hasTileImg)
                                <img
                                    src="{{ $tileImg800 }}"
                                    srcset="{{ $tileImg800 }} 960w, {{ $tileImg1600 }} 1920w"
                                    sizes="(max-width: 1023px) 50vw, 25vw"
                                    width="{{ $course['width'] }}"
                                    height="{{ $course['height'] }}"
                                    loading="lazy"
                                    decoding="async"
                                    alt="{{ $course['name'] }} — {{ $course['vehicle_type'] }}"
                                    class="h-full w-full object-cover"
                                >
                            @else
                                <div class="flex h-full w-full items-center justify-center bg-[var(--green-900)] text-white">
                                    <span class="font-display text-6xl font-extrabold sm:text-7xl">
                                        {{ $course['code'] }}
                                    </span>
                                </div>
                            @endif

                            <span class="class-plate absolute top-2.5 left-2.5 flex h-10 w-10 items-center justify-center text-2xl sm:h-11 sm:w-11">
                                {{ $course['code'] }}
                            </span>
                        </div>

                        <div class="p-3 sm:p-4">
                            <p class="font-display text-xl font-extrabold text-[var(--ink)] sm:text-2xl">
                                {{ $course['price_label'] }}
                            </p>
                            <p class="text-sm font-medium text-[var(--green-900)]">
                                {{ $course['name'] }} · {{ $course['vehicle_type'] }}
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. Four enrolment steps + Why Shujaa paragraph --}}
    <section class="bg-[var(--green-600)] py-12 text-white sm:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <h2 class="font-display text-4xl font-extrabold sm:text-5xl">
                How to enrol
            </h2>

            <ol class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($school['enrolment_steps'] as $step)
                    <li class="border-t-2 border-white/35 pt-4">
                        <span class="font-display text-3xl font-extrabold text-[var(--red-600)]">
                            {{ $step['number'] }}
                        </span>
                        <h3 class="font-display mt-1 text-2xl font-extrabold text-white">
                            {{ $step['title'] }}
                        </h3>
                        <p class="mt-2 text-sm text-white/85 sm:text-base">
                            {{ $step['detail'] }}
                        </p>
                    </li>
                @endforeach
            </ol>

            <p class="mt-10 max-w-3xl border-l-4 border-[var(--red-600)] pl-4 text-base text-white/95 sm:text-lg">
                {{ $school['why_shujaa_paragraph'] }}
            </p>
        </div>
    </section>

    {{-- 5. CTA band --}}
    <section class="bg-[var(--paper)] py-12 sm:py-16">
        <div class="mx-auto flex max-w-6xl flex-col items-start justify-between gap-6 px-4 sm:px-6 md:flex-row md:items-center lg:px-8">
            <div>
                <h2 class="font-display text-4xl font-extrabold text-[var(--ink)] sm:text-5xl">
                    Ready to start driving?
                </h2>
                <p class="mt-2 text-base text-[var(--ink)]/85">
                    {{ $school['taglines'][3] }} Visit us at {{ $school['address']['locality'] }} or send an enquiry online.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a
                    href="{{ route('enrol') }}"
                    class="inline-flex items-center rounded bg-[var(--red-600)] px-6 py-3.5 text-base font-bold text-white transition hover:bg-[#b51116]"
                >
                    Enrol online
                </a>
                <a
                    href="{{ $defaultWaUrl }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center rounded bg-[var(--green-600)] px-6 py-3.5 text-base font-bold text-white transition hover:bg-[var(--green-900)]"
                >
                    WhatsApp us
                </a>
            </div>
        </div>
    </section>
@endsection
