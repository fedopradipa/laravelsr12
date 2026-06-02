<x-layouts.app title="Peramalan DES">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Peramalan DES
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Peramalan penjualan produk berdasarkan cluster hasil K-Means.
            </p>
        </div>

        <a
            href="{{ route('owner.des.create') }}"
            class="rounded bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700"
        >
            Buat Peramalan
        </a>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded bg-green-100 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-hidden rounded bg-white shadow">
        <table class="w-full border-collapse text-left text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="border-b px-4 py-3">No</th>
                    <th class="border-b px-4 py-3">Tanggal</th>
                    <th class="border-b px-4 py-3">Produk</th>
                    <th class="border-b px-4 py-3">Cluster</th>
                    <th class="border-b px-4 py-3">Alpha</th>
                    <th class="border-b px-4 py-3">MAPE Historis</th>
                    <th class="border-b px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($hasilDes as $item)
                    <tr class="hover:bg-gray-50">
                        <td class="border-b px-4 py-3">
                            {{ $loop->iteration + ($hasilDes->currentPage() - 1) * $hasilDes->perPage() }}
                        </td>

                        <td class="border-b px-4 py-3">
                            {{ \Carbon\Carbon::parse($item->tanggal_peramalan)->format('d-m-Y') }}
                        </td>

                        <td class="border-b px-4 py-3">
                            <div class="font-semibold text-gray-800">
                                {{ $item->produk->nama_produk ?? '-' }}
                            </div>
                            <div class="text-xs text-gray-500">
                                {{ $item->produk->kode_produk ?? '-' }}
                            </div>
                        </td>

                        <td class="border-b px-4 py-3">
                            C{{ $item->cluster_dipilih }} - {{ $item->label_cluster }}
                        </td>

                        <td class="border-b px-4 py-3">
                            {{ number_format($item->alpha_terbaik, 2, ',', '.') }}
                        </td>

                        <td class="border-b px-4 py-3">
                            {{ number_format($item->mape_historis, 2, ',', '.') }}%
                        </td>

                        <td class="border-b px-4 py-3 text-right">
                            <a
                                href="{{ route('owner.des.show', $item) }}"
                                class="rounded bg-blue-600 px-3 py-1 text-xs font-semibold text-white hover:bg-blue-700"
                            >
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                            Belum ada hasil peramalan DES.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-4">
            {{ $hasilDes->links() }}
        </div>
    </div>
</x-layouts.app>