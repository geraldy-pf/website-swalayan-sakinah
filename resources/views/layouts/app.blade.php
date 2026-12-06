<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Swalayan Sakinah Wagir — Dekat di Hati, Hemat Setiap Hari')</title>
    <meta name="description" content="Temukan kebutuhan sehari-hari dalam satu tempat. Pilihan belanja keluarga yang praktis, nyaman, dan dekat dengan masyarakat Wagir, Kabupaten Malang.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/sakinah.css') }}?v={{ filemtime(public_path('css/sakinah.css')) }}">
    @stack('styles')
</head>
<body id="top">
    {{-- Header Terpisah --}}
    @include('partials.header')

    {{-- Main Content Terpisah --}}
    <main id="main-content" class="site-main">
        @yield('content')
    </main>

    {{-- Footer Terpisah --}}
    @include('partials.footer')

    {{-- Drawer Keranjang Belanja & Pemesanan WhatsApp --}}
    <div class="cart-drawer-backdrop" id="cartDrawerBackdrop" aria-hidden="true"></div>
    <aside
        class="cart-drawer"
        id="cartDrawer"
        aria-label="Keranjang Belanja"
        aria-hidden="true"
        data-wa-phone="{{ config('sakinah.whatsapp', '6281234567890') }}"
    >
        <div class="cart-drawer__header">
            <div>
                <h2 class="cart-drawer__title">Keranjang Belanja</h2>
                <p class="cart-drawer__subtitle">Pesan langsung via WhatsApp tanpa login</p>
            </div>
            <button type="button" class="icon-btn" id="closeCartDrawer" aria-label="Tutup keranjang belanja">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>

        <div class="cart-drawer__body" id="cartDrawerBody">
            <div class="cart-empty-state" id="cartEmptyState">
                <div class="cart-empty-state__icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m15 11-1 9"/><path d="m19 11-4-7"/><path d="M2 11h20"/><path d="m3.5 11 1.6 7.4a2 2 0 0 0 2 1.6h9.8a2 2 0 0 0 2-1.6l1.7-7.4"/><path d="m4.5 15.5h15"/><path d="m5 11 4-7"/><path d="m9 11 1 9"/></svg>
                </div>
                <p class="cart-empty-state__title">Keranjang belanja masih kosong</p>
                <p class="cart-empty-state__desc">Klik tombol <strong>+</strong> pada produk untuk menambahkan barang ke keranjang.</p>
            </div>

            <div class="cart-content-wrap" id="cartContentWrap" hidden>
                <div class="cart-items-head">
                    <span class="cart-items-head__label">Daftar Barang</span>
                    <button type="button" class="cart-clear-btn" id="clearCartBtn">Kosongkan</button>
                </div>

                <ul class="cart-items-list" id="cartItemsList"></ul>

                <div class="cart-buyer-box" id="cartBuyerBox">
                    <div class="cart-buyer-box__head">
                        <h3 class="cart-buyer-box__title">Data Pemesan &amp; Pengiriman</h3>
                        <span class="cart-saved-badge">Tersimpan otomatis</span>
                    </div>

                    <div class="cart-field">
                        <label class="cart-field__label" for="buyerNameInput">Nama Lengkap <span class="is-required">*</span></label>
                        <input
                            type="text"
                            id="buyerNameInput"
                            class="cart-field__input"
                            placeholder="Contoh: Ibu Siti / Budi"
                            autocomplete="name"
                        >
                    </div>

                    <div class="cart-field">
                        <label class="cart-field__label" for="buyerAddressInput">Alamat Lengkap <span class="is-required">*</span></label>
                        <textarea
                            id="buyerAddressInput"
                            class="cart-field__input cart-field__textarea"
                            rows="2"
                            placeholder="Dusun, RT/RW, Desa, patokan rumah..."
                            autocomplete="street-address"
                        ></textarea>
                    </div>

                    <div class="cart-field">
                        <label class="cart-field__label" for="buyerMapsInput">Link / Lokasi Google Maps <span class="cart-field__opt">(Opsional)</span></label>
                        <div class="cart-maps-row">
                            <input
                                type="text"
                                id="buyerMapsInput"
                                class="cart-field__input"
                                placeholder="Tempel link Google Maps..."
                            >
                            <button type="button" class="btn btn-outline cart-gps-btn" id="useCurrentLocationBtn" title="Isi otomatis dari GPS perangkat">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
                                    <circle cx="12" cy="10" r="3"/>
                                </svg>
                                <span>GPS</span>
                            </button>
                        </div>
                    </div>

                    <p class="cart-form-error" id="cartFormError" hidden></p>
                </div>
            </div>
        </div>

        <div class="cart-drawer__footer">
            <div class="cart-total-row">
                <span>Total Belanja</span>
                <strong id="cartTotalAmount">Rp 0</strong>
            </div>
            <button type="button" class="btn btn-primary btn-block" id="cartOrderWaBtn" disabled>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>
                <span>Pesan Sekarang via WhatsApp</span>
            </button>
        </div>
    </aside>

    {{-- Toast Notifikasi --}}
    <div class="toast-notice" id="toastNotice" role="status" aria-live="polite"></div>

    <script src="{{ asset('js/sakinah.js') }}?v={{ filemtime(public_path('js/sakinah.js')) }}"></script>
    @stack('scripts')
</body>
</html>
