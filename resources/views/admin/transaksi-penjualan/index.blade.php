<x-layouts.app>
    <div class="p-6 space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Transaksi Penjualan</h1>
                <p class="text-sm text-gray-500">Kelola transaksi penjualan produk.</p>
            </div>

            <a href="{{ route('admin.transaksi-penjualan.create') }}"
               class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Tambah Transaksi
            </a>
        </div>

        @if (session('success'))
            <div class="p-4 bg-green-100 text-green-700 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <form method="GET" class="bg-white p-4 rounded-lg shadow grid grid-cols-1 md:grid-cols-4 gap-4">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari no transaksi..."
                   class="border rounded-lg px-3 py-2">

            <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}"
                   class="border rounded-lg px-3 py-2">

            <input type="date" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}"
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
                        <th class="px-4 py-3 text-left">No Transaksi</th>
                        <th class="px-4 py-3 text-left">Tanggal</th>
                        <th class="px-4 py-3 text-right">Total</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transaksiPenjualan as $index => $item)
                        <tr class="border-t">
                            <td class="px-4 py-3">
                                {{ $transaksiPenjualan->firstItem() + $index }}
                            </td>
                            <td class="px-4 py-3 font-medium">
                                {{ $item->no_transaksi }}
                            </td>
                            <td class="px-4 py-3">
                                {{ $item->tanggal_transaksi->format('d/m/Y') }}
                            </td>
                            <td class="px-4 py-3 text-right">
                                Rp {{ number_format($item->total_transaksi, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                <a href="{{ route('admin.transaksi-penjualan.show', $item->id_transaksi_penjualan) }}"
                                   class="text-blue-600 hover:underline">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                                Data transaksi penjualan belum tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $transaksiPenjualan->links() }}
    </div>
</x-layouts.app>