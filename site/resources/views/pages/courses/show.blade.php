@php
    $waUrl = 'https://wa.me/' . $school['whatsapp_number'] . '?text=' . rawurlencode($course['whatsapp_message']);
    $hasImage = file_exists(public_path('images/' . $course['image_slug'] . '-1920.webp'));
    $img960 = asset('images/' . $course['image_slug'] . '-960.webp');
    $img1920 = asset('images/' . $course['image_slug'] . '-1920.webp');
@endphp

@extends('layouts.app', [
    'title' => $course['name'] . ' (' . $course['vehicle_type'] . ') — ' . $school['name'],
    'description' => $course['name'] . ' ' . $course['vehicle_type'] . ' training at ' . $school['name'] . ' in Thika. ' . $course['price_label'] . '.',
])

@section('content')
    <section class="bg-[var(--green-900)] py-12 text-white sm:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-4">
                <span class="class-plate flex h-14 w-14 shrink-0 items-center justify-center text-4xl sm:h-16 sm:w-16 sm:text-5xl">
                    {{ $course['code'] }}
                </span>
                <div>
                    <h1 class="hero-headline-enter font-display text-4xl font-extrabold sm:text-6xl">
                        {{ $course['name'] }} — {{ $course['vehicle_type'] }}
                    </h1>
                    @if (!empty($course['intro']))
                        <p class="mt-2 max-w-2xl text-base text-white/90 sm:text-lg">
                            {{ $course['intro'] }}
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section class="bg-[var(--paper)] py-12 sm:py-16">
        <div class="mx-auto grid max-w-6xl grid-cols-1 gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
            <div class="lg:col-span-7">
                @if ($hasImage)
                    <div class="overflow-hidden rounded border-2 border-[var(--ink)] bg-white">
                        <img
                            src="{{ $img960 }}"
                            srcset="{{ $img960 }} 960w, {{ $img1920 }} 1920w"
                            sizes="(max-width: 1023px) 100vw, 58vw"
                            width="{{ $course['width'] }}"
                            height="{{ $course['height'] }}"
                            alt="{{ $course['image_alt'] }}"
                            class="aspect-[3/2] w-full object-cover"
                        >
                    </div>
                @else
                    <div class="flex aspect-[3/2] w-full items-center justify-center rounded border-2 border-[var(--ink)] bg-[var(--green-900)] text-white">
                        <span class="font-display text-9xl font-extrabold">{{ $course['code'] }}</span>
                    </div>
                @endif

                @if (!empty($course['includes']))
                    <div class="mt-8">
                        <h2 class="font-display text-3xl font-extrabold text-[var(--ink)]">
                            What you learn
                        </h2>
                        <ul class="mt-4 grid grid-cols-1 gap-x-6 gap-y-2 border-y border-[var(--line)] py-4 text-base sm:grid-cols-2">
                            @foreach ($course['includes'] as $item)
                                <li class="text-[var(--ink)]">{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (!empty($course['vehicles']))
                    <div class="mt-8">
                        <h2 class="font-display text-3xl font-extrabold text-[var(--ink)]">
                            Train on
                        </h2>
                        <p class="mt-2 text-base font-semibold text-[var(--green-900)]">
                            {{ implode(' · ', $course['vehicles']) }}
                        </p>
                    </div>
                @endif

                {{-- Hidden until filled in config --}}
                @if (!empty($course['minimum_age']))
                    <p class="mt-6 text-base text-[var(--ink)]">
                        <strong>Minimum age:</strong> {{ $course['minimum_age'] }}
                    </p>
                @endif

                @if (!empty($course['duration']))
                    <p class="mt-2 text-base text-[var(--ink)]">
                        <strong>Course duration:</strong> {{ $course['duration'] }}
                    </p>
                @endif

                @if (!empty($course['test_steps']))
                    <div class="mt-8">
                        <h2 class="font-display text-3xl font-extrabold text-[var(--ink)]">
                            Test steps
                        </h2>
                        <ol class="mt-3 list-decimal space-y-1.5 pl-5 text-base text-[var(--ink)]">
                            @foreach ($course['test_steps'] as $testStep)
                                <li>{{ $testStep }}</li>
                            @endforeach
                        </ol>
                    </div>
                @endif
            </div>

            <div class="space-y-6 lg:col-span-5">
                <div class="rounded border-2 border-[var(--ink)] bg-white p-6">
                    <p class="font-display text-4xl font-extrabold text-[var(--ink)] sm:text-5xl">
                        {{ $course['price_label'] }}
                    </p>
                    @if (!empty($course['price_note']))
                        <p class="mt-1 text-base font-semibold text-[var(--green-900)]">
                            {{ $course['price_note'] }}
                        </p>
                    @endif
                    @if (!empty($course['location_note']))
                        <p class="mt-3 text-sm text-[var(--ink)]/85">
                            {{ $course['location_note'] }}
                        </p>
                    @endif

                    <div class="mt-6 flex flex-col gap-3">
                        <a
                            href="{{ $waUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center justify-center rounded bg-[var(--green-600)] px-6 py-3.5 text-base font-bold text-white transition hover:bg-[var(--green-900)]"
                        >
                            Enrol via WhatsApp
                        </a>
                        <a
                            href="{{ route('enrol') }}"
                            class="inline-flex items-center justify-center rounded border-2 border-[var(--ink)] px-6 py-3 text-base font-bold text-[var(--ink)] transition hover:bg-[var(--ink)] hover:text-white"
                        >
                            Fill enquiry form
                        </a>
                    </div>
                </div>

                <div class="rounded border border-[var(--line)] bg-white p-6">
                    <h2 class="font-display text-2xl font-extrabold text-[var(--ink)]">
                        Enrolment steps
                    </h2>
                    <ol class="mt-4 space-y-3">
                        @foreach ($school['enrolment_steps'] as $step)
                            <li class="flex items-start gap-3">
                                <span class="font-display flex h-7 w-7 shrink-0 items-center justify-center rounded border border-[var(--ink)] bg-[var(--paper)] text-sm font-extrabold text-[var(--ink)]">
                                    {{ $step['number'] }}
                                </span>
                                <div>
                                    <p class="font-bold text-[var(--ink)]">{{ $step['title'] }}</p>
                                    <p class="text-sm text-[var(--ink)]/80">{{ $step['detail'] }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </div>

        {{-- Previous / Next course links --}}
        <div class="mx-auto mt-12 flex max-w-6xl items-center justify-between gap-4 border-t border-[var(--line)] px-4 pt-8 sm:px-6 lg:px-8">
            @if ($previousCourse)
                <a
                    href="{{ route('courses.show', $previousCourse['slug']) }}"
                    class="rounded border-2 border-[var(--ink)] bg-white px-5 py-2.5 text-sm font-bold text-[var(--ink)] transition hover:bg-[var(--ink)] hover:text-white"
                >
                    Previous: {{ $previousCourse['name'] }}
                </a>
            @else
                <span></span>
            @endif

            @if ($nextCourse)
                <a
                    href="{{ route('courses.show', $nextCourse['slug']) }}"
                    class="rounded border-2 border-[var(--ink)] bg-white px-5 py-2.5 text-sm font-bold text-[var(--ink)] transition hover:bg-[var(--ink)] hover:text-white"
                >
                    Next: {{ $nextCourse['name'] }}
                </a>
            @endif
        </div>
    </section>
@endsection
