<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function store(Request $request, Cart $cart): JsonResponse
    {
        $product = Product::query()->published()->find($request->integer('product_id'));

        abort_unless($product instanceof Product, 404);

        $cart->add($product->id, max(1, min(99, $request->integer('quantity', 1))));

        return response()->json($cart->payload());
    }

    public function update(Request $request, int $productId, Cart $cart): JsonResponse
    {
        $product = Product::query()->published()->find($productId);

        abort_unless($product instanceof Product, 404);

        $cart->update($product->id, $request->integer('quantity'));

        return response()->json($cart->payload());
    }

    public function destroy(int $productId, Cart $cart): JsonResponse
    {
        $cart->update($productId, 0);

        return response()->json($cart->payload());
    }
}
