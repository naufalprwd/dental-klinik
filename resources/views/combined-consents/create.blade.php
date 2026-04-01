<!-- Add Combined Consent Modal -->
<div class="modal fade" id="combinedConsentModal" tabindex="-1" role="dialog" aria-labelledby="combinedConsentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="combinedConsentModalLabel">
                    <i class="fas fa-file-contract"></i> Tambah Combined Consent
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="combinedConsentForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="patient_id">Pasien <span class="text-danger">*</span></label>
                        <select class="form-control select2" id="patient_id" name="patient_id" required>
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
                                <label for="treatment_type">Jenis Perawatan <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="treatment_type" name="treatment_type" placeholder="Contoh: Pemasangan Kawat Gigi" required>
                            </div>
                            <div class="form-group">
                                <label for="content">Isi Consent <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="content" name="content" rows="5" placeholder="Penjelasan detail tentang perawatan yang akan dilakukan dan persetujuan pasien..." required></textarea>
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
                                        <label for="amount_display">Jumlah Biaya <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Rp</span>
                                            </div>
                                            <input type="text" 
                                                   id="amount_display" 
                                                   class="form-control text-right" 
                                                   placeholder="0">
                                            <input type="hidden" name="amount" id="amount_value" required>
                                        </div>
                                        <small class="form-text text-muted">Contoh: 5.000.000</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="payment_method">Metode Pembayaran <span class="text-danger">*</span></label>
                                        <select class="form-control" id="payment_method" name="payment_method" required>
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
                                <label for="consent_date">Tanggal Consent <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="consent_date" name="consent_date" value="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="witness_name">Nama Saksi</label>
                                <input type="text" class="form-control" id="witness_name" name="witness_name" placeholder="Opsional">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="notes">Catatan Tambahan</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Catatan tambahan (opsional)"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-info">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>