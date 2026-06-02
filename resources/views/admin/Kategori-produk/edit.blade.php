<x-layouts.app title="Edit Kategori Produk" role="admin">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            Edit Kategori Produk
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Perbarui data kategori produk.
        </p>
    </div>

    <div class="rounded bg-white p-6 shadow">
        <form action="{{ route('admin.kategori-produk.update', $kategoriProduk) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <x-forms.input
                label="Nama Kategori"
                name="nama_kategori"
                :value="old('nama_kategori', $kategoriProduk->nama_kategori)"
                placeholder="Contoh: Acne Series"
                autofocus
            />


            <div>
                <label for="status" class="mb-1 block text-sm font-medium text-gray-700">
                    Status
                </label>

                <select
                    name="status"
                    id="status"
                    class="w-full rounded border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                >
                    <option value="aktif" @selected(old('status', $kategoriProduk->status) === 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected(old('status', $kategoriProduk->status) === 'nonaktif')>Nonaktif</option>
                </select>

                <x-forms.input-error :messages="$errors->get('status')" />
            </div>

            <div class="flex justify-end gap-2">
                <a
                    href="{{ route('admin.kategori-produk.index') }}"
                    class="rounded bg-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-300"
                >
                    Batal
                </a>

                <x-ui.button>
                    Simpan Perubahan
                </x-ui.button>
            </div>
        </form>
    </div>
</x-layouts.app>