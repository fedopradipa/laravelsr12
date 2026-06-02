<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Produk\StoreProdukRequest;
use App\Http\Requests\Produk\UpdateProdukRequest;
use App\Models\KategoriProduk;
use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $produk = Produk::with('kategoriProduk')
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('kode_produk', 'like', '%' . $request->search . '%')
                    ->orWhere('nama_produk', 'like', '%' . $request->search . '%');
            })
            ->when($request->filled('id_kategori_produk'), function ($query) use ($request) {
                $query->where('id_kategori_produk', $request->id_kategori_produk);
            })
            ->orderBy('nama_produk')
            ->paginate(10)
            ->withQueryString();

        $kategoriProduk = KategoriProduk::orderBy('nama_kategori')->get();

        return view('admin.produk.index', compact('produk', 'kategoriProduk'));
    }

    public function create()
    {
        $kategoriProduk = KategoriProduk::orderBy('nama_kategori')->get();

        return view('admin.produk.create', compact('kategoriProduk'));
    }

    public function store(StoreProdukRequest $request)
    {
        $data = $request->validated();

        $data['stok'] = $data['stok_awal'];

        Produk::create($data);

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Produk $produk)
    {
        $kategoriProduk = KategoriProduk::orderBy('nama_kategori')->get();

        return view('admin.produk.edit', compact('produk', 'kategoriProduk'));
    }

    public function update(UpdateProdukRequest $request, Produk $produk)
    {
        $produk->update($request->validated());

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        $produk->delete();

        return redirect()
            ->route('admin.produk.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}