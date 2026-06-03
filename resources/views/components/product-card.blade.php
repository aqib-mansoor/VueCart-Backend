@props([
    'id',
    'name',
    'brand',
    'price',
    'oldPrice',
    'discount',
    'ratingCount',
    'image',
    'soldPercent' => null,
    'ratingStars' => '★★★★★'
])

<div class="product-card">
    <x-badge type="discount" :value="'-'.$discount.'%'" />
    <div class="prod-img-wrapper">
        <img src="{{ $image }}" alt="{{ $name }}" class="prod-img">
    </div>
    <div class="prod-info">
        <span class="prod-brand">{{ $brand }}</span>
        <h4 class="prod-name">{{ $name }}</h4>
        <div class="rating-wrap">
            <div class="stars">{{ $ratingStars }}</div>
            <span class="rating-cnt">({{ $ratingCount }})</span>
        </div>
        <div class="price-wrap">
            <div class="price-row">
                <span class="current-price">${{ number_format($price, 2) }}</span>
                <span class="old-price">${{ number_format($oldPrice, 2) }}</span>
            </div>
        </div>
        @if($soldPercent !== null)
        <div class="stock-wrap">
            <div class="stock-bar">
                <div class="stock-progress" style="width: {{ $soldPercent }}%"></div>
            </div>
            <span class="stock-txt">{{ $soldPercent }}% Sold</span>
        </div>
        @endif
    </div>
    <div class="card-hover-actions">
        <x-button variant="quick" :onClick="'openQuickView('.$id.')'">Quick View</x-button>
        <x-button variant="add" :onClick="'addToCart('.$id.')'">Add</x-button>
    </div>
</div>
