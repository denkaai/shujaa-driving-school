@props([
    'course',
    'whatsappNumber',
])

@php
    $waUrl = 'https://wa.me/' . $whatsappNumber . '?text=' . rawurlencode($course['whatsapp_message']);
@endphp

<article class="reveal border-t border-[var(--line)] py-8 first:border-t-0">
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start">
        {{-- Class plate + heading --}}
        <div class="flex items-start gap-4 lg:col-span-4">
            <div class="class-plate flex h-16 w-16 shrink-0 items-center justify-center text-4xl uppercase sm:h-20 sm:w-20 sm:text-5xl" aria-hidden="true">
                {{ $course['code'] }}
            </div>
            <div>
                <h3 class="font-display text-2xl font-extrabold uppercase tracking-tight text-[var(--ink)] sm:text-3xl">
                    {{ $course['name'] }}
                </h3>
                <p class="text-base font-semibold text-[var(--green-900)]">
                    {{ $course['vehicle_type'] }}
                </p>
                @if (!empty($course['location_note']))
                    <p class="mt-2 text-sm text-[var(--ink)]/80">
                        {{ $course['location_note'] }}
                    </p>
                @endif
            </div>
        </div>

        {{-- What is included & vehicles --}}
        <div class="space-y-4 lg:col-span-5">
            @if (!empty($course['includes']))
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-[var(--ink)]/65">
                        What you learn
                    </p>
                    <ul class="mt-2 space-y-1.5 text-sm text-[var(--ink)] sm:text-base">
                        @foreach ($course['includes'] as $item)
                            <li class="flex items-start gap-2">
                                <svg class="mt-1 h-4 w-4 shrink-0 text-[var(--green-600)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M20 6 9 17l-5-5" />
                                </svg>
                                <span>{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @else
                <p class="text-sm text-[var(--ink)]/80 sm:text-base">
                    Contact us for Class B saloon car fees and training schedule.
                </p>
            @endif

            @if (!empty($course['vehicles']))
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-[var(--ink)]/65">
                        Train on
                    </p>
                    <p class="mt-1 text-sm font-medium text-[var(--ink)]">
                        {{ implode(' · ', $course['vehicles']) }}
                    </p>
                </div>
            @endif
        </div>

        {{-- Price sign + WhatsApp CTA --}}
        <div class="flex flex-col items-start gap-3 sm:flex-row sm:items-center lg:col-span-3 lg:flex-col lg:items-end">
            <x-price-sign
                :price-label="$course['price_label']"
                :price-note="$course['price_note'] ?? null"
                class="w-full sm:w-auto lg:w-full lg:items-end lg:text-right"
            />
            <a
                href="{{ $waUrl }}"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex w-full items-center justify-center gap-2 rounded bg-[var(--green-600)] px-4 py-3 text-sm font-semibold text-white transition hover:bg-[var(--green-900)] sm:w-auto lg:w-full"
            >
                <span>Enrol for {{ $course['name'] }}</span>
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M5 12h14" />
                    <path d="m12 5 7 7-7 7" />
                </svg>
            </a>
        </div>
    </div>
</article>
