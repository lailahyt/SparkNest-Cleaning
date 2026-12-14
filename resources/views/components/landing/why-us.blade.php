@php
    $benefits = [
        ['title' => 'Clear quotes', 'text' => 'Tell us about your home and we reply with a straightforward price.'],
        ['title' => 'Flexible dates', 'text' => 'Pick a preferred date that fits your week.'],
        ['title' => 'Careful cleaning', 'text' => 'Every room gets the same attention, down to the details.'],
    ];
@endphp
<x-landing.section id="why-us" class="bg-neutral-cream">
    <div class="grid items-center gap-10 md:grid-cols-2 md:gap-14">
        <x-fallback-img :src="asset('images/room.webp')" alt="A bright, freshly cleaned living room"
            class="reveal aspect-[4/3] w-full rounded-3xl object-cover" />

        <div>
            <x-landing.heading title="Why Choose SparkNest" align="left" />
            <ul class="mt-8 space-y-6">
                @foreach ($benefits as $benefit)
                    <li class="reveal flex gap-4">
                        <span
                            class="flex size-8 shrink-0 items-center justify-center rounded-full bg-secondary text-white">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12l4 4 10-10" />
                            </svg>
                        </span>
                        <div>
                            <h3>{{ $benefit['title'] }}</h3>
                            <p class="mt-1 text-ink/80">{{ $benefit['text'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</x-landing.section>
