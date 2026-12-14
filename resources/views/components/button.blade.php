@props(['href' => '#', 'variant' => 'primary'])
@php
    $styles = [
        'primary' => 'bg-accent text-primary hover:brightness-95',
        'secondary' => 'border border-secondary text-secondary hover:bg-secondary/5',
    ][$variant];
@endphp
<a href="{{ $href }}"
    {{ $attributes->class([
        'lift-btn inline-flex items-center justify-center rounded-lg px-5 py-3 text-base font-semibold',
        'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-secondary',
        $styles,
    ]) }}>{{ $slot }}</a>
