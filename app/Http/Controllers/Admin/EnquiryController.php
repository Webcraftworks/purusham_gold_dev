<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    public function unreadCount(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'unread' => Enquiry::where('status', 'new')->count(),
        ]);
    }

    public function index()
    {
        return view('admin.enquiries.index');
    }

    public function campaign()
    {
        return view('admin.enquiries.index', ['campaignOnly' => true]);
    }

    public function product()
    {
        return view('admin.enquiries.index', ['productOnly' => true]);
    }

    public function productData(Request $request): JsonResponse
    {
        $request->merge(['product' => true]);
        return $this->data($request);
    }

    public function campaignData(Request $request): JsonResponse
    {
        $request->merge(['campaign' => true]);
        return $this->data($request);
    }

    public function data(Request $request): JsonResponse
    {
        $query = Enquiry::query()->latest('id');
        if ($request->boolean('campaign')) {
            $query->where('subject', 'Campaign Lead');
        }
        if ($request->boolean('product')) {
            $query->where('subject', 'like', 'Product Enquiry:%');
        }
        $search = trim((string) $request->input('search', ''));

        if ($search !== '') {
            $query->where(function ($enquiryQuery) use ($search) {
                $enquiryQuery
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('mobile', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            });
        }

        if ($request->input('status') === 'new') {
            $query->where('status', 'new');
        } elseif ($request->input('status') === 'read') {
            $query->where('status', 'read');
        }

        $enquiries = $query->paginate(10)->withQueryString();

        return response()->json([
            'success' => true,
            'html' => view('admin.enquiries.partials.table', compact('enquiries'))->render(),
            'pagination' => view('admin.enquiries.partials.pagination', [
                'paginator' => $enquiries,
            ])->render(),
            'total' => $enquiries->total(),
            'unread' => Enquiry::where('status', 'new')->count(),
        ]);
    }

    public function markRead(Enquiry $enquiry): JsonResponse
    {
        if ($enquiry->status === 'new') {
            $enquiry->update(['status' => 'read']);
        }

        return response()->json([
            'success' => true,
            'message' => 'Enquiry marked as read.',
            'unread' => Enquiry::where('status', 'new')->count(),
        ]);
    }
}
