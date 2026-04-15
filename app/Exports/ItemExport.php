<?php

namespace App\Exports;

use App\Models\Item;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Carbon\Carbon;

class ItemExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Item::with('category')->get()->map(function ($item) {
            return [
                'category' => $item->category->name ?? '-',
                'name' => $item->name,
                'total' => $item->total,
                'repair' => $item->repair == 0 ? '-' : $item->repair,
                'updated_at' => Carbon::parse($item->updated_at)->format('M d, Y')
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Category',
            'Name',
            'Total',
            'Repair',
            'Last Updated'
        ];
    }
}