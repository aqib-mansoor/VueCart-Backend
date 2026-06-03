// Product database for local simulation
const products = [
    {
        id: 1,
        name: "Zenith Pro Wireless Noise Cancelling Headphones",
        brand: "Zenith",
        price: 189,
        oldPrice: 299,
        discount: 36,
        rating: 4.8,
        ratingCount: 124,
        image: "https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=600&q=80",
        images: [
            "https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=600&q=80",
            "https://images.unsplash.com/photo-1484704849700-f032a568e944?auto=format&fit=crop&w=600&q=80",
            "https://images.unsplash.com/photo-1583394838336-acd977736f90?auto=format&fit=crop&w=600&q=80"
        ],
        desc: "Experience pure audio bliss with zenith active noise cancelling wireless headphones. Featuring custom 40mm dynamic drivers, ultra-soft protein leather earcups, and up to 45 hours of playtime.",
        category: "Electronics",
        sold: 84
    },
    {
        id: 2,
        name: "Chronograph Classic Leather Strap Quartz Watch",
        brand: "Chronos",
        price: 120,
        oldPrice: 199,
        discount: 40,
        rating: 4.6,
        ratingCount: 88,
        image: "https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=600&q=80",
        images: [
            "https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=600&q=80",
            "https://images.unsplash.com/photo-1542496658-e33a6d0d50f6?auto=format&fit=crop&w=600&q=80"
        ],
        desc: "A timeless masterpiece designed for the modern gentleman. This chronograph watch features a genuine leather strap, scratch-resistant mineral glass, and water resistance up to 50 meters.",
        category: "Watches",
        sold: 62
    },
    {
        id: 3,
        name: "Ultra-Light Ergonomic Wireless Gaming Mouse",
        brand: "Apex",
        price: 45,
        oldPrice: 75,
        discount: 40,
        rating: 4.9,
        ratingCount: 312,
        image: "https://images.unsplash.com/photo-1615663245857-ac93bb7c39e7?auto=format&fit=crop&w=600&q=80",
        images: [
            "https://images.unsplash.com/photo-1615663245857-ac93bb7c39e7?auto=format&fit=crop&w=600&q=80",
            "https://images.unsplash.com/photo-1527689368864-3a821dbccc34?auto=format&fit=crop&w=600&q=80"
        ],
        desc: "Dominate the competition with an ultra-lightweight gaming mouse. Weighing only 58 grams, equipped with a state-of-the-art optical sensor, and custom tracking speeds up to 26,000 DPI.",
        category: "Electronics",
        sold: 95
    },
    {
        id: 4,
        name: "Organic Lavender Calm Aromatherapy Candle",
        brand: "Luminary",
        price: 18,
        oldPrice: 30,
        discount: 40,
        rating: 4.5,
        ratingCount: 42,
        image: "https://images.unsplash.com/photo-1603006905003-be475563bc59?auto=format&fit=crop&w=600&q=80",
        images: [
            "https://images.unsplash.com/photo-1603006905003-be475563bc59?auto=format&fit=crop&w=600&q=80",
            "https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?auto=format&fit=crop&w=600&q=80"
        ],
        desc: "Indulge in a tranquil sensory journey. Infused with pure French lavender essential oils, our hand-poured soy wax candles burn cleanly for over 50 hours, setting a perfect spa atmosphere.",
        category: "Home Decor",
        sold: 30
    },
    {
        id: 5,
        name: "ActiveFit Smart Tracker & Fitness Band v2",
        brand: "ActiveFit",
        price: 59,
        oldPrice: 99,
        discount: 40,
        rating: 4.7,
        ratingCount: 205,
        image: "https://images.unsplash.com/photo-1575311373937-040b8e1fd5b6?auto=format&fit=crop&w=600&q=80",
        images: [
            "https://images.unsplash.com/photo-1575311373937-040b8e1fd5b6?auto=format&fit=crop&w=600&q=80",
            "https://images.unsplash.com/photo-1508685096489-7aacd43bd3b1?auto=format&fit=crop&w=600&q=80"
        ],
        desc: "Your ideal daily health companion. Tracks steps, active minutes, 24/7 heart rate, sleep cycles, and blood oxygen levels. Features a vibrant AMOLED display and a 14-day battery life.",
        category: "Electronics",
        sold: 72
    },
    {
        id: 6,
        name: "Handcrafted Minimalist RFID Slim Wallet",
        brand: "Vanguard",
        price: 35,
        oldPrice: 60,
        discount: 41,
        rating: 4.7,
        ratingCount: 153,
        image: "https://images.unsplash.com/photo-1627123424574-724758594e93?auto=format&fit=crop&w=600&q=80",
        images: [
            "https://images.unsplash.com/photo-1627123424574-724758594e93?auto=format&fit=crop&w=600&q=80"
        ],
        desc: "Engineered for security and minimalism. This full-grain leather wallet holds up to 12 cards and cash, while incorporating absolute RFID blocking technology to safeguard your details.",
        category: "Fashion",
        sold: 45
    },
    {
        id: 7,
        name: "Vortex High-Velocity Smart Blender Pro",
        brand: "Vortex",
        price: 149,
        oldPrice: 249,
        discount: 40,
        rating: 4.8,
        ratingCount: 96,
        image: "https://images.unsplash.com/photo-1578643463396-0997cb5328c1?auto=format&fit=crop&w=600&q=80",
        images: [
            "https://images.unsplash.com/photo-1578643463396-0997cb5328c1?auto=format&fit=crop&w=600&q=80"
        ],
        desc: "Transform whole ingredients into smoothies, nut butters, and warm soups in seconds. Fitted with a 1500W motor and custom hardened steel blades that run cleanly at any preset speeds.",
        category: "Home Appliances",
        sold: 28
    },
    {
        id: 8,
        name: "HyperGrip Ergonomic Home Gym Dumbbell Set",
        brand: "IronGrid",
        price: 85,
        oldPrice: 150,
        discount: 43,
        rating: 4.4,
        ratingCount: 71,
        image: "https://images.unsplash.com/photo-1638536532686-d610adfc8e5c?auto=format&fit=crop&w=600&q=80",
        images: [
            "https://images.unsplash.com/photo-1638536532686-d610adfc8e5c?auto=format&fit=crop&w=600&q=80"
        ],
        desc: "An all-in-one dumbbell set offering instant adjustable weight plates. Premium textured handles prevent slippage during intensive workouts, making home gyms safer and compact.",
        category: "Sports",
        sold: 50
    }
];

