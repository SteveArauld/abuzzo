<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('shop.catalog', [
            'categories' => Category::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function show(Request $request, Category $category): View
    {
        $products = Product::query()
            ->with('images')
            ->whereBelongsTo($category)
            ->published()
            ->filtered($request, $category);

        $category->applySort($products, $request->string('sort')->toString());

        return view('shop.category', [
            'category' => $category,
            'products' => $products->paginate(12)->withQueryString(),
            'filters' => $category->availableFilters(),
        ]);
    }
}
