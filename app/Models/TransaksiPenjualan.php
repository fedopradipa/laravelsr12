<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransaksiPenjualan extends Model
{
    use HasFactory;

    protected $table = 'transaksi_penjualan';

    protected $primaryKey = 'id_transaksi_penjualan';

    protected $fillable = [
        'no_transaksi',
        'tanggal_transaksi',
        'total_transaksi',
    ];

    protected $casts = [
        'tanggal_transaksi' => 'date',
        'total_transaksi' => 'decimal:2',
    ];

    public function detailTransaksiPenjualan()
    {
        return $this->hasMany(
            DetailTransaksiPenjualan::class,
            'id_transaksi_penjualan',
            'id_transaksi_penjualan'
        );
    }
}