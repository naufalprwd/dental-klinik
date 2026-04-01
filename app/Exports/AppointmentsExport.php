<?php

namespace App\Exports;

use App\Models\Appointment;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AppointmentsExport implements FromCollection, WithHeadings, WithMapping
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
        $query = Appointment::with('patient');

        if ($this->start_date && $this->end_date) {
            $query->whereBetween('appointment_date', [$this->start_date, $this->end_date]);
        }

        if ($this->status) {
            $query->where('status', $this->status);
        }

        return $query->orderBy('appointment_date', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Pasien',
            'Tanggal',
            'No Antrian',
            'Keluhan',
            'Status'
        ];
    }

    public function map($appointment): array
    {
        static $no = 0;
        $no++;

        $statusLabels = [
            'pending' => 'Pending',
            'confirmed' => 'Dikonfirmasi',
            'scheduled' => 'Terjadwal',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan'
        ];

        return [
            $no,
            $appointment->patient->first_name . ' ' . $appointment->patient->last_name,
            \Carbon\Carbon::parse($appointment->appointment_date)->format('d/m/Y'),
            $appointment->queue_number ?? '-',
            $appointment->notes ?? '-',
            $statusLabels[$appointment->status] ?? ucfirst($appointment->status)
        ];
    }
}