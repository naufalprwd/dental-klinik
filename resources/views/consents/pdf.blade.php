<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Informed Consent - {{ $consent->patient->first_name }} {{ $consent->patient->last_name }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12pt;
            line-height: 1.6;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 18pt;
            text-transform: uppercase;
        }
        .header h2 {
            margin: 5px 0 0 0;
            font-size: 14pt;
            font-weight: normal;
        }
        .content {
            margin: 20px 0;
        }
        .info-table {
            width: 100%;
            margin-bottom: 20px;
        }
        .info-table td {
            padding: 5px;
            vertical-align: top;
        }
        .info-table td:first-child {
            width: 30%;
            font-weight: bold;
        }
        .consent-content {
            text-align: justify;
            margin: 20px 0;
            padding: 15px;
            border: 1px solid #ddd;
            background-color: #f9f9f9;
        }
        .signature-section {
            margin-top: 50px;
        }
        .signature-box {
            display: inline-block;
            width: 45%;
            vertical-align: top;
            text-align: center;
        }
        .signature-box.right {
            float: right;
        }
        .signature-area {
            height: 100px;
            border-bottom: 1px solid #333;
            margin: 30px 0 10px 0;
            position: relative;
        }
        .signature-area img {
            max-width: 150px;
            max-height: 80px;
            position: absolute;
            bottom: 5px;
            left: 50%;
            transform: translateX(-50%);
        }
        .signature-name {
            font-weight: bold;
            margin-top: 5px;
        }
        .footer {
            margin-top: 50px;
            font-size: 10pt;
            color: #666;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Surat Persetujuan Tindakan Medis</h1>
        <h2>(Informed Consent)</h2>
    </div>

    <div class="content">
        <table class="info-table">
            <tr>
                <td>Nama Pasien</td>
                <td>: {{ $consent->patient->first_name }} {{ $consent->patient->last_name }}</td>
            </tr>
            <tr>
                <td>Tanggal Lahir</td>
                <td>: {{ $consent->patient->date_of_birth ? \Carbon\Carbon::parse($consent->patient->date_of_birth)->format('d F Y') : '-' }}</td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>: {{ $consent->patient->address ?? '-' }}</td>
            </tr>
            <tr>
                <td>No. Telepon</td>
                <td>: {{ $consent->patient->phone_number ?? '-' }}</td>
            </tr>
            <tr>
                <td>Jenis Perawatan</td>
                <td>: {{ $consent->treatment_type }}</td>
            </tr>
            <tr>
                <td>Tanggal Consent</td>
                <td>: {{ $consent->consent_date ? \Carbon\Carbon::parse($consent->consent_date)->format('d F Y') : '-' }}</td>
            </tr>
        </table>

        <div class="consent-content">
            <strong>PERSETUJUAN:</strong><br>
            Saya yang bertanda tangan di bawah ini menyatakan bahwa saya telah menerima penjelasan
            yang cukup dan dapat dipahami mengenai: <br><br>

            1. Diagnosa dan kondisi kesehatan gigi saya saat ini <br>
            2. Rencana dan jenis perawatan/tindakan yang akan dilakukan <br>
            3. Risiko dan kemungkinan komplikasi dari tindakan tersebut <br>
            4. Alternatif tindakan yang tersedia beserta risiko dan manfaatnya<br>
            5. Kemungkinan tidak dilakukan tindakan beserta risikonya <br><br>

            PERNYATAAN PASIEN <br>
            Dengan ini saya menyatakan bahwa: <br> <br>

            1. Telah memahami informasi yang diberikan oleh dokter gigi <br>
            2. Telah diberi kesempatan untuk bertanya dan menerima jawabannya <br>
            3. Memberikan persetujuan secara sadar dan tanpa paksaan <br>
            4. Mengizinkan data rekam medis disimpan dan digunakan sesuai regulasi Kemenkes dan Kominfo <br>
            {{ $consent->content }}
        </div>

        @if($consent->notes)
        <p><strong>Catatan:</strong><br>{{ $consent->notes }}</p>
        @endif

        @if($consent->witness_name)
        <p><strong>Nama Saksi:</strong> {{ $consent->witness_name }}</p>
        @endif

        <div class="signature-section">
            <div class="signature-box">
                <p>Pasien / Wali,</p>
                <div class="signature-area">
                    <!-- Kosong untuk tanda tangan fisik -->
                </div>
                <div class="signature-name">
                    ( {{ $consent->patient->first_name }} {{ $consent->patient->last_name }} )
                </div>
            </div>

            <div class="signature-box right">
                <p>Dokter,</p>
                <div class="signature-area">
                    @if($consent->doctor_signature)
                        <img src="{{ public_path($consent->doctor_signature) }}" alt="Tanda Tangan Dokter">
                    @endif
                </div>
                <div class="signature-name">
                    ( {{ auth()->user()->name }}{{ ucfirst(auth()->user()->role) }} )
                </div>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>Dokumen ini dicetak pada {{ \Carbon\Carbon::now()->format('d F Y H:i') }}</p>
    </div>
</body>
</html>