<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPerhitunganDes extends Model
{
    protected $table = 'detail_perhitungan_des';

    protected $primaryKey = 'id_detail_perhitungan_des';

    protected $fillable = [
        'id_hasil_des',
        'periode_ke',
        'periode',
        'aktual',
        'smoothing_pertama',
        'smoothing_kedua',
        'nilai_at',
        'nilai_bt',
        'ramalan_historis',
        'error',
        'absolute_error',
        'percentage_error',
    ];

    public function hasilDes(): BelongsTo
    {
        return $this->belongsTo(
            HasilDes::class,
            'id_hasil_des',
            'id_hasil_des'
        );
    }
}