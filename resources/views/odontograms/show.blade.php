@extends('layouts.app')

@section('title', 'Detail Odontogram')

@push('style')
<!-- CSS Libraries -->
<style>
canvas {
    border: 1px solid #a9a9a9;
    display: block;
    margin: 0 auto;
    max-width: 100%;
    cursor: default !important;
}

.odontogram-wrapper {
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 20px;
    overflow-x: auto;
}

.alert-geometry {
    max-height: 400px;
    overflow-y: auto;
    font-size: 12px;
    background-color: #f8f9fa;
}

#geometry-data {
    margin: 0;
    white-space: pre-wrap;
    font-family: 'Courier New', monospace;
    font-size: 12px;
}

.patient-info-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 20px;
}

.patient-info-card h5 {
    color: white;
    margin-bottom: 15px;
    font-weight: 600;
}

.patient-info-card .info-item {
    margin-bottom: 10px;
}

.patient-info-card .info-item strong {
    display: inline-block;
    min-width: 120px;
}

.legend-item {
    padding: 8px;
    border-bottom: 1px solid #f0f0f0;
    font-size: 13px;
}

.legend-item:last-child {
    border-bottom: none;
}

.legend-color {
    display: inline-block;
    width: 20px;
    height: 20px;
    margin-right: 10px;
    border: 1px solid #333;
    vertical-align: middle;
}

@media (max-width: 768px) {
    canvas {
        width: 100% !important;
        height: auto !important;
    }
}
</style>
@endpush

