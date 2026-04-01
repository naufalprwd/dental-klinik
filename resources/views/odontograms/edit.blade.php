@extends('layouts.app')

@section('title', 'Edit Odontogram')

@push('style')
<!-- CSS Libraries -->
<link rel="stylesheet" href="{{ asset('library/select2/dist/css/select2.min.css') }}">
<style>
canvas {
    border: 1px solid #a9a9a9;
    display: block;
    margin: 0 auto;
    max-width: 100%;
}

.odontogram-wrapper {
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 20px;
    overflow-x: auto;
}

.condition-controls {
    margin-top: 20px;
}

.condition-controls h5 {
    margin-bottom: 15px;
    color: #34395e;
    font-weight: 600;
}

.btn-odonto {
    margin: 3px;
    min-width: 100px;
    font-size: 13px;
    padding: 8px 12px;
}

.btn-odonto i {
    margin-right: 5px;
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

.card-info-box {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
}

.guide-list {
    list-style: none;
    padding-left: 0;
}

.guide-list li {
    padding: 8px 0;
    border-bottom: 1px solid #f0f0f0;
}

.guide-list li:last-child {
    border-bottom: none;
}

.guide-list i {
    margin-right: 10px;
    width: 20px;
}

.btn-group-wrapper {
    margin-bottom: 10px;
}

.section-divider {
    border-top: 2px solid #e9ecef;
    margin: 20px 0;
    padding-top: 20px;
}

@media (max-width: 768px) {
    .btn-odonto {
        min-width: 80px;
        font-size: 11px;
        padding: 6px 8px;
    }
    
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
            <h1>Edit Odontogram</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
                <div class="breadcrumb-item"><a href="{{ route('odontograms.index') }}">Odontogram</a></div>
                <div class="breadcrumb-item">Edit</div>
            </div>
        </div>

        <div class="section-body">
            @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error!</strong> {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            @endif

            @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Terdapat kesalahan:</strong>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            @endif

            <form action="{{ route('odontograms.update', $odontogram->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <!-- Left Column - Main Content -->
                    <div class="col-lg-8 col-md-12">
                        <!-- Patient Information Card -->
                        <div class="card">
                            <div class="card-header">
                                <h4>Informasi Pasien</h4>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Pasien <span class="text-danger">*</span></label>
                                    <select name="patient_id" id="patient-select" class="form-control select2 @error('patient_id') is-invalid @enderror" required>
                                        <option value="">Pilih Pasien</option>
                                        @foreach($patients as $patient)
                                            <option value="{{ $patient->id }}" {{ $odontogram->patient_id == $patient->id ? 'selected' : '' }}>
                                                {{ $patient->first_name }} {{ $patient->last_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('patient_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-0">
                                    <label>Catatan</label>
                                    <textarea name="notes" class="form-control" rows="3" placeholder="Tambahkan catatan tambahan...">{{ old('notes', $odontogram->notes) }}</textarea>
                                </div>
                            </div>
                        </div>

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

                                <div class="condition-controls p-4">
                                    <h5><i class="fas fa-tools"></i> Pilih Kondisi Gigi</h5>
                                    
                                    <!-- Control Buttons -->
                                    <div class="btn-group-wrapper">
                                        <div class="btn-group mb-2 mr-2" role="group">
                                            <button type="button" class="btn btn-outline-secondary btn-odonto" data-mode="DEFAULT">
                                                <i class="fas fa-mouse-pointer"></i> Default
                                            </button>
                                            <button type="button" class="btn btn-outline-danger btn-odonto" data-mode="HAPUS">
                                                <i class="fas fa-eraser"></i> Hapus
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <!-- Fillings Section -->
                                    <div class="btn-group-wrapper">
                                        <button type="button" class="btn btn-outline-dark btn-odonto" data-mode="AMF">
                                            <i class="fas fa-square"></i> Amalgam
                                        </button>
                                        <button type="button" class="btn btn-outline-success btn-odonto" data-mode="COF">
                                            <i class="fas fa-fill"></i> Composite
                                        </button>
                                        <button type="button" class="btn btn-outline-purple btn-odonto" data-mode="FIS">
                                            <i class="fas fa-tooth"></i> Fissure Sealant
                                        </button>
                                    </div>

                                    <!-- Conditions Section -->
                                    <div class="btn-group-wrapper">
                                        <button type="button" class="btn btn-outline-warning btn-odonto" data-mode="CARIES">
                                            <i class="fas fa-exclamation-triangle"></i> Karies
                                        </button>
                                        <button type="button" class="btn btn-outline-info btn-odonto" data-mode="NVT">
                                            <i class="fas fa-caret-down"></i> Non-Vital
                                        </button>
                                        <button type="button" class="btn btn-outline-primary btn-odonto" data-mode="RCT">
                                            <i class="fas fa-caret-down"></i> Root Canal
                                        </button>
                                    </div>

                                    <!-- Crown Section -->
                                    <div class="btn-group-wrapper">
                                        <button type="button" class="btn btn-outline-secondary btn-odonto" data-mode="POC">
                                            <i class="fas fa-crown"></i> Porcelain Crown
                                        </button>
                                        <button type="button" class="btn btn-outline-dark btn-odonto" data-mode="FMC">
                                            <i class="fas fa-crown"></i> Metal Crown
                                        </button>
                                        <button type="button" class="btn btn-outline-danger btn-odonto" data-mode="MIS">
                                            <i class="fas fa-times"></i> Missing
                                        </button>
                                    </div>

                                    <!-- Advanced Section -->
                                    <div class="btn-group-wrapper">
                                        <button type="button" class="btn btn-outline-info btn-odonto" data-mode="BRIDGE">
                                            <i class="fas fa-link"></i> Bridge
                                        </button>
                                        <button type="button" class="btn btn-outline-warning btn-odonto" data-mode="RRX">
                                            <i class="fas fa-slash"></i> Root Remnant
                                        </button>
                                        <button type="button" class="btn btn-outline-primary btn-odonto" data-mode="IPX">
                                            <i class="fas fa-plus"></i> Implant
                                        </button>
                                    </div>

                                    <!-- Other Conditions -->
                                    <div class="btn-group-wrapper">
                                        <button type="button" class="btn btn-outline-secondary btn-odonto" data-mode="CFR">
                                            <i class="fas fa-hashtag"></i> Fracture
                                        </button>
                                        <button type="button" class="btn btn-outline-info btn-odonto" data-mode="FRM_ACR">
                                            <i class="fas fa-teeth"></i> Denture
                                        </button>
                                    </div>

                                    <!-- Status Codes -->
                                    <div class="section-divider"></div>
                                    <div class="btn-group-wrapper">
                                        <button type="button" class="btn btn-outline-secondary btn-odonto btn-sm" data-mode="NON">NON</button>
                                        <button type="button" class="btn btn-outline-secondary btn-odonto btn-sm" data-mode="UNE">UNE</button>
                                        <button type="button" class="btn btn-outline-secondary btn-odonto btn-sm" data-mode="PRE">PRE</button>
                                        <button type="button" class="btn btn-outline-secondary btn-odonto btn-sm" data-mode="ANO">ANO</button>
                                    </div>
                                </div>

                                <input type="hidden" name="tooth_data" id="tooth-data" value="{{ old('tooth_data', $odontogram->tooth_data) }}">
                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-save"></i> Update Odontogram
                                </button>
                                <a href="{{ route('odontograms.show', $odontogram->id) }}" class="btn btn-info btn-lg">
                                    <i class="fas fa-eye"></i> Lihat
                                </a>
                                <a href="{{ route('odontograms.index') }}" class="btn btn-secondary btn-lg">
                                    <i class="fas fa-arrow-left"></i> Kembali
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column - Preview & Guide -->
                    <div class="col-lg-4 col-md-12">
                        <!-- Info Card -->
                        <div class="card">
                            <div class="card-body p-0">
                                <div class="card-info-box">
                                    <strong><i class="fas fa-info-circle"></i> Info:</strong>
                                    Klik pada diagram untuk menambah atau mengubah kondisi gigi.
                                </div>
                            </div>
                        </div>

                        <!-- Preview Card -->
                        <div class="card">
                            <div class="card-header">
                                <h4><i class="fas fa-eye"></i> Preview Data Gigi</h4>
                            </div>
                            <div class="card-body">
                                <div id="geometry-preview" class="alert alert-geometry mb-0">
                                    <pre id="geometry-data">Memuat data...</pre>
                                </div>
                            </div>
                        </div>

                        <!-- Guide Card -->
                        <div class="card">
                            <div class="card-header">
                                <h4><i class="fas fa-question-circle"></i> Panduan</h4>
                            </div>
                            <div class="card-body">
                                <ul class="guide-list">
                                    <li>
                                        <i class="fas fa-check text-success"></i> 
                                        Pilih kondisi gigi dari tombol di atas
                                    </li>
                                    <li>
                                        <i class="fas fa-check text-success"></i> 
                                        Klik pada area gigi yang ingin ditandai
                                    </li>
                                    <li>
                                        <i class="fas fa-check text-success"></i> 
                                        Gunakan tombol "Hapus" untuk menghapus marking
                                    </li>
                                    <li>
                                        <i class="fas fa-check text-success"></i> 
                                        Data akan tersimpan otomatis saat submit
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <!-- Info Edit -->
                        <div class="card">
                            <div class="card-header">
                                <h4><i class="fas fa-calendar"></i> Informasi</h4>
                            </div>
                            <div class="card-body">
                                <small>
                                    <strong>Dibuat:</strong> {{ $odontogram->created_at->format('d/m/Y H:i') }}<br>
                                    <strong>Terakhir Update:</strong> {{ $odontogram->updated_at->format('d/m/Y H:i') }}
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<!-- JS Libraries -->
<script src="{{ asset('library/select2/dist/js/select2.full.min.js') }}"></script>
<script src="{{ asset('js/jquery.odontogram.js') }}"></script>

<script>
$(function() {
    // Initialize Select2
    if (typeof jQuery !== 'undefined' && typeof jQuery.fn.select2 !== 'undefined') {
        $('#patient-select').select2({
            placeholder: 'Pilih Pasien',
            allowClear: true,
            width: '100%'
        });
    }

    // Initialize Odontogram
    $("#odontogram").odontogram('init', {
        width: "800px",
        height: "400px"
    });

    // Load existing data
    var toothDataInput = $('#tooth-data').val();
    if (toothDataInput) {
        try {
            var geometryData = JSON.parse(toothDataInput);
            if (geometryData && typeof geometryData === 'object') {
                $("#odontogram").odontogram('setGeometry', geometryData);
                
                // Update preview immediately
                updatePreview(geometryData);
            }
        } catch (e) {
            console.error('Error parsing tooth data:', e);
            $('#geometry-data').text('Error memuat data');
        }
    }

    // Function to update preview
    function updatePreview(geometry) {
        var preview = 'Data Gigi:\n\n';
        var count = 0;
        for (var key in geometry) {
            if (geometry[key] && geometry[key].length > 0) {
                geometry[key].forEach(function(geom) {
                    count++;
                    preview += count + '. Gigi: ' + (geom.pos || 'Unknown') + '\n';
                    preview += '   Kondisi: ' + geom.name + '\n\n';
                });
            }
        }
        
        if (count === 0) {
            preview = 'Belum ada data gigi yang dipilih';
        }
        
        $('#geometry-data').text(preview);
    }

    // Handle odontogram changes
    $('#odontogram').on('change', function(_, geometry) {
        console.log('Geometry changed:', geometry);
        
        // Save to hidden input
        $('#tooth-data').val(JSON.stringify(geometry));
        
        // Update preview
        updatePreview(geometry);
    });

    // Handle mode buttons
    $('.btn-odonto').on('click', function() {
        var mode = $(this).data('mode');
        var modeConstant = window['ODONTOGRAM_MODE_' + mode];
        
        if (typeof modeConstant !== 'undefined') {
            $("#odontogram").odontogram('setMode', modeConstant);
            
            // Update button states
            $('.btn-odonto').removeClass('active btn-primary btn-danger btn-success btn-warning btn-info btn-secondary btn-dark');
            $('.btn-odonto').each(function() {
                var btnMode = $(this).data('mode');
                $(this).addClass('btn-outline-' + getButtonColor(btnMode));
            });
            
            $(this).removeClass('btn-outline-' + getButtonColor(mode));
            $(this).addClass('btn-' + getButtonColor(mode) + ' active');
        } else {
            console.error('Mode not found:', mode);
        }
    });

    // Helper function to get button color based on mode
    function getButtonColor(mode) {
        var colorMap = {
            'DEFAULT': 'secondary',
            'HAPUS': 'danger',
            'AMF': 'dark',
            'COF': 'success',
            'FIS': 'purple',
            'CARIES': 'warning',
            'NVT': 'info',
            'RCT': 'primary',
            'POC': 'secondary',
            'FMC': 'dark',
            'MIS': 'danger',
            'BRIDGE': 'info',
            'RRX': 'warning',
            'IPX': 'primary',
            'CFR': 'secondary',
            'FRM_ACR': 'info',
            'NON': 'secondary',
            'UNE': 'secondary',
            'PRE': 'secondary',
            'ANO': 'secondary'
        };
        return colorMap[mode] || 'secondary';
    }

    // Set default mode
    $("#odontogram").odontogram('setMode', ODONTOGRAM_MODE_DEFAULT);

    // Form validation before submit
    $('form').on('submit', function(e) {
        var toothData = $('#tooth-data').val();
        var patientId = $('#patient-select').val();
        
        if (!patientId) {
            alert('Silakan pilih pasien terlebih dahulu!');
            e.preventDefault();
            return false;
        }
        
        if (!toothData || toothData === '{}') {
            if (!confirm('Anda belum menandai kondisi gigi apapun. Lanjutkan menyimpan?')) {
                e.preventDefault();
                return false;
            }
        }
    });
});
</script>
@endpush