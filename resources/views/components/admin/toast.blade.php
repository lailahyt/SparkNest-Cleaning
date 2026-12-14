@props(['message', 'type' => 'success'])
@php
    $error = $type === 'error';
    $iconClass = 'size-5 shrink-0 ' . ($error ? 'text-white' : 'text-accent');
@endphp
<div data-toast role="{{ $error ? 'alert' : 'status' }}" @class([
    'toast pointer-events-auto flex w-full max-w-sm items-center gap-3 rounded-xl py-1 pl-4 pr-1 text-sm font-medium text-white shadow-lg ring-1 ring-black/10',
    'bg-danger' => $error,
    'bg-primary' => !$error,
])>
    <x-admin.icon :name="$error ? 'alert' : 'check'" :class="$iconClass" />
    <p class="flex-1 py-2">{{ $message }}</p>
    <button type="button" data-toast-close aria-label="Dismiss notification"
        class="inline-flex size-11 shrink-0 items-center justify-center rounded-lg text-white/70 transition-colors duration-200 hover:text-white">
        <x-admin.icon name="close" class="size-5" />
    </button>
</div>
