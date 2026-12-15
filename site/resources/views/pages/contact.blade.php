@extends('layouts.app', [
    'title' => 'Contact — ' . $school['name'],
    'description' => 'Contact Shujaa Driving School in Thika (Muguga). Call or WhatsApp ' . $school['phone_display'] . ', email ' . $school['email'] . ', or send an enquiry.',
    'includeJsonLd' => true,
])

@section('content')
    <section class="bg-[var(--green-900)] py-12 text-white sm:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <h1 class="hero-headline-enter font-display text-5xl font-extrabold sm:text-6xl">
                Contact us
            </h1>
            <p class="mt-3 max-w-2xl text-base text-white/90 sm:text-lg">
                Visit our Thika (Muguga) office, call us, or send an enquiry below.
            </p>
        </div>
    </section>

    <section class="bg-[var(--paper)] py-12 sm:py-16">
        <div class="mx-auto grid max-w-6xl grid-cols-1 gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
            <div class="lg:col-span-7">
                <x-enquiry-form />
            </div>

            <div class="space-y-6 lg:col-span-5">
                <div class="rounded border-2 border-[var(--ink)] bg-white p-6 space-y-5">
                    <h2 class="font-display text-3xl font-extrabold text-[var(--ink)]">
                        Office details
                    </h2>

                    <div>
                        <h3 class="text-sm font-bold text-[var(--green-900)]">Address</h3>
                        <p class="mt-1 text-base font-semibold text-[var(--ink)]">{{ $school['address']['locality'] }}</p>
                        <p class="text-sm text-[var(--ink)]/85">{{ $school['address']['po_box'] }}</p>
                        <p class="mt-2 text-sm text-[var(--ink)]/80">{{ $school['address']['class_a_location'] }}</p>
                    </div>

                    <div>
                        <h3 class="text-sm font-bold text-[var(--green-900)]">Opening hours</h3>
                        <p class="mt-1 text-base font-semibold text-[var(--ink)]">{{ $school['hours'] }}</p>
                    </div>

                    <div>
                        <h3 class="text-sm font-bold text-[var(--green-900)]">Phone &amp; WhatsApp</h3>
                        <p class="mt-1 text-base">
                            <a href="{{ $school['phone_href'] }}" class="font-bold text-[var(--ink)] underline-offset-2 hover:underline">
                                {{ $school['phone_display'] }}
                            </a>
                        </p>
                    </div>

                    <div>
                        <h3 class="text-sm font-bold text-[var(--green-900)]">Email</h3>
                        <p class="mt-1 text-base">
                            <a href="mailto:{{ $school['email'] }}" class="font-bold text-[var(--ink)] underline-offset-2 hover:underline">
                                {{ $school['email'] }}
                            </a>
                        </p>
                    </div>

                    <a
                        href="{{ $school['address']['maps_url'] }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center rounded border-2 border-[var(--ink)] bg-[var(--paper)] px-5 py-2.5 text-sm font-bold text-[var(--ink)] transition hover:bg-[var(--ink)] hover:text-white"
                    >
                        Get directions on Google Maps
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
