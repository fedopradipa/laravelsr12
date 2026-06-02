<?php

namespace App\Services;

use App\Models\Penjualan;
use App\Models\Produk;
use Illuminate\Pagination\LengthAwarePaginator;

class PenjualanService
{
    public function getAllPaginated(int $perPage = 10): LengthAwarePaginator
    {
        return Penjualan::query()
            ->with(['produk.kategori'])
            ->orderByDesc('tanggal')
            ->paginate($perPage);
    }

    public function create(array $data): Penjualan
    {
        $produk = Produk::query()
            ->findOrFail($data['id_produk']);

        $hargaSatuan = $produk->harga;
        $subtotal = $data['jumlah_terjual'] * $hargaSatuan;

        return Penjualan::create([
            'id_produk' => $data['id_produk'],
            'tanggal' => $data['tanggal'],
            'jumlah_terjual' => $data['jumlah_terjual'],
            'harga_satuan' => $hargaSatuan,
            'subtotal' => $subtotal,
        ]);
    }

    public function update(Penjualan $penjualan, array $data): bool
    {
        $produk = Produk::query()
            ->findOrFail($data['id_produk']);

        $hargaSatuan = $produk->harga;
        $subtotal = $data['jumlah_terjual'] * $hargaSatuan;

        return $penjualan->update([
            'id_produk' => $data['id_produk'],
            'tanggal' => $data['tanggal'],
            'jumlah_terjual' => $data['jumlah_terjual'],
            'harga_satuan' => $hargaSatuan,
            'subtotal' => $subtotal,
        ]);
    }

    public function delete(Penjualan $penjualan): bool
    {
        return $penjualan->delete();
    }
}