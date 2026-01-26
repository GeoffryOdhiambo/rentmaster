<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\Invoice;
use App\Models\MpesaTransaction;
use App\Models\Payment;
use App\Models\Reconciliation;
use App\Models\Resident;
use App\Models\ServiceCharge;
use App\Models\SubscriptionInvoice;
use App\Support\BusinessContext;
use App\Support\Billing\SubscriptionPaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MpesaWebhookController extends Controller
{
    public function validation(Request $request): JsonResponse
    {
        return response()->json([
            'ResultCode' => 0,
            'ResultDesc' => 'Accepted',
        ]);
    }

    public function confirmation(Request $request): JsonResponse
    {
        $payload = $request->all();

        $business = $this->resolveBusiness($payload);

        $transId = (string) ($payload['TransID'] ?? $payload['TransId'] ?? $payload['TransID'] ?? '');
        if (trim($transId) === '') {
            return response()->json([
                'ResultCode' => 1,
                'ResultDesc' => 'Missing TransID',
            ], 400);
        }

        $amount = (float) ($payload['TransAmount'] ?? $payload['TransAmount'] ?? 0);
        $billRef = $this->stringValue($payload['BillRefNumber'] ?? null);
        $phone = $this->stringValue($payload['MSISDN'] ?? $payload['PhoneNumber'] ?? null);
        $firstName = $this->stringValue($payload['FirstName'] ?? null);
        $shortCode = $this->stringValue($payload['BusinessShortCode'] ?? null);
        $transactionType = $this->stringValue($payload['TransactionType'] ?? null);
        $transactionDate = $this->parseMpesaDate($payload['TransTime'] ?? $payload['TransTime'] ?? null);

        $tx = MpesaTransaction::query()
            ->withoutGlobalScopes()
            ->firstOrCreate(
                ['trans_id' => $transId],
                [
                    'business_id' => $business?->id,
                    'payment_id' => null,
                    'subscription_payment_id' => null,
                    'checkout_request_id' => null,
                    'phone' => $phone,
                    'amount' => $amount,
                    'bill_reference' => $billRef,
                    'first_name' => $firstName,
                    'business_short_code' => $shortCode,
                    'transaction_type' => $transactionType,
                    'transaction_date' => $transactionDate,
                    'status' => MpesaTransaction::STATUS_COMPLETED,
                    'meta' => $payload,
                ],
            );

        if ($tx->payment_id || $tx->subscription_payment_id) {
            return response()->json([
                'ResultCode' => 0,
                'ResultDesc' => 'Accepted',
            ]);
        }

        if ($business && $billRef) {
            $subscriptionInvoice = SubscriptionInvoice::query()
                ->withoutGlobalScopes()
                ->where('business_id', $business->id)
                ->where('number', $billRef)
                ->first();

            if ($subscriptionInvoice) {
                app(SubscriptionPaymentService::class)->recordPayment(
                    invoice: $subscriptionInvoice,
                    amount: $amount,
                    reference: $transId,
                    method: 'M-Pesa C2B',
                    paidOn: $transactionDate ?? now(),
                    mpesaTransaction: $tx,
                );

                return response()->json([
                    'ResultCode' => 0,
                    'ResultDesc' => 'Accepted',
                ]);
            }
        }

        if (! $business) {
            $this->createReconciliation(null, $amount, $billRef, $transId, $transactionDate, $payload);

            return response()->json([
                'ResultCode' => 0,
                'ResultDesc' => 'Accepted',
            ]);
        }

        if (! $business->isSubscriptionActive()) {
            $this->createReconciliation($business->id, $amount, $billRef, $transId, $transactionDate, $payload);

            return response()->json([
                'ResultCode' => 0,
                'ResultDesc' => 'Accepted',
            ]);
        }

        $resident = $this->resolveResident($business->id, $billRef);
        $charge = $this->resolveServiceCharge($business, $billRef);
        $invoice = $this->resolveInvoice($business->id, $billRef);

        if (! $resident || ! $charge) {
            $this->createReconciliation($business->id, $amount, $billRef, $transId, $transactionDate, $payload);

            return response()->json([
                'ResultCode' => 0,
                'ResultDesc' => 'Accepted',
            ]);
        }

        DB::transaction(function () use ($business, $tx, $resident, $charge, $invoice, $amount, $transId, $transactionDate): void {
            $payment = Payment::create([
                'business_id' => $business->id,
                'resident_id' => $resident->id,
                'service_charge_id' => $charge->id,
                'amount' => $amount,
                'paid_on' => $transactionDate ? $transactionDate->toDateString() : now()->toDateString(),
                'reference' => $transId,
                'method' => 'M-Pesa',
                'notes' => 'M-Pesa confirmation',
                'invoice_id' => $invoice?->id,
                'mpesa_transaction_id' => $tx->id,
            ]);

            $tx->update([
                'business_id' => $business->id,
                'payment_id' => $payment->id,
                'status' => MpesaTransaction::STATUS_COMPLETED,
            ]);

            if ($invoice) {
                $paid = Payment::query()
                    ->withoutGlobalScopes()
                    ->where('business_id', $business->id)
                    ->where('invoice_id', $invoice->id)
                    ->sum('amount');

                $newBalance = max(0, (float) $invoice->total - (float) $paid);

                $invoice->update([
                    'balance' => $newBalance,
                    'status' => $newBalance <= 0 ? 'closed' : 'pending',
                ]);
            }
        });

        return response()->json([
            'ResultCode' => 0,
            'ResultDesc' => 'Accepted',
        ]);
    }

    protected function resolveBusiness(array $payload): ?Business
    {
        $fromContext = BusinessContext::get();
        if ($fromContext) {
            return $fromContext;
        }

        $shortCode = $this->stringValue($payload['BusinessShortCode'] ?? null);
        if ($shortCode) {
            return Business::query()
                ->withoutGlobalScopes()
                ->where('mpesa_short_code', $shortCode)
                ->first();
        }

        return null;
    }

    protected function resolveResident(int $businessId, ?string $billRef): ?Resident
    {
        if (! $billRef) {
            return null;
        }

        $billRef = Str::of($billRef)->trim()->squish()->value();
        $digits = preg_replace('/\D+/', '', $billRef);
        $phoneCandidates = [];
        if ($digits !== '') {
            $phoneCandidates[] = $digits;
            if (str_starts_with($digits, '0')) {
                $phoneCandidates[] = '254' . substr($digits, 1);
            } elseif (str_starts_with($digits, '254')) {
                $phoneCandidates[] = '0' . substr($digits, 3);
            }
        }
        $phoneCandidates = array_values(array_unique(array_filter($phoneCandidates, fn ($value) => $value !== '')));

        $resident = Resident::query()
            ->withoutGlobalScopes()
            ->where('business_id', $businessId)
            ->where(function ($q) use ($billRef) {
                $q->where('plot_number', $billRef)
                    ->orWhere('receipt_number', $billRef)
                    ->orWhere('id_number', $billRef)
                    ->orWhere('mobile_number', $billRef);
            })
            ->first();

        if ($resident) {
            return $resident;
        }

        if (! empty($phoneCandidates)) {
            $resident = Resident::query()
                ->withoutGlobalScopes()
                ->where('business_id', $businessId)
                ->whereIn('mobile_number', $phoneCandidates)
                ->first();

            if ($resident) {
                return $resident;
            }
        }

        $plot = $this->extractPlotNumber($billRef);
        if (! $plot) {
            return null;
        }

        return Resident::query()
            ->withoutGlobalScopes()
            ->where('business_id', $businessId)
            ->where('plot_number', $plot)
            ->first();
    }

    protected function resolveServiceCharge(Business $business, ?string $billRef): ?ServiceCharge
    {
        if ($billRef) {
            $token = $this->extractChargeCode($billRef);
            if ($token) {
                $charge = ServiceCharge::query()
                    ->withoutGlobalScopes()
                    ->where('business_id', $business->id)
                    ->whereRaw('LOWER(code) = ?', [strtolower($token)])
                    ->first();
                if ($charge) {
                    return $charge;
                }
            }
        }

        if ($business->mpesa_default_service_charge_id) {
            return ServiceCharge::query()
                ->withoutGlobalScopes()
                ->where('business_id', $business->id)
                ->whereKey($business->mpesa_default_service_charge_id)
                ->first();
        }

        return null;
    }

    protected function resolveInvoice(int $businessId, ?string $billRef): ?Invoice
    {
        if (! $billRef) {
            return null;
        }

        $invoiceNumber = $this->extractInvoiceNumber($billRef);
        if (! $invoiceNumber) {
            return null;
        }

        return Invoice::query()
            ->withoutGlobalScopes()
            ->where('business_id', $businessId)
            ->where('number', $invoiceNumber)
            ->first();
    }

    protected function createReconciliation(?int $businessId, float $amount, ?string $billRef, string $reference, ?Carbon $transactionDate, array $payload): void
    {
        Reconciliation::query()
            ->withoutGlobalScopes()
            ->create([
                'business_id' => $businessId,
                'source' => 'mpesa',
                'status' => Reconciliation::STATUS_PENDING,
                'occurred_on' => $transactionDate?->toDateString(),
                'amount' => $amount,
                'name' => null,
                'reference' => $reference,
                'plot_number' => $billRef,
                'raw' => $payload,
            ]);
    }

    protected function parseMpesaDate(mixed $value): ?Carbon
    {
        if (! filled($value)) {
            return null;
        }

        $string = (string) $value;
        if (preg_match('/^\\d{14}$/', $string) === 1) {
            return Carbon::createFromFormat('YmdHis', $string);
        }

        try {
            return Carbon::parse($string);
        } catch (\Throwable) {
            return null;
        }
    }

    protected function extractInvoiceNumber(string $value): ?string
    {
        if (preg_match('/\\bINV-\\d{8}-\\d{3}\\b/i', $value, $matches) === 1) {
            return strtoupper($matches[0]);
        }

        return null;
    }

    protected function extractPlotNumber(string $value): ?string
    {
        $value = Str::of($value)->upper()->value();
        if (preg_match('/\\b([A-Z]*\\d+[A-Z\\-\\/]*)\\b/', $value, $matches) === 1) {
            return $matches[1];
        }

        return null;
    }

    protected function extractChargeCode(string $value): ?string
    {
        $tokens = preg_split('/[\\s\\|,;:\\/]+/', strtoupper($value)) ?: [];
        foreach ($tokens as $token) {
            $token = trim($token);
            if ($token === '' || $token === 'INV') {
                continue;
            }

            if (preg_match('/^[A-Z0-9_\\-]{2,30}$/', $token) === 1) {
                if (str_starts_with($token, 'CHG') || str_starts_with($token, 'SC') || str_starts_with($token, 'SVC')) {
                    return $token;
                }
            }
        }

        return null;
    }

    protected function stringValue(mixed $value): ?string
    {
        if (! is_string($value)) {
            return filled($value) ? (string) $value : null;
        }

        $trimmed = trim($value);

        return $trimmed === '' ? null : Str::of($trimmed)->squish()->value();
    }
}
