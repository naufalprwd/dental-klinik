<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Kunjungan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 20px;
        }
        .header-container {
            display: table;
            width: 100%;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 3px solid #3498db;
        }
        .logo-section {
            display: table-cell;
            width: 100px;
            vertical-align: middle;
        }
        .logo {
            width: 80px;
            height: 80px;
            object-fit: contain;
        }
        .header-text {
            display: table-cell;
            vertical-align: middle;
            text-align: center;
            padding-left: 20px;
        }
        .header-text h2 {
            margin: 0 0 10px 0;
            color: #3498db;
            font-size: 26px;
            font-weight: bold;
        }
        .header-text .clinic-name {
            margin: 5px 0;
            color: #333;
            font-size: 14px;
            font-weight: 600;
        }
        .header-text .clinic-info {
            margin: 5px 0;
            color: #666;
            font-size: 10px;
        }
        .info-table {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }
        .info-table td {
            padding: 8px 10px;
            border: 1px solid #ddd;
        }
        .info-table td:nth-child(odd) {
            background-color: #f8f9fc;
            font-weight: bold;
            width: 20%;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table.data-table th {
            background-color: #3498db;
            color: white;
            padding: 12px 8px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #2980b9;
        }
        table.data-table td {
            padding: 10px 8px;
            border: 1px solid #ddd;
        }
        table.data-table tbody tr:nth-child(even) {
            background-color: #f8f9fc;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .total-row {
            background-color: #3498db !important;
            color: white;
            font-weight: bold;
        }
        .total-row td {
            border: 1px solid #2980b9 !important;
        }
        .status-scheduled {
            background-color: #ffc107;
            color: #333;
            padding: 4px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
            display: inline-block;
        }
        .status-completed {
            background-color: #28a745;
            color: white;
            padding: 4px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
            display: inline-block;
        }
        .status-cancelled {
            background-color: #dc3545;
            color: white;
            padding: 4px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
            display: inline-block;
        }
        .footer {
            margin-top: 40px;
            padding-top: 15px;
            border-top: 2px solid #3498db;
        }
        .footer-info {
            width: 100%;
            border-collapse: collapse;
        }
        .footer-info td {
            padding: 5px 0;
            vertical-align: top;
            font-size: 10px;
            color: #666;
        }
        .footer-info td:first-child {
            width: 50%;
        }
        .footer-info td:last-child {
            width: 50%;
            text-align: right;
        }
        .footer-info strong {
            color: #333;
            font-size: 11px;
        }
        .footer-note {
            text-align: center;
            margin-top: 20px;
            font-size: 9px;
            color: #999;
            font-style: italic;
        }
        .status-pending {
            background-color: #ffc107;
            color: #333;
            padding: 4px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
            display: inline-block;
        }
        .status-confirmed {
            background-color: #17a2b8;
            color: white;
            padding: 4px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
            display: inline-block;
        }
        .status-scheduled {
            background-color: #007bff;
            color: white;
            padding: 4px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
            display: inline-block;
        }
        .status-completed {
            background-color: #28a745;
            color: white;
            padding: 4px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
            display: inline-block;
        }
        .status-cancelled {
            background-color: #dc3545;
            color: white;
            padding: 4px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="header-container">
        <div class="logo-section">
            <img src="{{ public_path('img/logo-dental2.jpeg') }}" alt="Logo Klinik" class="logo">
        </div>
        <div class="header-text">
            <h2>LAPORAN KUNJUNGAN</h2>
            <p class="clinic-name">Dental Clinic Gigi Cynthia</p>
            <p class="clinic-info">Jl. Lintas Bono, Tlk. Meranti, Kab. Pelalawan, Riau</p>
            <p class="clinic-info">Telp: - | HP: +6285171196822</p>
        </div>
    </div>

    <table class="info-table">
        <tr>
            <td><strong>Periode:</strong></td>
            <td>
                {{ $start_date ? \Carbon\Carbon::parse($start_date)->isoFormat('DD MMMM YYYY') : 'Semua' }} - 
                {{ $end_date ? \Carbon\Carbon::parse($end_date)->isoFormat('DD MMMM YYYY') : 'Semua' }}
            </td>
            <td><strong>Total Kunjungan:</strong></td>
            <td>{{ $appointments->count() }} kunjungan</td>
        </tr>
        <tr>
            <td><strong>Tanggal Cetak:</strong></td>
            <td>{{ \Carbon\Carbon::now()->isoFormat('DD MMMM YYYY HH:mm:ss') }}</td>
            <td><strong>Dicetak Oleh:</strong></td>
            <td>{{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th width="25%">Pasien</th>
                <th width="15%" class="text-center">Tanggal</th>
                <th width="12%" class="text-center">No Antrian</th>
                <th width="28%">Keluhan</th>
                <th width="15%" class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @forelse($appointments as $appointment)
            <tr>
                <td class="text-center">{{ $no++ }}</td>
                <td>{{ $appointment->patient->first_name }} {{ $appointment->patient->last_name }}</td>
                <td class="text-center">{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('d/m/Y') }}</td>
                <td class="text-center">{{ $appointment->queue_number ?? '-' }}</td>
                <td>{{ $appointment->notes ?? '-' }}</td>
                <td class="text-center">
                    @if($appointment->status === 'pending')
                        <span class="status-pending">PENDING</span>
                    @elseif($appointment->status === 'confirmed')
                        <span class="status-confirmed">DIKONFIRMASI</span>
                    @elseif($appointment->status === 'scheduled')
                        <span class="status-scheduled">TERJADWAL</span>
                    @elseif($appointment->status === 'completed')
                        <span class="status-completed">SELESAI</span>
                    @elseif($appointment->status === 'cancelled')
                        <span class="status-cancelled">DIBATALKAN</span>
                    @else
                        <span class="status-pending">{{ strtoupper($appointment->status) }}</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center" style="padding: 20px; color: #999;">
                    Tidak ada data kunjungan pada periode ini
                </td>
            </tr>
            @endforelse
            <tr class="total-row">
                <td colspan="6" class="text-center"><strong>TOTAL KUNJUNGAN: {{ $appointments->count() }} kunjungan</strong></td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <table class="footer-info">
            <tr>
                <td>
                    <strong>Dicetak oleh:</strong><br><br><br>
                    {{ auth()->user()->name }}<br>
                    {{ ucfirst(auth()->user()->role) }}
                </td>
                <td>
                    <strong>Tanggal & Waktu Cetak:</strong><br>
                    {{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM YYYY') }}<br>
                    {{ \Carbon\Carbon::now()->format('H:i:s') }} WIB
                </td>
            </tr>
        </table>
        <p class="footer-note">
            Dokumen ini dicetak secara otomatis oleh Sistem Manajemen Dental Clinic Gigi Cynthia
        </p>
    </div>
</body>
</html>