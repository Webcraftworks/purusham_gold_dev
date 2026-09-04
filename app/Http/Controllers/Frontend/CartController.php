<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Get logged-in user's cart.
     */
    private function getCart(): ?Cart
    {
        if (!Auth::guard('web')->check()) {
            return null;
        }

        return Cart::firstOrCreate([
            'user_id' => Auth::guard('web')->id(),
        ]);
    }

    /**
     * Cart page.
     */
    public function index()
    {
        $cart = $this->getCart();

        if (!$cart) {
            return view('frontend.cart.index', [
                'cart' => null,
            ]);
        }

        $cart->load([
            'items.product',
            'items.variant',
        ]);

        return view('frontend.cart.index', compact('cart'));
    }

    /**
     * Add product to cart.
     */
    public function add(Request $request)
    {
        if (!Auth::guard('web')->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Please login to add products to your cart.',
            ], 401);
        }

        $validated = $request->validate([
            'product_id' => [
                'required',
                'integer',
                'exists:products,id',
            ],
            'variant_id' => [
                'required',
                'integer',
                'exists:product_variants,id',
            ],
            'quantity' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Product
        |--------------------------------------------------------------------------
        */
        $product = Product::where('id', $validated['product_id'])
            ->where('status', 'active')
            ->first();

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'This product is currently unavailable.',
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | Variant
        |--------------------------------------------------------------------------
        */
        $variant = ProductVariant::where('id', $validated['variant_id'])
            ->where('product_id', $product->id)
            ->first();

        if (!$variant) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid product variant selected.',
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | Stock
        |--------------------------------------------------------------------------
        */
        if ((int) $variant->stock < (int) $validated['quantity']) {
            return response()->json([
                'success' => false,
                'message' => 'Requested quantity is not available in stock.',
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | Price
        |--------------------------------------------------------------------------
        */
        $unitPrice = $variant->sale_price !== null
            ? $variant->sale_price
            : $variant->price;

        /*
        |--------------------------------------------------------------------------
        | Cart
        |--------------------------------------------------------------------------
        */
        $cart = $this->getCart();

        if (!$cart) {
            return response()->json([
                'success' => false,
                'message' => 'Please login to add products to your cart.',
            ], 401);
        }

        /*
        |--------------------------------------------------------------------------
        | Existing Cart Item
        |--------------------------------------------------------------------------
        */
        $item = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->where('product_variant_id', $variant->id)
            ->first();

        if ($item) {
            $newQuantity = (int) $item->quantity
                + (int) $validated['quantity'];

            if ($newQuantity > (int) $variant->stock) {
                return response()->json([
                    'success' => false,
                    'message' => 'Requested quantity exceeds available stock.',
                ], 422);
            }

            $item->update([
                'quantity' => $newQuantity,
                'price' => $unitPrice,
                'unit_price' => $unitPrice,
            ]);
        } else {
            $item = CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'product_variant_id' => $variant->id,
                'quantity' => $validated['quantity'],
                'price' => $unitPrice,
                'unit_price' => $unitPrice,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Response
        |--------------------------------------------------------------------------
        */
        return response()->json([
            'success' => true,
            'message' => 'Product added to cart successfully.',
            'cart_count' => $cart->items()->sum('quantity'),
        ]);
    }

    /**
     * Update cart item quantity.
     */
    public function update(Request $request, CartItem $item)
    {
        if (!Auth::guard('web')->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Please login first.',
            ], 401);
        }

        $validated = $request->validate([
            'quantity' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        $cart = $this->getCart();

        if (!$cart || $item->cart_id !== $cart->id) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid cart item.',
            ], 403);
        }

        /*
        |--------------------------------------------------------------------------
        | Product Variant
        |--------------------------------------------------------------------------
        */
        $variant = ProductVariant::find($item->product_variant_id);

        if (!$variant) {
            return response()->json([
                'success' => false,
                'message' => 'Product variant no longer exists.',
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | Stock Check
        |--------------------------------------------------------------------------
        */
        if ((int) $validated['quantity'] > (int) $variant->stock) {
            return response()->json([
                'success' => false,
                'message' => 'Requested quantity exceeds available stock.',
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | Current Price
        |--------------------------------------------------------------------------
        */
        $unitPrice = $variant->sale_price !== null
            ? $variant->sale_price
            : $variant->price;

        /*
        |--------------------------------------------------------------------------
        | Update Cart Item
        |--------------------------------------------------------------------------
        */
        $item->update([
            'quantity' => $validated['quantity'],
            'price' => $unitPrice,
            'unit_price' => $unitPrice,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Cart updated successfully.',
            'cart_count' => $cart->items()->sum('quantity'),
        ]);
    }

    /**
     * Remove cart item.
     */
    public function remove(CartItem $item)
    {
        if (!Auth::guard('web')->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Please login first.',
            ], 401);
        }

        $cart = $this->getCart();

        if (!$cart || $item->cart_id !== $cart->id) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid cart item.',
            ], 403);
        }

        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Item removed from cart.',
            'cart_count' => $cart->items()->sum('quantity'),
        ]);
    }

    /**
     * Clear entire cart.
     */
    public function clear()
    {
        if (!Auth::guard('web')->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Please login first.',
            ], 401);
        }

        $cart = $this->getCart();

        if (!$cart) {
            return response()->json([
                'success' => false,
                'message' => 'Cart not found.',
            ], 404);
        }

        $cart->items()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Cart cleared successfully.',
            'cart_count' => 0,
        ]);
    }
}
