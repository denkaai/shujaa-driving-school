@php
    $school = config('school');
    $appUrl = rtrim(config('app.url'), '/');
    $path = request()->getPathInfo();
    $canonicalUrl = $path === '/' ? $appUrl . '/' : $appUrl . $path;
    $waHref = 'https://wa.me/' . $school['whatsapp_number'] . '?text=' . rawurlencode($school['whatsapp_default_message']);

    $pageTitle = $title ?? ($school['name'] . ' — ' . $school['tagline']);
    $pageDescription = $description ?? ('NTSA-approved driving school in Thika (Muguga). Practical and theory training for Class A, B, C, D and licence endorsements. Call or WhatsApp ' . $school['phone_display'] . '.');
    $ogImage = !empty($firstHeroSlide)
        ? $appUrl . '/images/hero/' . $firstHeroSlide['slug'] . '-1920.webp'
        : $appUrl . '/images/brand/logo-1920.webp';

    $navItems = [
        ['label' => 'Courses', 'route' => 'courses.index', 'match' => 'courses.*'],
        ['label' => 'Fees', 'route' => 'fees', 'match' => 'fees'],
        ['label' => 'Endorsement', 'route' => 'endorsement', 'match' => 'endorsement'],
        ['label' => 'Fleet', 'route' => 'fleet', 'match' => 'fleet'],
        ['label' => 'Enrol', 'route' => 'enrol', 'match' => 'enrol*'],
        ['label' => 'FAQ', 'route' => 'faq', 'match' => 'faq'],
        ['label' => 'Contact', 'route' => 'contact', 'match' => 'contact'],
    ];

    $jsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'DrivingSchool',
        'name' => $school['name'],
        'description' => $pageDescription,
        'url' => $appUrl,
        'telephone' => '+254713636664',
        'email' => $school['email'],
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
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    @if (config('export.noindex'))
        <meta name="robots" content="noindex, nofollow">
    @endif
    <link rel="canonical" href="{{ $canonicalUrl }}">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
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
            imagesizes="(max-width: 1023px) 100vw, 58vw"
            fetchpriority="high"
        >
    @endif

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @if (!empty($includeJsonLd))
        <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}</script>
    @endif

    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="min-h-screen overflow-x-hidden bg-[var(--paper)] text-[var(--ink)] antialiased">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:rounded focus:bg-[var(--ink)] focus:px-4 focus:py-2 focus:text-white">
        Skip to main content
    </a>

    {{-- Header --}}
    <header x-data="{ open: false }" class="sticky top-0 z-40 border-b border-[var(--line)] bg-[var(--paper)]">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img
                    src="{{ asset('images/brand/logo-trimmed.webp') }}"
                    alt="{{ $school['name'] }} logo"
                    width="1095"
                    height="1216"
                    class="h-11 w-auto shrink-0 sm:h-12"
                >
                <div class="leading-tight">
                    <span class="font-display block text-2xl font-extrabold tracking-tight text-[var(--ink)]">
                        {{ $school['name'] }}
                    </span>
                    <span class="block text-xs font-medium text-[var(--green-900)]">
                        {{ $school['tagline'] }}
                    </span>
                </div>
            </a>

            <nav aria-label="Primary navigation" class="hidden items-center gap-5 text-sm font-semibold text-[var(--ink)] lg:flex">
                @foreach ($navItems as $item)
                    @php $active = request()->routeIs($item['match']); @endphp
                    <a
                        href="{{ route($item['route']) }}"
                        @if ($active) aria-current="page" @endif
                        class="py-1 transition {{ $active ? 'border-b-2 border-[var(--red-600)] text-[var(--green-900)]' : 'hover:text-[var(--green-600)]' }}"
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="flex items-center gap-3">
                <a
                    href="{{ $school['phone_href'] }}"
                    class="hidden text-sm font-bold text-[var(--ink)] hover:text-[var(--green-600)] xl:inline-flex"
                >
                    {{ $school['phone_display'] }}
                </a>
                <a
                    href="{{ $waHref }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="hidden rounded bg-[var(--green-600)] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[var(--green-900)] sm:inline-flex"
                >
                    WhatsApp us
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

        <nav
            id="mobile-menu"
            x-show="open"
            x-cloak
            aria-label="Mobile navigation"
            class="border-t border-[var(--line)] bg-[var(--paper)] px-4 py-4 lg:hidden"
        >
            <div class="flex flex-col space-y-3 text-base font-semibold">
                <a href="{{ route('home') }}" class="py-1 {{ request()->routeIs('home') ? 'text-[var(--red-600)]' : 'hover:text-[var(--green-600)]' }}">Home</a>
                @foreach ($navItems as $item)
                    @php $active = request()->routeIs($item['match']); @endphp
                    <a
                        href="{{ route($item['route']) }}"
                        @if ($active) aria-current="page" @endif
                        class="py-1 {{ $active ? 'text-[var(--red-600)]' : 'hover:text-[var(--green-600)]' }}"
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </div>
        </nav>
    </header>

    <main id="main-content" class="overflow-x-hidden">
        @yield('content')
    </main>

    {{-- Footer (extra bottom padding on mobile so fixed bar never covers content) --}}
    <footer id="site-footer" class="bg-[var(--ink)] text-white pb-24 md:pb-12">
        <div class="mx-auto max-w-6xl px-4 pt-12 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-8 md:grid-cols-4">
                <div class="flex items-start gap-3 md:col-span-2">
                    <img
                        src="{{ asset('images/brand/logo-trimmed.webp') }}"
                        alt="{{ $school['name'] }} logo"
                        width="1095"
                        height="1216"
                        loading="lazy"
                        class="h-14 w-auto shrink-0 rounded bg-white p-1"
                    >
                    <div>
                        <p class="font-display text-2xl font-extrabold">
                            {{ $school['name'] }}
                        </p>
                        <p class="mt-1 text-sm text-white/80">
                            {{ $school['taglines'][1] }}
                        </p>
                        <div class="mt-2 flex items-center gap-2.5">
                            @if (!empty($school['show_ntsa_logo']) && file_exists(public_path('images/brand/ntsa-certified-960.webp')))
                                <img
                                    src="{{ asset('images/brand/ntsa-certified-960.webp') }}"
                                    alt="NTSA Approved certification seal"
                                    width="192"
                                    height="192"
                                    loading="lazy"
                                    decoding="async"
                                    class="h-10 w-10 shrink-0 rounded bg-white object-contain p-0.5"
                                >
                            @endif
                            <p class="text-sm font-semibold text-white/90">
                                {{ $school['badge'] }}
                            </p>
                        </div>
                    </div>
                </div>

                <div>
                    <p class="font-display text-xl font-bold text-white">Pages</p>
                    <ul class="mt-2 space-y-1.5 text-sm text-white/85">
                        <li><a href="{{ route('home') }}" class="hover:underline">Home</a></li>
                        @foreach ($navItems as $item)
                            <li><a href="{{ route($item['route']) }}" class="hover:underline">{{ $item['label'] }}</a></li>
                        @endforeach
                    </ul>
                </div>

                <div class="space-y-1.5 text-sm text-white/85">
                    <p class="font-display text-xl font-bold text-white">Contact</p>
                    <p>
                        Phone / WhatsApp:
                        <a href="{{ $school['phone_href'] }}" class="font-semibold text-white underline-offset-2 hover:underline">
                            {{ $school['phone_display'] }}
                        </a>
                    </p>
                    <p>
                        Email:
                        <a href="mailto:{{ $school['email'] }}" class="font-semibold text-white underline-offset-2 hover:underline">
                            {{ $school['email'] }}
                        </a>
                    </p>
                    <p>{{ $school['address']['locality'] }}</p>
                    <p>{{ $school['address']['po_box'] }}</p>
                    <p class="pt-1 text-xs text-white/75">{{ $school['hours'] }}</p>
                    <p class="text-xs text-white/75">{{ $school['address']['class_a_location'] }}</p>
                </div>
            </div>

            <div class="mt-8 flex flex-col items-start justify-between gap-2 border-t border-white/15 pt-6 text-xs text-white/70 sm:flex-row sm:items-center">
                <p>&copy; 2026 {{ $school['name'] }}. All rights reserved.</p>
                <p>{{ $school['taglines'][2] }}</p>
            </div>
        </div>
    </footer>

    {{-- Mobile-only fixed bottom bar: Call + WhatsApp --}}
    <div class="fixed inset-x-0 bottom-0 z-50 grid grid-cols-2 border-t-2 border-[var(--ink)] bg-[var(--paper)] md:hidden">
        <a
            href="{{ $school['phone_href'] }}"
            class="flex items-center justify-center bg-[var(--ink)] py-3.5 text-sm font-bold text-white"
        >
            Call {{ $school['phone_display'] }}
        </a>
        <a
            href="{{ $waHref }}"
            target="_blank"
            rel="noopener noreferrer"
            class="flex items-center justify-center bg-[var(--green-600)] py-3.5 text-sm font-bold text-white"
        >
            WhatsApp
        </a>
    </div>

    {{-- Desktop-only single 52px WhatsApp button at bottom right, hidden when footer is visible --}}
    <div
        x-data="{ footerVisible: false }"
        x-init="(() => {
            const footer = document.getElementById('site-footer');
            if (!footer || !('IntersectionObserver' in window)) return;
            const obs = new IntersectionObserver((entries) => {
                footerVisible = entries[0].isIntersecting;
            }, { threshold: 0.05 });
            obs.observe(footer);
        })()"
        x-show="!footerVisible"
        x-transition.opacity
        class="fixed right-5 bottom-5 z-50 hidden md:block"
    >
        <a
            href="{{ $waHref }}"
            target="_blank"
            rel="noopener noreferrer"
            aria-label="WhatsApp Shujaa Driving School"
            class="inline-flex h-[52px] items-center justify-center rounded border-2 border-white bg-[var(--green-600)] px-5 text-sm font-bold text-white transition hover:bg-[var(--green-900)]"
        >
            WhatsApp
        </a>
    </div>
</body>
</html>
