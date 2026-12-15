@props([
    'title',
    'subtitle' => null,
    'page' => null,
    'fallbackSlug' => 'hero/toyota-axio-hero',
    'fallbackIsHero' => true,
    'objectPosition' => '68% 45%',
    'plate' => null,
    'alt' => '',
])

@php
    $heroPageSlug = $page ? "hero/hero-{$page}" : null;
    $hasPageHero = $heroPageSlug && file_exists(public_path("images/{$heroPageSlug}-1920.webp"));

    $slug = $hasPageHero ? $heroPageSlug : $fallbackSlug;
    $isHeroWidths = $hasPageHero || $fallbackIsHero;
    $smallWidth = $isHeroWidths ? 960 : 800;
    $largeWidth = $isHeroWidths ? 1920 : 1600;

    $srcSmall = asset("images/{$slug}-{$smallWidth}.webp");
    $srcLarge = asset("images/{$slug}-{$largeWidth}.webp");
@endphp

<section class="relative h-[220px] overflow-hidden bg-[var(--green-900)] md:h-[340px]">
    <img
        src="{{ $srcLarge }}"
        srcset="{{ $srcSmall }} {{ $smallWidth }}w, {{ $srcLarge }} {{ $largeWidth }}w"
        sizes="100vw"
        width="1536"
        height="1024"
        alt="{{ $alt ?: $title }}"
        style="object-position: {{ $objectPosition }};"
        class="absolute inset-0 h-full w-full object-cover"
    >

    {{-- Solid #0B3D20 overlay at 60% opacity (no gradients) --}}
    <div class="absolute inset-0 bg-[#0B3D20]/60" aria-hidden="true"></div>

    <div class="relative z-10 mx-auto flex h-full max-w-6xl items-center px-4 sm:px-6 lg:px-8">
        <div class="flex max-w-2xl items-center gap-4 text-white">
            @if ($plate)
                <span class="class-plate flex h-14 w-14 shrink-0 items-center justify-center text-4xl sm:h-16 sm:w-16 sm:text-5xl">
                    {{ $plate }}
                </span>
            @endif
            <div>
                <h1 class="hero-headline-enter font-display text-4xl font-extrabold leading-none sm:text-5xl md:text-6xl">
                    {{ $title }}
                </h1>
                @if ($subtitle)
                    <p class="mt-2 max-w-xl text-sm text-white/95 sm:text-base md:text-lg">
                        {{ $subtitle }}
                    </p>
                @endif
            </div>
        </div>
    </div>
</section>
