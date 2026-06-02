<x-layouts.app title="Buat Peramalan DES" role="admin">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            Buat Peramalan DES
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Pilih cluster hasil K-Means, kemudian pilih produk yang ingin diramalkan.
        </p>
    </div>

    @if ($errors->any())
        <div class="mb-4 rounded bg-red-100 px-4 py-3 text-sm text-red-700">
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="rounded bg-white p-6 shadow">
        <form action="{{ route('owner.des.store') }}" method="POST" class="space-y-4">
            @csrf

            <x-forms.select label="Hasil K-Means" name="id_hasil_kmeans">
                <option value="">-- Pilih Hasil K-Means --</option>

                @foreach ($hasilKmeansList as $hasil)
                    <option
                        value="{{ $hasil->id_hasil_kmeans }}"
                        @selected(old('id_hasil_kmeans') == $hasil->id_hasil_kmeans)
                    >
                        #{{ $hasil->id_hasil_kmeans }}
                        -
                        {{ \Carbon\Carbon::parse($hasil->periode_awal)->format('d-m-Y') }}
                        s/d
                        {{ \Carbon\Carbon::parse($hasil->periode_akhir)->format('d-m-Y') }}
                        -
                        K={{ $hasil->k_terbaik }}
                    </option>
                @endforeach
            </x-forms.select>

            <x-forms.select label="Cluster" name="cluster_dipilih">
                <option value="">-- Pilih Cluster --</option>
            </x-forms.select>

            <x-forms.select label="Produk" name="id_produk">
                <option value="">-- Pilih Produk --</option>
            </x-forms.select>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <x-forms.input
                    label="Periode Awal DES"
                    name="periode_awal_des"
                    type="date"
                    :value="old('periode_awal_des')"
                />

                <x-forms.input
                    label="Periode Akhir DES"
                    name="periode_akhir_des"
                    type="date"
                    :value="old('periode_akhir_des')"
                />
            </div>

            <x-forms.input
                label="Jumlah Periode Prediksi"
                name="jumlah_periode_prediksi"
                type="number"
                :value="old('jumlah_periode_prediksi', 1)"
                min="1"
                max="3"
            />

            <div class="rounded bg-blue-50 px-4 py-3 text-sm text-blue-700">
                Sistem akan mencari alpha terbaik secara otomatis dari 0,01 sampai 0,99 berdasarkan MAPE historis terkecil.
            </div>

            <div class="flex justify-end gap-2">
                <a
                    href="{{ route('owner.des.index') }}"
                    class="rounded bg-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-300"
                >
                    Batal
                </a>

                <x-ui.button>
                    Proses Peramalan
                </x-ui.button>
            </div>
        </form>
    </div>

    <script>
        const clusterOptionsByHasil = @json($clusterOptionsByHasil);
        const productOptionsByHasilCluster = @json($productOptionsByHasilCluster);

        const hasilSelect = document.getElementById('id_hasil_kmeans');
        const clusterSelect = document.getElementById('cluster_dipilih');
        const produkSelect = document.getElementById('id_produk');

        const oldCluster = "{{ old('cluster_dipilih') }}";
        const oldProduk = "{{ old('id_produk') }}";

        function renderClusterOptions() {
            const hasilId = hasilSelect.value;
            const clusters = clusterOptionsByHasil[hasilId] || [];

            clusterSelect.innerHTML = '<option value="">-- Pilih Cluster --</option>';
            produkSelect.innerHTML = '<option value="">-- Pilih Produk --</option>';

            clusters.forEach((item) => {
                const option = document.createElement('option');

                option.value = item.cluster;
                option.textContent = `C${item.cluster} - ${item.label} (${item.jumlah_produk} produk)`;

                if (oldCluster && oldCluster == item.cluster) {
                    option.selected = true;
                }

                clusterSelect.appendChild(option);
            });

            renderProductOptions();
        }

        function renderProductOptions() {
            const hasilId = hasilSelect.value;
            const cluster = clusterSelect.value;

            const products =
                productOptionsByHasilCluster[hasilId] &&
                productOptionsByHasilCluster[hasilId][cluster]
                    ? productOptionsByHasilCluster[hasilId][cluster]
                    : [];

            produkSelect.innerHTML = '<option value="">-- Pilih Produk --</option>';

            products.forEach((item) => {
                const option = document.createElement('option');

                option.value = item.id_produk;
                option.textContent = `${item.kode_produk} - ${item.nama_produk} (${item.kategori})`;

                if (oldProduk && oldProduk == item.id_produk) {
                    option.selected = true;
                }

                produkSelect.appendChild(option);
            });
        }

        hasilSelect.addEventListener('change', renderClusterOptions);
        clusterSelect.addEventListener('change', renderProductOptions);

        renderClusterOptions();
    </script>
</x-layouts.app>