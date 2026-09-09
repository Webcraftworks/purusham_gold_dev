<?php $__env->startSection(
    'title',
    isset($product)
        ? 'Edit Product | Admin Panel'
        : 'Add Product | Admin Panel'
); ?>

<?php $__env->startSection('content'); ?>

<div class="container-fluid">

    
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">

        <div>
            <h2 class="mb-1">
                <?php echo e(isset($product) ? 'Edit Product' : 'Add Product'); ?>

            </h2>

            <p class="text-muted mb-0">
                <?php echo e(isset($product)
                    ? 'Update product information.'
                    : 'Create a new Purusham Gold product.'); ?>

            </p>
        </div>

        <a
            href="<?php echo e(route('admin.products.index')); ?>"
            class="btn btn-outline-light"
        >
            ← Back to Products
        </a>

    </div>


    <form
        id="productForm"
        enctype="multipart/form-data"
    >

        <?php echo csrf_field(); ?>

        <?php if(isset($product)): ?>
            <input
                type="hidden"
                name="product_id"
                value="<?php echo e($product->id); ?>"
            >
        <?php endif; ?>


        
        <div class="admin-card mb-4">

            <div class="admin-section-title">
                <h5>Basic Information</h5>
            </div>

            <div class="row g-4">

                <div class="col-12">

                    <label class="form-label">
                        Product Name
                        <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        name="name"
                        id="productName"
                        class="form-control"
                        value="<?php echo e(old('name', $product->name ?? '')); ?>"
                        placeholder="Enter product name"
                        required
                    >

                </div>

                <?php if(isset($product) && $product->authenticity_code): ?>
                    <div class="col-12">
                        <div class="admin-authenticity-box">
                            <label class="form-label">Product Authentication</label>
                            <div class="admin-authenticity-code"><?php echo e($product->authenticity_code); ?></div>
                            <small class="text-muted">QR verification URL: <?php echo e(route('products.verify', $product->authenticity_code)); ?></small>
                        </div>
                    </div>
                <?php endif; ?>


                <div class="col-12 col-md-6">

                    <label class="form-label">
                        Slug
                        <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        name="slug"
                        id="productSlug"
                        class="form-control"
                        value="<?php echo e(old('slug', $product->slug ?? '')); ?>"
                        placeholder="product-slug"
                        required
                    >

                    <small class="text-muted">
                        Use lowercase letters, numbers and hyphens.
                    </small>

                </div>


                <div class="col-12 col-md-6">
                    <label class="form-label">
                        Status
                    </label>

                    <select
                        name="status"
                        class="form-select"
                        required
                    >
                        <option
                            value="active"
                            <?php if(
                                old(
                                    'status',
                                    $product->status ?? 'active'
                                ) === 'active'
                            ): echo 'selected'; endif; ?>
                        >
                            Active
                        </option>

                        <option
                            value="coming_soon"
                            <?php if(
                                old(
                                    'status',
                                    $product->status ?? 'active'
                                ) === 'coming_soon'
                            ): echo 'selected'; endif; ?>
                        >
                            Coming Soon
                        </option>

                        <option
                            value="inactive"
                            <?php if(
                                old(
                                    'status',
                                    $product->status ?? 'active'
                                ) === 'inactive'
                            ): echo 'selected'; endif; ?>
                        >
                            Inactive
                        </option>
                    </select>

                    <small class="text-muted">
                        Active products can be purchased.
                        Coming Soon products are visible but cannot be purchased.
                        Inactive products are hidden from the storefront.
                    </small>
                </div>


                <div class="col-12">

                    <label class="form-label">
                        Short Description
                    </label>

                    <textarea
                        name="short_description"
                        class="form-control"
                        rows="3"
                        placeholder="Short product description"
                    ><?php echo e(old('short_description', $product->short_description ?? '')); ?></textarea>

                </div>


                <div class="col-12">

                    <label class="form-label">
                        Description
                    </label>

                    <textarea
                        name="description"
                        class="form-control"
                        rows="7"
                        placeholder="Detailed product description"
                    ><?php echo e(old('description', $product->description ?? '')); ?></textarea>

                </div>

                <div class="col-12">

                    <label class="form-label" for="howToUse">
                        How to use
                    </label>

                    <textarea
                        name="how_to_use"
                        id="howToUse"
                        class="form-control"
                        rows="7"
                        placeholder="Add product usage instructions"
                    ><?php echo e(old('how_to_use', $product->how_to_use ?? '')); ?></textarea>

                </div>

                <div class="col-12 col-md-6">

                    <label class="form-label" for="productBadge">
                        Product Badge
                    </label>

                    <select
                        name="badge"
                        id="productBadge"
                        class="form-select"
                    >
                        <option value="" <?php if(!old('badge', $product->badge ?? '')): echo 'selected'; endif; ?>>
                            No Badge
                        </option>
                        <option value="best_seller" <?php if(old('badge', $product->badge ?? '') === 'best_seller'): echo 'selected'; endif; ?>>
                            Best Seller
                        </option>
                        <option value="premium" <?php if(old('badge', $product->badge ?? '') === 'premium'): echo 'selected'; endif; ?>>
                            Premium
                        </option>
                        <option value="offer" <?php if(old('badge', $product->badge ?? '') === 'offer'): echo 'selected'; endif; ?>>
                            Offer
                        </option>
                    </select>

                </div>

            </div>

        </div>


        <?php if(isset($product) && $product->authenticity_code): ?>
            <div class="admin-card mb-4 admin-auth-label-card">
                <div class="admin-section-title">
                    <h5>Authenticity Label</h5>
                </div>
                <div class="admin-auth-label">
                    <div>
                        <strong>AUTHENTIC PRODUCT</strong>
                        <span>Scan to Verify Authenticity</span>
                        <b>Code: <?php echo e($product->authenticity_code); ?></b>
                    </div>
                    <div id="productAuthQr" class="admin-auth-qr"></div>
                </div>
                <button type="button" class="btn btn-gold mt-3" id="printAuthLabel">
                    <i class="bi bi-printer"></i> Print Authenticity Label
                </button>
            </div>
        <?php endif; ?>

        
        <div class="admin-card mb-4">

            <div class="admin-section-title">
                <h5>Featured Image</h5>
            </div>

            <div class="row g-4 align-items-start">

                <div class="col-12 col-md-7">

                    <label class="form-label">
                        Product Featured Image
                    </label>

                    <input
                        type="file"
                        name="featured_image"
                        id="featuredImage"
                        class="form-control"
                        accept="image/jpeg,image/png,image/webp"
                    >

                    <small class="text-muted">
                        JPG, PNG or WebP.
                    </small>

                </div>


                <div class="col-12 col-md-5">

                    <div id="featuredImagePreview">

                        <?php if(isset($product) && $product->featured_image): ?>

                            <img
                                src="<?php echo e(asset('storage/' . $product->featured_image)); ?>"
                                alt="<?php echo e($product->name); ?>"
                                class="product-preview-image"
                            >

                        <?php else: ?>

                            <div class="image-placeholder">
                                Image Preview
                            </div>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

        </div>


        <?php if(isset($product)): ?>
        <div class="admin-card mt-4">
            <div class="admin-card-header">
                <h5 class="mb-0">Product Gallery</h5>
            </div>

            <div class="admin-card-body">

                <div id="galleryUploadForm">

                    <?php echo csrf_field(); ?>

                    <div class="row g-3 align-items-end">

                        <div class="col-md-5">
                            <label class="form-label">Gallery Image</label>

                            <input type="file"
                                id="gallery_image"
                                name="image"
                                class="form-control"
                                accept=".jpg,.jpeg,.png,.webp">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Alt Text</label>

                            <input type="text"
                                id="gallery_alt_text"
                                name="alt_text"
                                class="form-control"
                                placeholder="Product image alt text">
                        </div>

                        <div class="col-md-2">
                            <label class="form-label">Sort Order</label>

                            <input type="number"
                                id="gallery_sort_order"
                                name="sort_order"
                                class="form-control"
                                value="0"
                                min="0">
                        </div>

                        <div class="col-md-2">
                            <button type="button"
                                    id="uploadGalleryImageBtn"
                                    class="btn btn-gold w-100">
                                <i class="bi bi-upload"></i>
                                Upload
                            </button>
                        </div>

                    </div>

                </div>

                <hr class="my-4">

                <div id="productGallery"
                    class="row g-4">

                    <?php $__empty_1 = true; $__currentLoopData = $product->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                        <div class="col-md-4 col-lg-3"
                            id="gallery-image-<?php echo e($image->id); ?>">

                            <div class="gallery-item">

                                <div class="gallery-preview">

                                    <img src="<?php echo e(asset('storage/' . $image->image)); ?>"
                                        alt="<?php echo e($image->alt_text); ?>"
                                        class="img-fluid">

                                </div>

                                <div class="p-3">

                                    <input type="text"
                                        class="form-control form-control-sm mb-2 gallery-alt"
                                        value="<?php echo e($image->alt_text); ?>"
                                        placeholder="Alt text">

                                    <input type="number"
                                        class="form-control form-control-sm mb-2 gallery-sort"
                                        value="<?php echo e($image->sort_order); ?>"
                                        min="0"
                                        placeholder="Sort order">

                                    <div class="d-flex gap-2">

                                       <button type="button"
                                                class="btn btn-sm btn-outline-light flex-fill update-gallery-image"
                                                data-image-id="<?php echo e($image->id); ?>">
                                            Update
                                        </button>

                                        <button type="button"
                                                class="btn btn-sm btn-danger delete-gallery-image"
                                                data-image-id="<?php echo e($image->id); ?>">
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </div>

                                </div>

                            </div>

                        </div>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                        <div class="col-12">
                            <div class="empty-state">
                                No gallery images added yet.
                            </div>
                        </div>

                    <?php endif; ?>

                </div>

            </div>
        </div>
        <?php endif; ?>

        
        <div class="admin-card mb-4">
            <div class="admin-section-title">
                <h5>Product Videos</h5>
            </div>

            <label class="form-label" for="productVideos">Upload Videos</label>
            <input
                type="file"
                name="videos[]"
                id="productVideos"
                class="form-control"
                accept="video/mp4,video/quicktime,video/webm,video/x-msvideo"
                multiple
            >
            <small class="text-muted">MP4, MOV, WebM or AVI. Maximum 15 MB per video, up to 10 videos.</small>

            <?php if(isset($product) && $product->videos->count()): ?>
                <div class="row g-3 mt-2">
                    <?php $__currentLoopData = $product->videos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $video): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-12 col-lg-2" id="product-video-<?php echo e($video->id); ?>">
                            <video class="w-100 rounded bg-dark" controls preload="metadata">
                                <source src="<?php echo e(asset('storage/' . $video->video)); ?>">
                            </video>
                            <button
                                type="button"
                                class="btn btn-sm btn-outline-danger w-100 mt-2 delete-product-video"
                                data-video-id="<?php echo e($video->id); ?>"
                            >
                                <i class="bi bi-trash"></i> Delete Video
                            </button>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>
        </div>

        
        <div class="admin-card mb-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="admin-section-title mb-0">
                    <h5>Product FAQs</h5>
                </div>
                <button type="button" class="btn btn-sm btn-gold" id="addProductFaq">
                    <i class="bi bi-plus-lg"></i> Add FAQ
                </button>
            </div>

            <div id="productFaqs">
                <?php if(isset($product) && $product->faqs->count()): ?>
                    <?php $__currentLoopData = $product->faqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="product-faq-row row g-3 mb-3 align-items-end">
                            <div class="col-12 col-lg-5">
                                <label class="form-label">Question</label>
                                <input type="text" name="faqs[<?php echo e($index); ?>][question]" class="form-control" value="<?php echo e($faq->question); ?>" maxlength="255">
                            </div>
                            <div class="col-12 col-lg-5">
                                <label class="form-label">Answer</label>
                                <textarea name="faqs[<?php echo e($index); ?>][answer]" class="form-control" rows="2" maxlength="2000"><?php echo e($faq->answer); ?></textarea>
                            </div>
                            <div class="col-8 col-lg-1">
                                <label class="form-label">Order</label>
                                <input type="number" name="faqs[<?php echo e($index); ?>][sort_order]" class="form-control" value="<?php echo e($faq->sort_order); ?>" min="0">
                            </div>
                            <div class="col-4 col-lg-1">
                                <button type="button" class="btn btn-outline-danger remove-product-faq" title="Remove FAQ">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php else: ?>
                    <div class="product-faq-row row g-3 mb-3 align-items-end">
                        <div class="col-12 col-lg-5">
                            <label class="form-label">Question</label>
                            <input type="text" name="faqs[0][question]" class="form-control" maxlength="255">
                        </div>
                        <div class="col-12 col-lg-5">
                            <label class="form-label">Answer</label>
                            <textarea name="faqs[0][answer]" class="form-control" rows="2" maxlength="2000"></textarea>
                        </div>
                        <div class="col-8 col-lg-1">
                            <label class="form-label">Order</label>
                            <input type="number" name="faqs[0][sort_order]" class="form-control" value="0" min="0">
                        </div>
                        <div class="col-4 col-lg-1">
                            <button type="button" class="btn btn-outline-danger remove-product-faq" title="Remove FAQ">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <small class="text-muted">Blank FAQ rows are ignored.</small>
        </div>

        
        <div class="admin-card mb-4">

            <div class="d-flex justify-content-between align-items-center mb-4">

                <div class="admin-section-title mb-0">
                    <h5>Product Variants / Weights</h5>
                </div>

                <button
                    type="button"
                    id="addVariant"
                    class="btn btn-sm btn-gold"
                >
                    + Add Variant
                </button>

            </div>


            <div id="variantsWrapper">

                <?php if(isset($product) && $product->variants->count()): ?>

                    <?php $__currentLoopData = $product->variants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $variant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                        <?php echo $__env->make(
                            'admin.products.partials.variant-row',
                            [
                                'variant' => $variant,
                                'index' => $index
                            ]
                        , array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <?php else: ?>

                    <?php echo $__env->make(
                        'admin.products.partials.variant-row',
                        [
                            'variant' => null,
                            'index' => 0
                        ]
                    , array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                <?php endif; ?>

            </div>

        </div>

        
        <div class="admin-card mb-4">

            <div class="admin-section-title">
                <h5>SEO Settings</h5>
            </div>

            <div class="row g-4">

                <div class="col-12">

                    <label class="form-label">
                        Meta Title
                    </label>

                    <input
                        type="text"
                        name="meta_title"
                        class="form-control"
                        value="<?php echo e(old('meta_title', $product->meta_title ?? '')); ?>"
                        maxlength="255"
                    >

                </div>


                <div class="col-12">

                    <label class="form-label">
                        Meta Description
                    </label>

                    <textarea
                        name="meta_description"
                        class="form-control"
                        rows="3"
                    ><?php echo e(old('meta_description', $product->meta_description ?? '')); ?></textarea>

                </div>


                <div class="col-12">

                    <label class="form-label">
                        Meta Keywords
                    </label>

                    <input
                        type="text"
                        name="meta_keywords"
                        class="form-control"
                        value="<?php echo e(old('meta_keywords', $product->meta_keywords ?? '')); ?>"
                        placeholder="gold jewellery, bracelet, purusham gold"
                    >

                </div>


                <div class="col-12 col-md-6">

                    <label class="form-label">
                        OG Title
                    </label>

                    <input
                        type="text"
                        name="og_title"
                        class="form-control"
                        value="<?php echo e(old('og_title', $product->og_title ?? '')); ?>"
                    >

                </div>


                <div class="col-12 col-md-6">

                    <label class="form-label">
                        OG Image
                    </label>

                    <input
                        type="file"
                        name="og_image"
                        class="form-control"
                        accept="image/jpeg,image/png,image/webp"
                    >

                </div>


                <div class="col-12">

                    <label class="form-label">
                        OG Description
                    </label>

                    <textarea
                        name="og_description"
                        class="form-control"
                        rows="3"
                    ><?php echo e(old('og_description', $product->og_description ?? '')); ?></textarea>

                </div>


                <div class="col-12 col-md-6">

                    <label class="form-label">
                        Canonical URL
                    </label>

                    <input
                        type="url"
                        name="canonical_url"
                        class="form-control"
                        value="<?php echo e(old('canonical_url', $product->canonical_url ?? '')); ?>"
                        placeholder="https://example.com/product/..."
                    >

                </div>


                <div class="col-12 col-md-6">

                    <label class="form-label">
                        Robots
                    </label>

                    <select
                        name="robots"
                        class="form-select"
                        required
                    >

                        <option
                            value="index,follow"
                            <?php if(
                                old(
                                    'robots',
                                    $product->robots ?? 'index,follow'
                                ) === 'index,follow'
                            ): echo 'selected'; endif; ?>
                        >
                            index, follow
                        </option>

                        <option
                            value="noindex,nofollow"
                            <?php if(
                                old(
                                    'robots',
                                    $product->robots ?? ''
                                ) === 'noindex,nofollow'
                            ): echo 'selected'; endif; ?>
                        >
                            noindex, nofollow
                        </option>

                        <option
                            value="noindex,follow"
                            <?php if(
                                old(
                                    'robots',
                                    $product->robots ?? ''
                                ) === 'noindex,follow'
                            ): echo 'selected'; endif; ?>
                        >
                            noindex, follow
                        </option>

                    </select>

                </div>

            </div>

        </div>


        
        <div class="admin-card mb-5">

            <div class="d-flex flex-column flex-sm-row justify-content-end gap-2">

                <a
                    href="<?php echo e(route('admin.products.index')); ?>"
                    class="btn btn-outline-secondary"
                >
                    Cancel
                </a>

                <button
                    type="submit"
                    id="saveProductButton"
                    class="btn btn-gold"
                >
                    <?php echo e(isset($product) ? 'Update Product' : 'Save Product'); ?>

                </button>

            </div>

        </div>

    </form>

</div>

<?php $__env->stopSection(); ?>


<?php $__env->startPush('styles'); ?>

<style>

.admin-section-title {
    border-bottom: 1px solid rgba(212, 175, 55, 0.18);
    margin-bottom: 24px;
    padding-bottom: 12px;
}

.admin-section-title h5 {
    color: #d4af37;
    margin: 0;
}

.admin-card .ck.ck-toolbar {
    background: #101010;
    border-color: rgba(212, 164, 60, 0.32);
}

.admin-card .ck.ck-toolbar .ck-button {
    color: #e8c46a;
}

.admin-card .ck.ck-toolbar .ck-button:hover,
.admin-card .ck.ck-toolbar .ck-button.ck-on {
    background: rgba(212, 164, 60, 0.16);
    color: #ffffff;
}

.admin-card .ck.ck-editor__main > .ck-editor__editable,
.admin-card .ck.ck-editor__editable_inline {
    min-height: 240px;
    background: #0a0a0a;
    border-color: rgba(212, 164, 60, 0.32);
    color: #ffffff;
}

.admin-card .ck.ck-editor__editable.ck-focused:not(.ck-editor__nested-editable) {
    border-color: #d4af37;
    box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.14);
}

.admin-card .ck-content p,
.admin-card .ck-content h1,
.admin-card .ck-content h2,
.admin-card .ck-content h3,
.admin-card .ck-content li {
    color: #ffffff;
}

.product-preview-image {
    width: 180px;
    height: 180px;
    object-fit: contain;
    border-radius: 12px;
    border: 1px solid rgba(212, 175, 55, 0.25);
}

.image-placeholder {
    width: 180px;
    height: 180px;
    border-radius: 12px;
    border: 1px dashed rgba(212, 175, 55, 0.3);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #777;
    background: #0b0b0b;
}

.admin-auth-label {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    padding: 20px;
    color: #080808;
    background: #fffaf0;
    border: 2px solid #d4af37;
}

.admin-auth-label strong,
.admin-auth-label span,
.admin-auth-label b {
    display: block;
}

.admin-auth-label strong {
    color: #8a6515;
    font-size: 18px;
}

.admin-auth-label span {
    margin-top: 7px;
    font-size: 13px;
}

.admin-auth-label b {
    margin-top: 14px;
    font-size: 12px;
    letter-spacing: .12em;
}

.admin-auth-qr {
    width: 120px;
    height: 120px;
    padding: 6px;
    background: #fff;
}

.admin-auth-qr img,
.admin-auth-qr canvas {
    width: 100% !important;
    height: auto !important;
}

@media (max-width: 576px) {

    .product-preview-image,
    .image-placeholder {
        width: 140px;
        height: 140px;
    }

}

@media print {
    body * {
        visibility: hidden !important;
    }

    .admin-auth-label-card,
    .admin-auth-label-card * {
        visibility: visible !important;
    }

    .admin-auth-label-card {
        position: absolute;
        top: 0;
        left: 0;
        width: 100mm;
        margin: 0;
        padding: 8mm;
        background: #fff;
        box-shadow: none;
    }

    .admin-auth-label-card > .admin-section-title,
    .admin-auth-label-card > #printAuthLabel {
        display: none;
    }
}

