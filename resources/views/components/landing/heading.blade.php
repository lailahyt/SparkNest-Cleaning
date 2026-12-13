@props(['title', 'subtitle' => null, 'align' => 'center'])
@php $center = $align === 'center'; @endphp
<div @class(['max-w-2xl', 'mx-auto text-center' => $center])>
    <h2>{{ $title }}</h2>
    <span @class([
        'mt-4 block h-1 w-16 rounded-full bg-accent',
        'mx-auto' => $center,
    ]) aria-hidden="true"></span>
    @if ($subtitle)
        <p class="mt-4 text-lg text-ink/80">{{ $subtitle }}</p>
    @endif
</div>
