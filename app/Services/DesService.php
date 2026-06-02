<?php

namespace App\Services;

use App\Models\DetailHasilDes;
use App\Models\DetailHasilKmeans;
use App\Models\DetailPerhitunganDes;
use App\Models\HasilDes;
use App\Models\HasilKmeans;
use App\Models\Penjualan;
use Carbon\Carbon;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class DesService
{
    public function getAllPaginated(int $perPage = 10): LengthAwarePaginator
    {
        return HasilDes::query()
            ->with(['hasilKmeans', 'produk.kategori'])
            ->latest('tanggal_peramalan')
            ->latest('id_hasil_des')
            ->paginate($perPage);
    }

    public function getHasilKmeansList()
    {
        return HasilKmeans::query()
            ->with('detail.produk.kategori')
            ->latest('tanggal_analisis')
            ->latest('id_hasil_kmeans')
            ->get();
    }

    public function analyze(array $data): HasilDes
    {
        $hasilKmeans = HasilKmeans::query()
            ->findOrFail($data['id_hasil_kmeans']);

        $clusterDipilih = (int) $data['cluster_dipilih'];
        $idProduk = (int) $data['id_produk'];
        $jumlahPeriodePrediksi = (int) $data['jumlah_periode_prediksi'];

        $detailProdukCluster = DetailHasilKmeans::query()
            ->with('produk')
            ->where('id_hasil_kmeans', $hasilKmeans->id_hasil_kmeans)
            ->where('cluster', $clusterDipilih)
            ->where('id_produk', $idProduk)
            ->first();

        if (! $detailProdukCluster) {
            throw ValidationException::withMessages([
                'id_produk' => 'Produk tidak termasuk pada cluster yang dipilih.',
            ]);
        }

        $periodeAwal = Carbon::parse($data['periode_awal_des'])->startOfMonth();
        $periodeAkhir = Carbon::parse($data['periode_akhir_des'])->endOfMonth();

        $monthKeys = $this->generateMonthKeys($periodeAwal, $periodeAkhir);

        if (count($monthKeys) < 6) {
            throw ValidationException::withMessages([
                'periode_awal_des' => 'Periode historis DES minimal 6 bulan.',
            ]);
        }

        $salesRows = Penjualan::query()
            ->selectRaw('
                id_produk,
                YEAR(tanggal) as tahun,
                MONTH(tanggal) as bulan,
                SUM(jumlah_terjual) as total_terjual
            ')
            ->where('id_produk', $idProduk)
            ->whereBetween('tanggal', [
                $periodeAwal->toDateString(),
                $periodeAkhir->toDateString(),
            ])
            ->groupBy('id_produk', DB::raw('YEAR(tanggal)'), DB::raw('MONTH(tanggal)'))
            ->get();

        $salesMap = $salesRows->keyBy(function ($row) {
            $bulan = str_pad((string) $row->bulan, 2, '0', STR_PAD_LEFT);

            return "{$row->tahun}-{$bulan}";
        });

        $monthlySales = [];

        foreach ($monthKeys as $monthKey) {
            $monthlySales[] = (float) ($salesMap[$monthKey]->total_terjual ?? 0);
        }

        if (array_sum($monthlySales) <= 0) {
            throw ValidationException::withMessages([
                'id_produk' => 'Produk yang dipilih tidak memiliki penjualan pada periode DES.',
            ]);
        }

        $productsPayload = [
            [
                'id_produk' => $detailProdukCluster->id_produk,
                'nama_produk' => $detailProdukCluster->produk->nama_produk ?? null,
                'monthly_sales' => $monthlySales,
            ],
        ];

        $analyticsResult = $this->sendToAnalyticsService(
            productsPayload: $productsPayload,
            forecastPeriods: $jumlahPeriodePrediksi
        );

        return $this->saveAnalysisResult(
            hasilKmeans: $hasilKmeans,
            detailProdukCluster: $detailProdukCluster,
            periodeAwal: $periodeAwal,
            periodeAkhir: $periodeAkhir,
            monthKeys: $monthKeys,
            jumlahPeriodePrediksi: $jumlahPeriodePrediksi,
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

    private function sendToAnalyticsService(array $productsPayload, int $forecastPeriods): array
    {
        $baseUrl = rtrim(
            (string) config('services.analytics.url', 'http://127.0.0.1:8001'),
            '/'
        );

        $payload = [
            'forecast_periods' => $forecastPeriods,
            'products' => $productsPayload,
        ];

        try {
            $response = Http::timeout(120)
                ->acceptJson()
                ->post("{$baseUrl}/api/des/analyze", $payload);
        } catch (ConnectionException $exception) {
            throw ValidationException::withMessages([
                'id_hasil_kmeans' => 'Gagal terhubung ke analytics-service Python. Pastikan FastAPI berjalan di ' . $baseUrl,
            ]);
        }

        if ($response->failed()) {
            $detail = $response->json('detail');

            if (is_array($detail)) {
                $detail = json_encode($detail);
            }

            throw ValidationException::withMessages([
                'id_hasil_kmeans' => $detail ?: 'Proses DES pada analytics-service gagal.',
            ]);
        }

        $result = $response->json();

        if (
            ! is_array($result) ||
            ! array_key_exists('forecast_periods', $result) ||
            ! array_key_exists('results', $result)
        ) {
            throw ValidationException::withMessages([
                'id_hasil_kmeans' => 'Format response analytics-service tidak sesuai.',
            ]);
        }

        return $result;
    }

    private function saveAnalysisResult(
        HasilKmeans $hasilKmeans,
        DetailHasilKmeans $detailProdukCluster,
        Carbon $periodeAwal,
        Carbon $periodeAkhir,
        array $monthKeys,
        int $jumlahPeriodePrediksi,
        array $analyticsResult
    ): HasilDes {
        return DB::transaction(function () use (
            $hasilKmeans,
            $detailProdukCluster,
            $periodeAwal,
            $periodeAkhir,
            $monthKeys,
            $jumlahPeriodePrediksi,
            $analyticsResult
        ) {
            $result = $analyticsResult['results'][0];

            $hasilDes = HasilDes::create([
                'id_hasil_kmeans' => $hasilKmeans->id_hasil_kmeans,
                'id_produk' => $detailProdukCluster->id_produk,
                'cluster_dipilih' => $detailProdukCluster->cluster,
                'label_cluster' => $detailProdukCluster->label_cluster,
                'periode_awal_des' => $periodeAwal->toDateString(),
                'periode_akhir_des' => $periodeAkhir->toDateString(),
                'tanggal_peramalan' => now()->toDateString(),
                'jumlah_periode_prediksi' => $jumlahPeriodePrediksi,
                'alpha_terbaik' => round((float) ($result['alpha_terbaik'] ?? 0), 2),
                'mae_historis' => round((float) ($result['mae_historis'] ?? 0), 6),
                'mape_historis' => round((float) ($result['mape_historis'] ?? 0), 6),
            ]);

            foreach ($result['forecasts'] as $forecast) {
                $periodeTarget = $periodeAkhir
                    ->copy()
                    ->startOfMonth()
                    ->addMonths((int) $forecast['periode_ke']);

                DetailHasilDes::create([
                    'id_hasil_des' => $hasilDes->id_hasil_des,
                    'id_produk' => $detailProdukCluster->id_produk,
                    'periode_ke' => $forecast['periode_ke'],
                    'periode_target' => $periodeTarget->toDateString(),
                    'nilai_peramalan' => round((float) $forecast['nilai_peramalan'], 4),

                    // Kolom lama tetap diisi agar tidak mengganggu struktur lama.
                    'alpha' => round((float) ($result['alpha_terbaik'] ?? 0), 6),
                    'beta' => 0,
                    'mae' => round((float) ($result['mae_historis'] ?? 0), 6),
                    'mape' => round((float) ($result['mape_historis'] ?? 0), 6),
                ]);
            }

            foreach ($result['calculations'] as $calculation) {
                $monthKey = $monthKeys[((int) $calculation['periode_ke']) - 1] ?? null;

                if (! $monthKey) {
                    continue;
                }

                DetailPerhitunganDes::create([
                    'id_hasil_des' => $hasilDes->id_hasil_des,
                    'periode_ke' => $calculation['periode_ke'],
                    'periode' => Carbon::parse($monthKey . '-01')->toDateString(),
                    'aktual' => round((float) ($calculation['aktual'] ?? 0), 4),
                    'smoothing_pertama' => round((float) ($calculation['smoothing_pertama'] ?? 0), 4),
                    'smoothing_kedua' => round((float) ($calculation['smoothing_kedua'] ?? 0), 4),
                    'nilai_at' => round((float) ($calculation['nilai_at'] ?? 0), 4),
                    'nilai_bt' => round((float) ($calculation['nilai_bt'] ?? 0), 4),
                    'ramalan_historis' => $calculation['ramalan_historis'] ?? null,
                    'error' => $calculation['error'] ?? null,
                    'absolute_error' => $calculation['absolute_error'] ?? null,
                    'percentage_error' => $calculation['percentage_error'] ?? null,
                ]);
            }

            return $hasilDes->load([
                'hasilKmeans',
                'produk.kategori',
                'detail',
                'perhitungan',
            ]);
        });
    }
}