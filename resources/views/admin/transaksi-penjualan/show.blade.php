<x-layouts.app>
    <div class="p-6 space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Detail Transaksi Penjualan</h1>
                <p class="text-sm text-gray-500">{{ $transaksiPenjualan->no_transaksi }}</p>
            </div>

            <a href="{{ route('admin.transaksi-penjualan.index') }}"
               class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">
                Kembali
            </a>
        </div>

        <div class="bg-white p-6 rounded-lg shadow grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <p class="text-sm text-gray-500">No Transaksi</p>
                <p class="font-semibold">{{ $transaksiPenjualan->no_transaksi }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Tanggal</p>
                <p class="font-semibold">{{ $transaksiPenjualan->tanggal_transaksi->format('d/m/Y') }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Total</p>
                <p class="font-semibold">Rp {{ number_format($transaksiPenjualan->total_transaksi, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-left">No</th>
                        <th class="px-4 py-3 text-left">Kode</th>
                        <th class="px-4 py-3 text-left">Nama Produk</th>
                        <th class="px-4 py-3 text-right">Jumlah</th>
                        <th class="px-4 py-3 text-right">Harga</th>
                        <th class="px-4 py-3 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transaksiPenjualan->detailTransaksiPenjualan as $index => $detail)
                        <tr class="border-t">
                            <td class="px-4 py-3">{{ $index + 1 }}</td>
                            <td class="px-4 py-3">{{ $detail->produk->kode_produk }}</td>
                            <td class="px-4 py-3">{{ $detail->produk->nama_produk }}</td>
                            <td class="px-4 py-3 text-right">{{ $detail->jumlah }}</td>
                            <td class="px-4 py-3 text-right">Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>