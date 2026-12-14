@props(['light' => false])
<span {{ $attributes->class('inline-flex items-center gap-2') }}>
    <svg class="size-11 text-accent shrink-0" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg"
        aria-hidden="true">
        <!-- Kilau / Sparkle -->
        <path d="M23.5 3.5L24.5 6.8L27.8 7.8L24.5 8.8L23.5 12.1L22.5 8.8L19.2 7.8L22.5 6.8L23.5 3.5Z"
            fill="currentColor" />
        <path d="M29.5 11.5L30.1 13.4L32 14L30.1 14.6L29.5 16.5L28.9 14.6L27 14L28.9 13.4L29.5 11.5Z"
            fill="currentColor" />
        <path d="M18.5 11L19 12.5L20.5 13L19 13.5L18.5 15L18 13.5L16.5 13L18 12.5L18.5 11Z" fill="currentColor" />

        <!-- Siluet Rumah -->
        <path d="M9 17.5L17.5 10.5L22.5 14.6V19.5H19.5V16.5H15.5V19.5H9V17.5Z" fill="currentColor" />

        <!-- Sapu -->
        <path d="M24.2 11.8L26.1 13.1L20.6 20.8L18.7 19.5L24.2 11.8Z" fill="currentColor" />
        <path
            d="M18.2 19.2L21.3 21.4L19.9 23.6C19.5 24.2 18.8 24.4 18.1 24.1L15.1 22.8C14.5 22.5 14.3 21.8 14.7 21.2L16.1 19.2H18.2Z"
            fill="currentColor" />
        <path d="M16.5 22.8L16.9 24.4M18.1 23.4L18.3 24.8M19.4 23.2L20.1 24.4" stroke="currentColor" stroke-width="1.3"
            stroke-linecap="round" />

        <!-- Lengkung / Sarang (Nest) -->
        <path d="M5.5 18.5C5.5 13.2 9.4 9 14.5 8.5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" />
        <path d="M7.5 23.5C11.5 26.8 20.5 27.2 28.5 23.2" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" />
        <path d="M9.5 26.2C14.2 28.8 21.8 28.8 26.5 26" stroke="currentColor" stroke-width="1.8"
            stroke-linecap="round" />
        <path d="M12.5 28.8C16.2 30.2 20.8 30.2 24.2 28.6" stroke="currentColor" stroke-width="1.6"
            stroke-linecap="round" />
        <path d="M11 24.8C15.5 22.2 21.5 22.2 26 24.8" stroke="currentColor" stroke-width="1.4"
            stroke-linecap="round" />
    </svg>
    <span @class([
        'font-heading text-xl font-bold',
        'text-white' => $light,
        'text-primary' => !$light,
    ])>SparkNest</span>
</span>
