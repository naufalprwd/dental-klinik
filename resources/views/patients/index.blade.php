@extends('layouts.app')

@section('title', 'Kelola Data Pasien')

@push('style')
<!-- CSS Libraries -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
@endpush

@section('main')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Kelola Data Pasien</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
                <div class="breadcrumb-item">Kelola Data Pasien</div>
            </div>
        </div>

        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Daftar Pasien</h4>
                            <div class="card-header-action">
                                <a href="#" class="btn btn-icon btn-primary" id="btn-add">
                                    <i class="fas fa-plus"></i> Tambah Pasien
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped" id="patients-table">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Lengkap</th>
                                            <th>Tanggal Lahir</th>
                                            <th>Umur</th>
                                            <th>Jenis Kelamin</th>
                                            <th>No. Telepon</th>
                                            <th>Email</th>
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
@include('patients.create')
@include('patients.edit')
@include('patients.show')
@endsection

@push('scripts')
<!-- JS Libraries -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    // Initialize DataTable
    var table = $('#patients-table').DataTable({
        responsive: true,
        processing: true,
        autoWidth: false,
        paging: true,
        serverSide: true,
        searching: true,
        ajax: "{{ route('patients.datapatients') }}",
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
            { data: 'full_name', name: 'first_name' },
            { data: 'birth_date_formatted', name: 'birth_date' },
            { data: 'age', name: 'age', orderable: false },
            { data: 'gender_text', name: 'gender' },
            { data: 'phone_number', name: 'phone_number' },
            { data: 'email', name: 'email' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        order: [[1, 'asc']],
        lengthMenu: [10, 25, 50, 100],
        language: {
            processing: '<i class="fas fa-spinner fa-spin fa-3x fa-fw"></i><span class="sr-only">Loading...</span>',
            zeroRecords: "Tidak ada data pasien",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
            infoFiltered: "(disaring dari _MAX_ total data)",
            lengthMenu: "Tampilkan _MENU_ data per halaman"
        }
    });

    // Open Create Modal
    $('#btn-add').click(function(e) {
        e.preventDefault();
        $('#patientForm').trigger("reset");
        $('#patientModalLabel').html("Tambah Data Pasien");
        $('#patientModal').modal('show');
    });

    // Create Patient Form Submit
    $('#patientForm').submit(function(e) {
        e.preventDefault();
        
        $.ajax({
            url: "{{ route('patients.store') }}",
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                $('#patientModal').modal('hide');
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
            url: '/patients/' + id + '/edit',
            type: 'GET',
            success: function(data) {
                $('#edit_patient_id').val(data.id);
                $('#edit_first_name').val(data.first_name);
                $('#edit_last_name').val(data.last_name);
                $('#edit_birth_date').val(data.birth_date);
                $('#edit_gender').val(data.gender);
                $('#edit_phone_number').val(data.phone_number);
                $('#edit_email').val(data.email);
                $('#edit_address').val(data.address);
                
                $('#editPatientModal').modal('show');
            },
            error: function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Tidak dapat mengambil data pasien'
                });
            }
        });
    });

    // Edit Patient Form Submit
    $('#editPatientForm').submit(function(e) {
        e.preventDefault();
        var id = $('#edit_patient_id').val();
        
        $.ajax({
            url: '/patients/' + id,
            method: 'PUT',
            data: $(this).serialize(),
            success: function(response) {
                $('#editPatientModal').modal('hide');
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
            url: '/patients/' + id,
            type: 'GET',
            success: function(data) {
                var birthDate = new Date(data.birth_date);
                var formattedBirthDate = birthDate.toLocaleDateString('id-ID', { 
                    weekday: 'long', 
                    year: 'numeric', 
                    month: 'long', 
                    day: 'numeric' 
                });

                var age = new Date().getFullYear() - birthDate.getFullYear();

                var detailHtml = `
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <th width="30%">Nama Lengkap</th>
                                <td>${data.first_name} ${data.last_name}</td>
                            </tr>
                            <tr>
                                <th>Tanggal Lahir</th>
                                <td>${formattedBirthDate}</td>
                            </tr>
                            <tr>
                                <th>Umur</th>
                                <td>${age} tahun</td>
                            </tr>
                            <tr>
                                <th>Jenis Kelamin</th>
                                <td>${data.gender == 'M' ? 'Laki-laki' : 'Perempuan'}</td>
                            </tr>
                            <tr>
                                <th>No. Telepon</th>
                                <td>${data.phone_number}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>${data.email || '-'}</td>
                            </tr>
                            <tr>
                                <th>Alamat</th>
                                <td>${data.address}</td>
                            </tr>
                        </table>
                    </div>
                `;

                $('#patient-detail').html(detailHtml);
                $('#showPatientModal').modal('show');
            },
            error: function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Tidak dapat mengambil data pasien'
                });
            }
        });
    });

    // Delete function with SweetAlert
    window.deletePatient = function(id) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data pasien yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '/patients/' + id,
                    type: 'DELETE',
                    data: { "_token": "{{ csrf_token() }}" },
                    success: function(result) {
                        table.ajax.reload();
                        Swal.fire({
                            icon: 'success',
                            title: 'Terhapus!',
                            text: 'Data pasien berhasil dihapus.',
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