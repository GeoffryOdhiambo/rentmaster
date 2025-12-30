<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PaymentsImportTemplateExport implements FromArray, WithHeadings
{
    public function __construct(
        protected ?string $sampleCharge = null,
        protected ?string $sampleMethod = null,
    ) {
    }

    public function headings(): array
    {
        return [
            'plot_number',
            'service_charge',
            'amount',
            'paid_on',
            'reference',
            'method',
            'notes',
            'invoice_number',
        ];
    }

    public function array(): array
    {
        return [[
            'A503',
            $this->sampleCharge ?? 'Renewal fee',
            1000,
            now()->toDateString(),
            'QKH12345X',
            $this->sampleMethod ?? 'M-Pesa Paybill 522522',
            'Optional notes',
            '',
        ]];
    }
}

