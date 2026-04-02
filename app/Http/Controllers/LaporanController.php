<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Transaksi;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $start_date = $request->start_date ?? Carbon::now()->startOfMonth()->toDateString();
        $end_date = $request->end_date ?? Carbon::now()->toDateString();

        $transaksis = Transaksi::with(['pelanggan', 'user'])
            ->whereBetween('tanggal', [$start_date, $end_date])
            ->latest()
            ->get();

        $total_pendapatan = $transaksis->sum('total_harga');

        return view('laporan.index', compact('transaksis', 'total_pendapatan', 'start_date', 'end_date'));
    }

    public function cetak(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;

        $transaksis = Transaksi::with(['pelanggan', 'user'])
            ->whereBetween('tanggal', [$start_date, $end_date])
            ->latest()
            ->get();

        $total_pendapatan = $transaksis->sum('total_harga');

        return view('laporan.cetak', compact('transaksis', 'total_pendapatan', 'start_date', 'end_date'));
    }
}
