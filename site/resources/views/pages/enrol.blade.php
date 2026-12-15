@extends('layouts.app', [
    'title' => 'Enrol — ' . $school['name'],
    'description' => 'Enrol online at Shujaa Driving School, Thika. Choose Class A, B, C, D or Endorsement and our team will contact you.',
])

@section('content')
    <section class="bg-[var(--green-900)] py-12 text-white sm:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <h1 class="hero-headline-enter font-display text-5xl font-extrabold sm:text-6xl">
                Enrol at Shujaa Driving School
            </h1>
            <p class="mt-3 max-w-2xl text-base text-white/90 sm:text-lg">
                Send your details below and we will contact you by phone or WhatsApp.
            </p>
        </div>
    </section>

    <section class="bg-[var(--paper)] py-12 sm:py-16">
        <div class="mx-auto grid max-w-6xl grid-cols-1 gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
            <div class="lg:col-span-7">
                <x-enquiry-form />
            </div>

            <div class="lg:col-span-5">
                <div class="rounded border border-[var(--line)] bg-white p-6">
                    <h2 class="font-display text-3xl font-extrabold text-[var(--ink)]">
                        How to enrol
                    </h2>
                    <ol class="mt-5 space-y-4">
                        @foreach ($school['enrolment_steps'] as $step)
                            <li class="flex items-start gap-3">
                                <span class="font-display flex h-8 w-8 shrink-0 items-center justify-center rounded border-2 border-[var(--ink)] bg-[var(--paper)] text-base font-extrabold text-[var(--ink)]">
                                    {{ $step['number'] }}
                                </span>
                                <div>
                                    <p class="font-bold text-[var(--ink)]">{{ $step['title'] }}</p>
                                    <p class="mt-0.5 text-sm text-[var(--ink)]/80">{{ $step['detail'] }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </div>
    </section>
@endsection
