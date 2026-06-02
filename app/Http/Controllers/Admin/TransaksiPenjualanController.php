<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TransaksiPenjualan\StoreTransaksiPenjualanRequest;
use App\Models\Produk;
use App\Models\TransaksiPenjualan;
use App\Services\TransaksiPenjualanService;
use Exception;
use Illuminate\Http\Request;

class TransaksiPenjualanController extends Controller
{
    public function __construct(
        protected TransaksiPenjualanService $transaksiPenjualanService
    ) {}

    public function index(Request $request)
    {
        $transaksiPenjualan = TransaksiPenjualan::with('detailTransaksiPenjualan.produk')
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('no_transaksi', 'like', '%' . $request->search . '%');
            })
            ->when($request->filled('tanggal_mulai'), function ($query) use ($request) {
                $query->whereDate('tanggal_transaksi', '>=', $request->tanggal_mulai);
            })
            ->when($request->filled('tanggal_selesai'), function ($query) use ($request) {
                $query->whereDate('tanggal_transaksi', '<=', $request->tanggal_selesai);
            })
            ->orderByDesc('tanggal_transaksi')
            ->orderByDesc('id_transaksi_penjualan')
            ->paginate(10)
            ->withQueryString();

        return view('admin.transaksi-penjualan.index', compact('transaksiPenjualan'));
    }

    public function create()
    {
        $produk = Produk::where('stok', '>', 0)
            ->orderBy('nama_produk')
            ->get();

        return view('admin.transaksi-penjualan.create', compact('produk'));
    }
    public function searchProduk(Request $request)
{
    $search = $request->get('q');

    $produk = Produk::query()
        ->where('stok', '>', 0)
        ->when($search, function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_produk', 'like', '%' . $search . '%')
                  ->orWhere('kode_produk', 'like', '%' . $search . '%');
            });
        })
        ->orderBy('nama_produk')
        ->limit(10)
        ->get([
            'id_produk',
            'kode_produk',
            'nama_produk',
            'harga',
            'stok',
        ]);

    return response()->json($produk);
}

    public function store(StoreTransaksiPenjualanRequest $request)
    {
        try {
            $transaksi = $this->transaksiPenjualanService->store($request->validated());

            return redirect()
                ->route('admin.transaksi-penjualan.show', $transaksi->id_transaksi_penjualan)
                ->with('success', 'Transaksi penjualan berhasil disimpan.');
        } catch (Exception $error) {
            return back()
                ->withInput()
                ->with('error', $error->getMessage());
        }
    }

    public function show(TransaksiPenjualan $transaksiPenjualan)
    {
        $transaksiPenjualan->load('detailTransaksiPenjualan.produk');

        return view('admin.transaksi-penjualan.show', compact('transaksiPenjualan'));
    }
}