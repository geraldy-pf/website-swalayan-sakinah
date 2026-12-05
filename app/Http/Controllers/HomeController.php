<?php

namespace App\Http\Controllers;

use App\Support\CatalogData;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Render the Swalayan Sakinah user homepage UI.
     */
    public function index(): View
    {
        $quickActions = CatalogData::quickActions();
        $categories = CatalogData::categories();
        $products = array_slice(CatalogData::products(), 0, 8);
        $promos = CatalogData::promos();

        return view('home', compact('quickActions', 'categories', 'products', 'promos'));
    }
}
