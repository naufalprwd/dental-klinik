<?php

namespace App\Exports;

use App\Models\Expense;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ExpensesExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected $start_date;
    protected $end_date;
    protected $category;

    public function __construct($start_date = null, $end_date = null, $category = null)
    {
        $this->start_date = $start_date;
        $this->end_date = $end_date;
        $this->category = $category;
    }

    public function collection()
    {
        $query = Expense::query();

        if ($this->start_date && $this->end_date) {
            $query->whereBetween('expense_date', [$this->start_date, $this->end_date]);
        }

        if ($this->category) {
            $query->where('category', $this->category);
        }

        return $query->orderBy('expense_date', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Kategori',
            'Tanggal',
            'Deskripsi',
            'Jumlah'
        ];
    }

    public function map($expense): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $expense->category,
            \Carbon\Carbon::parse($expense->expense_date)->isoFormat('DD MMMM YYYY'),
            $expense->description,
            'Rp ' . number_format($expense->amount, 0, ',', '.')
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

    public function title(): string
    {
        return 'Laporan Pengeluaran';
    }
}