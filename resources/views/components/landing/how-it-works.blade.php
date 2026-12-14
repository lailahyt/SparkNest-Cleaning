@php
    $steps = [
        [
            'title' => 'Send your request',
            'text' => 'Fill in the short form with your home size and the service you need.',
        ],
        ['title' => 'Receive your quote', 'text' => 'We review your details and send you a clear price.'],
        ['title' => 'Enjoy a clean home', 'text' => 'Sit back while we take care of the rest.'],
    ];
@endphp
<x-landing.section id="how-it-works" class="bg-white">
    <x-landing.heading title="How It Works" subtitle="Three simple steps to a cleaner home." />

    <div class="relative mt-12" data-observe>
        {{-- Garis emas penghubung (hanya laptop), tergambar saat terlihat --}}
        <svg class="absolute left-[16.67%] top-7 hidden h-0.5 w-[66.66%] text-accent md:block" viewBox="0 0 100 1"
            preserveAspectRatio="none" aria-hidden="true">
            <line class="step-line" x1="0" y1="0.5" x2="100" y2="0.5" stroke="currentColor" stroke-width="1"
                pathLength="1" />
        </svg>

        <ol class="grid gap-10 md:grid-cols-3">
            @foreach ($steps as $i => $step)
                <li class="relative text-center">
                    <span style="--n: {{ $i }}"
                        class="step-num relative mx-auto flex size-14 items-center justify-center rounded-full bg-primary font-heading text-xl font-bold text-accent ring-8 ring-white">
                        {{ $i + 1 }}
                    </span>
                    <h3 class="mt-5">{{ $step['title'] }}</h3>
                    <p class="mx-auto mt-2 max-w-xs text-ink/80">{{ $step['text'] }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</x-landing.section>
