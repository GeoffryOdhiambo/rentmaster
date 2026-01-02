<?php

namespace App\Support\Mpesa;

use App\Models\Invoice;
use App\Models\MpesaTransaction;
use App\Models\Payment;
use App\Models\SubscriptionInvoice;
use App\Support\SafaricomDaraja;
use App\Support\Billing\SubscriptionPaymentService;
use Illuminate\Support\Facades\DB;

class MpesaStkQueryService
{
    public function queryAndSettle(MpesaTransaction $transaction): array
    {
        if (! $transaction->checkout_request_id) {
            return ['status' => 'error', 'message' => 'Missing CheckoutRequestID.'];
        }

        $business = $transaction->business;
        if (! $business) {
            return ['status' => 'error', 'message' => 'Transaction is missing business_id.'];
        }

        $response = SafaricomDaraja::validateStkTransaction($transaction->checkout_request_id, $business->mpesaConfig());
        $this->appendQueryMeta($transaction, $response);

        if (($response['status'] ?? null) !== 'success') {
            $transaction->update([
                'status' => MpesaTransaction::STATUS_FAILED,
            ]);

            return $response;
        }

        $transaction->update([
            'status' => MpesaTransaction::STATUS_COMPLETED,
        ]);

        if ($transaction->payment_id || $transaction->subscription_payment_id) {
            return $response;
        }

        $context = $transaction->meta ?? [];
        $subscriptionInvoiceId = $context['subscription_invoice_id'] ?? null;

        if ($subscriptionInvoiceId) {
            $this->settleSubscriptionInvoice($transaction, $subscriptionInvoiceId);
            return $response;
        }

        $invoiceId = $context['invoice_id'] ?? null;
        $residentId = $context['resident_id'] ?? null;
        $serviceChargeId = $context['service_charge_id'] ?? null;

        if ($invoiceId && $residentId && $serviceChargeId) {
            $this->settleInvoice($transaction, $invoiceId, $residentId, $serviceChargeId);
        }

        return $response;
    }

    protected function appendQueryMeta(MpesaTransaction $transaction, array $response): void
    {
        $meta = $transaction->meta ?? [];
        $entries = $meta['stk_queries'] ?? [];

        if (! is_array($entries)) {
            $entries = [];
        }

        $entries[] = [
            'at' => now()->toISOString(),
            'response' => $response,
        ];

        $meta['stk_queries'] = array_slice($entries, -10);

        $transaction->update([
            'meta' => $meta,
        ]);
    }

    protected function settleInvoice(MpesaTransaction $transaction, int $invoiceId, int $residentId, int $serviceChargeId): void
    {
        $businessId = (int) $transaction->business_id;

        DB::transaction(function () use ($transaction, $businessId, $invoiceId, $residentId, $serviceChargeId): void {
            $invoice = Invoice::query()
                ->withoutGlobalScopes()
                ->where('business_id', $businessId)
                ->find($invoiceId);

            if (! $invoice || (string) $invoice->status === 'closed' || (float) $invoice->balance <= 0) {
                $invoice = Invoice::query()
                    ->withoutGlobalScopes()
                    ->where('business_id', $businessId)
                    ->where('resident_id', $residentId)
                    ->where('service_charge_id', $serviceChargeId)
                    ->where('status', 'pending')
                    ->where('balance', '>', 0)
                    ->orderBy('due_date')
                    ->orderBy('issue_date')
                    ->first();
            }

            if (! $invoice) {
                return;
            }

            $payment = Payment::create([
                'business_id' => $businessId,
                'resident_id' => $residentId,
                'service_charge_id' => $serviceChargeId,
                'amount' => (float) $transaction->amount,
                'paid_on' => now()->toDateString(),
                'reference' => $transaction->trans_id,
                'method' => 'M-Pesa STK (query)',
                'notes' => $transaction->phone ? ('STK query settlement from ' . $transaction->phone) : 'STK query settlement',
                'invoice_id' => $invoice->id,
                'mpesa_transaction_id' => $transaction->id,
            ]);

            $transaction->update(['payment_id' => $payment->id]);

                $paid = Payment::query()
                    ->withoutGlobalScopes()
                    ->where('business_id', $businessId)
                    ->where('invoice_id', $invoice->id)
                    ->sum('amount');

                $newBalance = max(0, (float) $invoice->total - (float) $paid);

                $invoice->update([
                    'balance' => $newBalance,
                    'status' => $newBalance <= 0 ? 'closed' : 'pending',
                ]);
            });
    }

    protected function settleSubscriptionInvoice(MpesaTransaction $transaction, int $subscriptionInvoiceId): void
    {
        $businessId = (int) $transaction->business_id;

        $invoice = SubscriptionInvoice::query()
            ->withoutGlobalScopes()
            ->where('business_id', $businessId)
            ->find($subscriptionInvoiceId);

        if (! $invoice) {
            return;
        }

        app(SubscriptionPaymentService::class)->recordPayment(
            invoice: $invoice,
            amount: (float) $transaction->amount,
            reference: $transaction->trans_id,
            method: 'M-Pesa STK (query)',
            paidOn: now(),
            mpesaTransaction: $transaction,
        );
    }
}
