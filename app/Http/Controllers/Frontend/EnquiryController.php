<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\EnquiryNotificationMail;
use App\Mail\ProductEnquiryNotificationMail;
use App\Models\Enquiry;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class EnquiryController extends Controller
{
    public function campaign()
    {
        $product = Product::with('images')->where('status', 'active')->latest()->first();
        $photo = $product?->featured_image ?: $product?->images->first()?->image;

        return view('frontend.pages.campaign', compact('product', 'photo'));
    }

    public function campaignStore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'mobile' => ['required', 'digits:10'],
            'email' => ['nullable', 'email', 'max:255'],
        ]);

        $enquiry = Enquiry::create([
            'name' => $validated['name'],
            'mobile' => $validated['mobile'],
            'email' => $validated['email'] ?? null,
            'subject' => 'Campaign Lead',
            'message' => __('Lead captured from the campaign page.'),
            'status' => 'new',
        ]);
        if (! $this->notifyAdmins($enquiry)) {
            return response()->json([
                'success' => false,
                'message' => __('Your enquiry was saved, but the notification email could not be sent. Please try again later.'),
            ], 503);
        }

        return response()->json(['success' => true, 'message' => __('Thank you. We will contact you shortly.')]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255'],
            'mobile' => ['required', 'string', 'max:20'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        $enquiry = Enquiry::create($validated);
        if (! $this->notifyAdmins($enquiry)) {
            return response()->json([
                'success' => false,
                'message' => __('Your enquiry was saved, but the notification email could not be sent. Please try again later.'),
            ], 503);
        }

        return response()->json([
            'success' => true,
            'message' => __('Thank you. Your enquiry has been sent successfully.'),
        ]);
    }

    public function productStore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'name' => ['required', 'string', 'max:150'],
            'mobile' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        $product = Product::whereKey($validated['product_id'])
            ->where('enquiry_only', true)
            ->whereIn('status', ['active', 'coming_soon'])
            ->first();

        if (! $product) {
            return response()->json([
                'success' => false,
                'message' => __('This product is not available for enquiry.'),
            ], 422);
        }

        $enquiry = Enquiry::create([
            'name' => $validated['name'],
            'mobile' => $validated['mobile'],
            'email' => $validated['email'],
            'subject' => 'Product Enquiry: ' . $product->name,
            'message' => $validated['message'],
            'status' => 'new',
        ]);

        try {
            Mail::to(config('mail.from.address'))
                ->send(new ProductEnquiryNotificationMail($enquiry));
        } catch (Throwable $exception) {
            Log::error('Product enquiry notification email failed.', [
                'enquiry_id' => $enquiry->id,
                'error' => $exception->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => __('Your enquiry was saved, but the notification email could not be sent. Please try again later.'),
            ], 503);
        }

        return response()->json([
            'success' => true,
            'message' => __('Thank you. Your product enquiry has been sent successfully.'),
        ], 200, ['Content-Type' => 'application/json']);
    }

    private function notifyAdmins(Enquiry $enquiry): bool
    {
        try {
            Mail::to(config('mail.from.address'))
                ->send(new EnquiryNotificationMail($enquiry));
            return true;
        } catch (Throwable $exception) {
            Log::error('Enquiry notification email failed.', [
                'enquiry_id' => $enquiry->id,
                'error' => $exception->getMessage(),
            ]);

            return false;
        }
    }
}
