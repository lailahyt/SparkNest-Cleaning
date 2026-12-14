<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreQuoteRequest;
use App\Mail\NewQuoteRequestMail;
use App\Models\QuoteRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class QuoteRequestController extends Controller
{
    public function store(StoreQuoteRequest $request): RedirectResponse
    {
        // Data disimpan lebih dulu. Apa pun yang terjadi pada email, permintaan tidak hilang.
        $quoteRequest = QuoteRequest::create($request->validated());

        $this->notifyOwner($quoteRequest);

        return redirect()
            ->to(route('home') . '#quote')
            ->with('success', 'Thank you! We have received your request and will send your quote soon.');
    }

    /** Kirim email ke pemilik. Kegagalan hanya dicatat, tidak pernah sampai ke pengunjung. */
    private function notifyOwner(QuoteRequest $quoteRequest): void
    {
        $owner = config('sparknest.owner_email');

        if (! $owner) {
            Log::warning('OWNER_EMAIL is not set. No notification sent for quote request #' . $quoteRequest->id . '.');

            return;
        }

        try {
            Mail::to($owner)->send(new NewQuoteRequestMail($quoteRequest));
        } catch (Throwable $e) {
            report($e);
            Log::error('Could not send notification for quote request #' . $quoteRequest->id . ': ' . $e->getMessage());
        }
    }
}
