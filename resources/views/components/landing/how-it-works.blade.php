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

    <div class="relative mt-12">
        {{-- Garis emas penghubung (hanya laptop) --}}
        <div class="absolute left-[16.67%] right-[16.67%] top-7 hidden h-0.5 bg-accent md:block" aria-hidden="true"></div>

        <ol class="grid gap-10 md:grid-cols-3">
            @foreach ($steps as $i => $step)
                <li class="relative text-center">
                    <span
                        class="relative mx-auto flex size-14 items-center justify-center rounded-full bg-primary font-heading text-xl font-bold text-accent ring-8 ring-white">
                        {{ $i + 1 }}
                    </span>
                    <h3 class="mt-5">{{ $step['title'] }}</h3>
                    <p class="mx-auto mt-2 max-w-xs text-ink/80">{{ $step['text'] }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</x-landing.section>
