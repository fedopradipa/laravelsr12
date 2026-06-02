<x-layouts.app title="Detail Peramalan DES" role="admin">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Detail Peramalan DES
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Detail hasil peramalan dan perhitungan DES Brown per produk.
            </p>
        </div>

        <a
            href="{{ route('owner.des.index') }}"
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

    <div class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-4">
        <div class="rounded bg-white p-6 shadow">
            <p class="text-sm text-gray-500">Produk</p>
            <h3 class="mt-2 font-semibold text-gray-800">
                {{ $hasilDes->produk->nama_produk ?? '-' }}
            </h3>
            <p class="mt-1 text-xs text-gray-500">
                {{ $hasilDes->produk->kode_produk ?? '-' }}
            </p>
        </div>

        <div class="rounded bg-white p-6 shadow">
            <p class="text-sm text-gray-500">Cluster</p>
            <h3 class="mt-2 font-semibold text-gray-800">
                C{{ $hasilDes->cluster_dipilih }} - {{ $hasilDes->label_cluster }}
            </h3>
        </div>

        <div class="rounded bg-white p-6 shadow">
            <p class="text-sm text-gray-500">Alpha Terbaik</p>
            <h3 class="mt-2 text-2xl font-bold text-gray-800">
                {{ number_format($hasilDes->alpha_terbaik, 2, ',', '.') }}
            </h3>
        </div>

        <div class="rounded bg-white p-6 shadow">
            <p class="text-sm text-gray-500">Periode Historis</p>
            <h3 class="mt-2 font-semibold text-gray-800">
                {{ \Carbon\Carbon::parse($hasilDes->periode_awal_des)->format('M Y') }}
                -
                {{ \Carbon\Carbon::parse($hasilDes->periode_akhir_des)->format('M Y') }}
            </h3>
        </div>
    </div>

    <div class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-3">
        <div class="rounded bg-white p-6 shadow">
            <p class="text-sm text-gray-500">MAE Historis</p>
            <h3 class="mt-2 text-2xl font-bold text-gray-800">
                {{ number_format($hasilDes->mae_historis, 4, ',', '.') }}
            </h3>
        </div>

        <div class="rounded bg-white p-6 shadow">
            <p class="text-sm text-gray-500">MAPE Historis</p>
            <h3 class="mt-2 text-2xl font-bold text-gray-800">
                {{ number_format($hasilDes->mape_historis, 2, ',', '.') }}%
            </h3>
        </div>

        <div class="rounded bg-blue-50 p-6 text-sm text-blue-700">
            MAE dan MAPE historis dihitung dari perbandingan data aktual historis dengan hasil ramalan historis model DES Brown.
        </div>
    </div>

    <div class="mb-6 overflow-hidden rounded bg-white shadow">
        <div class="border-b px-6 py-4">
            <h2 class="text-lg font-semibold text-gray-800">
                Hasil Peramalan Periode Berikutnya
            </h2>
        </div>

        <table class="w-full border-collapse text-left text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="border-b px-4 py-3">Periode Ke</th>
                    <th class="border-b px-4 py-3">Periode Target</th>
                    <th class="border-b px-4 py-3">Nilai Peramalan</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($hasilDes->detail as $item)
                    <tr class="hover:bg-gray-50">
                        <td class="border-b px-4 py-3">
                            {{ $item->periode_ke }}
                        </td>

                        <td class="border-b px-4 py-3">
                            {{ $item->periode_target ? \Carbon\Carbon::parse($item->periode_target)->format('M Y') : '-' }}
                        </td>

                        <td class="border-b px-4 py-3 font-semibold">
                            {{ number_format($item->nilai_peramalan, 2, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="overflow-x-auto rounded bg-white shadow">
        <div class="border-b px-6 py-4">
            <h2 class="text-lg font-semibold text-gray-800">
                Detail Perhitungan DES Brown
            </h2>
        </div>

        <table class="w-full min-w-max border-collapse text-left text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="border-b px-4 py-3">No</th>
                    <th class="border-b px-4 py-3">Periode</th>
                    <th class="border-b px-4 py-3">Aktual</th>
                    <th class="border-b px-4 py-3">S'</th>
                    <th class="border-b px-4 py-3">S''</th>
                    <th class="border-b px-4 py-3">at</th>
                    <th class="border-b px-4 py-3">bt</th>
                    <th class="border-b px-4 py-3">Ramalan Historis</th>
                    <th class="border-b px-4 py-3">Error</th>
                    <th class="border-b px-4 py-3">Abs Error</th>
                    <th class="border-b px-4 py-3">PE</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($hasilDes->perhitungan as $item)
                    <tr class="hover:bg-gray-50">
                        <td class="border-b px-4 py-3">
                            {{ $loop->iteration }}
                        </td>

                        <td class="border-b px-4 py-3">
                            {{ \Carbon\Carbon::parse($item->periode)->format('M Y') }}
                        </td>

                        <td class="border-b px-4 py-3">
                            {{ number_format($item->aktual, 2, ',', '.') }}
                        </td>

                        <td class="border-b px-4 py-3">
                            {{ number_format($item->smoothing_pertama, 4, ',', '.') }}
                        </td>

                        <td class="border-b px-4 py-3">
                            {{ number_format($item->smoothing_kedua, 4, ',', '.') }}
                        </td>

                        <td class="border-b px-4 py-3">
                            {{ number_format($item->nilai_at, 4, ',', '.') }}
                        </td>

                        <td class="border-b px-4 py-3">
                            {{ number_format($item->nilai_bt, 4, ',', '.') }}
                        </td>

                        <td class="border-b px-4 py-3">
                            {{ $item->ramalan_historis === null ? '-' : number_format($item->ramalan_historis, 4, ',', '.') }}
                        </td>

                        <td class="border-b px-4 py-3">
                            {{ $item->error === null ? '-' : number_format($item->error, 4, ',', '.') }}
                        </td>

                        <td class="border-b px-4 py-3">
                            {{ $item->absolute_error === null ? '-' : number_format($item->absolute_error, 4, ',', '.') }}
                        </td>

                        <td class="border-b px-4 py-3">
                            {{ $item->percentage_error === null ? '-' : number_format($item->percentage_error, 2, ',', '.') . '%' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layouts.app>