@section('main')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Detail Odontogram</h1>
            <div class="section-header-button">
                <a href="{{ route('odontograms.edit', $odontogram->id) }}" class="btn btn-primary">
                    <i class="fas fa-edit"></i> Edit
                </a>
            </div>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
                <div class="breadcrumb-item"><a href="{{ route('odontograms.index') }}">Odontogram</a></div>
                <div class="breadcrumb-item">Detail</div>
            </div>
        </div>

        <div class="section-body">
            <div class="row">
                <!-- Left Column - Odontogram Diagram -->
                <div class="col-lg-8 col-md-12">
                    <!-- Odontogram Diagram Card -->
                    <div class="card">
                        <div class="card-header">
                            <h4><i class="fas fa-tooth"></i> Diagram Odontogram</h4>
                        </div>
                        <div class="card-body p-0">
                            <div class="odontogram-wrapper">
                                <canvas id="odontogram">
                                    Browser anda tidak support canvas, silahkan update browser anda.
                                </canvas>
                            </div>
                        </div>
                        <div class="card-footer">
                            <a href="{{ route('odontograms.edit', $odontogram->id) }}" class="btn btn-primary">
                                <i class="fas fa-edit"></i> Edit Odontogram
                            </a>
                            <a href="{{ route('odontograms.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                            <form action="{{ route('odontograms.destroy', $odontogram->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus odontogram ini?')">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Notes Card -->
                    @if($odontogram->notes)
                    <div class="card">
                        <div class="card-header">
                            <h4><i class="fas fa-sticky-note"></i> Catatan</h4>
                        </div>
                        <div class="card-body">
                            <p class="mb-0">{{ $odontogram->notes }}</p>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Right Column - Patient Info & Data -->
                <div class="col-lg-4 col-md-12">
                    <!-- Patient Info Card -->
                    <div class="card">
                        <div class="card-body p-0">
                            <div class="patient-info-card">
                                <h5><i class="fas fa-user"></i> Informasi Pasien</h5>
                                <div class="info-item">
                                    <strong>Nama:</strong>
                                    {{ $odontogram->patient->first_name }} {{ $odontogram->patient->last_name }}
                                </div>
                                <div class="info-item">
                                    <strong>No. Rekam Medis:</strong>
                                    {{ $odontogram->patient->id ?? '-' }}
                                </div>
                                <div class="info-item">
                                    <strong>Tanggal Lahir:</strong>
                                    {{ \Carbon\Carbon::parse($odontogram->patient->date_of_birth)->format('d/m/Y') }}
                                </div>
                                <div class="info-item">
                                    <strong>Telepon:</strong>
                                    {{ $odontogram->patient->phone_number ?? '-' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Data Gigi Card -->
                    <div class="card">
                        <div class="card-header">
                            <h4><i class="fas fa-eye"></i> Data Gigi Terdaftar</h4>
                        </div>
                        <div class="card-body">
                            <div id="geometry-preview" class="alert alert-geometry mb-0">
                                <pre id="geometry-data">Memuat data...</pre>
                            </div>
                        </div>
                    </div>

                    <!-- Legend Card -->
                    <div class="card">
                        <div class="card-header">
                            <h4><i class="fas fa-palette"></i> Legenda Warna</h4>
                        </div>
                        <div class="card-body p-0">
                            <div class="legend-item">
                                <span class="legend-color" style="background: #222;"></span>
                                <strong>AMF:</strong> Tambalan Amalgam
                            </div>
                            <div class="legend-item">
                                <span class="legend-color" style="background: #29b522;"></span>
                                <strong>COF:</strong> Tambalan Composite
                            </div>
                            <div class="legend-item">
                                <span class="legend-color" style="background: #9c27b0;"></span>
                                <strong>FIS:</strong> Fissure Sealant
                            </div>
                            <div class="legend-item">
                                <span class="legend-color" style="background: #2196F3;"></span>
                                <strong>CARIES:</strong> Karies
                            </div>
                            <div class="legend-item">
                                <span class="legend-color" style="background: #FF9800;"></span>
                                <strong>RRX:</strong> Sisa Akar
                            </div>
                        </div>
                    </div>

                    <!-- Timestamp Card -->
                    <div class="card">
                        <div class="card-header">
                            <h4><i class="fas fa-calendar"></i> Informasi Waktu</h4>
                        </div>
                        <div class="card-body">
                            <small>
                                <strong>Dibuat:</strong><br>
                                {{ $odontogram->created_at->format('d F Y, H:i') }} WIB<br><br>
                                <strong>Terakhir Diperbarui:</strong><br>
                                {{ $odontogram->updated_at->format('d F Y, H:i') }} WIB
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<!-- JS Libraries -->
<script src="{{ asset('js/jquery.odontogram.js') }}"></script>

<script>
$(function() {
    // Initialize Odontogram in read-only mode
    $("#odontogram").odontogram('init', {
        width: "800px",
        height: "400px"
    });

    // Load existing data
    var toothDataJson = @json($odontogram->tooth_data);
    
    if (toothDataJson) {
        try {
            var geometryData = typeof toothDataJson === 'string' ? JSON.parse(toothDataJson) : toothDataJson;
            
            if (geometryData && typeof geometryData === 'object') {
                $("#odontogram").odontogram('setGeometry', geometryData);
                
                // Update preview
                var preview = 'Data Gigi:\n\n';
                var count = 0;
                for (var key in geometryData) {
                    if (geometryData[key] && geometryData[key].length > 0) {
                        geometryData[key].forEach(function(geom) {
                            count++;
                            preview += count + '. Gigi: ' + (geom.pos || 'Unknown') + '\n';
                            preview += '   Kondisi: ' + geom.name + '\n\n';
                        });
                    }
                }
                
                if (count === 0) {
                    preview = 'Tidak ada data gigi yang tercatat';
                }
                
                $('#geometry-data').text(preview);
            } else {
                $('#geometry-data').text('Tidak ada data gigi yang tercatat');
            }
        } catch (e) {
            console.error('Error parsing tooth data:', e);
            $('#geometry-data').text('Error memuat data gigi');
        }
    } else {
        $('#geometry-data').text('Tidak ada data gigi yang tercatat');
    }

    // Set to default mode (read-only, no interaction)
    $("#odontogram").odontogram('setMode', ODONTOGRAM_MODE_DEFAULT);
    
    // Disable mouse events for read-only view
    $('#odontogram').off('click mousemove');
    $('#odontogram').css('pointer-events', 'none');
});
</script>
@endpush