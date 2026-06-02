<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EvaluasiKmeans extends Model
{
    protected $table = 'evaluasi_kmeans';

    protected $primaryKey = 'id_evaluasi_kmeans';

    protected $fillable = [
        'id_hasil_kmeans',
        'jumlah_cluster',
        'nilai_dbi',
        'jumlah_iterasi',
        'is_terpilih',
    ];

    public function hasilKmeans(): BelongsTo
    {
        return $this->belongsTo(
            HasilKmeans::class,
            'id_hasil_kmeans',
            'id_hasil_kmeans'
        );
    }
}