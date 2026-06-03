<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ApexCart | Premium E-Commerce Store</title>
    
    <!-- Meta tags for SEO -->
    <meta name="description" content="Discover top products, premium deals, and exclusive vouchers. Fast delivery, safe payments, and incredible discounts on electronics, fashion, and home goods.">
    <meta name="keywords" content="e-commerce, online store, shopping mall, flash sale, vouchers, apex cart">
    
    <!-- Style Sheets -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <!-- Header & Top Navigation -->
    <x-header />

    <!-- Hero Showcase (Sidebar, Slider, Promo Vouchers) -->
    <x-hero />

    <!-- Shopping Channels -->
    <x-channels />

    <!-- Flash Sales -->
    <x-flash-sale />

    <!-- Brand Showcase (Apex Mall) -->
    <x-brands />

    <!-- Categories Grid -->
    <x-categories />

    <!-- Just For You -->
    <x-just-for-you />

    <!-- Footer -->
    <x-footer />

    <!-- Cart Slide-out Drawer -->
    <x-cart-drawer />

    <!-- Quick View Details Modal -->
    <x-quick-view />

    <!-- Toast Alerts Container -->
    <div class="toast-container" id="toastContainer"></div>

    <!-- Client-side Logic Script -->
    <script src="{{ asset('js/main.js') }}"></script>
</body>
</html>
