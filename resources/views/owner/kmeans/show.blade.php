<x-layouts.app title="Detail Hasil Segmentasi Produk" role="admin">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Detail Hasil Segmentasi Produk
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Detail hasil analisis K-Means, evaluasi DBI, centroid tiap iterasi, dan hasil cluster produk.
            </p>
        </div>

        <a
            href="{{ route('owner.kmeans.index') }}"
            class="rounded bg-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-300"
        >
            Kembali
        </a>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded bg-green-100 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    {{-- Ringkasan Analisis --}}
    <div class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-4">
        <div class="rounded bg-white p-6 shadow">
            <p class="text-sm text-gray-500">Periode Analisis</p>
            <h3 class="mt-2 font-semibold text-gray-800">
                {{ \Carbon\Carbon::parse($hasilKmeans->periode_awal)->format('d M Y') }}
                -
                {{ \Carbon\Carbon::parse($hasilKmeans->periode_akhir)->format('d M Y') }}
            </h3>
        </div>

        <div class="rounded bg-white p-6 shadow">
            <p class="text-sm text-gray-500">K Terbaik</p>
            <h3 class="mt-2 text-2xl font-bold text-gray-800">
                {{ $hasilKmeans->k_terbaik }}
            </h3>
        </div>

        <div class="rounded bg-white p-6 shadow">
            <p class="text-sm text-gray-500">DBI Terbaik</p>
           
            <h3 class="mt-2 text-2xl font-bold text-gray-800">
                {{ number_format($hasilKmeans->nilai_dbi_terbaik, 6, ',', '.') }}
            </h3>
        </div>

        <div class="rounded bg-white p-6 shadow">
            <p class="text-sm text-gray-500">Tanggal Analisis</p>
            <h3 class="mt-2 font-semibold text-gray-800">
                {{ \Carbon\Carbon::parse($hasilKmeans->tanggal_analisis ?? $hasilKmeans->created_at)->format('d M Y') }}
            </h3>
        </div>
    </div>

    {{-- Informasi Metode --}}
    <div class="mb-6 rounded bg-blue-50 p-6 text-sm text-blue-700">
        <h2 class="mb-2 font-semibold text-blue-800">
            Informasi Metode
        </h2>

        <p>
            Segmentasi produk dilakukan menggunakan atribut
            <strong>mean_sales</strong>,
            <strong>mean_revenue</strong>,
            <strong>zero_ratio</strong>, dan
            <strong>trend_slope</strong>.
            Data dinormalisasi menggunakan <strong>MinMaxScaler</strong>.
            Sistem mencoba beberapa nilai K, kemudian memilih K terbaik berdasarkan nilai
            <strong>Davies-Bouldin Index</strong> terkecil.
        </p>
    </div>

    {{-- Evaluasi DBI --}}
    <div class="mb-6 overflow-hidden rounded bg-white shadow">
        <div class="border-b px-6 py-4">
            <h2 class="text-lg font-semibold text-gray-800">
                Evaluasi Davies-Bouldin Index
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Nilai DBI terkecil dipilih sebagai jumlah cluster terbaik.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-max border-collapse text-left text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="border-b px-4 py-3">K</th>
                        <th class="border-b px-4 py-3">Nilai DBI</th>
                        <th class="border-b px-4 py-3">Jumlah Iterasi</th>
                        <th class="border-b px-4 py-3">Status</th>
                    </tr>
                </thead>

                <tbody>
                   @forelse ($hasilKmeans->evaluasi as $evaluasi)
    @php
        $isSelected = (bool) $evaluasi->is_terpilih
            || ((int) $evaluasi->jumlah_cluster === (int) $hasilKmeans->k_terbaik);
    @endphp

    <tr class="hover:bg-gray-50">
        <td class="border-b px-4 py-3 font-semibold">
            K = {{ $evaluasi->jumlah_cluster }}
        </td>

        <td class="border-b px-4 py-3">
            {{ number_format($evaluasi->nilai_dbi, 6, ',', '.') }}
        </td>

        <td class="border-b px-4 py-3">
            {{ $evaluasi->jumlah_iterasi }}
        </td>

        <td class="border-b px-4 py-3">
            @if ($isSelected)
                <span class="rounded bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                    Dipilih
                </span>
            @else
                <span class="rounded bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                    Tidak Dipilih
                </span>
            @endif
        </td>
    </tr>
