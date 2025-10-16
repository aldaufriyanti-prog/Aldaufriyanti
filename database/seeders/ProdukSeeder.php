<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produk;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        Produk::insert([
            ['nama_produk' => 'Nasi Rames', 'harga' => 12000, 'kategori' => 'Makanan'],
            ['nama_produk' => 'Sate Ayam', 'harga' => 16000, 'kategori' => 'Makanan'],
            ['nama_produk' => 'Es Teh', 'harga' => 5000, 'kategori' => 'Minuman'],
            ['nama_produk' => 'Kentang Goreng', 'harga' => 5000, 'kategori' => 'Cemilan'],
        ]);
    }
}
