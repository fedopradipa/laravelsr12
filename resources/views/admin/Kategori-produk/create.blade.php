<x-layouts.app title="Tambah Kategori Produk" role="admin">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            Tambah Kategori Produk
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Tambahkan data kategori produk baru.
        </p>
    </div>

    <div class="rounded bg-white p-6 shadow">
        <form action="{{ route('admin.kategori-produk.store') }}" method="POST" class="space-y-4">
            @csrf

            <x-forms.input
                label="Nama Kategori"
                name="nama_kategori"
                :value="old('nama_kategori')"
                placeholder="Contoh: Acne Series"
                autofocus
            />

            <div class="flex justify-end gap-2">
                <a
                    href="{{ route('admin.kategori-produk.index') }}"
                    class="rounded bg-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-300"
                >
                    Batal
                </a>

                <x-ui.button>
                    Simpan
                </x-ui.button>
            </div>
        </form>
    </div>
</x-layouts.app>