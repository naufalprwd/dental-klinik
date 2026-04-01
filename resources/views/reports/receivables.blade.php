@extends('layouts.app')

@section('title', 'Laporan Piutang')

@push('style')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css">
@endpush

@section('main')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Laporan Piutang</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
                <div class="breadcrumb-item"><a href="#">Laporan</a></div>
                <div class="breadcrumb-item">Laporan Piutang</div>
            </div>
        </div>

        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4><i class="fas fa-file-invoice-dollar"></i> Filter Laporan</h4>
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
                                        <div class="form-group">
                                            <label>Status</label>
                                            <select class="form-control" id="status" name="status">
                                                <option value="">Semua Status</option>
                                                <option value="unpaid">Belum Bayar</option>
                                                <option value="partial">Cicilan</option>
                                                <option value="paid">Lunas</option>
                                            </select>
                                        </div>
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
                                <div class="col-md-3">
                                    <div class="alert alert-info">
                                        <strong>Total Piutang:</strong><br>
                                        <span id="totalRecords">0</span> transaksi
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="alert alert-primary">
                                        <strong>Total Tagihan:</strong><br>
                                        Rp <span id="totalAmount">0</span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="alert alert-success">
                                        <strong>Total Terbayar:</strong><br>
                                        Rp <span id="totalPaid">0</span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="alert alert-danger">
                                        <strong>Sisa Piutang:</strong><br>
                                        Rp <span id="totalRemaining">0</span>
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-striped" id="reportTable">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Pasien</th>
                                            <th>Total Tagihan</th>
                                            <th>Terbayar</th>
                                            <th>Sisa</th>
                                            <th>Jatuh Tempo</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody id="reportBody">
                                        <tr>
                                            <td colspan="7" class="text-center">Silakan pilih filter dan klik Tampilkan</td>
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
        window.open('{{ route("reports.receivables.pdf") }}?' + params.toString(), '_blank');
    });

    $('#btnExcel').click(function() {
        let params = new URLSearchParams({
            start_date: $('#start_date').val(),
            end_date: $('#end_date').val(),
            status: $('#status').val()
        });
        window.open('{{ route("reports.receivables.excel") }}?' + params.toString(), '_blank');
    });

    function loadReport() {
        $.ajax({
            url: '{{ route("reports.receivables.data") }}',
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
                        if (item.status == 'paid') {
                            statusBadge = '<span class="badge badge-success">Lunas</span>';
                        } else if (item.status == 'partial') {
                            statusBadge = '<span class="badge badge-warning">Cicilan</span>';
                        } else {
                            statusBadge = '<span class="badge badge-danger">Belum Bayar</span>';
                        }

                        html += `<tr>
                            <td>${no++}</td>
                            <td>${item.patient.first_name} ${item.patient.last_name}</td>
                            <td>Rp ${new Intl.NumberFormat('id-ID').format(item.amount)}</td>
                            <td>Rp ${new Intl.NumberFormat('id-ID').format(item.paid_amount)}</td>
                            <td>Rp ${new Intl.NumberFormat('id-ID').format(item.remaining_amount)}</td>
                            <td>${new Date(item.due_date).toLocaleDateString('id-ID')}</td>
                            <td>${statusBadge}</td>
                        </tr>`;
                    });
                } else {
                    html = '<tr><td colspan="7" class="text-center">Tidak ada data</td></tr>';
                }

                $('#reportBody').html(html);
                $('#totalRecords').text(response.total);
                $('#totalAmount').text(new Intl.NumberFormat('id-ID').format(response.total_amount));
                $('#totalPaid').text(new Intl.NumberFormat('id-ID').format(response.total_paid));
                $('#totalRemaining').text(new Intl.NumberFormat('id-ID').format(response.total_remaining));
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