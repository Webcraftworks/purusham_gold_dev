<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\EnquiryNotificationMail;
use App\Models\Admin;
use App\Models\Enquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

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

        $enquiry = Enquiry::create([
            'name' => $validated['name'],
            'mobile' => $validated['mobile'],
            'email' => $validated['email'] ?? null,
            'subject' => 'Campaign Lead',
            'message' => 'Lead captured from the campaign page.',
            'status' => 'new',
        ]);
        $this->notifyAdmins($enquiry);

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

        $enquiry = Enquiry::create($validated);
        $this->notifyAdmins($enquiry);

        return response()->json([
            'success' => true,
            'message' => 'Thank you. Your enquiry has been sent successfully.',
        ]);
    }

    private function notifyAdmins(Enquiry $enquiry): void
    {
        $recipients = Admin::query()
            ->where('status', true)
            ->whereNotNull('email')
            ->pluck('email')
            ->filter()
            ->unique()
            ->values()
            ->all();

        if ($recipients === []) {
            $recipients = [config('mail.from.address')];
        }

        try {
            Mail::to($recipients)->send(new EnquiryNotificationMail($enquiry));
        } catch (Throwable $exception) {
            Log::error('Enquiry notification email failed.', [
                'enquiry_id' => $enquiry->id,
                'error' => $exception->getMessage(),
            ]);
        }
    }
}
