@props(['services'])
@php
    $cols = $services->count() === 4 ? 'lg:grid-cols-4' : 'lg:grid-cols-3';
@endphp
<x-landing.section id="services" class="bg-white">
    <x-landing.heading title="Our Services" subtitle="Choose the clean that fits your home." />

    @if ($services->isEmpty())
        <p class="mt-10 text-center text-ink/70">Our services are coming soon. Please check back shortly.</p>
    @else
        <div class="mt-10 grid gap-6 sm:grid-cols-2 {{ $cols }}">
            @foreach ($services as $service)
                <article class="reveal lift overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-black/5">
                    <x-fallback-img :src="$service->image_url" :alt="$service->name" class="aspect-[4/3] w-full object-cover" />
                    <div class="p-5">
                        <h3>{{ $service->name }}</h3>
                        <p class="mt-2 text-ink/80">{{ $service->description }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</x-landing.section>
