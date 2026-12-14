@php
    $firstHeroSlide = $heroSlides[0] ?? null;
    $endorsement = $school['endorsement'];
    $endorsementWaUrl = 'https://wa.me/' . $school['whatsapp_number'] . '?text=' . rawurlencode($endorsement['whatsapp_message']);
    $defaultWaUrl = 'https://wa.me/' . $school['whatsapp_number'] . '?text=' . rawurlencode($school['whatsapp_default_message']);
@endphp

@extends('layouts.app', ['firstHeroSlide' => $firstHeroSlide])

@section('content')
    <div id="top"></div>

    {{-- 2. Hero slider + 4-point checklist + slim trust bar --}}
    @if (count($heroSlides) > 0)
        <x-hero-slider
            :slides="$heroSlides"
            :autoplay-ms="$heroAutoplayMs"
            :whatsapp-number="$school['whatsapp_number']"
            :whatsapp-message="$school['whatsapp_default_message']"
        />
    @endif

    {{-- Four-point checklist on paper background --}}
    <section aria-label="Training highlights" class="border-b border-[var(--line)] bg-[var(--paper)]">
        <div class="mx-auto max-w-6xl px-4 py-6 sm:px-6 lg:px-8">
            <ul class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($school['hero_checklist'] as $point)
                    <li class="flex items-center gap-2.5 text-sm font-semibold text-[var(--ink)] sm:text-base">
                        <svg class="h-5 w-5 shrink-0 text-[var(--green-600)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 6 9 17l-5-5" />
                        </svg>
                        <span>{{ $point }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- Slim trust bar --}}
    <section aria-label="Verified school details" class="bg-[var(--ink)] text-white">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-x-6 gap-y-2 px-4 py-3 text-xs font-semibold uppercase tracking-wider sm:px-6 lg:px-8">
            <span>{{ $school['badge'] }}</span>
            <span>{{ $school['address']['locality'] }}</span>
            <a href="{{ $school['phone_href'] }}" class="hover:underline">{{ $school['phone_display'] }}</a>
            <span class="text-white/85">{{ $school['hours'] }}</span>
        </div>
    </section>

    {{-- 3. Courses (#courses) --}}
    <section id="courses" class="mx-auto max-w-6xl px-4 py-14 sm:px-6 sm:py-16 lg:px-8">
        <div class="max-w-2xl">
            <p class="text-xs font-bold uppercase tracking-widest text-[var(--green-900)]">
                Licence Classes
            </p>
            <h2 class="font-display mt-1 text-4xl font-extrabold uppercase tracking-tight text-[var(--ink)] sm:text-5xl">
                Courses &amp; Fees
            </h2>
            <p class="mt-2 text-base text-[var(--ink)]/80">
                Choose the licence class you need. Practical and theory training in Thika.
            </p>
        </div>

        <div class="mt-8 border-y border-[var(--line)]">
            @foreach ($school['courses'] as $course)
                <x-course-row
                    :course="$course"
                    :whatsapp-number="$school['whatsapp_number']"
                />
            @endforeach
        </div>
    </section>

    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <hr class="road-divider-paper">
    </div>

    {{-- 4. Endorsement only (#endorsement) --}}
    <section id="endorsement" class="mx-auto max-w-6xl px-4 py-14 sm:px-6 sm:py-16 lg:px-8">
        <div class="grid grid-cols-1 gap-10 lg:grid-cols-12">
            {{-- Left column: overview, price sign, requirements --}}
            <div class="space-y-6 lg:col-span-5">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-[var(--red-600)]">
                        Existing Licence Holders
                    </p>
                    <h2 class="font-display mt-1 text-4xl font-extrabold uppercase tracking-tight text-[var(--ink)] sm:text-5xl">
                        {{ $endorsement['title'] }}
                    </h2>
                    <p class="mt-2 text-base text-[var(--ink)]/85">
                        {{ $endorsement['subtitle'] }}
                    </p>
                </div>

                <x-price-sign
                    :price-label="$endorsement['price_label']"
                    price-note="Class B, C or D endorsement"
                />

                <div>
                    <h3 class="font-display text-xl font-extrabold uppercase tracking-tight text-[var(--ink)]">
                        Requirements
                    </h3>
                    <ul class="mt-3 space-y-2 text-sm text-[var(--ink)] sm:text-base">
                        @foreach ($endorsement['requirements'] as $req)
                            <li class="flex items-start gap-2">
                                <svg class="mt-1 h-4 w-4 shrink-0 text-[var(--green-600)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M20 6 9 17l-5-5" />
                                </svg>
                                <span>{{ $req }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div>
                    <a
                        href="{{ $endorsementWaUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 rounded bg-[var(--green-600)] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[var(--green-900)]"
                    >
                        <span>Enrol for Endorsement</span>
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14" />
                            <path d="m12 5 7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Right column: NTSA charges table + 5 steps --}}
            <div class="space-y-8 lg:col-span-7">
                <div class="rounded border-2 border-[var(--ink)] bg-white p-5 sm:p-6">
                    <h3 class="font-display text-2xl font-extrabold uppercase tracking-tight text-[var(--ink)]">
                        NTSA Charges (Separate &amp; Extra)
                    </h3>
                    <p class="mt-1 text-sm text-[var(--ink)]/75">
                        {{ $endorsement['ntsa_note'] }}
                    </p>

                    <div class="mt-4 overflow-x-auto">
                        <table class="w-full border-collapse text-left text-sm sm:text-base">
                            <thead>
                                <tr class="border-b-2 border-[var(--ink)]">
                                    <th scope="col" class="py-2 pr-4 font-semibold uppercase tracking-wider text-xs text-[var(--ink)]/70">NTSA Fee Item</th>
                                    <th scope="col" class="py-2 text-right font-semibold uppercase tracking-wider text-xs text-[var(--ink)]/70">Amount</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[var(--line)]">
                                @foreach ($endorsement['ntsa_charges'] as $charge)
                                    <tr>
                                        <td class="py-2.5 pr-4 text-[var(--ink)]">{{ $charge['item'] }}</td>
                                        <td class="py-2.5 text-right font-semibold tabular-nums text-[var(--ink)]">{{ $charge['formatted'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="border-t-2 border-[var(--ink)] font-bold">
                                    <th scope="row" class="py-3 pr-4 text-[var(--ink)]">Total NTSA Charges</th>
                                    <td class="py-3 text-right font-display text-xl font-extrabold tabular-nums text-[var(--green-900)]">
                                        {{ $endorsement['ntsa_total']['formatted'] }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <div>
                    <h3 class="font-display text-2xl font-extrabold uppercase tracking-tight text-[var(--ink)]">
                        How It Works
                    </h3>
                    <ol class="mt-4 space-y-3">
                        @foreach ($endorsement['steps'] as $i => $step)
                            <li class="flex items-start gap-3">
                                <span class="font-display flex h-7 w-7 shrink-0 items-center justify-center rounded border border-[var(--ink)] bg-white text-sm font-extrabold text-[var(--ink)]">
                                    {{ $i + 1 }}
                                </span>
                                <span class="pt-0.5 text-sm text-[var(--ink)] sm:text-base">{{ $step }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <hr class="road-divider-paper">
    </div>

    {{-- 5. Our fleet (#fleet) --}}
    <section id="fleet" class="py-14 sm:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-[var(--green-900)]">
                        Training Vehicles
                    </p>
                    <h2 class="font-display mt-1 text-4xl font-extrabold uppercase tracking-tight text-[var(--ink)] sm:text-5xl">
                        Our Fleet
                    </h2>
                </div>
                <p class="text-sm text-[var(--ink)]/75">
                    Scroll horizontally across each vehicle group.
                </p>
            </div>
        </div>

        <div class="mt-8 space-y-10">
            @foreach ($fleet['groups'] as $groupName => $vehicles)
                <div>
                    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                        <h3 class="font-display text-2xl font-extrabold uppercase tracking-tight text-[var(--ink)]">
                            {{ $groupName }}
                        </h3>
                    </div>

                    <div
                        tabindex="0"
                        aria-label="{{ $groupName }} fleet list"
                        class="mt-3 flex snap-x snap-mandatory gap-5 overflow-x-auto px-4 pb-3 sm:px-6 lg:px-[max(2rem,calc((100vw-72rem)/2+2rem))]"
                    >
                        @foreach ($vehicles as $vehicle)
                            <x-fleet-item :vehicle="$vehicle" />
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 6. Why Shujaa (#why-shujaa) --}}
    <section id="why-shujaa" class="bg-[var(--green-900)] text-white">
        <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6 sm:py-16 lg:px-8">
            <div class="grid grid-cols-1 gap-10 lg:grid-cols-12">
                <div class="lg:col-span-5">
                    <x-ntsa-badge variant="dark" />
                    <h2 class="font-display mt-4 text-4xl font-extrabold uppercase tracking-tight sm:text-5xl">
                        Why Shujaa Driving School
                    </h2>
                    <p class="mt-3 text-base text-white/85">
                        {{ $school['taglines'][2] }}
                    </p>
                </div>

                <div class="lg:col-span-7">
                    <ul class="divide-y divide-white/20 border-y border-white/20">
                        @foreach ($school['why_choose'] as $reason)
                            <li class="flex items-center gap-3 py-4 text-lg font-semibold sm:text-xl">
                                <svg class="h-5 w-5 shrink-0 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M20 6 9 17l-5-5" />
                                </svg>
                                <span>{{ $reason }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- 7. How to enrol (#enrol) --}}
    <section id="enrol" class="mx-auto max-w-6xl px-4 py-14 sm:px-6 sm:py-16 lg:px-8">
        <div class="max-w-2xl">
            <p class="text-xs font-bold uppercase tracking-widest text-[var(--red-600)]">
                Get Started
            </p>
            <h2 class="font-display mt-1 text-4xl font-extrabold uppercase tracking-tight text-[var(--ink)] sm:text-5xl">
                How To Enrol
            </h2>
        </div>

        <ol class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-3">
            @foreach ($school['enrol_steps'] as $step)
                <li class="border-t-2 border-[var(--ink)] pt-4">
                    <span class="font-display text-3xl font-extrabold text-[var(--red-600)]">
                        {{ $step['number'] }}
                    </span>
                    <h3 class="font-display mt-1 text-2xl font-extrabold uppercase tracking-tight text-[var(--ink)]">
                        {{ $step['title'] }}
                    </h3>
                    <p class="mt-2 text-sm text-[var(--ink)]/85 sm:text-base">
                        {{ $step['detail'] }}
                    </p>
                </li>
            @endforeach
        </ol>

        <div class="mt-8">
            <a
                href="{{ $defaultWaUrl }}"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center gap-2 rounded bg-[var(--green-600)] px-6 py-3.5 text-sm font-bold uppercase tracking-wide text-white transition hover:bg-[var(--green-900)]"
            >
                <span>Enrol on WhatsApp ({{ $school['phone_display'] }})</span>
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14" />
                    <path d="m12 5 7 7-7 7" />
                </svg>
            </a>
        </div>
    </section>

    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
        <hr class="road-divider-paper">
    </div>

    {{-- 8. Find us (#find-us) --}}
    <section id="find-us" class="mx-auto max-w-6xl px-4 py-14 sm:px-6 sm:py-16 lg:px-8">
        <div class="grid grid-cols-1 gap-8 md:grid-cols-12 md:items-start">
            <div class="md:col-span-5">
                <p class="text-xs font-bold uppercase tracking-widest text-[var(--green-900)]">
                    Visit Us
                </p>
                <h2 class="font-display mt-1 text-4xl font-extrabold uppercase tracking-tight text-[var(--ink)] sm:text-5xl">
                    Find Us In Thika
                </h2>
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 md:col-span-7">
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-[var(--ink)]/65">Address</h3>
                    <p class="mt-1.5 text-base font-semibold text-[var(--ink)]">{{ $school['address']['locality'] }}</p>
                    <p class="text-sm text-[var(--ink)]/85">{{ $school['address']['po_box'] }}</p>
                    <p class="mt-2 text-sm text-[var(--ink)]/80">{{ $school['address']['class_a_location'] }}</p>
                </div>

                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-[var(--ink)]/65">Hours &amp; Phone</h3>
                    <p class="mt-1.5 text-base font-semibold text-[var(--ink)]">{{ $school['hours'] }}</p>
                    <p class="mt-1 text-sm">
                        Call / WhatsApp:
                        <a href="{{ $school['phone_href'] }}" class="font-semibold text-[var(--green-900)] underline-offset-2 hover:underline">
                            {{ $school['phone_display'] }}
                        </a>
                    </p>
                    <a
                        href="{{ $school['address']['maps_url'] }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="mt-4 inline-flex items-center gap-2 rounded border-2 border-[var(--ink)] bg-white px-4 py-2.5 text-sm font-bold uppercase tracking-wide text-[var(--ink)] transition hover:bg-[var(--ink)] hover:text-white"
                    >
                        <span>Get directions</span>
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
                            <polyline points="15 3 21 3 21 9" />
                            <line x1="10" y1="14" x2="21" y2="3" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
