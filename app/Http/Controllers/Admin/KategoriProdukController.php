<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\KategoriProduk\StoreKategoriProdukRequest;
use App\Http\Requests\KategoriProduk\UpdateKategoriProdukRequest;
use App\Models\KategoriProduk;
use App\Services\KategoriProdukService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class KategoriProdukController extends Controller
{
    public function __construct(
        protected KategoriProdukService $kategoriProdukService
    ) {}

    public function index(): View
    {
        $kategoriProduk = $this->kategoriProdukService->getAllPaginated();

        return view('admin.kategori-produk.index', compact('kategoriProduk'));
    }

public function create(): View
{
    $kategoriProduk = $this->kategoriProdukService->getAll();

    return view('admin.produk.create', compact('kategoriProduk'));
}

    public function store(StoreKategoriProdukRequest $request): RedirectResponse
    {
        $this->kategoriProdukService->create($request->validated());

        return redirect()
            ->route('admin.kategori-produk.index')
            ->with('success', 'Kategori produk berhasil ditambahkan.');
    }

public function edit(Produk $produk): View
{
    $kategoriProduk = $this->kategoriProdukService->getAll();

    return view('admin.produk.edit', compact('produk', 'kategoriProduk'));
}

    public function update(UpdateKategoriProdukRequest $request, KategoriProduk $kategoriProduk): RedirectResponse
    {
        $this->kategoriProdukService->update($kategoriProduk, $request->validated());

        return redirect()
            ->route('admin.kategori-produk.index')
            ->with('success', 'Kategori produk berhasil diperbarui.');
    }

    public function destroy(KategoriProduk $kategoriProduk): RedirectResponse
    {
        $this->kategoriProdukService->delete($kategoriProduk);

        return redirect()
            ->route('admin.kategori-produk.index')
            ->with('success', 'Kategori produk berhasil dihapus.');
    }
}