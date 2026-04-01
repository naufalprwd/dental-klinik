<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Piutang</title>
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
            border-bottom: 3px solid #4e73df;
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
            color: #4e73df;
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
            background-color: #4e73df;
            color: white;
            padding: 12px 8px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #3d5da8;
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
            background-color: #28a745 !important;
            color: white;
            font-weight: bold;
        }
        .total-row td {
            border: 1px solid #1e7e34 !important;
        }
        .low-stock {
            background-color: #fff3cd !important;
        }
        .expired-soon {
            background-color: #f8d7da !important;
        }
        .legend {
            margin-top: 20px;
            padding: 12px;
            background-color: #e7f3ff;
            border-left: 4px solid #4e73df;
        }
        .legend p {
            margin: 5px 0;
            font-size: 11px;
        }
        .legend strong {
            color: #4e73df;
        }
        .footer {
            margin-top: 40px;
            padding-top: 15px;
            border-top: 2px solid #ddd;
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
        .summary-table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }
        .summary-table td {
            padding: 10px;
            border: 1px solid #ddd;
            font-weight: bold;
        }
        .summary-table td:first-child {
            background-color: #f8f9fc;
            width: 30%;
        }
        .summary-amount {
            background-color: #e3f2fd;
        }
        .summary-paid {
            background-color: #e8f5e9;
        }
        .summary-remaining {
            background-color: #ffebee;
        }
    </style>
</head>
<body>
    <div class="header-container">
        <div class="logo-section">
            <img src="{{ public_path('img/logo-dental2.jpeg') }}" alt="Logo Klinik" class="logo">
        </div>
        <div class="header-text">
            <h2>LAPORAN PIUTANG</h2>
            <p class="clinic-name">Dental Clinic Gigi Cynthia</p>
            <p class="clinic-info">Jl. Lintas Bono, Tlk. Meranti, Kab. Pelalawan, Riau</p>
            <p class="clinic-info">Telp - | HP: +6285171196822</p>
        </div>
    </div>

    <table class="info-table">
        <tr>
            <td><strong>Periode:</strong></td>
            <td>
                {{ $start_date ? \Carbon\Carbon::parse($start_date)->isoFormat('DD MMMM YYYY') : 'Semua' }} - 
                {{ $end_date ? \Carbon\Carbon::parse($end_date)->isoFormat('DD MMMM YYYY') : 'Semua' }}
            </td>
            <td><strong>Total Transaksi:</strong></td>
            <td>{{ $receivables->count() }} piutang</td>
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
                <th width="20%">Pasien</th>
                <th width="15%" class="text-right">Total Piutang</th>
                <th width="15%" class="text-right">Sudah Dibayar</th>
                <th width="15%" class="text-right">Sisa</th>
                <th width="15%" class="text-center">Jatuh Tempo</th>
                <th width="15%" class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @forelse($receivables as $receivable)
            <tr>
                <td class="text-center">{{ $no++ }}</td>
                <td>{{ $receivable->patient->first_name }} {{ $receivable->patient->last_name }}</td>
                <td class="text-right">Rp {{ number_format($receivable->amount, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($receivable->paid_amount, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($receivable->remaining_amount, 0, ',', '.') }}</td>
                <td class="text-center">{{ \Carbon\Carbon::parse($receivable->due_date)->isoFormat('DD/MM/YYYY') }}</td>
                <td class="text-center">
                    @if($receivable->status === 'paid')
                        <span class="status-paid">LUNAS</span>
                    @elseif($receivable->status === 'partial')
                        <span class="status-partial">SEBAGIAN</span>
                    @else
                        <span class="status-unpaid">BELUM BAYAR</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center" style="padding: 20px; color: #999;">
                    Tidak ada data piutang pada periode ini
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <table class="summary-table">
        <tr>
            <td>TOTAL TAGIHAN:</td>
            <td class="text-right summary-amount">Rp {{ number_format($total_amount ?? $receivables->sum('amount'), 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>TOTAL TERBAYAR:</td>
            <td class="text-right summary-paid">Rp {{ number_format($total_paid ?? $receivables->sum('paid_amount'), 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>SISA PIUTANG:</td>
            <td class="text-right summary-remaining">Rp {{ number_format($total_remaining ?? $receivables->sum('remaining_amount'), 0, ',', '.') }}</td>
        </tr>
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