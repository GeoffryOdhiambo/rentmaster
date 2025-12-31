<?php

namespace App\Support\Billing;

use App\Models\Business;
use App\Models\Plan;
use App\Models\SubscriptionInvoice;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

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

            return SubscriptionInvoice::create([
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
        });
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

