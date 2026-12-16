@php
    $waUrl = 'https://wa.me/' . $school['whatsapp_number'] . '?text=' . rawurlencode($school['whatsapp_default_message']);
@endphp

@extends('layouts.app', [
    'title' => 'FAQ — ' . $school['name'],
    'description' => 'Frequently asked questions about Shujaa Driving School in Thika: opening hours, location, Class A lessons, endorsement requirements, NTSA fees, and enrolment.',
])

@section('content')
    <x-page-hero
        page="faq"
        title="Frequently asked questions"
        subtitle="Answers based on verified school information."
    />

    <section class="bg-[var(--paper)] py-12 sm:py-16">
        <div class="mx-auto grid max-w-6xl grid-cols-1 gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
            <div class="lg:col-span-5">
                <h2 class="font-display text-3xl font-extrabold text-[var(--ink)] sm:text-4xl">
                    Still have a question?
                </h2>
                <p class="mt-3 text-base text-[var(--ink)]/85">
                    Message us on WhatsApp or call the office — we are happy to help with enrolment, classes and endorsement.
                </p>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a
                        href="{{ $waUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center rounded bg-[var(--green-600)] px-6 py-3.5 text-base font-bold text-white transition hover:bg-[var(--green-900)]"
                    >
                        WhatsApp us
                    </a>
                    <a
                        href="{{ $school['phone_href'] }}"
                        class="inline-flex items-center rounded border-2 border-[var(--ink)] px-6 py-3 text-base font-bold text-[var(--ink)] transition hover:bg-[var(--ink)] hover:text-white"
                    >
                        Call {{ $school['phone_display'] }}
                    </a>
                </div>

                <dl class="mt-8 space-y-4 border-t border-[var(--line)] pt-6 text-sm">
                    <div>
                        <dt class="font-bold text-[var(--green-900)]">Opening hours</dt>
                        <dd class="mt-0.5 text-[var(--ink)]/85">{{ $school['hours'] }}</dd>
                    </div>
                    <div>
                        <dt class="font-bold text-[var(--green-900)]">Location</dt>
                        <dd class="mt-0.5 text-[var(--ink)]/85">
                            {{ $school['address']['locality'] }}, {{ $school['address']['po_box'] }}
                        </dd>
                    </div>
                </dl>
            </div>

            <div class="lg:col-span-7">
                <div x-data="{ openItem: 0 }" class="divide-y divide-[var(--line)] border-y border-[var(--line)]">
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
        </div>
    </section>
@endsection
