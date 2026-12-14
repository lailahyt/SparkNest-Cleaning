@php
    $rows = [
        'Name' => $quoteRequest->name,
        'Email' => $quoteRequest->email,
        'Service' => $quoteRequest->service->name,
        'Home size' => \App\Models\QuoteRequest::HOME_SIZES[$quoteRequest->home_size] ?? $quoteRequest->home_size,
        'Preferred date' => $quoteRequest->preferred_date?->format('d M Y') ?? '—',
        'Received' => $quoteRequest->created_at->format('d M Y, H:i'),
    ];
@endphp
<!DOCTYPE html>
<html lang="en">

<body style="margin:0;padding:24px;background:#F5F1E6;font-family:Arial,Helvetica,sans-serif;color:#27231F;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
        style="max-width:560px;margin:0 auto;background:#ffffff;border-radius:12px;">
        <tr>
            <td style="background:#0B3D2E;border-radius:12px 12px 0 0;padding:20px 24px;">
                <span style="font-family:Georgia,serif;font-size:20px;font-weight:bold;color:#C9A227;">SparkNest</span>
            </td>
        </tr>
        <tr>
            <td style="padding:24px;">
                <h1 style="margin:0 0 16px;font-family:Georgia,serif;font-size:22px;color:#0B3D2E;">New quote request
                    from {{ $quoteRequest->name }}</h1>

                <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                    @foreach ($rows as $label => $value)
                        <tr>
                            <td
                                style="padding:8px 12px 8px 0;border-top:1px solid #eeeeee;font-size:13px;color:#6b6b6b;width:130px;vertical-align:top;">
                                {{ $label }}</td>
                            <td style="padding:8px 0;border-top:1px solid #eeeeee;font-size:15px;vertical-align:top;">
                                {{ $value }}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td
                            style="padding:8px 12px 8px 0;border-top:1px solid #eeeeee;font-size:13px;color:#6b6b6b;vertical-align:top;">
                            Message</td>
                        <td style="padding:8px 0;border-top:1px solid #eeeeee;font-size:15px;vertical-align:top;">
                            {!! $quoteRequest->message ? nl2br(e($quoteRequest->message)) : '—' !!}</td>
                    </tr>
                </table>

                <p style="margin:24px 0 0;">
                    <a href="{{ $detailUrl }}"
                        style="display:inline-block;background:#C9A227;color:#0B3D2E;font-weight:bold;text-decoration:none;padding:12px 20px;border-radius:8px;">View
                        request</a>
                </p>
                <p style="margin:16px 0 0;font-size:12px;color:#6b6b6b;">Concept project. Replying to this email goes to
                    the customer.</p>
            </td>
        </tr>
    </table>
</body>

</html>
