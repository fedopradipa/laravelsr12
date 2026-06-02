<x-layouts.app title="Analisis K-Means">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            Analisis K-Means
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Segmentasi produk berdasarkan data penjualan menggunakan K-Means Clustering dan Davies-Bouldin Index.
        </p>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded bg-green-100 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 rounded bg-red-100 px-4 py-3 text-sm text-red-700">
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mb-6 rounded bg-white p-6 shadow">
        <h2 class="mb-4 text-lg font-semibold text-gray-800">
            Form Analisis
        </h2>

        <form action="{{ route('owner.kmeans.analyze') }}" method="POST" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <x-forms.input
                    label="Periode Awal"
                    name="periode_awal"
                    type="date"
                    :value="old('periode_awal')"
                />

                <x-forms.input
                    label="Periode Akhir"
                    name="periode_akhir"
                    type="date"
                    :value="old('periode_akhir')"
                />
            </div>

            <div class="rounded bg-blue-50 px-4 py-4 text-sm text-blue-700">
    <p class="font-semibold text-blue-800">
        Ketentuan Segmentasi Produk
    </p>

    <p class="mt-2">
        Segmentasi produk dilakukan menggunakan metode <strong>K-Means Clustering</strong>
        berdasarkan data penjualan pada periode yang dipilih. Bulan tanpa transaksi
        dianggap sebagai <strong>0 penjualan</strong>.
    </p>

    <ul class="mt-3 list-inside list-disc space-y-1">
        <li>
            Atribut yang digunakan:
            <strong>mean_sales</strong>, <strong>mean_revenue</strong>,
            <strong>zero_ratio</strong>, dan <strong>trend_slope</strong>.
        </li>

        <li>
            Data atribut dinormalisasi menggunakan <strong>MinMaxScaler</strong>
            agar semua atribut berada pada skala yang seimbang.
        </li>

        <li>
            Sistem mencoba <strong>K = 2, 3, 4, dan 5</strong>, kemudian memilih
            K terbaik berdasarkan nilai <strong>Davies-Bouldin Index</strong> terkecil.
        </li>

        <li>
            Centroid awal ditentukan menggunakan <strong>k-means++</strong>, lalu
            diperbarui pada setiap iterasi sampai centroid stabil atau mencapai
            maksimal <strong>100 iterasi</strong>.
        </li>

        <li>
            Hasil detail menampilkan K terbaik, nilai DBI, jumlah iterasi,
            centroid tiap iterasi, dan daftar produk pada setiap cluster.
        </li>
    </ul>
</div>

            <div class="flex justify-end">
                <x-ui.button>
                    Analisis K-Means
                </x-ui.button>
            </div>
        </form>
    </div>

    <div class="overflow-hidden rounded bg-white shadow">
        <div class="border-b px-6 py-4">
            <h2 class="text-lg font-semibold text-gray-800">
                Riwayat Analisis
            </h2>
        </div>

        <table class="w-full border-collapse text-left text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="border-b px-4 py-3">No</th>
                    <th class="border-b px-4 py-3">Tanggal Analisis</th>
                    <th class="border-b px-4 py-3">Periode</th>
                    <th class="border-b px-4 py-3">K Terbaik</th>
                    <th class="border-b px-4 py-3">DBI Terbaik</th>
                    <th class="border-b px-4 py-3">Iterasi</th>
                    <th class="border-b px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($hasilKmeans as $item)
                    <tr class="hover:bg-gray-50">
                        <td class="border-b px-4 py-3">
                            {{ $loop->iteration + ($hasilKmeans->currentPage() - 1) * $hasilKmeans->perPage() }}
                        </td>

                        <td class="border-b px-4 py-3">
                            {{ \Carbon\Carbon::parse($item->tanggal_analisis)->format('d-m-Y') }}
                        </td>

                        <td class="border-b px-4 py-3">
                            {{ \Carbon\Carbon::parse($item->periode_awal)->format('d-m-Y') }}
                            -
                            {{ \Carbon\Carbon::parse($item->periode_akhir)->format('d-m-Y') }}
                        </td>

                        <td class="border-b px-4 py-3">
                            K = {{ $item->k_terbaik }}
                        </td>

                        <td class="border-b px-4 py-3">
                            {{ number_format($item->nilai_dbi_terbaik, 6, ',', '.') }}
                        </td>

                        <td class="border-b px-4 py-3">
                            {{ $item->jumlah_iterasi }}
                        </td>

                        <td class="border-b px-4 py-3 text-right">
                            <a
                                href="{{ route('owner.kmeans.show', $item) }}"
                                class="rounded bg-blue-600 px-3 py-1 text-xs font-semibold text-white hover:bg-blue-700"
                            >
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                            Belum ada hasil analisis K-Means.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-4">
            {{ $hasilKmeans->links() }}
        </div>
    </div>
</x-layouts.app>