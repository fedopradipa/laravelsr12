<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\StokMutasi;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk = Produk::count();

        $totalStok = Produk::sum('stok');

        $totalPenjualan = Penjualan::sum('subtotal');

        $produkStokMenipis = Produk::where('stok', '<=', 5)
            ->orderBy('stok')
            ->limit(5)
            ->get();

        $mutasiStokTerbaru = StokMutasi::with('produk')
            ->orderByDesc('tanggal_mutasi')
            ->orderByDesc('id_stok_mutasi')
            ->limit(5)
            ->get();

        return view('owner.dashboard', compact(
            'totalProduk',
            'totalStok',
            'totalPenjualan',
            'produkStokMenipis',
            'mutasiStokTerbaru'
        ));
    }
}