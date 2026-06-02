@props([
    'title' => 'Dashboard',
    'role' => null,
])

@php
    if (request()->is('owner*')) {
        $role = 'owner';
    } elseif (request()->is('admin*')) {
        $role = 'admin';
    } else {
        $role = $role ?? auth()->user()?->role ?? 'admin';
    }

    $role = strtolower($role);
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <x-partials.sidebar :role="$role" />

        <div class="flex flex-1 flex-col">
            <x-partials.navbar :title="$title" :role="$role" />

            <main class="p-6">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>