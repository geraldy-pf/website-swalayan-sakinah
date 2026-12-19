@php
    $promoUrl = route('promos.show', $promo['slug']);
    $searchable = strtolower(
        ($promo['title'] ?? '') . ' ' .
        ($promo['headline'] ?? '') . ' ' .
        ($promo['description'] ?? '') . ' ' .
        ($promo['category_label'] ?? '') . ' ' .
        ($promo['pill'] ?? '')
    );
@endphp

<article
    class="promo-card"
    data-promo-category="{{ $promo['category_slug'] ?? '' }}"
    data-promo-title="{{ strtolower($promo['title'] ?? '') }}"
    data-promo-end="{{ $promo['end_order'] ?? 99 }}"
    data-promo-newest="{{ $promo['newest_order'] ?? 99 }}"
    data-promo-search="{{ $searchable }}"
>
    <a href="{{ $promoUrl }}" class="promo-card__banner promo-card__banner--{{ $promo['theme'] }}">
        <div class="promo-card__banner-copy">
            <span class="promo-card__tag">{{ $promo['tag'] }}</span>
            <h3 class="promo-card__headline">{{ $promo['headline'] }}</h3>
            <span class="promo-card__pill">{{ $promo['pill'] }}</span>
        </div>
        <div class="promo-card__banner-media">
            <img src="{{ asset($promo['image']) }}" alt="{{ $promo['title'] }}" loading="lazy">
        </div>
        <span class="promo-card__watermark">ILUSTRASI PROMO</span>
    </a>

    <div class="promo-card__body">
        <span class="promo-card__meta">{{ $promo['meta'] }}</span>
        <h4 class="promo-card__title">
            <a href="{{ $promoUrl }}">{{ $promo['title'] }}</a>
        </h4>
        <p class="promo-card__desc">{{ $promo['description'] }}</p>
        <span class="promo-card__period">{{ $promo['period'] }}</span>

        <a href="{{ $promoUrl }}" class="promo-card__foot">
            <span>Lihat Detail Promo</span>
            @include('partials.icon', ['name' => 'arrow-up-right', 'size' => 15])
        </a>
    </div>
</article>
