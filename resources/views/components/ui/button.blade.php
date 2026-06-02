@props([
    'type' => 'submit',
    'variant' => 'primary',
    'full' => false,
])

@php
    $baseClass = 'rounded px-4 py-2 text-sm font-semibold transition';

    $variantClass = match ($variant) {
        'danger' => 'bg-red-600 text-white hover:bg-red-700',
        'secondary' => 'bg-gray-200 text-gray-700 hover:bg-gray-300',
        default => 'bg-blue-600 text-white hover:bg-blue-700',
    };

    $widthClass = $full ? 'w-full' : '';
@endphp

<button
    type="{{ $type }}"
    {{ $attributes->merge([
        'class' => "{$baseClass} {$variantClass} {$widthClass}"
    ]) }}
>
    {{ $slot }}
</button>