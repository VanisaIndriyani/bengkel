@extends('layouts.app')

@section('content')
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0">Manajemen Stok Barang</h5>
    </div>

    <div class="alert alert-info">
        <i class="fas fa-info-circle me-2"></i> Menampilkan daftar barang berdasarkan jumlah stok paling sedikit.
    </div>

    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Stok Saat Ini</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($barangs as $barang)
                <tr>
                    <td><span class="badge bg-secondary">{{ $barang->kode_barang }}</span></td>
                    <td>{{ $barang->nama_barang }}</td>
                    <td>{{ $barang->stok }}</td>
                    <td>
                        @if($barang->stok <= 0)
                            <span class="badge bg-danger">Habis</span>
                        @elseif($barang->stok <= 5)
                            <span class="badge bg-warning text-dark">Hampir Habis</span>
                        @else
                            <span class="badge bg-success">Tersedia</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('barang.edit', $barang->id) }}" class="btn btn-sm btn-outline-maroon">
                            Update Stok
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4">Belum ada data barang</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
    .btn-outline-maroon {
        color: #4a0000;
        border-color: #4a0000;
    }
    .btn-outline-maroon:hover {
        background-color: #4a0000;
        color: white;
    }
</style>
@endsection