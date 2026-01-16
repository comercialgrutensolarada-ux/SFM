@props(['variant' => 'primary', 'size' => 'md'])

@php
$variants = [
    'primary' => 'btn-primary',
    'secondary' => 'btn-secondary',
    'outline' => 'btn-outline',
];

$sizes = [
    'sm' => 'px-4 py-2 text-sm',
    'md' => 'px-6 py-3 text-base',
    'lg' => 'px-8 py-4 text-lg',
];
@endphp

<button {{ $attributes->class(['btn', $variants[$variant], $sizes[$size]]) }}>
    {{ $slot }}
</button>
