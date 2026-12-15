@php
    $firstHeroSlide = $heroSlides[0] ?? null;
    $endorsement = $school['endorsement'];
    $endorsementWaUrl = 'https://wa.me/' . $school['whatsapp_number'] . '?text=' . rawurlencode($endorsement['whatsapp_message']);
    $defaultWaUrl = 'https://wa.me/' . $school['whatsapp_number'] . '?text=' . rawurlencode($school['whatsapp_default_message']);
    $startingFrom = $school['starting_from'];
    $wideStart = $startingFrom[0];
    $stackedStarts = array_slice($startingFrom, 1);
@endphp

@extends('layouts.app', ['firstHeroSlide' => $firstHeroSlide])

@section('content')
    <div id="top"></div>

    {{-- 2. Hero: solid green text panel left, photo slider right (mobile: photo on top) --}}
    @if (count($heroSlides) > 0)
        <x-hero-slider
            :slides="$heroSlides"
            :autoplay-ms="$heroAutoplayMs"
            :whatsapp-number="$school['whatsapp_number']"
            :whatsapp-message="$school['whatsapp_default_message']"
        />
    @endif

    {{-- 3a. Class Picker directly under hero: 4 large photo tiles (2x2 mobile, 4 desktop) --}}
    <section aria-label="Pick a licence class" class="bg-[var(--paper)] py-10 sm:py-12">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <h2 class="font-display text-3xl font-extrabold text-[var(--ink)] sm:text-4xl">
                Pick your licence class
            </h2>

            <div class="mt-5 grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-4">
                @foreach ($school['courses'] as $course)
                    @php
                        $hasTileImg = file_exists(public_path('images/' . $course['image_slug'] . '-800.webp'));
                        $tileImg800 = asset('images/' . $course['image_slug'] . '-800.webp');
                        $tileImg1600 = asset('images/' . $course['image_slug'] . '-1600.webp');
                    @endphp
                    <a
                        href="#{{ $course['slug'] }}"
                        class="photo-zoom group block overflow-hidden rounded border-2 border-[var(--ink)] bg-white"
                    >
                        <div class="relative aspect-[3/2] overflow-hidden bg-[var(--green-900)]">
                            @if ($hasTileImg)
                                <img
                                    src="{{ $tileImg800 }}"
                                    srcset="{{ $tileImg800 }} 800w, {{ $tileImg1600 }} 1600w"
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

    {{-- 3b. "Where are you starting from?": 1 wide + 2 stacked photo panels --}}
    <section class="bg-[var(--green-900)] py-12 text-white sm:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <h2 class="font-display text-3xl font-extrabold sm:text-5xl">
                Where are you starting from?
            </h2>

            <div class="mt-6 grid grid-cols-1 gap-5 lg:grid-cols-12">
                {{-- Wide panel --}}
                <a
                    href="{{ $wideStart['href'] }}"
                    class="photo-zoom group overflow-hidden rounded border-2 border-white/25 bg-[var(--ink)] lg:col-span-7"
                >
                    <div class="aspect-[16/10] overflow-hidden">
                        <img
                            src="{{ asset('images/' . $wideStart['image_slug'] . '-800.webp') }}"
                            srcset="{{ asset('images/' . $wideStart['image_slug'] . '-800.webp') }} 800w, {{ asset('images/' . $wideStart['image_slug'] . '-1600.webp') }} 1600w"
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
                        <p class="mt-1 text-sm text-white/75">
                            {{ $wideStart['description'] }}
                        </p>
                    </div>
                </a>

                {{-- Two stacked panels --}}
                <div class="grid grid-cols-1 gap-5 lg:col-span-5">
                    @foreach ($stackedStarts as $panel)
                        <a
                            href="{{ $panel['href'] }}"
                            class="photo-zoom group grid grid-cols-1 overflow-hidden rounded border-2 border-white/25 bg-[var(--ink)] sm:grid-cols-5"
                        >
                            <div class="aspect-[3/2] overflow-hidden sm:col-span-2 sm:aspect-auto">
                                <img
                                    src="{{ asset('images/' . $panel['image_slug'] . '-800.webp') }}"
                                    srcset="{{ asset('images/' . $panel['image_slug'] . '-800.webp') }} 800w, {{ asset('images/' . $panel['image_slug'] . '-1600.webp') }} 1600w"
                                    sizes="(max-width: 1023px) 100vw, 20vw"
                                    width="{{ $panel['width'] }}"
                                    height="{{ $panel['height'] }}"
                                    loading="lazy"
                                    decoding="async"
                                    alt="{{ $panel['title'] }} — {{ $panel['subtitle'] }}"
                                    class="h-full w-full object-cover"
                                >
                            </div>
                            <div class="flex flex-col justify-center p-5 sm:col-span-3">
                                <h3 class="font-display text-2xl font-extrabold text-white">
                                    {{ $panel['title'] }}
                                </h3>
                                <p class="mt-1 text-sm font-semibold text-white/90">
                                    {{ $panel['subtitle'] }}
                                </p>
                                <p class="mt-1 text-sm text-white/75">
                                    {{ $panel['description'] }}
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 4. Fees at a glance --}}
    <section id="fees" class="bg-[var(--paper)] py-12 sm:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <h2 class="font-display text-4xl font-extrabold text-[var(--ink)] sm:text-5xl">
                Fees at a glance
            </h2>

            <div class="mt-6 overflow-x-auto rounded border-2 border-[var(--ink)] bg-white">
                <table class="w-full border-collapse text-left text-sm sm:text-base">
                    <thead>
                        <tr class="border-b-2 border-[var(--ink)] bg-[var(--paper)]">
                            <th scope="col" class="px-4 py-3 font-bold text-[var(--ink)]">Class / Service</th>
                            <th scope="col" class="px-4 py-3 font-bold text-[var(--ink)]">Vehicle / Scope</th>
                            <th scope="col" class="px-4 py-3 font-bold text-[var(--ink)]">Fee</th>
                            <th scope="col" class="px-4 py-3 font-bold text-[var(--ink)]">Notes</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--line)]">
                        @foreach ($school['courses'] as $course)
                            <tr>
                                <td class="px-4 py-3.5 font-display text-xl font-extrabold text-[var(--ink)]">
                                    {{ $course['name'] }}
                                </td>
                                <td class="px-4 py-3.5 text-[var(--ink)]">
                                    {{ $course['vehicle_type'] }}
                                </td>
                                <td class="px-4 py-3.5 font-display text-xl font-extrabold text-[var(--green-900)]">
                                    {{ $course['price_label'] }}
                                </td>
                                <td class="px-4 py-3.5 text-[var(--ink)]/80">
                                    {{ $course['price_note'] ?? 'Contact us for details' }}
                                </td>
                            </tr>
                        @endforeach
                        <tr class="bg-[var(--paper)]/50">
                            <td class="px-4 py-3.5 font-display text-xl font-extrabold text-[var(--ink)]">
                                {{ $endorsement['title'] }}
                            </td>
                            <td class="px-4 py-3.5 text-[var(--ink)]">
                                Class B, C or D (no practical training)
                            </td>
                            <td class="px-4 py-3.5 font-display text-xl font-extrabold text-[var(--green-900)]">
                                {{ $endorsement['price_label'] }}
                            </td>
                            <td class="px-4 py-3.5 text-[var(--ink)]/80">
                                NTSA charges separate ({{ $endorsement['ntsa_total']['formatted'] }} total)
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    {{-- 5. Courses: alternating left/right photo, alternating paper & dark green --}}
    <section id="courses" aria-label="Driving courses">
        @foreach ($school['courses'] as $index => $course)
            <x-course-row
                :course="$course"
                :index="$index"
                :whatsapp-number="$school['whatsapp_number']"
            />
        @endforeach
    </section>

    {{-- 6. Endorsement --}}
    <section id="endorsement" class="border-t border-[var(--line)] bg-[var(--paper)] py-12 sm:py-16">
        <div class="mx-auto grid max-w-6xl grid-cols-1 gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
            <div class="space-y-6 lg:col-span-5">
                <div>
                    <h2 class="font-display text-4xl font-extrabold text-[var(--ink)] sm:text-5xl">
                        {{ $endorsement['title'] }}
                    </h2>
                    <p class="mt-2 text-base text-[var(--ink)]/85">
                        {{ $endorsement['subtitle'] }}
                    </p>
                </div>

                <div class="inline-block rounded border-2 border-[var(--ink)] bg-white px-5 py-3">
                    <p class="font-display text-3xl font-extrabold text-[var(--ink)] sm:text-4xl">
                        {{ $endorsement['price_label'] }}
                    </p>
                    <p class="text-sm font-medium text-[var(--green-900)]">
                        Class B, C or D endorsement
                    </p>
                </div>

                <div>
                    <h3 class="font-display text-2xl font-extrabold text-[var(--ink)]">
                        Requirements
                    </h3>
                    <ul class="mt-3 list-disc space-y-1.5 pl-5 text-base text-[var(--ink)]">
                        @foreach ($endorsement['requirements'] as $req)
                            <li>{{ $req }}</li>
                        @endforeach
                    </ul>
                </div>

                <a
                    href="{{ $endorsementWaUrl }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center rounded bg-[var(--green-600)] px-6 py-3.5 text-base font-bold text-white transition hover:bg-[var(--green-900)]"
                >
                    Enrol for Endorsement
                </a>
            </div>

            <div class="space-y-8 lg:col-span-7">
                <div class="rounded border-2 border-[var(--ink)] bg-white p-5 sm:p-6">
                    <h3 class="font-display text-2xl font-extrabold text-[var(--ink)]">
                        NTSA Charges (Separate &amp; Extra)
                    </h3>
                    <p class="mt-1 text-sm text-[var(--ink)]/75">
                        {{ $endorsement['ntsa_note'] }}
                    </p>

                    <table class="mt-4 w-full border-collapse text-left text-sm sm:text-base">
                        <thead>
                            <tr class="border-b-2 border-[var(--ink)]">
                                <th scope="col" class="py-2 pr-4 font-bold text-[var(--ink)]">NTSA Fee Item</th>
                                <th scope="col" class="py-2 text-right font-bold text-[var(--ink)]">Amount</th>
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
                                <td class="py-3 text-right font-display text-2xl font-extrabold tabular-nums text-[var(--green-900)]">
                                    {{ $endorsement['ntsa_total']['formatted'] }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div>
                    <h3 class="font-display text-2xl font-extrabold text-[var(--ink)]">
                        Endorsement Steps
                    </h3>
                    <ol class="mt-4 space-y-3">
                        @foreach ($endorsement['steps'] as $i => $step)
                            <li class="flex items-start gap-3">
                                <span class="font-display flex h-7 w-7 shrink-0 items-center justify-center rounded border border-[var(--ink)] bg-white text-sm font-extrabold text-[var(--ink)]">
                                    {{ $i + 1 }}
                                </span>
                                <span class="pt-0.5 text-base text-[var(--ink)]">{{ $step }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </div>
    </section>

    {{-- 7. Fleet: one grid, 4 cols desktop, 2 cols mobile, no scrollbars, no badges --}}
    <section id="fleet" class="border-t border-[var(--line)] bg-white py-12 sm:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <h2 class="font-display text-4xl font-extrabold text-[var(--ink)] sm:text-5xl">
                Our Fleet
            </h2>

            <div class="mt-6 grid grid-cols-2 gap-4 sm:gap-6 lg:grid-cols-4">
                @foreach ($fleet['grid'] as $vehicle)
                    <x-fleet-item :vehicle="$vehicle" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- 8. How it works + Why Shujaa paragraph --}}
    <section id="how-it-works" class="bg-[var(--green-900)] py-12 text-white sm:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <h2 class="font-display text-4xl font-extrabold sm:text-5xl">
                How it works
            </h2>

            <div class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-12 lg:items-start">
                <div class="lg:col-span-7">
                    <ol class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        @foreach ($school['how_it_works'] as $step)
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

                    <p class="mt-8 max-w-2xl border-l-4 border-[var(--red-600)] pl-4 text-base text-white/95 sm:text-lg">
                        {{ $school['why_shujaa_paragraph'] }}
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:col-span-5 lg:grid-cols-1">
                    @if (file_exists(public_path('images/training/theory-board-800.webp')))
                        <div class="photo-zoom overflow-hidden rounded border-2 border-white/25 bg-[var(--ink)]">
                            <img
                                src="{{ asset('images/training/theory-board-800.webp') }}"
                                srcset="{{ asset('images/training/theory-board-800.webp') }} 800w, {{ asset('images/training/theory-board-1600.webp') }} 1600w"
                                sizes="(max-width: 1023px) 100vw, 40vw"
                                width="1600"
                                height="1000"
                                loading="lazy"
                                decoding="async"
                                alt="Learners practising road rules on a model town board"
                                class="aspect-[16/10] w-full object-cover"
                            >
                        </div>
                    @endif

                    @if (file_exists(public_path('images/training/driving-simulator-800.webp')))
                        <div class="photo-zoom overflow-hidden rounded border-2 border-white/25 bg-[var(--ink)]">
                            <img
                                src="{{ asset('images/training/driving-simulator-800.webp') }}"
                                srcset="{{ asset('images/training/driving-simulator-800.webp') }} 800w, {{ asset('images/training/driving-simulator-1600.webp') }} 1600w"
                                sizes="(max-width: 1023px) 100vw, 40vw"
                                width="1600"
                                height="980"
                                loading="lazy"
                                decoding="async"
                                alt="Driving simulator with three screens"
                                class="aspect-[16/10] w-full object-cover"
                            >
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- 9. Enrol form -> validates, opens wa.me with prefilled message (no database) --}}
    <section id="enrol" class="bg-[var(--paper)] py-12 sm:py-16">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <h2 class="font-display text-4xl font-extrabold text-[var(--ink)] sm:text-5xl">
                Enrol on WhatsApp
            </h2>
            <p class="mt-2 text-base text-[var(--ink)]/85">
                Fill in your details below and we will open WhatsApp with your message ready to send.
            </p>

            <form
                x-data="enrolForm('{{ $school['whatsapp_number'] }}')"
                @submit.prevent="submit()"
                novalidate
                class="mt-6 space-y-5 rounded border-2 border-[var(--ink)] bg-white p-5 sm:p-8"
            >
                <div x-show="error" x-cloak role="alert" class="rounded border border-[var(--red-600)] bg-[var(--red-600)]/10 px-4 py-3 text-sm font-semibold text-[var(--red-600)]">
                    <span x-text="error"></span>
                </div>

                <div>
                    <label for="enrol-name" class="block text-sm font-bold text-[var(--ink)]">
                        Your name
                    </label>
                    <input
                        id="enrol-name"
                        type="text"
                        x-model="name"
                        required
                        placeholder="e.g. Samuel Kamau"
                        class="mt-1.5 w-full rounded border-2 border-[var(--line)] bg-[var(--paper)]/40 px-4 py-3 text-base text-[var(--ink)] focus:border-[var(--green-900)]"
                    >
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="enrol-class" class="block text-sm font-bold text-[var(--ink)]">
                            Class / Service
                        </label>
                        <select
                            id="enrol-class"
                            x-model="courseClass"
                            required
                            class="mt-1.5 w-full rounded border-2 border-[var(--line)] bg-[var(--paper)]/40 px-4 py-3 text-base text-[var(--ink)] focus:border-[var(--green-900)]"
                        >
                            <option value="">Select a class</option>
                            <option value="Class A (Motorbike)">Class A (Motorbike) — KSh 6,000</option>
                            <option value="Class B (Saloon car)">Class B (Saloon car)</option>
                            <option value="Class C (Commercial vehicle)">Class C (Commercial) — KSh 14,000</option>
                            <option value="Class D (PSV)">Class D (PSV) — KSh 10,000</option>
                            <option value="Endorsement Only (Class B, C or D)">Endorsement Only — KSh 10,000</option>
                        </select>
                    </div>

                    <div>
                        <label for="enrol-date" class="block text-sm font-bold text-[var(--ink)]">
                            Preferred start date
                        </label>
                        <input
                            id="enrol-date"
                            type="date"
                            x-model="startDate"
                            required
                            class="mt-1.5 w-full rounded border-2 border-[var(--line)] bg-[var(--paper)]/40 px-4 py-3 text-base text-[var(--ink)] focus:border-[var(--green-900)]"
                        >
                    </div>
                </div>

                <button
                    type="submit"
                    class="w-full rounded bg-[var(--green-600)] px-6 py-3.5 text-base font-bold text-white transition hover:bg-[var(--green-900)] sm:w-auto"
                >
                    Send via WhatsApp
                </button>
            </form>
        </div>
    </section>

    {{-- 10. FAQ accordion --}}
    <section id="faq" class="border-t border-[var(--line)] bg-white py-12 sm:py-16">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <h2 class="font-display text-4xl font-extrabold text-[var(--ink)] sm:text-5xl">
                Frequently asked questions
            </h2>

            <div x-data="{ openItem: 0 }" class="mt-6 divide-y divide-[var(--line)] border-y border-[var(--line)]">
                @foreach ($school['faq'] as $index => $faq)
                    <div>
                        <button
                            type="button"
                            @click="openItem = openItem === {{ $index }} ? null : {{ $index }}"
                            :aria-expanded="openItem === {{ $index }}"
                            class="flex w-full items-center justify-between gap-4 py-4 text-left text-base font-bold text-[var(--ink)] sm:text-lg"
                        >
                            <span>{{ $faq['question'] }}</span>
                            <span class="font-display text-2xl font-extrabold text-[var(--green-900)]" x-text="openItem === {{ $index }} ? '−' : '+'">+</span>
                        </button>
                        <div
                            x-show="openItem === {{ $index }}"
                            @if ($index !== 0) x-cloak @endif
                            class="pb-4 text-base text-[var(--ink)]/85"
                        >
                            {{ $faq['answer'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 11a. Find us --}}
    <section id="find-us" class="border-t border-[var(--line)] bg-[var(--paper)] py-12 sm:py-16">
        <div class="mx-auto grid max-w-6xl grid-cols-1 gap-8 px-4 sm:px-6 md:grid-cols-12 md:items-start lg:px-8">
            <div class="md:col-span-5">
                <h2 class="font-display text-4xl font-extrabold text-[var(--ink)] sm:text-5xl">
                    Find us in Thika
                </h2>
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 md:col-span-7">
                <div>
                    <h3 class="text-sm font-bold text-[var(--green-900)]">Address</h3>
                    <p class="mt-1 text-base font-semibold text-[var(--ink)]">{{ $school['address']['locality'] }}</p>
                    <p class="text-sm text-[var(--ink)]/85">{{ $school['address']['po_box'] }}</p>
                    <p class="mt-2 text-sm text-[var(--ink)]/80">{{ $school['address']['class_a_location'] }}</p>
                </div>

                <div>
                    <h3 class="text-sm font-bold text-[var(--green-900)]">Hours &amp; Phone</h3>
                    <p class="mt-1 text-base font-semibold text-[var(--ink)]">{{ $school['hours'] }}</p>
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
                        class="mt-4 inline-flex items-center rounded border-2 border-[var(--ink)] bg-white px-5 py-2.5 text-sm font-bold text-[var(--ink)] transition hover:bg-[var(--ink)] hover:text-white"
                    >
                        Get directions
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
