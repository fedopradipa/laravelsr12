<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HasilDes extends Model
{
    protected $table = 'hasil_des';

    protected $primaryKey = 'id_hasil_des';

    protected $fillable = [
        'id_hasil_kmeans',
        'id_produk',
        'cluster_dipilih',
        'label_cluster',
        'periode_awal_des',
        'periode_akhir_des',
        'tanggal_peramalan',
        'jumlah_periode_prediksi',
        'alpha_terbaik',
        'mae_historis',
        'mape_historis',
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

    public function detail(): HasMany
    {
        return $this->hasMany(
            DetailHasilDes::class,
            'id_hasil_des',
            'id_hasil_des'
        )->orderBy('periode_ke');
    }

    public function perhitungan(): HasMany
    {
        return $this->hasMany(
            DetailPerhitunganDes::class,
            'id_hasil_des',
            'id_hasil_des'
        )->orderBy('periode_ke');
    }
}