@extends('layouts.app')

@section('content')
<div class="card p-4 rounded-4 shadow-sm border-0">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1 text-maroon">Data Master Barang</h4>
            <p class="text-muted small mb-0">Kelola informasi barang dan harga bengkel Anda.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('barang.create') }}" class="btn btn-maroon px-4 rounded-3 shadow-sm">
                <i class="fas fa-plus me-2"></i> Tambah Barang
            </a>
        </div>
    </div>

    <!-- Search & Filter Area -->
    <div class="row mb-4">
        <div class="col-md-6">
            <form action="{{ route('barang.index') }}" method="GET">
                <div class="input-group search-box">
                    <span class="input-group-text bg-white border-end-0 rounded-start-3">
                        <i class="fas fa-search text-muted"></i>
                    </span>
                    <input type="text" name="search" class="form-control border-start-0 rounded-end-3" placeholder="Cari berdasarkan nama atau kode barang..." value="{{ $search ?? '' }}">
                    <button class="btn btn-maroon px-4 rounded-3 ms-2" type="submit">Cari</button>
                    @if($search)
                        <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary px-3 rounded-3 ms-1" title="Reset Pencarian">
                            <i class="fas fa-times"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    @if($search)
        <div class="alert alert-soft-maroon border-0 rounded-3 mb-4 d-flex align-items-center">
            <i class="fas fa-info-circle me-2"></i>
            <span>Menampilkan hasil pencarian untuk: <strong>"{{ $search }}"</strong></span>
        </div>
    @endif

    <div class="table-responsive rounded-3 overflow-hidden">
        <table class="table table-hover align-middle">
            <thead class="bg-maroon text-white">
                <tr>
                    <th class="py-3 ps-4" width="150">KODE</th>
                    <th class="py-3">NAMA BARANG</th>
                    <th class="py-3 text-end">HARGA BELI</th>
                    <th class="py-3 text-end">HARGA JUAL</th>
                    <th class="py-3 text-center" width="120">STOK</th>
                    <th class="py-3 text-center" width="150">AKSI</th>
                </tr>
            </thead>
            <tbody class="bg-white">
                @forelse($barangs as $barang)
                <tr>
                    <td class="ps-4">
                        <span class="badge bg-soft-maroon text-maroon fw-bold px-3 py-2 rounded-pill">{{ $barang->kode_barang }}</span>
                    </td>
                    <td class="fw-bold text-dark">{{ $barang->nama_barang }}</td>
                    <td class="text-end text-muted">Rp {{ number_format($barang->harga_beli, 0, ',', '.') }}</td>
                    <td class="text-end fw-bold text-success">Rp {{ number_format($barang->harga_jual, 0, ',', '.') }}</td>
                    <td class="text-center">
                        @if($barang->stok <= 0)
                            <span class="badge bg-danger rounded-pill px-3 py-2">Habis</span>
                        @elseif($barang->stok <= 5)
                            <div class="d-flex flex-column align-items-center">
                                <span class="badge bg-warning text-dark rounded-pill px-3 py-2 mb-1">{{ $barang->stok }}</span>
                                <small class="text-danger fw-bold" style="font-size: 10px;">KRITIS</small>
                            </div>
                        @else
                            <span class="badge bg-soft-success text-success rounded-pill px-3 py-2">{{ $barang->stok }}</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ route('barang.edit', $barang->id) }}" class="btn btn-action btn-edit" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('barang.destroy', $barang->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-action btn-delete" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5">
                        <div class="d-flex flex-column align-items-center">
                            <i class="fas fa-box-open fa-4x text-muted mb-3 opacity-25"></i>
                            <h5 class="text-muted">Tidak ada data barang ditemukan</h5>
                            @if($search)
                                <a href="{{ route('barang.index') }}" class="btn btn-sm btn-maroon mt-2 rounded-pill px-4">Kembali ke Semua Data</a>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
    .bg-soft-maroon { background-color: rgba(74, 0, 0, 0.1) !important; }
    .bg-soft-success { background-color: rgba(25, 135, 84, 0.1) !important; }
    .alert-soft-maroon { background-color: rgba(74, 0, 0, 0.05); color: #4a0000; }
    
    .search-box .form-control:focus {
        box-shadow: none;
        border-color: #e0e0e0;
    }
    
    .table thead th {
        font-weight: 600;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        border: none;
    }
    
    .table tbody td {
        border-bottom: 1px solid #f0f0f0;
        font-size: 0.95rem;
    }
    
    .btn-action {
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        transition: all 0.2s;
        border: none;
    }
    
    .btn-edit {
        background-color: rgba(13, 110, 253, 0.1);
        color: #0d6efd;
    }
    
    .btn-edit:hover {
        background-color: #0d6efd;
        color: white;
    }
    
    .btn-delete {
        background-color: rgba(220, 53, 69, 0.1);
        color: #dc3545;
    }
    
    .btn-delete:hover {
        background-color: #dc3545;
        color: white;
    }

    .btn-maroon {
        background-color: #4a0000;
        color: white;
        border: none;
    }

    .btn-maroon:hover {
        background-color: #300000;
        color: white;
    }
</style>
@endsection