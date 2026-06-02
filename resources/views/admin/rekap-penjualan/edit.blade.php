<x-layouts.app title="Edit Penjualan" role="admin">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            Edit Penjualan
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Perbarui data penjualan harian produk.
        </p>
    </div>

    <div class="rounded bg-white p-6 shadow">
        <form action="{{ route('admin.penjualan.update', $penjualan) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <x-forms.select label="Produk" name="id_produk">
                <option value="">-- Pilih Produk --</option>

                @foreach ($produk as $item)
                    <option
                        value="{{ $item->id_produk }}"
                        data-harga="{{ $item->harga }}"
                        @selected(old('id_produk', $penjualan->id_produk) == $item->id_produk)
                    >
                        {{ $item->kode_produk }} - {{ $item->nama_produk }}
                    </option>
                @endforeach
            </x-forms.select>

            <x-forms.input
                label="Tanggal"
                name="tanggal"
                type="date"
                :value="old('tanggal', $penjualan->tanggal)"
            />

            <x-forms.input
                label="Jumlah Terjual"
                name="jumlah_terjual"
                type="number"
                :value="old('jumlah_terjual', $penjualan->jumlah_terjual)"
                placeholder="Contoh: 5"
                min="1"
            />

            <div>
                <label for="harga_satuan_display" class="mb-1 block text-sm font-medium text-gray-700">
                    Harga Satuan
                </label>

                <input
                    type="text"
                    id="harga_satuan_display"
                    class="w-full rounded border border-gray-300 bg-gray-100 px-3 py-2 text-sm text-gray-700"
                    placeholder="Harga otomatis dari produk"
                    readonly
                >
            </div>

            <div>
                <label for="subtotal_display" class="mb-1 block text-sm font-medium text-gray-700">
                    Subtotal
                </label>

                <input
                    type="text"
                    id="subtotal_display"
                    class="w-full rounded border border-gray-300 bg-gray-100 px-3 py-2 text-sm text-gray-700"
                    placeholder="Subtotal otomatis"
                    readonly
                >
            </div>

            <div class="rounded bg-blue-50 px-4 py-3 text-sm text-blue-700">
                Harga satuan akan diambil dari harga produk yang dipilih. Subtotal akan dihitung ulang otomatis oleh sistem.
            </div>

            <div class="flex justify-end gap-2">
                <a
                    href="{{ route('admin.penjualan.index') }}"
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

    <script>
        const produkSelect = document.getElementById('id_produk');
        const jumlahInput = document.getElementById('jumlah_terjual');
        const hargaDisplay = document.getElementById('harga_satuan_display');
        const subtotalDisplay = document.getElementById('subtotal_display');

        function formatRupiah(angka) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0
            }).format(angka);
        }

        function hitungSubtotal() {
            const selectedOption = produkSelect.options[produkSelect.selectedIndex];
            const harga = parseFloat(selectedOption.getAttribute('data-harga')) || 0;
            const jumlah = parseInt(jumlahInput.value) || 0;
            const subtotal = harga * jumlah;

            hargaDisplay.value = harga > 0 ? formatRupiah(harga) : '';
            subtotalDisplay.value = subtotal > 0 ? formatRupiah(subtotal) : '';
        }

        produkSelect.addEventListener('change', hitungSubtotal);
        jumlahInput.addEventListener('input', hitungSubtotal);

        hitungSubtotal();
    </script>
</x-layouts.app>