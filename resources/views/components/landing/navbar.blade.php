@php
    $links = ['Services' => '#services', 'Why Us' => '#why-us', 'Reviews' => '#reviews'];
@endphp
<header class="sticky top-0 z-50 bg-neutral-cream shadow-sm">
    <nav class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6" aria-label="Main">
        <a href="{{ route('home') }}" aria-label="SparkNest Cleaning home">
            <x-landing.logo />
        </a>

        {{-- Laptop --}}
        <div class="hidden items-center gap-8 md:flex">
            @foreach ($links as $label => $href)
                <a href="{{ $href }}" class="font-medium text-secondary hover:underline">{{ $label }}</a>
            @endforeach
            <x-button href="#quote">Get a Quote</x-button>
        </div>

        {{-- Ponsel: menu dilipat --}}
        <details class="relative md:hidden" data-mobile-menu>
            <summary aria-label="Open menu"
                class="flex size-11 cursor-pointer list-none items-center justify-center rounded-lg text-primary [&::-webkit-details-marker]:hidden">
                <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" aria-hidden="true">
                    <path d="M4 7h16M4 12h16M4 17h16" />
                </svg>
            </summary>
            <div
                class="absolute right-0 top-full z-20 mt-2 w-56 rounded-2xl bg-white p-3 shadow-lg ring-1 ring-black/5">
                @foreach ($links as $label => $href)
                    <a href="{{ $href }}"
                        class="block rounded-lg px-3 py-2 font-medium text-secondary hover:bg-accent">{{ $label }}</a>
                @endforeach
                <x-button href="#quote" class="mt-2 w-full">Get a Quote</x-button>
            </div>
        </details>
    </nav>
</header>
