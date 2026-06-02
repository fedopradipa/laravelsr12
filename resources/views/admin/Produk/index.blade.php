<x-layouts.app>
    <div class="p-6 space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Data Produk</h1>
                <p class="text-sm text-gray-500">Kelola data master produk, harga, satuan, dan stok.</p>
            </div>

            <a href="{{ route('admin.produk.create') }}"
               class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Tambah Produk
            </a>
        </div>

        @if (session('success'))
            <div class="p-4 bg-green-100 text-green-700 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        <form method="GET" class="bg-white p-4 rounded-lg shadow grid grid-cols-1 md:grid-cols-4 gap-4">
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari kode / nama produk..."
                   class="border rounded-lg px-3 py-2">

            <select name="id_kategori_produk" class="border rounded-lg px-3 py-2">
                <option value="">Semua Kategori</option>
                @foreach ($kategoriProduk as $kategori)
                    <option value="{{ $kategori->id_kategori_produk }}"
                        @selected(request('id_kategori_produk') == $kategori->id_kategori_produk)>
                        {{ $kategori->nama_kategori }}
                    </option>
                @endforeach
            </select>

            <button type="submit"
                    class="bg-gray-800 text-white rounded-lg px-4 py-2 hover:bg-gray-900">
                Filter
            </button>

            <a href="{{ route('admin.produk.index') }}"
               class="text-center bg-gray-200 rounded-lg px-4 py-2 hover:bg-gray-300">
                Reset
            </a>
        </form>

        <div class="bg-white rounded-lg shadow overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-4 py-3 text-left">No</th>
                        <th class="px-4 py-3 text-left">Kode</th>
                        <th class="px-4 py-3 text-left">Nama Produk</th>
                        <th class="px-4 py-3 text-left">Kategori</th>
                        <th class="px-4 py-3 text-left">Satuan</th>
                        <th class="px-4 py-3 text-right">Harga Beli</th>
                        <th class="px-4 py-3 text-right">Harga Jual</th>
                        <th class="px-4 py-3 text-right">Stok Awal</th>
                        <th class="px-4 py-3 text-right">Stok</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($produk as $index => $item)
                        <tr class="border-t">
                            <td class="px-4 py-3">
                                {{ $produk->firstItem() + $index }}
                            </td>

                            <td class="px-4 py-3 font-medium">
                                {{ $item->kode_produk }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $item->nama_produk }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $item->kategoriProduk->nama_kategori ?? '-' }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $item->satuan ?? 'pcs' }}
                            </td>

                            <td class="px-4 py-3 text-right">
                                Rp {{ number_format($item->harga_beli ?? 0, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-3 text-right">
                                Rp {{ number_format($item->harga ?? 0, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-3 text-right">
                                {{ number_format($item->stok_awal ?? 0, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-3 text-right font-semibold">
                                {{ number_format($item->stok ?? 0, 0, ',', '.') }}
                            </td>

                            <td class="px-4 py-3">
                                <div class="flex items-center justify-center gap-3">
                                    <a href="{{ route('admin.produk.edit', $item->id_produk) }}"
                                       class="text-blue-600 hover:underline">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.produk.destroy', $item->id_produk) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="text-red-600 hover:underline">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="px-4 py-6 text-center text-gray-500">
                                Data produk belum tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $produk->links() }}
    </div>
</x-layouts.app>