@props(['messages'])

@if ($messages)
    <div class="mt-1 text-sm text-red-600">
        @foreach ((array) $messages as $message)
            <p>{{ $message }}</p>
        @endforeach
    </div>
@endif