<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\Order\CheckoutService;
use App\Services\Order\CouponService;
use App\Services\Payment\RazorpayService;
use App\Models\City;
use App\Models\Country;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use RuntimeException;
use App\Models\Payment;
use App\Models\State;
use App\Models\User;
use App\Services\Shipping\ShiprocketService;
use App\Services\Order\OrderConfirmationNotifier;


class CheckoutController extends Controller
{
    public function __construct(
        protected CheckoutService $checkoutService,
        protected CouponService $couponService,
        protected RazorpayService $razorpayService,
        protected ShiprocketService $shiprocketService,
        protected OrderConfirmationNotifier $orderConfirmationNotifier
    ) {
    }

    /**
     * Checkout page.
     */
    public function index(): View
    {
        $user = $this->checkoutUser();

        $addresses = $user
            ? $user->addresses()
                ->orderByDesc('is_default')
                ->latest()
                ->get()
            : collect();

        $defaultAddress = $addresses->first();

        $countries = Country::query()
            ->where('status', true)
            ->orderBy('name')
            ->get(['id', 'name', 'iso', 'phonecode']);

        $states = State::query()
            ->where('status', true)
            ->orderBy('state_name')
            ->get(['id', 'state_name']);

        $cities = City::query()
            ->where('status', true)
            ->orderBy('city_name')
            ->get(['id', 'state_id', 'city_name']);

        return view('frontend.checkout.index', compact(
            'user',
            'addresses',
            'defaultAddress',
            'countries',
            'states',
            'cities'
        ));
    }

    /**
     * Return fresh checkout summary.
     *
     * Frontend prices are never trusted.
     */
    public function summary(Request $request): JsonResponse
    {
        try {
            $summary = $this->checkoutService->summary(
                userId: $this->checkoutUserId(),
                couponCode: $request->input('coupon_code'),
                paymentMethod: $request->input('payment_method', 'razorpay')
            );

            return response()->json([
                'success' => true,
                ...$summary,
            ]);
        } catch (RuntimeException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function checkDelivery(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'pincode' => ['required', 'string', 'regex:/^[1-9][0-9]{5}$/'],
            'weight' => ['nullable', 'numeric', 'min:0.1', 'max:50'],
            'cod' => ['nullable', 'in:0,1,true,false'],
        ]);

        try {
            return response()->json([
                'success' => true,
                ...$this->shiprocketService->checkServiceability(
                    $validated['pincode'],
                    (float) ($validated['weight'] ?? 0.5),
                    filter_var($validated['cod'] ?? false, FILTER_VALIDATE_BOOLEAN)
                ),
            ]);
        } catch (RuntimeException $exception) {
            return response()->json([
                'success' => false,
                'configured' => $this->shiprocketService->isConfigured(),
                'message' => $exception->getMessage(),
            ], $this->shiprocketService->isConfigured() ? 422 : 503);
        }
    }

