@php
    $endorsement = $school['endorsement'];
    $endorsementWaUrl = 'https://wa.me/' . $school['whatsapp_number'] . '?text=' . rawurlencode($endorsement['whatsapp_message']);
@endphp

@extends('layouts.app', [
    'title' => 'Endorsement Only — ' . $school['name'],
    'description' => 'Add Class B, C or D endorsement to your driving licence without practical training at Shujaa Driving School, Thika. KSh 10,000 each plus NTSA charges.',
])

@section('content')
    <section class="bg-[var(--green-900)] py-12 text-white sm:py-16">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <h1 class="hero-headline-enter font-display text-5xl font-extrabold sm:text-6xl">
                {{ $endorsement['title'] }}
            </h1>
            <p class="mt-3 max-w-2xl text-base text-white/90 sm:text-lg">
                {{ $endorsement['subtitle'] }}
            </p>
        </div>
    </section>

    <section class="bg-[var(--paper)] py-12 sm:py-16">
        <div class="mx-auto grid max-w-6xl grid-cols-1 gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
            <div class="space-y-6 lg:col-span-5">
                <div class="inline-block rounded border-2 border-[var(--ink)] bg-white px-5 py-3">
                    <p class="font-display text-3xl font-extrabold text-[var(--ink)] sm:text-4xl">
                        {{ $endorsement['price_label'] }}
                    </p>
                    <p class="text-sm font-medium text-[var(--green-900)]">
                        {{ $endorsement['classes_note'] }}
                    </p>
                </div>

                <div>
                    <h2 class="font-display text-2xl font-extrabold text-[var(--ink)]">
                        Requirements
                    </h2>
                    <ul class="mt-3 list-disc space-y-1.5 pl-5 text-base text-[var(--ink)]">
                        @foreach ($endorsement['requirements'] as $req)
                            <li>{{ $req }}</li>
                        @endforeach
                    </ul>
                </div>

                <div class="flex flex-wrap gap-3">
                    <a
                        href="{{ $endorsementWaUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center rounded bg-[var(--green-600)] px-6 py-3.5 text-base font-bold text-white transition hover:bg-[var(--green-900)]"
                    >
                        Enrol via WhatsApp
                    </a>
                    <a
                        href="{{ route('enrol') }}"
                        class="inline-flex items-center rounded border-2 border-[var(--ink)] bg-white px-6 py-3 text-base font-bold text-[var(--ink)] transition hover:bg-[var(--ink)] hover:text-white"
                    >
                        Enquire online
                    </a>
                </div>
            </div>

            <div class="space-y-8 lg:col-span-7">
                <div class="rounded border-2 border-[var(--ink)] bg-white p-5 sm:p-6">
                    <h2 class="font-display text-2xl font-extrabold text-[var(--ink)]">
                        NTSA Charges (Separate)
                    </h2>
                    <p class="mt-1 text-sm text-[var(--ink)]/75">
                        {{ $endorsement['ntsa_note'] }}
                    </p>

                    <table class="mt-4 w-full border-collapse text-left text-sm sm:text-base">
                        <thead>
                            <tr class="border-b-2 border-[var(--ink)]">
                                <th scope="col" class="py-2 pr-4 font-bold text-[var(--ink)]">NTSA Fee Item</th>
                                <th scope="col" class="py-2 text-right font-bold text-[var(--ink)]">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--line)]">
                            @foreach ($endorsement['ntsa_charges'] as $charge)
                                <tr>
                                    <td class="py-2.5 pr-4 text-[var(--ink)]">{{ $charge['item'] }}</td>
                                    <td class="py-2.5 text-right font-semibold tabular-nums text-[var(--ink)]">{{ $charge['formatted'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="border-t-2 border-[var(--ink)] font-bold">
                                <th scope="row" class="py-3 pr-4 text-[var(--ink)]">Total NTSA Charges</th>
                                <td class="py-3 text-right font-display text-2xl font-extrabold tabular-nums text-[var(--green-900)]">
                                    {{ $endorsement['ntsa_total']['formatted'] }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div>
                    <h2 class="font-display text-2xl font-extrabold text-[var(--ink)]">
                        How endorsement works
                    </h2>
                    <ol class="mt-4 space-y-3">
                        @foreach ($endorsement['steps'] as $i => $step)
                            <li class="flex items-start gap-3">
                                <span class="font-display flex h-7 w-7 shrink-0 items-center justify-center rounded border border-[var(--ink)] bg-white text-sm font-extrabold text-[var(--ink)]">
                                    {{ $i + 1 }}
                                </span>
                                <span class="pt-0.5 text-base text-[var(--ink)]">{{ $step }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </div>
    </section>
@endsection
