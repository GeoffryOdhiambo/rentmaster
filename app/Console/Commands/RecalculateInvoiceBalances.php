<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Console\Command;

class RecalculateInvoiceBalances extends Command
{
    protected $signature = 'invoices:recalculate-balances {--business_id=} {--only-open : Only invoices that are not paid}';

    protected $description = 'Recalculate invoice balances from posted payments and auto-close paid invoices.';

    public function handle(): int
    {
        $businessId = $this->option('business_id');
        $onlyOpen = (bool) $this->option('only-open');

        $query = Invoice::query()
            ->when($businessId, fn ($q) => $q->where('business_id', (int) $businessId))
            ->where('status', '!=', 'closed')
            ->when($onlyOpen, fn ($q) => $q->where('status', '!=', 'paid'))
            ->orderBy('id');

        $updated = 0;

        $query->chunkById(200, function ($invoices) use (&$updated): void {
            foreach ($invoices as $invoice) {
                $paid = Payment::query()
                    ->where('business_id', $invoice->business_id)
                    ->where('invoice_id', $invoice->id)
                    ->sum('amount');

                $newBalance = max(0, (float) $invoice->total - (float) $paid);
                $newStatus = $paid >= $invoice->total ? 'paid' : ($paid > 0 ? 'partial' : ($invoice->status ?: 'issued'));

                if ((float) $invoice->balance !== $newBalance || (string) $invoice->status !== (string) $newStatus) {
                    $invoice->update([
                        'balance' => $newBalance,
                        'status' => $newStatus,
                    ]);
                    $updated++;
                }
            }
        });

        $this->info(sprintf('Updated %d invoice%s.', $updated, $updated === 1 ? '' : 's'));

        return Command::SUCCESS;
    }
}
