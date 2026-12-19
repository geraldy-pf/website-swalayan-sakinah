@extends('layouts.app')

@section('title', $promo['title'] . ' — Promo Swalayan Sakinah Wagir')

@section('content')
<section class="promo-detail-section">
    <div class="container">
        {{-- Breadcrumb --}}
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="breadcrumb__link">Beranda</a>
            <span class="breadcrumb__sep" aria-hidden="true">
                @include('partials.icon', ['name' => 'chevron-right', 'size' => 13])
            </span>
            <a href="{{ route('promos.index') }}" class="breadcrumb__link">Promo</a>
            <span class="breadcrumb__sep" aria-hidden="true">
                @include('partials.icon', ['name' => 'chevron-right', 'size' => 13])
            </span>
            <span class="breadcrumb__current" aria-current="page">{{ $promo['title'] }}</span>
        </nav>

        {{-- Promo Detail Split Layout --}}
        <div class="promo-detail-grid">
            <div class="promo-detail__visual">
                <div class="promo-card__banner promo-card__banner--{{ $promo['theme'] }} promo-detail__banner">
                    <div class="promo-card__banner-copy">
                        <span class="promo-card__tag">{{ $promo['tag'] }}</span>
                        <h2 class="promo-card__headline">{{ $promo['headline'] }}</h2>
                        <span class="promo-card__pill">{{ $promo['pill'] }}</span>
                    </div>
                    <div class="promo-card__banner-media">
                        <img src="{{ asset($promo['image']) }}" alt="{{ $promo['title'] }}">
                    </div>
                    <span class="promo-card__watermark">ILUSTRASI PROMO</span>
                </div>
            </div>

            <div class="promo-detail__info">
                <span class="promo-detail__category">{{ $promo['category_label'] }}</span>
                <h1 class="promo-detail__title">{{ $promo['title'] }}</h1>

                <div class="promo-detail__status">
                    <span>{{ $promo['status_label'] }}</span>
                </div>

                <div class="promo-detail__highlight">{{ $promo['pill'] }}</div>

                <p class="promo-detail__desc">{{ $promo['description'] }}</p>

                <div class="promo-detail__period">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                    </svg>
                    <span>{{ $promo['period'] }}</span>
                </div>

                <div class="promo-detail__terms">
                    <h2 class="promo-detail__terms-title">Syarat &amp; Ketentuan</h2>
                    <p class="promo-detail__terms-text">{{ $promo['terms'] }}</p>
                </div>

                <div class="promo-detail__actions">
                    <button
                        type="button"
                        class="btn btn-primary btn-lg"
                        data-open-promo-modal
                        data-promo-title="{{ $promo['title'] }}"
                        data-promo-category="{{ $promo['category_label'] }}"
                        data-promo-pill="{{ $promo['pill'] }}"
                        data-promo-period="{{ $promo['period'] }}"
                    >
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>
                        </svg>
                        <span>Tanya Informasi Promo</span>
                    </button>

                    <a href="{{ route('promos.index') }}" class="btn btn-outline btn-lg">
                        <span>Semua Promo</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Produk dalam Promo --}}
        @if (!empty($promoProducts))
            <div class="promo-products-section">
                <div class="section-head">
                    <div>
                        <span class="section-eyebrow">PILIHAN PRODUK</span>
                        <h2 class="section-title">Produk dalam Promo</h2>
                    </div>
                    <a href="{{ route('products.index', ['promo' => 1]) }}" class="section-link">
                        <span>Lihat Semua Produk Promo</span>
                        @include('partials.icon', ['name' => 'arrow-up-right', 'size' => 15])
                    </a>
                </div>

                <div class="promo-products-grid">
                    @foreach ($promoProducts as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
