@extends('layouts.app')

@section('title', 'Data Pengeluaran')

@push('style')
<!-- CSS Libraries -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
@endpush

@section('main')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Data Pengeluaran</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
                <div class="breadcrumb-item">Data Pengeluaran</div>
            </div>
        </div>

        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Daftar Pengeluaran</h4>
                            <div class="card-header-action">
                                <a href="#" class="btn btn-icon btn-primary" id="btn-add">
                                    <i class="fas fa-plus"></i> Tambah Pengeluaran
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped" id="expenses-table">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Deskripsi</th>
                                            <th>Jumlah</th>
                                            <th>Tanggal</th>
                                            <th>Kategori</th>
                                            <th>No. Invoice</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Data will be filled by DataTables -->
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

<!-- Include the modals -->
@include('expenses.create')
@include('expenses.edit')
@include('expenses.show')
@endsection

@push('scripts')
<!-- JS Libraries -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    // Initialize DataTable
    var table = $('#expenses-table').DataTable({
        responsive: true,
        processing: true,
        autoWidth: false,
        paging: true,
        serverSide: true,
        searching: true,
        ajax: "{{ route('expenses.dataexpenses') }}",
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'description', name: 'description'},
            {data: 'amount_formatted', name: 'amount', orderable: true},
            {data: 'date_formatted', name: 'expense_date', orderable: true},  // PERBAIKAN: name harus 'expense_date' bukan 'date'
            {data: 'category_text', name: 'category'},
            {data: 'invoice_number', name: 'invoice_number'},
            {data: 'action', name: 'action', orderable: false, searchable: false}
        ],
        order: [[3, 'desc']],
        lengthMenu: [10, 25, 50, 100],
        language: {
            processing: '<i class="fas fa-spinner fa-spin fa-3x fa-fw"></i><span class="sr-only">Loading...</span>',
            zeroRecords: "Tidak ada data pengeluaran",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
            infoFiltered: "(disaring dari _MAX_ total data)",
            lengthMenu: "Tampilkan _MENU_ data per halaman"
        }
    });

    // Open Create Modal
    $('#btn-add').click(function(e) {
        e.preventDefault();
        $('#expenseForm').trigger("reset");
        $('#expenseModalLabel').html("Tambah Data Pengeluaran");
        $('#expenseModal').modal('show');
    });

    // Create Expense Form Submit
    $('#expenseForm').submit(function(e) {
        e.preventDefault();
        
        $.ajax({
            url: "{{ route('expenses.store') }}",
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                $('#expenseModal').modal('hide');
                table.ajax.reload();
                
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: response.message,
                    timer: 1500,
                    showConfirmButton: true
                });
            },
            error: function(xhr) {
                var errors = xhr.responseJSON?.errors;
                var errorMessage = '';
                
                if (errors) {
                    $.each(errors, function(key, value) {
                        errorMessage += value + '<br>';
                    });
                } else {
                    errorMessage = xhr.responseJSON?.message || 'Terjadi kesalahan pada sistem';
                }
                
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    html: errorMessage
                });
            }
        });
    });

    // Open Edit Modal
    $(document).on('click', '.btn-edit', function() {
        var id = $(this).data('id');
        
        $.ajax({
            url: '/clinic/expenses/' + id + '/edit',
            type: 'GET',
            success: function(data) {
                $('#edit_expense_id').val(data.id);
                $('#edit_description').val(data.description);
                $('#edit_amount').val(data.amount);
                $('#edit_date').val(data.date);
                $('#edit_category').val(data.category);
                $('#edit_invoice_number').val(data.invoice_number);
                
                $('#editExpenseModal').modal('show');
            },
            error: function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Tidak dapat mengambil data pengeluaran'
                });
            }
        });
    });

    // Edit Expense Form Submit
    $('#editExpenseForm').submit(function(e) {
        e.preventDefault();
        var id = $('#edit_expense_id').val();
        
        $.ajax({
            url: '/clinic/expenses/' + id,
            method: 'PUT',
            data: $(this).serialize(),
            success: function(response) {
                $('#editExpenseModal').modal('hide');
                table.ajax.reload();
                
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: response.message,
                    timer: 1500,
                    showConfirmButton: true
                });
            },
            error: function(xhr) {
                var errors = xhr.responseJSON?.errors;
                var errorMessage = '';
                
                if (errors) {
                    $.each(errors, function(key, value) {
                        errorMessage += value + '<br>';
                    });
                } else {
                    errorMessage = xhr.responseJSON?.message || 'Terjadi kesalahan pada sistem';
                }
                
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    html: errorMessage
                });
            }
        });
    });

    // View Detail Modal
    $(document).on('click', '.btn-view', function() {
        var id = $(this).data('id');
        
        $.ajax({
            url: '/clinic/expenses/' + id,
            type: 'GET',
            success: function(data) {
                var categories = {
                    'supplies': 'Perlengkapan',
                    'equipment': 'Peralatan',
                    'maintenance': 'Pemeliharaan',
                    'utilities': 'Utilitas',
                    'others': 'Lainnya'
                };

                var detailHtml = `
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <th width="30%">Deskripsi</th>
                                <td>${data.description}</td>
                            </tr>
                            <tr>
                                <th>Jumlah</th>
                                <td>Rp ${new Intl.NumberFormat('id-ID').format(data.amount)}</td>
                            </tr>
                            <tr>
                                <th>Tanggal</th>
                                <td>${new Date(data.date).toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' })}</td>
                            </tr>
                            <tr>
                                <th>Kategori</th>
                                <td>${categories[data.category] || data.category}</td>
                            </tr>
                            <tr>
                                <th>No. Invoice</th>
                                <td>${data.invoice_number || '-'}</td>
                            </tr>
                        </table>
                    </div>
                `;

                $('#expense-detail').html(detailHtml);
                $('#showExpenseModal').modal('show');
            },
            error: function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Tidak dapat mengambil data pengeluaran'
                });
            }
        });
    });

    // Delete function with SweetAlert
    window.deleteExpense = function(id) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data pengeluaran yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '/clinic/expenses/' + id,
                    type: 'DELETE',
                    data: { "_token": "{{ csrf_token() }}" },
                    success: function(result) {
                        table.ajax.reload();
                        Swal.fire({
                            icon: 'success',
                            title: 'Terhapus!',
                            text: 'Data pengeluaran berhasil dihapus.',
                            timer: 1500,
                            showConfirmButton: true
                        });
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Terjadi kesalahan saat menghapus data.'
                        });
                    }
                });
            }
        });
    }
});
</script>
@endpush