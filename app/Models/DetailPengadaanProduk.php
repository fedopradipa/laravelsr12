<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPengadaanProduk extends Model
{
    use HasFactory;

    protected $table = 'detail_pengadaan_produk';

    protected $primaryKey = 'id_detail_pengadaan_produk';

    protected $fillable = [
        'id_pengadaan_produk',
        'id_produk',
        'jumlah',
        'harga_beli',
        'subtotal',
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'harga_beli' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function pengadaanProduk()
    {
        return $this->belongsTo(
            PengadaanProduk::class,
            'id_pengadaan_produk',
            'id_pengadaan_produk'
        );
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }
}