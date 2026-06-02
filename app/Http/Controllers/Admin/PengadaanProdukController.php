<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PengadaanProduk\StorePengadaanProdukRequest;
use App\Models\PengadaanProduk;
use App\Models\Produk;
use App\Services\PengadaanProdukService;
use Exception;
use Illuminate\Http\Request;

class PengadaanProdukController extends Controller
{
    public function __construct(
        protected PengadaanProdukService $pengadaanProdukService
    ) {}

    public function index(Request $request)
    {
        $pengadaanProduk = PengadaanProduk::with('detailPengadaanProduk.produk')
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('no_pengadaan', 'like', '%' . $request->search . '%');
            })
            ->when($request->filled('tanggal_mulai'), function ($query) use ($request) {
                $query->whereDate('tanggal_pengadaan', '>=', $request->tanggal_mulai);
            })
            ->when($request->filled('tanggal_selesai'), function ($query) use ($request) {
                $query->whereDate('tanggal_pengadaan', '<=', $request->tanggal_selesai);
            })
            ->orderByDesc('tanggal_pengadaan')
            ->orderByDesc('id_pengadaan_produk')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pengadaan-produk.index', compact('pengadaanProduk'));
    }

    public function create()
    {
        $produk = Produk::orderBy('nama_produk')->get();

        return view('admin.pengadaan-produk.create', compact('produk'));
    }

    public function store(StorePengadaanProdukRequest $request)
    {
        try {
            $pengadaan = $this->pengadaanProdukService->store($request->validated());

            return redirect()
                ->route('admin.pengadaan-produk.show', $pengadaan->id_pengadaan_produk)
                ->with('success', 'Pengadaan produk berhasil disimpan.');
        } catch (Exception $error) {
            return back()
                ->withInput()
                ->with('error', $error->getMessage());
        }
    }

    public function show(PengadaanProduk $pengadaanProduk)
    {
        $pengadaanProduk->load('detailPengadaanProduk.produk');

        return view('admin.pengadaan-produk.show', compact('pengadaanProduk'));
    }
}