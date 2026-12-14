New quote request from {{ $quoteRequest->name }}

Name: {{ $quoteRequest->name }}
Email: {{ $quoteRequest->email }}
Service: {{ $quoteRequest->service->name }}
Home size: {{ \App\Models\QuoteRequest::HOME_SIZES[$quoteRequest->home_size] ?? $quoteRequest->home_size }}
Preferred date: {{ $quoteRequest->preferred_date?->format('d M Y') ?? '-' }}
Received: {{ $quoteRequest->created_at->format('d M Y, H:i') }}

Message:
{{ $quoteRequest->message ?: '-' }}

View request: {{ $detailUrl }}
