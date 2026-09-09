<?php

namespace App\Services\Order;

use App\Models\Address;
use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;
use App\Services\Order\CouponService;
use App\Services\Payment\RazorpayService;

class CheckoutService
{
    public function __construct(
        protected CouponService $couponService,
        protected RazorpayService $razorpayService
    ) {
    }

    public function prepareGuestAccount(User $guestUser, array $data): array
    {
        return DB::transaction(function () use ($guestUser, $data): array {
            $email = strtolower(trim($data['email']));
            $existingUser = User::query()
                ->where('email', $email)
                ->where('id', '!=', $guestUser->id)
                ->first();

            if ($existingUser) {
                $guestCart = Cart::query()
                    ->with('items')
                    ->where('user_id', $guestUser->id)
                    ->first();
                $existingCart = Cart::query()->firstOrCreate(['user_id' => $existingUser->id]);

                foreach ($guestCart?->items ?? [] as $guestItem) {
                    $existingItem = $existingCart->items()
                        ->where('product_variant_id', $guestItem->product_variant_id)
                        ->first();

                    if ($existingItem) {
                        $existingItem->increment('quantity', $guestItem->quantity);
                        $guestItem->delete();
                    } else {
                        $guestItem->update(['cart_id' => $existingCart->id]);
                    }
                }

                $guestCart?->delete();

                return [
                    'user' => $existingUser,
                    'password' => null,
                    'created' => false,
                ];
            }

            $guestUser->forceFill([
                'name' => $data['name'],
                'email' => $email,
                'mobile' => $data['mobile'],
                'password' => $data['name'],
                'status' => true,
            ])->save();

            return [
                'user' => $guestUser->fresh(),
                'password' => $data['name'],
                'created' => true,
            ];
        });
    }

    /**
     * Build the current checkout summary.
     *
     * IMPORTANT:
     * Prices are always taken from the database,
     * never trusted from frontend/AJAX.
     */
    public function summary(
        int $userId,
        ?string $couponCode = null,
        string $paymentMethod = 'razorpay'
    ): array
    {
        $cart = $this->getCart($userId);

        if (! $cart || $cart->items->isEmpty()) {
            throw new RuntimeException('Your cart is empty.');
        }

        $cart->load([
            'items.product',
            'items.variant',
        ]);

        $items = [];
        $subtotal = 0;

        foreach ($cart->items as $cartItem) {
            $variant = $cartItem->variant;

            if (! $variant) {
                throw new RuntimeException(
                    'A product variant in your cart is no longer available.'
                );
            }

            if (! $variant->product || ! $variant->product->status) {
                throw new RuntimeException(
                    'A product in your cart is no longer available.'
                );
            }

            $quantity = max(1, (int) $cartItem->quantity);

            $this->ensureStock($variant, $quantity);

            $unitPrice = $this->getVariantPrice($variant);
            $lineTotal = round($unitPrice * $quantity, 2);

            $subtotal += $lineTotal;

            $items[] = [
                'cart_item_id' => $cartItem->id,
                'product_id' => $variant->product_id,
                'variant_id' => $variant->id,
                'product_name' => $variant->product->name,
                'weight' => $variant->weight,
                'sku' => $variant->product->sku,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'total_price' => $lineTotal,
            ];
        }

        $subtotal = round($subtotal, 2);

        $discount = 0;
        $coupon = null;

        if ($couponCode) {
            $couponResult = $this->couponService->validate(
                code: $couponCode,
                orderAmount: $subtotal,
                user: User::find($userId)
            );

            if (! $couponResult['success']) {
                throw new RuntimeException($couponResult['message']);
            }

            $discount = (float) $couponResult['discount_amount'];
            $coupon = $couponResult['coupon'];
        }

        $onlinePaymentDiscount = $paymentMethod === 'razorpay'
            ? round(max(0, $subtotal - $discount) * 0.05, 2)
            : 0;

        $totalDiscount = round($discount + $onlinePaymentDiscount, 2);

        $shipping = $this->calculateShipping(
            subtotal: $subtotal,
            discount: $totalDiscount
        );

        $total = round(
            max(0, $subtotal - $totalDiscount + $shipping),
            2
        );

        $codAvailable = true;
        $codAdvanceAmount = 0;
        $codMessage = null;

        foreach ($cart->items as $cartItem) {
            $variant = $cartItem->variant;

            if (! $variant || ! $variant->cod_available) {
                $codAvailable = false;
                $codMessage = 'Cash on Delivery is not available for this order.';
                break;
            }

            $codAdvanceAmount = max(
                $codAdvanceAmount,
                (float) ($variant->cod_advance_amount ?? 0)
            );
        }

        $codAdvanceAmount = round(
            min($codAdvanceAmount, $total),
            2
        );

        $codAmount = round(
            max(0, $total - $codAdvanceAmount),
            2
        );

        return [
            'items' => $items,
            'subtotal' => $subtotal,
            'discount' => $totalDiscount,
            'coupon_discount' => round($discount, 2),
            'online_payment_discount' => $onlinePaymentDiscount,
            'coupon_code' => $coupon?->code,
            'shipping_amount' => round($shipping, 2),
            'total_amount' => $total,

            'cod_available' => $codAvailable,
            'cod_advance_amount' => $codAdvanceAmount,
            'cod_amount' => $codAmount,
            'cod_message' => $codMessage,
        ];
    }

