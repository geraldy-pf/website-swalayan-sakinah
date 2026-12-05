<section id="promo" class="section-block">
    <div class="container">
        <div class="promo-header-box">
            <div class="promo-header-box__text">
                <span class="promo-header-box__eyebrow">
                    @include('partials.icon', ['name' => 'percent', 'size' => 14])
                    <span>PROMO &amp; PENAWARAN SPESIAL</span>
                </span>
                <h2 class="promo-header-box__title">Hemat Lebih, Senyum Lebih.</h2>
                <p class="promo-header-box__desc">Temukan inspirasi belanja hemat untuk kebutuhan keluarga.</p>
            </div>
            <div class="promo-header-box__action">
                <a href="{{ route('products.index', ['promo' => 1]) }}" class="btn btn-primary">
                    <span>Lihat Semua Promo</span>
                    @include('partials.icon', ['name' => 'arrow-up-right', 'size' => 15])
                </a>
            </div>
        </div>

        <div class="promo-grid">
            @foreach ($promos as $promo)
                <article class="promo-card">
                    <div class="promo-card__banner promo-card__banner--{{ $promo['theme'] }}">
                        <div class="promo-card__banner-copy">
                            <span class="promo-card__tag">{{ $promo['tag'] }}</span>
                            <h3 class="promo-card__headline">{{ $promo['headline'] }}</h3>
                            <span class="promo-card__pill">{{ $promo['pill'] }}</span>
                        </div>
                        <div class="promo-card__banner-media">
                            <img src="{{ asset($promo['image']) }}" alt="{{ $promo['title'] }}" loading="lazy">
                        </div>
                        <span class="promo-card__watermark">ILUSTRASI PROMO</span>
                    </div>

                    <div class="promo-card__body">
                        <span class="promo-card__meta">{{ $promo['meta'] }}</span>
                        <h4 class="promo-card__title">{{ $promo['title'] }}</h4>
                        <p class="promo-card__desc">{{ $promo['description'] }}</p>
                        <span class="promo-card__period">{{ $promo['period'] }}</span>

                        <a href="#produk" class="promo-card__foot" data-jump-filter="promo">
                            <span>Lihat Detail Promo</span>
                            @include('partials.icon', ['name' => 'arrow-up-right', 'size' => 15])
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
