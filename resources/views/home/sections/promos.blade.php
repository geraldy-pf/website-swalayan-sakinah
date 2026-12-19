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
                <a href="{{ route('promos.index') }}" class="btn btn-primary">
                    <span>Lihat Semua Promo</span>
                    @include('partials.icon', ['name' => 'arrow-up-right', 'size' => 15])
                </a>
            </div>
        </div>

        <div class="promo-grid">
            @foreach ($promos as $promo)
                @include('partials.promo-card', ['promo' => $promo])
            @endforeach
        </div>
    </div>
</section>
