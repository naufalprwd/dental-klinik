@extends('layouts.app')

@section('title', 'Odontogram')

@section('main')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Odontogram</h1>
            <div class="section-header-button">
                <a href="{{ route('odontograms.create') }}" class="btn btn-primary">Tambah Odontogram</a>
            </div>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
                <div class="breadcrumb-item">Odontogram</div>
            </div>
        </div>

        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped" id="odontogram-table">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Pasien</th>
                                            <th>Tanggal</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($odontograms as $odontogram)
                                        <tr>
                                            <td>{{ $odontogram->id }}</td>
                                            <td>{{ $odontogram->patient->first_name }} {{ $odontogram->patient->last_name }}</td>
                                            <td>{{ $odontogram->created_at->format('d/m/Y H:i') }}</td>
                                            <td>
                                                <a href="{{ route('odontograms.show', $odontogram->id) }}" class="btn btn-info btn-sm">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('odontograms.edit', $odontogram->id) }}" class="btn btn-primary btn-sm">
                                                    <i class="fas fa-pencil-alt"></i>
                                                </a>
                                                <form action="{{ route('odontograms.destroy', $odontogram->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        @endforeach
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
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#odontogram-table').DataTable();
});
</script>
@endpush