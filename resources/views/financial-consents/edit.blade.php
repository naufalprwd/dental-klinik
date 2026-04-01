<!-- Edit Financial Consent Modal -->
<div class="modal fade" id="editFinancialConsentModal" tabindex="-1" role="dialog" aria-labelledby="editFinancialConsentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title" id="editFinancialConsentModalLabel">
                    <i class="fas fa-edit"></i> Edit Financial Consent
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editFinancialConsentForm" method="POST">
                @csrf
                <input type="hidden" name="_method" value="PUT">
                <input type="hidden" name="id" id="edit_consent_id">
                <input type="hidden" name="content" id="edit_content">
                <input type="hidden" name="treatment_type" value="Pembayaran Biaya Perawatan">
                
                <div class="modal-body">
                    <div class="form-group">
                        <label for="edit_patient_id">Pasien <span class="text-danger">*</span></label>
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
                                <label for="edit_amount">Jumlah Biaya <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Rp</span>
                                    </div>
                                    <input type="number" class="form-control" id="edit_amount" name="amount" required min="0" step="1000" placeholder="Contoh: 500000">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="edit_payment_method">Metode Pembayaran <span class="text-danger">*</span></label>
                                <select class="form-control" id="edit_payment_method" name="payment_method" required>
                                    <option value="">Pilih Metode</option>
                                    <option value="cash">Cash</option>
                                    <option value="transfer">Transfer</option>
                                    <option value="debit">Debit Card</option>
                                    <option value="credit">Credit Card</option>
                                    <option value="insurance">Insurance</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="edit_consent_date">Tanggal Consent <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="edit_consent_date" name="consent_date" required>
                    </div>

                    <div class="form-group">
                        <label for="edit_notes">Catatan Tambahan</label>
                        <textarea class="form-control" id="edit_notes" name="notes" rows="3" placeholder="Catatan tambahan (opsional)"></textarea>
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