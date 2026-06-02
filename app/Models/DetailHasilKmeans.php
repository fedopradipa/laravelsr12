<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailHasilKmeans extends Model
{
    protected $table = 'detail_hasil_kmeans';

    protected $primaryKey = 'id_detail_kmeans';

    protected $fillable = [
        'id_hasil_kmeans',
        'id_produk',
        'total_terjual',
        'total_omzet',
        'mean_sales',
        'mean_revenue',
        'zero_ratio',
        'trend_slope',
        'cluster',
        'label_cluster',
    ];

    public function hasilKmeans(): BelongsTo
    {
        return $this->belongsTo(
            HasilKmeans::class,
            'id_hasil_kmeans',
            'id_hasil_kmeans'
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