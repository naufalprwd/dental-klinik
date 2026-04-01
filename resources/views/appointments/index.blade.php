@extends('layouts.app')

@section('title', 'Janji Temu')

@section('main')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Janji Temu</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
                <div class="breadcrumb-item">Janji Temu</div>
            </div>
        </div>

        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Daftar Janji Temu</h4>
                            <div class="card-header-action">
                                <a href="#" class="btn btn-icon btn-primary" id="btn-add">
                                    <i class="fas fa-plus"></i> Tambah Janji Temu
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped" id="appointments-table">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Pasien</th>
                                            <th>Tanggal</th>
                                            <th>No Antrian</th>
                                            <th>Status</th>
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
@include('appointments.create')
@include('appointments.edit')
@include('appointments.show')
@endsection

@push('scripts')
<!-- JS Libraries - TAMBAHKAN INI -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    // Initialize DataTable
    var table = $('#appointments-table').DataTable({
        responsive: true,
        processing: true,
        autoWidth: false,
        paging: true,
        serverSide: true,
        searching: true,
        ajax: "{{ route('appointments.dataappointments') }}",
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
            { data: 'patient_name', name: 'patient.first_name' },
            { data: 'appointment_date', name: 'appointment_date' },
            { data: 'queue_number', name: 'queue_number', orderable: false },
            { data: 'status_badge', name: 'status' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        order: [[2, 'desc']],
        lengthMenu: [10, 25, 50, 100],
        language: {
            processing: '<i class="fas fa-spinner fa-spin fa-3x fa-fw"></i><span class="sr-only">Loading...</span>',
            zeroRecords: "Tidak ada data janji temu",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
            infoFiltered: "(disaring dari _MAX_ total data)",
            lengthMenu: "Tampilkan _MENU_ data per halaman"
        }
    });

    // Open Create Modal
    $('#btn-add').click(function() {
        $('#appointmentForm').trigger("reset");
        $('#appointmentModalLabel').html("Tambah Janji Temu");
        $('#patient_id').val('').trigger('change');
        $('#appointmentModal').modal('show');
    });

    // Initialize Select2 when modal is shown
    $('#appointmentModal').on('shown.bs.modal', function () {
        $('#patient_id').select2({
            dropdownParent: $('#appointmentModal'),
            placeholder: 'Pilih Pasien',
            allowClear: true
        });
    });

    $('#editAppointmentModal').on('shown.bs.modal', function () {
        $('#edit_patient_id').select2({
            dropdownParent: $('#editAppointmentModal'),
            placeholder: 'Pilih Pasien',
            allowClear: true
        });
    });

    // Create Appointment Form Submit
    $('#appointmentForm').submit(function(e) {
        e.preventDefault();
        
        $.ajax({
            url: "{{ route('appointments.store') }}",
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                $('#appointmentModal').modal('hide');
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
            url: '/appointments/' + id + '/edit',
            type: 'GET',
            success: function(data) {
                $('#edit_appointment_id').val(data.id);
                $('#edit_patient_id').val(data.patient_id).trigger('change');
                $('#edit_appointment_date').val(data.appointment_date_only);
                $('#edit_appointment_time').val(data.appointment_time_only);
                $('#edit_status').val(data.status);
                $('#edit_notes').val(data.notes);
                
                $('#editAppointmentModal').modal('show');
            },
            error: function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Tidak dapat mengambil data appointment'
                });
            }
        });
    });

    // Edit Appointment Form Submit
    $('#editAppointmentForm').submit(function(e) {
        e.preventDefault();
        var id = $('#edit_appointment_id').val();
        
        $.ajax({
            url: '/appointments/' + id,
            method: 'PUT',
            data: $(this).serialize(),
            success: function(response) {
                $('#editAppointmentModal').modal('hide');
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
            url: '/appointments/' + id,
            type: 'GET',
            success: function(data) {
                var appointmentDate = new Date(data.appointment_date);
                var formattedDate = appointmentDate.toLocaleDateString('id-ID', { 
                    weekday: 'long', 
                    year: 'numeric', 
                    month: 'long', 
                    day: 'numeric' 
                });
                var formattedTime = appointmentDate.toLocaleTimeString('id-ID', { 
                    hour: '2-digit', 
                    minute: '2-digit' 
                });

                var statusBadges = {
                    'pending': '<span class="badge badge-warning">Menunggu</span>',
                    'confirmed': '<span class="badge badge-info">Terkonfirmasi</span>',
                    'completed': '<span class="badge badge-success">Selesai</span>',
                    'cancelled': '<span class="badge badge-danger">Dibatalkan</span>'
                };

                var detailHtml = `
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <th width="30%">Pasien</th>
                                <td>${data.patient.first_name} ${data.patient.last_name}</td>
                            </tr>
                            <tr>
                                <th>No. Rekam Medis</th>
                                <td>${data.patient.medical_record_number || '-'}</td>
                            </tr>
                            <tr>
                                <th>Tanggal</th>
                                <td>${formattedDate}</td>
                            </tr>
                            <tr>
                                <th>Waktu</th>
                                <td>${formattedTime}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>${statusBadges[data.status]}</td>
                            </tr>
                            <tr>
                                <th>Catatan</th>
                                <td>${data.notes || '-'}</td>
                            </tr>
                        </table>
                    </div>
                `;

                $('#appointment-detail').html(detailHtml);
                $('#showAppointmentModal').modal('show');
            },
            error: function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Tidak dapat mengambil data appointment'
                });
            }
        });
    });

    // Delete function with SweetAlert2
    window.deleteAppointment = function(id) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Appointment yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '/appointments/' + id,
                    type: 'DELETE',
                    data: { "_token": "{{ csrf_token() }}" },
                    success: function(result) {
                        table.ajax.reload();
                        Swal.fire({
                            icon: 'success',
                            title: 'Terhapus!',
                            text: 'Appointment berhasil dihapus.',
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