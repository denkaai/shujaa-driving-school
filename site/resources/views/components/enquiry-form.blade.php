@props([
    'variant' => 'full',
])

@php
    $endpoint = config('school.hidden.form_endpoint');
@endphp

<form
    x-data="enquiryForm('{{ $variant }}', @js($endpoint))"
    x-on:submit.prevent="submit"
    novalidate
    class="space-y-5 rounded border-2 border-[var(--ink)] bg-white p-5 sm:p-8"
>
    <div>
        <label for="full_name" class="block text-sm font-bold text-[var(--ink)]">
            Full name <span class="text-[var(--red-600)]">*</span>
        </label>
        <input
            id="full_name"
            name="full_name"
            type="text"
            x-model="full_name"
            required
            placeholder="e.g. Samuel Kamau"
            class="mt-1.5 w-full rounded border-2 bg-[var(--paper)]/40 px-4 py-3 text-base text-[var(--ink)] focus:border-[var(--green-900)]"
            :class="errors.full_name ? 'border-[var(--red-600)]' : 'border-[var(--line)]'"
        >
        <p x-show="errors.full_name" x-text="errors.full_name" class="mt-1 text-sm font-semibold text-[var(--red-600)]"></p>
    </div>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
        <div>
            <label for="phone" class="block text-sm font-bold text-[var(--ink)]">
                Phone number <span class="text-[var(--red-600)]">*</span>
            </label>
            <input
                id="phone"
                name="phone"
                type="tel"
                x-model="phone"
                required
                placeholder="07XX XXX XXX"
                class="mt-1.5 w-full rounded border-2 bg-[var(--paper)]/40 px-4 py-3 text-base text-[var(--ink)] focus:border-[var(--green-900)]"
                :class="errors.phone ? 'border-[var(--red-600)]' : 'border-[var(--line)]'"
            >
            <p x-show="errors.phone" x-text="errors.phone" class="mt-1 text-sm font-semibold text-[var(--red-600)]"></p>
        </div>

        <div>
            <label for="email" class="block text-sm font-bold text-[var(--ink)]">
                Email (optional)
            </label>
            <input
                id="email"
                name="email"
                type="email"
                x-model="email"
                placeholder="you@example.com"
                class="mt-1.5 w-full rounded border-2 bg-[var(--paper)]/40 px-4 py-3 text-base text-[var(--ink)] focus:border-[var(--green-900)]"
                :class="errors.email ? 'border-[var(--red-600)]' : 'border-[var(--line)]'"
            >
            <p x-show="errors.email" x-text="errors.email" class="mt-1 text-sm font-semibold text-[var(--red-600)]"></p>
        </div>
    </div>

    <template x-if="variant === 'full'">
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <label for="course_class" class="block text-sm font-bold text-[var(--ink)]">
                    Class / Service <span class="text-[var(--red-600)]">*</span>
                </label>
                <select
                    id="course_class"
                    name="course_class"
                    x-model="course_class"
                    class="mt-1.5 w-full rounded border-2 bg-[var(--paper)]/40 px-4 py-3 text-base text-[var(--ink)] focus:border-[var(--green-900)]"
                    :class="errors.course_class ? 'border-[var(--red-600)]' : 'border-[var(--line)]'"
                >
                    <option value="">Select a class</option>
                    @foreach (['A', 'B', 'C', 'D', 'Endorsement', 'Not sure'] as $option)
                        <option value="{{ $option }}">{{ $option }}</option>
                    @endforeach
                </select>
                <p x-show="errors.course_class" x-text="errors.course_class" class="mt-1 text-sm font-semibold text-[var(--red-600)]"></p>
            </div>

            <div>
                <label for="preferred_start" class="block text-sm font-bold text-[var(--ink)]">
                    Preferred start (optional)
                </label>
                <input
                    id="preferred_start"
                    name="preferred_start"
                    type="date"
                    x-model="preferred_start"
                    class="mt-1.5 w-full rounded border-2 border-[var(--line)] bg-[var(--paper)]/40 px-4 py-3 text-base text-[var(--ink)] focus:border-[var(--green-900)]"
                >
            </div>
        </div>
    </template>

    <div>
        <label for="message" class="block text-sm font-bold text-[var(--ink)]">
            Message (optional)
        </label>
        <textarea
            id="message"
            name="message"
            rows="3"
            x-model="message"
            placeholder="Any questions or preferred training times..."
            class="mt-1.5 w-full rounded border-2 border-[var(--line)] bg-[var(--paper)]/40 px-4 py-3 text-base text-[var(--ink)] focus:border-[var(--green-900)]"
        ></textarea>
    </div>

    <div>
        <label class="flex items-start gap-3 text-sm text-[var(--ink)]">
            <input
                type="checkbox"
                name="consent"
                x-model="consent"
                class="mt-1 h-4 w-4 shrink-0 rounded border-2 border-[var(--ink)] text-[var(--green-600)]"
            >
            <span>I agree Shujaa Driving School may contact me about my enquiry.</span>
        </label>
        <p x-show="errors.consent" x-text="errors.consent" class="mt-1 text-sm font-semibold text-[var(--red-600)]"></p>
    </div>

    <button
        type="submit"
        class="w-full rounded bg-[var(--green-600)] px-6 py-3.5 text-base font-bold text-white transition hover:bg-[var(--green-900)] sm:w-auto"
    >
        Continue on WhatsApp
    </button>

    <p x-show="sent" x-cloak class="text-sm font-semibold text-[var(--green-900)]">
        WhatsApp should open with your enquiry. If it does not, <a :href="whatsappUrl()" target="_blank" rel="noopener noreferrer" class="underline">tap here</a>.
    </p>
</form>
