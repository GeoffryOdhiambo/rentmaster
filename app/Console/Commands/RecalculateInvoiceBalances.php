<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use Illuminate\Console\Command;

class RecalculateInvoiceBalances extends Command
{
    protected $signature = 'invoices:recalculate-balances {--business_id=} {--only-open : Only pending invoices}';

    protected $description = 'Recalculate invoice balances from posted payments and close invoices with zero balance.';

    public function handle(): int
    {
        $businessId = $this->option('business_id');
        $onlyOpen = (bool) $this->option('only-open');

        $query = Invoice::query()
            ->when($businessId, fn ($q) => $q->where('business_id', (int) $businessId))
            ->when($onlyOpen, fn ($q) => $q->where('status', 'pending'))
            ->orderBy('id');

        $updated = 0;

        $query->chunkById(200, function ($invoices) use (&$updated): void {
            foreach ($invoices as $invoice) {
                $totals = $invoice->calculateTotals();

                if ((float) $invoice->total !== (float) $totals['total']
                    || (float) $invoice->balance !== (float) $totals['balance']
                    || (string) $invoice->status !== (string) $totals['status']) {
                    $invoice->update([
                        'total' => $totals['total'],
                        'balance' => $totals['balance'],
                        'status' => $totals['status'],
                    ]);
                    $updated++;
                }
            }
        });

        $this->info(sprintf('Updated %d invoice%s.', $updated, $updated === 1 ? '' : 's'));

        return Command::SUCCESS;
    }
}
