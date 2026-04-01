@extends('layouts.app')

@section('title', 'Data Tindakan')

@push('style')
<!-- CSS Libraries -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
@endpush

@section('main')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Data Tindakan</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
                <div class="breadcrumb-item">Data Tindakan</div>
            </div>
        </div>

        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Daftar Tindakan</h4>
                            <div class="card-header-action">
                                <a href="#" class="btn btn-icon btn-primary" id="btn-add">
                                    <i class="fas fa-plus"></i> Tambah Tindakan
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped" id="treatments-table">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Tindakan</th>
                                            <th>Deskripsi</th>
                                            <th>Biaya</th>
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
@include('treatments.create')
@include('treatments.edit')
@include('treatments.show')
@endsection

@push('scripts')
<!-- JS Libraries -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    // Initialize DataTable
    var table = $('#treatments-table').DataTable({
        responsive: true,
        processing: true,
        autoWidth: false,
        paging: true,
        serverSide: true,
        searching: true,
        ajax: "{{ route('treatments.datatreatments') }}",
        columns: [
            { 
                data: null, 
                name: 'no', 
                orderable: false, 
                searchable: false, 
                render: function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            { data: 'name', name: 'name' },
            { data: 'description', name: 'description' },
            { data: 'cost_formatted', name: 'cost' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        order: [[1, 'asc']],
        lengthMenu: [10, 25, 50, 100],
        language: {
            processing: '<i class="fas fa-spinner fa-spin fa-3x fa-fw"></i><span class="sr-only">Loading...</span>',
            zeroRecords: "Tidak ada data tindakan",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
            infoFiltered: "(disaring dari _MAX_ total data)",
            lengthMenu: "Tampilkan _MENU_ data per halaman"
        }
    });

    // Open Create Modal
    $('#btn-add').click(function(e) {
        e.preventDefault();
        $('#treatmentForm').trigger("reset");
        $('#treatmentModalLabel').html("Tambah Data Tindakan");
        $('#treatmentModal').modal('show');
    });

    // Create Treatment Form Submit
    $('#treatmentForm').submit(function(e) {
        e.preventDefault();
        
        $.ajax({
            url: "{{ route('treatments.store') }}",
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                $('#treatmentModal').modal('hide');
                table.ajax.reload();
                
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: response.message,
                    timer: 1500,
                    showConfirmButton: false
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
            url: '/clinic/treatments/' + id + '/edit',
            type: 'GET',
            success: function(data) {
                $('#edit_treatment_id').val(data.id);
                $('#edit_name').val(data.name);
                $('#edit_description').val(data.description);
                $('#edit_cost').val(data.cost);
                
                $('#editTreatmentModal').modal('show');
            },
            error: function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Tidak dapat mengambil data tindakan'
                });
            }
        });
    });

    // Edit Treatment Form Submit
    $('#editTreatmentForm').submit(function(e) {
        e.preventDefault();
        var id = $('#edit_treatment_id').val();
        
        $.ajax({
            url: '/clinic/treatments/' + id,
            method: 'PUT',
            data: $(this).serialize(),
            success: function(response) {
                $('#editTreatmentModal').modal('hide');
                table.ajax.reload();
                
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: response.message,
                    timer: 1500,
                    showConfirmButton: false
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
            url: '/clinic/treatments/' + id,
            type: 'GET',
            success: function(data) {
                var detailHtml = `
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <th width="30%">Nama Tindakan</th>
                                <td>${data.name}</td>
                            </tr>
                            <tr>
                                <th>Deskripsi</th>
                                <td>${data.description}</td>
                            </tr>
                            <tr>
                                <th>Biaya</th>
                                <td>Rp ${new Intl.NumberFormat('id-ID').format(data.cost)}</td>
                            </tr>
                        </table>
                    </div>
                `;

                $('#treatment-detail').html(detailHtml);
                $('#showTreatmentModal').modal('show');
            },
            error: function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Tidak dapat mengambil data tindakan'
                });
            }
        });
    });

    // Delete function with SweetAlert
    window.deleteTreatment = function(id) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data tindakan yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '/clinic/treatments/' + id,
                    type: 'DELETE',
                    data: { "_token": "{{ csrf_token() }}" },
                    success: function(result) {
                        table.ajax.reload();
                        Swal.fire({
                            icon: 'success',
                            title: 'Terhapus!',
                            text: 'Data tindakan berhasil dihapus.',
                            timer: 1500,
                            showConfirmButton: false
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