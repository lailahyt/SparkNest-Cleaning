@php
    $reviews = [
        [
            'initials' => 'SM',
            'name' => 'Sarah M.',
            'service' => 'Standard Cleaning',
            'text' => 'Requesting a quote was quick and easy, and my apartment has never looked this fresh.',
        ],
        [
            'initials' => 'DR',
            'name' => 'Daniel R.',
            'service' => 'Deep Cleaning',
            'text' => 'The kitchen looked brand new after the deep clean. Careful, friendly and on time.',
        ],
        [
            'initials' => 'MT',
            'name' => 'Maya T.',
            'service' => 'Move-In/Move-Out Cleaning',
            'text' => 'Moving out was stressful, but the team left the place spotless.',
        ],
    ];
@endphp
<x-landing.section id="reviews" class="bg-neutral-cream">
    <p class="text-center text-sm font-medium text-ink/70">Sample reviews (concept project)</p>
    <div class="mt-2">
        <x-landing.heading title="What Our Customers Say" />
    </div>

    <div class="mt-10 grid gap-6 md:grid-cols-3">
        @foreach ($reviews as $review)
            <figure class="reveal lift flex flex-col rounded-2xl bg-white p-6 shadow-sm ring-1 ring-black/5">
                <div class="flex gap-1" role="img" aria-label="5 out of 5 stars">
                    @for ($i = 0; $i < 5; $i++)
                        <svg class="size-5 text-accent" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path
                                d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01z" />
                        </svg>
                    @endfor
                </div>
                <blockquote class="mt-4 flex-1 text-ink/90">“{{ $review['text'] }}”</blockquote>
                <figcaption class="mt-6 flex items-center gap-3">
                    <span
                        class="flex size-10 items-center justify-center rounded-full bg-primary text-sm font-semibold text-accent">{{ $review['initials'] }}</span>
                    <span>
                        <span class="block font-semibold text-primary">{{ $review['name'] }}</span>
                        <span class="block text-sm text-ink/70">{{ $review['service'] }}</span>
                    </span>
                </figcaption>
            </figure>
        @endforeach
    </div>
</x-landing.section>
