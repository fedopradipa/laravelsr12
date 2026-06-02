@props([
    'title' => 'Dashboard',
    'role' => 'admin',
])

<header class="flex items-center justify-between bg-white px-6 py-4 shadow">
    <div>
        <h2 class="text-lg font-semibold text-gray-800">
            {{ $title }}
        </h2>
    </div>

    <div class="flex items-center gap-4">
        <span class="text-sm text-gray-600">
            {{ auth()->user()->name }}
        </span>

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <x-ui.button variant="danger">
                Logout
            </x-ui.button>
        </form>
    </div>
</header>