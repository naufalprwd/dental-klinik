@extends('layouts.app')

@section('title', 'Financial Consent')

@push('style')
<!-- CSS Libraries -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap4.min.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush

@section('main')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Financial Consent</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
                <div class="breadcrumb-item"><a href="#">Manajemen Klinik</a></div>
                <div class="breadcrumb-item">Financial Consent</div>
            </div>
        </div>

        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4><i class="fas fa-money-bill-wave"></i> Daftar Financial Consent</h4>
                            <div class="card-header-action">
                                <a href="#" class="btn btn-icon btn-success" id="btn-add">
                                    <i class="fas fa-plus"></i> Tambah Financial Consent
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped" id="financial-consents-table">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Pasien</th>
                                            <th>Tanggal</th>
                                            <th>Jumlah Biaya</th>
                                            <th>Metode Pembayaran</th>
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
@include('financial-consents.create')
@include('financial-consents.edit')
@include('financial-consents.show')
@endsection

@push('scripts')
<!-- JS Libraries -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    // Initialize DataTable
    var table = $('#financial-consents-table').DataTable({
        responsive: true,
        processing: true,
        autoWidth: false,
        paging: true,
        serverSide: true,
        searching: true,
        ajax: "{{ route('financial-consents.datafinancialconsents') }}",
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
            { data: 'consent_date_formatted', name: 'consent_date' },
            { data: 'amount_formatted', name: 'amount' },
            { data: 'payment_method_badge', name: 'payment_method' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        order: [[2, 'desc']],
        lengthMenu: [10, 25, 50, 100],
        language: {
            processing: '<i class="fas fa-spinner fa-spin fa-3x fa-fw"></i><span class="sr-only">Loading...</span>',
            zeroRecords: "Tidak ada data financial consent",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
            infoFiltered: "(disaring dari _MAX_ total data)",
            lengthMenu: "Tampilkan _MENU_ data per halaman"
        }
    });

    // Initialize Select2
    $('.select2').select2({
        theme: 'bootstrap4',
        width: '100%'
    });

    // Open Create Modal
    $('#btn-add').click(function(e) {
        e.preventDefault();
        $('#addFinancialConsentForm')[0].reset();
        $('#patient_id').val('').trigger('change');
        $('#financialConsentModal').modal('show');
    });

    // Initialize Select2 when modal is shown
    $('#financialConsentModal').on('shown.bs.modal', function () {
        $('#patient_id').select2({
            dropdownParent: $('#financialConsentModal'),
            placeholder: 'Pilih Pasien',
            allowClear: true
        });
    });

    $('#editFinancialConsentModal').on('shown.bs.modal', function () {
        $('#edit_patient_id').select2({
            dropdownParent: $('#editFinancialConsentModal'),
            placeholder: 'Pilih Pasien',
            allowClear: true
        });
    });

    // Format currency input
    function formatCurrency(value) {
        let number = value.replace(/[^\d]/g, '');
        return number.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function parseCurrency(value) {
        return value.replace(/[^\d]/g, '');
    }

    // Handle currency input for create
    $('#amount_display').on('keyup', function() {
        let value = $(this).val();
        let formatted = formatCurrency(value);
        $(this).val(formatted);
        $('#amount_value').val(parseCurrency(formatted));
    });

    // Handle currency input for edit
    $('#edit_amount_display').on('keyup', function() {
        let value = $(this).val();
        let formatted = formatCurrency(value);
        $(this).val(formatted);
        $('#edit_amount_value').val(parseCurrency(formatted));
    });

    // Submit Add Form
    $('#addFinancialConsentForm').submit(function(e) {
        e.preventDefault();
        
        // Auto-generate content berdasarkan amount dan payment method
        var amount = $('#add_amount').val();
        var paymentMethod = $('#add_payment_method option:selected').text();
        var formattedAmount = new Intl.NumberFormat('id-ID').format(amount);
        
        var content = `Persetujuan pembayaran biaya perawatan sebesar Rp ${formattedAmount} dengan metode ${paymentMethod}`;
        $('#add_content').val(content);
        
        $.ajax({
            url: '{{ route("financial-consents.store") }}',
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                // Tutup modal terlebih dahulu
                $('#financialConsentModal').modal('hide');
                
                // Reload table
                table.ajax.reload();
                
                // Tampilkan notifikasi sukses dengan Swal (SweetAlert2)
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: response.message || 'Data financial consent berhasil disimpan',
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
                    errorMessage = xhr.responseJSON?.message || 'Terjadi kesalahan';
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
            url: '/clinic/financial-consents/' + id + '/edit',
            type: 'GET',
            success: function(data) {
                $('#edit_consent_id').val(data.id);
                $('#edit_patient_id').val(data.patient_id).trigger('change');
                $('#edit_amount_display').val(data.amount ? new Intl.NumberFormat('id-ID').format(data.amount) : '');
                $('#edit_amount_value').val(data.amount);
                $('#edit_payment_method').val(data.payment_method);
                $('#edit_consent_date').val(data.consent_date);
                $('#edit_notes').val(data.notes);
                $('#edit_witness_name').val(data.witness_name);
                
                $('#editFinancialConsentModal').modal('show');
            },
            error: function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Tidak dapat mengambil data financial consent'
                });
            }
        });
    });

    // Submit Edit Form
    $('#editFinancialConsentForm').submit(function(e) {
        e.preventDefault();
        var id = $('#edit_consent_id').val();
        
        // Auto-generate content
        var amount = $('#edit_amount_value').val();
        var paymentMethod = $('#edit_payment_method option:selected').text();
        var formattedAmount = new Intl.NumberFormat('id-ID').format(amount);
        
        var content = `Persetujuan pembayaran biaya perawatan sebesar Rp ${formattedAmount} dengan metode ${paymentMethod}`;
        $('#edit_content').val(content);
        
        $.ajax({
            url: '/clinic/financial-consents/' + id,
            method: 'PUT',
            data: $(this).serialize(),
            success: function(response) {
                // Tutup modal terlebih dahulu
                $('#editFinancialConsentModal').modal('hide');
                
                // Reload table
                table.ajax.reload();
                
                // Tampilkan notifikasi sukses
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: response.message || 'Data financial consent berhasil diupdate',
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
            url: '/clinic/financial-consents/' + id,
            type: 'GET',
            success: function(data) {
                var paymentMethods = {
                    'cash': '<span class="badge badge-success">Tunai</span>',
                    'transfer': '<span class="badge badge-info">Transfer</span>',
                    'debit': '<span class="badge badge-primary">Debit</span>',
                    'credit': '<span class="badge badge-warning">Kredit</span>',
                    'insurance': '<span class="badge badge-secondary">Asuransi</span>'
                };

                var detailHtml = `
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <th width="30%">Pasien</th>
                                <td>${data.patient.first_name} ${data.patient.last_name}</td>
                            </tr>
                            <tr>
                                <th>Tipe Consent</th>
                                <td><span class="badge badge-success"><i class="fas fa-money-bill-wave"></i> Financial Consent</span></td>
                            </tr>
                            <tr>
                                <th>Jumlah Biaya</th>
                                <td><strong class="text-success">Rp ${new Intl.NumberFormat('id-ID').format(data.amount)}</strong></td>
                            </tr>
                            <tr>
                                <th>Metode Pembayaran</th>
                                <td>${paymentMethods[data.payment_method] || data.payment_method}</td>
                            </tr>
                            <tr>
                                <th>Tanggal Consent</th>
                                <td>${new Date(data.consent_date).toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' })}</td>
                            </tr>
                            ${data.witness_name ? `
                            <tr>
                                <th>Nama Saksi</th>
                                <td>${data.witness_name}</td>
                            </tr>
                            ` : ''}
                            ${data.notes ? `
                            <tr>
                                <th>Catatan</th>
                                <td>${data.notes}</td>
                            </tr>
                            ` : ''}
                            <tr>
                                <th>Dibuat Pada</th>
                                <td>${new Date(data.created_at).toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' })}</td>
                            </tr>
                        </table>
                    </div>
                `;

                $('#financial-consent-detail').html(detailHtml);
                $('#showFinancialConsentModal').modal('show');
            },
            error: function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Tidak dapat mengambil data financial consent'
                });
            }
        });
    });

    // Delete function with SweetAlert2
    window.deleteFinancialConsent = function(id) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data financial consent yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '/clinic/financial-consents/' + id,
                    type: 'DELETE',
                    data: { "_token": "{{ csrf_token() }}" },
                    success: function(result) {
                        table.ajax.reload();
                        Swal.fire({
                            icon: 'success',
                            title: 'Terhapus!',
                            text: 'Data financial consent berhasil dihapus.',
                            timer: 1500,
                            showConfirmButton: true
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

    // Reset form when modal is closed
    $('#financialConsentModal').on('hidden.bs.modal', function () {
        $('#addFinancialConsentForm')[0].reset();
        $('#patient_id').val('').trigger('change');
    });

    $('#editFinancialConsentModal').on('hidden.bs.modal', function () {
        $('#editFinancialConsentForm')[0].reset();
        $('#edit_patient_id').val('').trigger('change');
    });
});
</script>
@endpush