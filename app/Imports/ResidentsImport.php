<?php

namespace App\Imports;

use App\Models\Resident;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class ResidentsImport implements ToCollection, WithHeadingRow, SkipsEmptyRows, WithValidation
{
    /**
     * Handle the imported rows.
     */
    public function collection(Collection $rows): void
    {
        foreach ($rows as $row) {
            if (!filled($row['name'] ?? null)) {
                continue;
            }

            $receiptNumber = $this->stringValue($row['receipt_no'] ?? $row['receipt_number'] ?? null);
            $plotNumber = $this->stringValue($row['plot_number'] ?? null);

            $match = $receiptNumber
                ? ['receipt_number' => $receiptNumber]
                : ['name' => $row['name'], 'plot_number' => $plotNumber];

            Resident::updateOrCreate($match, [
                'name' => $row['name'],
                'amount' => $this->numericValue($row['amount'] ?? null),
                'plot_number' => $plotNumber,
                'mobile_number' => $this->stringValue($row['mobile_no'] ?? $row['mobile'] ?? $row['mobile_number'] ?? null),
                'email' => $this->stringValue($row['email'] ?? null),
                'receipt_number' => $receiptNumber,
            ]);
        }
    }

    /**
     * Validation rules for each row.
     */
    public function rules(): array
    {
        return [
            '*.name' => 'required|string|max:255',
        ];
    }

    protected function numericValue(mixed $value): float
    {
        if (is_null($value)) {
            return 0;
        }

        $normalized = preg_replace('/[^\d\.\-]/', '', (string) $value);

        return (float) ($normalized ?: 0);
    }

    protected function stringValue(mixed $value): ?string
    {
        $value = is_string($value) ? trim($value) : $value;

        return filled($value) ? Str::of($value)->squish()->value() : null;
    }
}
