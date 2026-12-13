@php
    $isReplied = $quoteRequest->status === \App\Models\QuoteRequest::STATUS_REPLIED;
    $row = 'grid gap-1 py-4 sm:grid-cols-3 sm:gap-4';
    $term = 'text-sm font-medium text-ink/60';
@endphp
<x-layouts.admin :title="'Request #' . $quoteRequest->id">
    <a href="{{ $backUrl }}"
        class="inline-flex items-center gap-1 text-sm font-medium text-secondary hover:underline">
        <span aria-hidden="true">←</span> Back to requests
    </a>

    @if (session('success'))
        <p class="mt-4 rounded-lg bg-secondary/10 px-4 py-3 text-sm font-medium text-secondary" role="status">
            {{ session('success') }}</p>
    @endif

    <div class="mt-4 max-w-3xl rounded-2xl bg-white p-6 shadow-sm ring-1 ring-black/5 md:p-8">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="text-3xl">{{ $quoteRequest->name }}</h1>
                <p class="mt-1 text-sm text-ink/70">Received {{ $quoteRequest->created_at->format('d M Y, H:i') }}</p>
            </div>
            <x-status-badge :status="$quoteRequest->status" class="text-sm" />
        </div>

        <dl class="mt-6 divide-y divide-gray-100 border-t border-gray-100">
            <div class="{{ $row }}">
                <dt class="{{ $term }}">Email</dt>
                <dd class="break-words sm:col-span-2"><a href="mailto:{{ $quoteRequest->email }}"
                        class="text-secondary hover:underline">{{ $quoteRequest->email }}</a></dd>
            </div>
            <div class="{{ $row }}">
                <dt class="{{ $term }}">Service</dt>
                <dd class="sm:col-span-2">
                    {{ $quoteRequest->service->name }}
                    @unless ($quoteRequest->service->is_active)
                        <span class="text-ink/60">(inactive)</span>
                    @endunless
                </dd>
            </div>
            <div class="{{ $row }}">
                <dt class="{{ $term }}">Home size</dt>
                <dd class="sm:col-span-2">
                    {{ \App\Models\QuoteRequest::HOME_SIZES[$quoteRequest->home_size] ?? $quoteRequest->home_size }}
                </dd>
            </div>
            <div class="{{ $row }}">
                <dt class="{{ $term }}">Preferred date</dt>
                <dd class="sm:col-span-2">{{ $quoteRequest->preferred_date?->format('d M Y') ?? '—' }}</dd>
            </div>
            <div class="{{ $row }}">
                <dt class="{{ $term }}">Message</dt>
                <dd class="whitespace-pre-line break-words sm:col-span-2">{{ $quoteRequest->message ?: '—' }}</dd>
            </div>
        </dl>

        <div class="mt-6 border-t border-gray-100 pt-6">
            <form method="POST" action="{{ route('admin.requests.status', $quoteRequest) }}">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="{{ $isReplied ? 'new' : 'replied' }}">

                <button type="submit" @class([
                    'rounded-lg px-5 py-3 text-base font-semibold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-secondary',
                    'bg-accent text-primary hover:brightness-95' => !$isReplied,
                    'border border-secondary text-secondary hover:bg-secondary/5' => $isReplied,
                ])>
                    {{ $isReplied ? 'Mark as new' : 'Mark as replied' }}
                </button>
                <x-form-error name="status" />
            </form>
        </div>
    </div>
</x-layouts.admin>
