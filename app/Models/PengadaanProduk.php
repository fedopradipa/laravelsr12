<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengadaanProduk extends Model
{
    use HasFactory;

    protected $table = 'pengadaan_produk';

    protected $primaryKey = 'id_pengadaan_produk';

    protected $fillable = [
        'no_pengadaan',
        'tanggal_pengadaan',
        'total_pengadaan',
    ];

    protected $casts = [
        'tanggal_pengadaan' => 'date',
        'total_pengadaan' => 'decimal:2',
    ];

    public function detailPengadaanProduk()
    {
        return $this->hasMany(
            DetailPengadaanProduk::class,
            'id_pengadaan_produk',
            'id_pengadaan_produk'
        );
    }
}