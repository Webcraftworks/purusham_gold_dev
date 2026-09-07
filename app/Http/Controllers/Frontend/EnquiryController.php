<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    public function campaign()
    {
        return view('frontend.pages.campaign');
    }

    public function campaignStore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'mobile' => ['required', 'digits:10'],
            'email' => ['nullable', 'email', 'max:255'],
        ]);

        Enquiry::create([
            'name' => $validated['name'],
            'mobile' => $validated['mobile'],
            'email' => $validated['email'] ?? null,
            'subject' => 'Campaign Lead',
            'message' => 'Lead captured from the campaign page.',
            'status' => 'new',
        ]);

        return response()->json(['success' => true, 'message' => 'Thank you. We will contact you shortly.']);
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

        Enquiry::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Thank you. Your enquiry has been sent successfully.',
        ]);
    }
}
