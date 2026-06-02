<x-layouts.app>
    <div class="p-6 space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Detail Pengadaan Produk</h1>
                <p class="text-sm text-gray-500">{{ $pengadaanProduk->no_pengadaan }}</p>
            </div>

            <a href="{{ route('admin.pengadaan-produk.index') }}"
               class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">
                Kembali
            </a>
        </div>

        <div class="bg-white p-6 rounded-lg shadow grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <p class="text-sm text-gray-500">No Pengadaan</p>
                <p class="font-semibold">{{ $pengadaanProduk->no_pengadaan }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Tanggal</p>
                <p class="font-semibold">
                    {{ $pengadaanProduk->tanggal_pengadaan->format('d/m/Y') }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Total Pengadaan</p>
                <p class="font-semibold">
                    Rp {{ number_format($pengadaanProduk->total_pengadaan, 0, ',', '.') }}
                </p>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-left">No</th>
                        <th class="px-4 py-3 text-left">Kode</th>
                        <th class="px-4 py-3 text-left">Nama Produk</th>
                        <th class="px-4 py-3 text-right">Jumlah Masuk</th>
                        <th class="px-4 py-3 text-right">Harga Beli</th>
                        <th class="px-4 py-3 text-right">Subtotal</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pengadaanProduk->detailPengadaanProduk as $index => $detail)
                        <tr class="border-t">
                            <td class="px-4 py-3">
                                {{ $index + 1 }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $detail->produk->kode_produk }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $detail->produk->nama_produk }}
                            </td>

                            <td class="px-4 py-3 text-right">
                                {{ number_format($detail->jumlah, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-3 text-right">
                                Rp {{ number_format($detail->harga_beli, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-3 text-right">
                                Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                Detail pengadaan belum tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                <tfoot class="bg-gray-50 border-t">
                    <tr>
                        <th colspan="5" class="px-4 py-3 text-right">
                            Total
                        </th>
                        <th class="px-4 py-3 text-right">
                            Rp {{ number_format($pengadaanProduk->total_pengadaan, 0, ',', '.') }}
                        </th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</x-layouts.app>