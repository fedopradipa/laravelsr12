<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produk';

    protected $primaryKey = 'id_produk';

    protected $fillable = [
        'id_kategori_produk',
        'kode_produk',
        'nama_produk',
        'satuan',
        'harga',
        'harga_beli',
        'stok_awal',
        'stok',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'harga_beli' => 'decimal:2',
        'stok_awal' => 'integer',
        'stok' => 'integer',
    ];

   public function kategoriProduk()
{
    return $this->belongsTo(
        KategoriProduk::class,
        'id_kategori_produk',
        'id_kategori_produk'
    );
}

public function kategori()
{
    return $this->belongsTo(
        KategoriProduk::class,
        'id_kategori_produk',
        'id_kategori_produk'
    );
}

    public function penjualan()
    {
        return $this->hasMany(Penjualan::class, 'id_produk', 'id_produk');
    }

    public function detailTransaksiPenjualan()
    {
        return $this->hasMany(DetailTransaksiPenjualan::class, 'id_produk', 'id_produk');
    }

    public function detailPengadaanProduk()
    {
        return $this->hasMany(DetailPengadaanProduk::class, 'id_produk', 'id_produk');
    }

    public function stokMutasi()
    {
        return $this->hasMany(StokMutasi::class, 'id_produk', 'id_produk');
    }
}