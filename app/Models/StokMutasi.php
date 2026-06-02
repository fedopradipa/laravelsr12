<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StokMutasi extends Model
{
    use HasFactory;

    protected $table = 'stok_mutasi';

    protected $primaryKey = 'id_stok_mutasi';

    protected $fillable = [
        'id_produk',
        'tanggal_mutasi',
        'tipe_mutasi',
        'referensi_tipe',
        'referensi_id',
        'jumlah',
        'stok_sebelum',
        'stok_sesudah',
    ];

    protected $casts = [
        'tanggal_mutasi' => 'date',
        'jumlah' => 'integer',
        'stok_sebelum' => 'integer',
        'stok_sesudah' => 'integer',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }
}