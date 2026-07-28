<?php

namespace App\Console\Commands;

use App\Models\Business;
use App\Models\Plan;
use App\Models\SubscriptionInvoice;
use App\Support\Billing\SubscriptionInvoiceService;
use Illuminate\Console\Command;
use Throwable;

class BackfillZivoSubscriptionInvoices extends Command
{
    protected $signature = 'zivopay:backfill-invoices {--limit=500}';

    protected $description = 'Create a ZivoPay invoice for existing open subscription invoices that predate the ZivoPay integration.';

    public function handle(SubscriptionInvoiceService $service): int
    {
        $limit = (int) $this->option('limit');
        if ($limit <= 0) {
            $limit = 500;
        }

        $invoices = SubscriptionInvoice::query()
            ->withoutGlobalScopes()
            ->where('status', SubscriptionInvoice::STATUS_ISSUED)
            ->whereNull('zivo_invoice_number')
            ->orderBy('id')
            ->limit($limit)
            ->get();

        if ($invoices->isEmpty()) {
            $this->info('No open subscription invoices need a ZivoPay backfill.');
            return self::SUCCESS;
        }

        $synced = 0;
        $failed = 0;

        foreach ($invoices as $invoice) {
            $business = Business::query()->withoutGlobalScopes()->find($invoice->business_id);
            $plan = Plan::query()->withoutGlobalScopes()->find($invoice->plan_id);

            if (! $business || ! $plan) {
                $failed++;
                $this->warn(sprintf('Invoice #%d: missing business or plan, skipped.', $invoice->id));
                continue;
            }

            try {
                $service->syncToZivo($invoice, $business, $plan);
                $synced++;
                $this->line(sprintf('Invoice %s (business #%d) synced to ZivoPay.', $invoice->number, $business->id));
            } catch (Throwable $e) {
                $failed++;
                $this->warn(sprintf('Invoice %s (business #%d) failed: %s', $invoice->number, $business->id, $e->getMessage()));
            }
        }

        $this->info(sprintf('Done. %d synced, %d failed.', $synced, $failed));

        return self::SUCCESS;
    }
}
