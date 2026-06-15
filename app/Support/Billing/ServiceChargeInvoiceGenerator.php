<?php

namespace App\Support\Billing;

use App\Models\Business;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Resident;
use App\Models\ServiceCharge;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ServiceChargeInvoiceGenerator
{
    public function generateForCharge(Business $business, ServiceCharge $charge): int
    {
        if ((int) $charge->business_id !== (int) $business->id) {
            return 0;
        }

        if (($charge->charge_behavior ?? 'fixed') !== 'fixed') {
            return 0;
        }

        if (! $charge->next_due_date) {
            return 0;
        }

        $issueDate = $charge->next_due_date instanceof Carbon
            ? $charge->next_due_date->copy()
            : Carbon::parse($charge->next_due_date);

        if ($issueDate->isFuture()) {
            return 0;
        }

        $dueDate = $issueDate->copy()->endOfMonth();

        $residents = Resident::query()
            ->when($charge->property_id, fn ($query) => $query->whereHas('unit', fn ($unitQuery) => $unitQuery->where('property_id', $charge->property_id)))
            ->where('business_id', $business->id)
            ->orderBy('name')
            ->get();

        if ($residents->isEmpty()) {
            return 0;
        }

        $alreadyInvoiced = Invoice::query()
            ->where('business_id', $business->id)
            ->whereDate('issue_date', $issueDate->toDateString())
            ->where(function ($query) use ($charge) {
                $query->where('service_charge_id', $charge->id)
                    ->orWhereHas('items', fn ($items) => $items->where('service_charge_id', $charge->id));
            })
            ->pluck('resident_id')
            ->all();

        $amount = (float) $charge->amount;

        return DB::transaction(function () use ($business, $charge, $issueDate, $dueDate, $residents, $alreadyInvoiced, $amount): int {
            $created = 0;

            foreach ($residents as $resident) {
                if (in_array($resident->id, $alreadyInvoiced, true)) {
                    continue;
                }

                $previousInvoices = Invoice::query()
                    ->where('business_id', $business->id)
                    ->where('resident_id', $resident->id)
                    ->where('service_charge_id', $charge->id)
                    ->where('status', 'pending')
                    ->where(function ($query) use ($issueDate) {
                        $query
                            ->whereNull('issue_date')
                            ->orWhereDate('issue_date', '<', $issueDate->toDateString());
                    })
                    ->orderByDesc('issue_date')
                    ->orderByDesc('created_at')
                    ->get();

                $balanceBroughtForward = $previousInvoices
                    ->map(fn ($invoice) => (float) $invoice->balance)
                    ->filter(fn ($balance) => $balance > 0)
                    ->sum();

                $number = $this->generateInvoiceNumber($business->id, $issueDate->toDateString());
                $description = sprintf('%s - %s %s', $charge->name, $issueDate->format('F'), $issueDate->year);
                $total = $amount + $balanceBroughtForward;

                $invoice = Invoice::create([
                    'business_id' => $business->id,
                    'resident_id' => $resident->id,
                    'service_charge_id' => $charge->id,
                    'number' => $number,
                    'issue_date' => $issueDate,
                    'due_date' => $dueDate,
                    'total' => $total,
                    'balance' => $total,
                    'status' => $total > 0 ? 'pending' : 'closed',
                    'notes' => $description,
                ]);

                if ($balanceBroughtForward > 0) {
                    $invoice->items()->create([
                        'business_id' => $business->id,
                        'service_charge_id' => $charge->id,
                        'description' => 'Balance brought forward',
                        'quantity' => 1,
                        'unit_price' => $balanceBroughtForward,
                        'line_total' => $balanceBroughtForward,
                    ]);
                }

                $invoice->items()->create([
                    'business_id' => $business->id,
                    'service_charge_id' => $charge->id,
                    'description' => $description,
                    'quantity' => 1,
                    'unit_price' => $amount,
                    'line_total' => $amount,
                ]);

                foreach ($previousInvoices as $previousInvoice) {
                    $balance = max(0, (float) $previousInvoice->balance);
                    $adjustment = min($balance, max(0, (float) $previousInvoice->total));

                    if ($adjustment > 0) {
                        InvoiceItem::create([
                            'business_id' => $business->id,
                            'invoice_id' => $previousInvoice->id,
                            'service_charge_id' => $charge->id,
                            'description' => 'Balance carried forward to ' . $invoice->number,
                            'quantity' => 1,
                            'unit_price' => -$adjustment,
                            'line_total' => -$adjustment,
                        ]);
                    }

                    $note = trim((string) $previousInvoice->notes);
                    $append = sprintf(
                        'Closed and carried forward to %s on %s.',
                        $invoice->number,
                        now()->format('d M Y'),
                    );
                    $note = $note !== '' ? ($note . "\n" . $append) : $append;

                    $previousInvoice->update([
                        'total' => max(0, (float) $previousInvoice->total - $adjustment),
                        'balance' => 0,
                        'status' => 'closed',
                        'notes' => $note,
                    ]);
                }

                $created++;
            }

            if ($created > 0) {
                $charge->advanceNextDueDate();
            }

            return $created;
        });
    }

    protected function generateInvoiceNumber(int $businessId, string $issueDate): string
    {
        $prefix = 'INV-' . date('Ymd', strtotime($issueDate)) . '-';

        $latest = Invoice::query()
            ->where('business_id', $businessId)
            ->where('number', 'like', $prefix . '%')
            ->orderByDesc('number')
            ->value('number');

        $sequence = 1;
        if ($latest) {
            $parts = explode('-', $latest);
            $sequence = (int) end($parts) + 1;
        }

        return $prefix . str_pad((string) $sequence, 3, '0', STR_PAD_LEFT);
    }
}
