<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Barang;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'total_barang' => Barang::count(),
            'total_pelanggan' => Pelanggan::count(),
            'total_transaksi' => Transaksi::whereDate('tanggal', Carbon::today())->count(),
            'pendapatan_hari_ini' => Transaksi::whereDate('tanggal', Carbon::today())->sum('total_harga'),
            'pendapatan_bulan_ini' => Transaksi::whereMonth('tanggal', Carbon::now()->month)->sum('total_harga'),
            'low_stock_count' => Barang::where('stok', '<=', 5)->count(),
            'recent_transactions' => Transaksi::with(['user', 'pelanggan'])->latest()->take(5)->get(),
        ];

        return view('dashboard', $data);
    }
}