    /**
     * Create the order from the database cart.
     */
    public function createOrder(
        int $userId,
        array $data
    ): Order {
        return DB::transaction(function () use ($userId, $data) {

            $cart = Cart::query()
                ->where('user_id', $userId)
                ->with([
                    'items.product',
                    'items.variant',
                ])
                ->lockForUpdate()
                ->first();

            if (! $cart || $cart->items->isEmpty()) {
                throw new RuntimeException('Your cart is empty.');
            }

            $subtotal = 0;
            $orderItems = [];
            $lockedVariants = collect();

            foreach ($cart->items as $cartItem) {

                /*
                 * Support both columns because your current cart_items
                 * table contains variant_id and product_variant_id.
                 */
                $variantId = $cartItem->product_variant_id
                    ?: $cartItem->variant_id;

                if (! $variantId) {
                    throw new RuntimeException(
                        'A product variant is missing from your cart.'
                    );
                }

                $variant = ProductVariant::query()
                    ->whereKey($variantId)
                    ->lockForUpdate()
                    ->first();

                $lockedVariants->put($variantId, $variant);

                if (! $variant) {
                    throw new RuntimeException(
                        'A selected product variant is no longer available.'
                    );
                }

                $product = Product::query()
                    ->whereKey($variant->product_id)
                    ->first();

                if (! $product || ! $product->status) {
                    throw new RuntimeException(
                        'A product in your cart is no longer available.'
                    );
                }

                $quantity = max(1, (int) $cartItem->quantity);

                $this->ensureStock($variant, $quantity);

                $unitPrice = $this->getVariantPrice($variant);

                $lineTotal = round(
                    $unitPrice * $quantity,
                    2
                );

                $subtotal += $lineTotal;

                $orderItems[] = [
                    'product_id' => $product->id,
                    'product_variant_id' => $variant->id,
                    'product_name' => $product->name,
                    'weight' => $variant->weight,
                    'sku' => $product->sku,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'total_price' => $lineTotal,
                ];
            }

            $subtotal = round($subtotal, 2);

            /*
             * Coupon is revalidated server-side.
             */
            $discount = 0;
            $coupon = null;

            if (! empty($data['coupon_code'])) {

                $couponResult = $this->couponService->validate(
                    code: $data['coupon_code'],
                    orderAmount: $subtotal,
                    user: User::find($userId)
                );

                if (! $couponResult['success']) {
                    throw new RuntimeException(
                        $couponResult['message']
                    );
                }

                $discount = (float) $couponResult['discount_amount'];
                $coupon = $couponResult['coupon'];
            }

            $paymentMethod = $data['payment_method'];

            $onlinePaymentDiscount = $paymentMethod === 'razorpay'
                ? round(max(0, $subtotal - $discount) * 0.05, 2)
                : 0;

            $totalDiscount = round($discount + $onlinePaymentDiscount, 2);

            $shippingAmount = $this->calculateShipping(
                subtotal: $subtotal,
                discount: $totalDiscount
            );

            $totalAmount = round(
                max(
                    0,
                    $subtotal - $totalDiscount + $shippingAmount
                ),
                2
            );

            /*
             * Payment calculations.
             */
            $advanceAmount = 0;
            $codAmount = 0;

            if ($paymentMethod === 'cod') {

                $advanceAmount = $this->calculateCodAdvance(
                    $cart,
                    $lockedVariants
                );

                $advanceAmount = min(
                    $advanceAmount,
                    $totalAmount
                );

                $codAmount = round(
                    max(0, $totalAmount - $advanceAmount),
                    2
                );
            }

            $order = Order::create([
                'user_id' => $userId,

                'order_number' => $this->generateOrderNumber(),

                'customer_name' => $data['name'],
                'customer_email' => $data['email'],
                'customer_mobile' => $data['mobile'],

                'shipping_address' => $data['address'],
                'shipping_landmark' => $data['landmark'] ?? null,
                'shipping_city' => $data['city'],
                'shipping_state' => $data['state'],
                'shipping_pincode' => $data['pincode'],
                'shipping_country' => $data['country'],

                'subtotal' => $subtotal,

                /*
                 * Existing orders table has both discount and
                 * discount_amount. Keep them synchronized.
                 */
                'discount' => $totalDiscount,
                'discount_amount' => $totalDiscount,

                'coupon_code' => $coupon?->code,

                'shipping_amount' => $shippingAmount,

                'total_amount' => $totalAmount,

                'advance_amount' => $advanceAmount,
                'cod_amount' => $codAmount,

                'payment_method' => $paymentMethod,

                'payment_status' => 'pending',
                'status' => 'pending',

                'admin_note' => $data['order_notes'] ?? null,
            ]);

            /*
             * Create order item snapshots.
             */
            foreach ($orderItems as $item) {

                $order->items()->create($item);

                /*
                 * Reduce stock only after variant was locked.
                 */
                ProductVariant::query()
                    ->whereKey($item['product_variant_id'])
                    ->decrement(
                        'stock',
                        $item['quantity']
                    );
            }

            /*
             * Payment record.
             *
             * For COD:
             * amount = advance amount.
             *
             * For Razorpay:
             * amount = complete order amount.
             */
            $paymentAmount = $paymentMethod === 'cod'
                ? $advanceAmount
                : $totalAmount;

            Payment::create([
                'order_id' => $order->id,
                'gateway' => $paymentMethod === 'cod'
                    ? 'cod'
                    : 'razorpay',

                'payment_type' => $paymentMethod === 'cod'
                    ? 'advance'
                    : 'full',

                'gateway_order_id' => null,
                'gateway_payment_id' => null,
                'gateway_signature' => null,

                'amount' => $paymentAmount,

                'status' => $paymentMethod === 'cod'
                    ? 'pending'
                    : 'created',

                'response' => null,
            ]);

            /*
             * Consume coupon only after order exists.
             */
            if ($coupon) {
                $this->couponService->consume(
                    coupon: $coupon,
                    user: User::find($userId),
                    orderId: $order->id,
                    discountAmount: $discount
                );
            }

            /*
             * Clear cart after successful order creation.
             */
            $cart->items()->delete();

            $this->restorePreviousCartAfterBuyNow($cart);

            return $order->fresh([
                'items',
                'payment',
            ]);
        });
    }

