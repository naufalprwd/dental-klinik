<!-- Edit Combined Consent Modal -->
<div class="modal fade" id="editCombinedConsentModal" tabindex="-1" role="dialog" aria-labelledby="editCombinedConsentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title" id="editCombinedConsentModalLabel">
                    <i class="fas fa-edit"></i> Edit Combined Consent
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editCombinedConsentForm" method="POST">
                @csrf
                <input type="hidden" name="_method" value="PUT">
                <input type="hidden" name="id" id="edit_consent_id">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="edit_patient_id">Pasien <span class="text-danger">*</span></label>
                        <select class="form-control select2" id="edit_patient_id" name="patient_id" required>
                            <option value="">Pilih Pasien</option>
                            @foreach($patients as $patient)
                                <option value="{{ $patient->id }}">
                                    {{ $patient->first_name }} {{ $patient->last_name }} - {{ $patient->phone }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Informed Consent Section -->
                    <div class="card bg-light mb-3">
                        <div class="card-header">
                            <h6 class="mb-0"><i class="fas fa-file-medical"></i> Informasi Medis</h6>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="edit_treatment_type">Jenis Perawatan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="edit_treatment_type" name="treatment_type" required>
                            </div>
                            <div class="form-group">
                                <label for="edit_content">Isi Consent <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="edit_content" name="content" rows="5" required></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Financial Consent Section -->
                    <div class="card bg-light mb-3">
                        <div class="card-header">
                            <h6 class="mb-0"><i class="fas fa-dollar-sign"></i> Informasi Keuangan</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="edit_amount_display">Jumlah Biaya <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Rp</span>
                                            </div>
                                            <input type="text" 
                                                   id="edit_amount_display" 
                                                   class="form-control text-right" 
                                                   placeholder="0">
                                            <input type="hidden" name="amount" id="edit_amount_value" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="edit_payment_method">Metode Pembayaran <span class="text-danger">*</span></label>
                                        <select class="form-control" id="edit_payment_method" name="payment_method" required>
                                            <option value="">Pilih Metode</option>
                                            <option value="cash">Tunai</option>
                                            <option value="transfer">Transfer Bank</option>
                                            <option value="debit">Kartu Debit</option>
                                            <option value="credit">Kartu Kredit</option>
                                            <option value="insurance">Asuransi</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_consent_date">Tanggal Consent <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="edit_consent_date" name="consent_date" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_witness_name">Nama Saksi</label>
                                <input type="text" class="form-control" id="edit_witness_name" name="witness_name">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="edit_notes">Catatan Tambahan</label>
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