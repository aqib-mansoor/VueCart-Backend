@props([
    'variant' => 'primary',
    'type' => 'button',
    'class' => '',
    'onClick' => null
])

@php
    $classes = match($variant) {
        'primary' => 'carousel-btn',
        'quick' => 'hover-btn btn-quick',
        'add' => 'hover-btn btn-add',
        'checkout' => 'checkout-btn',
        'claim' => 'promo-btn claim-voucher-btn',
        'close' => 'close-modal',
        'close-drawer' => 'close-drawer',
        'search' => 'search-btn',
        'qty' => 'qty-btn',
        default => 'carousel-btn'
    };
    
    if ($class) {
        $classes .= ' ' . $class;
    }
@endphp

<button 
    type="{{ $type }}" 
    class="{{ $classes }}"
    @if($onClick) onclick="{!! $onClick !!}" @endif
    {{ $attributes->whereDoesntStartWith('class') }}
>
    {{ $slot }}
</button>
