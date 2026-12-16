@php
    $endorsement = $school['endorsement'];
    $waUrl = 'https://wa.me/' . $school['whatsapp_number'] . '?text=' . rawurlencode($school['whatsapp_default_message']);
@endphp

@extends('layouts.app', [
    'title' => 'Fees — ' . $school['name'],
    'description' => 'Course fees and NTSA endorsement charges at Shujaa Driving School, Thika.',
])

@section('content')
    <x-page-hero
        page="fees"
        title="Fees at a glance"
        subtitle="Clear course fees and separate NTSA charges for licence endorsements."
    />

    <section class="bg-[var(--paper)] py-12 sm:py-16">
        <div class="mx-auto max-w-6xl space-y-12 px-4 sm:px-6 lg:px-8">
            <div class="overflow-x-auto rounded border-2 border-[var(--ink)] bg-white">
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
                                <td class="px-4 py-3.5 font-display text-xl font-extrabold">
                                    <span class="flex items-center gap-3">
                                        @if (file_exists(public_path('images/' . $course['image_slug'] . '-960.webp')))
                                            <img
                                                src="{{ asset('images/' . $course['image_slug'] . '-960.webp') }}"
                                                srcset="{{ asset('images/' . $course['image_slug'] . '-960.webp') }} 960w, {{ asset('images/' . $course['image_slug'] . '-1920.webp') }} 1920w"
                                                sizes="64px"
                                                width="96"
                                                height="64"
                                                loading="lazy"
                                                decoding="async"
                                                alt=""
                                                class="h-12 w-16 shrink-0 rounded border border-[var(--line)] object-cover"
                                            >
                                        @endif
                                        <a href="{{ route('courses.show', $course['slug']) }}" class="text-[var(--ink)] underline-offset-2 hover:underline">
                                            {{ $course['name'] }}
                                        </a>
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-[var(--ink)]">{{ $course['vehicle_type'] }}</td>
                                <td class="px-4 py-3.5 font-display text-xl font-extrabold text-[var(--green-900)]">
                                    {{ $course['price_label'] }}
                                </td>
                                <td class="px-4 py-3.5 text-[var(--ink)]/80">
                                    {{ $course['price_note'] ?? 'Contact us for details' }}
                                </td>
                            </tr>
                        @endforeach
                        <tr class="bg-[var(--paper)]/50">
                            <td class="px-4 py-3.5 font-display text-xl font-extrabold">
                                <a href="{{ route('endorsement') }}" class="text-[var(--ink)] underline-offset-2 hover:underline">
                                    {{ $endorsement['title'] }}
                                </a>
                            </td>
                            <td class="px-4 py-3.5 text-[var(--ink)]">{{ $endorsement['classes_note'] }}</td>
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

            <div class="rounded border-2 border-[var(--ink)] bg-white p-5 sm:p-6">
                <h2 class="font-display text-3xl font-extrabold text-[var(--ink)]">
                    NTSA Charges for Endorsement
                </h2>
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
                        <tr class="border-t-2 border-[var(--ink)] bg-[var(--green-900)] font-bold text-white">
                            <th scope="row" class="py-3 pr-4 text-white">Total NTSA Charges</th>
                            <td class="py-3 text-right font-display text-2xl font-extrabold tabular-nums text-white">
                                {{ $endorsement['ntsa_total']['formatted'] }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </section>

    {{-- CTA band --}}
    <section class="bg-[var(--green-900)] py-12 text-white sm:py-16">
        <div class="mx-auto flex max-w-6xl flex-col items-start justify-between gap-6 px-4 sm:px-6 md:flex-row md:items-center lg:px-8">
            <div>
                <h2 class="font-display text-4xl font-extrabold sm:text-5xl">
                    Ready to enrol?
                </h2>
                <p class="mt-2 max-w-xl text-base text-white/90">
                    Pick your class, message us on WhatsApp or send an enquiry online — we will contact you.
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
                    href="{{ $waUrl }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center rounded border-2 border-white px-6 py-3 text-base font-bold text-white transition hover:bg-white hover:text-[var(--ink)]"
                >
                    WhatsApp us
                </a>
            </div>
        </div>
    </section>
@endsection
