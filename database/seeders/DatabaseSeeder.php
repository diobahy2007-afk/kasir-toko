<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ===== Akun kasir =====
        User::updateOrCreate(
            ['email' => 'budi@toko.test'],
            ['name' => 'Kasir Budi', 'password' => Hash::make('password')]
        );
        User::updateOrCreate(
            ['email' => 'sari@toko.test'],
            ['name' => 'Kasir Sari', 'password' => Hash::make('password')]
        );

        // ===== Kategori =====
        $sembako = Category::firstOrCreate(['nama' => 'Sembako']);
        $makmin = Category::firstOrCreate(['nama' => 'Makanan & Minuman']);
        $perawatan = Category::firstOrCreate(['nama' => 'Perawatan Diri']);

        // ===== Produk: [kode, nama, harga, stok, category_id] =====
        $produk = [
            ['SMB-001', 'Beras 5 kg', 68000, 40, $sembako->id],
            ['SMB-002', 'Minyak Goreng 1 L', 18000, 60, $sembako->id],
            ['SMB-003', 'Gula Pasir 1 kg', 17000, 50, $sembako->id],
            ['SMB-004', 'Telur Ayam 1 kg', 28000, 30, $sembako->id],
            ['MKM-001', 'Mi Instan Goreng', 3500, 200, $makmin->id],
            ['MKM-002', 'Teh Celup (isi 25)', 6000, 80, $makmin->id],
            ['MKM-003', 'Kopi Sachet', 2000, 150, $makmin->id],
            ['MKM-004', 'Air Mineral 600 ml', 3500, 120, $makmin->id],
            ['MKM-005', 'Susu UHT 250 ml', 6500, 70, $makmin->id],
            ['MKM-006', 'Biskuit Kaleng', 9000, 45, $makmin->id],
            ['PRW-001', 'Sabun Mandi', 4500, 90, $perawatan->id],
            ['PRW-002', 'Shampo Sachet', 1000, 300, $perawatan->id],
        ];

        foreach ($produk as [$kode, $nama, $harga, $stok, $categoryId]) {
            Product::updateOrCreate(
                ['kode' => $kode],
                ['nama' => $nama, 'harga' => $harga, 'stok' => $stok, 'category_id' => $categoryId]
            );
        }

        // ===== Pelanggan =====
        $pelanggan = [
            ['nama' => 'Bu Rina', 'telepon' => '081234567801', 'alamat' => 'Jl. Melati No. 5'],
            ['nama' => 'Pak Hasan', 'telepon' => '081234567802', 'alamat' => 'Jl. Mawar No. 12'],
            ['nama' => 'Warung Bu Tini', 'telepon' => '081234567803', 'alamat' => 'Jl. Kenanga No. 3'],
        ];

        foreach ($pelanggan as $data) {
            Customer::firstOrCreate(['nama' => $data['nama']], $data);
        }
    }
}