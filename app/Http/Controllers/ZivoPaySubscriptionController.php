<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionInvoice;
use App\Support\BusinessContext;
use App\Support\Zivo\ZivoPayClient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ZivoPaySubscriptionController extends Controller
{
    public function stkPush(Request $request, SubscriptionInvoice $subscriptionInvoice): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403, 'No workspace selected.');
        abort_unless((int) $subscriptionInvoice->business_id === (int) $business->id, 403);

        if ($subscriptionInvoice->status === SubscriptionInvoice::STATUS_PAID || (float) $subscriptionInvoice->balance <= 0) {
            return back()->withErrors(['stk' => 'Subscription invoice is already paid.']);
        }

        if (! $subscriptionInvoice->zivo_invoice_number) {
            return back()->withErrors(['stk' => 'This invoice has not been synced with ZivoPay yet.']);
        }

        $data = $request->validate([
            'phone' => ['required', 'string', 'max:30'],
        ]);

        $phone = preg_replace('/\\s+/', '', $data['phone']);
        $amount = (float) $subscriptionInvoice->balance;

        $response = ZivoPayClient::triggerStkPush($subscriptionInvoice->zivo_invoice_number, $amount, $phone);

        if (($response['status'] ?? null) !== 'success') {
            return back()->withErrors(['stk' => $response['message'] ?? 'STK push failed.']);
        }

        return back()->with('status', 'STK push sent to ' . $phone . '. Awaiting approval.');
    }

    public function sendLink(Request $request, SubscriptionInvoice $subscriptionInvoice): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403, 'No workspace selected.');
        abort_unless((int) $subscriptionInvoice->business_id === (int) $business->id, 403);

        if ($subscriptionInvoice->status === SubscriptionInvoice::STATUS_PAID || (float) $subscriptionInvoice->balance <= 0) {
            return back()->withErrors(['stk' => 'Subscription invoice is already paid.']);
        }

        if (! $subscriptionInvoice->zivo_invoice_number) {
            return back()->withErrors(['stk' => 'This invoice has not been synced with ZivoPay yet.']);
        }

        $data = $request->validate([
            'phone' => ['required', 'string', 'max:30'],
        ]);

        $phone = preg_replace('/\\s+/', '', $data['phone']);

        $response = ZivoPayClient::sendPaymentLink($subscriptionInvoice->zivo_invoice_number, $phone);

        if (($response['status'] ?? null) !== 'success') {
            return back()->withErrors(['stk' => $response['message'] ?? 'Failed to send payment link.']);
        }

        return back()->with('status', 'Payment link sent to ' . $phone . ' on WhatsApp.');
    }
}
