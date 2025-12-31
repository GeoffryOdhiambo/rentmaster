<?php

namespace App\Support\Billing;

use App\Models\Business;
use App\Models\MpesaTransaction;
use App\Models\SubscriptionInvoice;
use App\Models\SubscriptionPayment;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class SubscriptionPaymentService
{
    public function recordPayment(
        SubscriptionInvoice $invoice,
        float $amount,
        ?string $reference,
        ?string $method,
        ?Carbon $paidOn = null,
        ?MpesaTransaction $mpesaTransaction = null,
    ): SubscriptionPayment {
        $paidOn = $paidOn ?: now();

        return DB::transaction(function () use ($invoice, $amount, $reference, $method, $paidOn, $mpesaTransaction) {
            $payment = SubscriptionPayment::create([
                'business_id' => $invoice->business_id,
                'subscription_invoice_id' => $invoice->id,
                'amount' => $amount,
                'paid_on' => $paidOn->toDateString(),
                'reference' => $reference,
                'method' => $method,
                'notes' => $mpesaTransaction ? 'M-Pesa settlement' : null,
                'meta' => $mpesaTransaction ? ['mpesa_transaction_id' => $mpesaTransaction->id] : null,
            ]);

            if ($mpesaTransaction) {
                $mpesaTransaction->update([
                    'subscription_payment_id' => $payment->id,
                    'status' => MpesaTransaction::STATUS_COMPLETED,
                ]);
            }

            $paid = SubscriptionPayment::query()
                ->withoutGlobalScopes()
                ->where('business_id', $invoice->business_id)
                ->where('subscription_invoice_id', $invoice->id)
                ->sum('amount');

            $newBalance = max(0, (float) $invoice->amount - (float) $paid);

            $updates = [
                'balance' => $newBalance,
                'status' => $newBalance <= 0 ? SubscriptionInvoice::STATUS_PAID : SubscriptionInvoice::STATUS_ISSUED,
            ];

            if ($newBalance <= 0 && ! $invoice->paid_on) {
                $updates['paid_on'] = $paidOn->toDateString();
            }

            $invoice->update($updates);

            if ($newBalance <= 0) {
                $this->activateBusiness($invoice);
            }

            return $payment;
        });
    }

    protected function activateBusiness(SubscriptionInvoice $invoice): void
    {
        $business = Business::query()
            ->withoutGlobalScopes()
            ->find($invoice->business_id);

        if (! $business) {
            return;
        }

        $business->update([
            'status' => 'active',
            'trial_ends_at' => null,
            'plan_id' => $invoice->plan_id,
        ]);
    }
}

