<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        return view('admin.customers.index');
    }

    public function data(Request $request): JsonResponse
    {
        $search = trim((string) $request->input('search', ''));

        $customers = User::query()
            ->withCount('orders')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($customerQuery) use ($search) {
                    $customerQuery
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('mobile', 'like', "%{$search}%");
                });
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return response()->json([
            'success' => true,
            'html' => view(
                'admin.customers.partials.table',
                compact('customers')
            )->render(),
            'pagination' => view(
                'admin.customers.partials.pagination',
                ['paginator' => $customers]
            )->render(),
            'total' => $customers->total(),
        ]);
    }
}