// State Management
let cart = JSON.parse(localStorage.getItem('ecommerce_cart')) || [];
let activeSlide = 0;

// DOM Elements
document.addEventListener('DOMContentLoaded', () => {
    initCarousel();
    initFlashSaleTimer();
    initHeaderScroll();
    initSearchSuggestions();
    initCartDrawer();
    initQuickViewModal();
    initVoucherClaims();
    renderCart();
});

// 1. Carousel Slider
function initCarousel() {
    const track = document.getElementById('carouselTrack');
    const slides = document.querySelectorAll('.carousel-slide');
    const dotsContainer = document.getElementById('carouselDots');
    const prevBtn = document.getElementById('prevSlide');
    const nextBtn = document.getElementById('nextSlide');
    
    if (!track || slides.length === 0) return;

    // Create dots
    slides.forEach((_, idx) => {
        const dot = document.createElement('div');
        dot.className = `carousel-dot ${idx === 0 ? 'active' : ''}`;
        dot.addEventListener('click', () => goToSlide(idx));
        dotsContainer.appendChild(dot);
    });

    const dots = document.querySelectorAll('.carousel-dot');

    function updateCarousel() {
        track.style.transform = `translateX(-${activeSlide * 100}%)`;
        dots.forEach((dot, idx) => {
            dot.classList.toggle('active', idx === activeSlide);
        });
    }

    function goToSlide(index) {
        activeSlide = index;
        updateCarousel();
    }

    function nextSlide() {
        activeSlide = (activeSlide + 1) % slides.length;
        updateCarousel();
    }

    function prevSlide() {
        activeSlide = (activeSlide - 1 + slides.length) % slides.length;
        updateCarousel();
    }

    // Auto play
    let slideInterval = setInterval(nextSlide, 5000);

    // Event listeners
    nextBtn.addEventListener('click', () => {
        clearInterval(slideInterval);
        nextSlide();
        slideInterval = setInterval(nextSlide, 5000);
    });

    prevBtn.addEventListener('click', () => {
        clearInterval(slideInterval);
        prevSlide();
        slideInterval = setInterval(nextSlide, 5000);
    });
}

// 2. Flash Sale Countdown Timer
function initFlashSaleTimer() {
    const hoursVal = document.getElementById('hours');
    const minutesVal = document.getElementById('minutes');
    const secondsVal = document.getElementById('seconds');

    if (!hoursVal) return;

    // Set time to end of current day or dynamic 8 hours from start
    let endTime = new Date();
    endTime.setHours(endTime.getHours() + 5); // 5 hours countdown

    function updateTimer() {
        const now = new Date();
        const diff = endTime - now;

        if (diff <= 0) {
            hoursVal.innerText = "00";
            minutesVal.innerText = "00";
            secondsVal.innerText = "00";
            return;
        }

        const hrs = Math.floor(diff / (1000 * 60 * 60));
        const mins = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
        const secs = Math.floor((diff % (1000 * 60)) / 1000);

        hoursVal.innerText = hrs.toString().padStart(2, '0');
        minutesVal.innerText = mins.toString().padStart(2, '0');
        secondsVal.innerText = secs.toString().padStart(2, '0');
    }

    updateTimer();
    setInterval(updateTimer, 1000);
}

