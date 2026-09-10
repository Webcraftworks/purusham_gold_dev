<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ProductBadgeService;
use Illuminate\Http\Request;

class ProductBadgeController extends Controller
{
    public function index(ProductBadgeService $badgeService)
    {
        return view('admin.product-badges.index', [
            'badges' => $badgeService->all(),
        ]);
    }

    public function store(Request $request, ProductBadgeService $badgeService)
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:50'],
        ]);

        $badgeService->add($validated['label']);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Product badge added successfully.',
            ]);
        }

        return back()->with('success', 'Product badge added successfully.');
    }

    public function destroy(string $value, Request $request, ProductBadgeService $badgeService)
    {
        $badgeService->remove($value);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Product badge removed successfully.',
            ]);
        }

        return back()->with('success', 'Product badge removed successfully.');
    }
}
