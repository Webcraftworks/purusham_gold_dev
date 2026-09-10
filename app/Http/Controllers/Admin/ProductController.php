<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Models\ProductImage;
use App\Models\ProductVideo;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Services\ProductBadgeService;

class ProductController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Product List
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        return view('admin.products.index');
    }


    /*
    |--------------------------------------------------------------------------
    | AJAX Product Data
    |--------------------------------------------------------------------------
    */

    public function data(Request $request): JsonResponse
    {
        $query = Product::query();

        $search = trim($request->get('search', ''));

        if ($search !== '') {

            $query->where(function ($q) use ($search) {

                $q->where(
                    'name',
                    'like',
                    "%{$search}%"
                );

                $q->orWhere(
                    'slug',
                    'like',
                    "%{$search}%"
                );
            });
        }

        $products = $query
            ->latest('id')
            ->paginate(50);

        return response()->json([
            'success' => true,

            'html' => view(
                'admin.products.partials.table',
                compact('products')
            )->render(),

            'pagination' => $products
                ->links(
                    'admin.products.partials.pagination'
                )
                ->render(),
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Create Product
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        return view(
            'admin.products.form',
            ['product' => null]
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Store Product
    |--------------------------------------------------------------------------
    */

    public function store(
        Request $request
    ): JsonResponse {

        $validated = $this->validateProduct(
            $request
        );

        $data = $this->productData(
            $validated
        );

        $data['authenticity_code'] = strtoupper(Str::random(8));
        $data['sku'] = $this->generateSku();


        /*
        |--------------------------------------------------------------------------
        | Featured Image
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('featured_image')) {

            $data['featured_image'] = $request
                ->file('featured_image')
                ->store(
                    'products/featured',
                    'public'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | OG Image
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('og_image')) {

            $data['og_image'] = $request
                ->file('og_image')
                ->store(
                    'products/og',
                    'public'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Create Product
        |--------------------------------------------------------------------------
        */

        $product = Product::create(
            $data
        );


        /*
        |--------------------------------------------------------------------------
        | Save Variants
        |--------------------------------------------------------------------------
        */

        $this->syncVariants(
            $request,
            $product,
            $product->sku
        );

        $this->syncFaqs($request, $product);
        $this->storeVideos($request, $product);


        return response()->json([

            'success' => true,

            'message' =>
                'Product created successfully.',

            'redirect' =>
                route('admin.products.index'),

            'product_id' =>
                $product->id,
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Edit Product
    |--------------------------------------------------------------------------
    */

    public function edit(Product $product)
    {
        $product->load([
            'variants',
            'images',
            'videos',
            'faqs',
        ]);

        return view('admin.products.form', compact('product'));
    }


    /*
    |--------------------------------------------------------------------------
    | Update Product
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        Product $product
    ): JsonResponse {

        $validated = $this->validateProduct(
            $request,
            $product
        );

        $data = $this->productData(
            $validated
        );

        $data['authenticity_code'] ??= $product->authenticity_code ?: strtoupper(Str::random(8));
        $data['sku'] = $product->sku ?: $this->generateSku();


        /*
        |--------------------------------------------------------------------------
        | Featured Image Update
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('featured_image')) {

            if (
                $product->featured_image &&
                Storage::disk('public')->exists(
                    $product->featured_image
                )
            ) {

                Storage::disk('public')->delete(
                    $product->featured_image
                );
            }


            $data['featured_image'] = $request
                ->file('featured_image')
                ->store(
                    'products/featured',
                    'public'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | OG Image Update
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('og_image')) {

            if (
                $product->og_image &&
                Storage::disk('public')->exists(
                    $product->og_image
                )
            ) {

                Storage::disk('public')->delete(
                    $product->og_image
                );
            }


            $data['og_image'] = $request
                ->file('og_image')
                ->store(
                    'products/og',
                    'public'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Update Product
        |--------------------------------------------------------------------------
        */

        $product->update(
            $data
        );


        /*
        |--------------------------------------------------------------------------
        | Sync Variants
        |--------------------------------------------------------------------------
        */

        $this->syncVariants(
            $request,
            $product,
            $product->sku
        );

        $this->syncFaqs($request, $product);
        $this->storeVideos($request, $product);


        return response()->json([

            'success' => true,

            'message' =>
                'Product updated successfully.',

            'redirect' =>
                route('admin.products.index'),

            'product_id' =>
                $product->id,
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Delete Product
    |--------------------------------------------------------------------------
    */

    public function destroy(
        Product $product
    ): JsonResponse {

        /*
        |--------------------------------------------------------------------------
        | Delete Featured Image
        |--------------------------------------------------------------------------
        */

        if ($product->featured_image) {

            Storage::disk('public')->delete(
                $product->featured_image
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Delete OG Image
        |--------------------------------------------------------------------------
        */

        if ($product->og_image) {

            Storage::disk('public')->delete(
                $product->og_image
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Delete Product Variants
        |--------------------------------------------------------------------------
        */

        $product
            ->variants()
            ->delete();


        /*
        |--------------------------------------------------------------------------
        | Delete Product Images
        |--------------------------------------------------------------------------
        */

        foreach (
            $product->images as $image
        ) {

            if ($image->image) {

                Storage::disk('public')->delete(
                    $image->image
                );
            }
        }


        $product
            ->images()
            ->delete();

        foreach ($product->videos()->get() as $video) {
            Storage::disk('public')->delete($video->video);
        }

        $product->videos()->delete();
        $product->faqs()->delete();


        /*
        |--------------------------------------------------------------------------
        | Delete Product
        |--------------------------------------------------------------------------
        */

        $product->delete();


        return response()->json([

            'success' => true,

            'message' =>
                'Product deleted successfully.',
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Product Validation
    |--------------------------------------------------------------------------
    */

    private function validateProduct(
        Request $request,
        ?Product $product = null
    ): array {

        return $request->validate([

            /*
            |--------------------------------------------------------------------------
            | Basic Information
            |--------------------------------------------------------------------------
            */

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'slug' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',

                Rule::unique(
                    'products',
                    'slug'
                )->ignore(
                    $product?->id
                ),
            ],

            'short_description' => [
                'nullable',
                'string',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'how_to_use' => [
                'nullable',
                'string',
            ],

            'badge' => [
                'nullable',
                Rule::in(array_keys(app(ProductBadgeService::class)->all())),
            ],

            'enquiry_only' => [
                'nullable',
                'boolean',
            ],

            /*
            |--------------------------------------------------------------------------
            | Featured Image
            |--------------------------------------------------------------------------
            */

            'featured_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:4096',
            ],

            'videos' => [
                'nullable',
                'array',
                'max:10',
            ],

            'videos.*' => [
                'file',
                'mimes:mp4,mov,webm,avi',
                'max:15360',
            ],

            'faqs' => [
                'nullable',
                'array',
                'max:30',
            ],

            'faqs.*.question' => [
                'nullable',
                'string',
                'max:255',
            ],

            'faqs.*.answer' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'faqs.*.sort_order' => [
                'nullable',
                'integer',
                'min:0',
            ],


            /*
            |--------------------------------------------------------------------------
            | Status
            |--------------------------------------------------------------------------
            */

            'status' => [
                'required',
                Rule::in([
                    'active',
                    'coming_soon',
                    'inactive',
                ]),
            ],


            /*
            |--------------------------------------------------------------------------
            | SEO
            |--------------------------------------------------------------------------
            */

            'meta_title' => [
                'nullable',
                'string',
                'max:255',
            ],

            'meta_description' => [
                'nullable',
                'string',
                'max:500',
            ],

            'meta_keywords' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'og_title' => [
                'nullable',
                'string',
                'max:255',
            ],

            'og_description' => [
                'nullable',
                'string',
                'max:500',
            ],

            'og_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:4096',
            ],

            'canonical_url' => [
                'nullable',
                'url',
                'max:500',
            ],

            'robots' => [
                'nullable',
                'string',
                'max:100',
            ],


            /*
            |--------------------------------------------------------------------------
            | Product Variants
            |--------------------------------------------------------------------------
            */
            'variants' => [
                'required',
                'array',
                'min:1',
            ],

            'variants.*.id' => [
                'nullable',
                'integer',
            ],

            'variants.*.weight' => [
                'required',
                'string',
                'max:100',
            ],

            'variants.*.price' => [
                'required',
                'numeric',
                'min:0',
            ],

            'variants.*.cost_price' => [
                'required',
                'numeric',
                'min:0',
            ],

            'variants.*.sale_price' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'variants.*.stock' => [
                'required',
                'integer',
                'min:0',
            ],

            'variants.*.cod_available' => [
                'required',
                'boolean',
            ],

            'variants.*.cod_advance_amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Product Data
    |--------------------------------------------------------------------------
    */

    private function productData(
        array $validated
    ): array {

        return [

            'name' =>
                $validated['name'],

            'slug' =>
                $validated['slug'],

            'short_description' =>
                $validated['short_description']
                ?? '',

            'description' =>
                $validated['description']
                ?? '',

            'how_to_use' =>
                $validated['how_to_use']
                ?? '',

            'badge' =>
                $validated['badge']
                ?? null,

            'enquiry_only' =>
                (bool) ($validated['enquiry_only'] ?? false),

            'status' =>
                $validated['status'] ?? 'active',

            'meta_title' =>
                $validated['meta_title']
                ?? '',

            'meta_description' =>
                $validated['meta_description']
                ?? '',

            'meta_keywords' =>
                $validated['meta_keywords']
                ?? '',

            'og_title' =>
                $validated['og_title']
                ?? '',

            'og_description' =>
                $validated['og_description']
                ?? '',

            'canonical_url' =>
                $validated['canonical_url']
                ?? '',

            /*
            |--------------------------------------------------------------------------
            | Robots is NOT NULL in your database
            |--------------------------------------------------------------------------
            */

            'robots' =>
                !empty($validated['robots'])
                    ? $validated['robots']
                    : 'index,follow',
        ];
    }


    /*
    |--------------------------------------------------------------------------
    | Sync Product Variants
    |--------------------------------------------------------------------------
    */

    private function syncVariants(
        Request $request,
        Product $product,
        string $sku
    ): void {

        $variants =
            $request->input(
                'variants',
                []
            );


        $existingIds = [];


        foreach (
            $variants as $variantData
        ) {

            $variantId =
                $variantData['id']
                ?? null;


            /*
            |--------------------------------------------------------------------------
            | Existing Variant
            |--------------------------------------------------------------------------
            */

            $variant = null;


            if ($variantId) {

                $variant =
                    $product
                        ->variants()
                        ->where(
                            'id',
                            $variantId
                        )
                        ->first();
            }


            /*
            |--------------------------------------------------------------------------
            | Variant Data
            |--------------------------------------------------------------------------
            */

            $codAvailable =
                (bool) (
                    $variantData[
                        'cod_available'
                    ] ?? false
                );


            $payload = [

                'sku' =>
                    $sku,

                'weight' =>
                    trim(
                        $variantData['weight']
                    ),

                'price' =>
                    $variantData['price'],

                'cost_price' =>
                    $variantData['cost_price'],

                'sale_price' =>
                    !empty(
                        $variantData['sale_price']
                    )
                        ? $variantData['sale_price']
                        : null,

                'stock' =>
                    $variantData['stock'],

                'cod_available' =>
                    $codAvailable,

                /*
                |--------------------------------------------------------------------------
                | COD Advance
                |--------------------------------------------------------------------------
                */

                'cod_advance_amount' =>
                    $codAvailable
                        ? (
                            $variantData[
                                'cod_advance_amount'
                            ] ?? 0
                        )
                        : 0,
            ];


            /*
            |--------------------------------------------------------------------------
            | Update Existing Variant
            |--------------------------------------------------------------------------
            */

            if ($variant) {

                $variant->update(
                    $payload
                );

                $existingIds[] =
                    $variant->id;

            }


            /*
            |--------------------------------------------------------------------------
            | Create New Variant
            |--------------------------------------------------------------------------
            */

            else {

                $newVariant =
                    $product
                        ->variants()
                        ->create(
                            $payload
                        );

                $existingIds[] =
                    $newVariant->id;
            }
        }


        /*
        |--------------------------------------------------------------------------
        | Delete Removed Variants
        |--------------------------------------------------------------------------
        */

        $query =
            $product->variants();


        if (!empty($existingIds)) {

            $query->whereNotIn(
                'id',
                $existingIds
            );

        }


        $query->delete();
    }

    private function syncFaqs(Request $request, Product $product): void
    {
        $product->faqs()->delete();

        foreach ($request->input('faqs', []) as $index => $faqData) {
            $question = trim((string) ($faqData['question'] ?? ''));
            $answer = trim((string) ($faqData['answer'] ?? ''));

            if ($question === '' || $answer === '') {
                continue;
            }

            $product->faqs()->create([
                'question' => $question,
                'answer' => $answer,
                'sort_order' => (int) ($faqData['sort_order'] ?? $index),
                'status' => true,
            ]);
        }
    }

    private function storeVideos(Request $request, Product $product): void
    {
        $sortOrder = $product->videos()->count();

        foreach ($request->file('videos', []) as $index => $video) {
            $product->videos()->create([
                'video' => $video->store('products/videos', 'public'),
                'sort_order' => $sortOrder + $index,
                'status' => true,
            ]);
        }
    }

    private function generateSku(): string
    {
        do {
            $sku = 'PG-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
        } while (Product::where('sku', $sku)->exists());

        return $sku;
    }

    public function storeImage(Request $request, Product $product): JsonResponse
    {
        $validated = $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'alt_text' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'status' => ['nullable', 'boolean'],
        ]);

        $path = $request->file('image')->store('products/gallery', 'public');

        $image = $product->images()->create([
            'image' => $path,
            'alt_text' => $validated['alt_text'] ?? $product->name,
            'sort_order' => $validated['sort_order'] ?? 0,
            'status' => $request->boolean('status', true),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Product image added successfully.',
            'image' => $image,
        ]);
    }


    public function updateImage(Request $request, ProductImage $image)
    {
        $validated = $request->validate([
            'alt_text' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'status' => ['nullable', 'boolean'],
        ]);

        $image->update([
            'alt_text' => $validated['alt_text'] ?? '',
            'sort_order' => $validated['sort_order'] ?? 0,
            'status' => $request->boolean('status'),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Product image updated successfully.',
        ]);
    }

    public function destroyImage(ProductImage $image)
    {
        if ($image->image) {
            Storage::disk('public')->delete($image->image);
        }

        $image->delete();

        return response()->json([
            'status' => true,
            'message' => 'Product image deleted successfully.',
        ]);
    }

    public function destroyVideo(Product $product, ProductVideo $video): JsonResponse
    {
        abort_unless($video->product_id === $product->id, 404);

        if ($video->video) {
            Storage::disk('public')->delete($video->video);
        }

        $video->delete();

        return response()->json([
            'status' => true,
            'message' => 'Product video deleted successfully.',
        ]);
    }
}
