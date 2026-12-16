<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;

class ProductController extends Controller
{
    public function show(Category $category, Product $product): View
    {
        $product->load('images');
        $product->setRelation('category', $category);

        return view('shop.product', [
            'category' => $category,
            'product' => $product,
        ]);
    }
}
