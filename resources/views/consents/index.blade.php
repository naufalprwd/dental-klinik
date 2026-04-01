@extends('layouts.app')

@section('title', 'Informed Consent')

@push('style')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap4.min.css">
@endpush

@section('main')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Informed Consent</h1>
            <div class="section-header-button">
                @if(in_array(auth()->user()->role, ['admin', 'doctor']))
                <button class="btn btn-primary" id="btn-add">
                    <i class="fas fa-plus"></i> Tambah Informed Consent
                </button>
                @endif
            </div>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
                <div class="breadcrumb-item">Informed Consent</div>
            </div>
        </div>

        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Daftar Informed Consent</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped" id="consent-table">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Pasien</th>
                                            <th>Jenis Perawatan</th>
                                            <th>Tanggal</th>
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
<div class="modal fade" id="addConsentModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-plus"></i> Tambah Informed Consent
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form id="addConsentForm" enctype="multipart/form-data">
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

                    <div class="form-group">
                        <label>Jenis Perawatan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="treatment_type" required placeholder="Contoh: Pencabutan Gigi, Scaling, dll">
                    </div>

                    <div class="form-group">
                        <label>Isi Persetujuan (Content) <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="content" rows="6" required placeholder="Tuliskan isi persetujuan tindakan medis yang akan dilakukan..."></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tanggal Consent <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" name="consent_date" value="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nama Saksi</label>
                                <input type="text" class="form-control" name="witness_name" placeholder="Nama saksi (opsional)">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Tanda Tangan Dokter</label>
                        <input type="file" class="form-control" name="doctor_signature" accept="image/*">
                        <small class="form-text text-muted">Upload file tanda tangan dokter (JPG, PNG, max 2MB)</small>
                    </div>

                    <div class="form-group">
                        <label>Catatan Tambahan</label>
                        <textarea class="form-control" name="notes" rows="3" placeholder="Catatan tambahan (opsional)"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Modal --}}
<div class="modal fade" id="editConsentModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title">
                    <i class="fas fa-edit"></i> Edit Informed Consent
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form id="editConsentForm" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" id="edit_consent_id">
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

                    <div class="form-group">
                        <label>Jenis Perawatan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_treatment_type" name="treatment_type" required>
                    </div>

                    <div class="form-group">
                        <label>Isi Persetujuan (Content) <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="edit_content" name="content" rows="6" required></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tanggal Consent <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="edit_consent_date" name="consent_date" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Nama Saksi</label>
                                <input type="text" class="form-control" id="edit_witness_name" name="witness_name">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Tanda Tangan Dokter</label>
                        <input type="file" class="form-control" name="doctor_signature" accept="image/*">
                        <small class="form-text text-muted">Upload file tanda tangan dokter baru (opsional, JPG, PNG, max 2MB)</small>
                        <div id="current-signature" class="mt-2"></div>
                    </div>

                    <div class="form-group">
                        <label>Catatan Tambahan</label>
                        <textarea class="form-control" id="edit_notes" name="notes" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save"></i> Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- View Modal --}}
