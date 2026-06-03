@props([
    'type' => 'discount',
    'value' => null,
    'class' => ''
])

@php
    $classes = match($type) {
        'discount' => 'discount-badge',
        'count' => 'badge',
        default => 'discount-badge'
    };

    if ($class) {
        $classes .= ' ' . $class;
    }
@endphp

<span class="{{ $classes }}" {{ $attributes->whereDoesntStartWith('class') }}>
    {{ $value ?? $slot }}
</span>
