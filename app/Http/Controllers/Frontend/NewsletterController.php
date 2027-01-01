<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $email = strtolower(trim($validated['email']));

        if (NewsletterSubscriber::where('email', $email)->exists()) {
            return response()->json([
                'success' => false,
                'message' => __('This email is already subscribed.'),
            ], 409);
        }

        NewsletterSubscriber::create([
            'email' => $email,
            'is_active' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => __('You have subscribed successfully.'),
        ]);
    }
}
