
@extends('layouts.app')

@section('title', 'Manajemen Inventaris')

@section('main')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Manajemen Inventaris</h1>

            {{-- Admin Only --}}
            @if(in_array(auth()->user()->role, ['admin']))
            <div class="section-header-button">
                <a href="{{ route('inventory.create') }}" class="btn btn-primary">Tambah Item</a>
            </div>
            @endif
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
                <div class="breadcrumb-item">Manajemen Inventaris</div>
            </div>
        </div>

        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Daftar Inventaris</h4>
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
                                <table class="table table-striped" id="inventory-table">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Nama Item</th>
                                            <th>Kuantitas</th>
                                            <th>Harga Satuan</th>
                                            <th>Supplier</th>
                                            <th>Tgl Kedaluwarsa</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($items as $item)
                                        <tr>
                                            <td>{{ $item->item_id }}</td>
                                            <td>{{ $item->item_name }}</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                            <td>{{ $item->supplier }}</td>
                                            <td>{{ $item->expiration_date->format('d/m/Y') }}</td>
                                            <td>
                                                <a href="{{ route('inventory.show', $item->item_id) }}" class="btn btn-info btn-sm"><i class="fas fa-eye"></i></a>
                                                {{-- Admin Only --}}
                                                @if(in_array(auth()->user()->role, ['admin']))
                                                <a href="{{ route('inventory.edit', $item->item_id) }}" class="btn btn-primary btn-sm"><i class="fas fa-pencil-alt"></i></a>
                                                <form action="{{ route('inventory.destroy', $item->item_id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus item ini?')"><i class="fas fa-trash"></i></button>
                                                </form>
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="float-right">
                                {{ $items->links() }}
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
        $('#inventory-table').dataTable({
            "paging": false,
            "info": false,
            "searching": true
        });
    });
</script>
@endpush