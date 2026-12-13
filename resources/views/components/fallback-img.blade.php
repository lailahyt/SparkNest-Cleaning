@props(['src', 'alt' => ''])
<img src="{{ $src }}" alt="{{ $alt }}"
    onerror="this.onerror=null;this.src='{{ asset('images/placeholder.svg') }}'"
    {{ $attributes->merge(['loading' => 'lazy']) }}>
