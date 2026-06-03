<!-- TOP BAR -->
<div class="top-bar">
    <div class="container top-bar-content">
        <div class="top-links">
            <a href="#">Sell on ApexCart</a>
            <a href="#">Help & Support</a>
            <a href="#">Track My Order</a>
            <a href="#">Customer Care</a>
        </div>
        <div class="top-links">
            <a href="#" style="color: var(--primary);">Save More on App</a>
            <a href="#">English (US)</a>
        </div>
    </div>
</div>

<!-- MAIN HEADER -->
<header class="main-header" id="mainHeader">
    <div class="container header-content">
        <!-- Logo -->
        <a href="#" class="logo">
            ApexCart
            <span class="logo-dot"></span>
        </a>

        <!-- Search wrapper -->
        <div class="search-wrapper">
            <div class="search-form">
                <input type="text" id="searchInput" class="search-input" placeholder="Search in ApexCart..." autocomplete="off">
                <x-button variant="search" type="submit">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width: 18px; height: 18px;">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.637 10.637z" />
                    </svg>
                    Search
                </x-button>
            </div>
            <!-- Suggestions -->
            <div class="search-suggestions" id="searchSuggestions">
                <!-- Loaded dynamically via JavaScript -->
            </div>
        </div>

        <!-- Header Actions -->
        <div class="header-actions">
            <a href="#" class="action-btn">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                </svg>
                Account
            </a>
            <a href="#" class="action-btn">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                </svg>
                Wishlist
            </a>
            <button class="action-btn" id="cartToggle">
                <x-badge type="count" id="cartCount" style="display: none;" value="0" />
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                </svg>
                My Cart
            </button>
        </div>
    </div>
</header>
