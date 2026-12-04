<section id="produk" class="section-block section-block--mint">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="section-eyebrow">PILIHAN UNTUK ANDA</span>
                <h2 class="section-title">Temukan Kebutuhan Anda</h2>
                <p class="section-subtitle">Pilihan sehari-hari untuk keluarga tersayang.</p>
            </div>
            <a href="#produk" class="section-link" data-jump-filter="semua">
                <span>Lihat Semua Produk</span>
                @include('partials.icon', ['name' => 'arrow-up-right', 'size' => 15])
            </a>
        </div>

        <div class="filter-bar">
            <div class="filter-pills" role="tablist" aria-label="Filter kategori produk">
                <button type="button" class="filter-pill is-active" data-filter="semua" role="tab" aria-selected="true">Semua</button>
                <button type="button" class="filter-pill" data-filter="sembako" role="tab" aria-selected="false">Sembako</button>
                <button type="button" class="filter-pill" data-filter="buah-sayur" role="tab" aria-selected="false">Buah &amp; Sayuran</button>
                <button type="button" class="filter-pill" data-filter="frozen-food" role="tab" aria-selected="false">Frozen Food</button>
                <button type="button" class="filter-pill" data-filter="susu" role="tab" aria-selected="false">Susu</button>
                <button type="button" class="filter-pill filter-pill--promo" data-filter="promo" role="tab" aria-selected="false">
                    @include('partials.icon', ['name' => 'percent', 'size' => 14])
                    <span>Promo Saja</span>
                </button>
            </div>

            <div class="demo-note">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/>
                </svg>
                <span>Harga contoh demonstrasi</span>
            </div>
        </div>

        <div class="product-grid" id="productGrid">
            @foreach ($products as $product)
                <article
                    class="product-card"
                    data-category="{{ $product['category'] }}"
                    data-promo="{{ $product['is_promo'] ? 'true' : 'false' }}"
                    data-name="{{ strtolower($product['name'] . ' ' . $product['meta'] . ' ' . $product['category_label']) }}"
                >
                    <div class="product-card__media">
                        @if ($product['discount_badge'])
                            <span class="discount-badge discount-badge--{{ $product['badge_tone'] }}">
                                {{ $product['discount_badge'] }}
                            </span>
                        @endif

                        <button
                            type="button"
                            class="product-add-btn"
                            aria-label="Tambah {{ $product['name'] }} ke daftar belanja"
                            data-add-cart
                            data-id="{{ $product['id'] }}"
                            data-name="{{ $product['name'] }}"
                            data-price="{{ $product['price'] }}"
                            data-meta="{{ $product['meta'] }}"
                        >
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14"/><path d="M12 5v14"/>
                            </svg>
                        </button>

                        <img src="{{ asset($product['image']) }}" alt="{{ $product['name'] }}" loading="lazy">
                    </div>

                    <div class="product-card__body">
                        <span class="product-card__meta">{{ $product['meta'] }}</span>
                        <h3 class="product-card__title">{{ $product['name'] }}</h3>

                        <div class="product-card__price-row">
                            <strong class="product-card__price">Rp {{ number_format($product['price'], 0, ',', '.') }}</strong>
                            @if ($product['original_price'])
                                <span class="product-card__old-price">Rp {{ number_format($product['original_price'], 0, ',', '.') }}</span>
                            @endif
                        </div>

                        <p class="product-card__caption">Harga contoh demonstrasi</p>

                        <a
                            href="#kontak"
                            class="product-card__detail-link"
                            data-product-detail="{{ $product['name'] }}"
                        >
                            <span>Lihat Detail</span>
                            @include('partials.icon', ['name' => 'arrow-right', 'size' => 14])
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="product-empty-state" id="productEmptyState" hidden>
            <p>Produk yang Anda cari belum ditemukan pada filter saat ini.</p>
            <button type="button" class="btn btn-outline" id="resetFilterBtn">Tampilkan Semua Produk</button>
        </div>

        <div class="product-section-footer">
            <a href="#kategori" class="btn btn-white-outline">
                <span>Jelajahi Lebih Banyak Produk</span>
                @include('partials.icon', ['name' => 'arrow-right', 'size' => 15])
            </a>
            <p class="product-disclaimer">
                Gambar produk adalah ilustrasi. Harga dan promo merupakan data contoh, bukan penawaran resmi toko.
            </p>
        </div>
    </div>
</section>
