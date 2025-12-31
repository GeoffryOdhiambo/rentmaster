<?php

namespace App\Console\Commands;

use App\Models\Business;
use App\Models\SubscriptionInvoice;
use App\Support\Billing\SubscriptionInvoiceService;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class GenerateSubscriptionInvoices extends Command
{
    protected $signature = 'subscriptions:generate {--business_id=}';

    protected $description = 'Generate monthly subscription invoices for active businesses.';

    public function handle(SubscriptionInvoiceService $service): int
    {
        $businessId = $this->option('business_id');

        $today = now();
        $periodStart = $today->copy()->startOfMonth()->toDateString();

        $query = Business::query()
            ->withoutGlobalScopes()
            ->with('plan')
            ->where('status', 'active')
            ->when($businessId, fn ($q) => $q->whereKey((int) $businessId))
            ->orderBy('id');

        $generated = 0;

        $query->chunkById(50, function ($businesses) use ($service, $periodStart, $today, &$generated): void {
            foreach ($businesses as $business) {
                if (! $business->plan) {
                    continue;
                }

                if ((int) $business->plan->price_kes <= 0) {
                    continue;
                }

                $exists = SubscriptionInvoice::query()
                    ->withoutGlobalScopes()
                    ->where('business_id', $business->id)
                    ->where('period_start', $periodStart)
                    ->where('status', '!=', SubscriptionInvoice::STATUS_VOID)
                    ->exists();

                if ($exists) {
                    continue;
                }

                $service->issueForPlan($business, $business->plan, Carbon::instance($today));
                $generated++;
            }
        });

        $this->info(sprintf('Generated %d subscription invoice%s.', $generated, $generated === 1 ? '' : 's'));

        return Command::SUCCESS;
    }
}

