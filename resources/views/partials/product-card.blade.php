@php
    $searchable = strtolower(
        ($product['name'] ?? '') . ' ' .
        ($product['meta'] ?? '') . ' ' .
        ($product['category_label'] ?? '') . ' ' .
        ($product['brand'] ?? '') . ' ' .
        ($product['sku'] ?? '')
    );
    $productUrl = route('products.show', $product['slug']);
@endphp

<article
    class="product-card"
    data-id="{{ $product['id'] }}"
    data-category="{{ $product['category'] }}"
    data-brand="{{ $product['brand_slug'] ?? '' }}"
    data-promo="{{ $product['is_promo'] ? 'true' : 'false' }}"
    data-price="{{ $product['price'] }}"
    data-discount="{{ $product['discount_percent'] ?? 0 }}"
    data-title="{{ strtolower($product['name']) }}"
    data-name="{{ $searchable }}"
>
    <div class="product-card__media">
        @if (!empty($product['discount_badge']))
            <span class="discount-badge discount-badge--{{ $product['badge_tone'] ?? 'amber' }}">
                {{ $product['discount_badge'] }}
            </span>
        @endif

        <button
            type="button"
            class="product-add-btn"
            aria-label="Tambah {{ $product['name'] }} ke keranjang"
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
        <h3 class="product-card__title">
            <a href="{{ $productUrl }}" class="product-card__stretched-link">
                {{ $product['name'] }}
            </a>
        </h3>

        <div class="product-card__price-row">
            <strong class="product-card__price">Rp {{ number_format($product['price'], 0, ',', '.') }}</strong>
            @if (!empty($product['original_price']))
                <span class="product-card__old-price">Rp {{ number_format($product['original_price'], 0, ',', '.') }}</span>
            @endif
        </div>
    </div>
</article>
