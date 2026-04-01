<?php

namespace App\Exports;

use App\Models\Receivable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ReceivablesExport implements FromCollection, WithHeadings, WithMapping
{
    protected $start_date;
    protected $end_date;
    protected $status;

    public function __construct($start_date, $end_date, $status = null)
    {
        $this->start_date = $start_date;
        $this->end_date = $end_date;
        $this->status = $status;
    }

    public function collection()
    {
        $query = Receivable::with('patient');

        if ($this->start_date && $this->end_date) {
            $query->whereBetween('due_date', [$this->start_date, $this->end_date]);
        }

        if ($this->status) {
            $query->where('status', $this->status);
        }

        return $query->orderBy('due_date', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Pasien',
            'Total Tagihan',
            'Terbayar',
            'Sisa',
            'Jatuh Tempo',
            'Status'
        ];
    }

    public function map($receivable): array
    {
        static $no = 0;
    $no++;

    return [
        $no,
        $receivable->patient->first_name . ' ' . $receivable->patient->last_name,
        'Rp ' . number_format($receivable->amount, 0, ',', '.'),
        'Rp ' . number_format($receivable->paid_amount, 0, ',', '.'),
        'Rp ' . number_format($receivable->remaining_amount, 0, ',', '.'),
        \Carbon\Carbon::parse($receivable->due_date)->isoFormat('D MMMM Y'), // FORMAT YANG SAMA
        ucfirst($receivable->status)
    ];
    }
}