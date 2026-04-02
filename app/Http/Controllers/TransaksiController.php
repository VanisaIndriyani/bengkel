<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use App\Models\Barang;
use App\Models\Pelanggan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with(['pelanggan', 'user'])->latest()->get();
        return view('transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        $barangs = Barang::where('stok', '>', 0)->get();
        $pelanggans = Pelanggan::all();
        $no_transaksi = 'TRX-' . date('Ymd') . '-' . (Transaksi::count() + 1);
        return view('transaksi.create', compact('barangs', 'pelanggans', 'no_transaksi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kasir' => 'required|string|max:255',
            'pelanggan_id' => 'nullable|exists:pelanggans,id',
            'barang_id' => 'required|array',
            'barang_id.*' => 'exists:barangs,id',
            'jumlah' => 'required|array',
            'jumlah.*' => 'numeric|min:1',
        ]);

        try {
            DB::beginTransaction();

            $total_harga = 0;
            $items = [];

            foreach ($request->barang_id as $key => $barang_id) {
                $barang = Barang::findOrFail($barang_id);
                $qty = $request->jumlah[$key];

                if ($barang->stok < $qty) {
                    throw new \Exception("Stok {$barang->nama_barang} tidak mencukupi.");
                }

                $subtotal = $barang->harga_jual * $qty;
                $total_harga += $subtotal;

                $items[] = [
                    'barang_id' => $barang_id,
                    'jumlah' => $qty,
                    'harga_satuan' => $barang->harga_jual,
                    'subtotal' => $subtotal,
                ];

                // Update Stok
                $barang->decrement('stok', $qty);
            }

            $transaksi = Transaksi::create([
                'user_id' => Auth::id(),
                'nama_kasir' => $request->nama_kasir,
                'pelanggan_id' => $request->pelanggan_id,
                'no_transaksi' => 'TRX-' . date('Ymd') . '-' . (Transaksi::count() + 1),
                'tanggal' => date('Y-m-d'),
                'total_harga' => $total_harga,
            ]);

            foreach ($items as $item) {
                $item['transaksi_id'] = $transaksi->id;
                TransaksiDetail::create($item);
            }

            DB::commit();

            return redirect()->route('transaksi.show', $transaksi->id)->with('success', 'Transaksi berhasil disimpan.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', $e->getMessage());
        }
    }

    public function show(Transaksi $transaksi)
    {
        $transaksi->load(['details.barang', 'pelanggan', 'user']);
        return view('transaksi.show', compact('transaksi'));
    }

    public function cetak($id)
    {
        $transaksi = Transaksi::with(['details.barang', 'pelanggan', 'user'])->findOrFail($id);
        return view('transaksi.cetak', compact('transaksi'));
    }

    public function destroy(Transaksi $transaksi)
    {
        try {
            DB::beginTransaction();
            
            // Kembalikan stok
            foreach ($transaksi->details as $detail) {
                $detail->barang->increment('stok', $detail->jumlah);
            }

            $transaksi->delete();
            
            DB::commit();
            return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dihapus dan stok dikembalikan.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal menghapus transaksi.');
        }
    }
}
