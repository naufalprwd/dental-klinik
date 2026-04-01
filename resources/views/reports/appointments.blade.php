@extends('layouts.app')

@section('title', 'Laporan Kunjungan')

@push('style')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css">
@endpush

@section('main')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Laporan Kunjungan</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
                <div class="breadcrumb-item"><a href="#">Laporan</a></div>
                <div class="breadcrumb-item">Laporan Kunjungan</div>
            </div>
        </div>

        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4><i class="fas fa-calendar-check"></i> Filter Laporan</h4>
                        </div>
                        <div class="card-body">
                            <form id="filterForm">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Tanggal Mulai</label>
                                            <input type="date" class="form-control" id="start_date" name="start_date" value="{{ date('Y-m-01') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Tanggal Akhir</label>
                                            <input type="date" class="form-control" id="end_date" name="end_date" value="{{ date('Y-m-d') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label>Status</label>
                                        <select class="form-control" id="status">
                                            <option value="">Semua Status</option>
                                            <option value="pending">Pending</option>
                                            <option value="confirmed">Terjadwal</option>
                                            <option value="completed">Selesai</option>
                                            <option value="cancelled">Dibatalkan</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <button type="button" class="btn btn-primary" id="btnFilter">
                                            <i class="fas fa-search"></i> Tampilkan
                                        </button>
                                        <button type="button" class="btn btn-danger" id="btnPDF">
                                            <i class="fas fa-file-pdf"></i> Export PDF
                                        </button>
                                        <button type="button" class="btn btn-success" id="btnExcel">
                                            <i class="fas fa-file-excel"></i> Export Excel
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h4>Hasil Laporan</h4>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <div class="alert alert-info">
                                        <strong>Total Kunjungan: <span id="totalRecords">0</span></strong>
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-striped" id="reportTable">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Pasien</th>
                                            <th>Tanggal</th>
                                            <th>No Antrian</th>
                                            <th>Keluhan</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody id="reportBody">
                                        <tr>
                                            <td colspan="6" class="text-center">Silakan pilih filter dan klik Tampilkan</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#btnFilter').click(function() {
        loadReport();
    });

    $('#btnPDF').click(function() {
        let params = new URLSearchParams({
            start_date: $('#start_date').val(),
            end_date: $('#end_date').val(),
            status: $('#status').val()
        });
        window.open('{{ route("reports.appointments.pdf") }}?' + params.toString(), '_blank');
    });

    $('#btnExcel').click(function() {
        let params = new URLSearchParams({
            start_date: $('#start_date').val(),
            end_date: $('#end_date').val(),
            status: $('#status').val()
        });
        window.open('{{ route("reports.appointments.excel") }}?' + params.toString(), '_blank');
    });

    function loadReport() {
        $.ajax({
            url: '{{ route("reports.appointments.data") }}',
            type: 'GET',
            data: {
                start_date: $('#start_date').val(),
                end_date: $('#end_date').val(),
                status: $('#status').val()
            },
            success: function(response) {
                let html = '';
                let no = 1;

                if (response.data.length > 0) {
                    response.data.forEach(function(item) {
                        let statusBadge = '';
                        let statusText = '';
                        
                        // Sesuaikan dengan status di database
                        if (item.status == 'confirmed' || item.status == 'scheduled') {
                            statusBadge = '<span class="badge badge-info">Terjadwal</span>';
                            statusText = 'Terjadwal';
                        } else if (item.status == 'completed') {
                            statusBadge = '<span class="badge badge-success">Selesai</span>';
                            statusText = 'Selesai';
                        } else if (item.status == 'cancelled') {
                            statusBadge = '<span class="badge badge-danger">Dibatalkan</span>';
                            statusText = 'Dibatalkan';
                        } else {
                            statusBadge = '<span class="badge badge-warning">Pending</span>';
                            statusText = 'Pending';
                        }

                        html += `<tr>
                            <td>${no++}</td>
                            <td>${item.patient.first_name} ${item.patient.last_name}</td>
                            <td>${item.appointment_date_formatted}</td>
                            <td>${item.queue_number ?? '-'}</td>
                            <td>${item.complaint}</td>
                            <td>${statusBadge}</td>
                        </tr>`;
                    });
                } else {
                    html = '<tr><td colspan="6" class="text-center">Tidak ada data</td></tr>';
                }

                $('#reportBody').html(html);
                $('#totalRecords').text(response.total);
            },
            error: function() {
                alert('Gagal memuat data');
            }
        });
    }

    loadReport();
});
</script>
@endpush