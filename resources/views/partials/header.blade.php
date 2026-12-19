@php
    $isHome = request()->routeIs('home');
    $isProducts = request()->routeIs('products.*');
    $isPromos = request()->routeIs('promos.*');
    $homeUrl = route('home');
    $productsUrl = route('products.index');
    $promosUrl = route('promos.index');
@endphp

<header class="site-header">
    {{-- Top Announcement Bar --}}
    <div class="topbar">
        <div class="container topbar__inner">
            <div class="topbar__left">
                <svg class="topbar__icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
                    <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
                </svg>
                <div class="topbar__marquee" id="topbarMarquee">
                    <div class="topbar__track">
                        <span class="topbar__text" id="topbarText">Selamat datang di Swalayan Sakinah Wagir. Dekat di hati, hemat setiap hari.</span>
                        <span class="topbar__text topbar__text--clone" aria-hidden="true">Selamat datang di Swalayan Sakinah Wagir. Dekat di hati, hemat setiap hari.</span>
                    </div>
                    <span class="topbar__ellipsis" aria-hidden="true">...</span>
                </div>
            </div>
            <div class="topbar__right">
                <span class="topbar__location">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
                        <circle cx="12" cy="10" r="3"/>
                    </svg>
                    Wagir, Kab. Malang
                </span>
                <span class="topbar__divider" aria-hidden="true">|</span>
                <a href="{{ $homeUrl }}#kontak" class="topbar__link">
                    Info Toko
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
                </a>
            </div>
        </div>
    </div>

    {{-- Main Navigation Bar --}}
    <div class="navbar">
        <div class="container navbar__inner">
            <a href="{{ $homeUrl }}" class="brand" aria-label="Beranda Swalayan Sakinah">
                <span class="brand__mark" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m15 11-1 9"/>
                        <path d="m19 11-4-7"/>
                        <path d="M2 11h20"/>
                        <path d="m3.5 11 1.6 7.4a2 2 0 0 0 2 1.6h9.8a2 2 0 0 0 2-1.6l1.7-7.4"/>
                        <path d="m4.5 15.5h15"/>
                        <path d="m5 11 4-7"/>
                        <path d="m9 11 1 9"/>
                    </svg>
                    <span class="brand__dot"></span>
                </span>
                <span class="brand__text">
                    <strong class="brand__name">Swalayan Sakinah</strong>
                    <span class="brand__tagline">DEKAT DI HATI. HEMAT SETIAP HARI.</span>
                </span>
            </a>

            <nav class="nav-menu" aria-label="Navigasi utama">
                <a href="{{ $homeUrl }}" class="nav-menu__link {{ $isHome ? 'is-active' : '' }}">Beranda</a>
                <a href="{{ $productsUrl }}" class="nav-menu__link {{ $isProducts ? 'is-active' : '' }}">Produk</a>
                <a href="{{ $homeUrl }}#kategori" class="nav-menu__link" data-nav-section="kategori">Kategori</a>
                <a href="{{ $promosUrl }}" class="nav-menu__link {{ $isPromos ? 'is-active' : '' }}">Promo</a>
                <a href="{{ $homeUrl }}#tentang" class="nav-menu__link" data-nav-section="tentang">Tentang Kami</a>
                <a href="{{ $homeUrl }}#kemitraan" class="nav-menu__link" data-nav-section="kemitraan">Kemitraan</a>
                <a href="{{ $homeUrl }}#kontak" class="nav-menu__link" data-nav-section="kontak">Kontak</a>
            </nav>

            <div class="navbar__actions">
                <button type="button" class="cart-trigger" id="openCartDrawer" aria-label="Buka daftar belanja">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m15 11-1 9"/>
                        <path d="m19 11-4-7"/>
                        <path d="M2 11h20"/>
                        <path d="m3.5 11 1.6 7.4a2 2 0 0 0 2 1.6h9.8a2 2 0 0 0 2-1.6l1.7-7.4"/>
                        <path d="m4.5 15.5h15"/>
                        <path d="m5 11 4-7"/>
                        <path d="m9 11 1 9"/>
                    </svg>
                    <span class="cart-trigger__badge" id="cartCountBadge" hidden>0</span>
                </button>

                <a href="{{ $homeUrl }}#kontak" class="btn btn-primary btn-whatsapp-header">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>
                    </svg>
                    <span>WhatsApp</span>
                </a>

                <button type="button" class="hamburger-btn" id="mobileMenuToggle" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobileDrawer">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="4" x2="20" y1="6" y2="6"/>
                        <line x1="4" x2="20" y1="12" y2="12"/>
                        <line x1="4" x2="20" y1="18" y2="18"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Secondary Category & Search Bar --}}
    <div class="subbar">
        <div class="container subbar__inner">
            <div class="subbar__links">
                <a href="{{ $homeUrl }}#kategori" class="subbar__item subbar__item--primary">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect width="7" height="7" x="3" y="3" rx="1"/>
                        <rect width="7" height="7" x="14" y="3" rx="1"/>
                        <rect width="7" height="7" x="14" y="14" rx="1"/>
                        <rect width="7" height="7" x="3" y="14" rx="1"/>
                    </svg>
                    <span>Kategori Belanja</span>
                </a>
                <span class="subbar__divider" aria-hidden="true"></span>
                <a href="{{ route('products.index', ['kategori' => 'sembako']) }}" class="subbar__item subbar__item--desktop">Sembako</a>
                <a href="{{ route('products.index', ['kategori' => 'buah-sayur']) }}" class="subbar__item subbar__item--desktop">Buah &amp; Sayur</a>
                <a href="{{ route('products.index', ['kategori' => 'frozen-food']) }}" class="subbar__item subbar__item--desktop">Frozen Food</a>
                <a href="{{ route('products.index', ['kategori' => 'susu']) }}" class="subbar__item subbar__item--desktop">Susu</a>
                <a href="{{ $homeUrl }}#kategori" class="subbar__item subbar__item--desktop">Ibu, Bayi &amp; Anak</a>
                <a href="{{ route('products.index', ['kategori' => 'perawatan']) }}" class="subbar__item subbar__item--desktop">Perawatan Diri</a>
                <a href="{{ $promosUrl }}" class="subbar__item subbar__item--promo">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z"/>
                        <path d="m15 9-6 6"/>
                        <path d="M9 9h.01"/>
                        <path d="M15 15h.01"/>
                    </svg>
                    <span>Promo</span>
                </a>
            </div>

            <form action="{{ $productsUrl }}" method="GET" class="search-box" role="search">
                <svg class="search-box__icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="m21 21-4.3-4.3"/>
                </svg>
                <input
                    type="search"
                    name="q"
                    id="globalSearchInput"
                    class="search-box__input"
                    value="{{ request('q', '') }}"
                    placeholder="Cari kebutuhan Anda..."
                    aria-label="Cari kebutuhan Anda"
                    autocomplete="off"
                >
            </form>
        </div>
    </div>

    {{-- Mobile Navigation Drawer --}}
    <div class="mobile-drawer-backdrop" id="mobileDrawerBackdrop" aria-hidden="true"></div>
    <div class="mobile-drawer" id="mobileDrawer" aria-hidden="true">
        <div class="mobile-drawer__head">
            <span class="mobile-drawer__title">Menu Navigasi</span>
            <button type="button" class="icon-btn" id="mobileMenuClose" aria-label="Tutup menu">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>
        <nav class="mobile-drawer__nav" aria-label="Navigasi mobile">
            <a href="{{ $homeUrl }}" class="mobile-drawer__link {{ $isHome ? 'is-active' : '' }}">Beranda</a>
            <a href="{{ $productsUrl }}" class="mobile-drawer__link {{ $isProducts ? 'is-active' : '' }}">Produk</a>
            <a href="{{ $homeUrl }}#kategori" class="mobile-drawer__link">Kategori Belanja</a>
            <a href="{{ $promosUrl }}" class="mobile-drawer__link {{ $isPromos ? 'is-active' : '' }}">Promo Spesial</a>
            <a href="{{ $homeUrl }}#tentang" class="mobile-drawer__link">Tentang Kami</a>
            <a href="{{ $homeUrl }}#kemitraan" class="mobile-drawer__link">Kemitraan UMKM</a>
            <a href="{{ $homeUrl }}#kontak" class="mobile-drawer__link">Lokasi &amp; Kontak</a>
        </nav>
        <div class="mobile-drawer__foot">
            <div class="mobile-drawer__loc">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                <span>Wagir, Kabupaten Malang</span>
            </div>
            <a href="{{ $homeUrl }}#kontak" class="btn btn-primary btn-block mobile-drawer__cta">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>
                <span>Hubungi Toko via WhatsApp</span>
            </a>
        </div>
    </div>
</header>
