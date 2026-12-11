<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuoteRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuoteCrudController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', 'all');

        $query = QuoteRequest::latest();
        if (array_key_exists($status, QuoteRequest::STATUS_LABELS)) {
            $query->where('status', $status);
        }

        $quotes = $query->paginate(12)->withQueryString();
        $statusLabels = QuoteRequest::STATUS_LABELS;

        return view('admin.quotes.index', compact('quotes', 'status', 'statusLabels'));
    }

    public function update(Request $request, QuoteRequest $quote): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:new,contacted,quoted,closed'],
        ]);

        $quote->update($validated);

        return back()->with('success', 'Đã cập nhật trạng thái yêu cầu báo giá.');
    }

    public function destroy(QuoteRequest $quote): RedirectResponse
    {
        $quote->delete();

        return back()->with('success', 'Đã xóa yêu cầu báo giá.');
    }
}