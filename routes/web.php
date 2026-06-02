<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;

use App\Http\Controllers\Admin\KategoriProdukController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\PenjualanController;
use App\Http\Controllers\Admin\KMeansController;
use App\Http\Controllers\Admin\DesController;
use App\Http\Controllers\Admin\TransaksiPenjualanController;
use App\Http\Controllers\Admin\PengadaanProdukController;

use App\Http\Controllers\Owner\DashboardController as OwnerDashboardController;
use App\Http\Controllers\Owner\LaporanController as OwnerLaporanController;
use App\Http\Controllers\Owner\SegmentasiController;
use App\Http\Controllers\Owner\HasilSegmentasiController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    /*
    |--------------------------------------------------------------------------
    | Route Admin
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::get('/dashboard', function () {
                return view('admin.dashboard.index');
            })->name('dashboard');

            Route::resource('kategori-produk', KategoriProdukController::class);
            Route::resource('produk', ProdukController::class);

            /*
            |--------------------------------------------------------------------------
            | Data Penjualan Historis / Rekap Penjualan
            |--------------------------------------------------------------------------
            */
            Route::resource('penjualan', PenjualanController::class);


            /*
            |--------------------------------------------------------------------------
            | Transaksi Penjualan
            |--------------------------------------------------------------------------
            */
            Route::get('transaksi-penjualan/search-produk', [TransaksiPenjualanController::class, 'searchProduk'])
                ->name('transaksi-penjualan.search-produk');

            Route::resource('transaksi-penjualan', TransaksiPenjualanController::class)
                ->only(['index', 'create', 'store', 'show']);

            /*
            |--------------------------------------------------------------------------
            | Pengadaan Produk
            |--------------------------------------------------------------------------
            */
            Route::resource('pengadaan-produk', PengadaanProdukController::class)
                ->only(['index', 'create', 'store', 'show']);
        });

    /*
    |--------------------------------------------------------------------------
    | Route Owner
    |--------------------------------------------------------------------------
    */
    Route::prefix('owner')
        ->name('owner.')
        ->group(function () {
            Route::get('dashboard', [OwnerDashboardController::class, 'index'])
                ->name('dashboard');

            Route::get('laporan/penjualan', [OwnerLaporanController::class, 'penjualan'])
                ->name('laporan.penjualan');

            Route::get('laporan/stok', [OwnerLaporanController::class, 'stok'])
                ->name('laporan.stok');

            Route::get('laporan/mutasi-stok', [OwnerLaporanController::class, 'mutasiStok'])
                ->name('laporan.mutasi-stok');

                 /*
            |--------------------------------------------------------------------------
            | K-Means
            |--------------------------------------------------------------------------
            */
            Route::get('/kmeans', [KMeansController::class, 'index'])->name('kmeans.index');
            Route::post('/kmeans/analyze', [KMeansController::class, 'analyze'])->name('kmeans.analyze');
            Route::get('/kmeans/{hasilKmeans}', [KMeansController::class, 'show'])->name('kmeans.show');

            /*
            |--------------------------------------------------------------------------
            | DES Brown
            |--------------------------------------------------------------------------
            */
            Route::get('/des', [DesController::class, 'index'])->name('des.index');
            Route::get('/des/create', [DesController::class, 'create'])->name('des.create');
            Route::post('/des', [DesController::class, 'store'])->name('des.store');
            Route::get('/des/{hasilDes}', [DesController::class, 'show'])->name('des.show');
        });
});