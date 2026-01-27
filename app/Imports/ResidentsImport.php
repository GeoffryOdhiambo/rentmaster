<?php

namespace App\Imports;

use App\Models\Business;
use App\Models\Resident;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class ResidentsImport implements ToCollection, WithHeadingRow, SkipsEmptyRows, WithValidation
{
    protected ?int $maxUnits = null;
    protected int $startingCount = 0;
    protected int $addedCount = 0;

    public function __construct(protected ?int $businessId = null)
    {
        if ($this->businessId) {
            $business = Business::query()->with('plan')->find($this->businessId);
            $this->maxUnits = $business?->maxResidentialUnits();
            $this->startingCount = Resident::query()->where('business_id', $this->businessId)->count();
        }
    }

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
            $idNumber = $this->stringValue($row['id_number'] ?? $row['id_no'] ?? $row['national_id'] ?? null);
            $plotNumber = $this->stringValue($row['plot_number'] ?? null);
            $alternativePhone = $this->stringValue($row['alternative_phone'] ?? $row['alt_phone'] ?? $row['alternate_phone'] ?? $row['alternative_mobile'] ?? $row['alternate_mobile'] ?? $row['mobile_2'] ?? null);

            if ($receiptNumber) {
                $match = ['receipt_number' => $receiptNumber];
            } elseif ($idNumber) {
                $match = ['id_number' => $idNumber];
            } else {
                $match = ['name' => $row['name'], 'plot_number' => $plotNumber];
            }

            $match['business_id'] = $this->businessId;

            $exists = Resident::query()->where($match)->exists();

            if (! $exists && $this->maxUnits !== null) {
                $nextTotal = $this->startingCount + $this->addedCount + 1;
                if ($nextTotal > $this->maxUnits) {
                    throw new \RuntimeException(sprintf('Plan limit reached (%d residential unit%s).', $this->maxUnits, $this->maxUnits === 1 ? '' : 's'));
                }
            }

            Resident::updateOrCreate($match, [
                'name' => $row['name'],
                'amount' => $this->numericValue($row['amount'] ?? null),
                'plot_number' => $plotNumber,
                'mobile_number' => $this->stringValue($row['mobile_no'] ?? $row['mobile'] ?? $row['mobile_number'] ?? null),
                'alternative_phone' => $alternativePhone,
                'email' => $this->stringValue($row['email'] ?? null),
                'receipt_number' => $receiptNumber,
                'id_number' => $idNumber,
                'business_id' => $this->businessId,
            ]);

            if (! $exists) {
                $this->addedCount++;
            }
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
