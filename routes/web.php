<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PromoController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
Route::get('/produk/data', [ProductController::class, 'feed'])->name('products.feed');
Route::get('/produk/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/promo', [PromoController::class, 'index'])->name('promos.index');
Route::get('/promo/{slug}', [PromoController::class, 'show'])->name('promos.show');
