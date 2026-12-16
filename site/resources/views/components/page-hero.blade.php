@props([
    'page' => null,
    'title',
    'subtitle' => null,
    'plate' => null,
    'alt' => '',
    'imageSlug' => null,
])

@php
    $config = $page ? (config("page-heroes.pages.{$page}") ?? []) : [];
    $slug = $imageSlug ?: ($config['image_slug'] ?? null);
    $resolvedAlt = $alt ?: ($config['alt'] ?? $title);

    $src960 = $slug ? asset("images/{$slug}-960.webp") : null;
    $src1920 = $slug ? asset("images/{$slug}-1920.webp") : null;
    $hasImage = $slug && file_exists(public_path("images/{$slug}-1920.webp"));
@endphp

{{-- Split page hero: photo top (4:3) on mobile, green panel below; on desktop green panel left, photo right ~400px, no overlay --}}
<section class="grid grid-cols-1 md:grid-cols-2">
    @if ($hasImage)
        <div class="order-1 aspect-[4/3] overflow-hidden bg-[var(--green-900)] md:order-2 md:aspect-auto md:h-[400px]">
            <img
                src="{{ $src1920 }}"
                srcset="{{ $src960 }} 960w, {{ $src1920 }} 1920w"
                sizes="(max-width: 767px) 100vw, 50vw"
                width="1536"
                height="1024"
                alt="{{ $resolvedAlt }}"
                loading="eager"
                fetchpriority="high"
                class="h-full w-full object-cover"
                style="object-position: center;"
            >
        </div>
    @else
        <div class="order-1 bg-[var(--green-900)] md:order-2 md:h-[400px]" aria-hidden="true"></div>
    @endif

    <div class="order-2 flex items-center bg-[var(--green-900)] px-5 py-10 text-white sm:px-8 md:order-1 md:px-12 md:py-0">
        <div class="w-full max-w-lg">
            @if ($plate)
                <span class="class-plate mb-4 inline-flex h-14 w-14 items-center justify-center text-4xl">
                    {{ $plate }}
                </span>
            @endif
            <h1 class="hero-headline-enter font-display text-5xl font-extrabold leading-none sm:text-6xl">
                {{ $title }}
            </h1>
            @if ($subtitle)
                <p class="mt-3 max-w-md text-base text-white/90 sm:text-lg">
                    {{ $subtitle }}
                </p>
            @endif
        </div>
    </div>
</section>
