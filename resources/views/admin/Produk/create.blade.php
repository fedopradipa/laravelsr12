<x-layouts.app>
    <div class="p-6 space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Tambah Produk</h1>
            <p class="text-sm text-gray-500">Input data master produk baru.</p>
        </div>

        <form action="{{ route('admin.produk.store') }}"
              method="POST"
              class="bg-white p-6 rounded-lg shadow space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori Produk</label>
                    <select name="id_kategori_produk" class="w-full border rounded-lg px-3 py-2">
                        <option value="">Pilih Kategori</option>
                        @foreach ($kategoriProduk as $kategori)
                            <option value="{{ $kategori->id_kategori_produk }}"
                                @selected(old('id_kategori_produk') == $kategori->id_kategori_produk)>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_kategori_produk')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kode Produk</label>
                    <input type="text"
                           name="kode_produk"
                           value="{{ old('kode_produk') }}"
                           class="w-full border rounded-lg px-3 py-2"
                           placeholder="Contoh: KD001">
                    @error('kode_produk')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Produk</label>
                    <input type="text"
                           name="nama_produk"
                           value="{{ old('nama_produk') }}"
                           class="w-full border rounded-lg px-3 py-2"
                           placeholder="Masukkan nama produk">
                    @error('nama_produk')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Satuan</label>
                    <input type="text"
                           name="satuan"
                           value="{{ old('satuan', 'pcs') }}"
                           class="w-full border rounded-lg px-3 py-2"
                           placeholder="pcs / botol / box">
                    @error('satuan')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Stok Awal</label>
                    <input type="number"
                           name="stok_awal"
                           value="{{ old('stok_awal', 0) }}"
                           min="0"
                           class="w-full border rounded-lg px-3 py-2">
                    @error('stok_awal')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga Beli</label>
                    <input type="number"
                           name="harga_beli"
                           value="{{ old('harga_beli', 0) }}"
                           min="0"
                           class="w-full border rounded-lg px-3 py-2">
                    @error('harga_beli')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga Jual</label>
                    <input type="number"
                           name="harga"
                           value="{{ old('harga', 0) }}"
                           min="0"
                           class="w-full border rounded-lg px-3 py-2">
                    @error('harga')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex justify-end gap-2 border-t pt-4">
                <a href="{{ route('admin.produk.index') }}"
                   class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">
                    Batal
                </a>

                <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>