@php
    $homeUrl = route('home');
    $productsUrl = route('products.index');
@endphp

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            {{-- Brand Column --}}
            <div class="footer-brand">
                <a href="{{ $homeUrl }}" class="footer-brand__logo">
                    <span class="footer-brand__mark" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m15 11-1 9"/>
                            <path d="m19 11-4-7"/>
                            <path d="M2 11h20"/>
                            <path d="m3.5 11 1.6 7.4a2 2 0 0 0 2 1.6h9.8a2 2 0 0 0 2-1.6l1.7-7.4"/>
                            <path d="m4.5 15.5h15"/>
                            <path d="m5 11 4-7"/>
                            <path d="m9 11 1 9"/>
                        </svg>
                    </span>
                    <span class="footer-brand__name">Swalayan Sakinah</span>
                </a>
                <p class="footer-brand__desc">
                    Toko kebutuhan harian keluarga Wagir. Pilihan praktis, pelayanan ramah, dan dekat dengan masyarakat.
                </p>
                <p class="footer-brand__tagline">Dekat di hati, hemat setiap hari.</p>
            </div>

            {{-- Column 2: Jelajahi Sakinah --}}
            <div class="footer-col">
                <h3 class="footer-col__title">Jelajahi Sakinah</h3>
                <ul class="footer-links">
                    <li><a href="{{ $homeUrl }}">Beranda</a></li>
                    <li><a href="{{ $productsUrl }}">Produk</a></li>
                    <li><a href="{{ route('promos.index') }}">Promo</a></li>
                    <li><a href="{{ $homeUrl }}#tentang">Tentang Kami</a></li>
                    <li><a href="{{ $homeUrl }}#kemitraan">Kemitraan</a></li>
                    <li><a href="{{ $homeUrl }}#kontak">Kontak</a></li>
                </ul>
            </div>

            {{-- Column 3: Kategori Belanja --}}
            <div class="footer-col">
                <h3 class="footer-col__title">Kategori Belanja</h3>
                <ul class="footer-links">
                    <li><a href="{{ route('products.index', ['kategori' => 'sembako']) }}">Sembako &amp; Kebutuhan Dapur</a></li>
                    <li><a href="{{ route('products.index', ['kategori' => 'buah-sayur']) }}">Buah &amp; Sayuran</a></li>
                    <li><a href="{{ route('products.index', ['kategori' => 'frozen-food']) }}">Frozen Food</a></li>
                    <li><a href="{{ route('products.index', ['kategori' => 'susu']) }}">Susu &amp; Produk Olahan</a></li>
                    <li><a href="{{ $homeUrl }}#kategori">Ibu, Bayi &amp; Anak</a></li>
                </ul>
            </div>

            {{-- Column 4: Temui Kami --}}
            <div class="footer-col">
                <h3 class="footer-col__title">Temui Kami</h3>
                <ul class="footer-contact-list">
                    <li>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                        <span>Wagir, Kabupaten Malang, Jawa Timur</span>
                    </li>
                    <li>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"/>
                            <polyline points="12 6 12 12 16 14"/>
                        </svg>
                        <span>Jam buka belum dikonfirmasi</span>
                    </li>
                </ul>
                <a href="{{ $homeUrl }}#kontak" class="btn btn-gold footer-cta">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>
                    </svg>
                    <span>Hubungi Toko</span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>
                </a>
            </div>
        </div>

        <div class="footer-bottom">
            <p class="footer-bottom__copy">&copy; 2026 Swalayan Sakinah Wagir. Seluruh hak cipta dilindungi.</p>
            <a href="{{ $homeUrl }}" class="footer-bottom__manage">
                <span>Kelola Website</span>
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>
            </a>
        </div>
    </div>
</footer>
