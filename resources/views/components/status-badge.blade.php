@props(['status'])
@php $isReplied = $status === \App\Models\QuoteRequest::STATUS_REPLIED; @endphp
<span
    {{ $attributes->class([
        'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold',
        'bg-secondary text-white' => $isReplied,
        'bg-accent text-primary' => !$isReplied,
    ]) }}>{{ \App\Models\QuoteRequest::STATUSES[$status] ?? ucfirst($status) }}</span>
