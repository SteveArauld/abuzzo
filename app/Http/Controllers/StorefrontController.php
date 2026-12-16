<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Support\Cart;
use App\Support\Money;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class StorefrontController extends Controller
{
    public function home(): View
    {
        return view('storefront.home', [
            'categories' => Category::query()
                ->orderBy('sort_order')
                ->with(['products' => function ($query): void {
                    $query->published()->with('images')->orderBy('name');
                }])
                ->get(),
        ]);
    }

    public function shop(Request $request): View
    {
        return $this->catalog($request);
    }

    public function category(Request $request, Category $category): View
    {
        return $this->catalog($request, $category);
    }

    public function product(Category $category, Product $product): View
    {
        $product->load(['images', 'category']);

        return view('storefront.product', [
            'product' => $product,
            'related' => Product::query()
                ->published()
                ->whereBelongsTo($category)
                ->whereKeyNot($product->id)
                ->with(['images', 'category'])
                ->orderBy('name')
                ->limit(8)
                ->get(),
        ]);
    }

    public function checkout(): View
    {
        $cart = app(Cart::class);
        $summary = $cart->payload();
        $order = null;

        if (is_string(session('order_number'))) {
            $order = Order::query()
                ->with('items')
                ->where('number', session('order_number'))
                ->first();
        }

        return view('storefront.checkout', [
            'summary' => $summary,
            'order' => $order,
            'sameAddress' => (bool) old('deliver_to_billing', true),
        ]);
    }

    private function catalog(Request $request, ?Category $activeCategory = null): View
    {
        $products = Product::query()->published()->with(['images', 'category']);

        if ($request->filled('q')) {
            $term = '%'.$request->string('q')->trim()->toString().'%';
            $products->where(function (Builder $query) use ($term): void {
                $query->where('name', 'like', $term)
                    ->orWhere('sku', 'like', $term)
                    ->orWhere('brand', 'like', $term);
            });
        }

        if ($activeCategory instanceof Category) {
            $products->whereBelongsTo($activeCategory)->filtered($request, $activeCategory);
            $activeCategory->applySort($products, $request->string('sort')->toString() ?: null);
            $availableFilters = $activeCategory->availableFilters();
        } else {
            $this->applyShopFilters($request, $products);
            $availableFilters = [
                'brand' => (clone $products)
                    ->whereNotNull('brand')
                    ->where('brand', '!=', '')
                    ->reorder()
                    ->select('brand')
                    ->distinct()
                    ->orderBy('brand')
                    ->pluck('brand'),
                'price' => ['min' => 0, 'max' => 0],
            ];
        }

        return view('storefront.shop', [
            'products' => $products->get(),
            'categories' => Category::query()
                ->orderBy('sort_order')
                ->withCount(['products as published_products_count' => fn (Builder $query) => $query->published()])
                ->get(),
            'activeCategory' => $activeCategory,
            'availableFilters' => $availableFilters,
            'filters' => [
                'q' => $request->string('q')->toString(),
                'category' => $activeCategory->slug ?? $request->string('category')->toString(),
                'brand' => $request->string('brand')->toString(),
                'sort' => $request->string('sort')->toString(),
                'price_min' => $request->input('price_min'),
                'price_max' => $request->input('price_max'),
            ],
        ]);
    }

    /**
     * @param  Builder<Product>  $products
     */
    private function applyShopFilters(Request $request, Builder $products): void
    {
        if ($request->filled('category')) {
            $products->whereHas('category', fn (Builder $query) => $query->where('slug', $request->string('category')->toString()));
        }

        if ($request->filled('brand')) {
            $products->where('brand', $request->string('brand')->toString());
        }

        if (is_numeric($request->input('price_min'))) {
            $products->where('price_gross_cents', '>=', Money::eurosToCents((float) $request->input('price_min')));
        }

        if (is_numeric($request->input('price_max'))) {
            $products->where('price_gross_cents', '<=', Money::eurosToCents((float) $request->input('price_max')));
        }

        match ($request->string('sort')->toString()) {
            'price_asc' => $products->orderByRaw('price_gross_cents is null')->orderBy('price_gross_cents'),
            'price_desc' => $products->orderByRaw('price_gross_cents is null')->orderByDesc('price_gross_cents'),
            'name_desc' => $products->orderByDesc('name'),
            default => $products->orderBy('name'),
        };
    }
}
