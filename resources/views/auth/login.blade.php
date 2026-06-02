<x-layouts.auth title="Login">
    <div class="w-full max-w-md rounded-lg bg-white p-8 shadow">
        <div class="mb-6 text-center">
            <h1 class="text-2xl font-bold text-gray-800">
                Login Sistem SR12
            </h1>

            <p class="mt-2 text-sm text-gray-500">
                Sistem Segmentasi dan Peramalan Penjualan Produk
            </p>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded bg-green-100 px-4 py-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('login.store') }}" method="POST" class="space-y-4">
            @csrf

            <x-forms.input
                label="Email"
                name="email"
                type="email"
                :value="old('email')"
                placeholder="Masukkan email"
                autofocus
            />

            <x-forms.input
                label="Password"
                name="password"
                type="password"
                placeholder="Masukkan password"
            />

            <div>
                <label class="flex items-center gap-2 text-sm text-gray-600">
                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                        class="rounded border-gray-300"
                    >

                    Ingat saya
                </label>
            </div>

            <x-ui.button full>
                Login
            </x-ui.button>
        </form>
    </div>
</x-layouts.auth>