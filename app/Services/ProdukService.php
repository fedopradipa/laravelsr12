<?php

namespace App\Services;

use App\Models\Produk;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class ProdukService
{
    public function getAllPaginated(int $perPage = 10): LengthAwarePaginator
    {
        return Produk::query()
            ->with('kategori')
            ->latest()
            ->paginate($perPage);
    }

    public function getAll(): Collection
    {
        return Produk::query()
            ->with('kategori')
            ->orderBy('nama_produk')
            ->get();
    }

    public function create(array $data): Produk
    {
        return Produk::create([
            'id_kategori_produk' => $data['id_kategori_produk'],
            'kode_produk' => $data['kode_produk'],
            'nama_produk' => $data['nama_produk'],
            'harga' => $data['harga'],
        ]);
    }

    public function update(Produk $produk, array $data): bool
    {
        return $produk->update([
            'id_kategori_produk' => $data['id_kategori_produk'],
            'kode_produk' => $data['kode_produk'],
            'nama_produk' => $data['nama_produk'],
            'harga' => $data['harga'],
        ]);
    }

    public function delete(Produk $produk): bool
    {
        return $produk->delete();
    }
}