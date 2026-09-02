<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Throwable;

class CouponController extends Controller
{
    /**
     * Coupon listing page.
     */
    public function index()
    {
        return view('admin.coupons.index');
    }

    /**
     * AJAX coupon listing/search/filter.
     */
    public function data(Request $request): JsonResponse
    {
        $query = Coupon::query();

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */
        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', '%' . $search . '%');
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Status Filter
        |--------------------------------------------------------------------------
        */
        $status = $request->input('status');

        if ($status === 'active') {
            $query->where('is_active', true)
                ->where(function ($q) {
                    $q->whereNull('start_date')
                        ->orWhere('start_date', '<=', now());
                })
                ->where(function ($q) {
                    $q->whereNull('expiry_date')
                        ->orWhere('expiry_date', '>=', now());
                });
        }

        if ($status === 'inactive') {
            $query->where('is_active', false);
        }

        if ($status === 'expired') {
            $query->whereNotNull('expiry_date')
                ->where('expiry_date', '<', now());
        }

        /*
        |--------------------------------------------------------------------------
        | Pagination
        |--------------------------------------------------------------------------
        */
        $coupons = $query
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return response()->json([
            'success' => true,
            'html' => view(
                'admin.coupons.partials.table',
                compact('coupons')
            )->render(),
            'pagination' => view(
                'admin.coupons.partials.pagination',
                compact('coupons')
            )->render(),
        ]);
    }

    /**
     * Create coupon form.
     */
    public function create()
    {
        return view('admin.coupons.form', [
            'coupon' => null,
        ]);
    }

    /**
     * Store new coupon.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $this->validateCoupon($request);

        /*
        |--------------------------------------------------------------------------
        | Normalize Coupon Code
        |--------------------------------------------------------------------------
        */
        $validated['code'] = strtoupper(trim($validated['code']));

        /*
        |--------------------------------------------------------------------------
        | Never accept used_count from request.
        |--------------------------------------------------------------------------
        */
        $validated['used_count'] = 0;

