<!-- Add Financial Consent Modal -->
<div class="modal fade" id="financialConsentModal" tabindex="-1" role="dialog" aria-labelledby="financialConsentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="financialConsentModalLabel">
                    <i class="fas fa-money-bill-wave"></i> Tambah Financial Consent
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="addFinancialConsentForm">
                @csrf
                <div class="modal-body">
                    {{-- Hidden field untuk content (auto-generated) --}}
                    <input type="hidden" name="content" id="add_content">
                    <input type="hidden" name="treatment_type" value="Pembayaran Biaya Perawatan">
                    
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
                                <label>Jumlah Biaya <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="amount" id="add_amount" required min="0" step="1000" placeholder="Contoh: 500000">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Metode Pembayaran <span class="text-danger">*</span></label>
                                <select class="form-control" name="payment_method" id="add_payment_method" required>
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
                        <label>Tanggal Consent <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" name="consent_date" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="form-group">
                        <label>Catatan Tambahan</label>
                        <textarea class="form-control" name="notes" rows="3" placeholder="Catatan tambahan (opsional)"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>