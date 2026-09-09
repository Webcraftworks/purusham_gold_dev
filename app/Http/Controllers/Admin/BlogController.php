<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BlogController extends Controller
{
    public function index()
    {
        return view('admin.blogs.index', [
            'categories' => BlogCategory::where('status', true)
                ->orderBy('name')
                ->get(['id', 'name']),
        ]);
    }

    public function data(Request $request): JsonResponse
    {
        $query = Blog::with('category:id,name')->latest('id');
        $search = trim((string) $request->input('search', ''));

        if ($search !== '') {
            $query->where(function ($blogQuery) use ($search) {
                $blogQuery
                    ->where('title', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhereHas('category', function ($categoryQuery) use ($search) {
                        $categoryQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->input('status') === 'published') {
            $query->where('status', true);
        } elseif ($request->input('status') === 'draft') {
            $query->where('status', false);
        }

        $blogs = $query->paginate(10)->withQueryString();

        return response()->json([
            'success' => true,
            'html' => view('admin.blogs.partials.table', compact('blogs'))->render(),
            'pagination' => view('admin.blogs.partials.pagination', [
                'paginator' => $blogs,
            ])->render(),
            'total' => $blogs->total(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validateBlog($request);
        $data = $this->blogData($validated);

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $request->file('featured_image')
                ->store('blogs/featured', 'public');
        }

        if ($request->hasFile('og_image')) {
            $data['og_image'] = $request->file('og_image')
                ->store('blogs/og', 'public');
        }

        Blog::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Blog created successfully.',
        ]);
    }

    public function update(Request $request, Blog $blog): JsonResponse
    {
        $validated = $this->validateBlog($request, $blog);
        $data = $this->blogData($validated);

        if ($request->hasFile('featured_image')) {
            if ($blog->featured_image) {
                Storage::disk('public')->delete($blog->featured_image);
            }

            $data['featured_image'] = $request->file('featured_image')
                ->store('blogs/featured', 'public');
        }

        if ($request->hasFile('og_image')) {
            if ($blog->og_image) {
                Storage::disk('public')->delete($blog->og_image);
            }

            $data['og_image'] = $request->file('og_image')
                ->store('blogs/og', 'public');
        }

        $blog->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Blog updated successfully.',
        ]);
    }

    public function destroy(Blog $blog): JsonResponse
    {
        if ($blog->featured_image) {
            Storage::disk('public')->delete($blog->featured_image);
        }

        $blog->delete();

        return response()->json([
            'success' => true,
            'message' => 'Blog deleted successfully.',
        ]);
    }

    public function toggleStatus(Blog $blog): JsonResponse
    {
        $blog->status = ! $blog->status;

        if ($blog->status) {
            $blog->published_at = $blog->published_at ?? now();
        } else {
            $blog->published_at = null;
        }

        $blog->save();

        return response()->json([
            'success' => true,
            'message' => $blog->status ? 'Blog published successfully.' : 'Blog unpublished successfully.',
            'status' => $blog->status,
        ]);
    }

    private function validateBlog(Request $request, ?Blog $blog = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('blogs', 'slug')->ignore($blog?->id),
            ],
            'blog_category_id' => ['nullable', 'integer', 'exists:blog_categories,id'],
            'excerpt' => ['nullable', 'string', 'max:1000'],
            'content' => ['required', 'string'],
            'status' => ['required', 'boolean'],
            'published_at' => ['nullable', 'date'],
            'featured_image' => ['nullable', 'image', 'max:4096'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:1000'],
            'og_title' => ['nullable', 'string', 'max:255'],
            'og_description' => ['nullable', 'string', 'max:500'],
            'og_image' => ['nullable', 'image', 'max:4096'],
            'canonical_url' => ['nullable', 'url', 'max:500'],
            'robots' => ['nullable', 'string', 'max:50'],
        ]);
    }

    private function blogData(array $validated): array
    {
        $status = (bool) $validated['status'];
        $publishedAt = $validated['published_at'] ?? null;

        return [
            'blog_category_id' => $validated['blog_category_id'] ?? null,
            'title' => $validated['title'],
            'slug' => Str::slug($validated['slug']),
            'excerpt' => $validated['excerpt'] ?? null,
            'content' => $validated['content'],
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'meta_keywords' => $validated['meta_keywords'] ?? null,
            'og_title' => $validated['og_title'] ?? null,
            'og_description' => $validated['og_description'] ?? null,
            'canonical_url' => $validated['canonical_url'] ?? null,
            'robots' => $validated['robots'] ?? null,
            'status' => $status,
            'published_at' => $status ? ($publishedAt ? $publishedAt : now()) : null,
        ];
    }
}
