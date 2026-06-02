<?php

namespace App\Services;

use App\Models\KategoriProduk;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class KategoriProdukService
{
    public function getAllPaginated(int $perPage = 10): LengthAwarePaginator
    {
        return KategoriProduk::query()
            ->latest()
            ->paginate($perPage);
    }

    public function getAll(): Collection
    {
        return KategoriProduk::query()
            ->orderBy('nama_kategori')
            ->get();
    }

    public function create(array $data): KategoriProduk
    {
        return KategoriProduk::create([
            'nama_kategori' => $data['nama_kategori'],
        ]);
    }

    public function update(KategoriProduk $kategoriProduk, array $data): bool
    {
        return $kategoriProduk->update([
            'nama_kategori' => $data['nama_kategori'],
        ]);
    }

    public function delete(KategoriProduk $kategoriProduk): bool
    {
        return $kategoriProduk->delete();
    }
}