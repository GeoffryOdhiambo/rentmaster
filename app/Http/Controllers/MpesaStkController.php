<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\MpesaTransaction;
use App\Models\Payment;
use App\Models\SubscriptionInvoice;
use App\Support\BusinessContext;
use App\Support\SafaricomDaraja;
use App\Support\Billing\SubscriptionPaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class MpesaStkController extends Controller
{
    public function sendForInvoice(Request $request, Invoice $invoice): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403, 'No workspace selected.');
        abort_unless((int) $invoice->business_id === (int) $business->id, 403);

        $invoice->loadMissing(['resident', 'items']);

        if ((string) $invoice->status === 'closed') {
            return back()->withErrors(['stk' => 'Invoice is closed.']);
        }

        if ((float) $invoice->balance <= 0) {
            return back()->withErrors(['stk' => 'Invoice has no outstanding balance.']);
        }

        $data = $request->validate([
            'phone' => ['required', 'string', 'max:30'],
        ]);

        $phone = preg_replace('/\\s+/', '', $data['phone']);

        $serviceChargeId = $invoice->service_charge_id
            ?? $invoice->items->firstWhere('service_charge_id')?->service_charge_id;

        if (! $serviceChargeId) {
            return back()->withErrors(['stk' => 'Invoice is missing a service charge reference.']);
        }

        $config = $business->mpesaConfig();
        $config['callback_url'] = $config['callback_url'] ?: route('mpesa.stk.callback');

        $reference = $invoice->number;
        $description = 'Invoice ' . $invoice->number;
        $amount = (float) $invoice->balance;

        $response = SafaricomDaraja::stkPushRequest($phone, $amount, $reference, $description, $config);
        if (($response['status'] ?? null) !== 'success') {
            return back()->withErrors(['stk' => $response['message'] ?? 'STK push failed.']);
        }

        $checkoutId = $response['data']['CheckoutRequestID'] ?? null;
        $transId = $checkoutId ? 'STK-' . $checkoutId : ('STK-' . Str::uuid());

        MpesaTransaction::query()
            ->withoutGlobalScopes()
            ->updateOrCreate(
                ['trans_id' => $transId],
                [
                    'business_id' => $business->id,
                    'payment_id' => null,
                    'checkout_request_id' => $checkoutId,
                    'phone' => $phone,
                    'amount' => $amount,
                    'bill_reference' => $reference,
                    'first_name' => null,
                    'business_short_code' => $config['short_code'] ?? null,
                    'transaction_type' => 'STK_PUSH',
                    'transaction_date' => null,
                    'status' => MpesaTransaction::STATUS_PENDING,
                    'meta' => [
                        'invoice_id' => $invoice->id,
                        'resident_id' => $invoice->resident_id,
                        'service_charge_id' => $serviceChargeId,
                        'stk' => $response['data'] ?? $response,
                    ],
                ],
            );

        return back()->with('status', 'STK push sent to ' . $phone . '. Awaiting customer input.');
    }

    public function callback(Request $request): JsonResponse
    {
        $payload = $request->all();
        Log::info('M-PESA STK callback', ['payload' => $payload]);

        $callback = $payload['Body']['stkCallback'] ?? null;
        if (! is_array($callback)) {
            return response()->json(['ok' => true]);
        }

        $checkoutId = (string) ($callback['CheckoutRequestID'] ?? '');
        $resultCode = (int) ($callback['ResultCode'] ?? 1);
        $resultDesc = (string) ($callback['ResultDesc'] ?? '');

        if ($checkoutId === '') {
            return response()->json(['ok' => true]);
        }

        $transaction = MpesaTransaction::query()
            ->withoutGlobalScopes()
            ->where('checkout_request_id', $checkoutId)
            ->first();

        if (! $transaction) {
            $transaction = MpesaTransaction::query()
                ->withoutGlobalScopes()
                ->create([
                    'business_id' => null,
                    'payment_id' => null,
                    'trans_id' => 'STK-' . $checkoutId,
                    'checkout_request_id' => $checkoutId,
                    'phone' => null,
                    'amount' => 0,
                    'bill_reference' => null,
                    'first_name' => null,
                    'business_short_code' => null,
                    'transaction_type' => 'STK_PUSH',
                    'transaction_date' => null,
                    'status' => MpesaTransaction::STATUS_PENDING,
                    'meta' => ['stk_callback' => $callback],
                ]);
        }

        $status = $resultCode === 0 ? MpesaTransaction::STATUS_COMPLETED : MpesaTransaction::STATUS_FAILED;
        $meta = array_merge($transaction->meta ?? [], ['stk_callback' => $callback, 'result_desc' => $resultDesc]);

        $transaction->update([
            'status' => $status,
            'meta' => $meta,
        ]);

        if ($status !== MpesaTransaction::STATUS_COMPLETED || $transaction->payment_id) {
            return response()->json(['ok' => true]);
        }

        $context = $transaction->meta ?? [];
        $subscriptionInvoiceId = $context['subscription_invoice_id'] ?? null;

        if ($subscriptionInvoiceId) {
            $this->settleSubscriptionInvoiceFromCallback($transaction, $callback);

            return response()->json(['ok' => true]);
        }

        $invoiceId = $context['invoice_id'] ?? null;
        $residentId = $context['resident_id'] ?? null;
        $serviceChargeId = $context['service_charge_id'] ?? null;
        $businessId = $transaction->business_id ?? ($context['business_id'] ?? null);

        if (! $businessId || ! $invoiceId || ! $residentId || ! $serviceChargeId) {
            return response()->json(['ok' => true]);
        }

        $amount = $this->readCallbackAmount($callback) ?? (float) $transaction->amount;
        $receipt = $this->readCallbackReceipt($callback);
        $phone = $this->readCallbackPhone($callback) ?? $transaction->phone;
        $transactionDate = $this->readCallbackTransactionDate($callback);

        DB::transaction(function () use ($transaction, $businessId, $invoiceId, $residentId, $serviceChargeId, $amount, $receipt, $phone, $transactionDate): void {
            $invoice = Invoice::query()
                ->withoutGlobalScopes()
                ->where('business_id', $businessId)
                ->find($invoiceId);

            if (! $invoice) {
                return;
            }

            $payment = Payment::create([
                'business_id' => $businessId,
                'resident_id' => $residentId,
                'service_charge_id' => $serviceChargeId,
                'amount' => $amount,
                'paid_on' => $transactionDate?->toDateString() ?? now()->toDateString(),
                'reference' => $receipt ?: $transaction->trans_id,
                'method' => 'M-Pesa STK',
                'notes' => $phone ? ('STK payment from ' . $phone) : 'STK payment',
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

        return response()->json(['ok' => true]);
    }

    public function sendForSubscriptionInvoice(Request $request, SubscriptionInvoice $subscriptionInvoice): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403, 'No workspace selected.');
        abort_unless((int) $subscriptionInvoice->business_id === (int) $business->id, 403);

        if ($subscriptionInvoice->status === SubscriptionInvoice::STATUS_PAID || (float) $subscriptionInvoice->balance <= 0) {
            return back()->withErrors(['stk' => 'Subscription invoice is already paid.']);
        }

        $data = $request->validate([
            'phone' => ['required', 'string', 'max:30'],
        ]);

        $phone = preg_replace('/\\s+/', '', $data['phone']);
        $amount = (float) $subscriptionInvoice->balance;

        $config = $business->mpesaConfig();
        $config['callback_url'] = $config['callback_url'] ?: route('mpesa.stk.callback');

        $response = SafaricomDaraja::stkPushRequest($phone, $amount, $subscriptionInvoice->number, 'Subscription ' . $business->name, $config);
        if (($response['status'] ?? null) !== 'success') {
            return back()->withErrors(['stk' => $response['message'] ?? 'STK push failed.']);
        }

        $checkoutId = $response['data']['CheckoutRequestID'] ?? null;
        $transId = $checkoutId ? 'SUB-STK-' . $checkoutId : ('SUB-STK-' . Str::uuid());

        MpesaTransaction::query()
            ->withoutGlobalScopes()
            ->updateOrCreate(
                ['trans_id' => $transId],
                [
                    'business_id' => $business->id,
                    'payment_id' => null,
                    'subscription_payment_id' => null,
                    'checkout_request_id' => $checkoutId,
                    'phone' => $phone,
                    'amount' => $amount,
                    'bill_reference' => $subscriptionInvoice->number,
                    'first_name' => null,
                    'business_short_code' => $config['short_code'] ?? null,
                    'transaction_type' => 'SUBSCRIPTION_STK',
                    'transaction_date' => null,
                    'status' => MpesaTransaction::STATUS_PENDING,
                    'meta' => [
                        'subscription_invoice_id' => $subscriptionInvoice->id,
                        'business_id' => $business->id,
                        'plan_id' => $subscriptionInvoice->plan_id,
                        'stk' => $response['data'] ?? $response,
                    ],
                ],
            );

        return back()->with('status', 'STK push sent to ' . $phone . '. Awaiting approval.');
    }

    protected function settleSubscriptionInvoiceFromCallback(MpesaTransaction $transaction, array $callback): void
    {
        if ($transaction->subscription_payment_id) {
            return;
        }

        $context = $transaction->meta ?? [];
        $subscriptionInvoiceId = $context['subscription_invoice_id'] ?? null;
        $businessId = $transaction->business_id ?? ($context['business_id'] ?? null);

        if (! $subscriptionInvoiceId || ! $businessId) {
            return;
        }

        $amount = $this->readCallbackAmount($callback) ?? (float) $transaction->amount;
        $receipt = $this->readCallbackReceipt($callback) ?: $transaction->trans_id;
        $paidOn = $this->readCallbackTransactionDate($callback) ?? now();

        $invoice = SubscriptionInvoice::query()
            ->withoutGlobalScopes()
            ->where('business_id', $businessId)
            ->find($subscriptionInvoiceId);

        if (! $invoice) {
            return;
        }

        app(SubscriptionPaymentService::class)->recordPayment(
            invoice: $invoice,
            amount: $amount,
            reference: $receipt,
            method: 'M-Pesa STK',
            paidOn: $paidOn,
            mpesaTransaction: $transaction,
        );
    }

    protected function readCallbackItems(array $callback): array
    {
        $items = $callback['CallbackMetadata']['Item'] ?? [];
        if (! is_array($items)) {
            return [];
        }

        $map = [];
        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }

            $name = $item['Name'] ?? null;
            if (! is_string($name) || $name === '') {
                continue;
            }

            $map[$name] = $item['Value'] ?? null;
        }

        return $map;
    }

    protected function readCallbackAmount(array $callback): ?float
    {
        $items = $this->readCallbackItems($callback);
        $value = $items['Amount'] ?? null;
        return is_numeric($value) ? (float) $value : null;
    }

    protected function readCallbackReceipt(array $callback): ?string
    {
        $items = $this->readCallbackItems($callback);
        $value = $items['MpesaReceiptNumber'] ?? null;
        return is_string($value) && trim($value) !== '' ? trim($value) : null;
    }

    protected function readCallbackPhone(array $callback): ?string
    {
        $items = $this->readCallbackItems($callback);
        $value = $items['PhoneNumber'] ?? null;
        return filled($value) ? (string) $value : null;
    }

    protected function readCallbackTransactionDate(array $callback): ?Carbon
    {
        $items = $this->readCallbackItems($callback);
        $value = $items['TransactionDate'] ?? null;
        if (! filled($value)) {
            return null;
        }

        $string = (string) $value;
        if (preg_match('/^\\d{14}$/', $string) === 1) {
            try {
                return Carbon::createFromFormat('YmdHis', $string);
            } catch (\Throwable) {
                return null;
            }
        }

        try {
            return Carbon::parse($string);
        } catch (\Throwable) {
            return null;
        }
    }
}
