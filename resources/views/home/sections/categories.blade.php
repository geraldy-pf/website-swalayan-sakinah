<section id="kategori" class="section-block">
    <div class="container">
        <div class="section-head">
            <div>
                <span class="section-eyebrow">KATEGORI BELANJA</span>
                <h2 class="section-title">Belanja Sesuai Kebutuhan</h2>
                <p class="section-subtitle">Dari kebutuhan dapur hingga perawatan keluarga, semua ada.</p>
            </div>
            <a href="{{ route('products.index') }}" class="section-link">
                <span>Lihat Semua Produk</span>
                @include('partials.icon', ['name' => 'arrow-up-right', 'size' => 15])
            </a>
        </div>

        <div class="category-grid">
            @foreach ($categories as $category)
                <a href="{{ route('products.index', ['kategori' => $category['filter']]) }}" class="category-card">
                    <div class="category-card__media" style="background-color: {{ $category['bg'] }};">
                        <img src="{{ asset($category['image']) }}" alt="{{ $category['title'] }}" loading="lazy">
                    </div>
                    <div class="category-card__body">
                        <div class="category-card__title-row">
                            <span class="category-card__icon">
                                @include('partials.icon', ['name' => $category['icon'], 'size' => 15])
                            </span>
                            <h3>{{ $category['title'] }}</h3>
                        </div>
                        <p class="category-card__desc">{{ $category['subtitle'] }}</p>
                        <div class="category-card__foot">
                            <span>Jelajahi Kategori</span>
                            @include('partials.icon', ['name' => 'arrow-up-right', 'size' => 15])
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
