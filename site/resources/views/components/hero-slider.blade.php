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
    aria-label="Shujaa Driving School training fleet"
    x-data="heroSlider({ count: {{ $slideCount }}, duration: {{ $autoplayMs }} })"
    @mouseenter="pause()"
    @mouseleave="resume()"
    @focusin="pause()"
    @focusout="resume()"
    :class="{ 'is-paused': paused }"
    style="--slide-duration: {{ $autoplayMs }}ms;"
    class="hero-slider grid grid-cols-1 lg:grid-cols-12"
>
    {{-- Left on desktop, bottom on mobile: Solid green text panel --}}
    <div class="order-2 flex min-w-0 flex-col justify-center bg-[var(--green-900)] px-5 py-8 text-white sm:px-8 sm:py-12 lg:order-1 lg:col-span-5 lg:px-12 lg:py-16">
        <div class="mx-auto w-full max-w-lg lg:mx-0">
            <x-ntsa-badge variant="dark" />

            <h1 class="hero-headline-enter font-display mt-4 text-4xl font-extrabold leading-[0.95] tracking-tight text-white sm:mt-5 sm:text-6xl lg:text-7xl">
                Be a hero on the road.
            </h1>

            <p class="mt-4 max-w-md text-base text-white/90 sm:text-lg">
                Drive Smart. Drive Safe. Practical and theory training in Thika with clear fees.
            </p>

            <div class="mt-7 flex flex-wrap items-center gap-3">
                <a
                    href="{{ $waHref }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center rounded bg-[var(--red-600)] px-6 py-3.5 text-base font-bold text-white transition hover:bg-[#b51116]"
                >
                    WhatsApp us
                </a>
                <a
                    href="{{ route('courses.index') }}"
                    class="inline-flex items-center rounded border-2 border-white px-6 py-3 text-base font-bold text-white transition hover:bg-white hover:text-[var(--ink)]"
                >
                    See courses
                </a>
            </div>
        </div>
    </div>

    {{-- Right on desktop, top on mobile: Clean photo slider with NO overlay --}}
    <div class="hero-media order-1 min-w-0 lg:order-2 lg:col-span-7">
        @foreach ($slides as $index => $slide)
            @php
                $src960 = asset('images/hero/' . $slide['slug'] . '-960.webp');
                $src1920 = asset('images/hero/' . $slide['slug'] . '-1920.webp');
            @endphp
            <div
                role="group"
                aria-roledescription="slide"
                aria-label="{{ $index + 1 }} of {{ $slideCount }}: Class {{ $slide['class_tag'] }} — {{ $slide['caption'] }}"
                :class="{ 'is-active': active === {{ $index }} }"
                :aria-hidden="active !== {{ $index }}"
                class="hero-slide {{ $index === 0 ? 'is-active' : '' }}"
            >
                <img
                    src="{{ $src1920 }}"
                    srcset="{{ $src960 }} 960w, {{ $src1920 }} 1920w"
                    sizes="(max-width: 1023px) 100vw, 58vw"
                    width="{{ $slide['width'] }}"
                    height="{{ $slide['height'] }}"
                    alt="{{ $slide['alt'] }}"
                    @if ($index === 0)
                        loading="eager"
                        fetchpriority="high"
                    @else
                        loading="lazy"
                        decoding="async"
                    @endif
                    style="--pos-desktop: {{ $slide['object_position_desktop'] }}; --pos-mobile: {{ $slide['object_position_mobile'] }};"
                    class="hero-slide-img"
                >
            </div>
        @endforeach

        {{-- Class plate in photo corner --}}
        <div class="pointer-events-none absolute bottom-10 left-4 z-10">
            @foreach ($slides as $index => $slide)
                <div
                    x-show="active === {{ $index }}"
                    @if ($index !== 0) x-cloak @endif
                    class="inline-flex items-center gap-2.5 rounded bg-[var(--ink)] p-1.5 pr-3.5 text-white"
                >
                    <span class="class-plate flex h-10 w-10 items-center justify-center text-2xl">
                        {{ $slide['class_tag'] }}
                    </span>
                    <span class="text-sm font-semibold">
                        Class {{ $slide['class_tag'] }} · {{ $slide['caption'] }}
                    </span>
                </div>
            @endforeach
        </div>

        {{-- Road-dash progress bar --}}
        @if ($slideCount > 1)
            <div class="absolute inset-x-4 bottom-4 z-10 flex items-center gap-2.5" role="tablist" aria-label="Select hero slide">
                @foreach ($slides as $index => $slide)
                    <button
                        type="button"
                        role="tab"
                        @click="goTo({{ $index }})"
                        :aria-selected="active === {{ $index }}"
                        aria-label="Slide {{ $index + 1 }} of {{ $slideCount }}: Class {{ $slide['class_tag'] }}"
                        :class="{ 'is-active': active === {{ $index }} }"
                        class="hero-progress-btn h-2 flex-1 overflow-hidden rounded-sm bg-[var(--ink)]/50 transition hover:bg-[var(--ink)]/75"
                    >
                        <span class="hero-progress-fill block"></span>
                    </button>
                @endforeach
            </div>
        @endif
    </div>
</section>
