<!-- CART DRAWER OVERLAY & PANEL -->
<div class="cart-drawer-overlay" id="cartOverlay"></div>
<div class="cart-drawer" id="cartDrawer">
    <div class="cart-header">
        <h4 class="cart-title">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:22px;height:22px;"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" /></svg>
            Shopping Cart
        </h4>
        <x-button variant="close-drawer" id="closeCart">&times;</x-button>
    </div>
    <div class="cart-items" id="cartItems">
        <!-- Rendered dynamically -->
    </div>
    <div class="cart-footer">
        <div class="cart-summary-row">
            <span>Subtotal</span>
            <span class="cart-subtotal" id="cartSubtotal">$0.00</span>
        </div>
        <x-button variant="checkout" onClick="alert('Proceeding to simulated checkout payment window!')">Proceed to Checkout</x-button>
    </div>
</div>
