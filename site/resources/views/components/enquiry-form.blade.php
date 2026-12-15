@props([
    'action' => route('enrol.submit'),
    'short' => false,
])

<form method="POST" action="{{ $action }}" novalidate class="space-y-5 rounded border-2 border-[var(--ink)] bg-white p-5 sm:p-8">
    @csrf
    @if ($short)
        <input type="hidden" name="short_form" value="1">
    @endif

    {{-- Honeypot & minimum-time protection --}}
    <div aria-hidden="true" class="hidden">
        <label for="website">Website</label>
        <input id="website" name="website" type="text" tabindex="-1" autocomplete="off" value="">
    </div>
    <input type="hidden" name="_form_started_at" value="{{ time() }}">

    @if ($errors->has('form'))
        <div role="alert" class="rounded border border-[var(--red-600)] bg-[var(--red-600)]/10 px-4 py-3 text-sm font-semibold text-[var(--red-600)]">
            {{ $errors->first('form') }}
        </div>
    @endif

    <div>
        <label for="full_name" class="block text-sm font-bold text-[var(--ink)]">
            Full name <span class="text-[var(--red-600)]">*</span>
        </label>
        <input
            id="full_name"
            name="full_name"
            type="text"
            required
            value="{{ old('full_name') }}"
            placeholder="e.g. Samuel Kamau"
            class="mt-1.5 w-full rounded border-2 {{ $errors->has('full_name') ? 'border-[var(--red-600)]' : 'border-[var(--line)]' }} bg-[var(--paper)]/40 px-4 py-3 text-base text-[var(--ink)] focus:border-[var(--green-900)]"
        >
        @error('full_name')
            <p class="mt-1 text-sm font-semibold text-[var(--red-600)]">{{ $message }}</p>
        @enderror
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
                required
                value="{{ old('phone') }}"
                placeholder="07XX XXX XXX"
                class="mt-1.5 w-full rounded border-2 {{ $errors->has('phone') ? 'border-[var(--red-600)]' : 'border-[var(--line)]' }} bg-[var(--paper)]/40 px-4 py-3 text-base text-[var(--ink)] focus:border-[var(--green-900)]"
            >
            @error('phone')
                <p class="mt-1 text-sm font-semibold text-[var(--red-600)]">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-bold text-[var(--ink)]">
                Email (optional)
            </label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                placeholder="you@example.com"
                class="mt-1.5 w-full rounded border-2 {{ $errors->has('email') ? 'border-[var(--red-600)]' : 'border-[var(--line)]' }} bg-[var(--paper)]/40 px-4 py-3 text-base text-[var(--ink)] focus:border-[var(--green-900)]"
            >
            @error('email')
                <p class="mt-1 text-sm font-semibold text-[var(--red-600)]">{{ $message }}</p>
            @enderror
        </div>
    </div>

    @if (! $short)
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <label for="course_class" class="block text-sm font-bold text-[var(--ink)]">
                    Class / Service <span class="text-[var(--red-600)]">*</span>
                </label>
                <select
                    id="course_class"
                    name="course_class"
                    required
                    class="mt-1.5 w-full rounded border-2 {{ $errors->has('course_class') ? 'border-[var(--red-600)]' : 'border-[var(--line)]' }} bg-[var(--paper)]/40 px-4 py-3 text-base text-[var(--ink)] focus:border-[var(--green-900)]"
                >
                    <option value="">Select a class</option>
                    @foreach (['Class A', 'Class B', 'Class C', 'Class D', 'Endorsement', 'Not sure'] as $option)
                        <option value="{{ $option }}" @selected(old('course_class') === $option)>{{ $option }}</option>
                    @endforeach
                </select>
                @error('course_class')
                    <p class="mt-1 text-sm font-semibold text-[var(--red-600)]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="preferred_start" class="block text-sm font-bold text-[var(--ink)]">
                    Preferred start (optional)
                </label>
                <input
                    id="preferred_start"
                    name="preferred_start"
                    type="date"
                    value="{{ old('preferred_start') }}"
                    class="mt-1.5 w-full rounded border-2 {{ $errors->has('preferred_start') ? 'border-[var(--red-600)]' : 'border-[var(--line)]' }} bg-[var(--paper)]/40 px-4 py-3 text-base text-[var(--ink)] focus:border-[var(--green-900)]"
                >
                @error('preferred_start')
                    <p class="mt-1 text-sm font-semibold text-[var(--red-600)]">{{ $message }}</p>
                @enderror
            </div>
        </div>
    @endif

    <div>
        <label for="message" class="block text-sm font-bold text-[var(--ink)]">
            Message (optional)
        </label>
        <textarea
            id="message"
            name="message"
            rows="3"
            placeholder="Any questions or preferred training times..."
            class="mt-1.5 w-full rounded border-2 {{ $errors->has('message') ? 'border-[var(--red-600)]' : 'border-[var(--line)]' }} bg-[var(--paper)]/40 px-4 py-3 text-base text-[var(--ink)] focus:border-[var(--green-900)]"
        >{{ old('message') }}</textarea>
        @error('message')
            <p class="mt-1 text-sm font-semibold text-[var(--red-600)]">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="flex items-start gap-3 text-sm text-[var(--ink)]">
            <input
                type="checkbox"
                name="consent"
                value="1"
                @checked(old('consent'))
                required
                class="mt-1 h-4 w-4 shrink-0 rounded border-2 border-[var(--ink)] text-[var(--green-600)]"
            >
            <span>I agree Shujaa Driving School may contact me about my enquiry.</span>
        </label>
        @error('consent')
            <p class="mt-1 text-sm font-semibold text-[var(--red-600)]">{{ $message }}</p>
        @enderror
    </div>

    <button
        type="submit"
        class="w-full rounded bg-[var(--green-600)] px-6 py-3.5 text-base font-bold text-white transition hover:bg-[var(--green-900)] sm:w-auto"
    >
        Submit enquiry
    </button>
</form>
