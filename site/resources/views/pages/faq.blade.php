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

    <section class="bg-white py-12 sm:py-16">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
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
    </section>
@endsection
