<section class="quick-section">
    <div class="container">
        <p class="quick-section__label">Kebutuhan Anda, lebih dekat</p>

        <div class="quick-grid">
            @foreach ($quickActions as $item)
                <a href="{{ $item['href'] }}" class="quick-card">
                    <span class="quick-card__icon">
                        @include('partials.icon', ['name' => $item['icon'], 'size' => 20])
                    </span>
                    <span class="quick-card__body">
                        <strong>{{ $item['title'] }}</strong>
                        <span>{{ $item['subtitle'] }}</span>
                    </span>
                    <span class="quick-card__arrow">
                        @include('partials.icon', ['name' => 'chevron-right', 'size' => 16])
                    </span>
                </a>
            @endforeach
        </div>

        <div class="info-banner">
            <div class="info-banner__media">
                <img src="{{ asset('images/hero-produce.jpg') }}" alt="Produk segar Swalayan Sakinah">
            </div>
            <div class="info-banner__content">
                <span class="info-banner__eyebrow">INFORMASI SAKINAH · DEMO</span>
                <h2 class="info-banner__title">Belanja Nyaman Bersama Keluarga</h2>
                <p class="info-banner__desc">Kebutuhan sehari-hari, lebih dekat.</p>
            </div>
            <div class="info-banner__action">
                <a href="{{ route('products.index') }}" class="btn btn-primary">
                    <span>Jelajahi Produk</span>
                    @include('partials.icon', ['name' => 'arrow-up-right', 'size' => 15])
                </a>
            </div>
        </div>
    </div>
</section>
