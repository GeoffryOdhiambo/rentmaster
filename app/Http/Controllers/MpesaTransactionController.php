<?php

namespace App\Http\Controllers;

use App\Models\MpesaTransaction;
use App\Support\BusinessContext;
use App\Support\Mpesa\MpesaStkQueryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MpesaTransactionController extends Controller
{
    public function index(Request $request): View
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403, 'No workspace selected.');

        $status = $request->query('status');

        $transactions = MpesaTransaction::query()
            ->with(['payment', 'subscriptionPayment'])
            ->where('business_id', $business->id)
            ->when(is_string($status) && $status !== '', fn ($q) => $q->where('status', $status))
            ->orderByDesc('created_at')
            ->limit(250)
            ->get();

        return view('mpesa.transactions.index', [
            'transactions' => $transactions,
            'status' => $status,
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function show(Request $request, MpesaTransaction $transaction): View
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403, 'No workspace selected.');
        abort_unless((int) $transaction->business_id === (int) $business->id, 403);

        $transaction->loadMissing(['payment', 'subscriptionPayment']);

        return view('mpesa.transactions.show', [
            'transaction' => $transaction,
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function query(Request $request, MpesaTransaction $transaction, MpesaStkQueryService $service): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403, 'No workspace selected.');
        abort_unless((int) $transaction->business_id === (int) $business->id, 403);

        if (! $transaction->checkout_request_id) {
            return back()->withErrors(['stk' => 'This transaction has no CheckoutRequestID to query.']);
        }

        if ($transaction->status !== MpesaTransaction::STATUS_PENDING) {
            return back()->withErrors(['stk' => 'Only pending transactions can be queried.']);
        }

        $response = $service->queryAndSettle($transaction->fresh());

        if (($response['status'] ?? null) === 'success') {
            return back()->with('status', 'STK query completed and updated.');
        }

        return back()->withErrors(['stk' => $response['message'] ?? 'STK query failed.']);
    }
}
