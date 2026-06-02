<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HasilKmeans extends Model
{
    protected $table = 'hasil_kmeans';

    protected $primaryKey = 'id_hasil_kmeans';

    protected $fillable = [
        'tanggal_analisis',
        'periode_awal',
        'periode_akhir',
        'k_terbaik',
        'nilai_dbi_terbaik',
        'jumlah_iterasi',
    ];

    public function evaluasi(): HasMany
    {
        return $this->hasMany(
            EvaluasiKmeans::class,
            'id_hasil_kmeans',
            'id_hasil_kmeans'
        )->orderBy('jumlah_cluster');
    }

    public function detail(): HasMany
    {
        return $this->hasMany(
            DetailHasilKmeans::class,
            'id_hasil_kmeans',
            'id_hasil_kmeans'
        )
            ->orderBy('cluster')
            ->orderByDesc('mean_sales');
    }
    public function centroids(): HasMany
{
    return $this->hasMany(
        CentroidKmeans::class,
        'id_hasil_kmeans',
        'id_hasil_kmeans'
    )->orderBy('iterasi')->orderBy('cluster');
}
}