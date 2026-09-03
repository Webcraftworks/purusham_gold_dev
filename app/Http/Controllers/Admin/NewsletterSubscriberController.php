<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NewsletterSubscriberController extends Controller
{
    public function index()
    {
        return view('admin.subscribers.index');
    }

    public function data(Request $request): JsonResponse
    {
        $query = NewsletterSubscriber::query()->latest('id');
        $search = trim((string) $request->input('search', ''));

        if ($search !== '') {
            $query->where('email', 'like', "%{$search}%");
        }

        $subscribers = $query->paginate(15)->withQueryString();

        return response()->json([
            'success' => true,
            'html' => view('admin.subscribers.partials.table', compact('subscribers'))->render(),
            'pagination' => view('admin.subscribers.partials.pagination', [
                'paginator' => $subscribers,
            ])->render(),
            'total' => $subscribers->total(),
        ]);
    }
}
