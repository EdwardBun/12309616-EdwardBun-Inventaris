<?php

namespace App\Exports;

use App\Models\Lending;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LendingExport implements FromCollection, WithHeadings
{
    protected $lendings;

    public function __construct($lendings)
    {
        $this->lendings = $lendings;
    }

    public function collection()
    {
        return $this->lendings->flatMap(function ($lending) {

            return $lending->details->map(function ($detail) use ($lending) {

                return [
                    'item' => $detail->item->name,
                    'total' => $detail->quantity,
                    'name' => $lending->borrower_name,
                    'notes' => $lending->notes,
                    'date' => Carbon::parse($lending->lending_date)->format('M d, Y'),
                    'return_date' => $lending->return_date
                        ? Carbon::parse($lending->return_date)->format('M d, Y')
                        : '-',
                    'edited_by' => $lending->user->name ?? '-'
                ];
            });

        });
    }

    public function headings(): array
    {
        return [
            'Item',
            'Total',
            'Name',
            'Ket.',
            'Date',
            'Return Date',
            'Edited By'
        ];
    }
}   
