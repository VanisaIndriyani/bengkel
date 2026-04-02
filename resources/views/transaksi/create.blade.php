@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card p-4">
            <h5 class="fw-bold mb-4">Transaksi Baru</h5>
            
            <form action="{{ route('transaksi.store') }}" method="POST" id="transaksiForm">
                @csrf
                <div class="row mb-4">
                    <div class="col-md-3">
                        <label class="form-label fw-bold">No Transaksi</label>
                        <input type="text" class="form-control bg-light" value="{{ $no_transaksi }}" readonly>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Tanggal</label>
                        <input type="text" class="form-control bg-light" value="{{ date('d/m/Y') }}" readonly>
                    </div>
                    <div class="col-md-3">
                        <label for="nama_kasir" class="form-label fw-bold">Nama Kasir</label>
                        <input type="text" name="nama_kasir" id="nama_kasir" class="form-control @error('nama_kasir') is-invalid @enderror" placeholder="Masukkan nama kasir" value="{{ old('nama_kasir') }}" required>
                        @error('nama_kasir')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-3">
                        <label for="pelanggan_id" class="form-label fw-bold">Pelanggan (Opsional)</label>
                        <select name="pelanggan_id" id="pelanggan_id" class="form-select">
                            <option value="">-- Umum --</option>
                            @foreach($pelanggans as $pelanggan)
                                <option value="{{ $pelanggan->id }}">{{ $pelanggan->nama_pelanggan }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered" id="barangTable">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 40%">Barang</th>
                                <th style="width: 20%">Harga</th>
                                <th style="width: 15%">Jumlah</th>
                                <th style="width: 20%">Subtotal</th>
                                <th style="width: 5%"></th>
                            </tr>
                        </thead>
                        <tbody id="itemContainer">
                            <tr>
                                <td>
                                    <select name="barang_id[]" class="form-select barang-select" required>
                                        <option value="">-- Pilih Barang --</option>
                                        @foreach($barangs as $barang)
                                            <option value="{{ $barang->id }}" data-harga="{{ $barang->harga_jual }}" data-stok="{{ $barang->stok }}">
                                                {{ $barang->nama_barang }} (Stok: {{ $barang->stok }})
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <input type="text" class="form-control harga-input bg-light" readonly value="0">
                                </td>
                                <td>
                                    <input type="number" name="jumlah[]" class="form-control jumlah-input" min="1" value="1" required>
                                </td>
                                <td>
                                    <input type="text" class="form-control subtotal-input bg-light" readonly value="0">
                                </td>
                                <td>
                                    <button type="button" class="btn btn-outline-danger remove-item" disabled>
                                        <i class="fas fa-times"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end fw-bold">Total Harga</td>
                                <td colspan="2">
                                    <h5 class="fw-bold mb-0 text-maroon" id="totalHargaText">Rp 0</h5>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="d-flex justify-content-between mt-3">
                    <button type="button" class="btn btn-outline-secondary" id="addItem">
                        <i class="fas fa-plus me-2"></i> Tambah Item
                    </button>
                    <div>
                        <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary me-2">Batal</a>
                        <button type="submit" class="btn btn-maroon px-5">
                            <i class="fas fa-save me-2"></i> Simpan Transaksi
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@push('js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const itemContainer = document.getElementById('itemContainer');
        const addItemBtn = document.getElementById('addItem');
        const totalHargaText = document.getElementById('totalHargaText');

        function formatRupiah(number) {
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);
        }

        function calculateTotal() {
            let total = 0;
            document.querySelectorAll('.subtotal-input').forEach(input => {
                total += parseInt(input.value.replace(/[^0-9]/g, '')) || 0;
            });
            totalHargaText.textContent = formatRupiah(total);
        }

        function updateRow(row) {
            const select = row.querySelector('.barang-select');
            const hargaInput = row.querySelector('.harga-input');
            const jumlahInput = row.querySelector('.jumlah-input');
            const subtotalInput = row.querySelector('.subtotal-input');

            if (!select.value) {
                hargaInput.value = formatRupiah(0);
                subtotalInput.value = formatRupiah(0);
                calculateTotal();
                return;
            }

            const option = select.options[select.selectedIndex];
            const harga = parseInt(option.dataset.harga) || 0;
            const stok = parseInt(option.dataset.stok) || 0;
            const jumlah = parseInt(jumlahInput.value) || 0;

            if (jumlah > stok) {
                alert('Stok tidak mencukupi! Maksimal: ' + stok);
                jumlahInput.value = stok;
            }

            const subtotal = harga * (parseInt(jumlahInput.value) || 0);
            
            hargaInput.value = formatRupiah(harga);
            subtotalInput.value = formatRupiah(subtotal);
            
            // Hidden actual values for calculation
            subtotalInput.dataset.value = subtotal;
            
            calculateTotal();
        }

        addItemBtn.addEventListener('click', function() {
            const newRow = itemContainer.firstElementChild.cloneNode(true);
            newRow.querySelector('.barang-select').value = '';
            newRow.querySelector('.harga-input').value = '0';
            newRow.querySelector('.jumlah-input').value = '1';
            newRow.querySelector('.subtotal-input').value = '0';
            newRow.querySelector('.remove-item').disabled = false;
            itemContainer.appendChild(newRow);
        });

        itemContainer.addEventListener('change', function(e) {
            if (e.target.classList.contains('barang-select') || e.target.classList.contains('jumlah-input')) {
                updateRow(e.target.closest('tr'));
            }
        });

        itemContainer.addEventListener('click', function(e) {
            if (e.target.closest('.remove-item')) {
                const row = e.target.closest('tr');
                if (itemContainer.children.length > 1) {
                    row.remove();
                    calculateTotal();
                }
            }
        });

        // Initial update for the first row
        updateRow(itemContainer.firstElementChild);
    });
</script>
@endpush
@endsection