@extends('layouts.app')

@section('title', 'Laporan Pengeluaran')

@push('style')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css">
@endpush

@section('main')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Laporan Pengeluaran</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
                <div class="breadcrumb-item"><a href="#">Laporan</a></div>
                <div class="breadcrumb-item">Laporan Pengeluaran</div>
            </div>
        </div>

        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4><i class="fas fa-money-bill-wave"></i> Filter Laporan</h4>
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
                                            <label>Kategori</label>
                                            <select class="form-control" id="category" name="category">
                                                <option value="">Semua Kategori</option>
                                                <option value="operasional">Operasional</option>
                                                <option value="gaji">Gaji</option>
                                                <option value="inventaris">Inventaris</option>
                                                <option value="utilitas">Utilitas</option>
                                                <option value="lainnya">Lainnya</option>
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
                                <div class="col-md-6">
                                    <div class="alert alert-info">
                                        <strong>Total Transaksi: <span id="totalRecords">0</span></strong>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="alert alert-danger">
                                        <strong>Total Pengeluaran: Rp <span id="totalAmount">0</span></strong>
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-striped" id="reportTable">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Kategori</th>
                                            <th>Deskripsi</th>
                                            <th>Jumlah</th>
                                            <th>Tanggal</th>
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
            category: $('#category').val()
        });
        window.open('{{ route("reports.expenses.pdf") }}?' + params.toString(), '_blank');
    });

    $('#btnExcel').click(function() {
        let params = new URLSearchParams({
            start_date: $('#start_date').val(),
            end_date: $('#end_date').val(),
            category: $('#category').val()
        });
        window.open('{{ route("reports.expenses.excel") }}?' + params.toString(), '_blank');
    });

    function loadReport() {
        $.ajax({
            url: '{{ route("reports.expenses.data") }}',
            type: 'GET',
            data: {
                start_date: $('#start_date').val(),
                end_date: $('#end_date').val(),
                category: $('#category').val()
            },
            success: function(response) {
                let html = '';
                let no = 1;

if (response.data.length > 0) {
    response.data.forEach(function(item) {
        html += `<tr>
            <td>${no++}</td>
            <td><span class="badge badge-primary">${item.category.charAt(0).toUpperCase() + item.category.slice(1)}</span></td>
            <td>${item.description}</td>
            <td>Rp ${new Intl.NumberFormat('id-ID').format(item.amount)}</td>
            <td>${item.expense_date_formatted}</td>
        </tr>`;
    });
                } else {
                    html = '<tr><td colspan="6" class="text-center">Tidak ada data</td></tr>';
                }

                $('#reportBody').html(html);
                $('#totalRecords').text(response.total);
                $('#totalAmount').text(new Intl.NumberFormat('id-ID').format(response.total_amount));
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