    /**
     * Get user's cart.
     */
    protected function getCart(int $userId): ?Cart
    {
        return Cart::query()
            ->where('user_id', $userId)
            ->first();
    }

    /**
     * Current product variant selling price.
     */
    protected function getVariantPrice(
        ProductVariant $variant
    ): float {
        $salePrice = $variant->sale_price;

        if (
            $salePrice !== null &&
            (float) $salePrice > 0 &&
            (float) $salePrice < (float) $variant->price
        ) {
            return round((float) $salePrice, 2);
        }

        return round((float) $variant->price, 2);
    }

    /**
     * Stock validation.
     */
    protected function ensureStock(
        ProductVariant $variant,
        int $quantity
    ): void {
        $stock = (int) $variant->stock;

        if ($stock <= 0) {
            throw new RuntimeException(
                'The selected variant is out of stock.'
            );
        }

        if ($stock < $quantity) {
            throw new RuntimeException(
                "Only {$stock} item(s) are available for the selected variant."
            );
        }
    }

    /**
     * Shipping calculation.
     *
     * Current documentation does not define a separate shipping
     * pricing rule, so checkout currently uses ₹0 shipping.
     *
     * This method is intentionally isolated so the rule can be
     * changed later without touching order creation.
     */
    protected function calculateShipping(
        float $subtotal,
        float $discount
    ): float {
        return 0;
    }

