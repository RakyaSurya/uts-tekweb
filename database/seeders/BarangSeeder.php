<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Barang;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        Barang::create([
            'kode' => 'BRG-001',
            'nama' => 'Laptop Asus',
            'deskripsi' => 'Laptop untuk pelajar',
            'stok' => 5,
            'harga' => 7500000,
            'gambar' => null,
        ]);

        Barang::create([
            'kode' => 'BRG-002',
            'nama' => 'Mouse Wireless',
            'deskripsi' => 'Mouse tanpa kabel',
            'stok' => 20,
            'harga' => 85000,
            'gambar' => null,
        ]);

        Barang::create([
            'kode' => 'BRG-003',
            'nama' => 'Keyboard RGB',
            'deskripsi' => 'Keyboard gaming RGB',
            'stok' => 12,
            'harga' => 150000,
            'gambar' => null,
        ]);
    }
}
