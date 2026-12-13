<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuoteRequest;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class InboxController extends Controller
{
    public function index(Request $request): View
    {
        // valid() hanya mengembalikan isian yang lolos aturan. Nilai aneh di URL diabaikan, tanpa error.
        $filters = Validator::make($request->query(), [
            'q'       => ['nullable', 'string', 'max:100'],
            'status'  => ['nullable', Rule::in(array_keys(QuoteRequest::STATUSES))],
            'service' => ['nullable', 'integer'],
        ])->valid();

        $requests = QuoteRequest::query()
            ->with('service') // hindari query berulang (N+1) saat menampilkan nama layanan
            ->search($filters['q'] ?? null)
            ->when($filters['status'] ?? null, fn($query, $status) => $query->where('status', $status))
            ->when($filters['service'] ?? null, fn($query, $id) => $query->where('service_id', $id))
            ->latest()
            ->latest('id') // penentu urutan jika waktunya sama
            ->paginate(10)
            ->withQueryString(); // tautan halaman membawa pencarian dan filter

        // Diingat supaya tombol "Back" di halaman detail kembali ke daftar yang sama.
        session(['requests_list_url' => $request->fullUrl()]);

        return view('admin.requests.index', [
            'requests'   => $requests,
            'filters'    => $filters,
            'hasFilters' => filled($filters['q'] ?? null)
                || filled($filters['status'] ?? null)
                || filled($filters['service'] ?? null),
            // Semua layanan, termasuk yang nonaktif, agar permintaan lama tetap bisa difilter.
            'services'   => Service::orderBy('name')->get(),
        ]);
    }

    public function show(QuoteRequest $quoteRequest): View
    {
        return view('admin.requests.show', [
            'quoteRequest' => $quoteRequest->load('service'),
            'backUrl'      => session('requests_list_url', route('admin.requests.index')),
        ]);
    }

    public function updateStatus(Request $request, QuoteRequest $quoteRequest): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(QuoteRequest::STATUSES))],
        ]);

        $quoteRequest->update($data);

        return redirect()
            ->route('admin.requests.show', $quoteRequest)
            ->with('success', 'Status updated to "' . QuoteRequest::STATUSES[$data['status']] . '".');
    }

    public function bulkStatus(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'ids'    => ['required', 'array', 'min:1', 'max:100'],
            'ids.*'  => ['integer', 'distinct', 'exists:quote_requests,id'],
            'status' => ['required', Rule::in(array_keys(QuoteRequest::STATUSES))],
        ]);

        $count = QuoteRequest::whereIn('id', $data['ids'])->update(['status' => $data['status']]);

        // Kembali ke daftar yang sama (pencarian, filter, dan halaman tetap terjaga).
        return redirect(session('requests_list_url', route('admin.requests.index')))
            ->with('success', $count . ' ' . Str::plural('request', $count) . ' marked as "' . QuoteRequest::STATUSES[$data['status']] . '".');
    }
}
