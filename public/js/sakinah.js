(function () {
    'use strict';

    // -------------------------------------------------------------------------
    // Mobile Navigation Drawer
    // -------------------------------------------------------------------------
    const mobileToggle = document.getElementById('mobileMenuToggle');
    const mobileClose = document.getElementById('mobileMenuClose');
    const mobileDrawer = document.getElementById('mobileDrawer');
    const mobileBackdrop = document.getElementById('mobileDrawerBackdrop');

    function setMobileDrawer(open) {
        if (!mobileDrawer || !mobileBackdrop || !mobileToggle) return;
        mobileDrawer.classList.toggle('is-open', open);
        mobileBackdrop.classList.toggle('is-open', open);
        mobileDrawer.setAttribute('aria-hidden', String(!open));
        mobileBackdrop.setAttribute('aria-hidden', String(!open));
        mobileToggle.setAttribute('aria-expanded', String(open));
        document.body.style.overflow = open ? 'hidden' : '';
    }

    if (mobileToggle) {
        mobileToggle.addEventListener('click', () => setMobileDrawer(true));
    }
    if (mobileClose) {
        mobileClose.addEventListener('click', () => setMobileDrawer(false));
    }
    if (mobileBackdrop) {
        mobileBackdrop.addEventListener('click', () => setMobileDrawer(false));
    }
    document.querySelectorAll('.mobile-drawer__link, .mobile-drawer__cta').forEach((link) => {
        link.addEventListener('click', () => setMobileDrawer(false));
    });

    // -------------------------------------------------------------------------
    // Product Filtering & Search
    // -------------------------------------------------------------------------
    const filterButtons = document.querySelectorAll('.filter-pill[data-filter]');
    const productCards = document.querySelectorAll('.product-card');
    const productEmptyState = document.getElementById('productEmptyState');
    const resetFilterBtn = document.getElementById('resetFilterBtn');
    const searchInput = document.getElementById('globalSearchInput');

    let activeFilter = 'semua';
    let searchQuery = '';

    function applyProductFilters() {
        let visibleCount = 0;

        productCards.forEach((card) => {
            const category = card.getAttribute('data-category') || '';
            const isPromo = card.getAttribute('data-promo') === 'true';
            const searchable = card.getAttribute('data-name') || '';

            const matchesCategory =
                activeFilter === 'semua' ||
                (activeFilter === 'promo' ? isPromo : category === activeFilter);

            const matchesSearch =
                searchQuery.trim() === '' ||
                searchable.includes(searchQuery.trim().toLowerCase());

            const show = matchesCategory && matchesSearch;
            card.hidden = !show;
            if (show) visibleCount++;
        });

        if (productEmptyState) {
            productEmptyState.hidden = visibleCount > 0;
        }
    }

    function setActiveFilter(filterValue) {
        activeFilter = filterValue;
        filterButtons.forEach((btn) => {
            const isMatch = btn.getAttribute('data-filter') === filterValue;
            btn.classList.toggle('is-active', isMatch);
            btn.setAttribute('aria-selected', String(isMatch));
        });
        applyProductFilters();
    }

    filterButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            setActiveFilter(btn.getAttribute('data-filter') || 'semua');
        });
    });

    document.querySelectorAll('[data-jump-filter]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const targetFilter = trigger.getAttribute('data-jump-filter') || 'semua';
            setActiveFilter(targetFilter);
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', (event) => {
            searchQuery = event.target.value || '';
            applyProductFilters();
        });

        searchInput.addEventListener('keydown', (event) => {
            if (event.key === 'Enter') {
                event.preventDefault();
                const produkSection = document.getElementById('produk');
                if (produkSection) {
                    produkSection.scrollIntoView({ behavior: 'smooth' });
                }
            }
        });
    }

    if (resetFilterBtn) {
        resetFilterBtn.addEventListener('click', () => {
            searchQuery = '';
            if (searchInput) searchInput.value = '';
            setActiveFilter('semua');
        });
    }

    // -------------------------------------------------------------------------
    // Toast Notification Helper
    // -------------------------------------------------------------------------
    const toastEl = document.getElementById('toastNotice');
    let toastTimer = null;

    function showToast(message) {
        if (!toastEl) return;
        toastEl.textContent = message;
        toastEl.classList.add('is-visible');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => {
            toastEl.classList.remove('is-visible');
        }, 2600);
    }

    // -------------------------------------------------------------------------
    // Interactive Shopping List Drawer
    // -------------------------------------------------------------------------
    const cartDrawer = document.getElementById('cartDrawer');
    const cartBackdrop = document.getElementById('cartDrawerBackdrop');
    const openCartBtn = document.getElementById('openCartDrawer');
    const closeCartBtn = document.getElementById('closeCartDrawer');
    const cartBadge = document.getElementById('cartCountBadge');
    const cartEmptyState = document.getElementById('cartEmptyState');
    const cartItemsList = document.getElementById('cartItemsList');
    const cartTotalAmount = document.getElementById('cartTotalAmount');
    const cartContactBtn = document.getElementById('cartContactBtn');

    const cart = new Map();

    function formatRupiah(num) {
        return 'Rp ' + Number(num).toLocaleString('id-ID');
    }

    function setCartDrawer(open) {
        if (!cartDrawer || !cartBackdrop) return;
        cartDrawer.classList.toggle('is-open', open);
        cartBackdrop.classList.toggle('is-open', open);
        cartDrawer.setAttribute('aria-hidden', String(!open));
        cartBackdrop.setAttribute('aria-hidden', String(!open));
        document.body.style.overflow = open ? 'hidden' : '';
    }

    function renderCart() {
        let totalQty = 0;
        let totalPrice = 0;

        cart.forEach((item) => {
            totalQty += item.qty;
            totalPrice += item.price * item.qty;
        });

        if (cartBadge) {
            cartBadge.textContent = String(totalQty);
            cartBadge.hidden = totalQty === 0;
        }

        if (cartEmptyState) {
            cartEmptyState.hidden = totalQty > 0;
        }

        if (cartItemsList) {
            cartItemsList.innerHTML = '';
            cart.forEach((item) => {
                const li = document.createElement('li');
                li.className = 'cart-item';
                li.innerHTML = `
                    <div class="cart-item__info">
                        <strong>${item.name}</strong>
                        <span>${formatRupiah(item.price)}</span>
                    </div>
                    <div class="cart-item__qty">
                        <button type="button" class="cart-qty-btn" data-cart-dec="${item.id}" aria-label="Kurangi">-</button>
                        <span class="cart-item__count">${item.qty}</span>
                        <button type="button" class="cart-qty-btn" data-cart-inc="${item.id}" aria-label="Tambah">+</button>
                    </div>
                `;
                cartItemsList.appendChild(li);
            });
        }

        if (cartTotalAmount) {
            cartTotalAmount.textContent = formatRupiah(totalPrice);
        }
    }

    document.querySelectorAll('[data-add-cart]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const id = btn.getAttribute('data-id');
            const name = btn.getAttribute('data-name') || 'Produk';
            const price = Number(btn.getAttribute('data-price') || 0);

            if (!id) return;
            const existing = cart.get(id);
            if (existing) {
                existing.qty += 1;
            } else {
                cart.set(id, { id, name, price, qty: 1 });
            }

            renderCart();
            showToast(`${name} ditambahkan ke daftar belanja.`);
        });
    });

    if (cartItemsList) {
        cartItemsList.addEventListener('click', (event) => {
            const decId = event.target.getAttribute('data-cart-dec');
            const incId = event.target.getAttribute('data-cart-inc');

            if (decId && cart.has(decId)) {
                const item = cart.get(decId);
                item.qty -= 1;
                if (item.qty <= 0) cart.delete(decId);
                renderCart();
            } else if (incId && cart.has(incId)) {
                cart.get(incId).qty += 1;
                renderCart();
            }
        });
    }

    if (openCartBtn) openCartBtn.addEventListener('click', () => setCartDrawer(true));
    if (closeCartBtn) closeCartBtn.addEventListener('click', () => setCartDrawer(false));
    if (cartBackdrop) cartBackdrop.addEventListener('click', () => setCartDrawer(false));
    if (cartContactBtn) cartContactBtn.addEventListener('click', () => setCartDrawer(false));

    // -------------------------------------------------------------------------
    // Demo Info Notices
    // -------------------------------------------------------------------------
    const contactStoreBtn = document.getElementById('contactStoreBtn');
    if (contactStoreBtn) {
        contactStoreBtn.addEventListener('click', () => {
            showToast('Kontak WhatsApp toko belum dikonfirmasi (tampilan UI demo).');
        });
    }

    document.querySelectorAll('[data-product-detail]').forEach((link) => {
        link.addEventListener('click', () => {
            const name = link.getAttribute('data-product-detail');
            showToast(`Menampilkan info demo untuk ${name}.`);
        });
    });

    // Close drawers with Escape
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            setMobileDrawer(false);
            setCartDrawer(false);
        }
    });
})();
