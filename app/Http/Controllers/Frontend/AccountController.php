<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use App\Models\Order;
use App\Models\User;

class AccountController extends Controller
{
    public function dashboard()
    {
        return view('frontend.account.dashboard');
    }


    public function profile()
    {
        return view('frontend.account.profile');
    }


    public function updateProfile(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = Auth::guard('web')->user();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'min:2',
                'max:100',
            ],

            'mobile' => [
                'required',
                'string',
                'max:20',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->ignore($user->id),
            ],
        ]);


        $user->update([
            'name' => $validated['name'],
            'mobile' => $validated['mobile'],
            'email' => $validated['email'],
        ]);


        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully.',
        ]);
    }

    public function updateMobile(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'mobile' => [
                'required',
                'string',
                'max:20',
                'regex:/^[0-9+()\-\s]{7,20}$/',
            ],
        ]);

        /** @var User $user */
        $user = Auth::guard('web')->user();
        $user->update(['mobile' => $validated['mobile']]);

        return response()->json([
            'success' => true,
            'message' => 'Phone number updated successfully.',
        ]);
    }


    public function orders(Request $request)
    {
        return view('frontend.account.orders');
    }


    public function ordersData(Request $request): JsonResponse
    {
        $orders = Order::query()
            ->where(
                'user_id',
                Auth::guard('web')->id()
            )
            ->latest()
            ->paginate(10);


        return response()->json([
            'success' => true,

            'html' => view(
                'frontend.account.partials.order-list',
                compact('orders')
            )->render(),

            'pagination' => view(
                'frontend.account.partials.order-pagination',
                compact('orders')
            )->render(),
        ]);
    }


    public function orderDetail(string $orderNumber)
    {
        $order = Order::query()
            ->where(
                'user_id',
                Auth::guard('web')->id()
            )
            ->where(
                'order_number',
                $orderNumber
            )
            ->with([
                'items.product',
                'items.variant',
                'payment',
                'shippingLabel',
            ])
            ->firstOrFail();


        return view(
            'frontend.account.order-detail',
            compact('order')
        );
    }
}
