<!-- Edit Expense Modal -->
<div class="modal fade" id="editExpenseModal" tabindex="-1" role="dialog" aria-labelledby="editExpenseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editExpenseModalLabel">Edit Data Pengeluaran</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editExpenseForm" method="POST">
                @csrf
                <input type="hidden" name="_method" value="PUT">
                <input type="hidden" name="id" id="edit_expense_id">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="edit_description">Deskripsi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_description" name="description" required>
                    </div>

                    <div class="form-group">
                        <label for="edit_amount">Jumlah <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Rp</span>
                            </div>
                            <input type="number" class="form-control" id="edit_amount" name="amount" min="0" step="1000" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="edit_date">Tanggal <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="edit_date" name="date" required>
                    </div>

                    <div class="form-group">
                        <label for="edit_category">Kategori <span class="text-danger">*</span></label>
                        <select class="form-control" id="edit_category" name="category" required>
                            <option value="">Pilih Kategori</option>
                            <option value="supplies">Perlengkapan</option>
                            <option value="equipment">Peralatan</option>
                            <option value="maintenance">Pemeliharaan</option>
                            <option value="utilities">Utilitas</option>
                            <option value="others">Lainnya</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="edit_invoice_number">No. Invoice</label>
                        <input type="text" class="form-control" id="edit_invoice_number" name="invoice_number">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning" id="updateBtn">
                        <i class="fas fa-save"></i> Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>