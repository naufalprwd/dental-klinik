@extends('layouts.app')

@section('title', 'Detail Rekam Medis')

@section('main')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Detail Rekam Medis</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
                <div class="breadcrumb-item"><a href="{{ route('medical-records.index') }}">Rekam Medis</a></div>
                <div class="breadcrumb-item">Detail</div>
            </div>
        </div>

        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Informasi Rekam Medis #{{ $medicalRecord->id }}</h4>
                        </div>
                        <div class="card-body">
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <h5>Informasi Pasien</h5>
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <tr>
                                                <th style="width: 200px">Nama Pasien</th>
                                                <td>{{ $medicalRecord->patient->first_name }} {{ $medicalRecord->patient->last_name }}</td>
                                            </tr>
                                            <tr>
                                                <th>Tanggal Lahir</th>
                                                <td>{{ \Carbon\Carbon::parse($medicalRecord->patient->birth_date)->format('d F Y') }}</td>
                                            </tr>
                                            <tr>
                                                <th>No. Telepon</th>
                                                <td>{{ $medicalRecord->patient->phone_number }}</td>
                                            </tr>
                                            <tr>
                                                <th>Email</th>
                                                <td>{{ $medicalRecord->patient->email }}</td>
                                            </tr>
                                            <tr>
                                                <th>Alamat</th>
                                                <td>{{ $medicalRecord->patient->address }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h5>Informasi Kunjungan</h5>
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <tr>
                                                <th style="width: 200px">Tanggal Kunjungan</th>
                                                <td>{{ $medicalRecord->visit_date->format('d F Y H:i') }}</td>
                                            </tr>
                                            <tr>
                                                <th>Diagnosis</th>
                                                <td>{{ $medicalRecord->diagnosis }}</td>
                                            </tr>
                                            <tr>
                                                <th>Perawatan</th>
                                                <td>{{ $medicalRecord->treatment }}</td>
                                            </tr>
                                            <tr>
                                                <th>Resep</th>
                                                <td>{{ $medicalRecord->prescription }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12">
                                    <div class="card bg-primary text-white">
                                        <div class="card-header">
                                            <h4 class="text-white">Riwayat Rekam Medis Pasien</h4>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-striped text-white">
                                                    <thead>
                                                        <tr>
                                                            <th>Tanggal</th>
                                                            <th>Diagnosis</th>
                                                            <th>Perawatan</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($medicalRecord->patient->medicalRecords()->orderBy('visit_date', 'desc')->get() as $record)
                                                        <tr class="{{ $record->id == $medicalRecord->id ? 'bg-info' : '' }}">
                                                            <td>{{ $record->visit_date->format('d/m/Y H:i') }}</td>
                                                            <td>{{ \Illuminate\Support\Str::limit($record->diagnosis, 50) }}</td>
                                                            <td>{{ \Illuminate\Support\Str::limit($record->treatment, 50) }}</td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mt-4">
                                    <div class="col-12">
                                        @if(in_array(auth()->user()->role, ['admin', 'doctor']))
                                        <a href="{{ route('medical-records.edit', $medicalRecord->id) }}" class="btn btn-warning">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('medical-records.destroy', $medicalRecord->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus rekam medis ini?')">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                        @endif
                                        <a href="{{ route('medical-records.index') }}" class="btn btn-secondary">
                                            <i class="fas fa-arrow-left"></i> Kembali
                                        </a>
                                        <a href="{{ route('patients.show', $medicalRecord->patient_id) }}" class="btn btn-info float-right">
                                            <i class="fas fa-user"></i> Lihat Detail Pasien
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection