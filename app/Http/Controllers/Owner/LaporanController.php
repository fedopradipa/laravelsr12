<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\StokMutasi;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function penjualan(Request $request)
    {
        $penjualan = Penjualan::with('produk')
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->whereHas('produk', function ($produkQuery) use ($request) {
                    $produkQuery->where('nama_produk', 'like', '%' . $request->search . '%')
                        ->orWhere('kode_produk', 'like', '%' . $request->search . '%');
                });
            })
            ->when($request->filled('tanggal_mulai'), function ($query) use ($request) {
                $query->whereDate('tanggal', '>=', $request->tanggal_mulai);
            })
            ->when($request->filled('tanggal_selesai'), function ($query) use ($request) {
                $query->whereDate('tanggal', '<=', $request->tanggal_selesai);
            })
            ->orderByDesc('tanggal')
            ->paginate(10)
            ->withQueryString();

        return view('owner.laporan.penjualan', compact('penjualan'));
    }

   public function stok(Request $request)
{
    $tanggalMulai = $request->tanggal_mulai;
    $tanggalSelesai = $request->tanggal_selesai;

    $produk = Produk::with('kategoriProduk')
        ->withSum([
            'stokMutasi as total_masuk' => function ($query) use ($tanggalMulai, $tanggalSelesai) {
                $query->where('tipe_mutasi', 'masuk');

                if ($tanggalMulai) {
                    $query->whereDate('tanggal_mutasi', '>=', $tanggalMulai);
                }

                if ($tanggalSelesai) {
                    $query->whereDate('tanggal_mutasi', '<=', $tanggalSelesai);
                }
            }
        ], 'jumlah')
        ->withSum([
            'stokMutasi as total_keluar' => function ($query) use ($tanggalMulai, $tanggalSelesai) {
                $query->where('tipe_mutasi', 'keluar');

                if ($tanggalMulai) {
                    $query->whereDate('tanggal_mutasi', '>=', $tanggalMulai);
                }

                if ($tanggalSelesai) {
                    $query->whereDate('tanggal_mutasi', '<=', $tanggalSelesai);
                }
            }
        ], 'jumlah')
        ->when($request->filled('search'), function ($query) use ($request) {
            $query->where('nama_produk', 'like', '%' . $request->search . '%')
                ->orWhere('kode_produk', 'like', '%' . $request->search . '%');
        })
        ->orderBy('nama_produk')
        ->paginate(10)
        ->withQueryString();

    return view('owner.laporan.stok', compact('produk'));
}

    public function mutasiStok(Request $request)
    {
        $stokMutasi = StokMutasi::with('produk')
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->whereHas('produk', function ($produkQuery) use ($request) {
                    $produkQuery->where('nama_produk', 'like', '%' . $request->search . '%')
                        ->orWhere('kode_produk', 'like', '%' . $request->search . '%');
                });
            })
            ->when($request->filled('tipe_mutasi'), function ($query) use ($request) {
                $query->where('tipe_mutasi', $request->tipe_mutasi);
            })
            ->when($request->filled('tanggal_mulai'), function ($query) use ($request) {
                $query->whereDate('tanggal_mutasi', '>=', $request->tanggal_mulai);
            })
            ->when($request->filled('tanggal_selesai'), function ($query) use ($request) {
                $query->whereDate('tanggal_mutasi', '<=', $request->tanggal_selesai);
            })
            ->orderByDesc('tanggal_mutasi')
            ->orderByDesc('id_stok_mutasi')
            ->paginate(10)
            ->withQueryString();

        return view('owner.laporan.mutasi-stok', compact('stokMutasi'));
    }
}