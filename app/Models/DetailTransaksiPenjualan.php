<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailTransaksiPenjualan extends Model
{
    use HasFactory;

    protected $table = 'detail_transaksi_penjualan';

    protected $primaryKey = 'id_detail_transaksi_penjualan';

    protected $fillable = [
        'id_transaksi_penjualan',
        'id_produk',
        'jumlah',
        'harga_satuan',
        'subtotal',
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'harga_satuan' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function transaksiPenjualan()
    {
        return $this->belongsTo(
            TransaksiPenjualan::class,
            'id_transaksi_penjualan',
            'id_transaksi_penjualan'
        );
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }
}