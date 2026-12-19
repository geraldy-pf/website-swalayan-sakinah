@extends('layouts.app')

@section('title', $product['name'] . ' — Swalayan Sakinah Wagir')

@section('content')
<section class="product-detail-section">
    <div class="container">
        {{-- Breadcrumb --}}
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="breadcrumb__link">Beranda</a>
            <span class="breadcrumb__sep" aria-hidden="true">
                @include('partials.icon', ['name' => 'chevron-right', 'size' => 13])
            </span>
            <a href="{{ route('products.index') }}" class="breadcrumb__link">Produk</a>
            <span class="breadcrumb__sep" aria-hidden="true">
                @include('partials.icon', ['name' => 'chevron-right', 'size' => 13])
            </span>
            <span class="breadcrumb__current" aria-current="page">{{ $product['name'] }}</span>
        </nav>

        {{-- Top 2-Column Product Detail --}}
        <div class="product-detail-grid">
            {{-- Left Column: Image Gallery --}}
            <div class="product-detail__gallery">
                <div class="product-detail__main-media">
                    @if (!empty($product['discount_badge']))
                        <span class="discount-badge discount-badge--{{ $product['badge_tone'] ?? 'amber' }}">
                            {{ $product['discount_badge'] }}
                        </span>
                    @endif
                    <img src="{{ asset($product['image']) }}" alt="{{ $product['name'] }}" id="pdMainImage">
                </div>

                <div class="product-detail__thumbs">
                    <button type="button" class="product-detail__thumb is-active" aria-label="Tampilan 1 {{ $product['name'] }}">
                        <img src="{{ asset($product['image']) }}" alt="{{ $product['name'] }}">
                    </button>
                </div>
            </div>

            {{-- Right Column: Product Info & Actions --}}
            <div class="product-detail__info">
                <span class="product-detail__category">{{ $product['category_title'] ?? $product['category_label'] }}</span>
                <h1 class="product-detail__title">{{ $product['name'] }}</h1>
                <p class="product-detail__meta">{{ $product['meta'] }}</p>

                <div class="product-detail__price-row">
                    <strong class="product-detail__price">Rp {{ number_format($product['price'], 0, ',', '.') }}</strong>
                    @if (!empty($product['original_price']))
                        <span class="product-detail__old-price">Rp {{ number_format($product['original_price'], 0, ',', '.') }}</span>
                    @endif
                </div>

                <p class="product-detail__desc">{{ $product['description'] }}</p>

                <dl class="product-spec-list">
                    <div class="product-spec-list__row">
                        <dt>Merek</dt>
                        <dd>{{ $product['brand'] }}</dd>
                    </div>
                    <div class="product-spec-list__row">
                        <dt>Isi Kemasan</dt>
                        <dd>{{ $product['unit'] }}</dd>
                    </div>
                    <div class="product-spec-list__row">
                        <dt>SKU</dt>
                        <dd>{{ $product['sku'] }}</dd>
                    </div>
                    <div class="product-spec-list__row">
                        <dt>Kategori</dt>
                        <dd>{{ $product['category_title'] ?? $product['category_label'] }}</dd>
                    </div>
                </dl>

                <div class="product-detail__actions">
                    <button
                        type="button"
                        class="btn btn-primary btn-lg"
                        data-open-product-inquiry
                        data-product-name="{{ $product['name'] }}"
                        data-product-sku="{{ $product['sku'] }}"
                        data-product-meta="{{ $product['meta'] }}"
                        data-product-price="{{ $product['price'] }}"
                    >
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>
                        </svg>
                        <span>Tanya Ketersediaan</span>
                    </button>

                    <button
                        type="button"
                        class="btn btn-outline btn-lg"
                        data-add-cart
                        data-id="{{ $product['id'] }}"
                        data-name="{{ $product['name'] }}"
                        data-price="{{ $product['price'] }}"
                        data-meta="{{ $product['meta'] }}"
                    >
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14"/><path d="M12 5v14"/>
                        </svg>
                        <span>Daftar Belanja</span>
                    </button>
                </div>

                <p class="product-detail__stock-note">Ketersediaan dan harga sebenarnya perlu dikonfirmasi ke toko.</p>

                {{-- Related Promo Banners --}}
                @if (!empty($promos))
                    <div class="product-detail__promos">
                        @foreach ($promos as $promo)
                            <a href="{{ route('promos.show', $promo['slug']) }}" class="product-promo-strip">
                                <span class="product-promo-strip__icon" aria-hidden="true">
                                    @include('partials.icon', ['name' => 'percent', 'size' => 16])
                                </span>
                                <span class="product-promo-strip__text">
                                    <strong>{{ $promo['title'] }}</strong>
                                    <span>{{ $promo['period'] }}</span>
                                </span>
                                <span class="product-promo-strip__arrow" aria-hidden="true">
                                    @include('partials.icon', ['name' => 'arrow-right', 'size' => 15])
                                </span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- Mungkin Anda Juga Butuh --}}
        @if (!empty($relatedProducts))
            <div class="related-products-section">
                <div class="section-head">
                    <div>
                        <span class="section-eyebrow">LENGKAPI BELANJA ANDA</span>
                        <h2 class="section-title">Mungkin Anda Juga Butuh</h2>
                    </div>
                </div>

                <div class="related-products-grid">
                    @foreach ($relatedProducts as $related)
                        @include('partials.product-card', ['product' => $related])
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
