@extends('layouts.app', [
    'title' => 'Our Fleet — ' . $school['name'],
    'description' => 'Training vehicles at Shujaa Driving School, Thika: Isuzu FSR, Toyota Axio, Corolla, Fielder, Mazda Demio, Hiace, Noah, Mitsubishi Canter, and Hino 300.',
])

@section('content')
    <x-page-hero
        page="fleet"
        title="Our Fleet"
        subtitle="Saloon cars, minivans, mini lorries, and commercial trucks used for practical training."
    />

    <section class="bg-[var(--paper)] py-12 sm:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 gap-4 sm:gap-6 lg:grid-cols-4">
                @foreach ($fleet['grid'] as $vehicle)
                    <x-fleet-item :vehicle="$vehicle" />
                @endforeach
            </div>
        </div>
    </section>
@endsection
