@props(['services'])
@php
    $label = 'block text-sm font-medium text-ink';
    $base =
        'mt-1 block w-full rounded-lg border bg-white px-3 py-2.5 text-base text-ink placeholder:text-gray-400 focus:border-secondary focus:ring-1 focus:ring-secondary focus:outline-none';
    $field = fn(string $name) => $base . ' ' . ($errors->has($name) ? 'border-danger' : 'border-gray-300');
    $aria = fn(string $name) => $errors->has($name) ? 'aria-invalid=true aria-describedby=' . $name . '-error' : '';
@endphp
<x-landing.section id="quote" class="bg-primary">
    <div class="grid items-center gap-10 md:grid-cols-2 md:gap-14">
        <div>
            <h2 class="text-white">Ready for a Spotless Home?</h2>
            <span class="mt-4 block h-1 w-16 rounded-full bg-accent" aria-hidden="true"></span>
            <p class="mt-4 max-w-md text-lg text-white/80">Tell us about your home and get a cleaning quote.</p>
        </div>

        @if (session('success'))
            <div class="rounded-2xl bg-white p-8 text-center shadow-lg" role="status">
                <span class="mx-auto flex size-14 items-center justify-center rounded-full bg-secondary text-white">
                    <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path class="draw-check" pathLength="1" d="M5 12l4 4 10-10" />
                    </svg>
                </span>
                <h3 class="mt-5">Request sent</h3>
                <p class="mt-2 text-ink/80">{{ session('success') }}</p>
                <x-button :href="route('home', ['new' => 1]) . '#quote'" variant="secondary" class="mt-6">Send another request</x-button>
            </div>
        @else
            <form method="POST" action="{{ route('quote-requests.store') }}" novalidate
                class="rounded-2xl bg-white p-6 shadow-lg md:p-8" aria-label="Request a quote">
                @csrf

                @if ($errors->any())
                    <p class="mb-4 rounded-lg bg-danger/10 px-4 py-3 text-sm font-medium text-danger" role="alert">
                        Please fix the highlighted fields and try again.
                    </p>
                @endif

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="name" class="{{ $label }}">Name <span class="text-danger"
                                aria-hidden="true">*</span></label>
                        <input id="name" name="name" type="text" maxlength="100" autocomplete="name" required
                            value="{{ old('name') }}" class="{{ $field('name') }}" {!! $aria('name') !!}>
                        <x-form-error name="name" />
                    </div>
                    <div>
                        <label for="email" class="{{ $label }}">Email <span class="text-danger"
                                aria-hidden="true">*</span></label>
                        <input id="email" name="email" type="email" autocomplete="email" required
                            value="{{ old('email') }}" class="{{ $field('email') }}" {!! $aria('email') !!}>
                        <x-form-error name="email" />
                    </div>
                    <div>
                        <label for="service_id" class="{{ $label }}">Service <span class="text-danger"
                                aria-hidden="true">*</span></label>
                        <select id="service_id" name="service_id" required class="{{ $field('service_id') }}"
                            {!! $aria('service_id') !!}>
                            <option value="" disabled @selected(!old('service_id'))>Select a service</option>
                            @foreach ($services as $service)
                                <option value="{{ $service->id }}" @selected((string) old('service_id') === (string) $service->id)>{{ $service->name }}
                                </option>
                            @endforeach
                        </select>
                        <x-form-error name="service_id" />
                    </div>
                    <div>
                        <label for="home_size" class="{{ $label }}">Home size <span class="text-danger"
                                aria-hidden="true">*</span></label>
                        <select id="home_size" name="home_size" required class="{{ $field('home_size') }}"
                            {!! $aria('home_size') !!}>
                            <option value="" disabled @selected(!old('home_size'))>Select size</option>
                            @foreach (\App\Models\QuoteRequest::HOME_SIZES as $value => $text)
                                <option value="{{ $value }}" @selected(old('home_size') === (string) $value)>{{ $text }}
                                </option>
                            @endforeach
                        </select>
                        <x-form-error name="home_size" />
                    </div>
                    <div class="sm:col-span-2">
                        <label for="preferred_date" class="{{ $label }}">Preferred date <span
                                class="font-normal text-ink/60">(optional)</span></label>
                        <input id="preferred_date" name="preferred_date" type="date"
                            min="{{ now()->toDateString() }}" value="{{ old('preferred_date') }}"
                            class="{{ $field('preferred_date') }}" {!! $aria('preferred_date') !!}>
                        <x-form-error name="preferred_date" />
                    </div>
                    <div class="sm:col-span-2">
                        <label for="message" class="{{ $label }}">Message <span
                                class="font-normal text-ink/60">(optional)</span></label>
                        <textarea id="message" name="message" rows="4" maxlength="1000" class="{{ $field('message') }}"
                            {!! $aria('message') !!}>{{ old('message') }}</textarea>
                        <x-form-error name="message" />
                    </div>
                </div>

                <button type="submit"
                    class="lift-btn mt-6 w-full rounded-lg bg-accent px-5 py-3 text-base font-semibold text-primary hover:brightness-95 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-secondary">
                    Request My Quote
                </button>
            </form>
        @endif
    </div>
</x-landing.section>
