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
    // Catalog Page (/produk): Filtering, Sorting & Infinite Scroll (/produk/data)
    // -------------------------------------------------------------------------
    const catalogPage = document.getElementById('catalogPage');

    if (catalogPage) {
        const PER_PAGE = 16;
        const feedUrl = catalogPage.getAttribute('data-feed-url') || '/produk/data';
        const catalogGrid = document.getElementById('catalogProductGrid');
        const catalogCountEl = document.getElementById('catalogResultCount');
        const catalogEmptyState = document.getElementById('catalogEmptyState');
        const sentinelEl = document.getElementById('catalogLoadMoreSentinel');
        const loaderEl = document.getElementById('catalogLoader');
        const endTextEl = document.getElementById('catalogEndText');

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
            hasMore: catalogPage.getAttribute('data-has-more') === 'true',
            total: Number(catalogPage.getAttribute('data-total') || 0),
            loading: false,
        };

        let activeFetchController = null;
        let searchDebounceTimer = null;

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

        function updateCatalogStatusUi() {
            if (catalogCountEl) {
                catalogCountEl.textContent = String(state.total);
            }
            if (catalogEmptyState) {
                catalogEmptyState.hidden = state.total > 0;
            }
            if (loaderEl) {
                loaderEl.hidden = !state.loading;
            }
            if (endTextEl) {
                endTextEl.hidden = state.loading || state.hasMore || state.total === 0;
            }
        }

        async function fetchCatalogBatch(append) {
            if (append && (!state.hasMore || state.loading)) return;

            if (!append && activeFetchController) {
                activeFetchController.abort();
            }

            const targetPage = append ? state.page + 1 : 1;
            const controller = new AbortController();
            activeFetchController = controller;

            state.loading = true;
            updateCatalogStatusUi();

            try {
                const params = new URLSearchParams();
                params.set('page', String(targetPage));
                params.set('per_page', String(PER_PAGE));
                if (state.category !== 'semua') params.set('kategori', state.category);
                if (state.brand !== 'semua') params.set('merek', state.brand);
                if (state.promoOnly) params.set('promo', '1');
                if (state.query.trim() !== '') params.set('q', state.query.trim());
                if (state.sort !== 'pilihan') params.set('urutkan', state.sort);

                const response = await fetch(`${feedUrl}?${params.toString()}`, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    signal: controller.signal,
                });

                if (!response.ok) throw new Error('Gagal memuat data produk');
                const data = await response.json();

                if (catalogGrid) {
                    if (append) {
                        catalogGrid.insertAdjacentHTML('beforeend', data.html || '');
                    } else {
                        catalogGrid.innerHTML = data.html || '';
                    }
                }

                state.page = Number(data.page || targetPage);
                state.total = Number(data.total || 0);
                state.hasMore = Boolean(data.has_more);
            } catch (err) {
                if (err && err.name === 'AbortError') return;
            } finally {
                if (activeFetchController === controller) {
                    activeFetchController = null;
                }
                state.loading = false;
                updateCatalogStatusUi();
                updateMobileFilterBadge();
                maybeAutoLoadIfShort();
            }
        }

        function maybeAutoLoadIfShort() {
            if (!sentinelEl || !state.hasMore || state.loading) return;
            const rect = sentinelEl.getBoundingClientRect();
            if (rect.top <= window.innerHeight + 220) {
                fetchCatalogBatch(true);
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

            updateMobileFilterBadge();
            fetchCatalogBatch(false);
        }

        catalogPage.addEventListener('custom-select:change', (event) => {
            const { id, value } = event.detail || {};
            if (id === 'filterCategorySelect') {
                state.category = value;
                fetchCatalogBatch(false);
            } else if (id === 'filterBrandSelect') {
                state.brand = value;
                fetchCatalogBatch(false);
            } else if (id === 'catalogSortSelect') {
                state.sort = value;
                fetchCatalogBatch(false);
            }
        });

        if (promoCheckbox) {
            promoCheckbox.addEventListener('change', () => {
                state.promoOnly = promoCheckbox.checked;
                updateMobileFilterBadge();
                fetchCatalogBatch(false);
            });
        }

        function handleCatalogSearchInput(nextQuery, immediate) {
            state.query = nextQuery;
            clearTimeout(searchDebounceTimer);
            if (immediate) {
                fetchCatalogBatch(false);
            } else {
                searchDebounceTimer = setTimeout(() => fetchCatalogBatch(false), 240);
            }
        }

        if (catalogSearchInput) {
            catalogSearchInput.addEventListener('input', () => {
                const val = catalogSearchInput.value || '';
                if (globalSearchInput) globalSearchInput.value = val;
                handleCatalogSearchInput(val, false);
            });
        }

        if (catalogSearchForm) {
            catalogSearchForm.addEventListener('submit', (event) => {
                event.preventDefault();
                const val = catalogSearchInput ? catalogSearchInput.value || '' : '';
                handleCatalogSearchInput(val, true);
            });
        }

        if (globalSearchInput) {
            const headerSearchForm = globalSearchInput.closest('form');
            if (headerSearchForm) {
                headerSearchForm.addEventListener('submit', (event) => {
                    event.preventDefault();
                    const val = globalSearchInput.value || '';
                    if (catalogSearchInput) catalogSearchInput.value = val;
                    handleCatalogSearchInput(val, true);
                });
            }
            globalSearchInput.addEventListener('input', () => {
                const val = globalSearchInput.value || '';
                if (catalogSearchInput) catalogSearchInput.value = val;
                handleCatalogSearchInput(val, false);
            });
        }

        resetButtons.forEach((btn) => {
            btn.addEventListener('click', resetAllCatalogFilters);
        });

        if (openFilterBtn) openFilterBtn.addEventListener('click', () => setFilterPopup(true));
        if (closeFilterBtn) closeFilterBtn.addEventListener('click', () => setFilterPopup(false));
        if (applyFilterBtn) applyFilterBtn.addEventListener('click', () => setFilterPopup(false));
        if (filterBackdrop) filterBackdrop.addEventListener('click', () => setFilterPopup(false));

        if (sentinelEl && 'IntersectionObserver' in window) {
            const observer = new IntersectionObserver(
                (entries) => {
                    if (entries.some((entry) => entry.isIntersecting)) {
                        fetchCatalogBatch(true);
                    }
                },
                { rootMargin: '220px 0px' }
            );
            observer.observe(sentinelEl);
        }

        window.addEventListener('scroll', maybeAutoLoadIfShort, { passive: true });

        updateMobileFilterBadge();
        updateCatalogStatusUi();
        maybeAutoLoadIfShort();

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                setFilterPopup(false);
            }
        });
    }

    // -------------------------------------------------------------------------
    // Homepage Section Smooth Scroll Offset (#kategori, #tentang, #kemitraan, #kontak)
    // -------------------------------------------------------------------------
    function scrollToSectionById(sectionId) {
        const targetEl = document.getElementById(sectionId);
        if (!targetEl) return false;
        targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
        return true;
    }

    document.querySelectorAll('[data-nav-section]').forEach((link) => {
        link.addEventListener('click', (event) => {
            const sectionId = link.getAttribute('data-nav-section');
            if (!sectionId) return;
            const targetEl = document.getElementById(sectionId);
            if (targetEl) {
                event.preventDefault();
                scrollToSectionById(sectionId);
                if (window.history && window.history.replaceState) {
                    window.history.replaceState(null, '', `#${sectionId}`);
                }
            }
        });
    });

    if (window.location.hash) {
        const hashId = window.location.hash.slice(1);
        if (hashId && document.getElementById(hashId)) {
            setTimeout(() => scrollToSectionById(hashId), 80);
        }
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

    // Delegasi klik [data-add-cart] agar produk hasil infinite scroll otomatis berfungsi
    document.addEventListener('click', (event) => {
        const btn = event.target.closest('[data-add-cart]');
        if (!btn) return;

        event.preventDefault();
        event.stopPropagation();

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
    // -------------------------------------------------------------------------
    // Promo Page (/promo): Tab Filtering, Search & Custom Sorting
    // -------------------------------------------------------------------------
    const promoPage = document.getElementById('promoPage');

    if (promoPage) {
        const promoGrid = document.getElementById('promoListGrid');
        const promoCards = promoGrid ? Array.from(promoGrid.querySelectorAll('.promo-card')) : [];
        const promoTabs = Array.from(promoPage.querySelectorAll('[data-promo-filter]'));
        const promoSearchInput = document.getElementById('promoSearchInput');
        const promoEmptyState = document.getElementById('promoEmptyState');
        const promoResetBtn = document.getElementById('promoResetFilterBtn');

        const promoState = {
            category: promoPage.getAttribute('data-initial-category') || 'semua',
            query: promoPage.getAttribute('data-initial-query') || '',
            sort: promoPage.getAttribute('data-initial-sort') || 'segera-berakhir',
        };

        function renderPromoList() {
            const q = promoState.query.trim().toLowerCase();

            const matched = promoCards.filter((card) => {
                const cat = card.getAttribute('data-promo-category') || '';
                const searchable = card.getAttribute('data-promo-search') || '';
                const matchCat = promoState.category === 'semua' || cat === promoState.category;
                const matchQuery = q === '' || searchable.includes(q);
                return matchCat && matchQuery;
            });

            matched.sort((a, b) => {
                const endA = Number(a.getAttribute('data-promo-end') || 99);
                const endB = Number(b.getAttribute('data-promo-end') || 99);
                const newA = Number(a.getAttribute('data-promo-newest') || 99);
                const newB = Number(b.getAttribute('data-promo-newest') || 99);
                const titleA = a.getAttribute('data-promo-title') || '';
                const titleB = b.getAttribute('data-promo-title') || '';

                if (promoState.sort === 'terbaru') {
                    return newA - newB;
                }
                if (promoState.sort === 'nama-az') {
                    return titleA.localeCompare(titleB, 'id');
                }
                return endA - endB;
            });

            if (promoGrid) {
                matched.forEach((card) => promoGrid.appendChild(card));
            }

            const matchedSet = new Set(matched);
            promoCards.forEach((card) => {
                card.hidden = !matchedSet.has(card);
            });

            if (promoEmptyState) {
                promoEmptyState.hidden = matched.length > 0;
            }
        }

        function setPromoCategory(slug) {
            promoState.category = slug;
            promoTabs.forEach((tab) => {
                const active = tab.getAttribute('data-promo-filter') === slug;
                tab.classList.toggle('is-active', active);
                tab.setAttribute('aria-selected', String(active));
            });
            renderPromoList();
        }

        promoTabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                setPromoCategory(tab.getAttribute('data-promo-filter') || 'semua');
            });
        });

        if (promoSearchInput) {
            promoSearchInput.addEventListener('input', () => {
                promoState.query = promoSearchInput.value || '';
                renderPromoList();
            });
        }

        promoPage.addEventListener('custom-select:change', (event) => {
            const { id, value } = event.detail || {};
            if (id === 'promoSortSelect') {
                promoState.sort = value;
                renderPromoList();
            }
        });

        if (promoResetBtn) {
            promoResetBtn.addEventListener('click', () => {
                promoState.query = '';
                promoState.sort = 'segera-berakhir';
                if (promoSearchInput) promoSearchInput.value = '';
                setCustomSelectValue('promoSortSelect', 'segera-berakhir', false);
                setPromoCategory('semua');
            });
        }

        renderPromoList();
    }

    // -------------------------------------------------------------------------
    // Custom Modal Popup: Tanya Ketersediaan Produk & Tanya Informasi Promo
    // -------------------------------------------------------------------------
    const priModal = document.getElementById('productInquiryModal');
    const priBackdrop = document.getElementById('productInquiryBackdrop');
    const priCloseBtn = document.getElementById('closeProductInquiryModal');
    const priCancelBtn = document.getElementById('cancelProductInquiryBtn');
    const priSummaryTitle = document.getElementById('priSummaryTitle');
    const priSummaryPrice = document.getElementById('priSummaryPrice');
    const priSummaryMeta = document.getElementById('priSummaryMeta');
    const priBuyerNameInput = document.getElementById('priBuyerNameInput');
    const priQuestionInput = document.getElementById('priQuestionInput');
    const priFormError = document.getElementById('priFormError');
    const priSendBtn = document.getElementById('sendProductInquiryWaBtn');

    let activeProductInquiry = null;

    function setProductInquiryModal(open) {
        if (!priModal || !priBackdrop) return;
        priModal.classList.toggle('is-open', open);
        priBackdrop.classList.toggle('is-open', open);
        priModal.setAttribute('aria-hidden', String(!open));
        priBackdrop.setAttribute('aria-hidden', String(!open));
        document.body.style.overflow = open ? 'hidden' : '';
        if (!open && priFormError) {
            priFormError.hidden = true;
            if (priBuyerNameInput) priBuyerNameInput.classList.remove('is-invalid');
        }
    }

    document.querySelectorAll('[data-open-product-inquiry]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const name = btn.getAttribute('data-product-name') || 'Produk';
            const sku = btn.getAttribute('data-product-sku') || '';
            const meta = btn.getAttribute('data-product-meta') || '';
            const price = Number(btn.getAttribute('data-product-price') || 0);

            activeProductInquiry = { name, sku, meta, price };

            if (priSummaryTitle) priSummaryTitle.textContent = name;
            if (priSummaryPrice) priSummaryPrice.textContent = formatRupiah(price);
            if (priSummaryMeta) priSummaryMeta.textContent = [sku, meta].filter(Boolean).join(' · ');

            if (priBuyerNameInput && buyerNameInput && buyerNameInput.value.trim() !== '') {
                priBuyerNameInput.value = buyerNameInput.value.trim();
            }
            if (priQuestionInput && priQuestionInput.value.trim() === '') {
                priQuestionInput.value = `Apakah stok ${name} tersedia hari ini?`;
            }

            setProductInquiryModal(true);
        });
    });

    if (priSendBtn) {
        priSendBtn.addEventListener('click', () => {
            const name = priBuyerNameInput ? priBuyerNameInput.value.trim() : '';
            const question = priQuestionInput ? priQuestionInput.value.trim() : '';

            if (!name) {
                if (priBuyerNameInput) {
                    priBuyerNameInput.classList.add('is-invalid');
                    priBuyerNameInput.focus();
                }
                if (priFormError) {
                    priFormError.textContent = 'Mohon isi Nama Anda terlebih dahulu.';
                    priFormError.hidden = false;
                }
                return;
            }

            if (buyerNameInput) {
                buyerNameInput.value = name;
                saveBuyerToStorage();
            }

            const prodName = activeProductInquiry ? activeProductInquiry.name : 'Produk';
            const prodSku = activeProductInquiry ? activeProductInquiry.sku : '';
            const prodPrice = activeProductInquiry ? formatRupiah(activeProductInquiry.price) : '';
            const lines = [
                `Assalamu'alaikum Swalayan Sakinah Wagir, saya *${name}* ingin menanyakan ketersediaan produk:`,
                '',
                `• Produk: *${prodName}*`,
                prodSku ? `• SKU: ${prodSku}` : '',
                prodPrice ? `• Harga: ${prodPrice}` : '',
                question ? `• Pertanyaan: ${question}` : '',
                '',
                'Terima kasih.',
            ].filter(Boolean);

            const rawPhone = cartDrawer ? cartDrawer.getAttribute('data-wa-phone') || '6281234567890' : '6281234567890';
            const cleanPhone = rawPhone.replace(/[^0-9]/g, '') || '6281234567890';
            const waUrl = `https://wa.me/${cleanPhone}?text=${encodeURIComponent(lines.join('\n'))}`;

            window.open(waUrl, '_blank', 'noopener,noreferrer');
            setProductInquiryModal(false);
            showToast('Pertanyaan ketersediaan produk diarahkan ke WhatsApp.');
        });
    }

    if (priCloseBtn) priCloseBtn.addEventListener('click', () => setProductInquiryModal(false));
    if (priCancelBtn) priCancelBtn.addEventListener('click', () => setProductInquiryModal(false));
    if (priBackdrop) priBackdrop.addEventListener('click', () => setProductInquiryModal(false));

    // Promo Inquiry Modal
    const piModal = document.getElementById('promoInquiryModal');
    const piBackdrop = document.getElementById('promoInquiryBackdrop');
    const piCloseBtn = document.getElementById('closePromoInquiryModal');
    const piCancelBtn = document.getElementById('cancelPromoInquiryBtn');
    const piCategory = document.getElementById('piModalCategory');
    const piSummaryTitle = document.getElementById('piSummaryTitle');
    const piSummaryPill = document.getElementById('piSummaryPill');
    const piSummaryPeriod = document.getElementById('piSummaryPeriod');
    const piBuyerNameInput = document.getElementById('piBuyerNameInput');
    const piQuestionInput = document.getElementById('piQuestionInput');
    const piFormError = document.getElementById('piFormError');
    const piSendBtn = document.getElementById('sendPromoInquiryWaBtn');

    let activePromoInquiry = null;

    function setPromoInquiryModal(open) {
        if (!piModal || !piBackdrop) return;
        piModal.classList.toggle('is-open', open);
        piBackdrop.classList.toggle('is-open', open);
        piModal.setAttribute('aria-hidden', String(!open));
        piBackdrop.setAttribute('aria-hidden', String(!open));
        document.body.style.overflow = open ? 'hidden' : '';
        if (!open && piFormError) {
            piFormError.hidden = true;
            if (piBuyerNameInput) piBuyerNameInput.classList.remove('is-invalid');
        }
    }

    document.querySelectorAll('[data-open-promo-modal]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const title = btn.getAttribute('data-promo-title') || 'Promo Spesial';
            const category = btn.getAttribute('data-promo-category') || 'Promo Sakinah';
            const pill = btn.getAttribute('data-promo-pill') || '';
            const period = btn.getAttribute('data-promo-period') || '';

            activePromoInquiry = { title, category, pill, period };

            if (piCategory) piCategory.textContent = category.toUpperCase();
            if (piSummaryTitle) piSummaryTitle.textContent = title;
            if (piSummaryPill) piSummaryPill.textContent = pill;
            if (piSummaryPeriod) piSummaryPeriod.textContent = period;

            if (piBuyerNameInput && buyerNameInput && buyerNameInput.value.trim() !== '') {
                piBuyerNameInput.value = buyerNameInput.value.trim();
            }
            if (piQuestionInput && piQuestionInput.value.trim() === '') {
                piQuestionInput.value = `Apakah ${title} masih tersedia hari ini?`;
            }

            setPromoInquiryModal(true);
        });
    });

    if (piSendBtn) {
        piSendBtn.addEventListener('click', () => {
            const name = piBuyerNameInput ? piBuyerNameInput.value.trim() : '';
            const question = piQuestionInput ? piQuestionInput.value.trim() : '';

            if (!name) {
                if (piBuyerNameInput) {
                    piBuyerNameInput.classList.add('is-invalid');
                    piBuyerNameInput.focus();
                }
                if (piFormError) {
                    piFormError.textContent = 'Mohon isi Nama Anda terlebih dahulu.';
                    piFormError.hidden = false;
                }
                return;
            }

            if (buyerNameInput) {
                buyerNameInput.value = name;
                saveBuyerToStorage();
            }

            const promoTitle = activePromoInquiry ? activePromoInquiry.title : 'Promo Sakinah';
            const promoPeriod = activePromoInquiry ? activePromoInquiry.period : '';
            const lines = [
                `Assalamu'alaikum Swalayan Sakinah Wagir, saya *${name}* ingin bertanya tentang promo:`,
                '',
                `• Promo: *${promoTitle}*`,
                promoPeriod ? `• Periode: ${promoPeriod}` : '',
                question ? `• Pertanyaan: ${question}` : '',
                '',
                'Terima kasih.',
            ].filter(Boolean);

            const rawPhone = cartDrawer ? cartDrawer.getAttribute('data-wa-phone') || '6281234567890' : '6281234567890';
            const cleanPhone = rawPhone.replace(/[^0-9]/g, '') || '6281234567890';
            const waUrl = `https://wa.me/${cleanPhone}?text=${encodeURIComponent(lines.join('\n'))}`;

            window.open(waUrl, '_blank', 'noopener,noreferrer');
            setPromoInquiryModal(false);
            showToast('Pertanyaan promo diarahkan ke WhatsApp.');
        });
    }

    if (piCloseBtn) piCloseBtn.addEventListener('click', () => setPromoInquiryModal(false));
    if (piCancelBtn) piCancelBtn.addEventListener('click', () => setPromoInquiryModal(false));
    if (piBackdrop) piBackdrop.addEventListener('click', () => setPromoInquiryModal(false));

    const contactStoreBtn = document.getElementById('contactStoreBtn');
    if (contactStoreBtn) {
        contactStoreBtn.addEventListener('click', () => {
            showToast('Kontak WhatsApp toko belum dikonfirmasi (tampilan UI demo).');
        });
    }

    // Global Escape handler for drawers, modals & dropdowns
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            setMobileDrawer(false);
            setCartDrawer(false);
            setProductInquiryModal(false);
            setPromoInquiryModal(false);
            closeAllCustomSelects(null);
        }
    });
})();