</style>

<?php $__env->stopPush(); ?>


<?php $__env->startPush('scripts'); ?>

<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>

<?php if(isset($product) && $product->authenticity_code): ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script>
        new QRCode(document.getElementById('productAuthQr'), {
            text: <?php echo json_encode(route('products.verify', $product->authenticity_code), 512) ?>,
            width: 240,
            height: 240,
            colorDark: '#080808',
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.H
        });

        document.getElementById('printAuthLabel').addEventListener('click', function () {
            window.print();
        });
    </script>
<?php endif; ?>

<script>

$(document).ready(function () {

    let howToUseEditor;

    ClassicEditor
        .create(document.querySelector('#howToUse'))
        .then(editor => {
            howToUseEditor = editor;
        })
        .catch(error => console.error(error));

    let productFaqIndex = $('#productFaqs .product-faq-row').length;

    $('#addProductFaq').on('click', function () {
        $('#productFaqs').append(`
            <div class="product-faq-row row g-3 mb-3 align-items-end">
                <div class="col-12 col-lg-5">
                    <label class="form-label">Question</label>
                    <input type="text" name="faqs[${productFaqIndex}][question]" class="form-control" maxlength="255">
                </div>
                <div class="col-12 col-lg-5">
                    <label class="form-label">Answer</label>
                    <textarea name="faqs[${productFaqIndex}][answer]" class="form-control" rows="2" maxlength="2000"></textarea>
                </div>
                <div class="col-8 col-lg-1">
                    <label class="form-label">Order</label>
                    <input type="number" name="faqs[${productFaqIndex}][sort_order]" class="form-control" value="${productFaqIndex}" min="0">
                </div>
                <div class="col-4 col-lg-1">
                    <button type="button" class="btn btn-outline-danger remove-product-faq" title="Remove FAQ"><i class="bi bi-trash"></i></button>
                </div>
            </div>
        `);
        productFaqIndex++;
    });

    $(document).on('click', '.remove-product-faq', function () {
        const rows = $('#productFaqs .product-faq-row');
        if (rows.length > 1) {
            $(this).closest('.product-faq-row').remove();
        } else {
            $(this).closest('.product-faq-row').find('input, textarea').val('');
        }
    });
    let variantIndex =
    $('.variant-row').length;

    function syncVariantSkus() {
        const masterSku = $('.variant-row').first().find('input[name$="[sku]"]').val();

        if (!masterSku) {
            return;
        }

        $('.variant-row input[name$="[sku]"]').val(masterSku);
    }

    $(document).on('input', '.variant-row:first-child input[name$="[sku]"]', syncVariantSkus);


    $('#addVariant').on('click', function () {

        const index = variantIndex++;

        const html = `
            <div
                class="variant-row border rounded p-3 mb-3"
                data-index="${index}"
            >

                <div class="d-flex justify-content-between align-items-center mb-3">

                    <strong>
                        Variant #${index + 1}
                    </strong>

                    <button
                        type="button"
                        class="btn btn-sm btn-outline-danger remove-variant"
                    >
                        Remove
                    </button>

                </div>


                <div class="row g-3">

                    <div class="col-12 col-md-4">

                        <label class="form-label">
                            Weight <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            name="variants[${index}][weight]"
                            class="form-control"
                            placeholder="e.g. 1 Gram"
                            required
                        >

                    </div>


                    <div class="col-12 col-md-4">

                        <label class="form-label">
                            Stock <span class="text-danger">*</span>
                        </label>

                        <input
                            type="number"
                            name="variants[${index}][stock]"
                            class="form-control"
                            min="0"
                            value="0"
                            required
                        >

                    </div>


                    <div class="col-12 col-md-4">

                        <label class="form-label">
                            Price <span class="text-danger">*</span>
                        </label>

                        <input
                            type="number"
                            name="variants[${index}][price]"
                            class="form-control"
                            min="0"
                            step="0.01"
                            required
                        >

                    </div>


                    <div class="col-12 col-md-4">

                        <label class="form-label">
                            Sale Price
                        </label>

                        <input
                            type="number"
                            name="variants[${index}][sale_price]"
                            class="form-control"
                            min="0"
                            step="0.01"
                        >

                    </div>

                    <div class="col-12 col-md-4">
                        <label class="form-label">Cost Price <span class="text-danger">*</span></label>
                        <input type="number" name="variants[${index}][cost_price]" class="form-control" min="0" step="0.01" placeholder="Purchase cost" required>
                    </div>


                    <div class="col-12 col-md-4">

                        <label class="form-label">
                            COD Available
                        </label>

                        <select
                            name="variants[${index}][cod_available]"
                            class="form-select"
                        >

                            <option value="1">
                                Yes
                            </option>

                            <option value="0">
                                No
                            </option>

                        </select>

                    </div>


                    <div class="col-12 col-md-6">

                        <label class="form-label">
                            COD Advance Amount
                        </label>

                        <select
                            name="variants[${index}][cod_advance_amount]"
                            class="form-select"
                        >

                            <option value="100">
                                ₹100
                            </option>

                            <option value="200">
                                ₹200
                            </option>

                            <option value="300">
                                ₹300
                            </option>

                        </select>

                    </div>

                </div>

            </div>
        `;

        $('#variantsWrapper').append(html);
        syncVariantSkus();

    });

    $(document).on(
        'click',
        '.remove-variant',
        function () {

            if ($('.variant-row').length <= 1) {

                showToast(
                    'warning',
                    'At least one variant is required.'
                );

                return;
            }

            $(this)
                .closest('.variant-row')
                .remove();

        }
    );

    // -----------------------------------------
    // Auto Generate Slug
    // -----------------------------------------

    $('#productName').on('input', function () {

        <?php if(!isset($product)): ?>

            const slug = $(this)
                .val()
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');

            $('#productSlug').val(slug);

        <?php endif; ?>

    });


    // -----------------------------------------
    // Featured Image Preview
    // -----------------------------------------

    $('#featuredImage').on('change', function () {

        const file = this.files[0];

        if (!file) {
            return;
        }

        const reader = new FileReader();

        reader.onload = function (e) {

            $('#featuredImagePreview').html(`
                <img
                    src="${e.target.result}"
                    class="product-preview-image"
                    alt="Preview"
                >
            `);

        };

        reader.readAsDataURL(file);

    });


    // -----------------------------------------
    // Save / Update Product
    // -----------------------------------------

    $('#productForm').on('submit', function (e) {

        e.preventDefault();

        const maxVideoSize = 15 * 1024 * 1024;
        const oversizedVideo = Array.from($('#productVideos')[0]?.files || [])
            .find(file => file.size > maxVideoSize);

        if (oversizedVideo) {
            showToast('error', 'Each product video must be 15 MB or smaller.');
            return;
        }

        syncVariantSkus();

        if (howToUseEditor) {
            howToUseEditor.updateSourceElement();
        }

        const form = this;

        const button = $('#saveProductButton');

        const formData = new FormData(form);

        <?php if(isset($product)): ?>

            const url =
                "<?php echo e(route('admin.products.update', $product)); ?>";

        <?php else: ?>

            const url =
                "<?php echo e(route('admin.products.store')); ?>";

        <?php endif; ?>


        button.prop('disabled', true);

        button.data(
            'original-text',
            button.text()
        );

        button.text('Saving...');


        $.ajax({

            url: url,

            type: 'POST',

            data: formData,

            processData: false,

            contentType: false,

            success: function (response) {

                if (response.success) {

                    showToast(
                        'success',
                        response.message
                    );

                    setTimeout(function () {

                        window.location.href =
                            response.redirect;

                    }, 700);

                    return;
                }


                showToast(
                    'error',
                    response.message ||
                    'Unable to save product.'
                );

            },

            error: function (xhr) {

                let message =
                    'Unable to save product.';


                if (
                    xhr.responseJSON &&
                    xhr.responseJSON.message
                ) {

                    message =
                        xhr.responseJSON.message;

                }


                if (
                    xhr.responseJSON &&
                    xhr.responseJSON.errors
                ) {

                    const errors =
                        xhr.responseJSON.errors;

                    const firstField =
                        Object.keys(errors)[0];

                    if (
                        firstField &&
                        errors[firstField][0]
                    ) {

                        message =
                            errors[firstField][0];

                    }

                }


                showToast(
                    'error',
                    message
                );

            },

            complete: function () {

                button.prop('disabled', false);

                button.text(
                    button.data('original-text')
                );

            }

        });

    });


    $(document).on('click', '#uploadGalleryImageBtn', function () {

        let button = $(this);

        let imageInput = $('#gallery_image')[0];

        if (!imageInput || !imageInput.files.length) {
            showToast('error', 'Please select a gallery image.');
            return;
        }

        let formData = new FormData();

        formData.append(
            '_token',
            '<?php echo e(csrf_token()); ?>'
        );

        formData.append(
            'image',
            imageInput.files[0]
        );

        formData.append(
            'alt_text',
            $('#gallery_alt_text').val()
        );

        formData.append(
            'sort_order',
            $('#gallery_sort_order').val()
        );
        <?php if(isset($product)): ?>
        $.ajax({

            url: "<?php echo e(route('admin.products.images.store', $product)); ?>",

            type: "POST",

            data: formData,

            processData: false,

            contentType: false,

            beforeSend: function () {

                button
                    .prop('disabled', true)
                    .html(
                        '<span class="spinner-border spinner-border-sm me-1"></span> Uploading...'
                    );
            },

            success: function (response) {

                showToast(
                    'success',
                    response.message
                );

                setTimeout(function () {
                    window.location.reload();
                }, 700);
            },

            error: function (xhr) {

                let message = 'Unable to upload image.';

                if (xhr.responseJSON?.errors) {

                    message = Object
                        .values(xhr.responseJSON.errors)
                        .flat()
                        .join('<br>');
                }
                else if (xhr.responseJSON?.message) {

                    message = xhr.responseJSON.message;
                }

                showToast(
                    'error',
                    message
                );
            },

            complete: function () {

                button
                    .prop('disabled', false)
                    .html(
                        '<i class="bi bi-upload"></i> Upload'
                    );
            }
        });
        <?php endif; ?>
    });

    // -----------------------------------------
    // Update Gallery Image
    // -----------------------------------------

    $(document).on('click', '.update-gallery-image', function () {

        const button = $(this);
        const imageId = button.data('image-id');
        const box = $('#gallery-image-' + imageId);

        if (!box.length) {
            showToast('error', 'Image container not found.');
            return;
        }

        const altText = box.find('.gallery-alt').val() || '';
        const sortOrder = box.find('.gallery-sort').val() || 0;

        $.ajax({

            url: "<?php echo e(url('/admin/products/images')); ?>/" + imageId,

            type: "POST",

            data: {
                _token: "<?php echo e(csrf_token()); ?>",
                alt_text: altText,
                sort_order: sortOrder,
                status: 1
            },

            beforeSend: function () {

                button
                    .prop('disabled', true)
                    .html(
                        '<span class="spinner-border spinner-border-sm me-1"></span> Updating...'
                    );
            },

            success: function (response) {

                showToast(
                    'success',
                    response.message || 'Product image updated successfully.'
                );
            },

            error: function (xhr) {

                let message = 'Unable to update image.';

                if (xhr.responseJSON?.errors) {

                    message = Object
                        .values(xhr.responseJSON.errors)
                        .flat()
                        .join('<br>');

                } else if (xhr.responseJSON?.message) {

                    message = xhr.responseJSON.message;
                }

                showToast('error', message);
            },

            complete: function () {

                button
                    .prop('disabled', false)
                    .text('Update');
            }
        });
    });


    // -----------------------------------------
    // Delete Gallery Image
    // -----------------------------------------

    $(document).on('click', '.delete-gallery-image', function () {

        const button = $(this);
        const imageId = button.data('image-id');
        const box = $('#gallery-image-' + imageId);

        if (!box.length) {
            showToast('error', 'Image container not found.');
            return;
        }

        if (!confirm('Are you sure you want to delete this image?')) {
            return;
        }

        $.ajax({

            url: "<?php echo e(url('/admin/products/images')); ?>/" + imageId,

            type: "POST",

            data: {
                _token: "<?php echo e(csrf_token()); ?>",
                _method: "DELETE"
            },

            beforeSend: function () {

                button
                    .prop('disabled', true)
                    .html(
                        '<span class="spinner-border spinner-border-sm"></span>'
                    );
            },

            success: function (response) {

                box.fadeOut(300, function () {
                    $(this).remove();
                });

                showToast(
                    'success',
                    response.message || 'Product image deleted successfully.'
                );
            },

            error: function (xhr) {

                button
                    .prop('disabled', false)
                    .html('<i class="bi bi-trash"></i>');

                let message = 'Unable to delete image.';

                if (xhr.responseJSON?.message) {
                    message = xhr.responseJSON.message;
                }

                showToast('error', message);
            }
        });
    });


    // -----------------------------------------
    // Delete Product Video
    // -----------------------------------------

    $(document).on('click', '.delete-product-video', function () {

        const button = $(this);
        const videoId = button.data('video-id');
        const box = $('#product-video-' + videoId);

        if (!box.length) {
            showToast('error', 'Video container not found.');
            return;
        }

        if (!confirm('Are you sure you want to delete this video?')) {
            return;
        }

        $.ajax({

            url: "<?php echo e(isset($product) ? url('/admin/products') . '/' . $product->id . '/videos/' : ''); ?>" + videoId,

            type: "POST",

            data: {
                _token: "<?php echo e(csrf_token()); ?>",
                _method: "DELETE"
            },

            beforeSend: function () {

                button
                    .prop('disabled', true)
                    .html(
                        '<span class="spinner-border spinner-border-sm"></span>'
                    );
            },

            success: function (response) {

                box.fadeOut(300, function () {
                    $(this).remove();
                });

                showToast(
                    'success',
                    response.message || 'Product video deleted successfully.'
                );
            },

            error: function (xhr) {

                button
                    .prop('disabled', false)
                    .html('<i class="bi bi-trash"></i> Delete Video');

                let message = 'Unable to delete video.';

                if (xhr.responseJSON?.message) {
                    message = xhr.responseJSON.message;
                }

                showToast('error', message);
            }
        });
    });

});

</script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\admin\products\form.blade.php ENDPATH**/ ?>