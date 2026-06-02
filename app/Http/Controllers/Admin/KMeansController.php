<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\KMeans\AnalyzeKmeansRequest;
use App\Models\HasilKmeans;
use App\Services\KMeansService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class KMeansController extends Controller
{
    public function __construct(
        protected KMeansService $kMeansService
    ) {}

    public function index(): View
    {
        $hasilKmeans = $this->kMeansService->getAllPaginated();

        return view('owner.kmeans.index', compact('hasilKmeans'));
    }

 public function analyze(AnalyzeKmeansRequest $request): RedirectResponse
{
    $hasilKmeans = $this->kMeansService->analyze($request->validated());

    return redirect()
        ->route('owner.kmeans.show', $hasilKmeans)
        ->with('success', 'Analisis K-Means berhasil diproses.');
}

    public function show(HasilKmeans $hasilKmeans): View
{
    $hasilKmeans->load([
        'evaluasi',
        'centroids',
        'detail.produk.kategori',
    ]);

    return view('owner.kmeans.show', compact('hasilKmeans'));
}
}