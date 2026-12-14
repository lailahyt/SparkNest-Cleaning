<x-layouts.app title="Get a Cleaning Quote">
    {{-- Penanda: saat ia keluar dari layar, navbar mendapat bayangan. --}}
    <div data-nav-sentinel class="pointer-events-none absolute inset-x-0 top-0 h-6" aria-hidden="true"></div>

    <x-landing.navbar />

    <main>
        <x-landing.hero />
        <x-landing.services :services="$services" />
        <x-landing.why-us />
        <x-landing.how-it-works />
        <x-landing.quote-form :services="$services" />
        <x-landing.testimonials />
    </main>

    <x-landing.footer />
</x-layouts.app>
