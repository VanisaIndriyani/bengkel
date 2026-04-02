@extends('layouts.app')

@section('content')
<div class="row g-4">
    <!-- Welcome Section -->
    <div class="col-md-12">
        <div class="welcome-banner p-4 text-white rounded-4 shadow-sm position-relative overflow-hidden mb-2">
            <div class="row align-items-center">
                <div class="col-md-8 position-relative" style="z-index: 2;">
                    <h2 class="fw-bold mb-1">Selamat Datang, {{ auth()->user()->name }}!</h2>
                    <p class="mb-0 opacity-75">Sistem Informasi Manajemen Bengkel | {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</p>
                </div>
                <div class="col-md-4 text-md-end d-none d-md-block position-relative" style="z-index: 2;">
                    <i class="fas fa-chart-line fa-5x opacity-25"></i>
                </div>
            </div>
            <!-- Decorative circle -->
            <div class="decoration-circle-1"></div>
            <div class="decoration-circle-2"></div>
        </div>
    </div>

    <!-- Stats Row 1 -->
    <div class="col-md-3">
        <div class="stat-card p-3 rounded-4 shadow-sm border-0 h-100 position-relative overflow-hidden">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="stat-icon bg-soft-maroon text-maroon p-3 rounded-3">
                    <i class="fas fa-box fa-lg"></i>
                </div>
                <div class="text-end">
                    <h6 class="text-muted small text-uppercase fw-bold mb-0">Total Barang</h6>
                    <h3 class="fw-bold mb-0">{{ $total_barang }}</h3>
                </div>
            </div>
            <div class="progress" style="height: 4px;">
                <div class="progress-bar bg-maroon" role="progressbar" style="width: 70%"></div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card p-3 rounded-4 shadow-sm border-0 h-100 position-relative overflow-hidden">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="stat-icon bg-soft-primary text-primary p-3 rounded-3">
                    <i class="fas fa-users fa-lg"></i>
                </div>
                <div class="text-end">
                    <h6 class="text-muted small text-uppercase fw-bold mb-0">Pelanggan</h6>
                    <h3 class="fw-bold mb-0">{{ $total_pelanggan }}</h3>
                </div>
            </div>
            <div class="progress" style="height: 4px;">
                <div class="progress-bar bg-primary" role="progressbar" style="width: 45%"></div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card p-3 rounded-4 shadow-sm border-0 h-100 position-relative overflow-hidden">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="stat-icon bg-soft-success text-success p-3 rounded-3">
                    <i class="fas fa-shopping-cart fa-lg"></i>
                </div>
                <div class="text-end">
                    <h6 class="text-muted small text-uppercase fw-bold mb-0">Trx Hari Ini</h6>
                    <h3 class="fw-bold mb-0">{{ $total_transaksi }}</h3>
                </div>
            </div>
            <div class="progress" style="height: 4px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: 85%"></div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-card p-3 rounded-4 shadow-sm border-0 h-100 position-relative overflow-hidden">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="stat-icon bg-soft-warning text-warning p-3 rounded-3">
                    <i class="fas fa-exclamation-triangle fa-lg"></i>
                </div>
                <div class="text-end">
                    <h6 class="text-muted small text-uppercase fw-bold mb-0">Stok Menipis</h6>
                    <h3 class="fw-bold mb-0 text-danger">{{ $low_stock_count }}</h3>
                </div>
            </div>
            <div class="progress" style="height: 4px;">
                <div class="progress-bar bg-warning" role="progressbar" style="width: 25%"></div>
            </div>
        </div>
    </div>

    <!-- Stats Row 2 (Income) -->
    <div class="col-md-6">
        <div class="income-card p-4 rounded-4 shadow-sm border-0 h-100 bg-gradient-maroon text-white position-relative overflow-hidden">
            <div class="row align-items-center">
                <div class="col-md-7">
                    <h6 class="text-uppercase small opacity-75 fw-bold">Pendapatan Hari Ini</h6>
                    <h2 class="fw-bold mb-1">Rp {{ number_format($pendapatan_hari_ini, 0, ',', '.') }}</h2>
                    <p class="mb-0 small text-white-50"><i class="fas fa-arrow-up me-1"></i> Data real-time</p>
                </div>
                <div class="col-md-5 text-end">
                    <div class="income-circle shadow-lg">
                        <i class="fas fa-wallet fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="income-card p-4 rounded-4 shadow-sm border-0 h-100 bg-gradient-dark text-white position-relative overflow-hidden">
            <div class="row align-items-center">
                <div class="col-md-7">
                    <h6 class="text-uppercase small opacity-75 fw-bold">Pendapatan Bulan Ini</h6>
                    <h2 class="fw-bold mb-1">Rp {{ number_format($pendapatan_bulan_ini, 0, ',', '.') }}</h2>
                    <p class="mb-0 small text-white-50"><i class="fas fa-calendar-alt me-1"></i> Akumulasi {{ \Carbon\Carbon::now()->format('F') }}</p>
                </div>
                <div class="col-md-5 text-end">
                    <div class="income-circle shadow-lg bg-primary">
                        <i class="fas fa-coins fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions & Recent Transactions -->
    <div class="col-md-12">
        <div class="row g-4">
            <!-- Left Column: Recent Transactions -->
            <div class="col-lg-8">
                <div class="card p-4 rounded-4 shadow-sm border-0 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0"><i class="fas fa-history me-2 text-maroon"></i> Transaksi Terakhir</h5>
                        <a href="{{ route('transaksi.index') }}" class="btn btn-sm btn-outline-maroon px-3 rounded-pill">Lihat Semua</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="bg-light">
                                <tr class="text-muted small">
                                    <th class="border-0">NO. TRX</th>
                                    <th class="border-0">PELANGGAN</th>
                                    <th class="border-0">TOTAL</th>
                                    <th class="border-0">KASIR</th>
                                    <th class="border-0 text-end">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recent_transactions as $trx)
                                <tr>
                                    <td class="fw-bold text-maroon">{{ $trx->no_transaksi }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-soft-maroon text-maroon rounded-circle me-2 d-flex align-items-center justify-content-center">
                                                <i class="fas fa-user small"></i>
                                            </div>
                                            {{ $trx->pelanggan->nama_pelanggan ?? 'Umum' }}
                                        </div>
                                    </td>
                                    <td class="fw-bold">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                                    <td class="small">{{ $trx->user->name }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('transaksi.show', $trx->id) }}" class="btn btn-icon-sm bg-soft-maroon text-maroon rounded-3">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <img src="https://illustrations.popsy.co/maroon/shopping-cart.svg" alt="Empty" style="width: 100px;" class="mb-3">
                                        <p class="text-muted mb-0">Belum ada transaksi</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Right Column: Quick Actions & Alerts -->
            <div class="col-lg-4">
                <div class="row g-4">
                    <div class="col-12">
                        <div class="card p-4 rounded-4 shadow-sm border-0 bg-maroon text-white">
                            <h5 class="fw-bold mb-3">Menu Cepat</h5>
                            <div class="d-grid gap-2">
                                <a href="{{ route('transaksi.create') }}" class="btn btn-light text-maroon fw-bold py-2 rounded-3 text-start">
                                    <i class="fas fa-plus-circle me-2"></i> Transaksi Baru
                                </a>
                                @if(auth()->user()->isAdmin())
                                <a href="{{ route('barang.create') }}" class="btn btn-outline-light py-2 rounded-3 text-start">
                                    <i class="fas fa-box-open me-2"></i> Tambah Barang
                                </a>
                                <a href="{{ route('laporan.index') }}" class="btn btn-outline-light py-2 rounded-3 text-start">
                                    <i class="fas fa-print me-2"></i> Cetak Laporan
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    @if($low_stock_count > 0)
                    <div class="col-12">
                        <div class="card p-4 rounded-4 shadow-sm border-0 border-start border-danger border-5 bg-soft-danger">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-bell fa-2x text-danger me-3 shake-animation"></i>
                                <div>
                                    <h6 class="fw-bold mb-1 text-danger">Peringatan Stok!</h6>
                                    <p class="small mb-0">Ada <strong>{{ $low_stock_count }}</strong> item yang hampir habis. Segera restok!</p>
                                    @if(auth()->user()->isAdmin())
                                    <a href="{{ route('stok.index') }}" class="btn btn-sm btn-danger mt-2 px-3 rounded-pill">Cek Stok</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Custom Colors & Utilities */
    .bg-maroon { background-color: #4a0000 !important; }
    .text-maroon { color: #4a0000 !important; }
    .bg-soft-maroon { background-color: rgba(74, 0, 0, 0.1) !important; }
    .bg-soft-primary { background-color: rgba(13, 110, 253, 0.1) !important; }
    .bg-soft-success { background-color: rgba(25, 135, 84, 0.1) !important; }
    .bg-soft-warning { background-color: rgba(255, 193, 7, 0.1) !important; }
    .bg-soft-danger { background-color: rgba(220, 53, 69, 0.1) !important; }
    .bg-gradient-maroon { background: linear-gradient(135deg, #4a0000 0%, #800000 100%); }
    .bg-gradient-dark { background: linear-gradient(135deg, #212529 0%, #4a0000 100%); }

    /* Welcome Banner */
    .welcome-banner {
        background: linear-gradient(135deg, #4a0000 0%, #600000 100%);
        min-height: 140px;
    }
    .decoration-circle-1 {
        position: absolute;
        width: 150px;
        height: 150px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
        top: -50px;
        right: -20px;
    }
    .decoration-circle-2 {
        position: absolute;
        width: 100px;
        height: 100px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
        bottom: -30px;
        right: 120px;
    }

    /* Cards & Hover Effects */
    .stat-card, .card, .income-card {
        transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275), box-shadow 0.3s ease;
        background-color: white;
    }
    .stat-card:hover, .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
    .income-card:hover {
        transform: scale(1.02);
    }

    /* UI Components */
    .stat-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .income-circle {
        width: 64px;
        height: 64px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-left: auto;
    }
    .avatar-sm { width: 32px; height: 32px; }
    .btn-icon-sm {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
    }
    .btn-outline-maroon {
        color: #4a0000;
        border-color: #4a0000;
    }
    .btn-outline-maroon:hover {
        background-color: #4a0000;
        color: white;
    }

    /* Animations */
    @keyframes shake {
        0% { transform: rotate(0deg); }
        10% { transform: rotate(10deg); }
        20% { transform: rotate(-10deg); }
        30% { transform: rotate(10deg); }
        40% { transform: rotate(-10deg); }
        50% { transform: rotate(0deg); }
        100% { transform: rotate(0deg); }
    }
    .shake-animation {
        animation: shake 2s infinite;
    }
</style>
@endsection