<?php

namespace App\Support\Billing;

use App\Models\Business;
use App\Models\Plan;
use App\Models\SubscriptionInvoice;
use App\Support\Zivo\ZivoPayClient;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class SubscriptionInvoiceService
{
    public function issueForPlan(Business $business, Plan $plan, ?Carbon $issuedOn = null): SubscriptionInvoice
    {
        $issuedOn = $issuedOn ?: now();

        return DB::transaction(function () use ($business, $plan, $issuedOn) {
            $number = $this->nextNumber($business->id, $issuedOn);

            $periodStart = $issuedOn->copy()->startOfMonth()->toDateString();
            $periodEnd = $issuedOn->copy()->endOfMonth()->toDateString();
            $amount = (float) $plan->price_kes;

            $invoice = SubscriptionInvoice::create([
                'business_id' => $business->id,
                'plan_id' => $plan->id,
                'number' => $number,
                'period_start' => $periodStart,
                'period_end' => $periodEnd,
                'amount' => $amount,
                'balance' => $amount,
                'status' => SubscriptionInvoice::STATUS_ISSUED,
                'issued_on' => $issuedOn->toDateString(),
                'due_on' => $issuedOn->copy()->addDays(7)->toDateString(),
                'paid_on' => null,
                'notes' => 'Subscription - ' . $plan->name,
                'meta' => [
                    'plan_slug' => $plan->slug,
                ],
            ]);

            $this->syncToZivo($invoice, $business, $plan);

            return $invoice;
        });
    }

    public function syncToZivo(SubscriptionInvoice $invoice, Business $business, Plan $plan): SubscriptionInvoice
    {
        $externalId = 'BIZ' . $business->id . '-' . $invoice->number;

        $response = ZivoPayClient::createInvoice(
            customerName: (string) $business->name,
            phone: (string) $business->phone,
            items: [[
                'description' => 'Subscription - ' . $plan->name,
                'quantity' => 1,
                'unit_price' => (float) $invoice->amount,
            ]],
            externalId: $externalId,
        );

        if (($response['status'] ?? null) !== 'success') {
            throw new RuntimeException('Failed to create ZivoPay invoice for business #' . $business->id . ': ' . ($response['message'] ?? 'unknown error'));
        }

        $data = $response['data'] ?? [];

        $invoice->update([
            'zivo_invoice_number' => $data['invoice_number'] ?? null,
            'zivo_public_url' => $data['public_url'] ?? null,
            'zivo_external_id' => $externalId,
        ]);

        return $invoice;
    }

    protected function nextNumber(int $businessId, Carbon $issuedOn): string
    {
        $prefix = 'SUB-' . $issuedOn->format('Ym') . '-';

        $latest = SubscriptionInvoice::query()
            ->withoutGlobalScopes()
            ->where('business_id', $businessId)
            ->where('number', 'like', $prefix . '%')
            ->orderByDesc('number')
            ->value('number');

        $sequence = 1;
        if ($latest) {
            $parts = explode('-', $latest);
            $sequence = (int) end($parts) + 1;
        }

        return $prefix . str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
    }
}

