@props([
    'slides',
    'autoplayMs' => 6000,
    'whatsappNumber',
    'whatsappMessage',
])

@php
    $waHref = 'https://wa.me/' . $whatsappNumber . '?text=' . rawurlencode($whatsappMessage);
    $slideCount = count($slides);
@endphp

<section
    aria-roledescription="carousel"
    aria-label="Shujaa Driving School training fleet highlights"
    x-data="heroSlider({ count: {{ $slideCount }}, duration: {{ $autoplayMs }} })"
    @mouseenter="pause()"
    @mouseleave="resume()"
    @focusin="pause()"
    @focusout="resume()"
    :class="{ 'is-paused': paused }"
    style="--slide-duration: {{ $autoplayMs }}ms;"
    class="hero-slider"
>
    {{-- Slides --}}
    @foreach ($slides as $index => $slide)
        @php
            $src960 = asset('images/hero/' . $slide['slug'] . '-960.webp');
            $src1920 = asset('images/hero/' . $slide['slug'] . '-1920.webp');
        @endphp
        <div
            role="group"
            aria-roledescription="slide"
            aria-label="{{ $index + 1 }} of {{ $slideCount }}: {{ $slide['class_tag'] }} — {{ $slide['caption'] }}"
            :class="{ 'is-active': active === {{ $index }} }"
            :aria-hidden="active !== {{ $index }}"
            class="hero-slide {{ $index === 0 ? 'is-active' : '' }}"
        >
            <img
                src="{{ $src1920 }}"
                srcset="{{ $src960 }} 960w, {{ $src1920 }} 1920w"
                sizes="100vw"
                width="{{ $slide['width'] }}"
                height="{{ $slide['height'] }}"
                alt="{{ $slide['alt'] }}"
                @if ($index === 0)
                    loading="eager"
                    fetchpriority="high"
                @else
                    loading="lazy"
                @endif
                decoding="async"
                style="--pos-desktop: {{ $slide['object_position_desktop'] }}; --pos-mobile: {{ $slide['object_position_mobile'] }};"
                class="hero-slide-img"
            >
        </div>
    @endforeach

    {{-- Solid #0B3D20 overlay at 55% opacity (no gradients) --}}
    <div class="hero-overlay" aria-hidden="true"></div>

    {{-- Foreground content --}}
    <div class="relative z-10 mx-auto flex h-full max-w-6xl flex-col justify-between px-4 pt-6 pb-10 sm:px-6 lg:px-8">
        {{-- Top right NTSA badge on desktop --}}
        <div class="hidden justify-end md:flex">
            <x-ntsa-badge variant="dark" />
        </div>

        {{-- Left-aligned static text block + dynamic slide tag --}}
        <div class="my-auto max-w-xl">
            {{-- Dynamic class tag (fade/slide-up swap synced with active slide) --}}
            <div class="mb-4 min-h-[3.25rem]">
                @foreach ($slides as $index => $slide)
                    <div
                        x-show="active === {{ $index }}"
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        @if ($index !== 0) x-cloak @endif
                        class="inline-flex items-center gap-3"
                    >
                        <span class="class-plate flex h-11 w-11 items-center justify-center text-2xl uppercase">
                            {{ $slide['class_tag'] }}
                        </span>
                        <span class="rounded bg-[var(--ink)]/80 px-3 py-1.5 text-sm font-semibold uppercase tracking-wider text-white">
                            Class {{ $slide['class_tag'] }} · {{ $slide['caption'] }}
                        </span>
                    </div>
                @endforeach
            </div>

            <div class="hero-text-panel rounded-r p-5 sm:p-7">
                <h1 class="font-display text-4xl font-extrabold uppercase leading-[0.98] tracking-tight text-white sm:text-6xl">
                    Be a hero on the road.
                </h1>
                <p class="mt-3 max-w-md text-base text-white/95 sm:text-lg">
                    Drive Smart. Drive Safe. NTSA-approved practical and theory training in Thika with clear fees and no hidden costs.
                </p>

                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <a
                        href="{{ $waHref }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 rounded bg-[var(--red-600)] px-5 py-3 text-sm font-bold uppercase tracking-wide text-white transition hover:bg-[#b51116]"
                    >
                        <span>Ready to enrol? WhatsApp us</span>
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14" />
                            <path d="m12 5 7 7-7 7" />
                        </svg>
                    </a>
                    <a
                        href="#courses"
                        class="inline-flex items-center rounded border-2 border-white/85 bg-transparent px-5 py-2.5 text-sm font-bold uppercase tracking-wide text-white transition hover:bg-white hover:text-[var(--ink)]"
                    >
                        Not sure which class?
                    </a>
                </div>
            </div>
        </div>

        {{-- Segmented road-marking progress bar --}}
        @if ($slideCount > 1)
            <div class="flex items-center gap-2.5 pt-4" role="tablist" aria-label="Select hero slide">
                @foreach ($slides as $index => $slide)
                    <button
                        type="button"
                        role="tab"
                        @click="goTo({{ $index }})"
                        :aria-selected="active === {{ $index }}"
                        aria-label="Slide {{ $index + 1 }} of {{ $slideCount }}: Class {{ $slide['class_tag'] }} {{ $slide['caption'] }}"
                        :class="{ 'is-active': active === {{ $index }} }"
                        class="hero-progress-btn group relative h-2 flex-1 overflow-hidden rounded-sm bg-white/30 transition hover:bg-white/50"
                    >
                        <span class="hero-progress-fill block"></span>
                    </button>
                @endforeach
            </div>
        @endif
    </div>
</section>
