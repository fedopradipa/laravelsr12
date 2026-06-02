<x-layouts.app>
    <div class="p-6 space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Laporan Stok</h1>
            <p class="text-sm text-gray-500">Rekap barang masuk, barang keluar, dan stok akhir produk.</p>
        </div>

        <form method="GET" class="bg-white p-4 rounded-lg shadow grid grid-cols-1 md:grid-cols-4 gap-4">
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari produk..."
                   class="border rounded-lg px-3 py-2">

            <input type="date"
                   name="tanggal_mulai"
                   value="{{ request('tanggal_mulai') }}"
                   class="border rounded-lg px-3 py-2">

            <input type="date"
                   name="tanggal_selesai"
                   value="{{ request('tanggal_selesai') }}"
                   class="border rounded-lg px-3 py-2">

            <button type="submit"
                    class="bg-gray-800 text-white rounded-lg px-4 py-2 hover:bg-gray-900">
                Filter
            </button>
        </form>

        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-4 py-3 text-left">No</th>
                        <th class="px-4 py-3 text-left">ID</th>
                        <th class="px-4 py-3 text-left">Kode</th>
                        <th class="px-4 py-3 text-left">Nama Produk</th>
                        <th class="px-4 py-3 text-left">Satuan</th>
                        <th class="px-4 py-3 text-right">Masuk</th>
                        <th class="px-4 py-3 text-right">Keluar</th>
                        <th class="px-4 py-3 text-right">Stok</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($produk as $index => $item)
                        <tr class="border-t">
                            <td class="px-4 py-3">
                                {{ $produk->firstItem() + $index }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $item->id_produk }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $item->kode_produk }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $item->nama_produk }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $item->satuan ?? 'pcs' }}
                            </td>

                            <td class="px-4 py-3 text-right">
                                {{ number_format($item->total_masuk ?? 0, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-3 text-right">
                                {{ number_format($item->total_keluar ?? 0, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-3 text-right font-semibold">
                                {{ number_format($item->stok ?? 0, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-6 text-center text-gray-500">
                                Data stok belum tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $produk->links() }}
    </div>
</x-layouts.app>