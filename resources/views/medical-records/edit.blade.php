@extends('layouts.app')

@section('title', 'Edit Rekam Medis')

@section('main')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Edit Rekam Medis</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
                <div class="breadcrumb-item"><a href="{{ route('medical-records.index') }}">Rekam Medis</a></div>
                <div class="breadcrumb-item">Edit Rekam Medis</div>
            </div>
        </div>

        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Form Edit Rekam Medis</h4>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('medical-records.update', $medicalRecord->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="form-group">
                                    <label>Pasien</label>
                                    <select name="patient_id" class="form-control select2 @error('patient_id') is-invalid @enderror">
                                        <option value="" disabled>-- Pilih Pasien --</option>
                                        @foreach($patients as $patient)
                                            <option value="{{ $patient->id }}" {{ (old('patient_id', $medicalRecord->patient_id) == $patient->id) ? 'selected' : '' }}>
                                                {{ $patient->first_name }} {{ $patient->last_name }} ({{ $patient->phone_number }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('patient_id')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Tanggal & Waktu Kunjungan</label>
                                    <input type="datetime-local" class="form-control @error('visit_date') is-invalid @enderror" name="visit_date" value="{{ old('visit_date', $medicalRecord->visit_date->format('Y-m-d\TH:i')) }}">
                                    @error('visit_date')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Diagnosis</label>
                                    <textarea class="form-control @error('diagnosis') is-invalid @enderror" name="diagnosis" style="height: 100px">{{ old('diagnosis', $medicalRecord->diagnosis) }}</textarea>
                                    @error('diagnosis')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Perawatan</label>
                                    <textarea class="form-control @error('treatment') is-invalid @enderror" name="treatment" style="height: 100px">{{ old('treatment', $medicalRecord->treatment) }}</textarea>
                                    @error('treatment')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Resep</label>
                                    <textarea class="form-control @error('prescription') is-invalid @enderror" name="prescription" style="height: 100px">{{ old('prescription', $medicalRecord->prescription) }}</textarea>
                                    @error('prescription')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary">Perbarui</button>
                                    <a href="{{ route('medical-records.index') }}" class="btn btn-secondary">Batal</a>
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
        $('.select2').select2();
    });
</script>
@endpush