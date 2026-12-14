<?php

namespace App\Mail;

use App\Models\QuoteRequest;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class NewQuoteRequestMail extends Mailable
{
    public function __construct(public QuoteRequest $quoteRequest)
    {
        $this->quoteRequest->loadMissing('service');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New quote request from ' . $this->quoteRequest->name,
            // "Reply" di aplikasi email pemilik langsung menuju calon pelanggan.
            replyTo: [new Address($this->quoteRequest->email, $this->quoteRequest->name)],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.new-quote-request',
            text: 'emails.new-quote-request-text',
            with: ['detailUrl' => route('admin.requests.show', $this->quoteRequest)],
        );
    }
}
