<?php

namespace App\Console\Commands;

use App\Models\Business;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Reconciliation;
use App\Models\Resident;
use App\Models\ServiceCharge;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AutoMatchReconciliations extends Command
{
    protected $signature = 'reconciliation:auto-match {--business_id=} {--limit=200}';

    protected $description = 'Attempt to auto-match pending reconciliation rows and create payments.';

    public function handle(): int
    {
        $businessId = $this->option('business_id');
        $limit = max((int) $this->option('limit'), 1);

        $query = Reconciliation::query()
            ->withoutGlobalScopes()
            ->where('status', Reconciliation::STATUS_PENDING)
            ->when($businessId, fn ($q) => $q->where('business_id', (int) $businessId))
            ->orderBy('id')
            ->limit($limit);

        $rows = $query->get();

        if ($rows->isEmpty()) {
            $this->info('No pending reconciliations found.');
            return Command::SUCCESS;
        }

        $matched = 0;
        $skipped = 0;

        foreach ($rows as $row) {
            $result = $this->processRow($row);
            if ($result === 'matched') {
                $matched++;
            } else {
                $skipped++;
            }
        }

        $this->info(sprintf('Processed %d row%s. Matched %d, skipped %d.', $rows->count(), $rows->count() === 1 ? '' : 's', $matched, $skipped));

        return Command::SUCCESS;
    }

    protected function processRow(Reconciliation $row): string
    {
        if (! $row->business_id) {
            return $this->markFailed($row, 'Missing business_id.');
        }

        $business = Business::query()->with('plan')->find($row->business_id);
        if (! $business) {
            return $this->markFailed($row, 'Business not found.');
        }

        if (! $business->isSubscriptionActive()) {
            return $this->markFailed($row, 'Business subscription inactive.');
        }

        $resident = $this->resolveResident($business->id, $row);
        if (! $resident) {
            return $this->skip($row, ['matched_resident_id' => null]);
        }

        $serviceCharge = $this->resolveServiceCharge($business, $row);
        if (! $serviceCharge) {
            return $this->skip($row, ['matched_resident_id' => $resident->id]);
        }

        $invoice = $this->resolveInvoice($business->id, $resident->id, $row);

        return DB::transaction(function () use ($row, $business, $resident, $serviceCharge, $invoice): string {
            $payment = Payment::create([
                'business_id' => $business->id,
                'resident_id' => $resident->id,
                'service_charge_id' => $serviceCharge->id,
                'amount' => $row->amount,
                'paid_on' => $row->occurred_on ?? now()->toDateString(),
                'reference' => $row->reference,
                'method' => $row->source === 'mpesa' ? 'M-Pesa' : 'Reconciliation',
                'notes' => $row->name,
                'invoice_id' => $invoice?->id,
                'reconciliation_id' => $row->id,
            ]);

            if ($invoice) {
                $this->syncInvoiceBalance($invoice);
            }

            $row->update([
                'payment_id' => $payment->id,
                'status' => Reconciliation::STATUS_MATCHED,
                'matched_resident_id' => $resident->id,
                'matched_invoice_id' => $invoice?->id,
                'matched_service_charge_id' => $serviceCharge->id,
                'processed_at' => now(),
            ]);

            return 'matched';
        });
    }

    protected function resolveResident(int $businessId, Reconciliation $row): ?Resident
    {
        $plot = $row->plot_number ?: $this->extractPlotNumber($row->reference) ?: $this->extractPlotNumber($row->name);
        if ($plot) {
            $resident = Resident::query()
                ->withoutGlobalScopes()
                ->where('business_id', $businessId)
                ->where('plot_number', $plot)
                ->first();
            if ($resident) {
                return $resident;
            }
        }

        return null;
    }

    protected function resolveServiceCharge(Business $business, Reconciliation $row): ?ServiceCharge
    {
        if ($business->mpesa_default_service_charge_id) {
            return ServiceCharge::query()
                ->withoutGlobalScopes()
                ->where('business_id', $business->id)
                ->whereKey($business->mpesa_default_service_charge_id)
                ->first();
        }

        return ServiceCharge::query()
            ->withoutGlobalScopes()
            ->where('business_id', $business->id)
            ->orderBy('id')
            ->first();
    }

    protected function resolveInvoice(int $businessId, int $residentId, Reconciliation $row): ?Invoice
    {
        $invoiceNumber = $this->extractInvoiceNumber($row->reference) ?: $this->extractInvoiceNumber($row->name);
        if ($invoiceNumber) {
            $invoice = Invoice::query()
                ->withoutGlobalScopes()
                ->where('business_id', $businessId)
                ->where('number', $invoiceNumber)
                ->where('resident_id', $residentId)
                ->first();

            if ($invoice && (string) $invoice->status !== 'closed') {
                return $invoice;
            }
        }

        return Invoice::query()
            ->withoutGlobalScopes()
            ->where('business_id', $businessId)
            ->where('resident_id', $residentId)
            ->where('status', 'pending')
            ->where('balance', '>', 0)
            ->orderBy('due_date')
            ->orderBy('issue_date')
            ->first();
    }

    protected function syncInvoiceBalance(Invoice $invoice): void
    {
        if ((string) $invoice->status === 'closed') {
            return;
        }

        $paid = Payment::query()
            ->withoutGlobalScopes()
            ->where('business_id', $invoice->business_id)
            ->where('invoice_id', $invoice->id)
            ->sum('amount');

        $newBalance = max(0, (float) $invoice->total - (float) $paid);

        $invoice->update([
            'balance' => $newBalance,
            'status' => $newBalance <= 0 ? 'closed' : 'pending',
        ]);
    }

    protected function extractPlotNumber(?string $value): ?string
    {
        if (! $value) {
            return null;
        }

        $value = Str::of($value)->upper()->value();

        if (preg_match('/\\b([A-Z]*\\d+[A-Z\\-\\/]*)\\b/', $value, $matches) === 1) {
            return $matches[1];
        }

        return null;
    }

    protected function extractInvoiceNumber(?string $value): ?string
    {
        if (! $value) {
            return null;
        }

        if (preg_match('/\\bINV-\\d{8}-\\d{3}\\b/i', $value, $matches) === 1) {
            return strtoupper($matches[0]);
        }

        return null;
    }

    protected function skip(Reconciliation $row, array $updates = []): string
    {
        $row->update($updates);
        return 'skipped';
    }

    protected function markFailed(Reconciliation $row, string $message): string
    {
        $row->update([
            'status' => Reconciliation::STATUS_FAILED,
            'processed_at' => now(),
            'raw' => array_merge($row->raw ?? [], ['error' => $message]),
        ]);

        return 'failed';
    }
}