// 3. Header Styling Scroll Effect
function initHeaderScroll() {
    const header = document.getElementById('mainHeader');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            header.classList.add('header-scrolled');
        } else {
            header.classList.remove('header-scrolled');
        }
    });
}

// 4. Search Bar Auto-Suggestions
function initSearchSuggestions() {
    const searchInput = document.getElementById('searchInput');
    const suggestionsPanel = document.getElementById('searchSuggestions');

    if (!searchInput) return;

    searchInput.addEventListener('focus', () => {
        showSuggestions();
    });

    searchInput.addEventListener('input', (e) => {
        const query = e.target.value.toLowerCase().trim();
        if (query.length > 0) {
            const filtered = products.filter(p => p.name.toLowerCase().includes(query) || p.brand.toLowerCase().includes(query));
            renderSuggestions(filtered);
        } else {
            renderSuggestions(products.slice(0, 4));
        }
    });

    document.addEventListener('click', (e) => {
        if (!searchInput.contains(e.target) && !suggestionsPanel.contains(e.target)) {
            suggestionsPanel.style.display = 'none';
        }
    });

    function showSuggestions() {
        suggestionsPanel.style.display = 'flex';
        renderSuggestions(products.slice(0, 4));
    }

    function renderSuggestions(list) {
        suggestionsPanel.innerHTML = '';
        if (list.length === 0) {
            suggestionsPanel.innerHTML = '<div class="suggestion-item">No products found</div>';
            return;
        }

        list.forEach(item => {
            const row = document.createElement('div');
            row.className = 'suggestion-item';
            row.innerHTML = `
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:16px;height:16px;"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.637 10.637z" /></svg>
                <span>${item.name}</span>
            `;
            row.addEventListener('click', () => {
                openQuickView(item.id);
                suggestionsPanel.style.display = 'none';
            });
            suggestionsPanel.appendChild(row);
        });
    }
}

// 5. Cart Actions & Drawer
function initCartDrawer() {
    const overlay = document.getElementById('cartOverlay');
    const drawer = document.getElementById('cartDrawer');
    const cartToggle = document.getElementById('cartToggle');
    const closeBtn = document.getElementById('closeCart');

    if (!cartToggle) return;

    cartToggle.addEventListener('click', () => {
        overlay.classList.add('open');
        drawer.classList.add('open');
    });

    const closeCart = () => {
        overlay.classList.remove('open');
        drawer.classList.remove('open');
    };

    closeBtn.addEventListener('click', closeCart);
    overlay.addEventListener('click', closeCart);
}

function updateCartCount() {
    const cartCount = document.getElementById('cartCount');
    if (!cartCount) return;
    const totalCount = cart.reduce((acc, item) => acc + item.quantity, 0);
    cartCount.innerText = totalCount;
    cartCount.style.display = totalCount > 0 ? 'block' : 'none';
}

function renderCart() {
    const container = document.getElementById('cartItems');
    const subtotalText = document.getElementById('cartSubtotal');
    
    if (!container) return;

    updateCartCount();

    if (cart.length === 0) {
        container.innerHTML = `
            <div class="empty-cart-state">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                </svg>
                <p>Your cart is empty</p>
            </div>
        `;
        subtotalText.innerText = "$0.00";
        return;
    }

    container.innerHTML = '';
    let total = 0;

    cart.forEach(item => {
        const prod = products.find(p => p.id === item.id);
        if (!prod) return;

        total += prod.price * item.quantity;

        const row = document.createElement('div');
        row.className = 'cart-item';
        row.innerHTML = `
            <img src="${prod.image}" alt="${prod.name}" class="cart-item-img">
            <div class="cart-item-details">
                <span class="cart-item-name">${prod.name}</span>
                <span class="cart-item-price">$${prod.price}</span>
                <div class="cart-item-actions">
                    <div class="qty-controls">
                        <button class="qty-btn" onclick="adjustQuantity(${item.id}, -1)">-</button>
                        <span class="qty-val">${item.quantity}</span>
                        <button class="qty-btn" onclick="adjustQuantity(${item.id}, 1)">+</button>
                    </div>
                    <button class="remove-item" onclick="removeFromCart(${item.id})">Remove</button>
                </div>
            </div>
        `;
        container.appendChild(row);
    });

    subtotalText.innerText = `$${total.toFixed(2)}`;
}

