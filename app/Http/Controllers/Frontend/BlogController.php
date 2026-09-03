<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $blogs = Blog::with('category:id,name')
            ->where('status', true)
            ->whereNotNull('published_at')
            ->latest('published_at')
            ->paginate(9);

        return view('frontend.blogs.index', compact('blogs'));
    }

    public function show(Blog $blog)
    {
        abort_unless($blog->status && $blog->published_at, 404);

        $blog->load('category:id,name');

        return view('frontend.blogs.show', compact('blog'));
    }
}
