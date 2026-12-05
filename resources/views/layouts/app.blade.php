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

    <link rel="stylesheet" href="{{ asset('css/sakinah.css') }}">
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

    {{-- Drawer Daftar Belanja Ringan (UI Interaktif) --}}
    <div class="cart-drawer-backdrop" id="cartDrawerBackdrop" aria-hidden="true"></div>
    <aside class="cart-drawer" id="cartDrawer" aria-label="Daftar Belanja" aria-hidden="true">
        <div class="cart-drawer__header">
            <div>
                <h2 class="cart-drawer__title">Daftar Belanja</h2>
                <p class="cart-drawer__subtitle">Simulasi catatan belanja Anda</p>
            </div>
            <button type="button" class="icon-btn" id="closeCartDrawer" aria-label="Tutup daftar belanja">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>
        <div class="cart-drawer__body" id="cartDrawerBody">
            <div class="cart-empty-state" id="cartEmptyState">
                <div class="cart-empty-state__icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m15 11-1 9"/><path d="m19 11-4-7"/><path d="M2 11h20"/><path d="m3.5 11 1.6 7.4a2 2 0 0 0 2 1.6h9.8a2 2 0 0 0 2-1.6l1.7-7.4"/><path d="m4.5 15.5h15"/><path d="m5 11 4-7"/><path d="m9 11 1 9"/></svg>
                </div>
                <p class="cart-empty-state__title">Daftar belanja masih kosong</p>
                <p class="cart-empty-state__desc">Klik tombol <strong>+</strong> pada produk untuk menambahkan ke catatan belanja.</p>
            </div>
            <ul class="cart-items-list" id="cartItemsList"></ul>
        </div>
        <div class="cart-drawer__footer">
            <div class="cart-total-row">
                <span>Perkiraan Total</span>
                <strong id="cartTotalAmount">Rp 0</strong>
            </div>
            <a href="{{ route('home') }}#kontak" class="btn btn-primary btn-block" id="cartContactBtn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>
                <span>Tanyakan Ketersediaan</span>
            </a>
        </div>
    </aside>

    {{-- Toast Notifikasi --}}
    <div class="toast-notice" id="toastNotice" role="status" aria-live="polite"></div>

    <script src="{{ asset('js/sakinah.js') }}"></script>
    @stack('scripts')
</body>
</html>
