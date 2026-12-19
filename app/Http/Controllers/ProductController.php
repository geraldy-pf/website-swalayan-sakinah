<?php

namespace App\Http\Controllers;

use App\Support\CatalogData;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public const PER_PAGE = 16;

    /**
     * Render the Swalayan Sakinah product catalog page (initial 4x4 batch).
     */
    public function index(Request $request): View
    {
        $filterCategories = CatalogData::filterCategories();
        $brands = CatalogData::brands();
        $sortOptions = CatalogData::sortOptions();

        $filters = $this->sanitizeFilters($request, $filterCategories, $brands, $sortOptions);
        $matched = CatalogData::filterProducts($filters);

        $totalProducts = count($matched);
        $products = array_slice($matched, 0, self::PER_PAGE);
        $hasMore = $totalProducts > self::PER_PAGE;

        $initialCategory = $filters['category'];
        $initialBrand = $filters['brand'];
        $initialPromo = $filters['promo'];
        $initialQuery = $filters['query'];
        $initialSort = $filters['sort'];

        return view('products.index', compact(
            'products',
            'totalProducts',
            'hasMore',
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

    /**
     * Return paginated product cards HTML & metadata for infinite scroll / filtering.
     */
    public function feed(Request $request): JsonResponse
    {
        $filterCategories = CatalogData::filterCategories();
        $brands = CatalogData::brands();
        $sortOptions = CatalogData::sortOptions();

        $filters = $this->sanitizeFilters($request, $filterCategories, $brands, $sortOptions);
        $page = max(1, (int) $request->query('page', 1));
        $perPage = max(1, min(32, (int) $request->query('per_page', self::PER_PAGE)));

        $matched = CatalogData::filterProducts($filters);
        $total = count($matched);
        $offset = ($page - 1) * $perPage;
        $slice = array_slice($matched, $offset, $perPage);
        $hasMore = ($offset + count($slice)) < $total;

        $html = '';
        foreach ($slice as $product) {
            $html .= view('partials.product-card', ['product' => $product])->render();
        }

        return response()->json([
            'html' => $html,
            'total' => $total,
            'loaded' => $offset + count($slice),
            'page' => $page,
            'has_more' => $hasMore,
            'next_page' => $hasMore ? $page + 1 : null,
        ]);
    }

    /**
     * Render the product detail page (/produk/{slug}).
     */
    public function show(string $slug): View
    {
        $product = CatalogData::findProductBySlug($slug);
        abort_if($product === null, 404);

        $relatedProducts = CatalogData::relatedProducts($product, 4);
        $promos = CatalogData::promos();

        return view('products.show', compact('product', 'relatedProducts', 'promos'));
    }

    private function sanitizeFilters(
        Request $request,
        array $filterCategories,
        array $brands,
        array $sortOptions
    ): array {
        $category = (string) $request->query('kategori', 'semua');
        $brand = (string) $request->query('merek', 'semua');
        $promo = $request->boolean('promo');
        $query = trim((string) $request->query('q', ''));
        $sort = (string) $request->query('urutkan', 'pilihan');

        if (!in_array($category, array_column($filterCategories, 'value'), true)) {
            $category = 'semua';
        }
        if (!in_array($brand, array_column($brands, 'value'), true)) {
            $brand = 'semua';
        }
        if (!in_array($sort, array_column($sortOptions, 'value'), true)) {
            $sort = 'pilihan';
        }

        return [
            'category' => $category,
            'brand' => $brand,
            'promo' => $promo,
            'query' => $query,
            'sort' => $sort,
        ];
    }
}
