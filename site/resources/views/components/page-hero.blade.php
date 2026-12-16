@props([
    'page' => null,
    'title',
    'subtitle' => null,
    'plate' => null,
    'alt' => '',
    'imageSlug' => null,
    'objectPosition' => null,
    'height' => 'default',
])

@php
    $config = $page ? (config("page-heroes.pages.{$page}") ?? []) : [];
    $slug = $imageSlug ?: ($config['image_slug'] ?? 'hero/toyota-axio-hero');
    $position = $objectPosition ?: ($config['object_position'] ?? '50% 50%');
    $resolvedHeight = $height !== 'default' ? $height : ($config['height'] ?? 'default');
    $resolvedAlt = $alt ?: ($config['alt'] ?? $title);

    $heightClass = $resolvedHeight === 'tall' ? 'h-[420px] md:h-[420px]' : 'h-[220px] md:h-[340px]';

    $src960 = asset("images/{$slug}-960.webp");
    $src1920 = asset("images/{$slug}-1920.webp");
    $hasImage = file_exists(public_path("images/{$slug}-1920.webp"));
@endphp

<section class="relative {{ $heightClass }} overflow-hidden bg-[var(--green-900)]">
    @if ($hasImage)
        <img
            src="{{ $src1920 }}"
            srcset="{{ $src960 }} 960w, {{ $src1920 }} 1920w"
            sizes="100vw"
            width="1536"
            height="1024"
            alt="{{ $resolvedAlt }}"
            loading="eager"
            fetchpriority="high"
            style="object-position: {{ $position }};"
            class="absolute inset-0 h-full w-full object-cover"
        >
        <div class="absolute inset-0" style="background-color: rgba(11, 61, 32, 0.28);" aria-hidden="true"></div>
    @else
        <div class="absolute inset-0 bg-[var(--green-900)]" aria-hidden="true"></div>
    @endif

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
