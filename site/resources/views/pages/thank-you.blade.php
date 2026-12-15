@php
    $summaryText = $summary
        ? "Hello Shujaa Driving School, I just submitted an enquiry. Name: {$summary['full_name']}, Phone: {$summary['phone']}, Class: {$summary['course_class']}" . (!empty($summary['preferred_start']) ? ", Preferred start: {$summary['preferred_start']}" : '') . '.'
        : $school['whatsapp_default_message'];
    $waUrl = 'https://wa.me/' . $school['whatsapp_number'] . '?text=' . rawurlencode($summaryText);
@endphp

@extends('layouts.app', [
    'title' => 'Enquiry received — ' . $school['name'],
    'description' => 'Thank you for contacting Shujaa Driving School in Thika.',
])

@section('content')
    <section class="bg-[var(--paper)] py-16 sm:py-24">
        <div class="mx-auto max-w-2xl px-4 sm:px-6 lg:px-8">
            <div class="rounded border-2 border-[var(--ink)] bg-white p-6 sm:p-10">
                <h1 class="hero-headline-enter font-display text-4xl font-extrabold text-[var(--green-900)] sm:text-5xl">
                    Enquiry received
                </h1>
                <p class="mt-3 text-base text-[var(--ink)]/85 sm:text-lg">
                    Thank you for contacting {{ $school['name'] }}. Our team will reach out during opening hours ({{ $school['hours'] }}).
                </p>

                @if ($summary)
                    <dl class="mt-6 divide-y divide-[var(--line)] border-y border-[var(--line)] text-sm sm:text-base">
                        <div class="flex justify-between py-2.5">
                            <dt class="font-bold text-[var(--ink)]/75">Name</dt>
                            <dd class="font-semibold text-[var(--ink)]">{{ $summary['full_name'] }}</dd>
                        </div>
                        <div class="flex justify-between py-2.5">
                            <dt class="font-bold text-[var(--ink)]/75">Phone</dt>
                            <dd class="font-semibold text-[var(--ink)]">{{ $summary['phone'] }}</dd>
                        </div>
                        <div class="flex justify-between py-2.5">
                            <dt class="font-bold text-[var(--ink)]/75">Class / Service</dt>
                            <dd class="font-semibold text-[var(--ink)]">{{ $summary['course_class'] }}</dd>
                        </div>
                        @if (!empty($summary['preferred_start']))
                            <div class="flex justify-between py-2.5">
                                <dt class="font-bold text-[var(--ink)]/75">Preferred start</dt>
                                <dd class="font-semibold text-[var(--ink)]">{{ $summary['preferred_start'] }}</dd>
                            </div>
                        @endif
                    </dl>
                @endif

                <div class="mt-7 flex flex-wrap gap-3">
                    <a
                        href="{{ $waUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="rounded bg-[var(--green-600)] px-6 py-3.5 text-base font-bold text-white transition hover:bg-[var(--green-900)]"
                    >
                        Continue on WhatsApp
                    </a>
                    <a
                        href="{{ route('home') }}"
                        class="rounded border-2 border-[var(--ink)] bg-white px-6 py-3 text-base font-bold text-[var(--ink)] transition hover:bg-[var(--ink)] hover:text-white"
                    >
                        Back to Home
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
