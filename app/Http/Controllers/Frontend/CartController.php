<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    private function getCart(): Cart
    {
        if (Auth::check()) {

            return Cart::firstOrCreate([
                'user_id' => Auth::id(),
            ]);
        }

        $sessionId = session()->getId();

        return Cart::firstOrCreate([
            'session_id' => $sessionId,
        ]);
    }


    public function index()
    {
        $cart = $this->getCart();

        $cart->load([
            'items.product',
            'items.variant',
        ]);

        return view('frontend.cart.index', compact('cart'));
    }


    public function add(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'variant_id' => ['required', 'integer', 'exists:product_variants,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $product = Product::findOrFail(
            $validated['product_id']
        );

        $variant = ProductVariant::where('id', $validated['variant_id'])
            ->where('product_id', $product->id)
            ->firstOrFail();

        if (!$product->status) {
            return response()->json([
                'success' => false,
                'message' => 'This product is currently unavailable.',
            ], 422);
        }

        if ($variant->stock < $validated['quantity']) {
            return response()->json([
                'success' => false,
                'message' => 'Requested quantity is not available in stock.',
            ], 422);
        }

        $price = $variant->sale_price !== null
            ? $variant->sale_price
            : $variant->price;

        $cart = $this->getCart();

        $item = $cart->items()
            ->where('product_id', $product->id)
            ->where('variant_id', $variant->id)
            ->first();

        if ($item) {

            $newQuantity =
                $item->quantity + $validated['quantity'];

            if ($newQuantity > $variant->stock) {

                return response()->json([
                    'success' => false,
                    'message' => 'Requested quantity exceeds available stock.',
                ], 422);
            }

            $item->update([
                'quantity' => $newQuantity,
                'price' => $price,
            ]);

        } else {

            $item = $cart->items()->create([
                'product_id' => $product->id,
                'variant_id' => $variant->id,
                'quantity' => $validated['quantity'],
                'price' => $price,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Product added to cart successfully.',
            'cart_count' => $cart->items()->sum('quantity'),
        ]);
    }


    public function update(Request $request, CartItem $item)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart = $this->getCart();

        if ($item->cart_id !== $cart->id) {

            return response()->json([
                'success' => false,
                'message' => 'Invalid cart item.',
            ], 403);
        }

        $variant = ProductVariant::findOrFail(
            $item->variant_id
        );

        if ($validated['quantity'] > $variant->stock) {

            return response()->json([
                'success' => false,
                'message' => 'Requested quantity exceeds available stock.',
            ], 422);
        }

        $price = $variant->sale_price !== null
            ? $variant->sale_price
            : $variant->price;

        $item->update([
            'quantity' => $validated['quantity'],
            'price' => $price,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Cart updated successfully.',
        ]);
    }


    public function remove(CartItem $item)
    {
        $cart = $this->getCart();

        if ($item->cart_id !== $cart->id) {

            return response()->json([
                'success' => false,
                'message' => 'Invalid cart item.',
            ], 403);
        }

        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Item removed from cart.',
        ]);
    }


    public function clear()
    {
        $cart = $this->getCart();

        $cart->items()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Cart cleared successfully.',
        ]);
    }
}