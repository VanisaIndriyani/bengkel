<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk - {{ $transaksi->no_transaksi }}</title>
    <style>
        @page {
            size: 58mm auto;
            margin: 0;
        }
        body {
            font-family: 'Courier New', Courier, monospace;
            width: 58mm;
            padding: 5mm;
            font-size: 10pt;
            line-height: 1.2;
            margin: 0 auto;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .divider { border-top: 1px dashed #000; margin: 3mm 0; }
        .brand { font-size: 14pt; font-weight: bold; margin-bottom: 2mm; }
        .info { margin-bottom: 3mm; }
        .item { margin-bottom: 1mm; }
        .item-row { display: flex; justify-content: space-between; }
        .footer { margin-top: 5mm; font-size: 8pt; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 10mm; text-align: center;">
        <button onclick="window.print()" style="padding: 5px 15px; cursor: pointer;">Cetak Struk</button>
        <button onclick="window.close()" style="padding: 5px 15px; cursor: pointer;">Tutup</button>
    </div>

    <div class="text-center">
        <div class="brand">BENGKEL APP</div>
        <div class="info">
            Jl. Raya Bengkel No. 123<br>
            Telp: 0812-3456-7890
        </div>
    </div>

    <div class="divider"></div>

    <div class="info">
        No: {{ $transaksi->no_transaksi }}<br>
        Tgl: {{ $transaksi->tanggal }}<br>
        Plg: {{ $transaksi->pelanggan->nama_pelanggan ?? 'Umum' }}<br>
        Ksr: {{ $transaksi->user->name }}
    </div>

    <div class="divider"></div>

    @foreach($transaksi->details as $detail)
    <div class="item">
        <div>{{ $detail->barang->nama_barang }}</div>
        <div class="item-row">
            <span>{{ $detail->jumlah }} x {{ number_format($detail->harga_satuan, 0, ',', '.') }}</span>
            <span>{{ number_format($detail->subtotal, 0, ',', '.') }}</span>
        </div>
    </div>
    @endforeach

    <div class="divider"></div>

    <div class="item-row fw-bold" style="font-weight: bold;">
        <span>TOTAL:</span>
        <span>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
    </div>

    <div class="divider"></div>

    <div class="footer text-center">
        Terima kasih atas kunjungan Anda!<br>
        Semoga kendaraan Anda tetap prima.
    </div>

    <script>
        window.onload = function() {
            // window.print();
        }
    </script>
</body>
</html>