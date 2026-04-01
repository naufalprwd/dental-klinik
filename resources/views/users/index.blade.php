@extends('layouts.app')

@section('title', 'Manajemen Pengguna')

@push('style')
<!-- CSS Libraries -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
@endpush

@section('main')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Manajemen Pengguna</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
                <div class="breadcrumb-item">Manajemen Pengguna</div>
            </div>
        </div>

        <div class="section-body">
            <h2 class="section-title">Daftar Pengguna</h2>
            <p class="section-lead">Kelola semua akun pengguna sistem dental clinic.</p>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Pengguna</h4>
                            <div class="card-header-action">
                                <a href="#" class="btn btn-icon btn-primary" id="btn-add">
                                    <i class="fas fa-plus"></i> Tambah Pengguna
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped" id="users-table">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama</th>
                                            <th>Username</th>
                                            <th>Email</th>
                                            <th>Role</th>
                                            <th>Aksi</th>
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
@include('users.create')
@include('users.edit')
@include('users.show')
@endsection

@push('scripts')
<!-- JS Libraries -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    // Initialize DataTable
    var table = $('#users-table').DataTable({
        responsive: true,
        processing: true,
        autoWidth: false,
        paging: true,
        serverSide: true,
        searching: true,
        ajax: "{{ route('users.datausers') }}",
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
            { data: 'username', name: 'username' },
            { data: 'email', name: 'email' },
            { data: 'role_badge', name: 'role' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        order: [[1, 'asc']],
        lengthMenu: [10, 25, 50, 100],
        language: {
            processing: '<i class="fas fa-spinner fa-spin fa-3x fa-fw"></i><span class="sr-only">Loading...</span>',
            zeroRecords: "Tidak ada data pengguna",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
            infoFiltered: "(disaring dari _MAX_ total data)",
            lengthMenu: "Tampilkan _MENU_ data per halaman"
        }
    });

    // Open Create Modal
    $('#btn-add').click(function(e) {
        e.preventDefault();
        $('#userForm').trigger("reset");
        $('#userModalLabel').html("Tambah Pengguna");
        $('#userModal').modal('show');
    });

    // Create User Form Submit
    $('#userForm').submit(function(e) {
        e.preventDefault();
        
        $.ajax({
            url: "{{ route('users.store') }}",
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                $('#userModal').modal('hide');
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
            url: '/users/' + id + '/edit',
            type: 'GET',
            success: function(data) {
                $('#edit_user_id').val(data.id);
                $('#edit_username').val(data.username);
                $('#edit_email').val(data.email);
                $('#edit_first_name').val(data.first_name);
                $('#edit_last_name').val(data.last_name);
                $('#edit_role').val(data.role);
                
                $('#editUserModal').modal('show');
            },
            error: function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Tidak dapat mengambil data pengguna'
                });
            }
        });
    });

    // Edit User Form Submit
    $('#editUserForm').submit(function(e) {
        e.preventDefault();
        var id = $('#edit_user_id').val();
        
        $.ajax({
            url: '/users/' + id,
            method: 'PUT',
            data: $(this).serialize(),
            success: function(response) {
                $('#editUserModal').modal('hide');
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
            url: '/users/' + id,
            type: 'GET',
            success: function(data) {
                var roles = {
                    'admin': '<span class="badge badge-danger"><i class="fas fa-user-shield"></i> Admin</span>',
                    'doctor': '<span class="badge badge-info"><i class="fas fa-user-md"></i> Dokter</span>',
                    'resepsionis': '<span class="badge badge-success"><i class="fas fa-user"></i> Resepsionis</span>'
                };

                var detailHtml = `
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <th width="30%">Nama Lengkap</th>
                                <td>${data.first_name} ${data.last_name}</td>
                            </tr>
                            <tr>
                                <th>Username</th>
                                <td>${data.username}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>${data.email}</td>
                            </tr>
                            <tr>
                                <th>Role</th>
                                <td>${roles[data.role]}</td>
                            </tr>
                            <tr>
                                <th>Dibuat Pada</th>
                                <td>${new Date(data.created_at).toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' })}</td>
                            </tr>
                        </table>
                    </div>
                `;

                $('#user-detail').html(detailHtml);
                $('#showUserModal').modal('show');
            },
            error: function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Tidak dapat mengambil data pengguna'
                });
            }
        });
    });

    // Delete function with SweetAlert
    window.deleteUser = function(id) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data pengguna yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '/users/' + id,
                    type: 'DELETE',
                    data: { "_token": "{{ csrf_token() }}" },
                    success: function(result) {
                        table.ajax.reload();
                        Swal.fire({
                            icon: 'success',
                            title: 'Terhapus!',
                            text: 'Data pengguna berhasil dihapus.',
                            timer: 1500,
                            showConfirmButton: false
                        });
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: xhr.responseJSON?.message || 'Terjadi kesalahan saat menghapus data.'
                        });
                    }
                });
            }
        });
    }
});
</script>
@endpush