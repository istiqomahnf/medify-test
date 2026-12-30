<?php

namespace App\Exports;

use App\Models\MasterItem;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MasterItemExport implements FromQuery, WithHeadings, WithMapping
{
    public function query()
    {
        return MasterItem::query();
    }

    public function headings(): array
    {
        return [
            'No',
            'Kode',
            'Nama',
            'Harga Beli',
            'Supplier',
            'Created At',
        ];
    }

    public function map($employee): array
    {
        static $no = 0;

        return [
            ++$no,
            $employee->kode,
            $employee->nama,
            $employee->harga_beli,
            $employee->supplier,
            $employee->created_at->format('Y-m-d'),
        ];
    }
}