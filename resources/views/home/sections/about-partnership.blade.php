<section id="tentang" class="section-block section-block--compact-top">
    <div class="container">
        <div class="feature-split-grid">
            {{-- Card Tentang Kami --}}
            <article class="about-card">
                <div class="about-card__content">
                    <span class="section-eyebrow">KENAL LEBIH DEKAT</span>
                    <h2 class="about-card__title">Tentang Swalayan Sakinah</h2>
                    <p class="about-card__desc">
                        Teman belanja keluarga di Wagir yang mengutamakan kenyamanan, pilihan produk halal, harga bersahabat, dan pelayanan yang amanah.
                    </p>

                    <div class="about-points">
                        <div class="about-point">
                            <span class="about-point__icon">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/>
                                    <path d="m9 12 2 2 4-4"/>
                                </svg>
                            </span>
                            <span>Pelayanan amanah</span>
                        </div>
                        <div class="about-point">
                            <span class="about-point__icon">
                                @include('partials.icon', ['name' => 'leaf', 'size' => 14])
                            </span>
                            <span>Pilihan produk halal</span>
                        </div>
                        <div class="about-point">
                            <span class="about-point__icon">
                                @include('partials.icon', ['name' => 'heart', 'size' => 14])
                            </span>
                            <span>Harga bersahabat</span>
                        </div>
                        <div class="about-point">
                            <span class="about-point__icon">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>
                                </svg>
                            </span>
                            <span>Dekat warga Wagir</span>
                        </div>
                    </div>

                    <a href="#kontak" class="section-link">
                        <span>Cerita Sakinah</span>
                        @include('partials.icon', ['name' => 'arrow-up-right', 'size' => 15])
                    </a>
                </div>
                <div class="about-card__media">
                    <img src="{{ asset('images/store-aisle.jpg') }}" alt="Lorong belanja Swalayan Sakinah" loading="lazy">
                </div>
            </article>

            {{-- Card Kemitraan UMKM --}}
            <article id="kemitraan" class="partner-card">
                <div class="partner-card__content">
                    <span class="partner-card__eyebrow">BERSAMA UMKM LOKAL</span>
                    <h2 class="partner-card__title">Produk Lokal, Kebanggaan Kita.</h2>
                    <p class="partner-card__desc">
                        Punya produk lokal? Mari perkenalkan kepada lebih banyak keluarga bersama Sakinah.
                    </p>
                    <a href="#kontak" class="btn btn-gold">
                        <span>Ajukan Kemitraan</span>
                        @include('partials.icon', ['name' => 'arrow-up-right', 'size' => 15])
                    </a>
                </div>
                <div class="partner-card__media">
                    <img src="{{ asset('images/healthy-bowl.jpg') }}" alt="Produk lokal UMKM bersama Swalayan Sakinah" loading="lazy">
                </div>
            </article>
        </div>
    </div>
</section>
