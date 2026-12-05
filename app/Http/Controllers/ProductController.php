<?php

namespace App\Http\Controllers;

use App\Support\CatalogData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Render the Swalayan Sakinah product catalog page.
     */
    public function index(Request $request): View
    {
        $products = CatalogData::products();
        $filterCategories = CatalogData::filterCategories();
        $brands = CatalogData::brands();
        $sortOptions = CatalogData::sortOptions();

        $initialCategory = $request->query('kategori', 'semua');
        $initialBrand = $request->query('merek', 'semua');
        $initialPromo = $request->boolean('promo');
        $initialQuery = trim((string) $request->query('q', ''));
        $initialSort = $request->query('urutkan', 'pilihan');

        $validCategories = array_column($filterCategories, 'value');
        if (!in_array($initialCategory, $validCategories, true)) {
            $initialCategory = 'semua';
        }

        $validBrands = array_column($brands, 'value');
        if (!in_array($initialBrand, $validBrands, true)) {
            $initialBrand = 'semua';
        }

        $validSorts = array_column($sortOptions, 'value');
        if (!in_array($initialSort, $validSorts, true)) {
            $initialSort = 'pilihan';
        }

        return view('products.index', compact(
            'products',
            'filterCategories',
            'brands',
            'sortOptions',
            'initialCategory',
            'initialBrand',
            'initialPromo',
            'initialQuery',
            'initialSort'
        ));
    }
}
