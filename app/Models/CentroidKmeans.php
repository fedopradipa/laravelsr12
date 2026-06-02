<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CentroidKmeans extends Model
{
    protected $table = 'centroid_kmeans';

    protected $primaryKey = 'id_centroid_kmeans';

    protected $fillable = [
        'id_hasil_kmeans',
        'iterasi',
        'cluster',
        'keterangan',

        'mean_sales_normalized',
        'mean_revenue_normalized',
        'zero_ratio_normalized',
        'trend_slope_normalized',

        'mean_sales',
        'mean_revenue',
        'zero_ratio',
        'trend_slope',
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