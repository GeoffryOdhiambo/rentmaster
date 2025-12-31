<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ReconciliationsImportTemplateExport implements FromArray, WithHeadings
{
    public function headings(): array
    {
        return [
            'date',
            'amount',
            'reference',
            'name',
            'plot_number',
        ];
    }

    public function array(): array
    {
        return [[
            now()->toDateString(),
            2500,
            'QKH12345X',
            'Sample Payer',
            'A503',
        ]];
    }
}

