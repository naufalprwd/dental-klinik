<?php

namespace App\Exports;

use App\Models\Inventory;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class InventoryExport implements FromCollection, WithHeadings, WithMapping
{
    protected $low_stock;
    protected $expired_soon;

    public function __construct($low_stock = null, $expired_soon = null)
    {
        $this->low_stock = $low_stock;
        $this->expired_soon = $expired_soon;
    }

    public function collection()
    {
        $query = Inventory::query();

        if ($this->low_stock) {
            $query->where('quantity', '<=', 10);
        }

        if ($this->expired_soon) {
            $query->whereDate('expiration_date', '<=', now()->addDays(30));
        }

        return $query->orderBy('item_name', 'asc')->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Item',
            'Kategori',
            'Jumlah',
            'Harga Satuan',
            'Total Nilai',
            'Tanggal Kadaluarsa'
        ];
    }

    public function map($item): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $item->item_name,
            $item->category,
            $item->quantity . ' ' . $item->unit,
            'Rp ' . number_format($item->unit_price, 0, ',', '.'),
            'Rp ' . number_format($item->quantity * $item->unit_price, 0, ',', '.'),
            $item->expiration_date ? date('d/m/Y', strtotime($item->expiration_date)) : '-'
        ];
    }
}