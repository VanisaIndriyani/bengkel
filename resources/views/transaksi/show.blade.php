@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0">Detail Transaksi</h5>
                <div class="btn-group">
                    <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i> Kembali
                    </a>
                    <a href="{{ route('transaksi.cetak', $transaksi->id) }}" target="_blank" class="btn btn-maroon">
                        <i class="fas fa-print me-2"></i> Cetak Struk
                    </a>
                </div>
            </div>

            <div class="row mb-4 border-bottom pb-4">
                <div class="col-md-4">
                    <p class="text-muted small mb-1">No Transaksi</p>
                    <h6 class="fw-bold mb-3 text-maroon">{{ $transaksi->no_transaksi }}</h6>
                    <p class="text-muted small mb-1">Tanggal</p>
                    <h6 class="fw-bold mb-0">{{ $transaksi->tanggal }}</h6>
                </div>
                <div class="col-md-4">
                    <p class="text-muted small mb-1">Pelanggan</p>
                    <h6 class="fw-bold mb-3">{{ $transaksi->pelanggan->nama_pelanggan ?? 'Umum' }}</h6>
                    <p class="text-muted small mb-1">Kasir</p>
                    <h6 class="fw-bold mb-0">{{ $transaksi->user->name }}</h6>
                </div>
                <div class="col-md-4 text-md-end">
                    <p class="text-muted small mb-1">Total Pembayaran</p>
                    <h2 class="fw-bold mb-0 text-maroon">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</h2>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Barang</th>
                            <th class="text-end">Harga Satuan</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaksi->details as $detail)
                        <tr>
                            <td>{{ $detail->barang->nama_barang }}</td>
                            <td class="text-end">Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                            <td class="text-center">{{ $detail->jumlah }}</td>
                            <td class="text-end fw-bold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<style>
    .text-maroon {
        color: #4a0000 !important;
    }
    .btn-maroon {
        background-color: #4a0000 !important;
        color: white;
    }
    .btn-maroon:hover {
        background-color: #300000 !important;
        color: white;
    }
</style>
@endsection