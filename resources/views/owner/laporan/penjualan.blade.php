<x-layouts.app>
    <div class="p-6 space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Laporan Penjualan</h1>
            <p class="text-sm text-gray-500">Rekap data penjualan produk untuk kebutuhan analisis.</p>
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
                        <th class="px-4 py-3 text-left">Periode</th>
                        <th class="px-4 py-3 text-left">Kode</th>
                        <th class="px-4 py-3 text-left">Nama Produk</th>
                        <th class="px-4 py-3 text-right">Jumlah Terjual</th>
                        <th class="px-4 py-3 text-right">Harga Satuan</th>
                        <th class="px-4 py-3 text-right">Subtotal</th>
                        <th class="px-4 py-3 text-left">Sumber</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($penjualan as $index => $item)
                        <tr class="border-t">
                            <td class="px-4 py-3">
                                {{ $penjualan->firstItem() + $index }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $item->tanggal->format('m/Y') }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $item->produk->kode_produk ?? '-' }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $item->produk->nama_produk ?? '-' }}
                            </td>

                            <td class="px-4 py-3 text-right">
                                {{ number_format($item->jumlah_terjual, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-3 text-right">
                                Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-3 text-right">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-3">
                                {{ str_replace('_', ' ', ucfirst($item->sumber_data ?? 'historis')) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-6 text-center text-gray-500">
                                Data laporan penjualan belum tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $penjualan->links() }}
    </div>
</x-layouts.app>