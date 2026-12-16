@extends('layouts.app', [
    'title' => 'Courses — ' . $school['name'],
    'description' => 'Driving and riding courses at Shujaa Driving School in Thika: Class A Motorbike, Class B Saloon car, Class C Commercial, and Class D PSV.',
])

@section('content')
    <section class="bg-[var(--green-900)] py-12 text-white sm:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <h1 class="hero-headline-enter font-display text-5xl font-extrabold sm:text-6xl">
                Driving &amp; Riding Courses
            </h1>
            <p class="mt-3 max-w-2xl text-base text-white/90 sm:text-lg">
                NTSA-approved practical and theory training in Thika. Pick a class to see full details.
            </p>
        </div>
    </section>

    <section aria-label="Course list">
        @foreach ($school['courses'] as $index => $course)
            <x-course-row
                :course="$course"
                :index="$index"
                :whatsapp-number="$school['whatsapp_number']"
            />
        @endforeach
    </section>

    {{-- "How you train" row: alt text only, no text claiming Shujaa owns them --}}
    @if (file_exists(public_path('images/training/theory-board-960.webp')) || file_exists(public_path('images/training/driving-simulator-960.webp')))
        <section class="border-t border-[var(--line)] bg-white py-12 sm:py-16">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                <h2 class="font-display text-3xl font-extrabold text-[var(--ink)] sm:text-4xl">
                    How you train
                </h2>

                <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-2">
                    @if (file_exists(public_path('images/training/theory-board-960.webp')))
                        <div class="photo-zoom overflow-hidden rounded border-2 border-[var(--ink)] bg-[var(--paper)]">
                            <img
                                src="{{ asset('images/training/theory-board-960.webp') }}"
                                srcset="{{ asset('images/training/theory-board-960.webp') }} 960w, {{ asset('images/training/theory-board-1920.webp') }} 1920w"
                                sizes="(max-width: 767px) 100vw, 50vw"
                                width="1600"
                                height="1000"
                                loading="lazy"
                                decoding="async"
                                alt="Learners practising road rules on a model town board"
                                class="aspect-[16/10] w-full object-cover"
                            >
                        </div>
                    @endif

                    @if (file_exists(public_path('images/training/driving-simulator-960.webp')))
                        <div class="photo-zoom overflow-hidden rounded border-2 border-[var(--ink)] bg-[var(--paper)]">
                            <img
                                src="{{ asset('images/training/driving-simulator-960.webp') }}"
                                srcset="{{ asset('images/training/driving-simulator-960.webp') }} 960w, {{ asset('images/training/driving-simulator-1920.webp') }} 1920w"
                                sizes="(max-width: 767px) 100vw, 50vw"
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
        </section>
    @endif
@endsection
