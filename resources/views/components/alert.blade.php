@props(['type' => 'success'])

@php
    $classes = [
        'success' => 'bg-green-100 border-green-400 text-green-700',
        'error' => 'bg-red-100 border-red-400 text-red-700',
        'warning' => 'bg-yellow-100 border-yellow-400 text-yellow-700',
    ][$type];
@endphp

<div class="border-l-4 p-4 mb-4 {{ $classes }}" role="alert">
    {{ $slot }}
</div>
