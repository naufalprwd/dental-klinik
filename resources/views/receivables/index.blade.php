@extends('layouts.app')

@section('title', 'Data Piutang')

@push('style')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap4.min.css">
@endpush

@section('main')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Data Piutang</h1>
            <div class="section-header-button">
            </div>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
                <div class="breadcrumb-item">Data Piutang</div>
            </div>
        </div>

        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Daftar Data Piutang</h4>
                            <button class="btn btn-primary" id="btn-add">
                                <i class="fas fa-plus"></i> Tambah Piutang
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped" id="receivables-table">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Pasien</th>
                                            <th>Total Piutang</th>
                                            <th>Sudah Dibayar</th>
                                            <th>Sisa</th>
                                            <th>Jatuh Tempo</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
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

{{-- Add Modal --}}
<div class="modal fade" id="addReceivableModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-plus"></i> Tambah Data Piutang
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form id="addReceivableForm">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Pasien <span class="text-danger">*</span></label>
                        <select class="form-control select2" name="patient_id" required>
                            <option value="">Pilih Pasien</option>
                            @foreach($patients as $patient)
                            <option value="{{ $patient->id }}">
                                {{ $patient->first_name }} {{ $patient->last_name }} - {{ $patient->phone_number }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Total Piutang <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Rp</span>
                                    </div>
                                    <input type="number" class="form-control" name="amount" id="amount" required min="0" step="1000" placeholder="Contoh: 500000">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Sudah Dibayar <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Rp</span>
                                    </div>
                                    <input type="number" class="form-control" name="paid_amount" id="paid_amount" required min="0" step="1000" value="0" placeholder="Contoh: 100000">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Jatuh Tempo <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" name="due_date" required>
                    </div>

                    <div class="form-group">
                        <label>Catatan</label>
                        <textarea class="form-control" name="notes" rows="3" placeholder="Catatan tambahan (opsional)"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Modal --}}
