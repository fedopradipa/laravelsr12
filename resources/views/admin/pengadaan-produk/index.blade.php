<x-layouts.app>
    <div class="p-6 space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Pengadaan Produk</h1>
                <p class="text-sm text-gray-500">Kelola barang masuk dari pusat.</p>
            </div>

            <a href="{{ route('admin.pengadaan-produk.create') }}"
               class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Tambah Pengadaan
            </a>
        </div>

        @if (session('success'))
            <div class="p-4 bg-green-100 text-green-700 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-left">No</th>
                        <th class="px-4 py-3 text-left">No Pengadaan</th>
                        <th class="px-4 py-3 text-left">Tanggal</th>
                        <th class="px-4 py-3 text-right">Total</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengadaanProduk as $index => $item)
                        <tr class="border-t">
                            <td class="px-4 py-3">{{ $pengadaanProduk->firstItem() + $index }}</td>
                            <td class="px-4 py-3 font-medium">{{ $item->no_pengadaan }}</td>
                            <td class="px-4 py-3">{{ $item->tanggal_pengadaan->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-right">Rp {{ number_format($item->total_pengadaan, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-center">
                                <a href="{{ route('admin.pengadaan-produk.show', $item->id_pengadaan_produk) }}"
                                   class="text-blue-600 hover:underline">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                                Data pengadaan belum tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $pengadaanProduk->links() }}
    </div>
</x-layouts.app>