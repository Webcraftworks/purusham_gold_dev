<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\UrlWindow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReviewController extends Controller
{
    public function index()
    {
        return view('admin.reviews.index', [
            'products' => Product::where('status', true)
                ->orderBy('name')
                ->get(['id', 'name']),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $mediaRules = [
            'nullable',
            'file',
            'mimes:jpg,jpeg,png,webp,mp4,mov,webm,avi',
            'max:15360',
        ];

        if ($request->hasFile('media') && str_starts_with($request->file('media')->getMimeType(), 'image/')) {
            $mediaRules[] = 'max:1024';
        }

        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'name' => ['required', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:255'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'review' => ['required', 'string', 'min:5', 'max:2000'],
            'media' => $mediaRules,
        ]);

        $mediaPath = null;
        $mediaType = null;

        if ($request->hasFile('media')) {
            $media = $request->file('media');
            $mediaPath = $media->store('reviews', 'public');
            $mediaType = str_starts_with($media->getMimeType(), 'video/')
                ? 'video'
                : 'image';
        }

        Review::create([
            'product_id' => $validated['product_id'],
            'name' => $validated['name'],
            'email' => $validated['email'] ?? null,
            'image' => $mediaPath,
            'media_type' => $mediaType,
            'rating' => $validated['rating'],
            'review' => $validated['review'],
            'source' => 'admin',
            'is_approved' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Review added successfully.',
        ]);
    }

    public function data(Request $request): JsonResponse
    {
        $query = Review::query()
            ->with('product:id,name')
            ->latest('id');

        $search = trim((string) $request->input('search', ''));

        if ($search !== '') {
            $query->where(function ($reviewQuery) use ($search) {
                $reviewQuery
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('review', 'like', "%{$search}%")
                    ->orWhereHas('product', function ($productQuery) use ($search) {
                        $productQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $status = $request->input('status');

        if ($status === 'approved') {
            $query->where('is_approved', true);
        } elseif ($status === 'pending') {
            $query->where('is_approved', false);
        }

        $reviews = $query
            ->paginate(10)
            ->withQueryString();

        return response()->json([
            'success' => true,
            'html' => view(
                'admin.reviews.partials.table',
                compact('reviews')
            )->render(),
            'pagination' => view(
                'admin.reviews.partials.pagination',
                [
                    'paginator' => $reviews,
                    'elements' => UrlWindow::make($reviews),
                ]
            )->render(),
            'total' => $reviews->total(),
        ]);
    }

    public function toggleApproval(Review $review): JsonResponse
    {
        $review->update([
            'is_approved' => ! $review->is_approved,
        ]);

        return response()->json([
            'success' => true,
            'message' => $review->is_approved
                ? 'Review approved successfully.'
                : 'Review moved to pending.',
        ]);
    }
}
