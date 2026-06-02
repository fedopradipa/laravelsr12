<?php

namespace App\Services;

use App\Models\DetailTransaksiPenjualan;
use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\StokMutasi;
use App\Models\TransaksiPenjualan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransaksiPenjualanService
{
    public function store(array $data): TransaksiPenjualan
    {
        return DB::transaction(function () use ($data) {
            $totalTransaksi = collect($data['items'])->sum(function ($item) {
                return $item['jumlah'] * $item['harga_satuan'];
            });

            $transaksi = TransaksiPenjualan::create([
                'no_transaksi' => $this->generateNoTransaksi(),
                'tanggal_transaksi' => $data['tanggal_transaksi'],
                'total_transaksi' => $totalTransaksi,
            ]);

            foreach ($data['items'] as $item) {
                $produk = Produk::where('id_produk', $item['id_produk'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $jumlah = (int) $item['jumlah'];
                $hargaSatuan = (float) $item['harga_satuan'];
                $subtotal = $jumlah * $hargaSatuan;

                if ($produk->stok < $jumlah) {
                    throw new \Exception("Stok produk {$produk->nama_produk} tidak mencukupi.");
                }

                DetailTransaksiPenjualan::create([
                    'id_transaksi_penjualan' => $transaksi->id_transaksi_penjualan,
                    'id_produk' => $produk->id_produk,
                    'jumlah' => $jumlah,
                    'harga_satuan' => $hargaSatuan,
                    'subtotal' => $subtotal,
                ]);

                $stokSebelum = (int) $produk->stok;
                $stokSesudah = $stokSebelum - $jumlah;

                $produk->update([
                    'stok' => $stokSesudah,
                ]);

                StokMutasi::create([
                    'id_produk' => $produk->id_produk,
                    'tanggal_mutasi' => $data['tanggal_transaksi'],
                    'tipe_mutasi' => 'keluar',
                    'referensi_tipe' => 'transaksi_penjualan',
                    'referensi_id' => $transaksi->id_transaksi_penjualan,
                    'jumlah' => $jumlah,
                    'stok_sebelum' => $stokSebelum,
                    'stok_sesudah' => $stokSesudah,
                ]);

                $this->updateRekapPenjualanBulanan(
                    idProduk: $produk->id_produk,
                    tanggal: $data['tanggal_transaksi'],
                    jumlah: $jumlah,
                    hargaSatuan: $hargaSatuan,
                    subtotal: $subtotal
                );
            }

            return $transaksi->load('detailTransaksiPenjualan.produk');
        });
    }

    private function updateRekapPenjualanBulanan(
        int $idProduk,
        string $tanggal,
        int $jumlah,
        float $hargaSatuan,
        float $subtotal
    ): void {
        $periode = Carbon::parse($tanggal)->startOfMonth()->toDateString();

        $rekap = Penjualan::firstOrNew([
            'id_produk' => $idProduk,
            'tanggal' => $periode,
            'sumber_data' => 'transaksi_sistem',
        ]);

        $rekap->jumlah_terjual = ((int) $rekap->jumlah_terjual) + $jumlah;
        $rekap->subtotal = ((float) $rekap->subtotal) + $subtotal;

        $rekap->harga_satuan = $rekap->jumlah_terjual > 0
            ? $rekap->subtotal / $rekap->jumlah_terjual
            : $hargaSatuan;

        $rekap->save();
    }

    private function generateNoTransaksi(): string
    {
        return 'TRX-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4));
    }
}