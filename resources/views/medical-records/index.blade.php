@extends('layouts.app')

@section('title', 'Rekam Medis')

@section('main')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Rekam Medis</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
                <div class="breadcrumb-item">Rekam Medis</div>
            </div>
        </div>

        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Daftar Rekam Medis</h4>
                            <div class="section-header-button">
                                @if(in_array(auth()->user()->role, ['admin', 'doctor']))
                                <a href="{{ route('medical-records.create') }}" class="btn btn-primary">Tambah Rekam Medis</a>
                                @endif
                            </div>
                        </div>
                        <div class="card-body">
                            @if(session('success'))
                                <div class="alert alert-success alert-dismissible show fade">
                                    <div class="alert-body">
                                        <button class="close" data-dismiss="alert">
                                            <span>×</span>
                                        </button>
                                        {{ session('success') }}
                                    </div>
                                </div>
                            @endif

                            <div class="table-responsive">
                                <table class="table table-striped" id="medical-records-table">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Pasien</th>
                                            <th>Tanggal Kunjungan</th>
                                            <th>Diagnosis</th>
                                            <th>Perawatan</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($records as $record)
                                        <tr>
                                            <td>{{ $record->id }}</td>
                                            <td>{{ $record->patient->first_name }} {{ $record->patient->last_name }}</td>
                                            <td>{{ $record->visit_date->format('d/m/Y H:i') }}</td>
                                            <td>{{ \Illuminate\Support\Str::limit($record->diagnosis, 50) }}</td>
                                            <td>{{ \Illuminate\Support\Str::limit($record->treatment, 50) }}</td>
                                            <td>
                                                <a href="{{ route('medical-records.show', $record->id) }}" class="btn btn-info btn-sm">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                @if(in_array(auth()->user()->role, ['admin', 'doctor']))
                                                <a href="{{ route('medical-records.edit', $record->id) }}" class="btn btn-warning btn-sm">
                                                    <i class="fas fa-pencil-alt"></i>
                                                </a>
                                                <form action="{{ route('medical-records.destroy', $record->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus rekam medis ini?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                                @endif
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="6" class="text-center">Tidak ada data rekam medis</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div class="float-right">
                                {{ $records->links() }}
                            </div>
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
        $('#medical-records-table').dataTable({
            "paging": false,
            "info": false,
            "searching": true
        });
    });
</script>
@endpush