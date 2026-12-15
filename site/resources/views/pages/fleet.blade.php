@extends('layouts.app', [
    'title' => 'Our Fleet — ' . $school['name'],
    'description' => 'Training vehicles at Shujaa Driving School, Thika: Isuzu FSR, Toyota Axio, Corolla, Fielder, Vitz, Hiace, Noah, Mitsubishi Canter, and Hino 300.',
])

@section('content')
    <section class="bg-[var(--green-900)] py-12 text-white sm:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <h1 class="hero-headline-enter font-display text-5xl font-extrabold sm:text-6xl">
                Our Fleet
            </h1>
            <p class="mt-3 max-w-2xl text-base text-white/90 sm:text-lg">
                Saloon cars, minivans, mini lorries, and commercial trucks used for practical training.
            </p>
        </div>
    </section>

    <section class="bg-white py-12 sm:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 gap-4 sm:gap-6 lg:grid-cols-4">
                @foreach ($fleet['grid'] as $vehicle)
                    <x-fleet-item :vehicle="$vehicle" />
                @endforeach
            </div>
        </div>
    </section>
@endsection
