<?php

namespace App\Imports;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Resident;
use App\Models\ServiceCharge;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class PaymentsImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
{
    protected int $importedCount = 0;

    public function __construct(protected int $businessId)
    {
    }

    public function importedCount(): int
    {
        return $this->importedCount;
    }

    public function collection(Collection $rows): void
    {
        foreach ($rows as $index => $row) {
            $rowNumber = $index + 2;

            $plotNumber = $this->stringValue($row['plot_number'] ?? $row['plot'] ?? null);
            if (! filled($plotNumber)) {
                throw new \RuntimeException("Row {$rowNumber}: plot_number is required.");
            }

            $resident = Resident::query()
                ->where('business_id', $this->businessId)
                ->where('plot_number', $plotNumber)
                ->first();

            if (! $resident) {
                throw new \RuntimeException("Row {$rowNumber}: no resident found for plot_number \"{$plotNumber}\".");
            }

            $chargeInput = $this->stringValue($row['service_charge'] ?? $row['charge'] ?? $row['service_charge_id'] ?? $row['charge_id'] ?? null);
            if (! filled($chargeInput)) {
                throw new \RuntimeException("Row {$rowNumber}: service_charge is required (name, code, or ID).");
            }

            $serviceCharge = $this->resolveServiceCharge($chargeInput);
            if (! $serviceCharge) {
                throw new \RuntimeException("Row {$rowNumber}: service charge not found for \"{$chargeInput}\".");
            }

            $amount = $this->numericValue($row['amount'] ?? null);
            if ($amount === null) {
                throw new \RuntimeException("Row {$rowNumber}: amount is required.");
            }
            if ($amount < 0) {
                throw new \RuntimeException("Row {$rowNumber}: amount must be at least 0.");
            }

            $paidOnCell = $row['paid_on'] ?? $row['date'] ?? null;
            $paidOn = $this->dateValue($paidOnCell);
            if (filled($paidOnCell) && ! filled($paidOn)) {
                throw new \RuntimeException("Row {$rowNumber}: paid_on is not a valid date.");
            }
            $paidOn = $paidOn ?? now()->toDateString();

            $reference = $this->stringValue($row['reference'] ?? $row['receipt'] ?? null);
            if ($reference !== null && strlen($reference) > 255) {
                throw new \RuntimeException("Row {$rowNumber}: reference must not exceed 255 characters.");
            }

            $method = $this->stringValue($row['method'] ?? $row['payment_method'] ?? null);
            if ($method !== null && strlen($method) > 100) {
                throw new \RuntimeException("Row {$rowNumber}: method must not exceed 100 characters.");
            }

            $notes = $this->stringValue($row['notes'] ?? null);

            $invoiceNumberCell = $this->stringValue($row['invoice_number'] ?? $row['invoice'] ?? null);
            $invoiceIdCell = $this->stringValue($row['invoice_id'] ?? null);

            $invoice = $this->resolveInvoice($invoiceNumberCell, $invoiceIdCell);
            if ((filled($invoiceNumberCell) || filled($invoiceIdCell)) && ! $invoice) {
                throw new \RuntimeException("Row {$rowNumber}: invoice not found (check invoice_number or invoice_id).");
            }

            if ($invoice && $invoice->resident_id !== $resident->id) {
                throw new \RuntimeException("Row {$rowNumber}: invoice {$invoice->number} does not belong to plot_number \"{$plotNumber}\".");
            }

            Payment::create([
                'business_id' => $this->businessId,
                'resident_id' => $resident->id,
                'service_charge_id' => $serviceCharge->id,
                'amount' => $amount,
                'paid_on' => $paidOn,
                'reference' => $reference,
                'method' => $method,
                'notes' => $notes,
                'invoice_id' => $invoice?->id,
            ]);

            if ($invoice) {
                $this->syncInvoiceBalance($invoice);
            }

            $this->importedCount++;
        }
    }

    protected function resolveServiceCharge(string $input): ?ServiceCharge
    {
        $input = Str::of($input)->trim()->squish()->value();

        $query = ServiceCharge::query()->where('business_id', $this->businessId);

        if (is_numeric($input)) {
            return $query->whereKey((int) $input)->first();
        }

        $needle = Str::of($input)
            ->before('(')
            ->trim()
            ->lower()
            ->value();

        return $query
            ->where(function ($q) use ($needle) {
                $q->whereRaw('LOWER(code) = ?', [$needle])
                    ->orWhereRaw('LOWER(name) = ?', [$needle]);
            })
            ->first();
    }

    protected function resolveInvoice(?string $invoiceNumber, ?string $invoiceId): ?Invoice
    {
        if (! filled($invoiceNumber) && ! filled($invoiceId)) {
            return null;
        }

        $query = Invoice::query()->where('business_id', $this->businessId);

        if (filled($invoiceId) && is_numeric($invoiceId)) {
            return $query->whereKey((int) $invoiceId)->first();
        }

        if (! filled($invoiceNumber)) {
            return null;
        }

        return $query->where('number', $invoiceNumber)->first();
    }

    protected function syncInvoiceBalance(Invoice $invoice): void
    {
        if ((string) $invoice->status === 'closed') {
            return;
        }

        $paid = Payment::query()
            ->where('business_id', $this->businessId)
            ->where('invoice_id', $invoice->id)
            ->sum('amount');

        $invoice->update([
            'balance' => ($newBalance = max(0, (float) $invoice->total - (float) $paid)),
            'status' => $newBalance <= 0 ? 'closed' : 'pending',
        ]);
    }

    protected function numericValue(mixed $value): ?float
    {
        if (! filled($value)) {
            return null;
        }

        if (is_numeric($value)) {
            return (float) $value;
        }

        $normalized = preg_replace('/[^\d\.\-]/', '', (string) $value);

        if (! filled($normalized)) {
            return null;
        }

        return (float) $normalized;
    }

    protected function dateValue(mixed $value): ?string
    {
        if (! filled($value)) {
            return null;
        }

        if ($value instanceof \DateTimeInterface) {
            return Carbon::instance($value)->toDateString();
        }

        if (is_numeric($value)) {
            try {
                return Carbon::instance(ExcelDate::excelToDateTimeObject((float) $value))->toDateString();
            } catch (\Throwable) {
                return null;
            }
        }

        try {
            return Carbon::parse((string) $value)->toDateString();
        } catch (\Throwable) {
            return null;
        }
    }

    protected function stringValue(mixed $value): ?string
    {
        $value = is_string($value) ? trim($value) : $value;

        return filled($value) ? Str::of($value)->squish()->value() : null;
    }
}