    /**
     * COD advance calculation.
     *
     * Takes the highest configured advance amount from the
     * selected cart variants.
     *
     * Example:
     * Product A = ₹100 advance
     * Product B = ₹300 advance
     * Final COD advance = ₹300
     */
    protected function calculateCodAdvance(
        Cart $cart,
        ?\Illuminate\Support\Collection $variants = null
    ): float {
        $advance = 0;

        foreach ($cart->items as $cartItem) {

            $variantId = $cartItem->product_variant_id
                ?: $cartItem->variant_id;

            if (! $variantId) {
                continue;
            }

            $variant = $variants?->get($variantId)
                ?: ProductVariant::query()->whereKey($variantId)->first();

            if (! $variant) {
                continue;
            }

            if (! $variant->cod_available) {
                throw new RuntimeException(
                    "COD is not available for {$variant->sku}."
                );
            }

            $variantAdvance = (float) (
                $variant->cod_advance_amount ?? 0
            );

            $advance = max(
                $advance,
                $variantAdvance
            );
        }

        return round($advance, 2);
    }

    /**
     * Generate unique order number.
     */
    protected function generateOrderNumber(): string
    {
        do {
            $orderNumber =
                'PG-' .
                now()->format('Ymd') .
                '-' .
                strtoupper(
                    Str::random(6)
                );

        } while (
            Order::query()
                ->where('order_number', $orderNumber)
                ->exists()
        );

        return $orderNumber;
    }


    public function createRazorpayOrder(
        int $userId,
        string $couponCode = '',
        string $paymentMethod = 'razorpay'
    ): array {
        $summary = $this->summary(
            userId: $userId,
            couponCode: $couponCode !== '' ? $couponCode : null,
            paymentMethod: $paymentMethod
        );

        if ($paymentMethod === 'cod') {
            if (! $summary['cod_available']) {
                throw new RuntimeException(
                    $summary['cod_message']
                    ?: 'Cash on Delivery is not available for this order.'
                );
            }

            $paymentAmount = (float) $summary['cod_advance_amount'];

            if ($paymentAmount <= 0) {
                throw new RuntimeException('Invalid COD advance amount.');
            }
        } else {
            $paymentAmount = (float) $summary['total_amount'];

            if ($paymentAmount <= 0) {
                throw new RuntimeException('Invalid checkout amount.');
            }
        }

        $receipt = 'PG-' . now()->format('YmdHis') . '-' . $userId;

        $razorpayOrder = $this->razorpayService->createOrder(
            amount: $paymentAmount,
            receipt: $receipt,
            notes: [
                'user_id' => (string) $userId,
                'payment_method' => $paymentMethod,
                'coupon_code' => (string) ($summary['coupon_code'] ?? ''),
            ]
        );

        return [
            'success' => true,
            'razorpay_order_id' => $razorpayOrder->id,
            'amount' => $paymentAmount,
            'currency' => 'INR',
            'key' => config('services.razorpay.key'),

            'payment_method' => $paymentMethod,

            'subtotal' => (float) $summary['subtotal'],
            'discount' => (float) $summary['discount'],
            'shipping_amount' => (float) $summary['shipping_amount'],
            'total_amount' => (float) $summary['total_amount'],

            'cod_available' => (bool) $summary['cod_available'],
            'cod_advance_amount' => (float) $summary['cod_advance_amount'],
            'cod_amount' => (float) $summary['cod_amount'],

            'coupon_code' => $summary['coupon_code'],
        ];
    }
    protected function restorePreviousCartAfterBuyNow(Cart $cart): void
    {
        if (!session()->pull('buy_now_checkout')) {
            return;
        }

        $previousItems = session()->pull('buy_now_previous_items', []);

        foreach ($previousItems as $item) {
            $cart->items()->create($item);
        }
    }
}
