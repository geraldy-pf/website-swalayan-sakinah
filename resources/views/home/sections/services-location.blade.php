<section class="section-block section-block--compact-top">
    <div class="container">
        {{-- Layanan Toko --}}
        <div class="section-head">
            <div>
                <span class="section-eyebrow">LAYANAN TOKO</span>
                <h2 class="section-title">Belanja Lebih Praktis</h2>
                <p class="section-subtitle">Informasi layanan untuk membantu kebutuhan Anda.</p>
            </div>
        </div>

        <div class="service-grid">
            <article class="service-card">
                <span class="service-card__icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>
                    </svg>
                </span>
                <h3 class="service-card__title">Informasi Produk</h3>
                <p class="service-card__desc">Tanyakan produk dan kebutuhan belanja Anda.</p>
                <div class="service-card__status">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                    </svg>
                    <span>Belum dikonfirmasi</span>
                </div>
                <a href="#kontak" class="section-link service-card__link">
                    <span>Tanya Toko</span>
                    @include('partials.icon', ['name' => 'arrow-up-right', 'size' => 14])
                </a>
            </article>
        </div>

        {{-- Lokasi & Kontak --}}
        <div id="kontak" class="location-card">
            <div class="location-card__info">
                <span class="section-eyebrow">LOKASI &amp; KONTAK</span>
                <h2 class="location-card__title">Mampir ke Sakinah, Yuk!</h2>
                <p class="location-card__subtitle">Kami siap menyambut kebutuhan belanja keluarga Anda di Wagir.</p>

                <ul class="location-meta-list">
                    <li class="location-meta-list__item is-highlighted">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                        <span>Wagir, Kabupaten Malang, Jawa Timur</span>
                    </li>
                    <li class="location-meta-list__item">
                        <span>Alamat lengkap: menunggu konfirmasi toko</span>
                    </li>
                    <li class="location-meta-list__item">
                        <span>Jam buka: belum dikonfirmasi</span>
                    </li>
                    <li class="location-meta-list__item">
                        <span>WhatsApp: belum dikonfirmasi</span>
                    </li>
                </ul>

                <button type="button" class="btn btn-primary location-card__cta" id="contactStoreBtn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>
                    </svg>
                    <span>Hubungi Toko</span>
                </button>
            </div>

            <div class="location-card__map">
                <div class="map-placeholder">
                    <span class="map-placeholder__pin">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                    </span>
                    <strong class="map-placeholder__title">Temukan kami di Wagir</strong>
                    <p class="map-placeholder__desc">Lokasi peta akan tampil setelah alamat toko diverifikasi.</p>
                    <span class="map-placeholder__pill">
                        @include('partials.icon', ['name' => 'leaf', 'size' => 14])
                        <span>Swalayan Sakinah · Wagir, Malang</span>
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>
