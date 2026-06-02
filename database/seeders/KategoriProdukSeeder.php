<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriProdukSeeder extends Seeder
{
    public function run()
    {
        // ⚠️ Ganti 'kategori_produk' dengan nama tabel kategori kamu
        // Ganti 'nama_kategori' dengan nama kolom yang sesuai (misal: 'name', 'nama', dll)
        $categories = [
            ['id_kategori_produk' => 1, 'nama_kategori' => 'Acne Series'],
            ['id_kategori_produk' => 2, 'nama_kategori' => 'Face Mask'],
            ['id_kategori_produk' => 3, 'nama_kategori' => 'Face Wash'],
            ['id_kategori_produk' => 4, 'nama_kategori' => 'SR Kiddos'],
            ['id_kategori_produk' => 5, 'nama_kategori' => 'Toothpaste'],
            ['id_kategori_produk' => 6, 'nama_kategori' => 'Parfum'],
            ['id_kategori_produk' => 7, 'nama_kategori' => 'Hair Care'],
            ['id_kategori_produk' => 8, 'nama_kategori' => 'Body Care'],
            ['id_kategori_produk' => 9, 'nama_kategori' => 'Personal Care'],
            ['id_kategori_produk' => 10, 'nama_kategori' => 'Skinsane'],
            ['id_kategori_produk' => 11, 'nama_kategori' => 'Face Care'],
            ['id_kategori_produk' => 12, 'nama_kategori' => 'Herbal'],
            ['id_kategori_produk' => 13, 'nama_kategori' => 'Beauty Drink'],
        ];

        DB::table('kategori_produk')->insert($categories);

        $this->command->info('✅ 13 kategori berhasil dimasukkan!');
    }
}