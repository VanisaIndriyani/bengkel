<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan - {{ $start_date }} s/d {{ $end_date }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --maroon: #4a0000;
            --maroon-light: #800000;
        }
        body { 
            padding: 30px; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background-color: #fff;
        }
        .report-header { 
            border-bottom: 3px double var(--maroon); 
            margin-bottom: 30px; 
            padding-bottom: 20px; 
        }
        .brand-title { 
            color: var(--maroon); 
            font-weight: 800; 
            letter-spacing: 2px;
            font-size: 28px;
            margin-bottom: 5px;
        }
        .report-title {
            font-weight: 600;
            color: #333;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        .table thead {
            background-color: var(--maroon);
            color: white;
        }
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(74, 0, 0, 0.03);
        }
        .footer-section {
            margin-top: 50px;
        }
        .summary-box {
            background-color: var(--maroon);
            color: white;
            padding: 15px;
            border-radius: 8px;
            display: inline-block;
            min-width: 250px;
        }
        @media print {
            .no-print { display: none !important; }
            body { padding: 0; }
            .table thead {
                background-color: var(--maroon) !important;
                -webkit-print-color-adjust: exact;
            }
            .summary-box {
                background-color: var(--maroon) !important;
                -webkit-print-color-adjust: exact;
                color: white !important;
            }
        }
    </style>
</head>
<body>
    <div class="no-print mb-5 text-center p-3 bg-light rounded-3 shadow-sm">
        <h6 class="mb-3 fw-bold">Pratinjau Cetak Laporan</h6>
        <button onclick="window.print()" class="btn btn-primary px-4 me-2">
            <i class="fas fa-print me-2"></i> Cetak Laporan
        </button>
        <button onclick="window.close()" class="btn btn-outline-secondary px-4">
            <i class="fas fa-times me-2"></i> Tutup
        </button>
    </div>

    <div class="report-header text-center position-relative">
        <div class="brand-title">BENGKEL APP</div>
        <div class="report-title">Laporan Penjualan</div>
        <div class="text-muted small">
            Periode: <strong>{{ date('d F Y', strtotime($start_date)) }}</strong> s/d <strong>{{ date('d F Y', strtotime($end_date)) }}</strong>
        </div>
        <div class="position-absolute top-0 end-0 d-none d-md-block">
            <i class="fas fa-wrench fa-3x opacity-25 text-maroon"></i>
        </div>
    </div>

    <table class="table table-bordered table-striped align-middle">
        <thead>
            <tr class="text-center">
                <th width="50">NO</th>
                <th>NO. TRANSAKSI</th>
                <th>TANGGAL</th>
                <th>PELANGGAN</th>
                <th>KASIR</th>
                <th class="text-end">TOTAL HARGA</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @foreach($transaksis as $index => $trx)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="fw-bold text-maroon">{{ $trx->no_transaksi }}</td>
                <td class="text-center">{{ date('d/m/Y', strtotime($trx->tanggal)) }}</td>
                <td>{{ $trx->pelanggan->nama_pelanggan ?? 'Umum' }}</td>
                <td>{{ $trx->user->name }}</td>
                <td class="text-end fw-bold">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
            </tr>
            @php $total += $trx->total_harga; @endphp
            @endforeach
        </tbody>
        <tfoot class="table-light">
            <tr class="fw-bold">
                <td colspan="5" class="text-end py-3">TOTAL PENDAPATAN</td>
                <td class="text-end py-3 text-maroon" style="font-size: 1.1rem;">Rp {{ number_format($total, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="row footer-section">
        <div class="col-7">
            <div class="summary-box shadow-sm">
                <div class="small opacity-75">Ringkasan Laporan:</div>
                <div class="fw-bold">Total Transaksi: {{ $transaksis->count() }}</div>
                <div class="fw-bold">Rata-rata/Trx: Rp {{ $transaksis->count() > 0 ? number_format($total / $transaksis->count(), 0, ',', '.') : 0 }}</div>
            </div>
        </div>
        <div class="col-5 text-center">
            <p class="mb-1 small text-muted">Dicetak pada: {{ date('d/m/Y H:i') }}</p>
            <p class="mb-5 fw-bold">Admin Bengkel,</p>
            <br><br>
            <div style="width: 200px; border-bottom: 1px solid #000; margin: 0 auto;"></div>
            <p class="mt-2 small text-uppercase">Tanda Tangan & Stempel</p>
        </div>
    </div>

    <script>
        // Auto print if needed
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>