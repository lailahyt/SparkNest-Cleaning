<x-layouts.app title="Get a Cleaning Quote">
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
