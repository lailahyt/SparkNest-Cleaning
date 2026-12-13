@props(['id' => null])
<section @if ($id) id="{{ $id }}" @endif {{ $attributes->class(['py-12 md:py-20']) }}>
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
        {{ $slot }}
    </div>
</section>
