@extends('layouts.app')

@section('title', 'Katalog Produk — Swalayan Sakinah Wagir')

@section('content')
<section class="catalog-section" id="catalogPage"
    data-feed-url="{{ route('products.feed') }}"
    data-initial-category="{{ $initialCategory }}"
    data-initial-brand="{{ $initialBrand }}"
    data-initial-promo="{{ $initialPromo ? 'true' : 'false' }}"
    data-initial-query="{{ $initialQuery }}"
    data-initial-sort="{{ $initialSort }}"
    data-has-more="{{ $hasMore ? 'true' : 'false' }}"
    data-total="{{ $totalProducts }}"
>
    <div class="container container--wide">
        {{-- Breadcrumb --}}
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="breadcrumb__link">Beranda</a>
            <span class="breadcrumb__sep" aria-hidden="true">
                @include('partials.icon', ['name' => 'chevron-right', 'size' => 13])
            </span>
            <span class="breadcrumb__current" aria-current="page">Produk</span>
        </nav>

        {{-- Page Header --}}
        <div class="catalog-head">
            <span class="section-eyebrow">KATALOG BELANJA</span>
            <h1 class="catalog-title">Temukan Kebutuhan Anda</h1>
            <p class="catalog-subtitle">Jelajahi pilihan kebutuhan sehari-hari untuk keluarga Anda.</p>
        </div>

        {{-- Search Bar Card --}}
        <form class="catalog-search-card" id="catalogSearchForm" role="search" onsubmit="return false;">
            <div class="catalog-search-card__field">
                <svg class="catalog-search-card__icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="m21 21-4.3-4.3"/>
                </svg>
                <input
                    type="search"
                    id="catalogSearchInput"
                    class="catalog-search-card__input"
                    value="{{ $initialQuery }}"
                    placeholder="Cari nama produk atau kebutuhan..."
                    aria-label="Cari nama produk atau kebutuhan"
                    autocomplete="off"
                >
            </div>
            <button type="submit" class="btn btn-primary catalog-search-card__btn" id="catalogSearchBtn">
                Cari Produk
            </button>
        </form>

        {{-- Main 2-Column Catalog Layout --}}
        <div class="catalog-layout">
            {{-- Filter Backdrop (Mobile Popup) --}}
            <div class="filter-modal-backdrop" id="filterModalBackdrop" aria-hidden="true"></div>

            {{-- Filter Sidebar (Desktop Sidebar / Mobile Popup) --}}
            <aside class="catalog-sidebar" id="catalogFilterSidebar" aria-label="Filter Produk">
                <div class="filter-card">
                    <div class="filter-card__head">
                        <div class="filter-card__title-group">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <line x1="4" x2="20" y1="6" y2="6"/>
                                <line x1="8" x2="16" y1="12" y2="12"/>
                                <line x1="10" x2="14" y1="18" y2="18"/>
                            </svg>
                            <h2 class="filter-card__title">Filter Produk</h2>
                        </div>
                        <div class="filter-card__head-actions">
                            <button type="button" class="filter-reset-btn" id="catalogResetBtn">Reset</button>
                            <button type="button" class="icon-btn filter-modal-close" id="closeMobileFilterBtn" aria-label="Tutup filter">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                            </button>
                        </div>
                    </div>

                    <div class="filter-card__body">
                        <div class="filter-field">
                            <label class="filter-field__label" for="filterCategorySelect">Kategori</label>
                            @include('partials.custom-select', [
                                'id' => 'filterCategorySelect',
                                'name' => 'kategori',
                                'options' => $filterCategories,
                                'value' => $initialCategory,
                                'label' => 'Pilih Kategori',
                            ])
                        </div>

                        <div class="filter-field">
                            <label class="filter-field__label" for="filterBrandSelect">Merek</label>
                            @include('partials.custom-select', [
                                'id' => 'filterBrandSelect',
                                'name' => 'merek',
                                'options' => $brands,
                                'value' => $initialBrand,
                                'label' => 'Pilih Merek',
                            ])
                        </div>

                        <label class="custom-checkbox" for="filterPromoOnly">
                            <input
                                type="checkbox"
                                id="filterPromoOnly"
                                class="custom-checkbox__input"
                                {{ $initialPromo ? 'checked' : '' }}
                            >
                            <span class="custom-checkbox__box" aria-hidden="true">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"/>
                                </svg>
                            </span>
                            <span class="custom-checkbox__label">Hanya Produk Promo</span>
                        </label>
                    </div>

                    <div class="filter-card__mobile-foot">
                        <button type="button" class="btn btn-outline" id="mobileFilterResetBtn">Reset</button>
                        <button type="button" class="btn btn-primary" id="applyMobileFilterBtn">Terapkan Filter</button>
                    </div>
                </div>
            </aside>

            {{-- Product Results Column --}}
            <div class="catalog-main">
                <div class="catalog-toolbar">
                    <div class="catalog-toolbar__top">
                        <p class="catalog-count">
                            <strong id="catalogResultCount">{{ $totalProducts }}</strong> produk ditemukan
                        </p>

                        <button type="button" class="btn btn-outline mobile-filter-btn" id="openMobileFilterBtn" aria-haspopup="dialog" aria-controls="catalogFilterSidebar">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <line x1="4" x2="20" y1="6" y2="6"/>
                                <line x1="8" x2="16" y1="12" y2="12"/>
                                <line x1="10" x2="14" y1="18" y2="18"/>
                            </svg>
                            <span>Filter</span>
                            <span class="mobile-filter-btn__badge" id="mobileFilterBadge" hidden>0</span>
                        </button>
                    </div>

                    <div class="catalog-sort">
                        <span class="catalog-sort__label">Urutkan:</span>
                        @include('partials.custom-select', [
                            'id' => 'catalogSortSelect',
                            'name' => 'urutkan',
                            'options' => $sortOptions,
                            'value' => $initialSort,
                            'label' => 'Urutkan produk',
                            'compact' => true,
                        ])
                    </div>
                </div>

                <div class="catalog-product-grid" id="catalogProductGrid">
                    @foreach ($products as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>

                <div class="product-empty-state" id="catalogEmptyState" @if ($totalProducts > 0) hidden @endif>
                    <p>Tidak ada produk yang cocok dengan filter atau pencarian Anda.</p>
                    <button type="button" class="btn btn-outline" id="catalogEmptyResetBtn">Reset Semua Filter</button>
                </div>

                {{-- Infinite Scroll Sentinel & Status --}}
                <div class="catalog-infinite-status" id="catalogLoadMoreSentinel" aria-live="polite">
                    <div class="catalog-loader" id="catalogLoader" hidden>
                        <span class="catalog-loader__spinner" aria-hidden="true"></span>
                        <span>Memuat produk lainnya...</span>
                    </div>
                    <p class="catalog-end-text" id="catalogEndText" @if ($hasMore || $totalProducts === 0) hidden @endif>
                        Semua produk sudah ditampilkan
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
