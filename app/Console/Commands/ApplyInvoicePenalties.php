<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use App\Models\InvoiceAdjustment;
use App\Models\ServiceCharge;
use Carbon\Carbon;
use Illuminate\Console\Command;

class ApplyInvoicePenalties extends Command
{
    protected $signature = 'invoices:apply-penalties {--business_id=} {--limit=500}';

    protected $description = 'Apply late fees and interest rules to overdue invoices.';

    public function handle(): int
    {
        $businessId = $this->option('business_id');
        $limit = max((int) $this->option('limit'), 1);
        $today = Carbon::today();

        $query = Invoice::query()
            ->where('status', 'pending')
            ->where('balance', '>', 0)
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', $today->toDateString())
            ->when($businessId, fn ($q) => $q->where('business_id', (int) $businessId))
            ->orderBy('due_date')
            ->limit($limit);

        $invoices = $query->get();

        if ($invoices->isEmpty()) {
            $this->info('No overdue invoices found.');
            return Command::SUCCESS;
        }

        $penaltiesApplied = 0;
        $interestApplied = 0;
        $skipped = 0;

        foreach ($invoices as $invoice) {
            $invoice->loadMissing(['serviceCharge', 'items', 'adjustments', 'payments']);
            $invoice->syncTotals();
            $invoice->refresh();

            if ((float) $invoice->balance <= 0) {
                $skipped++;
                continue;
            }

            $serviceCharge = $this->resolveServiceCharge($invoice);
            if (! $serviceCharge) {
                $skipped++;
                continue;
            }

            $baseBalance = (float) $invoice->balance;
            $overdueDays = $invoice->due_date
                ? $invoice->due_date->diffInDays($today)
                : 0;

            $created = false;

            if ($this->shouldApplyLateFee($serviceCharge, $overdueDays, $invoice)) {
                $lateFeeAmount = $this->lateFeeAmount($serviceCharge, $baseBalance);
                if ($lateFeeAmount > 0) {
                    InvoiceAdjustment::create([
                        'business_id' => $invoice->business_id,
                        'invoice_id' => $invoice->id,
                        'service_charge_id' => $serviceCharge->id,
                        'type' => InvoiceAdjustment::TYPE_PENALTY,
                        'amount' => $lateFeeAmount,
                        'source' => 'rule',
                        'code' => 'late_fee',
                        'applied_on' => $today->toDateString(),
                        'description' => 'Late fee applied after overdue grace period.',
                        'meta' => [
                            'late_fee_type' => $serviceCharge->late_fee_type,
                            'late_fee_value' => $serviceCharge->late_fee_value,
                            'grace_days' => $serviceCharge->late_fee_grace_days,
                        ],
                    ]);
                    $penaltiesApplied++;
                    $created = true;
                }
            }

            if ($this->shouldApplyInterest($serviceCharge, $overdueDays, $invoice, $today)) {
                $interestAmount = $this->interestAmount($serviceCharge, $baseBalance);
                if ($interestAmount > 0) {
                    InvoiceAdjustment::create([
                        'business_id' => $invoice->business_id,
                        'invoice_id' => $invoice->id,
                        'service_charge_id' => $serviceCharge->id,
                        'type' => InvoiceAdjustment::TYPE_INTEREST,
                        'amount' => $interestAmount,
                        'source' => 'rule',
                        'code' => 'interest:' . $today->format('Y-m'),
                        'applied_on' => $today->toDateString(),
                        'description' => 'Monthly interest applied to overdue balance.',
                        'meta' => [
                            'interest_rate' => $serviceCharge->interest_rate,
                            'grace_days' => $serviceCharge->interest_grace_days,
                        ],
                    ]);
                    $interestApplied++;
                    $created = true;
                }
            }

            if ($created) {
                $invoice->syncTotals();
            }
        }

        $this->info(sprintf(
            'Processed %d invoice%s. Late fees: %d, interest: %d, skipped: %d.',
            $invoices->count(),
            $invoices->count() === 1 ? '' : 's',
            $penaltiesApplied,
            $interestApplied,
            $skipped,
        ));

        return Command::SUCCESS;
    }

    protected function resolveServiceCharge(Invoice $invoice): ?ServiceCharge
    {
        if ($invoice->serviceCharge) {
            return $invoice->serviceCharge;
        }

        return $invoice->items
            ->firstWhere('service_charge_id')
            ? $invoice->items->firstWhere('service_charge_id')->serviceCharge
            : null;
    }

    protected function shouldApplyLateFee(ServiceCharge $charge, int $overdueDays, Invoice $invoice): bool
    {
        if (! $charge->late_fee_type || (float) $charge->late_fee_value <= 0) {
            return false;
        }

        if ($overdueDays <= (int) $charge->late_fee_grace_days) {
            return false;
        }

        return ! $invoice->adjustments->where('code', 'late_fee')->count();
    }

    protected function shouldApplyInterest(ServiceCharge $charge, int $overdueDays, Invoice $invoice, Carbon $today): bool
    {
        if ((float) $charge->interest_rate <= 0) {
            return false;
        }

        if ($overdueDays <= (int) $charge->interest_grace_days) {
            return false;
        }

        $code = 'interest:' . $today->format('Y-m');

        return ! $invoice->adjustments->where('code', $code)->count();
    }

    protected function lateFeeAmount(ServiceCharge $charge, float $balance): float
    {
        if ($charge->late_fee_type === 'percent') {
            return round($balance * ((float) $charge->late_fee_value / 100), 2);
        }

        return (float) $charge->late_fee_value;
    }

    protected function interestAmount(ServiceCharge $charge, float $balance): float
    {
        return round($balance * ((float) $charge->interest_rate / 100), 2);
    }
}
