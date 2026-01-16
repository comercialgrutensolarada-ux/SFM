@props(['hoverable' => true])

<div {{ $attributes->class(['card', $hoverable ? 'hover:shadow-lg' : '']) }}>
    {{ $slot }}
</div>