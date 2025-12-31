<?php

namespace App\Support\Billing;

use App\Models\Business;
use App\Models\Invoice;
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

                $number = $this->generateInvoiceNumber($business->id, $issueDate->toDateString());
                $description = sprintf('%s - %s %s', $charge->name, $issueDate->format('F'), $issueDate->year);

                $invoice = Invoice::create([
                    'business_id' => $business->id,
                    'resident_id' => $resident->id,
                    'service_charge_id' => $charge->id,
                    'number' => $number,
                    'issue_date' => $issueDate,
                    'due_date' => $dueDate,
                    'total' => $amount,
                    'balance' => $amount,
                    'status' => 'issued',
                    'notes' => $description,
                ]);

                $invoice->items()->create([
                    'business_id' => $business->id,
                    'service_charge_id' => $charge->id,
                    'description' => $description,
                    'quantity' => 1,
                    'unit_price' => $amount,
                    'line_total' => $amount,
                ]);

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

