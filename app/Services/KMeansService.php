<?php

namespace App\Services;

use App\Models\DetailHasilKmeans;
use App\Models\EvaluasiKmeans;
use App\Models\HasilKmeans;
use App\Models\Penjualan;
use App\Models\Produk;
use Carbon\Carbon;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;
use App\Models\CentroidKmeans;

class KMeansService
{
    public function getAllPaginated(int $perPage = 10): LengthAwarePaginator
    {
        return HasilKmeans::query()
            ->latest('tanggal_analisis')
            ->latest('id_hasil_kmeans')
            ->paginate($perPage);
    }

    public function analyze(array $data): HasilKmeans
    {
        $periodeAwal = Carbon::parse($data['periode_awal'])->startOfMonth();
        $periodeAkhir = Carbon::parse($data['periode_akhir'])->endOfMonth();

        $produk = Produk::query()
            ->orderBy('nama_produk')
            ->get();

        if ($produk->count() < 4) {
            throw ValidationException::withMessages([
                'periode_awal' => 'Jumlah produk minimal 4 untuk analisis K-Means dengan kandidat K=3, K=4, dan K=5.',
            ]);
        }

        $monthKeys = $this->generateMonthKeys($periodeAwal, $periodeAkhir);

        $salesRows = Penjualan::query()
            ->selectRaw('
                id_produk,
                YEAR(tanggal) as tahun,
                MONTH(tanggal) as bulan,
                SUM(jumlah_terjual) as total_terjual,
                SUM(subtotal) as total_omzet
            ')
            ->whereBetween('tanggal', [
                $periodeAwal->toDateString(),
                $periodeAkhir->toDateString(),
            ])
            ->groupBy('id_produk', DB::raw('YEAR(tanggal)'), DB::raw('MONTH(tanggal)'))
            ->get();

        if ($salesRows->sum('total_terjual') <= 0) {
            throw ValidationException::withMessages([
                'periode_awal' => 'Belum ada data penjualan pada periode yang dipilih.',
            ]);
        }

        $salesMap = $salesRows->keyBy(function ($row) {
            $bulan = str_pad((string) $row->bulan, 2, '0', STR_PAD_LEFT);

            return "{$row->id_produk}-{$row->tahun}-{$bulan}";
        });

        $productsPayload = $this->buildProductsPayload(
            produk: $produk,
            monthKeys: $monthKeys,
            salesMap: $salesMap
        );

        $analyticsResult = $this->sendToAnalyticsService($productsPayload);

        return $this->saveAnalysisResult(
            periodeAwal: $periodeAwal,
            periodeAkhir: $periodeAkhir,
            analyticsResult: $analyticsResult
        );
    }

    private function generateMonthKeys(Carbon $periodeAwal, Carbon $periodeAkhir): array
    {
        $monthKeys = [];
        $current = $periodeAwal->copy()->startOfMonth();

        while ($current->lte($periodeAkhir)) {
            $monthKeys[] = $current->format('Y-m');
            $current->addMonth();
        }

        return $monthKeys;
    }

    private function buildProductsPayload($produk, array $monthKeys, $salesMap): array
    {
        $productsPayload = [];

        foreach ($produk as $item) {
            $monthlySales = [];
            $monthlyRevenue = [];

            foreach ($monthKeys as $monthKey) {
                [$tahun, $bulan] = explode('-', $monthKey);

                $key = "{$item->id_produk}-{$tahun}-{$bulan}";

                $monthlySales[] = (float) ($salesMap[$key]->total_terjual ?? 0);
                $monthlyRevenue[] = (float) ($salesMap[$key]->total_omzet ?? 0);
            }

            $productsPayload[] = [
                'id_produk' => $item->id_produk,
                'nama_produk' => $item->nama_produk,
                'monthly_sales' => $monthlySales,
                'monthly_revenue' => $monthlyRevenue,
            ];
        }

        return $productsPayload;
    }

    private function sendToAnalyticsService(array $productsPayload): array
    {
        $baseUrl = rtrim(
            (string) config('services.analytics.url', 'http://127.0.0.1:8001'),
            '/'
        );

        $payload = [
            'products' => $productsPayload,
            'k_candidates' => [3, 4, 5],
            'max_iter' => 300,
            'tol' => 0.0001,
            'random_state' => 42,
            'n_init' => 10,
        ];

        try {
            $response = Http::timeout(120)
                ->acceptJson()
                ->post("{$baseUrl}/api/kmeans/analyze", $payload);
        } catch (ConnectionException $exception) {
            throw ValidationException::withMessages([
                'periode_awal' => 'Gagal terhubung ke analytics-service Python. Pastikan FastAPI berjalan di ' . $baseUrl,
            ]);
        }

        if ($response->failed()) {
            $detail = $response->json('detail');

            if (is_array($detail)) {
                $detail = json_encode($detail);
            }

            throw ValidationException::withMessages([
                'periode_awal' => $detail ?: 'Proses analisis K-Means pada analytics-service gagal.',
            ]);
        }

        $result = $response->json();

        if (! is_array($result)) {
            throw ValidationException::withMessages([
                'periode_awal' => 'Response analytics-service tidak valid.',
            ]);
        }

        if (
            ! array_key_exists('best_k', $result) ||
            ! array_key_exists('best_dbi', $result) ||
            ! array_key_exists('evaluations', $result) ||
            ! array_key_exists('results', $result)
        ) {
            throw ValidationException::withMessages([
                'periode_awal' => 'Format response analytics-service tidak sesuai.',
            ]);
        }

        return $result;
    }

    private function saveAnalysisResult(
        Carbon $periodeAwal,
        Carbon $periodeAkhir,
        array $analyticsResult
    ): HasilKmeans {
        return DB::transaction(function () use ($periodeAwal, $periodeAkhir, $analyticsResult) {
          $selectedEvaluation = collect($analyticsResult['evaluations'])
    ->firstWhere('is_selected', true);

$hasilKmeans = HasilKmeans::create([
    'periode_awal' => $periodeAwal->toDateString(),
    'periode_akhir' => $periodeAkhir->toDateString(),
    'tanggal_analisis' => now()->toDateString(),

    'k_terbaik' => (int) $analyticsResult['best_k'],
    'nilai_dbi_terbaik' => round((float) $analyticsResult['best_dbi'], 6),
    'jumlah_iterasi' => (int) ($selectedEvaluation['iterations'] ?? 0),
]);

           foreach ($analyticsResult['evaluations'] as $evaluation) {
    EvaluasiKmeans::create([
        'id_hasil_kmeans' => $hasilKmeans->id_hasil_kmeans,
        'jumlah_cluster' => (int) $evaluation['k'],
        'nilai_dbi' => round((float) $evaluation['dbi'], 6),
        'jumlah_iterasi' => (int) $evaluation['iterations'],
        'is_terpilih' => (bool) $evaluation['is_selected'],
    ]);
}
if (isset($analyticsResult['centroid_history']) && is_array($analyticsResult['centroid_history'])) {
    foreach ($analyticsResult['centroid_history'] as $history) {
        foreach ($history['centroids'] as $centroid) {
            CentroidKmeans::create([
                'id_hasil_kmeans' => $hasilKmeans->id_hasil_kmeans,
                'iterasi' => $history['iterasi'],
                'cluster' => $centroid['cluster'],
                'keterangan' => $history['keterangan'],

                'mean_sales_normalized' => round((float) ($centroid['mean_sales_normalized'] ?? 0), 6),
                'mean_revenue_normalized' => round((float) ($centroid['mean_revenue_normalized'] ?? 0), 6),
                'zero_ratio_normalized' => round((float) ($centroid['zero_ratio_normalized'] ?? 0), 6),
                'trend_slope_normalized' => round((float) ($centroid['trend_slope_normalized'] ?? 0), 6),

                'mean_sales' => round((float) ($centroid['mean_sales'] ?? 0), 4),
                'mean_revenue' => round((float) ($centroid['mean_revenue'] ?? 0), 4),
                'zero_ratio' => round((float) ($centroid['zero_ratio'] ?? 0), 4),
                'trend_slope' => round((float) ($centroid['trend_slope'] ?? 0), 4),
            ]);
        }
    }
}
            foreach ($analyticsResult['results'] as $result) {
                DetailHasilKmeans::create([
                    'id_hasil_kmeans' => $hasilKmeans->id_hasil_kmeans,
                    'id_produk' => $result['id_produk'],

                    'total_terjual' => (int) round($result['total_terjual'] ?? 0),
                    'total_omzet' => round((float) ($result['total_omzet'] ?? 0), 2),

                    'mean_sales' => round((float) ($result['mean_sales'] ?? 0), 4),
                    'mean_revenue' => round((float) ($result['mean_revenue'] ?? 0), 4),
                    'zero_ratio' => round((float) ($result['zero_ratio'] ?? 0), 4),
                    'trend_slope' => round((float) ($result['trend_slope'] ?? 0), 4),

                    'cluster' => (int) ($result['cluster'] ?? 0),
                    'label_cluster' => $result['label_cluster'] ?? 'Tidak Diketahui',
                ]);
            }

         return $hasilKmeans->load([
    'evaluasi',
    'centroids',
    'detail.produk.kategori',
]);
        });
    }
}