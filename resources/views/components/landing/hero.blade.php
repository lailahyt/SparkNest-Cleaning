<section class="bg-neutral-cream">
    <div
        class="mx-auto grid max-w-6xl items-center gap-10 px-4 pb-12 pt-8 sm:px-6 md:grid-cols-2 md:gap-12 md:pb-20 md:pt-12">
        <div>
            <h1>A Spotless Home for a Happier Tomorrow</h1>
            <p class="mt-4 max-w-md text-lg text-ink/80">Tell us about your home and get a cleaning quote.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <x-button href="#quote">Get a Quote</x-button>
                <x-button href="#services" variant="secondary">View Services</x-button>
            </div>
        </div>

        <div class="relative mx-auto w-full max-w-md md:max-w-none">
            <x-fallback-img :src="asset('images/hero.webp')" alt="A friendly cleaner holding a spray bottle" loading="eager"
                class="aspect-square w-full rounded-3xl object-cover" />

            <div
                class="absolute left-3 top-6 flex items-center gap-2 rounded-full bg-white px-4 py-2 text-sm font-semibold text-primary shadow-md md:-left-6">
                <span class="flex size-6 items-center justify-center rounded-full bg-secondary text-white">
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12l4 4 10-10" />
                    </svg>
                </span>
                Free quotes
            </div>
            <div
                class="absolute bottom-6 right-3 flex items-center gap-2 rounded-full bg-white px-4 py-2 text-sm font-semibold text-primary shadow-md md:-right-4">
                <span class="flex size-6 items-center justify-center rounded-full bg-secondary text-white">
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M5 12l4 4 10-10" />
                    </svg>
                </span>
                Flexible dates
            </div>
        </div>
    </div>

    {{-- Gelombang ke bagian Services (latar putih) --}}
    <svg class="block h-10 w-full text-white md:h-16" viewBox="0 0 1440 80" preserveAspectRatio="none"
        aria-hidden="true">
        <path fill="currentColor" d="M0 40C240 80 480 0 720 30S1200 70 1440 20V80H0Z" />
    </svg>
</section>
