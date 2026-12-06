(function () {
    'use strict';

    // -------------------------------------------------------------------------
    // Topbar Announcement Marquee (Animasi Looping Kiri Saat Teks Tidak Muat)
    // -------------------------------------------------------------------------
    const topbarMarquee = document.getElementById('topbarMarquee');
    const topbarText = document.getElementById('topbarText');

    function updateTopbarMarquee() {
        if (!topbarMarquee || !topbarText) return;

        // Reset sementara agar pengukuran scrollWidth akurat
        topbarMarquee.classList.remove('is-overflowing');
        const isOverflowing = topbarText.scrollWidth > topbarMarquee.clientWidth + 2;
        topbarMarquee.classList.toggle('is-overflowing', isOverflowing);
    }

    if (topbarMarquee && topbarText) {
        updateTopbarMarquee();
        window.addEventListener('resize', updateTopbarMarquee);

        if ('ResizeObserver' in window) {
            const ro = new ResizeObserver(updateTopbarMarquee);
            ro.observe(topbarMarquee);
        }

        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(updateTopbarMarquee);
        }
    }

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
    // Custom Select Dropdowns
    // -------------------------------------------------------------------------
    const customSelects = Array.from(document.querySelectorAll('[data-custom-select]'));

    function closeAllCustomSelects(exceptEl) {
        customSelects.forEach((selectEl) => {
            if (selectEl === exceptEl) return;
            const trigger = selectEl.querySelector('[data-custom-select-trigger]');
            const menu = selectEl.querySelector('[data-custom-select-menu]');
            selectEl.classList.remove('is-open');
            if (trigger) trigger.setAttribute('aria-expanded', 'false');
            if (menu) menu.hidden = true;
        });
    }

    function setCustomSelectValue(selectId, nextValue, emitChange) {
        const selectEl = document.querySelector(`[data-select-id="${selectId}"]`);
        if (!selectEl) return;

        const input = selectEl.querySelector('[data-custom-select-input]');
        const labelEl = selectEl.querySelector('[data-custom-select-label]');
        const options = Array.from(selectEl.querySelectorAll('.custom-select__option'));
        const target = options.find((opt) => opt.getAttribute('data-value') === nextValue) || options[0];

        if (!target) return;

        const val = target.getAttribute('data-value') || '';
        const text = target.getAttribute('data-label') || target.textContent.trim();

        selectEl.setAttribute('data-value', val);
        if (input) input.value = val;
        if (labelEl) labelEl.textContent = text;

        options.forEach((opt) => {
            const selected = opt === target;
            opt.classList.toggle('is-selected', selected);
            opt.setAttribute('aria-selected', String(selected));
        });

        if (emitChange) {
            selectEl.dispatchEvent(new CustomEvent('custom-select:change', {
                bubbles: true,
                detail: { id: selectId, value: val, label: text },
            }));
        }
    }

    customSelects.forEach((selectEl) => {
        const selectId = selectEl.getAttribute('data-select-id') || '';
        const trigger = selectEl.querySelector('[data-custom-select-trigger]');
        const menu = selectEl.querySelector('[data-custom-select-menu]');
        const options = Array.from(selectEl.querySelectorAll('.custom-select__option'));

        if (!trigger || !menu) return;

        trigger.addEventListener('click', (event) => {
            event.stopPropagation();
            const isOpen = selectEl.classList.contains('is-open');
            closeAllCustomSelects(isOpen ? null : selectEl);
            if (!isOpen) {
                selectEl.classList.add('is-open');
                trigger.setAttribute('aria-expanded', 'true');
                menu.hidden = false;
            }
        });

        trigger.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowDown' || event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                closeAllCustomSelects(selectEl);
                selectEl.classList.add('is-open');
                trigger.setAttribute('aria-expanded', 'true');
                menu.hidden = false;
                const activeOpt = options.find((o) => o.classList.contains('is-selected')) || options[0];
                if (activeOpt) activeOpt.focus();
            }
        });

        options.forEach((opt, idx) => {
            opt.addEventListener('click', (event) => {
                event.stopPropagation();
                const val = opt.getAttribute('data-value') || '';
                setCustomSelectValue(selectId, val, true);
                closeAllCustomSelects(null);
                trigger.focus();
            });

            opt.addEventListener('keydown', (event) => {
                if (event.key === 'ArrowDown') {
                    event.preventDefault();
                    const next = options[(idx + 1) % options.length];
                    if (next) next.focus();
                } else if (event.key === 'ArrowUp') {
                    event.preventDefault();
                    const prev = options[(idx - 1 + options.length) % options.length];
                    if (prev) prev.focus();
                } else if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    const val = opt.getAttribute('data-value') || '';
                    setCustomSelectValue(selectId, val, true);
                    closeAllCustomSelects(null);
                    trigger.focus();
                } else if (event.key === 'Escape') {
                    closeAllCustomSelects(null);
                    trigger.focus();
                }
            });
        });
    });

    document.addEventListener('click', () => closeAllCustomSelects(null));

    // -------------------------------------------------------------------------
    // Homepage Product Filtering & Search
    // -------------------------------------------------------------------------
    const homeProductGrid = document.getElementById('productGrid');
    const filterButtons = document.querySelectorAll('.filter-pill[data-filter]');
    const productEmptyState = document.getElementById('productEmptyState');
    const resetFilterBtn = document.getElementById('resetFilterBtn');
    const globalSearchInput = document.getElementById('globalSearchInput');

    if (homeProductGrid) {
        const homeCards = Array.from(homeProductGrid.querySelectorAll('.product-card'));
        let activeFilter = 'semua';
        let homeSearchQuery = globalSearchInput ? globalSearchInput.value || '' : '';

        function applyHomeProductFilters() {
            let visibleCount = 0;

            homeCards.forEach((card) => {
                const category = card.getAttribute('data-category') || '';
                const isPromo = card.getAttribute('data-promo') === 'true';
                const searchable = card.getAttribute('data-name') || '';

                const matchesCategory =
                    activeFilter === 'semua' ||
                    (activeFilter === 'promo' ? isPromo : category === activeFilter);

                const matchesSearch =
                    homeSearchQuery.trim() === '' ||
                    searchable.includes(homeSearchQuery.trim().toLowerCase());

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
            applyHomeProductFilters();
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

        if (globalSearchInput) {
            globalSearchInput.addEventListener('input', (event) => {
                homeSearchQuery = event.target.value || '';
                applyHomeProductFilters();
            });
        }

        if (resetFilterBtn) {
            resetFilterBtn.addEventListener('click', () => {
                homeSearchQuery = '';
                if (globalSearchInput) globalSearchInput.value = '';
                setActiveFilter('semua');
            });
        }
    }

    // -------------------------------------------------------------------------
    // Catalog Page (/produk): Filtering, Sorting, Pagination & Mobile Popup
    // -------------------------------------------------------------------------
    const catalogPage = document.getElementById('catalogPage');

    if (catalogPage) {
        const PER_PAGE = 9;
        const catalogGrid = document.getElementById('catalogProductGrid');
        const catalogCards = catalogGrid ? Array.from(catalogGrid.querySelectorAll('.product-card')) : [];
        const catalogCountEl = document.getElementById('catalogResultCount');
        const catalogEmptyState = document.getElementById('catalogEmptyState');
        const catalogPagination = document.getElementById('catalogPagination');

        const catalogSearchForm = document.getElementById('catalogSearchForm');
        const catalogSearchInput = document.getElementById('catalogSearchInput');
        const promoCheckbox = document.getElementById('filterPromoOnly');

        const resetButtons = [
            document.getElementById('catalogResetBtn'),
            document.getElementById('mobileFilterResetBtn'),
            document.getElementById('catalogEmptyResetBtn'),
        ].filter(Boolean);

        // Mobile Filter Popup controls
        const openFilterBtn = document.getElementById('openMobileFilterBtn');
        const closeFilterBtn = document.getElementById('closeMobileFilterBtn');
        const applyFilterBtn = document.getElementById('applyMobileFilterBtn');
        const filterSidebar = document.getElementById('catalogFilterSidebar');
        const filterBackdrop = document.getElementById('filterModalBackdrop');
        const mobileFilterBadge = document.getElementById('mobileFilterBadge');

        const state = {
            category: catalogPage.getAttribute('data-initial-category') || 'semua',
            brand: catalogPage.getAttribute('data-initial-brand') || 'semua',
            promoOnly: catalogPage.getAttribute('data-initial-promo') === 'true',
            query: catalogPage.getAttribute('data-initial-query') || '',
            sort: catalogPage.getAttribute('data-initial-sort') || 'pilihan',
            page: 1,
        };

        // Keep original order index for "Pilihan Sakinah"
        catalogCards.forEach((card, index) => {
            card.setAttribute('data-order', String(index));
        });

        function setFilterPopup(open) {
            if (!filterSidebar || !filterBackdrop) return;
            filterSidebar.classList.toggle('is-open', open);
            filterBackdrop.classList.toggle('is-open', open);
            document.body.style.overflow = open ? 'hidden' : '';
        }

        function updateMobileFilterBadge() {
            if (!mobileFilterBadge) return;
            let activeCount = 0;
            if (state.category !== 'semua') activeCount++;
            if (state.brand !== 'semua') activeCount++;
            if (state.promoOnly) activeCount++;

            mobileFilterBadge.textContent = String(activeCount);
            mobileFilterBadge.hidden = activeCount === 0;
        }

        function renderCatalog() {
            const q = state.query.trim().toLowerCase();

            // 1. Filter
            const matched = catalogCards.filter((card) => {
                const cat = card.getAttribute('data-category') || '';
                const brand = card.getAttribute('data-brand') || '';
                const isPromo = card.getAttribute('data-promo') === 'true';
                const searchable = card.getAttribute('data-name') || '';

                const matchCat = state.category === 'semua' || cat === state.category;
                const matchBrand = state.brand === 'semua' || brand === state.brand;
                const matchPromo = !state.promoOnly || isPromo;
                const matchQuery = q === '' || searchable.includes(q);

                return matchCat && matchBrand && matchPromo && matchQuery;
            });

            // 2. Sort
            matched.sort((a, b) => {
                const priceA = Number(a.getAttribute('data-price') || 0);
                const priceB = Number(b.getAttribute('data-price') || 0);
                const titleA = a.getAttribute('data-title') || '';
                const titleB = b.getAttribute('data-title') || '';
                const discA = Number(a.getAttribute('data-discount') || 0);
                const discB = Number(b.getAttribute('data-discount') || 0);
                const orderA = Number(a.getAttribute('data-order') || 0);
                const orderB = Number(b.getAttribute('data-order') || 0);

                switch (state.sort) {
                    case 'harga-terendah':
                        return priceA - priceB;
                    case 'harga-tertinggi':
                        return priceB - priceA;
                    case 'nama-az':
                        return titleA.localeCompare(titleB, 'id');
                    case 'promo':
                        return discB - discA || orderA - orderB;
                    default:
                        return orderA - orderB;
                }
            });

            // Reorder DOM nodes to reflect sort
            if (catalogGrid) {
                matched.forEach((card) => catalogGrid.appendChild(card));
            }

            // 3. Pagination
            const totalMatched = matched.length;
            const totalPages = Math.max(1, Math.ceil(totalMatched / PER_PAGE));
            if (state.page > totalPages) state.page = totalPages;

            const startIdx = (state.page - 1) * PER_PAGE;
            const endIdx = startIdx + PER_PAGE;
            const visibleSet = new Set(matched.slice(startIdx, endIdx));

            catalogCards.forEach((card) => {
                card.hidden = !visibleSet.has(card);
            });

            if (catalogCountEl) {
                catalogCountEl.textContent = String(totalMatched);
            }
            if (catalogEmptyState) {
                catalogEmptyState.hidden = totalMatched > 0;
            }

            renderPagination(totalPages, totalMatched);
            updateMobileFilterBadge();
        }

        function renderPagination(totalPages, totalMatched) {
            if (!catalogPagination) return;
            catalogPagination.innerHTML = '';

            if (totalMatched === 0 || totalPages <= 1) {
                catalogPagination.hidden = true;
                return;
            }

            catalogPagination.hidden = false;

            for (let p = 1; p <= totalPages; p++) {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'page-btn' + (p === state.page ? ' is-active' : '');
                btn.textContent = String(p);
                btn.setAttribute('aria-label', `Halaman ${p}`);
                if (p === state.page) btn.setAttribute('aria-current', 'page');

                btn.addEventListener('click', () => {
                    state.page = p;
                    renderCatalog();
                    const toolbar = document.querySelector('.catalog-toolbar');
                    if (toolbar) toolbar.scrollIntoView({ behavior: 'smooth', block: 'start' });
                });

                catalogPagination.appendChild(btn);
            }
        }

        function resetAllCatalogFilters() {
            state.category = 'semua';
            state.brand = 'semua';
            state.promoOnly = false;
            state.query = '';
            state.sort = 'pilihan';
            state.page = 1;

            setCustomSelectValue('filterCategorySelect', 'semua', false);
            setCustomSelectValue('filterBrandSelect', 'semua', false);
            setCustomSelectValue('catalogSortSelect', 'pilihan', false);
            if (promoCheckbox) promoCheckbox.checked = false;
            if (catalogSearchInput) catalogSearchInput.value = '';
            if (globalSearchInput) globalSearchInput.value = '';

            renderCatalog();
        }

        catalogPage.addEventListener('custom-select:change', (event) => {
            const { id, value } = event.detail || {};
            if (id === 'filterCategorySelect') {
                state.category = value;
                state.page = 1;
                renderCatalog();
            } else if (id === 'filterBrandSelect') {
                state.brand = value;
                state.page = 1;
                renderCatalog();
            } else if (id === 'catalogSortSelect') {
                state.sort = value;
                state.page = 1;
                renderCatalog();
            }
        });

        if (promoCheckbox) {
            promoCheckbox.addEventListener('change', () => {
                state.promoOnly = promoCheckbox.checked;
                state.page = 1;
                renderCatalog();
            });
        }

        if (catalogSearchInput) {
            catalogSearchInput.addEventListener('input', () => {
                state.query = catalogSearchInput.value || '';
                if (globalSearchInput) globalSearchInput.value = state.query;
                state.page = 1;
                renderCatalog();
            });
        }

        if (catalogSearchForm) {
            catalogSearchForm.addEventListener('submit', (event) => {
                event.preventDefault();
                state.query = catalogSearchInput ? catalogSearchInput.value || '' : '';
                state.page = 1;
                renderCatalog();
            });
        }

        if (globalSearchInput) {
            const headerSearchForm = globalSearchInput.closest('form');
            if (headerSearchForm) {
                headerSearchForm.addEventListener('submit', (event) => {
                    event.preventDefault();
                    state.query = globalSearchInput.value || '';
                    if (catalogSearchInput) catalogSearchInput.value = state.query;
                    state.page = 1;
                    renderCatalog();
                });
            }
            globalSearchInput.addEventListener('input', () => {
                state.query = globalSearchInput.value || '';
                if (catalogSearchInput) catalogSearchInput.value = state.query;
                state.page = 1;
                renderCatalog();
            });
        }

        resetButtons.forEach((btn) => {
            btn.addEventListener('click', resetAllCatalogFilters);
        });

        if (openFilterBtn) openFilterBtn.addEventListener('click', () => setFilterPopup(true));
        if (closeFilterBtn) closeFilterBtn.addEventListener('click', () => setFilterPopup(false));
        if (applyFilterBtn) applyFilterBtn.addEventListener('click', () => setFilterPopup(false));
        if (filterBackdrop) filterBackdrop.addEventListener('click', () => setFilterPopup(false));

        // Initial render
        renderCatalog();

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                setFilterPopup(false);
            }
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
    // Persistent Shopping Cart (localStorage) & Direct WhatsApp Checkout
    // -------------------------------------------------------------------------
    const CART_STORAGE_KEY = 'sakinah_cart_v1';
    const BUYER_STORAGE_KEY = 'sakinah_buyer_v1';

    const cartDrawer = document.getElementById('cartDrawer');
    const cartBackdrop = document.getElementById('cartDrawerBackdrop');
    const openCartBtn = document.getElementById('openCartDrawer');
    const closeCartBtn = document.getElementById('closeCartDrawer');
    const cartBadge = document.getElementById('cartCountBadge');
    const cartEmptyState = document.getElementById('cartEmptyState');
    const cartContentWrap = document.getElementById('cartContentWrap');
    const cartItemsList = document.getElementById('cartItemsList');
    const cartTotalAmount = document.getElementById('cartTotalAmount');
    const clearCartBtn = document.getElementById('clearCartBtn');
    const cartOrderWaBtn = document.getElementById('cartOrderWaBtn');

    const buyerNameInput = document.getElementById('buyerNameInput');
    const buyerAddressInput = document.getElementById('buyerAddressInput');
    const buyerMapsInput = document.getElementById('buyerMapsInput');
    const useCurrentLocationBtn = document.getElementById('useCurrentLocationBtn');
    const cartFormError = document.getElementById('cartFormError');

    const cart = new Map();

    function formatRupiah(num) {
        return 'Rp ' + Number(num).toLocaleString('id-ID');
    }

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function saveCartToStorage() {
        try {
            const items = Array.from(cart.values());
            localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(items));
        } catch (err) {
            // Abaikan jika storage dibatasi
        }
    }

    function loadCartFromStorage() {
        cart.clear();
        try {
            const raw = localStorage.getItem(CART_STORAGE_KEY);
            if (!raw) return;
            const parsed = JSON.parse(raw);
            if (!Array.isArray(parsed)) return;

            parsed.forEach((item) => {
                if (!item || !item.id || !item.name) return;
                const qty = Math.max(1, Number(item.qty || 1));
                const price = Math.max(0, Number(item.price || 0));
                cart.set(String(item.id), {
                    id: String(item.id),
                    name: String(item.name),
                    meta: String(item.meta || ''),
                    price,
                    qty,
                });
            });
        } catch (err) {
            // Abaikan data storage yang korup
        }
    }

    function saveBuyerToStorage() {
        try {
            const buyer = {
                name: buyerNameInput ? buyerNameInput.value : '',
                address: buyerAddressInput ? buyerAddressInput.value : '',
                maps: buyerMapsInput ? buyerMapsInput.value : '',
            };
            localStorage.setItem(BUYER_STORAGE_KEY, JSON.stringify(buyer));
        } catch (err) {
            // Abaikan jika storage dibatasi
        }
    }

    function loadBuyerFromStorage() {
        try {
            const raw = localStorage.getItem(BUYER_STORAGE_KEY);
            if (!raw) return;
            const buyer = JSON.parse(raw);
            if (!buyer || typeof buyer !== 'object') return;

            if (buyerNameInput && typeof buyer.name === 'string') {
                buyerNameInput.value = buyer.name;
            }
            if (buyerAddressInput && typeof buyer.address === 'string') {
                buyerAddressInput.value = buyer.address;
            }
            if (buyerMapsInput && typeof buyer.maps === 'string') {
                buyerMapsInput.value = buyer.maps;
            }
        } catch (err) {
            // Abaikan data storage yang korup
        }
    }

    function clearCartFormError() {
        if (cartFormError) {
            cartFormError.textContent = '';
            cartFormError.hidden = true;
        }
        if (buyerNameInput) buyerNameInput.classList.remove('is-invalid');
        if (buyerAddressInput) buyerAddressInput.classList.remove('is-invalid');
    }

    function setCartDrawer(open) {
        if (!cartDrawer || !cartBackdrop) return;
        cartDrawer.classList.toggle('is-open', open);
        cartBackdrop.classList.toggle('is-open', open);
        cartDrawer.setAttribute('aria-hidden', String(!open));
        cartBackdrop.setAttribute('aria-hidden', String(!open));
        document.body.style.overflow = open ? 'hidden' : '';
        if (!open) clearCartFormError();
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

        if (cartContentWrap) {
            cartContentWrap.hidden = totalQty === 0;
        }

        if (cartOrderWaBtn) {
            cartOrderWaBtn.disabled = totalQty === 0;
        }

        if (cartItemsList) {
            cartItemsList.innerHTML = '';
            cart.forEach((item) => {
                const subtotal = item.price * item.qty;
                const li = document.createElement('li');
                li.className = 'cart-item';
                li.innerHTML = `
                    <div class="cart-item__info">
                        <strong>${escapeHtml(item.name)}</strong>
                        ${item.meta ? `<span class="cart-item__meta">${escapeHtml(item.meta)}</span>` : ''}
                        <span class="cart-item__price">${formatRupiah(item.price)} &times; ${item.qty} = ${formatRupiah(subtotal)}</span>
                    </div>
                    <div class="cart-item__qty">
                        <button type="button" class="cart-qty-btn" data-cart-dec="${escapeHtml(item.id)}" aria-label="Kurangi">-</button>
                        <span class="cart-item__count">${item.qty}</span>
                        <button type="button" class="cart-qty-btn" data-cart-inc="${escapeHtml(item.id)}" aria-label="Tambah">+</button>
                    </div>
                `;
                cartItemsList.appendChild(li);
            });
        }

        if (cartTotalAmount) {
            cartTotalAmount.textContent = formatRupiah(totalPrice);
        }
    }

    function buildWhatsAppMessage(buyer) {
        const lines = [];
        lines.push("Assalamu'alaikum Swalayan Sakinah Wagir, saya mau pesan:");
        lines.push('');
        lines.push('*Daftar Belanja:*');

        let idx = 1;
        let totalPrice = 0;

        cart.forEach((item) => {
            const subtotal = item.price * item.qty;
            totalPrice += subtotal;
            const metaText = item.meta ? ` (${item.meta})` : '';
            lines.push(`${idx}. ${item.name}${metaText} x${item.qty} = ${formatRupiah(subtotal)}`);
            idx++;
        });

        lines.push('');
        lines.push(`*Total Belanja:* ${formatRupiah(totalPrice)}`);
        lines.push('');
        lines.push('*Data Pemesan:*');
        lines.push(`• Nama: ${buyer.name}`);
        lines.push(`• Alamat: ${buyer.address}`);
        if (buyer.maps) {
            lines.push(`• Lokasi Maps: ${buyer.maps}`);
        }
        lines.push('');
        lines.push('Mohon konfirmasi ketersediaan & total akhirnya. Terima kasih.');

        return lines.join('\n');
    }

    document.querySelectorAll('[data-add-cart]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const id = btn.getAttribute('data-id');
            const name = btn.getAttribute('data-name') || 'Produk';
            const price = Number(btn.getAttribute('data-price') || 0);
            const meta = btn.getAttribute('data-meta') || '';

            if (!id) return;
            const existing = cart.get(id);
            if (existing) {
                existing.qty += 1;
            } else {
                cart.set(id, { id: String(id), name, meta, price, qty: 1 });
            }

            saveCartToStorage();
            renderCart();
            showToast(`${name} dimasukkan ke keranjang.`);
        });
    });

    if (cartItemsList) {
        cartItemsList.addEventListener('click', (event) => {
            const decBtn = event.target.closest('[data-cart-dec]');
            const incBtn = event.target.closest('[data-cart-inc]');
            const decId = decBtn ? decBtn.getAttribute('data-cart-dec') : null;
            const incId = incBtn ? incBtn.getAttribute('data-cart-inc') : null;

            if (decId && cart.has(decId)) {
                const item = cart.get(decId);
                item.qty -= 1;
                if (item.qty <= 0) cart.delete(decId);
                saveCartToStorage();
                renderCart();
            } else if (incId && cart.has(incId)) {
                cart.get(incId).qty += 1;
                saveCartToStorage();
                renderCart();
            }
        });
    }

    if (clearCartBtn) {
        clearCartBtn.addEventListener('click', () => {
            cart.clear();
            saveCartToStorage();
            renderCart();
            clearCartFormError();
            showToast('Keranjang belanja dikosongkan.');
        });
    }

    [buyerNameInput, buyerAddressInput, buyerMapsInput].forEach((inputEl) => {
        if (!inputEl) return;
        inputEl.addEventListener('input', () => {
            saveBuyerToStorage();
            clearCartFormError();
        });
    });

    if (useCurrentLocationBtn) {
        useCurrentLocationBtn.addEventListener('click', () => {
            if (!navigator.geolocation) {
                showToast('Browser Anda tidak mendukung akses lokasi GPS.');
                return;
            }

            const originalHtml = useCurrentLocationBtn.innerHTML;
            useCurrentLocationBtn.disabled = true;
            useCurrentLocationBtn.textContent = 'Mencari...';

            navigator.geolocation.getCurrentPosition(
                (position) => {
                    const lat = position.coords.latitude.toFixed(6);
                    const lng = position.coords.longitude.toFixed(6);
                    if (buyerMapsInput) {
                        buyerMapsInput.value = `https://maps.google.com/?q=${lat},${lng}`;
                        saveBuyerToStorage();
                    }
                    useCurrentLocationBtn.disabled = false;
                    useCurrentLocationBtn.innerHTML = originalHtml;
                    showToast('Lokasi Google Maps berhasil diisi.');
                },
                () => {
                    useCurrentLocationBtn.disabled = false;
                    useCurrentLocationBtn.innerHTML = originalHtml;
                    showToast('Gagal mengambil GPS. Silakan tempel link Google Maps secara manual.');
                },
                { enableHighAccuracy: true, timeout: 10000 }
            );
        });
    }

    if (cartOrderWaBtn) {
        cartOrderWaBtn.addEventListener('click', () => {
            if (cart.size === 0) {
                showToast('Keranjang masih kosong, pilih produk terlebih dahulu.');
                return;
            }

            clearCartFormError();

            const name = buyerNameInput ? buyerNameInput.value.trim() : '';
            const address = buyerAddressInput ? buyerAddressInput.value.trim() : '';
            const maps = buyerMapsInput ? buyerMapsInput.value.trim() : '';

            if (!name || !address) {
                if (!name && buyerNameInput) buyerNameInput.classList.add('is-invalid');
                if (!address && buyerAddressInput) buyerAddressInput.classList.add('is-invalid');
                if (cartFormError) {
                    cartFormError.textContent = 'Mohon isi Nama Lengkap dan Alamat Lengkap terlebih dahulu.';
                    cartFormError.hidden = false;
                }
                if (!name && buyerNameInput) {
                    buyerNameInput.focus();
                } else if (buyerAddressInput) {
                    buyerAddressInput.focus();
                }
                return;
            }

            saveBuyerToStorage();

            const rawPhone = cartDrawer ? cartDrawer.getAttribute('data-wa-phone') || '6281234567890' : '6281234567890';
            const cleanPhone = rawPhone.replace(/[^0-9]/g, '') || '6281234567890';
            const message = buildWhatsAppMessage({ name, address, maps });
            const waUrl = `https://wa.me/${cleanPhone}?text=${encodeURIComponent(message)}`;

            window.open(waUrl, '_blank', 'noopener,noreferrer');

            // Reset keranjang belanja setelah pesan diarahkan ke WhatsApp (data pemesan tetap tersimpan)
            cart.clear();
            saveCartToStorage();
            renderCart();
            setCartDrawer(false);
            showToast('Pesanan diarahkan ke WhatsApp. Keranjang belanja telah direset.');
        });
    }

    if (openCartBtn) openCartBtn.addEventListener('click', () => setCartDrawer(true));
    if (closeCartBtn) closeCartBtn.addEventListener('click', () => setCartDrawer(false));
    if (cartBackdrop) cartBackdrop.addEventListener('click', () => setCartDrawer(false));

    // Sinkronkan perubahan keranjang/data pemesan antar tab browser
    window.addEventListener('storage', (event) => {
        if (event.key === CART_STORAGE_KEY) {
            loadCartFromStorage();
            renderCart();
        } else if (event.key === BUYER_STORAGE_KEY) {
            loadBuyerFromStorage();
        }
    });

    // Muat keranjang & data pemesan tersimpan saat halaman dibuka
    loadCartFromStorage();
    loadBuyerFromStorage();
    renderCart();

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

    // Global Escape handler for drawers & dropdowns
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            setMobileDrawer(false);
            setCartDrawer(false);
            closeAllCustomSelects(null);
        }
    });
})();
