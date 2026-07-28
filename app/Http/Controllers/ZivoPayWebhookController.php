<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionInvoice;
use App\Support\Billing\SubscriptionPaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Scaffold for ZivoPay's "invoice paid" webhook. Disabled by default via
 * ZIVOPAY_WEBHOOK_ENABLED because the payload shape and shared-secret header
 * name have not been confirmed with Zivo yet. Payment confirmation currently
 * relies on the zivopay:poll-invoices scheduled command instead. Once Zivo
 * confirms the callback contract, flip ZIVOPAY_WEBHOOK_ENABLED=true and
 * adjust the field names below to match the real payload.
 */
class ZivoPayWebhookController extends Controller
{
    public function paymentEvent(Request $request, SubscriptionPaymentService $service): JsonResponse
    {
        if (! filter_var(env('ZIVOPAY_WEBHOOK_ENABLED', false), FILTER_VALIDATE_BOOLEAN)) {
            return response()->json(['ok' => false, 'message' => 'Webhook disabled'], 404);
        }

        $secret = env('ZIVOPAY_WEBHOOK_SECRET');
        $provided = $request->header('X-Zivopay-Secret');

        if (! $secret || ! $provided || ! hash_equals((string) $secret, (string) $provided)) {
            Log::warning('ZivoPay webhook: rejected, invalid or missing secret header.');
            return response()->json(['ok' => false, 'message' => 'Invalid signature'], 401);
        }

        $payload = $request->all();
        Log::info('ZivoPay webhook received', ['payload' => $payload]);

        $invoiceNumber = $payload['invoice_number'] ?? $payload['invoice']['invoice_number'] ?? null;
        $status = $payload['status'] ?? $payload['invoice']['status'] ?? null;
        $paidAmount = $payload['paid_amount'] ?? $payload['invoice']['paid_amount'] ?? null;
        $paymentReference = $payload['payment_id'] ?? $payload['payment']['id'] ?? $payload['reference'] ?? null;

        if (! $invoiceNumber || $status !== 'paid' || ! is_numeric($paidAmount)) {
            return response()->json(['ok' => true]);
        }

        $invoice = SubscriptionInvoice::query()
            ->withoutGlobalScopes()
            ->where('zivo_invoice_number', $invoiceNumber)
            ->first();

        if (! $invoice || $invoice->status === SubscriptionInvoice::STATUS_PAID) {
            return response()->json(['ok' => true]);
        }

        $alreadyRecorded = (float) $invoice->amount - (float) $invoice->balance;
        $delta = (float) $paidAmount - $alreadyRecorded;

        if ($delta > 0) {
            $service->recordPayment(
                invoice: $invoice,
                amount: $delta,
                reference: $paymentReference ? (string) $paymentReference : $invoiceNumber,
                method: 'ZivoPay',
                providerMeta: ['zivo_invoice_number' => $invoiceNumber, 'zivo_payment_id' => $paymentReference],
            );
        }

        return response()->json(['ok' => true]);
    }
}
