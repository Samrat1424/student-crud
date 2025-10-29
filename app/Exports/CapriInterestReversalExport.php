<?php

namespace App\Exports;

use App\Models\YourModel;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CapriInterestReversalExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return YourModel::all();  // or whatever query you need
    }

    public function headings(): array
    {
        return [
            'Column A',
            'Column B',
            // etc
        ];
    }
}
