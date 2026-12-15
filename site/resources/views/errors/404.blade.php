@php
    $school = config('school');
@endphp

@extends('layouts.app', [
    'title' => 'Page not found — ' . $school['name'],
    'description' => 'The page you requested could not be found.',
])

@section('content')
    <section class="bg-[var(--paper)] py-20 sm:py-28">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <p class="font-display text-7xl font-extrabold text-[var(--red-600)] sm:text-8xl">404</p>
            <h1 class="font-display mt-2 text-4xl font-extrabold text-[var(--ink)] sm:text-5xl">
                Wrong turn — page not found.
            </h1>
            <p class="mt-3 text-base text-[var(--ink)]/85 sm:text-lg">
                The page you are looking for does not exist or may have moved.
            </p>
            <div class="mt-7 flex flex-wrap gap-3">
                <a
                    href="{{ route('home') }}"
                    class="rounded bg-[var(--green-600)] px-6 py-3.5 text-base font-bold text-white transition hover:bg-[var(--green-900)]"
                >
                    Back to Home
                </a>
                <a
                    href="{{ route('courses.index') }}"
                    class="rounded border-2 border-[var(--ink)] bg-white px-6 py-3 text-base font-bold text-[var(--ink)] transition hover:bg-[var(--ink)] hover:text-white"
                >
                    View Courses
                </a>
            </div>
        </div>
    </section>
@endsection
