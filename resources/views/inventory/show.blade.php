@extends('layouts.app')

@section('title', 'Detail Item Inventaris')

@section('main')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Detail Item Inventaris</h1>
            <div class="section-header-breadcrumb">
                <div class="breadcrumb-item active"><a href="{{ route('dashboard') }}">Dashboard</a></div>
                <div class="breadcrumb-item"><a href="{{ route('inventory.index') }}">Inventaris</a></div>
                <div class="breadcrumb-item">Detail Item</div>
            </div>
        </div>

        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4>Informasi Item #{{ $inventory->item_id }}</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <tr>
                                                <th style="width: 200px">ID Item</th>
                                                <td>{{ $inventory->item_id }}</td>
                                            </tr>
                                            <tr>
                                                <th>Nama Item</th>
                                                <td>{{ $inventory->item_name }}</td>
                                            </tr>
                                            <tr>
                                                <th>Kuantitas</th>
                                                <td>{{ $inventory->quantity }}</td>
                                            </tr>
                                            <tr>
                                                <th>Harga Satuan</th>
                                                <td>Rp {{ number_format($inventory->unit_price, 0, ',', '.') }}</td>
                                            </tr>
                                            <tr>
                                                <th>Total Nilai</th>
                                                <td>Rp {{ number_format($inventory->unit_price * $inventory->quantity, 0, ',', '.') }}</td>
                                            </tr>
                                            <tr>
                                                <th>Supplier</th>
                                                <td>{{ $inventory->supplier }}</td>
                                            </tr>
                                            <tr>
                                                <th>Tanggal Kedaluwarsa</th>
                                                <td>{{ $inventory->expiration_date->format('d F Y') }}</td>
                                            </tr>
                                            <tr>
                                                <th>Ditambahkan pada</th>
                                                <td>{{ $inventory->created_at->format('d F Y H:i') }}</td>
                                            </tr>
                                            <tr>
                                                <th>Terakhir Diperbarui</th>
                                                <td>{{ $inventory->updated_at->format('d F Y H:i') }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card bg-primary text-white">
                                        <div class="card-body">
                                            <div class="text-center mb-3">
                                                <i class="fas fa-box fa-4x"></i>
                                            </div>
                                            <h4 class="text-center">Status Inventaris</h4>
                                            <div class="mt-4">
                                                @if($inventory->quantity > 20)
                                                    <div class="alert alert-success mb-3">
                                                        <i class="fas fa-check-circle"></i> Stok Mencukupi
                                                    </div>
                                                @elseif($inventory->quantity > 0)
                                                    <div class="alert alert-warning mb-3">
                                                        <i class="fas fa-exclamation-triangle"></i> Stok Hampir Habis
                                                    </div>
                                                @else
                                                    <div class="alert alert-danger mb-3">
                                                        <i class="fas fa-times-circle"></i> Stok Habis
                                                    </div>
                                                @endif
                                                
                                                @if($inventory->expiration_date->isPast())
                                                    <div class="alert alert-danger">
                                                        <i class="fas fa-calendar-times"></i> Sudah Kedaluwarsa
                                                    </div>
                                                @elseif($inventory->expiration_date->diffInDays(now()) < 30)
                                                    <div class="alert alert-warning">
                                                        <i class="fas fa-calendar-exclamation"></i> Akan Kedaluwarsa Dalam {{ $inventory->expiration_date->diffInDays(now()) }} Hari
                                                    </div>
                                                @else
                                                    <div class="alert alert-success">
                                                        <i class="fas fa-calendar-check"></i> Belum Kedaluwarsa
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mt-4">
                                <div class="col-12">
                                                {{-- Admin Only --}}
                                                @if(in_array(auth()->user()->role, ['admin']))
                                    <a href="{{ route('inventory.edit', $inventory->item_id) }}" class="btn btn-primary">Edit</a>
                                                @endif
                                    <a href="{{ route('inventory.index') }}" class="btn btn-secondary">Kembali</a>
                                                {{-- Admin Only --}}
                                                @if(in_array(auth()->user()->role, ['admin']))
                                    <form action="{{ route('inventory.destroy', $inventory->item_id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus item ini?')">Hapus</button>
                                    </form>
                                        @endif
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