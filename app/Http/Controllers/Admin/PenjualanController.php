<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Penjualan\StorePenjualanRequest;
use App\Http\Requests\Penjualan\UpdatePenjualanRequest;
use App\Models\Penjualan;
use App\Services\PenjualanService;
use App\Services\ProdukService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PenjualanController extends Controller
{
    public function __construct(
        protected PenjualanService $penjualanService,
        protected ProdukService $produkService
    ) {}

    public function index(): View
    {
        $penjualan = $this->penjualanService->getAllPaginated();

        return view('admin.penjualan.index', compact('penjualan'));
    }

   public function create(): View
{
    $produk = $this->produkService->getAll();

    return view('admin.penjualan.create', compact('produk'));
}

    public function store(StorePenjualanRequest $request): RedirectResponse
    {
        $this->penjualanService->create($request->validated());

        return redirect()
            ->route('admin.penjualan.index')
            ->with('success', 'Data penjualan berhasil ditambahkan.');
    }

public function edit(Penjualan $penjualan): View
{
    $produk = $this->produkService->getAll();

    return view('admin.penjualan.edit', compact('penjualan', 'produk'));
}

    public function update(UpdatePenjualanRequest $request, Penjualan $penjualan): RedirectResponse
    {
        $this->penjualanService->update($penjualan, $request->validated());

        return redirect()
            ->route('admin.penjualan.index')
            ->with('success', 'Data penjualan berhasil diperbarui.');
    }

    public function destroy(Penjualan $penjualan): RedirectResponse
    {
        $this->penjualanService->delete($penjualan);

        return redirect()
            ->route('admin.penjualan.index')
            ->with('success', 'Data penjualan berhasil dihapus.');
    }
}