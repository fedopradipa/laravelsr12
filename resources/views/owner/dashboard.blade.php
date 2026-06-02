<x-layouts.app>
    <div class="p-6 space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Dashboard Owner</h1>
            <p class="text-sm text-gray-500">
                Ringkasan data penjualan, produk, dan stok.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white p-5 rounded-lg shadow">
                <p class="text-sm text-gray-500">Total Produk</p>
                <p class="text-2xl font-bold text-gray-800">
                    {{ number_format($totalProduk, 0, ',', '.') }}
                </p>
            </div>

            <div class="bg-white p-5 rounded-lg shadow">
                <p class="text-sm text-gray-500">Total Stok Saat Ini</p>
                <p class="text-2xl font-bold text-gray-800">
                    {{ number_format($totalStok, 0, ',', '.') }}
                </p>
            </div>

            <div class="bg-white p-5 rounded-lg shadow">
                <p class="text-sm text-gray-500">Total Penjualan</p>
                <p class="text-2xl font-bold text-gray-800">
                    Rp {{ number_format($totalPenjualan, 0, ',', '.') }}
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="px-5 py-4 border-b">
                    <h2 class="font-semibold text-gray-800">Produk Stok Menipis</h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-3 text-left">Kode</th>
                                <th class="px-4 py-3 text-left">Nama Produk</th>
                                <th class="px-4 py-3 text-right">Stok</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($produkStokMenipis as $produk)
                                <tr class="border-t">
                                    <td class="px-4 py-3">{{ $produk->kode_produk }}</td>
                                    <td class="px-4 py-3">{{ $produk->nama_produk }}</td>
                                    <td class="px-4 py-3 text-right font-semibold">
                                        {{ number_format($produk->stok, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-6 text-center text-gray-500">
                                        Tidak ada produk dengan stok menipis.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="px-5 py-4 border-b">
                    <h2 class="font-semibold text-gray-800">Mutasi Stok Terbaru</h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-4 py-3 text-left">Tanggal</th>
                                <th class="px-4 py-3 text-left">Produk</th>
                                <th class="px-4 py-3 text-left">Tipe</th>
                                <th class="px-4 py-3 text-right">Jumlah</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($mutasiStokTerbaru as $mutasi)
                                <tr class="border-t">
                                    <td class="px-4 py-3">
                                        {{ $mutasi->tanggal_mutasi->format('d/m/Y') }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $mutasi->produk->nama_produk ?? '-' }}
                                    </td>

                                    <td class="px-4 py-3">
                                        <span class="px-2 py-1 rounded text-xs
                                            @if ($mutasi->tipe_mutasi === 'masuk') bg-green-100 text-green-700
                                            @elseif ($mutasi->tipe_mutasi === 'keluar') bg-red-100 text-red-700
                                            @else bg-yellow-100 text-yellow-700
                                            @endif">
                                            {{ ucfirst($mutasi->tipe_mutasi) }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-3 text-right">
                                        {{ number_format($mutasi->jumlah, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-6 text-center text-gray-500">
                                        Data mutasi stok belum tersedia.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>