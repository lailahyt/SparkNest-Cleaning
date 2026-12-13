@props(['services'])
@php
    $label = 'block text-sm font-medium text-ink';
    $field =
        'mt-1 block w-full rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-base text-ink placeholder:text-gray-400 focus:border-secondary focus:ring-1 focus:ring-secondary focus:outline-none';
@endphp
<x-landing.section id="quote" class="bg-primary">
    <div class="grid items-center gap-10 md:grid-cols-2 md:gap-14">
        <div>
            <h2 class="text-white">Ready for a Spotless Home?</h2>
            <span class="mt-4 block h-1 w-16 rounded-full bg-accent" aria-hidden="true"></span>
            <p class="mt-4 max-w-md text-lg text-white/80">Tell us about your home and get a cleaning quote.</p>
        </div>

        {{-- Tampilan saja: belum ada action, tombol bertipe "button". Dihubungkan di langkah berikutnya. --}}
        <form class="rounded-2xl bg-white p-6 shadow-lg md:p-8" aria-label="Request a quote">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="name" class="{{ $label }}">Name <span class="text-danger"
                            aria-hidden="true">*</span></label>
                    <input id="name" name="name" type="text" maxlength="100" autocomplete="name" required
                        class="{{ $field }}">
                </div>
                <div>
                    <label for="email" class="{{ $label }}">Email <span class="text-danger"
                            aria-hidden="true">*</span></label>
                    <input id="email" name="email" type="email" autocomplete="email" required
                        class="{{ $field }}">
                </div>
                <div>
                    <label for="service_id" class="{{ $label }}">Service <span class="text-danger"
                            aria-hidden="true">*</span></label>
                    <select id="service_id" name="service_id" required class="{{ $field }}">
                        <option value="" selected disabled>Select a service</option>
                        @foreach ($services as $service)
                            <option value="{{ $service->id }}">{{ $service->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="home_size" class="{{ $label }}">Home size <span class="text-danger"
                            aria-hidden="true">*</span></label>
                    <select id="home_size" name="home_size" required class="{{ $field }}">
                        <option value="" selected disabled>Select size</option>
                        @foreach (\App\Models\QuoteRequest::HOME_SIZES as $value => $text)
                            <option value="{{ $value }}">{{ $text }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label for="preferred_date" class="{{ $label }}">Preferred date <span
                            class="font-normal text-ink/60">(optional)</span></label>
                    <input id="preferred_date" name="preferred_date" type="date" min="{{ now()->toDateString() }}"
                        class="{{ $field }}">
                </div>
                <div class="sm:col-span-2">
                    <label for="message" class="{{ $label }}">Message <span
                            class="font-normal text-ink/60">(optional)</span></label>
                    <textarea id="message" name="message" rows="4" maxlength="1000" class="{{ $field }}"></textarea>
                </div>
            </div>

            <button type="button"
                class="mt-6 w-full rounded-lg bg-accent px-5 py-3 text-base font-semibold text-primary hover:brightness-95 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-secondary">
                Request My Quote
            </button>
        </form>
    </div>
</x-landing.section>
