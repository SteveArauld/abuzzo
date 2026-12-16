<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Support\Money;
use Illuminate\Http\Response;

class FeedController extends Controller
{
    public function robots(): Response
    {
        $body = "User-agent: *\nAllow: /\n\nSitemap: ".route('sitemap')."\n";

        return response($body, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function sitemap(): Response
    {
        $urls = [
            route('home'),
            route('catalog'),
            route('about'),
            route('contact'),
            route('quote'),
        ];

        foreach (array_keys(config('shop.pages')) as $page) {
            $urls[] = route('pages.'.$page);
        }

        foreach (Category::query()->orderBy('sort_order')->get() as $category) {
            $urls[] = route('categories.show', $category);
        }

        Product::query()->published()->with('category')->each(function (Product $product) use (&$urls): void {
            $urls[] = route('products.show', [$product->category, $product]);
        });

        $body = view('shop.sitemap', ['urls' => $urls])->render();

        return response($body, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function merchant(): Response
    {
        $products = Product::query()
            ->published()
            ->with(['category', 'images'])
            ->where('sale_mode', 'buy')
            ->whereNotNull('price_gross_cents')
            ->whereHas('images')
            ->get()
            ->filter(fn (Product $product): bool => $product->qualifiesForMerchantFeed());

        $body = view('shop.merchant', [
            'products' => $products,
            'money' => Money::class,
        ])->render();

        return response($body, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
