<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Inventaris</title>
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
    </style>
</head>
<body>
    <div class="header-container">
        <div class="logo-section">
            <img src="{{ public_path('img/logo-dental2.jpeg') }}" alt="Logo Klinik" class="logo">
        </div>
        <div class="header-text">
            <h2>LAPORAN INVENTARIS</h2>
            <p class="clinic-name">Dental Clinic Gigi Cynthia</p>
            <p class="clinic-info">Jl. Lintas Bono, Tlk. Meranti, Kab. Pelalawan, Riau</p>
            <p class="clinic-info">Telp: - | HP: +6285171196822</p>
        </div>
    </div>

    <table class="info-table">
        <tr>
            <td><strong>Total Item:</strong></td>
            <td>{{ $inventory->count() }} item</td>
            <td><strong>Total Nilai:</strong></td>
            <td>Rp {{ number_format($total_value, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td><strong>Tanggal Cetak:</strong></td>
            <td>{{ date('d/m/Y H:i:s') }}</td>
            <td><strong>Dicetak Oleh:</strong></td>
            <td>{{ auth()->user()->name }} {{ ucfirst(auth()->user()->role) }}</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th width="25%">Nama Item</th>
                <th width="15%">Kategori</th>
                <th width="12%" class="text-center">Jumlah</th>
                <th width="15%" class="text-right">Harga Satuan</th>
                <th width="15%" class="text-right">Total Nilai</th>
                <th width="13%" class="text-center">Kadaluarsa</th>
            </tr>
        </thead>
        <tbody>
            @php
                $no = 1;
                $today = now();
            @endphp
            @foreach($inventory as $item)
                @php
                    $rowClass = '';
                    $expiryDate = $item->expiration_date ? \Carbon\Carbon::parse($item->expiration_date) : null;
                    $daysUntilExpiry = $expiryDate ? $today->diffInDays($expiryDate, false) : 999;
                    
                    // Check if low stock
                    if ($item->quantity <= 10) {
                        $rowClass = 'low-stock';
                    }
                    
                    // Check if expired soon (overrides low-stock class)
                    if ($expiryDate && $daysUntilExpiry <= 30 && $daysUntilExpiry >= 0) {
                        $rowClass = 'expired-soon';
                    }
                    
                    $totalValue = $item->quantity * $item->unit_price;
                @endphp
                <tr class="{{ $rowClass }}">
                    <td class="text-center">{{ $no++ }}</td>
                    <td>{{ $item->item_name }}</td>
                    <td>{{ $item->supplier }}</td>
                    <td class="text-center">{{ $item->quantity }} {{ $item->unit }}</td>
                    <td class="text-right">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($totalValue, 0, ',', '.') }}</td>
                    <td class="text-center">
                        {{ $item->expiration_date ? \Carbon\Carbon::parse($item->expiration_date)->format('d/m/Y') : '-' }}
                    </td>
                </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="5" class="text-right"><strong>TOTAL NILAI INVENTARIS:</strong></td>
                <td colspan="2" class="text-right"><strong>Rp {{ number_format($total_value, 0, ',', '.') }}</strong></td>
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
                    {{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM Y') }}<br>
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