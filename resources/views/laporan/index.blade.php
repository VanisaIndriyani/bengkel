@extends('layouts.app')

@section('content')
<div class="card p-4">
    <h5 class="fw-bold mb-4">Laporan Penjualan</h5>

    <div class="card bg-light border-0 mb-4 p-3">
        <form action="{{ route('laporan.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label small fw-bold">Dari Tanggal</label>
                <input type="date" name="start_date" class="form-control" value="{{ $start_date }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold">Sampai Tanggal</label>
                <input type="date" name="end_date" class="form-control" value="{{ $end_date }}">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-maroon px-4 me-2">
                    <i class="fas fa-filter me-2"></i> Filter
                </button>
                <a href="{{ route('laporan.cetak', ['start_date' => $start_date, 'end_date' => $end_date]) }}" target="_blank" class="btn btn-outline-maroon px-4">
                    <i class="fas fa-print me-2"></i> Cetak PDF
                </a>
            </div>
        </form>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card p-3 border-start border-maroon border-5 shadow-sm">
                <h6 class="text-muted small fw-bold text-uppercase">Total Pendapatan</h6>
                <h3 class="fw-bold mb-0 text-maroon">Rp {{ number_format($total_pendapatan, 0, ',', '.') }}</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 border-start border-primary border-5 shadow-sm">
                <h6 class="text-muted small fw-bold text-uppercase">Jumlah Transaksi</h6>
                <h3 class="fw-bold mb-0">{{ $transaksis->count() }}</h3>
            </div>
        </div>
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
                </tr>
            </thead>
            <tbody>
                @forelse($transaksis as $trx)
                <tr>
                    <td>{{ $trx->no_transaksi }}</td>
                    <td>{{ $trx->tanggal }}</td>
                    <td>{{ $trx->pelanggan->nama_pelanggan ?? 'Umum' }}</td>
                    <td>Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                    <td>{{ $trx->user->name }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4">Tidak ada data untuk periode ini</td>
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