        try {
            $coupon = DB::transaction(function () use ($validated) {
                return Coupon::create($validated);
            });

            return response()->json([
                'success' => true,
                'message' => 'Coupon created successfully.',
                'coupon_id' => $coupon->id,
                'redirect' => route('admin.coupons.index'),
            ], 201);

        } catch (QueryException $e) {

            /*
            |--------------------------------------------------------------------------
            | Duplicate code race-condition protection.
            |--------------------------------------------------------------------------
            */
            if ((int) $e->getCode() === 23000) {
                return response()->json([
                    'success' => false,
                    'message' => 'This coupon code already exists.',
                ], 422);
            }

            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Unable to create coupon right now.',
            ], 500);

        } catch (Throwable $e) {

            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong while creating the coupon.',
            ], 500);
        }
    }

    /**
     * Edit coupon form.
     */
    public function edit(Coupon $coupon)
    {
        return view('admin.coupons.form', compact('coupon'));
    }

    /**
     * Update coupon.
     */
    public function update(Request $request, Coupon $coupon): JsonResponse
    {
        $validated = $this->validateCoupon($request, $coupon);

        /*
        |--------------------------------------------------------------------------
        | Normalize code.
        |--------------------------------------------------------------------------
        */
        $validated['code'] = strtoupper(trim($validated['code']));

        /*
        |--------------------------------------------------------------------------
        | IMPORTANT:
        | used_count must never come from frontend.
        |--------------------------------------------------------------------------
        */
        unset($validated['used_count']);

        /*
        |--------------------------------------------------------------------------
        | Prevent reducing usage limit below already-used coupons.
        |--------------------------------------------------------------------------
        */
        if (
            isset($validated['usage_limit']) &&
            $validated['usage_limit'] !== null &&
            (int) $validated['usage_limit'] < (int) $coupon->used_count
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Usage limit cannot be less than the current used count of '
                    . $coupon->used_count . '.',
                'errors' => [
                    'usage_limit' => [
                        'Usage limit cannot be less than current usage.',
                    ],
                ],
            ], 422);
        }

        try {
            DB::transaction(function () use ($coupon, $validated) {
                $coupon->update($validated);
            });

            return response()->json([
                'success' => true,
                'message' => 'Coupon updated successfully.',
                'redirect' => route('admin.coupons.index'),
            ]);

        } catch (QueryException $e) {

            if ((int) $e->getCode() === 23000) {
                return response()->json([
                    'success' => false,
                    'message' => 'This coupon code already exists.',
                ], 422);
            }

            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Unable to update coupon right now.',
            ], 500);

        } catch (Throwable $e) {

            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong while updating the coupon.',
            ], 500);
        }
    }

    /**
     * Enable / Disable coupon.
     */
    public function toggleStatus(Coupon $coupon): JsonResponse
    {
        try {
            $coupon->update([
                'is_active' => ! $coupon->is_active,
            ]);

            return response()->json([
                'success' => true,
                'message' => $coupon->is_active
                    ? 'Coupon enabled successfully.'
                    : 'Coupon disabled successfully.',
                'status' => (bool) $coupon->is_active,
            ]);

        } catch (Throwable $e) {

            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Unable to change coupon status right now.',
            ], 500);
        }
    }

    /**
     * Validate coupon request.
     *
     * This validation is intentionally server-side.
     */
    private function validateCoupon(
        Request $request,
        ?Coupon $coupon = null
    ): array {
        $validated = $request->validate(
            [
                /*
                |--------------------------------------------------------------------------
                | Coupon Code
                |--------------------------------------------------------------------------
                */
                'code' => [
                    'required',
                    'string',
                    'max:100',
                    'regex:/^[A-Za-z0-9_-]+$/',
                    Rule::unique('coupons', 'code')
                        ->ignore($coupon?->id),
                ],

                /*
                |--------------------------------------------------------------------------
                | Discount
                |--------------------------------------------------------------------------
                */
                'discount_type' => [
                    'required',
                    Rule::in(['percentage', 'fixed']),
                ],

                'discount_value' => [
                    'required',
                    'numeric',
                    'min:0.01',
                ],

                'minimum_order_amount' => [
                    'nullable',
                    'numeric',
                    'min:0',
                ],

                'maximum_discount' => [
                    'nullable',
                    'numeric',
                    'min:0',
                ],

                /*
                |--------------------------------------------------------------------------
                | Usage Rules
                |--------------------------------------------------------------------------
                */
                'usage_limit' => [
                    'nullable',
                    'integer',
                    'min:1',
                ],

                'per_user_limit' => [
                    'required',
                    'integer',
                    'min:1',
                ],

                'first_order_only' => [
                    'nullable',
                    'boolean',
                ],

                /*
                |--------------------------------------------------------------------------
                | Dates
                |--------------------------------------------------------------------------
                */
                'start_date' => [
                    'nullable',
                    'date',
                ],

                'expiry_date' => [
                    'nullable',
                    'date',
                    'after_or_equal:start_date',
                ],

                /*
                |--------------------------------------------------------------------------
                | Status
                |--------------------------------------------------------------------------
                */
                'is_active' => [
                    'nullable',
                    'boolean',
                ],
            ],
            [
                'code.required' => 'Coupon code is required.',
                'code.regex' => 'Coupon code may contain only letters, numbers, hyphens and underscores.',
                'code.unique' => 'This coupon code already exists.',

                'discount_type.required' => 'Please select a discount type.',
                'discount_type.in' => 'Invalid discount type.',

                'discount_value.required' => 'Discount value is required.',
                'discount_value.numeric' => 'Discount value must be a valid number.',
                'discount_value.min' => 'Discount value must be greater than zero.',

                'minimum_order_amount.numeric' => 'Minimum order amount must be a valid number.',
                'maximum_discount.numeric' => 'Maximum discount must be a valid number.',

                'usage_limit.integer' => 'Usage limit must be a whole number.',
                'usage_limit.min' => 'Usage limit must be at least 1.',

                'per_user_limit.required' => 'Per-user usage limit is required.',
                'per_user_limit.integer' => 'Per-user usage limit must be a whole number.',
                'per_user_limit.min' => 'Per-user usage limit must be at least 1.',

                'start_date.date' => 'Invalid start date.',
                'expiry_date.date' => 'Invalid expiry date.',
                'expiry_date.after_or_equal' => 'Expiry date must be on or after the start date.',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Server-side Percentage Limit
        |--------------------------------------------------------------------------
        */
        if (
            $validated['discount_type'] === 'percentage' &&
            (float) $validated['discount_value'] > 100
        ) {
            abort(
                response()->json([
                    'success' => false,
                    'message' => 'Percentage discount cannot be greater than 100%.',
                    'errors' => [
                        'discount_value' => [
                            'Percentage discount cannot be greater than 100%.',
                        ],
                    ],
                ], 422)
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Maximum Discount
        |
        | For fixed discount, maximum_discount has no practical meaning.
        | We remove it so stale frontend values cannot affect the coupon.
        |--------------------------------------------------------------------------
        */
        if ($validated['discount_type'] === 'fixed') {
            $validated['maximum_discount'] = null;
        }

        /*
        |--------------------------------------------------------------------------
        | Normalize Boolean Fields
        |--------------------------------------------------------------------------
        */
        $validated['first_order_only'] = (bool) (
            $validated['first_order_only'] ?? false
        );

        $validated['is_active'] = (bool) (
            $validated['is_active'] ?? false
        );

        /*
        |--------------------------------------------------------------------------
        | Empty Date Values
        |--------------------------------------------------------------------------
        */
        $validated['start_date'] = $validated['start_date'] ?? null;
        $validated['expiry_date'] = $validated['expiry_date'] ?? null;

        return $validated;
    }
}
