<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Barang;
use App\Models\Pelanggan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Users
        User::create([
            'name' => 'Admin Bengkel',
            'email' => 'admin@bengkel.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Karyawan Bengkel',
            'email' => 'karyawan@bengkel.com',
            'password' => Hash::make('password'),
            'role' => 'karyawan',
        ]);

        // Barangs
        Barang::create([
            'kode_barang' => 'BRG-001',
            'nama_barang' => 'Oli Mesin AHM 1L',
            'harga_beli' => 45000,
            'harga_jual' => 60000,
            'stok' => 20,
        ]);

        Barang::create([
            'kode_barang' => 'BRG-002',
            'nama_barang' => 'Kampas Rem Depan',
            'harga_beli' => 25000,
            'harga_jual' => 45000,
            'stok' => 15,
        ]);

        Barang::create([
            'kode_barang' => 'BRG-003',
            'nama_barang' => 'Busi NGK',
            'harga_beli' => 15000,
            'harga_jual' => 25000,
            'stok' => 30,
        ]);

        // Pelanggans
        Pelanggan::create([
            'nama_pelanggan' => 'Budi Santoso',
            'no_telp' => '081234567890',
            'alamat' => 'Jl. Merdeka No. 10',
        ]);

        Pelanggan::create([
            'nama_pelanggan' => 'Ani Wijaya',
            'no_telp' => '085678901234',
            'alamat' => 'Jl. Mawar No. 5',
        ]);
    }
}
