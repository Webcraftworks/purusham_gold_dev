<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product)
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

        $review = Review::create([
            'product_id' => $product->id,
            'user_id' => Auth::id(),
            'name' => Auth::user()->name,
            'email' => Auth::user()->email,
            'image' => $mediaPath,
            'media_type' => $mediaType,
            'rating' => $validated['rating'],
            'review' => $validated['review'],
            'source' => 'website',
            'is_approved' => $validated['rating'] >= 4,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Thank you! Your review has been submitted for approval.',
            'review_id' => $review->id,
        ]);
    }
}
