<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailHasilDes extends Model
{
    protected $table = 'detail_hasil_des';

    protected $primaryKey = 'id_detail_des';

   protected $fillable = [
    'id_hasil_des',
    'id_produk',
    'periode_ke',
    'periode_target',
    'nilai_peramalan',
    'alpha',
    'beta',
    'mae',
    'mape',
];

    public function hasilDes(): BelongsTo
    {
        return $this->belongsTo(
            HasilDes::class,
            'id_hasil_des',
            'id_hasil_des'
        );
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(
            Produk::class,
            'id_produk',
            'id_produk'
        );
    }
}