    /**
     * Apply coupon.
     */
    public function applyCoupon(
        Request $request,
        CouponService $couponService
    ): JsonResponse {
        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:100',
            ],
        ]);

        try {
            /*
             * Get fresh cart subtotal from DB.
             */
            $summary = $this->checkoutService->summary(
                userId: $this->checkoutUserId()
            );

            $result = $couponService->validate(
                code: $validated['code'],
                orderAmount: (float) $summary['subtotal'],
                user: $this->checkoutUser()
            );

            if (! $result['success']) {
                return response()->json(
                    $result,
                    422
                );
            }

            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'coupon_code' => $result['coupon_code'],
                'discount_amount' => $result['discount_amount'],
                'subtotal' => $summary['subtotal'],
                'shipping_amount' => $summary['shipping_amount'],
                'total_amount' => round(
                    max(
                        0,
                        $summary['subtotal']
                        - $result['discount_amount']
                        + $summary['shipping_amount']
                    ),
                    2
                ),
            ]);
        } catch (RuntimeException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Remove coupon.
     */
    public function removeCoupon(): JsonResponse
    {
        try {
            $summary = $this->checkoutService->summary(
                userId: $this->checkoutUserId()
            );

            return response()->json([
                'success' => true,
                'message' => 'Coupon removed successfully.',
                'coupon_code' => null,
                'discount_amount' => 0,
                'subtotal' => $summary['subtotal'],
                'shipping_amount' => $summary['shipping_amount'],
                'total_amount' => $summary['total_amount'],
            ]);
        } catch (RuntimeException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Create normal order.
     *
     * Razorpay order creation will be handled separately.
     */
    public function placeOrder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:150',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
            ],

            'country_code' => [
                'required',
                'string',
                'regex:/^\+\d{1,4}$/',
            ],

            'mobile' => [
                'required',
                'string',
                'regex:/^[0-9]{7,15}$/',
            ],

            'address' => [
                'required',
                'string',
                'max:500',
            ],

            'landmark' => [
                'nullable',
                'string',
                'max:255',
            ],

            'city' => [
                'required',
                'string',
                'max:100',
            ],

            'state' => [
                'required',
                'string',
                'max:100',
            ],

            'pincode' => [
                'required',
                'string',
                'regex:/^[1-9][0-9]{5}$/',
            ],

            'country' => [
                'required',
                'string',
                'max:100',
            ],

            'order_notes' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'payment_method' => [
                'required',
                'in:razorpay,cod',
            ],

            'coupon_code' => [
                'nullable',
                'string',
                'max:100',
            ],
            'payment_method' => ['required', 'in:razorpay,cod'],
        ]);

        try {
            $this->assertDeliveryIsServiceable(
                $validated['pincode'],
                $validated['payment_method'] === 'cod'
            );

            /*
             * Razorpay is NOT placed through this endpoint.
             * First create Razorpay order, then verify payment.
             */
            if (
                $validated['payment_method'] === 'razorpay' ||
                $validated['payment_method'] === 'cod'
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please continue with payment.',
                    'use_razorpay' => true,
                ], 422);
            }

            $order = $this->checkoutService->createOrder(
                userId: $this->checkoutUserId(),
                data: $validated
            );

            return response()->json([
                'success' => true,
                'message' => 'Order placed successfully.',
                'order_number' => $order->order_number,
                'redirect_url' => route(
                    'checkout.thank-you',
                    $order->order_number
                ),
            ]);
        } catch (RuntimeException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Unable to place your order right now. Please try again.',
            ], 500);
        }
    }

    /**
     * Razorpay order creation.
     *
     * Payment gateway integration will be connected next.
     */
    public function createRazorpayOrder(Request $request): JsonResponse
    {
       $validated = $request->validate([
            'coupon_code' => ['nullable', 'string', 'max:100'],
            'payment_method' => ['required', 'in:razorpay,cod'],
        ]);
        try {
            $result = $this->checkoutService->createRazorpayOrder(
                userId: $this->checkoutUserId(),
                couponCode: trim($validated['coupon_code'] ?? ''),
                paymentMethod: $validated['payment_method']
            );

            $request->session()->put('razorpay_checkout', [
                'user_id' => $this->checkoutUserId(),
                'razorpay_order_id' => $result['razorpay_order_id'],
                'amount' => (float) $result['amount'],
                'coupon_code' => $result['coupon_code'] ?? null,
                'payment_method' => $validated['payment_method'],
            ]);

            return response()->json($result);

        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Verify Razorpay payment.
     *
     * Payment verification will be connected next.
     */
    public function verifyPayment(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'razorpay_order_id' => ['required', 'string', 'max:255'],
            'razorpay_payment_id' => ['required', 'string', 'max:255'],
            'razorpay_signature' => ['required', 'string', 'max:255'],
            'payment_method' => ['required', 'in:razorpay,cod'],

            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255'],
            'country_code' => ['required', 'string', 'regex:/^\+\d{1,4}$/'],
            'mobile' => ['required', 'string', 'regex:/^[0-9]{7,15}$/'],
            'address' => ['required', 'string', 'max:500'],
            'landmark' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'pincode' => ['required', 'string', 'regex:/^[1-9][0-9]{5}$/'],
            'country' => ['required', 'string', 'max:100'],
            'order_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        try {
            $user = $this->checkoutUser();

            if (! $user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please login to continue.',
                ], 401);
            }

            $accountPassword = null;

            /*
            |--------------------------------------------------------------------------
            | Duplicate verification protection
            |--------------------------------------------------------------------------
            */

            $existingPayment = Payment::query()
                ->where('gateway_payment_id', $validated['razorpay_payment_id'])
                ->with('order')
                ->first();

            if ($existingPayment && $existingPayment->order) {
                return response()->json([
                    'success' => true,
                    'message' => 'Payment already verified.',
                    'order_number' => $existingPayment->order->order_number,
                    'redirect_url' => route(
                        'checkout.thank-you',
                        $existingPayment->order->order_number
                    ),
                ]);
            }

            if (
                ! Auth::guard('web')->check() &&
                str_ends_with((string) $user->email, '@checkout.local')
            ) {
                $account = $this->checkoutService->prepareGuestAccount($user, $validated);
                $user = $account['user'];
                $accountPassword = $account['password'];
                session()->put('guest_checkout_user_id', $user->id);
            }

            $this->assertDeliveryIsServiceable(
                $validated['pincode'],
                $validated['payment_method'] === 'cod'
            );

            /*
            |--------------------------------------------------------------------------
            | Check Razorpay checkout session
            |--------------------------------------------------------------------------
            */

            $razorpayCheckout = $request->session()->get(
                'razorpay_checkout'
            );

            if (! $razorpayCheckout) {
                return response()->json([
                    'success' => false,
                    'message' => 'Razorpay checkout session expired. Please try again.',
                ], 422);
            }

            if (
                (int) ($razorpayCheckout['user_id'] ?? 0)
                !== (int) $user->id
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid checkout session.',
                ], 422);
            }

            if (
                ($razorpayCheckout['razorpay_order_id'] ?? '')
                !== $validated['razorpay_order_id']
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid Razorpay order.',
                ], 422);
            }

            /*
            |--------------------------------------------------------------------------
            | Verify Razorpay signature
            |--------------------------------------------------------------------------
            */

            $signatureVerified = $this->razorpayService
                ->verifyPaymentSignature(
                    razorpayOrderId: $validated['razorpay_order_id'],
                    razorpayPaymentId: $validated['razorpay_payment_id'],
                    razorpaySignature: $validated['razorpay_signature']
                );

            if (! $signatureVerified) {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment signature verification failed.',
                ], 422);
            }

            /*
            |--------------------------------------------------------------------------
            | Fetch payment from Razorpay
            |--------------------------------------------------------------------------
            */

            $razorpayPayment = $this->razorpayService
                ->fetchPayment(
                    $validated['razorpay_payment_id']
                );

            if (($razorpayPayment->order_id ?? null)
                !== $validated['razorpay_order_id']) {

                return response()->json([
                    'success' => false,
                    'message' => 'Payment does not belong to this order.',
                ], 422);
            }

            if (($razorpayPayment->status ?? '') !== 'captured') {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment has not been captured yet.',
                ], 422);
            }

            /*
            |--------------------------------------------------------------------------
            | Fetch Razorpay order
            |--------------------------------------------------------------------------
            */

            $razorpayOrder = $this->razorpayService
                ->fetchOrder(
                    $validated['razorpay_order_id']
                );

            $gatewayAmount = (int) ($razorpayOrder->amount ?? 0);
            $paymentAmount = (int) ($razorpayPayment->amount ?? 0);

            if ($gatewayAmount <= 0 || $paymentAmount !== $gatewayAmount) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid payment amount.',
                ], 422);
            }

            /*
            |--------------------------------------------------------------------------
            | Recalculate checkout amount on server
            |--------------------------------------------------------------------------
            */

            $couponCode = trim(
                $razorpayCheckout['coupon_code'] ?? ''
            );

            $summary = $this->checkoutService->summary(
                userId: (int) $user->id,
                couponCode: $couponCode !== ''
                    ? $couponCode
                    : null,
                paymentMethod: $validated['payment_method']
            );

            if ($validated['payment_method'] === 'cod') {
                if (! $summary['cod_available']) {
                    return response()->json([
                        'success' => false,
                        'message' => $summary['cod_message']
                            ?: 'Cash on Delivery is not available.',
                    ], 422);
                }

                $expectedAmount = (int) round(
                    ((float) $summary['cod_advance_amount']) * 100
                );
            } else {
                $expectedAmount = (int) round(
                    ((float) $summary['total_amount']) * 100
                );
            }

            if ($paymentAmount !== $expectedAmount) {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment amount does not match the current checkout amount.',
                ], 422);
            }

            /*
            |--------------------------------------------------------------------------
            | Create internal order
            |--------------------------------------------------------------------------
            */

            $order = $this->checkoutService->createOrder(
                userId: (int) $user->id,
                data: [
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'mobile' => $validated['mobile'],
                    'address' => $validated['address'],
                    'landmark' => $validated['landmark'] ?? '',
                    'city' => $validated['city'],
                    'state' => $validated['state'],
                    'pincode' => $validated['pincode'],
                    'country' => $validated['country'],
                    'order_notes' => $validated['order_notes'] ?? '',
                   'payment_method' => $validated['payment_method'],
                    'coupon_code' => $couponCode !== ''
                        ? $couponCode
                        : null,
                ]
            );

            /*
            |--------------------------------------------------------------------------
            | Mark payment/order as paid
            |--------------------------------------------------------------------------
            */

            $payment = $order->payment()->first();

            if (! $payment) {
                throw new RuntimeException(
                    'Internal payment record was not created.'
                );
            }

            $payment->forceFill([
                'gateway_order_id' => $validated['razorpay_order_id'],
                'gateway_payment_id' => $validated['razorpay_payment_id'],
                'gateway_signature' => $validated['razorpay_signature'],
                'amount' => $paymentAmount / 100,
                'status' => 'paid',
                'response' => json_encode([
                    'id' => $razorpayPayment->id ?? null,
                    'order_id' => $razorpayPayment->order_id ?? null,
                    'amount' => $razorpayPayment->amount ?? null,
                    'currency' => $razorpayPayment->currency ?? null,
                    'status' => $razorpayPayment->status ?? null,
                    'method' => $razorpayPayment->method ?? null,
                ], JSON_UNESCAPED_SLASHES),
            ])->save();

            $order->forceFill([
                'payment_status' => 'paid',
                'status' => 'confirmed',
                'razorpay_order_id' => $validated['razorpay_order_id'],
                'razorpay_payment_id' => $validated['razorpay_payment_id'],
            ])->save();

            $this->orderConfirmationNotifier->send(
                $order->fresh(['items', 'payment']),
                $accountPassword
            );

            /*
            |--------------------------------------------------------------------------
            | Clear Razorpay checkout session
            |--------------------------------------------------------------------------
            */

            $request->session()->forget('razorpay_checkout');

            return response()->json([
                'success' => true,
                'message' => 'Payment verified and order placed successfully.',
                'order_number' => $order->order_number,
                'redirect_url' => route(
                    'checkout.thank-you',
                    $order->order_number
                ),
            ]);

        } catch (RuntimeException $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);

        } catch (\Throwable $e) {

            report($e);

            if (str_contains(strtolower($e->getMessage()), 'curl error 28')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Razorpay verification service timed out. Your payment was not marked as failed. Please wait a moment and try verification again.',
                ], 503);
            }

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'error' => class_basename($e),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ], 500);
        }
    }

    /**
     * Thank-you page.
     */
    public function thankYou(
        string $orderNumber
    ): View {
        return view(
            'frontend.checkout.thank-you',
            compact('orderNumber')
        );
    }

    private function checkoutUser(): ?User
    {
        $authenticatedUser = Auth::guard('web')->user();

        if ($authenticatedUser) {
            return $authenticatedUser;
        }

        $guestUserId = session('guest_checkout_user_id');

        return $guestUserId ? User::find($guestUserId) : null;
    }

    private function checkoutUserId(): int
    {
        $user = $this->checkoutUser();

        abort_unless($user, 422, 'Please start checkout from Buy Now.');

        return (int) $user->id;
    }

    private function assertDeliveryIsServiceable(string $pincode, bool $cod): void
    {
        $result = $this->shiprocketService->checkServiceability(
            deliveryPostcode: $pincode,
            cod: $cod
        );

        if (! $result['serviceable']) {
            throw new RuntimeException('Delivery is not available for this pincode.');
        }
    }
}