<div class="modal fade" id="editReceivableModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title">
                    <i class="fas fa-edit"></i> Edit Data Piutang
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form id="editReceivableForm">
                @csrf
                @method('PUT')
                <input type="hidden" id="edit_receivable_id">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Pasien <span class="text-danger">*</span></label>
                        <select class="form-control select2-edit" id="edit_patient_id" name="patient_id" required>
                            <option value="">Pilih Pasien</option>
                            @foreach($patients as $patient)
                            <option value="{{ $patient->id }}">
                                {{ $patient->first_name }} {{ $patient->last_name }} - {{ $patient->phone_number }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Total Piutang <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Rp</span>
                                    </div>
                                    <input type="number" class="form-control" id="edit_amount" name="amount" required min="0" step="1000">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Sudah Dibayar <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Rp</span>
                                    </div>
                                    <input type="number" class="form-control" id="edit_paid_amount" name="paid_amount" required min="0" step="1000">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Jatuh Tempo <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="edit_due_date" name="due_date" required>
                    </div>

                    <div class="form-group">
                        <label>Catatan</label>
                        <textarea class="form-control" id="edit_notes" name="notes" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save"></i> Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap4.min.js"></script>
<script src="{{ asset('library/sweetalert/dist/sweetalert.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    // Initialize Select2
    $('.select2').select2({
        width: '100%',
        dropdownParent: $('#addReceivableModal')
    });

    $('.select2-edit').select2({
        width: '100%',
        dropdownParent: $('#editReceivableModal')
    });

    // DataTable
    var table = $('#receivables-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("receivables.datareceivables") }}',
    columns: [
        {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
        {data: 'patient_name', name: 'patient_name'},
        {data: 'amount_formatted', name: 'amount'},
        {data: 'paid_amount_formatted', name: 'paid_amount'},
        {data: 'remaining_amount_formatted', name: 'remaining_amount'},
        {data: 'due_date_formatted', name: 'due_date'}, // GANTI DARI 'due_date' KE 'due_date_formatted'
        {data: 'status_badge', name: 'status'},
        {data: 'action', name: 'action', orderable: false, searchable: false}
    ]
    });

    // Auto-calculate remaining amount
    $('#amount, #paid_amount').on('input', function() {
        var amount = parseFloat($('#amount').val()) || 0;
        var paidAmount = parseFloat($('#paid_amount').val()) || 0;
        var remaining = amount - paidAmount;
        
        if (paidAmount > amount) {
            alert('Jumlah yang sudah dibayar tidak boleh lebih dari total piutang');
            $('#paid_amount').val(amount);
        }
    });

    $('#edit_amount, #edit_paid_amount').on('input', function() {
        var amount = parseFloat($('#edit_amount').val()) || 0;
        var paidAmount = parseFloat($('#edit_paid_amount').val()) || 0;
        var remaining = amount - paidAmount;
        
        if (paidAmount > amount) {
            alert('Jumlah yang sudah dibayar tidak boleh lebih dari total piutang');
            $('#edit_paid_amount').val(amount);
        }
    });

    // Open Add Modal
    $('#btn-add').click(function() {
        $('#addReceivableForm')[0].reset();
        $('.select2').val(null).trigger('change');
        $('#addReceivableModal').modal('show');
    });

    // Submit Add Form
    $('#addReceivableForm').submit(function(e) {
        e.preventDefault();
        
        $.ajax({
            url: '{{ route("receivables.store") }}',
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                $('#addReceivableModal').modal('hide');
                table.ajax.reload();
                
                swal({
                    title: 'Berhasil!',
                    text: response.message,
                    icon: 'success',
                    timer: 1500,
                    buttons: true
                });
            },
            error: function(xhr) {
                var errors = xhr.responseJSON?.errors;
                var errorMessage = '';
                
                if (errors) {
                    $.each(errors, function(key, value) {
                        errorMessage += value + '\n';
                    });
                } else {
                    errorMessage = xhr.responseJSON?.message || 'Terjadi kesalahan';
                }
                
                swal({
                    title: 'Error!',
                    text: errorMessage,
                    icon: 'error'
                });
            }
        });
    });

    // Open Edit Modal
    $(document).on('click', '.btn-edit', function() {
        var id = $(this).data('id');
        
        $.ajax({
            url: '/clinic/receivables/' + id + '/edit',
            type: 'GET',
            success: function(data) {
                $('#edit_receivable_id').val(data.id);
                $('#edit_patient_id').val(data.patient_id).trigger('change');
                $('#edit_amount').val(data.amount);
                $('#edit_paid_amount').val(data.paid_amount);
                $('#edit_due_date').val(data.due_date);
                $('#edit_notes').val(data.notes);
                $('#editReceivableModal').modal('show');
            },
            error: function(xhr) {
                swal({
                    title: 'Error!',
                    text: 'Tidak dapat mengambil data piutang',
                    icon: 'error'
                });
            }
        });
    });

    // Submit Edit Form
    $('#editReceivableForm').submit(function(e) {
        e.preventDefault();
        var id = $('#edit_receivable_id').val();
        
        $.ajax({
            url: '/clinic/receivables/' + id,
            method: 'PUT',
            data: $(this).serialize(),
            success: function(response) {
                $('#editReceivableModal').modal('hide');
                table.ajax.reload();
                
                swal({
                    title: 'Berhasil!',
                    text: response.message,
                    icon: 'success',
                    timer: 1500,
                    buttons: true
                });
            },
            error: function(xhr) {
                var errors = xhr.responseJSON?.errors;
                var errorMessage = '';
                
                if (errors) {
                    $.each(errors, function(key, value) {
                        errorMessage += value + '\n';
                    });
                } else {
                    errorMessage = xhr.responseJSON?.message || 'Terjadi kesalahan';
                }
                
                swal({
                    title: 'Error!',
                    text: errorMessage,
                    icon: 'error'
                });
            }
        });
    });

    // Delete Receivable
    window.deleteReceivable = function(id) {
        swal({
            title: 'Apakah Anda yakin?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            buttons: {
                cancel: {
                    text: 'Batal',
                    value: null,
                    visible: true,
                    className: '',
                    closeModal: true,
                },
                confirm: {
                    text: 'Ya, hapus!',
                    value: true,
                    visible: true,
                    className: 'bg-danger',
                    closeModal: true
                }
            },
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    url: '/clinic/receivables/' + id,
                    type: 'DELETE',
                    data: {
                        "_token": "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        table.ajax.reload();
                        swal({
                            title: 'Terhapus!',
                            text: response.message,
                            icon: 'success',
                            timer: 1500,
                            buttons: true
                        });
                    },
                    error: function(xhr) {
                        swal({
                            title: 'Error!',
                            text: xhr.responseJSON?.message || 'Gagal menghapus data',
                            icon: 'error'
                        });
                    }
                });
            }
        });
    }
});
</script>
@endpush