@php
    $school = config('school');
    $appUrl = rtrim(config('app.url'), '/');
    $waHref = 'https://wa.me/' . $school['whatsapp_number'] . '?text=' . rawurlencode($school['whatsapp_default_message']);
    $title = $title ?? ($school['name'] . ' — ' . $school['tagline']);
    $description = $description ?? ('NTSA-approved driving school in Thika (Muguga). Practical and theory training for Class A, B, C, D and licence endorsements. Call or WhatsApp ' . $school['phone_display'] . '.');
    $ogImage = !empty($firstHeroSlide)
        ? $appUrl . '/images/hero/' . $firstHeroSlide['slug'] . '-1920.webp'
        : $appUrl . '/images/brand/logo-1600.webp';

    $jsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'DrivingSchool',
        'name' => $school['name'],
        'description' => $description,
        'url' => $appUrl,
        'telephone' => '+254713636664',
        'slogan' => $school['tagline'],
        'image' => $ogImage,
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $school['address']['locality'],
            'postOfficeBoxNumber' => '1520-01000',
            'addressLocality' => 'Thika',
            'addressCountry' => 'KE',
        ],
        'openingHoursSpecification' => [
            [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => [
                    'Monday',
                    'Tuesday',
                    'Wednesday',
                    'Thursday',
                    'Friday',
                    'Saturday',
                ],
                'opens' => '08:00',
                'closes' => '18:00',
            ],
        ],
    ];
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ $appUrl }}/">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $appUrl }}/">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:locale" content="en_KE">

    {{-- Favicons --}}
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">

    {{-- Preload first hero slide --}}
    @if (!empty($firstHeroSlide))
        <link
            rel="preload"
            as="image"
            href="{{ asset('images/hero/' . $firstHeroSlide['slug'] . '-1920.webp') }}"
            imagesrcset="{{ asset('images/hero/' . $firstHeroSlide['slug'] . '-960.webp') }} 960w, {{ asset('images/hero/' . $firstHeroSlide['slug'] . '-1920.webp') }} 1920w"
            imagesizes="100vw"
            fetchpriority="high"
        >
    @endif

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}</script>

    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="min-h-screen bg-[var(--paper)] text-[var(--ink)] antialiased">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:rounded focus:bg-[var(--ink)] focus:px-4 focus:py-2 focus:text-white">
        Skip to main content
    </a>

    {{-- 1. Slim top bar --}}
    <div class="bg-[var(--green-900)] text-white">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-x-6 gap-y-1 px-4 py-2 text-xs font-medium sm:px-6 lg:px-8">
            <div class="flex items-center gap-4">
                <a href="{{ $school['phone_href'] }}" class="inline-flex items-center gap-1.5 hover:underline">
                    <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                    </svg>
                    <span>Call / WhatsApp: {{ $school['phone_display'] }}</span>
                </a>
            </div>
            <p class="text-white/90">{{ $school['hours'] }}</p>
        </div>
    </div>

    {{-- Sticky header --}}
    <header x-data="{ open: false }" class="sticky top-0 z-40 border-b border-[var(--line)] bg-[var(--paper)]">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
            <a href="#top" class="flex items-center gap-3">
                <img
                    src="{{ asset('images/brand/logo-trimmed.webp') }}"
                    alt="{{ $school['name'] }} logo"
                    width="1095"
                    height="1216"
                    class="h-11 w-auto shrink-0 sm:h-12"
                >
                <div class="leading-tight">
                    <span class="font-display block text-xl font-extrabold uppercase tracking-tight text-[var(--ink)] sm:text-2xl">
                        {{ $school['name'] }}
                    </span>
                    <span class="block text-[11px] font-semibold uppercase tracking-wider text-[var(--green-900)]">
                        {{ $school['tagline'] }}
                    </span>
                </div>
            </a>

            {{-- Desktop nav --}}
            <nav aria-label="Primary navigation" class="hidden items-center gap-6 text-sm font-semibold text-[var(--ink)] lg:flex">
                <a href="#courses" class="hover:text-[var(--green-600)]">Courses</a>
                <a href="#endorsement" class="hover:text-[var(--green-600)]">Endorsement</a>
                <a href="#fleet" class="hover:text-[var(--green-600)]">Our Fleet</a>
                <a href="#why-shujaa" class="hover:text-[var(--green-600)]">Why Shujaa</a>
                <a href="#find-us" class="hover:text-[var(--green-600)]">Find Us</a>
            </nav>

            <div class="flex items-center gap-2">
                <a
                    href="{{ $waHref }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="hidden rounded bg-[var(--green-600)] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[var(--green-900)] sm:inline-flex"
                >
                    Enrol on WhatsApp
                </a>

                <button
                    type="button"
                    @click="open = !open"
                    :aria-expanded="open"
                    aria-controls="mobile-menu"
                    aria-label="Toggle navigation menu"
                    class="inline-flex h-10 w-10 items-center justify-center rounded border border-[var(--line)] bg-white text-[var(--ink)] lg:hidden"
                >
                    <svg x-show="!open" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="3" y1="6" x2="21" y2="6" />
                        <line x1="3" y1="12" x2="21" y2="12" />
                        <line x1="3" y1="18" x2="21" y2="18" />
                    </svg>
                    <svg x-show="open" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="18" y1="6" x2="6" y2="18" />
                        <line x1="6" y1="6" x2="18" y2="18" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile menu --}}
        <nav
            id="mobile-menu"
            x-show="open"
            x-cloak
            aria-label="Mobile navigation"
            class="border-t border-[var(--line)] bg-[var(--paper)] px-4 py-4 lg:hidden"
        >
            <div class="flex flex-col space-y-3 text-base font-semibold">
                <a href="#courses" @click="open = false" class="py-1 hover:text-[var(--green-600)]">Courses</a>
                <a href="#endorsement" @click="open = false" class="py-1 hover:text-[var(--green-600)]">Endorsement</a>
                <a href="#fleet" @click="open = false" class="py-1 hover:text-[var(--green-600)]">Our Fleet</a>
                <a href="#why-shujaa" @click="open = false" class="py-1 hover:text-[var(--green-600)]">Why Shujaa</a>
                <a href="#find-us" @click="open = false" class="py-1 hover:text-[var(--green-600)]">Find Us</a>
                <a
                    href="{{ $waHref }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="mt-2 inline-flex items-center justify-center rounded bg-[var(--green-600)] px-4 py-3 text-sm font-semibold text-white"
                >
                    Enrol on WhatsApp
                </a>
            </div>
        </nav>
    </header>

    <main id="main-content">
        @yield('content')
    </main>

    {{-- 9. Footer --}}
    <footer class="bg-[var(--ink)] text-white">
        <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
                <div class="flex items-start gap-3">
                    <img
                        src="{{ asset('images/brand/logo-trimmed.webp') }}"
                        alt="{{ $school['name'] }} logo"
                        width="1095"
                        height="1216"
                        loading="lazy"
                        class="h-14 w-auto shrink-0 rounded bg-white p-1"
                    >
                    <div>
                        <p class="font-display text-2xl font-extrabold uppercase tracking-tight">
                            {{ $school['name'] }}
                        </p>
                        <p class="mt-1 text-sm text-white/80">
                            {{ $school['taglines'][1] }}
                        </p>
                        <p class="mt-2 text-xs font-semibold uppercase tracking-wider text-white/65">
                            {{ $school['badge'] }}
                        </p>
                    </div>
                </div>

                <div class="space-y-2 text-sm text-white/85">
                    <p class="font-display text-lg font-bold uppercase tracking-wide text-white">Contact</p>
                    <p>
                        Phone / WhatsApp:
                        <a href="{{ $school['phone_href'] }}" class="font-semibold text-white underline-offset-2 hover:underline">
                            {{ $school['phone_display'] }}
                        </a>
                    </p>
                    <p>{{ $school['address']['locality'] }}</p>
                    <p>{{ $school['address']['po_box'] }}</p>
                </div>

                <div class="space-y-2 text-sm text-white/85">
                    <p class="font-display text-lg font-bold uppercase tracking-wide text-white">Opening Hours</p>
                    <p>{{ $school['hours'] }}</p>
                    <p class="pt-1 text-xs text-white/70">{{ $school['address']['class_a_location'] }}</p>
                    {{-- TODO: Add Google Business Profile reviews link once verified --}}
                </div>
            </div>

            <hr class="road-divider-ink my-8">

            <div class="flex flex-col items-start justify-between gap-2 text-xs text-white/70 sm:flex-row sm:items-center">
                <p>&copy; 2026 {{ $school['name'] }}. All rights reserved.</p>
                <p>{{ $school['taglines'][2] }}</p>
            </div>
        </div>
    </footer>
</body>
</html>
