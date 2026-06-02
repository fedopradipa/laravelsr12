<?php

namespace App\Services;

use App\Models\DetailPengadaanProduk;
use App\Models\PengadaanProduk;
use App\Models\Produk;
use App\Models\StokMutasi;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PengadaanProdukService
{
    public function store(array $data): PengadaanProduk
    {
        return DB::transaction(function () use ($data) {
            $totalPengadaan = collect($data['items'])->sum(function ($item) {
                return $item['jumlah'] * $item['harga_beli'];
            });

            $pengadaan = PengadaanProduk::create([
                'no_pengadaan' => $this->generateNoPengadaan(),
                'tanggal_pengadaan' => $data['tanggal_pengadaan'],
                'total_pengadaan' => $totalPengadaan,
            ]);

            foreach ($data['items'] as $item) {
                $produk = Produk::where('id_produk', $item['id_produk'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $jumlah = (int) $item['jumlah'];
                $hargaBeli = (float) $item['harga_beli'];
                $subtotal = $jumlah * $hargaBeli;

                DetailPengadaanProduk::create([
                    'id_pengadaan_produk' => $pengadaan->id_pengadaan_produk,
                    'id_produk' => $produk->id_produk,
                    'jumlah' => $jumlah,
                    'harga_beli' => $hargaBeli,
                    'subtotal' => $subtotal,
                ]);

                $stokSebelum = (int) $produk->stok;
                $stokSesudah = $stokSebelum + $jumlah;

                $produk->update([
                    'stok' => $stokSesudah,
                    'harga_beli' => $hargaBeli,
                ]);

                StokMutasi::create([
                    'id_produk' => $produk->id_produk,
                    'tanggal_mutasi' => $data['tanggal_pengadaan'],
                    'tipe_mutasi' => 'masuk',
                    'referensi_tipe' => 'pengadaan_produk',
                    'referensi_id' => $pengadaan->id_pengadaan_produk,
                    'jumlah' => $jumlah,
                    'stok_sebelum' => $stokSebelum,
                    'stok_sesudah' => $stokSesudah,
                ]);
            }

            return $pengadaan->load('detailPengadaanProduk.produk');
        });
    }

    private function generateNoPengadaan(): string
    {
        return 'PGD-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4));
    }
}