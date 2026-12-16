<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\FeedController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\StorefrontController;
use Illuminate\Support\Facades\Route;

Route::get('/', [StorefrontController::class, 'home'])->name('home');
Route::get('/boutique', [StorefrontController::class, 'shop'])->name('shop');
Route::get('/katalog', [StorefrontController::class, 'shop'])->name('catalog');
Route::get('/commande', [StorefrontController::class, 'checkout'])->name('checkout');
Route::post('/commande', [OrderController::class, 'store'])->name('orders.store');
Route::post('/panier', [CartController::class, 'store'])->name('cart.store');
Route::patch('/panier/{productId}', [CartController::class, 'update'])->whereNumber('productId')->name('cart.update');
Route::delete('/panier/{productId}', [CartController::class, 'destroy'])->whereNumber('productId')->name('cart.destroy');
Route::get('/kontakt', [StorefrontController::class, 'checkout'])->name('contact');
Route::get('/angebot', [StorefrontController::class, 'checkout'])->name('quote');
Route::post('/anfrage', [InquiryController::class, 'store'])->name('inquiries.store');
Route::get('/unternehmen', [PageController::class, 'about'])->name('about');
Route::get('/robots.txt', [FeedController::class, 'robots'])->name('robots');
Route::get('/sitemap.xml', [FeedController::class, 'sitemap'])->name('sitemap');
Route::get('/feeds/merchant.xml', [FeedController::class, 'merchant'])->name('merchant');

foreach (array_keys(config('shop.pages')) as $page) {
    Route::get('/'.$page, [PageController::class, 'show'])
        ->defaults('page', $page)
        ->name('pages.'.$page);
}

Route::get('/{category:slug}/{product:slug}', [StorefrontController::class, 'product'])
    ->name('products.show')
    ->scopeBindings();
Route::get('/{category:slug}', [StorefrontController::class, 'category'])->name('categories.show');
