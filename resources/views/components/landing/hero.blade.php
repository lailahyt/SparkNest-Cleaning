@php
    $check =
        '<svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l4 4 10-10" /></svg>';
    $badge =
        'absolute z-10 flex items-center gap-2 rounded-full bg-white px-4 py-2 text-sm font-semibold text-primary shadow-md';
    $badgeIcon = 'flex size-6 items-center justify-center rounded-full bg-secondary text-white';
    $star = 'M12 2l2.2 7.8L22 12l-7.8 2.2L12 22l-2.2-7.8L2 12l7.8-2.2z';
@endphp
<section class="relative overflow-hidden bg-neutral-cream">
    <div
        class="mx-auto grid max-w-6xl items-center gap-12 px-4 pb-14 pt-6 sm:px-6 md:grid-cols-2 md:gap-10 md:pb-24 md:pt-10">
        <div>
            <h1 class="hero-in" style="--d: 0">A Spotless Home for a Happier Tomorrow</h1>
            <p class="hero-in mt-4 max-w-md text-lg text-ink/80" style="--d: 1">Trusted residential cleaning with
                eco-friendly care and flexible scheduling. Share your home details today for a fast, no-obligation
                quote.</p>
            <div class="hero-in mt-8 flex flex-wrap gap-3" style="--d: 2">
                <x-button href="#quote">Get a Quote</x-button>
                <x-button href="#services" variant="secondary">View Services</x-button>
            </div>
        </div>

        {{-- Foto petugas (tanpa latar) berdiri di dalam lingkaran. Kepala sedikit keluar dari lingkaran. --}}
        <div class="mx-auto w-full max-w-xs pt-[18%] sm:max-w-sm md:max-w-none md:justify-self-center lg:max-w-[26rem]">
            <div class="hero-slide relative aspect-square">
                <span aria-hidden="true"
                    class="absolute left-1/2 top-1/2 size-[118%] -translate-x-1/2 -translate-y-1/2 rounded-full bg-secondary/10"></span>
                <span aria-hidden="true" class="absolute inset-0 rounded-full bg-secondary/20"></span>
                <span aria-hidden="true"
                    class="absolute -bottom-3 -right-3 size-28 rounded-full bg-gradient-to-br from-secondary to-primary md:size-36"></span>
                <span aria-hidden="true"
                    class="absolute -left-4 top-6 size-20 rounded-full border-2 border-accent md:size-24"></span>

                {{-- rounded-b-full: bagian bawah foto dipotong mengikuti lengkung lingkaran --}}
                <div class="absolute inset-x-0 bottom-0 h-[118%] overflow-hidden rounded-b-full">
                    <x-fallback-img :src="asset('images/hero.webp')" alt="A friendly cleaner holding a spray bottle" loading="eager"
                        class="mx-auto h-full w-auto max-w-none object-contain object-bottom" />
                </div>

                <div class="{{ $badge }} float left-0 top-[30%] md:-left-8">
                    <span class="{{ $badgeIcon }}">{!! $check !!}</span>
                    Free quotes
                </div>
                <div class="{{ $badge }} float bottom-[14%] right-0 md:-right-6" style="animation-delay: -2s">
                    <span class="{{ $badgeIcon }}">{!! $check !!}</span>
                    Flexible dates
                </div>

                {{-- Kilau --}}
                <svg class="twinkle absolute -top-1 right-8 z-10 size-9 text-accent" viewBox="0 0 24 24"
                    fill="currentColor" aria-hidden="true">
                    <path d="{{ $star }}" />
                </svg>
                <svg class="twinkle absolute right-0 top-16 z-10 size-5 text-accent" viewBox="0 0 24 24"
                    fill="currentColor" aria-hidden="true" style="animation-delay: -1.5s">
                    <path d="{{ $star }}" />
                </svg>
                <svg class="twinkle absolute -left-2 bottom-1/3 z-10 size-4 text-secondary" viewBox="0 0 24 24"
                    fill="currentColor" aria-hidden="true" style="animation-delay: -0.8s">
                    <path d="{{ $star }}" />
                </svg>
            </div>
        </div>
    </div>

    {{-- Gelombang berlapis ke bagian Services (putih). Lebarnya 2x layar, lalu bergeser pelan. --}}
    <div class="relative h-10 overflow-hidden md:h-16" aria-hidden="true">
        <svg class="wave-drift-reverse absolute bottom-0 left-0 h-full w-[200%] -translate-y-2 text-secondary/15"
            viewBox="0 0 2880 80" preserveAspectRatio="none">
            <path fill="currentColor" d="M0 50Q360 88 720 50T1440 50T2160 50T2880 50V80H0Z" />
        </svg>
        <svg class="wave-drift absolute bottom-0 left-0 h-full w-[200%] text-white" viewBox="0 0 2880 80"
            preserveAspectRatio="none">
            <path fill="currentColor" d="M0 40Q360 0 720 40T1440 40T2160 40T2880 40V80H0Z" />
        </svg>
    </div>
</section>
