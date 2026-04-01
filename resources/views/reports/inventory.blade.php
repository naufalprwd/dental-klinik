@extends('layouts.app')

@section('title', 'Laporan Inventaris')

@push('style')
<style>
.low-stock {
    background-color: #fff3cd !important;
}
.expired-soon {
    background-color: #f8d7da !important;
}
</style>
@endpush

@section('main')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Laporan Inventaris</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
                <div class="breadcrumb-item"><a href="#">Laporan</a></div>
                <div class="breadcrumb-item">Laporan Inventaris</div>
            </div>
        </div>

        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4><i class="fas fa-boxes"></i> Filter Laporan</h4>
                        </div>
                        <div class="card-body">
                            <form id="filterForm">
                                <div class="row mt-1">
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
                                        <strong>Total Item: <span id="totalRecords">0</span></strong>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="alert alert-success">
                                        <strong>Total Nilai Inventaris: Rp <span id="totalValue">0</span></strong>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-striped" id="reportTable">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Item</th>
                                            <th>Kategori</th>
                                            <th>Jumlah</th>
                                            <th>Harga Satuan</th>
                                            <th>Total Nilai</th>
                                            <th>Tanggal Kadaluarsa</th>
                                        </tr>
                                    </thead>
                                    <tbody id="reportBody">
                                        <tr>
                                            <td colspan="7" class="text-center">Silakan klik Tampilkan untuk melihat data</td>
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
            low_stock: $('#low_stock').is(':checked') ? 1 : 0,
            expired_soon: $('#expired_soon').is(':checked') ? 1 : 0
        });
        window.open('{{ route("reports.inventory.pdf") }}?' + params.toString(), '_blank');
    });

    $('#btnExcel').click(function() {
        let params = new URLSearchParams({
            low_stock: $('#low_stock').is(':checked') ? 1 : 0,
            expired_soon: $('#expired_soon').is(':checked') ? 1 : 0
        });
        window.open('{{ route("reports.inventory.excel") }}?' + params.toString(), '_blank');
    });

    function loadReport() {
        $.ajax({
            url: '{{ route("reports.inventory.data") }}',
            type: 'GET',
            data: {
                low_stock: $('#low_stock').is(':checked') ? 1 : 0,
                expired_soon: $('#expired_soon').is(':checked') ? 1 : 0
            },
            success: function(response) {
                let html = '';
                let no = 1;

                if (response.data.length > 0) {
                    response.data.forEach(function(item) {
                        let rowClass = '';
                        let today = new Date();
                        let expiryDate = item.expiration_date ? new Date(item.expiration_date) : null;
                        let daysUntilExpiry = expiryDate ? Math.floor((expiryDate - today) / (1000 * 60 * 60 * 24)) : 999;

                        // Check if low stock
                        if (item.quantity <= 10) {
                            rowClass = 'low-stock';
                        }
                        
                        // Check if expired soon (overrides low-stock class)
                        if (expiryDate && daysUntilExpiry <= 30) {
                            rowClass = 'expired-soon';
                        }

                        let totalValue = item.quantity * item.unit_price;
                        let expiryDisplay = item.expiration_date ? new Date(item.expiration_date).toLocaleDateString('id-ID') : '-';

                        html += `<tr class="${rowClass}">
                            <td>${no++}</td>
                            <td>${item.item_name}</td>
                            <td><span class="badge badge-primary">${item.supplier}</span></td>
                            <td>${item.quantity} ${item.unit}</td>
                            <td>Rp ${new Intl.NumberFormat('id-ID').format(item.unit_price)}</td>
                            <td>Rp ${new Intl.NumberFormat('id-ID').format(totalValue)}</td>
                            <td>${expiryDisplay}</td>
                        </tr>`;
                    });
                } else {
                    html = '<tr><td colspan="7" class="text-center">Tidak ada data</td></tr>';
                }

                $('#reportBody').html(html);
                $('#totalRecords').text(response.total);
                $('#totalValue').text(new Intl.NumberFormat('id-ID').format(response.total_value));
            },
            error: function() {
                alert('Gagal memuat data');
            }
        });
    }

    // Auto load on page load
    loadReport();
});
</script>
@endpush