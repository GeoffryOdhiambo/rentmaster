<?php

namespace App\Imports;

use App\Models\Reconciliation;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class ReconciliationsImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
{
    protected int $importedCount = 0;

    public function __construct(protected int $businessId, protected string $source = 'import')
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

            $amount = $this->numericValue($row['amount'] ?? $row['paid_in'] ?? $row['credit'] ?? null);
            if ($amount === null) {
                throw new \RuntimeException("Row {$rowNumber}: amount is required.");
            }
            if ($amount < 0) {
                throw new \RuntimeException("Row {$rowNumber}: amount must be at least 0.");
            }

            $occurredOnCell = $row['date'] ?? $row['occurred_on'] ?? $row['paid_on'] ?? null;
            $occurredOn = $this->dateValue($occurredOnCell);
            if (filled($occurredOnCell) && ! filled($occurredOn)) {
                throw new \RuntimeException("Row {$rowNumber}: date is not a valid date.");
            }

            $reference = $this->stringValue($row['reference'] ?? $row['receipt'] ?? $row['transaction_id'] ?? null);
            $name = $this->stringValue($row['name'] ?? $row['narration'] ?? $row['payer'] ?? null);
            $plotNumber = $this->stringValue($row['plot_number'] ?? $row['plot'] ?? null);

            Reconciliation::create([
                'business_id' => $this->businessId,
                'source' => $this->source,
                'status' => Reconciliation::STATUS_PENDING,
                'occurred_on' => $occurredOn,
                'amount' => $amount,
                'name' => $name,
                'reference' => $reference,
                'plot_number' => $plotNumber,
                'raw' => $row->toArray(),
            ]);

            $this->importedCount++;
        }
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

