@props(['light' => false])
<span {{ $attributes->class('inline-flex items-center gap-2') }}>
    <svg class="size-7 text-accent" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
        <path d="M12 2l2.4 7.6L22 12l-7.6 2.4L12 22l-2.4-7.6L2 12l7.6-2.4z" />
    </svg>
    <span @class([
        'font-heading text-xl font-bold',
        'text-white' => $light,
        'text-primary' => !$light,
    ])>SparkNest</span>
</span>
