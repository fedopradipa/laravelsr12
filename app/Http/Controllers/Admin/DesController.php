<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\DES\AnalyzeDesRequest;
use App\Models\HasilDes;
use App\Services\DesService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DesController extends Controller
{
    public function __construct(
        protected DesService $desService
    ) {}

    public function index(): View
    {
        $hasilDes = $this->desService->getAllPaginated();

        return view('owner.des.index', compact('hasilDes'));
    }

    public function create(): View
    {
        $hasilKmeansList = $this->desService->getHasilKmeansList();

        $clusterOptionsByHasil = $hasilKmeansList->mapWithKeys(function ($hasilKmeans) {
            $clusters = $hasilKmeans->detail
                ->groupBy('cluster')
                ->map(function ($items, $cluster) {
                    return [
                        'cluster' => (int) $cluster,
                        'label' => $items->first()->label_cluster,
                        'jumlah_produk' => $items->count(),
                    ];
                })
                ->values();

            return [
                $hasilKmeans->id_hasil_kmeans => $clusters,
            ];
        });

        $productOptionsByHasilCluster = [];

        foreach ($hasilKmeansList as $hasilKmeans) {
            foreach ($hasilKmeans->detail->groupBy('cluster') as $cluster => $items) {
                $productOptionsByHasilCluster[$hasilKmeans->id_hasil_kmeans][$cluster] = $items
                    ->map(function ($item) {
                        return [
                            'id_produk' => $item->id_produk,
                            'kode_produk' => $item->produk->kode_produk ?? '-',
                            'nama_produk' => $item->produk->nama_produk ?? '-',
                            'kategori' => $item->produk->kategori->nama_kategori ?? '-',
                        ];
                    })
                    ->values();
            }
        }

        return view('owner.des.create', compact(
            'hasilKmeansList',
            'clusterOptionsByHasil',
            'productOptionsByHasilCluster'
        ));
    }

    public function store(AnalyzeDesRequest $request): RedirectResponse
    {
        $hasilDes = $this->desService->analyze($request->validated());

        return redirect()
            ->route('owner.des.show', $hasilDes)
            ->with('success', 'Peramalan DES berhasil diproses.');
    }

    public function show(HasilDes $hasilDes): View
    {
        $hasilDes->load([
            'hasilKmeans',
            'produk.kategori',
            'detail',
            'perhitungan',
        ]);

        return view('owner.des.show', compact('hasilDes'));
    }
}