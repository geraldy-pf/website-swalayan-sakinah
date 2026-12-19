@extends('layouts.app')

@section('title', 'Promo & Penawaran Spesial — Swalayan Sakinah Wagir')

@section('content')
<section
    class="promo-page-section"
    id="promoPage"
    data-initial-category="{{ $initialCategory }}"
    data-initial-query="{{ $initialQuery }}"
    data-initial-sort="{{ $initialSort }}"
>
    <div class="container">
        {{-- Breadcrumb --}}
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="breadcrumb__link">Beranda</a>
            <span class="breadcrumb__sep" aria-hidden="true">
                @include('partials.icon', ['name' => 'chevron-right', 'size' => 13])
            </span>
            <span class="breadcrumb__current" aria-current="page">Promo</span>
        </nav>

        {{-- Hero Banner Promo --}}
        <div class="promo-hero-banner">
            <div class="promo-hero-banner__content">
                <span class="promo-hero-banner__eyebrow">BELANJA CERDAS, KELUARGA BAHAGIA</span>
                <h1 class="promo-hero-banner__title">Promo &amp; Penawaran Spesial</h1>
                <p class="promo-hero-banner__desc">Temukan pilihan hemat untuk melengkapi kebutuhan keluarga.</p>
            </div>
            <div class="promo-hero-banner__emblem" aria-hidden="true">
                <svg width="78" height="78" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z"/>
                    <path d="m15 9-6 6"/>
                    <path d="M9 9h.01"/>
                    <path d="M15 15h.01"/>
                </svg>
            </div>
        </div>

        {{-- Filter Category Tabs --}}
        <div class="promo-tabs" role="tablist" aria-label="Kategori promo">
            @foreach ($promoCategories as $cat)
                <button
                    type="button"
                    class="filter-pill promo-tab {{ $initialCategory === $cat['slug'] ? 'is-active' : '' }}"
                    data-promo-filter="{{ $cat['slug'] }}"
                    role="tab"
                    aria-selected="{{ $initialCategory === $cat['slug'] ? 'true' : 'false' }}"
                >
                    {{ $cat['label'] }}
                </button>
            @endforeach
        </div>

        {{-- Search & Custom Sort Toolbar --}}
        <div class="promo-toolbar">
            <div class="promo-search-box">
                <svg class="promo-search-box__icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="m21 21-4.3-4.3"/>
                </svg>
                <input
                    type="search"
                    id="promoSearchInput"
                    class="promo-search-box__input"
                    value="{{ $initialQuery }}"
                    placeholder="Cari promo..."
                    aria-label="Cari promo"
                    autocomplete="off"
                >
            </div>

            <div class="promo-sort-wrap">
                @include('partials.custom-select', [
                    'id' => 'promoSortSelect',
                    'name' => 'urutkan',
                    'options' => $promoSortOptions,
                    'value' => $initialSort,
                    'label' => 'Urutkan promo',
                    'compact' => true,
                ])
            </div>
        </div>

        {{-- Info Notice Banner --}}
        <div class="promo-demo-notice">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/>
            </svg>
            <span>Seluruh promo, harga, dan periode di halaman ini adalah data demonstrasi, bukan penawaran resmi.</span>
        </div>

        {{-- Promo Cards Grid --}}
        <div class="promo-grid" id="promoListGrid">
            @foreach ($promos as $promo)
                @include('partials.promo-card', ['promo' => $promo])
            @endforeach
        </div>

        <div class="product-empty-state" id="promoEmptyState" hidden>
            <p>Belum ada promo yang sesuai dengan kategori atau pencarian saat ini.</p>
            <button type="button" class="btn btn-outline" id="promoResetFilterBtn">Tampilkan Semua Promo</button>
        </div>
    </div>
</section>
@endsection
