<?php

namespace App\Exports;

use App\Models\Treatment;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TreatmentsExport implements FromCollection, WithHeadings, WithMapping
{
    protected $start_date;
    protected $end_date;

    public function __construct($start_date, $end_date)
    {
        $this->start_date = $start_date;
        $this->end_date = $end_date;
    }

    public function collection()
    {
        $query = Treatment::query();

        if ($this->start_date && $this->end_date) {
            $query->whereBetween('created_at', [$this->start_date, $this->end_date]);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Tindakan',
            'Deskripsi',
            'Biaya',
            'Tanggal'
        ];
    }

    public function map($treatment): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $treatment->name,
            $treatment->description,
            'Rp ' . number_format($treatment->cost, 0, ',', '.'),
            date('d/m/Y', strtotime($treatment->created_at))
        ];
    }
}