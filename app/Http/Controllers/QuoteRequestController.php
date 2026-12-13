<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreQuoteRequest;
use App\Models\QuoteRequest;
use Illuminate\Http\RedirectResponse;

class QuoteRequestController extends Controller
{
    public function store(StoreQuoteRequest $request): RedirectResponse
    {
        QuoteRequest::create($request->validated());

        return redirect()
            ->to(route('home') . '#quote')
            ->with('success', 'Thank you! We have received your request and will send your quote soon.');
    }
}