@empty
    <tr>
        <td colspan="4" class="px-4 py-6 text-center text-gray-500">
            Data evaluasi DBI belum tersedia.
        </td>
    </tr>
@endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Detail Centroid Tiap Iterasi --}}
    @php
        $centroidsByIteration = $hasilKmeans->centroids->groupBy('iterasi');
    @endphp

    <div class="mb-6 rounded bg-white shadow">
        <div class="border-b px-6 py-4">
            <h2 class="text-lg font-semibold text-gray-800">
                Detail Centroid K-Means
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Centroid berikut merupakan centroid pada K terbaik, mulai dari centroid awal sampai centroid akhir.
            </p>
        </div>

        <div class="space-y-4 p-6">
            @forelse ($centroidsByIteration as $iterasi => $centroids)
                <details class="rounded border bg-white" @if ($loop->first || $loop->last) open @endif>
                    <summary class="flex cursor-pointer items-center justify-between bg-gray-50 px-4 py-3">
                        <div>
                            <span class="font-semibold text-gray-800">
                                {{ $centroids->first()->keterangan }}
                            </span>

                            <span class="ml-2 text-sm text-gray-500">
                                {{ $centroids->count() }} centroid
                            </span>
                        </div>

                        <span class="text-sm text-gray-500">
                            Klik untuk buka/tutup
                        </span>
                    </summary>

                    <div class="overflow-x-auto">
                        <table class="w-full min-w-max border-collapse text-left text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="border-b px-4 py-3">Cluster</th>

                                    <th class="border-b px-4 py-3">Mean Sales Normalized</th>
                                    <th class="border-b px-4 py-3">Mean Revenue Normalized</th>
                                    <th class="border-b px-4 py-3">Zero Ratio Normalized</th>
                                    <th class="border-b px-4 py-3">Trend Slope Normalized</th>

                                    <th class="border-b px-4 py-3">Mean Sales</th>
                                    <th class="border-b px-4 py-3">Mean Revenue</th>
                                    <th class="border-b px-4 py-3">Zero Ratio</th>
                                    <th class="border-b px-4 py-3">Trend Slope</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($centroids as $centroid)
                                    <tr class="hover:bg-gray-50">
                                        <td class="border-b px-4 py-3 font-semibold">
                                            C{{ $centroid->cluster }}
                                        </td>

                                        <td class="border-b px-4 py-3">
                                            {{ number_format($centroid->mean_sales_normalized, 6, ',', '.') }}
                                        </td>

                                        <td class="border-b px-4 py-3">
                                            {{ number_format($centroid->mean_revenue_normalized, 6, ',', '.') }}
                                        </td>

                                        <td class="border-b px-4 py-3">
                                            {{ number_format($centroid->zero_ratio_normalized, 6, ',', '.') }}
                                        </td>

                                        <td class="border-b px-4 py-3">
                                            {{ number_format($centroid->trend_slope_normalized, 6, ',', '.') }}
                                        </td>

                                        <td class="border-b px-4 py-3">
                                            {{ number_format($centroid->mean_sales, 4, ',', '.') }}
                                        </td>

                                        <td class="border-b px-4 py-3">
                                            Rp {{ number_format($centroid->mean_revenue, 2, ',', '.') }}
                                        </td>

                                        <td class="border-b px-4 py-3">
                                            {{ number_format($centroid->zero_ratio, 4, ',', '.') }}
                                        </td>

                                        <td class="border-b px-4 py-3">
                                            {{ number_format($centroid->trend_slope, 4, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </details>
            @empty
                <div class="rounded bg-yellow-50 px-4 py-3 text-sm text-yellow-700">
                    Data centroid belum tersedia. Jalankan ulang analisis K-Means agar sistem menyimpan centroid tiap iterasi.
                </div>
            @endforelse
        </div>
    </div>

    {{-- Hasil Segmentasi Produk per Cluster --}}
    @php
        $detailsByCluster = $hasilKmeans->detail
            ->sortBy('cluster')
            ->groupBy('cluster');
    @endphp

    <div class="rounded bg-white shadow">
        <div class="border-b px-6 py-4">
            <h2 class="text-lg font-semibold text-gray-800">
                Hasil Segmentasi Produk per Cluster
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Produk dikelompokkan berdasarkan cluster hasil K-Means. Klik cluster untuk melihat daftar produknya.
            </p>
        </div>

        <div class="space-y-4 p-6">
            @forelse ($detailsByCluster as $cluster => $items)
                <details class="rounded border bg-white" @if ($loop->first) open @endif>
                    <summary class="flex cursor-pointer items-center justify-between bg-gray-50 px-4 py-3">
                        <div>
                            <span class="font-semibold text-gray-800">
                                Cluster {{ $cluster }} - {{ $items->first()->label_cluster }}
                            </span>

                            <span class="ml-2 text-sm text-gray-500">
                                {{ $items->count() }} produk
                            </span>
                        </div>

                        <span class="text-sm text-gray-500">
                            Klik untuk buka/tutup
                        </span>
                    </summary>

                    <div class="overflow-x-auto">
                        <table class="w-full min-w-max border-collapse text-left text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="border-b px-4 py-3">No</th>
                                    <th class="border-b px-4 py-3">Kode Produk</th>
                                    <th class="border-b px-4 py-3">Nama Produk</th>
                                    <th class="border-b px-4 py-3">Kategori</th>
                                    <th class="border-b px-4 py-3">Total Terjual</th>
                                    <th class="border-b px-4 py-3">Total Omzet</th>
                                    <th class="border-b px-4 py-3">Mean Sales</th>
                                    <th class="border-b px-4 py-3">Mean Revenue</th>
                                    <th class="border-b px-4 py-3">Zero Ratio</th>
                                    <th class="border-b px-4 py-3">Trend Slope</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($items as $item)
                                    <tr class="hover:bg-gray-50">
                                        <td class="border-b px-4 py-3">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td class="border-b px-4 py-3 font-medium text-gray-800">
                                            {{ $item->produk->kode_produk ?? '-' }}
                                        </td>

                                        <td class="border-b px-4 py-3">
                                            {{ $item->produk->nama_produk ?? '-' }}
                                        </td>

                                        <td class="border-b px-4 py-3">
                                            {{ $item->produk->kategori->nama_kategori ?? '-' }}
                                        </td>

                                        <td class="border-b px-4 py-3">
                                            {{ number_format($item->total_terjual, 0, ',', '.') }}
                                        </td>

                                        <td class="border-b px-4 py-3">
                                            Rp {{ number_format($item->total_omzet, 0, ',', '.') }}
                                        </td>

                                        <td class="border-b px-4 py-3">
                                            {{ number_format($item->mean_sales, 4, ',', '.') }}
                                        </td>

                                        <td class="border-b px-4 py-3">
                                            Rp {{ number_format($item->mean_revenue, 2, ',', '.') }}
                                        </td>

                                        <td class="border-b px-4 py-3">
                                            {{ number_format($item->zero_ratio, 4, ',', '.') }}
                                        </td>

                                        <td class="border-b px-4 py-3">
                                            {{ number_format($item->trend_slope, 4, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </details>
            @empty
                <div class="rounded bg-yellow-50 px-4 py-3 text-sm text-yellow-700">
                    Belum ada detail hasil segmentasi.
                </div>
            @endforelse
        </div>
    </div>
</x-layouts.app>