window.addToCart = function(productId, silent = false) {
    const existing = cart.find(item => item.id === productId);
    if (existing) {
        existing.quantity += 1;
    } else {
        cart.push({ id: productId, quantity: 1 });
    }
    
    localStorage.setItem('ecommerce_cart', JSON.stringify(cart));
    renderCart();

    if (!silent) {
        showToast("Product added to cart successfully!");
        // Open Cart Drawer
        const overlay = document.getElementById('cartOverlay');
        const drawer = document.getElementById('cartDrawer');
        if (overlay && drawer) {
            overlay.classList.add('open');
            drawer.classList.add('open');
        }
    }
};

window.removeFromCart = function(productId) {
    cart = cart.filter(item => item.id !== productId);
    localStorage.setItem('ecommerce_cart', JSON.stringify(cart));
    renderCart();
    showToast("Product removed from cart");
};

window.adjustQuantity = function(productId, amount) {
    const item = cart.find(item => item.id === productId);
    if (!item) return;

    item.quantity += amount;
    if (item.quantity <= 0) {
        cart = cart.filter(i => i.id !== productId);
    }

    localStorage.setItem('ecommerce_cart', JSON.stringify(cart));
    renderCart();
};

// Toast notification trigger
function showToast(message) {
    const container = document.getElementById('toastContainer');
    if (!container) return;

    const toast = document.createElement('div');
    toast.className = 'toast toast-success';
    toast.innerHTML = `
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" style="width:20px;height:20px;">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span>${message}</span>
    `;

    container.appendChild(toast);

    setTimeout(() => {
        toast.style.animation = 'none'; // reset animation
        toast.offsetHeight; // trigger reflow
        toast.style.animation = 'slideIn 0.3s reverse forwards';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// 6. Quick View Modal
function initQuickViewModal() {
    const overlay = document.getElementById('modalOverlay');
    const closeBtn = document.getElementById('closeModal');

    if (!closeBtn) return;

    const closeModal = () => {
        overlay.classList.remove('open');
    };

    closeBtn.addEventListener('click', closeModal);
    overlay.addEventListener('click', (e) => {
        if (e.target === overlay) closeModal();
    });
}

window.openQuickView = function(productId) {
    const prod = products.find(p => p.id === productId);
    if (!prod) return;

    const overlay = document.getElementById('modalOverlay');
    const mainImg = document.getElementById('modalMainImg');
    const thumbsCont = document.getElementById('modalThumbs');
    const brandText = document.getElementById('modalBrand');
    const titleText = document.getElementById('modalTitle');
    const ratingStars = document.getElementById('modalStars');
    const ratingCount = document.getElementById('modalRatingCount');
    const currentPrice = document.getElementById('modalCurrentPrice');
    const oldPrice = document.getElementById('modalOldPrice');
    const descText = document.getElementById('modalDesc');
    const actionBtnWrap = document.getElementById('modalActionsWrap');

    // Populate data
    mainImg.src = prod.image;
    brandText.innerText = prod.brand;
    titleText.innerText = prod.name;
    ratingCount.innerText = `(${prod.ratingCount} Customer reviews)`;
    currentPrice.innerText = `$${prod.price}`;
    oldPrice.innerText = `$${prod.oldPrice}`;
    descText.innerText = prod.desc;

    // Rating stars rendering
    ratingStars.innerHTML = '';
    const fullStars = Math.floor(prod.rating);
    for (let i = 0; i < 5; i++) {
        const star = document.createElement('span');
        star.innerText = i < fullStars ? '★' : '☆';
        ratingStars.appendChild(star);
    }

    // Gallery Thumbs
    thumbsCont.innerHTML = '';
    const images = prod.images || [prod.image];
    images.forEach((imgUrl, idx) => {
        const img = document.createElement('img');
        img.src = imgUrl;
        img.className = `thumb-img ${idx === 0 ? 'active' : ''}`;
        img.addEventListener('click', () => {
            mainImg.src = imgUrl;
            document.querySelectorAll('.thumb-img').forEach(t => t.classList.remove('active'));
            img.classList.add('active');
        });
        thumbsCont.appendChild(img);
    });

    // Add action button
    actionBtnWrap.innerHTML = `
        <button class="modal-add-btn" onclick="addToCart(${prod.id}); document.getElementById('modalOverlay').classList.remove('open');">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="width:20px;height:20px;">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
            </svg>
            Add to Cart
        </button>
    `;

    overlay.classList.add('open');
};

// 7. Interactive Vouchers Claims
function initVoucherClaims() {
    const claimButtons = document.querySelectorAll('.claim-voucher-btn');
    claimButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            if (!btn.classList.contains('claimed')) {
                btn.innerText = "Claimed! ✓";
                btn.style.backgroundColor = "var(--success)";
                btn.classList.add('claimed');
                showToast("Voucher claimed successfully! Code auto-applied at checkout.");
            }
        });
    });
}
