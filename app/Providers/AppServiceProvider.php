<?php

namespace App\Providers;

use App\Models\Category;
use App\Support\Cart;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(Cart::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $shareCategories = function ($view): void {
            $view->with(
                'navCategories',
                Category::query()->orderBy('sort_order')->get(['id', 'name', 'slug']),
            );
        };

        View::composer('layouts.shop', $shareCategories);
        View::composer('layouts.storefront', function ($view) use ($shareCategories): void {
            $shareCategories($view);
            $view->with('cartCount', app(Cart::class)->count());
        });
    }
}
