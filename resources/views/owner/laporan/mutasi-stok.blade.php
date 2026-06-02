<x-layouts.app>
    <div class="p-6 space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Histori Stok</h1>
            <p class="text-sm text-gray-500">Riwayat perubahan stok masuk dan keluar.</p>
        </div>

        <form method="GET" class="bg-white p-4 rounded-lg shadow grid grid-cols-1 md:grid-cols-5 gap-4">
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari produk..."
                   class="border rounded-lg px-3 py-2">

            <select name="tipe_mutasi" class="border rounded-lg px-3 py-2">
                <option value="">Semua Mutasi</option>
                <option value="masuk" @selected(request('tipe_mutasi') === 'masuk')>Masuk</option>
                <option value="keluar" @selected(request('tipe_mutasi') === 'keluar')>Keluar</option>
                <option value="penyesuaian" @selected(request('tipe_mutasi') === 'penyesuaian')>Penyesuaian</option>
            </select>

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
                        <th class="px-4 py-3 text-left">Tanggal</th>
                        <th class="px-4 py-3 text-left">Kode</th>
                        <th class="px-4 py-3 text-left">Nama Produk</th>
                        <th class="px-4 py-3 text-left">Tipe</th>
                        <th class="px-4 py-3 text-right">Jumlah</th>
                        <th class="px-4 py-3 text-right">Stok Sebelum</th>
                        <th class="px-4 py-3 text-right">Stok Sesudah</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($stokMutasi as $index => $item)
                        <tr class="border-t">
                            <td class="px-4 py-3">
                                {{ $stokMutasi->firstItem() + $index }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $item->tanggal_mutasi->format('d/m/Y') }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $item->produk->kode_produk ?? '-' }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $item->produk->nama_produk ?? '-' }}
                            </td>

                            <td class="px-4 py-3">
                                <span class="px-2 py-1 rounded text-xs
                                    @if ($item->tipe_mutasi === 'masuk') bg-green-100 text-green-700
                                    @elseif ($item->tipe_mutasi === 'keluar') bg-red-100 text-red-700
                                    @else bg-yellow-100 text-yellow-700
                                    @endif">
                                    {{ ucfirst($item->tipe_mutasi) }}
                                </span>
                            </td>

                            <td class="px-4 py-3 text-right">
                                {{ number_format($item->jumlah, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-3 text-right">
                                {{ number_format($item->stok_sebelum, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-3 text-right font-semibold">
                                {{ number_format($item->stok_sesudah, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-6 text-center text-gray-500">
                                Data histori stok belum tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $stokMutasi->links() }}
    </div>
</x-layouts.app>