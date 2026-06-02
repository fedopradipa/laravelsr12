<x-layouts.app title="Penjualan" role="admin">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Penjualan
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Kelola data penjualan harian produk SR12.
            </p>
        </div>

        <a
            href="{{ route('admin.penjualan.create') }}"
            class="rounded bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700"
        >
            Tambah Penjualan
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
                    <th class="border-b px-4 py-3">Kode Produk</th>
                    <th class="border-b px-4 py-3">Nama Produk</th>
                    <th class="border-b px-4 py-3">Kategori</th>
                    <th class="border-b px-4 py-3">Jumlah</th>
                    <th class="border-b px-4 py-3">Harga Satuan</th>
                    <th class="border-b px-4 py-3">Subtotal</th>
                    <th class="border-b px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($penjualan as $item)
                    <tr class="hover:bg-gray-50">
                        <td class="border-b px-4 py-3">
                            {{ $loop->iteration + ($penjualan->currentPage() - 1) * $penjualan->perPage() }}
                        </td>

                        <td class="border-b px-4 py-3 text-gray-700">
                            {{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}
                        </td>

                        <td class="border-b px-4 py-3 font-medium text-gray-800">
                            {{ $item->produk->kode_produk ?? '-' }}
                        </td>

                        <td class="border-b px-4 py-3 text-gray-700">
                            {{ $item->produk->nama_produk ?? '-' }}
                        </td>

                        <td class="border-b px-4 py-3 text-gray-600">
                            {{ $item->produk->kategori->nama_kategori ?? '-' }}
                        </td>

                        <td class="border-b px-4 py-3 text-gray-700">
                            {{ $item->jumlah_terjual }}
                        </td>

                        <td class="border-b px-4 py-3 text-gray-700">
                            Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}
                        </td>

                        <td class="border-b px-4 py-3 font-medium text-gray-800">
                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                        </td>

                        <td class="border-b px-4 py-3">
                            <div class="flex justify-end gap-2">
                                <a
                                    href="{{ route('admin.penjualan.edit', $item) }}"
                                    class="rounded bg-yellow-500 px-3 py-1 text-xs font-semibold text-white hover:bg-yellow-600"
                                >
                                    Edit
                                </a>

                                <form
                                    action="{{ route('admin.penjualan.destroy', $item) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus data penjualan ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="rounded bg-red-600 px-3 py-1 text-xs font-semibold text-white hover:bg-red-700"
                                    >
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="px-4 py-6 text-center text-gray-500">
                            Belum ada data penjualan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-4">
            {{ $penjualan->links() }}
        </div>
    </div>
</x-layouts.app>