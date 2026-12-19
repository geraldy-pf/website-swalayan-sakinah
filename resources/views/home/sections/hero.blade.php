<section class="hero-section">
    <div class="container hero-grid">
        <div class="hero-content">
            <div class="location-pill">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
                    <circle cx="12" cy="10" r="3"/>
                </svg>
                <span>Wagir, Kabupaten Malang</span>
            </div>

            <h1 class="hero-title">
                Belanja Kebutuhan Keluarga
                <span class="hero-title__highlight">Lebih Mudah</span>
                di Sakinah.
            </h1>

            <p class="hero-subtitle">
                Temukan kebutuhan sehari-hari dalam satu tempat. Pilihan belanja keluarga yang praktis, nyaman, dan dekat dengan masyarakat Wagir.
            </p>

            <div class="hero-actions">
                <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">
                    @include('partials.icon', ['name' => 'basket', 'size' => 18])
                    <span>Jelajahi Produk</span>
                    @include('partials.icon', ['name' => 'arrow-up-right', 'size' => 16])
                </a>
                <a href="{{ route('promos.index') }}" class="btn btn-outline btn-lg">
                    @include('partials.icon', ['name' => 'percent', 'size' => 17])
                    <span>Lihat Promo</span>
                </a>
            </div>

            <div class="hero-trust">
                <div class="hero-trust__item">
                    <span class="hero-trust__icon">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/>
                            <path d="m9 12 2 2 4-4"/>
                        </svg>
                    </span>
                    <div>
                        <strong>Pelayanan Amanah</strong>
                        <span>Ramah untuk semua</span>
                    </div>
                </div>

                <div class="hero-trust__item">
                    <span class="hero-trust__icon">
                        @include('partials.icon', ['name' => 'leaf', 'size' => 15])
                    </span>
                    <div>
                        <strong>Pilihan Keluarga</strong>
                        <span>Kebutuhan sehari-hari</span>
                    </div>
                </div>

                <div class="hero-trust__item">
                    <span class="hero-trust__icon">
                        @include('partials.icon', ['name' => 'heart', 'size' => 15])
                    </span>
                    <div>
                        <strong>Dekat &amp; Bersahabat</strong>
                        <span>Untuk warga Wagir</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="hero-visual">
            <div class="hero-card">
                <img
                    src="{{ asset('images/hero-produce.jpg') }}"
                    alt="Sayuran dan buah segar di Swalayan Sakinah Wagir"
                    class="hero-card__img"
                >
                <div class="hero-card__badge">
                    <span class="status-dot" aria-hidden="true"></span>
                    <span>SEGAR UNTUK KELUARGA ANDA</span>
                </div>

                <a href="#kategori" class="hero-card__overlay">
                    <span class="hero-card__overlay-icon">
                        @include('partials.icon', ['name' => 'basket', 'size' => 20])
                    </span>
                    <span class="hero-card__overlay-text">
                        <strong>Satu tempat, beragam kebutuhan.</strong>
                        <span>Dari dapur hingga kebutuhan keluarga.</span>
                    </span>
                    <span class="hero-card__overlay-arrow">
                        @include('partials.icon', ['name' => 'arrow-up-right', 'size' => 17])
                    </span>
                </a>
            </div>
        </div>
    </div>
</section>
