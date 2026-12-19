<?php

namespace App\Http\Controllers;

use App\Support\CatalogData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PromoController extends Controller
{
    /**
     * Render the Swalayan Sakinah promo & special offers listing page.
     */
    public function index(Request $request): View
    {
        $promos = CatalogData::promos();
        $promoCategories = CatalogData::promoCategories();
        $promoSortOptions = CatalogData::promoSortOptions();

        $initialCategory = $request->query('kategori', 'semua');
        $initialQuery = trim((string) $request->query('q', ''));
        $initialSort = $request->query('urutkan', 'segera-berakhir');

        $validCategories = array_column($promoCategories, 'slug');
        if (!in_array($initialCategory, $validCategories, true)) {
            $initialCategory = 'semua';
        }

        $validSorts = array_column($promoSortOptions, 'value');
        if (!in_array($initialSort, $validSorts, true)) {
            $initialSort = 'segera-berakhir';
        }

        return view('promos.index', compact(
            'promos',
            'promoCategories',
            'promoSortOptions',
            'initialCategory',
            'initialQuery',
            'initialSort'
        ));
    }

    /**
     * Render the promo detail page and included products.
     */
    public function show(string $slug): View
    {
        $promo = CatalogData::findPromoBySlug($slug);
        abort_if($promo === null, 404);

        $promoProducts = CatalogData::productsForPromo($promo);

        return view('promos.show', compact('promo', 'promoProducts'));
    }
}
