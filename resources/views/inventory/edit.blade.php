@extends('layouts.app')

@section('title', 'Edit Item Inventaris')

@push('style')

@section('main')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Edit Item Inventaris</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
                <div class="breadcrumb-item"><a href="{{ route('inventory.index') }}">Inventaris</a></div>
                <div class="breadcrumb-item">Edit Item</div>
            </div>
        </div>

        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Form Edit Item</h4>
                        </div>
                        <div class="card-body">
                            <form id="inventoryForm" action="{{ route('inventory.update', $inventory->item_id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                
                                <div class="form-group">
                                    <label>Nama Item <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('item_name') is-invalid @enderror" name="item_name" value="{{ old('item_name', $inventory->item_name) }}" required>
                                    @error('item_name')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Kuantitas <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('quantity') is-invalid @enderror" name="quantity" value="{{ old('quantity', $inventory->quantity) }}" min="0" required>
                                    @error('quantity')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Harga Satuan <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text">Rp</div>
                                        </div>
                                        <input type="text" 
                                               id="unit_price_display" 
                                               class="form-control currency-input @error('unit_price') is-invalid @enderror" 
                                               value="{{ number_format(old('unit_price', $inventory->unit_price), 0, ',', '.') }}" 
                                               placeholder="0">
                                        <input type="hidden" name="unit_price" id="unit_price_value" value="{{ old('unit_price', $inventory->unit_price) }}">
                                    </div>
                                    <small class="form-text text-muted">Contoh: 50.000 atau 1.500.000</small>
                                    @error('unit_price')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Supplier <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('supplier') is-invalid @enderror" name="supplier" value="{{ old('supplier', $inventory->supplier) }}" required>
                                    @error('supplier')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Tanggal Kedaluwarsa <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('expiration_date') is-invalid @enderror" name="expiration_date" value="{{ old('expiration_date', $inventory->expiration_date->format('Y-m-d')) }}" required>
                                    @error('expiration_date')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Update
                                    </button>
                                    <a href="{{ route('inventory.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left"></i> Kembali
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Format currency input
    function formatCurrency(value) {
        // Remove non-numeric characters
        let number = value.replace(/[^\d]/g, '');
        
        // Format with thousand separator
        return number.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    // Parse currency to number
    function parseCurrency(value) {
        return value.replace(/[^\d]/g, '');
    }

    // Handle currency input
    $('#unit_price_display').on('keyup', function() {
        let value = $(this).val();
        let formatted = formatCurrency(value);
        $(this).val(formatted);
        
        // Update hidden field with raw number
        let rawValue = parseCurrency(formatted);
        $('#unit_price_value').val(rawValue);
    });

    // Handle form submit
    $('#inventoryForm').on('submit', function(e) {
        // Ensure hidden field has the correct value
        let displayValue = $('#unit_price_display').val();
        let rawValue = parseCurrency(displayValue);
        $('#unit_price_value').val(rawValue);
    });
});
</script>
@endpush