<div class="modal fade" id="viewConsentModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">
                    <i class="fas fa-eye"></i> Detail Informed Consent
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body" id="consent-detail">
                <!-- Will be filled by JavaScript -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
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
        dropdownParent: $('#addConsentModal')
    });

    $('.select2-edit').select2({
        width: '100%',
        dropdownParent: $('#editConsentModal')
    });

    // DataTable
    var table = $('#consent-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route("consents.dataconsents") }}',
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'patient', name: 'patient'},
            {data: 'treatment_type', name: 'treatment_type'},
            {data: 'tanggal', name: 'tanggal'},
            {data: 'action', name: 'action', orderable: false, searchable: false}
        ]
    });

    // Open Add Modal
    $('#btn-add').click(function() {
        $('#addConsentForm')[0].reset();
        $('.select2').val(null).trigger('change');
        $('#addConsentModal').modal('show');
    });

    // Submit Add Form
    $('#addConsentForm').submit(function(e) {
        e.preventDefault();
        
        var formData = new FormData(this);
        
        $.ajax({
            url: '{{ route("consents.store") }}',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                $('#addConsentModal').modal('hide');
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
            url: '/clinic/consents/' + id + '/edit',
            type: 'GET',
            success: function(response) {
                var data = response.data;
                $('#edit_consent_id').val(data.id);
                $('#edit_patient_id').val(data.patient_id).trigger('change');
                $('#edit_treatment_type').val(data.treatment_type);
                $('#edit_content').val(data.content);
                $('#edit_consent_date').val(data.consent_date);
                $('#edit_witness_name').val(data.witness_name);
                $('#edit_notes').val(data.notes);
                
                // Show current signature if exists
                if (data.doctor_signature) {
                    $('#current-signature').html('<p>Tanda tangan saat ini:</p><img src="/' + data.doctor_signature + '" class="img-thumbnail" style="max-width: 200px;">');
                } else {
                    $('#current-signature').html('');
                }
                
                $('#editConsentModal').modal('show');
            },
            error: function(xhr) {
                swal({
                    title: 'Error!',
                    text: 'Gagal mengambil data consent',
                    icon: 'error'
                });
            }
        });
    });

    // Submit Edit Form
    $('#editConsentForm').submit(function(e) {
        e.preventDefault();
        var id = $('#edit_consent_id').val();
        var formData = new FormData(this);
        
        $.ajax({
            url: '/clinic/consents/' + id,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                $('#editConsentModal').modal('hide');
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

    // View Detail
    $(document).on('click', '.btn-view', function() {
        var id = $(this).data('id');
        
        $.ajax({
            url: '/clinic/consents/' + id,
            type: 'GET',
            success: function(response) {
                var data = response.data;
                var signatureHtml = data.doctor_signature 
                    ? '<img src="/' + data.doctor_signature + '" class="img-thumbnail" style="max-width: 200px;">'
                    : '-';
                    
                var detailHtml = `
                    <table class="table table-bordered">
                        <tr>
                            <th width="30%">Pasien</th>
                            <td>${data.patient.first_name} ${data.patient.last_name}</td>
                        </tr>
                        <tr>
                            <th>Jenis Perawatan</th>
                            <td>${data.treatment_type || '-'}</td>
                        </tr>
                        <tr>
                            <th>Isi Persetujuan</th>
                            <td style="white-space: pre-wrap;">${data.content}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Consent</th>
                            <td>${data.consent_date ? new Date(data.consent_date).toLocaleDateString('id-ID') : '-'}</td>
                        </tr>
                        <tr>
                            <th>Nama Saksi</th>
                            <td>${data.witness_name || '-'}</td>
                        </tr>
                        <tr>
                            <th>Tanda Tangan Dokter</th>
                            <td>${signatureHtml}</td>
                        </tr>
                        <tr>
                            <th>Catatan</th>
                            <td>${data.notes || '-'}</td>
                        </tr>
                        <tr>
                            <th>Ditandatangani Pada</th>
                            <td>${data.signed_at ? new Date(data.signed_at).toLocaleString('id-ID') : '-'}</td>
                        </tr>
                        <tr>
                            <th>Dibuat Pada</th>
                            <td>${new Date(data.created_at).toLocaleString('id-ID')}</td>
                        </tr>
                    </table>
                `;
                
                $('#consent-detail').html(detailHtml);
                $('#viewConsentModal').modal('show');
            },
            error: function(xhr) {
                swal({
                    title: 'Error!',
                    text: 'Gagal mengambil data consent',
                    icon: 'error'
                });
            }
        });
    });

    // Delete Consent
    window.deleteConsent = function(id) {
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
                    url: '/clinic/consents/' + id,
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
                            buttons: false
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