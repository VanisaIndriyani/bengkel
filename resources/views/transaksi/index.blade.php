@extends('layouts.app')

@section('content')
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0">Transaksi Penjualan</h5>
        <a href="{{ route('transaksi.create') }}" class="btn btn-maroon">
            <i class="fas fa-plus me-2"></i> Transaksi Baru
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>No Transaksi</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Total</th>
                    <th>Kasir</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksis as $trx)
                <tr>
                    <td>{{ $trx->no_transaksi }}</td>
                    <td>{{ $trx->tanggal }}</td>
                    <td>{{ $trx->pelanggan->nama_pelanggan ?? 'Umum' }}</td>
                    <td>Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                    <td>{{ $trx->nama_kasir }}</td>
                    <td>
                        <div class="btn-group">
                            <a href="{{ route('transaksi.show', $trx->id) }}" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('transaksi.cetak', $trx->id) }}" target="_blank" class="btn btn-sm btn-outline-maroon">
                                <i class="fas fa-print"></i>
                            </a>
                            @if(auth()->user()->isAdmin())
                            <form action="{{ route('transaksi.destroy', $trx->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus transaksi ini? Stok akan dikembalikan.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4">Belum ada data transaksi</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection