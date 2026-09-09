<div
    class="variant-row border rounded p-3 mb-3"
    data-index="<?php echo e($index); ?>"
>

    <?php if($variant): ?>
        <input
            type="hidden"
            name="variants[<?php echo e($index); ?>][id]"
            value="<?php echo e($variant->id); ?>"
        >
    <?php endif; ?>


    <div class="d-flex justify-content-between align-items-center mb-3">

        <strong>
            Variant #<?php echo e($index + 1); ?>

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
                Weight
                <span class="text-danger">*</span>
            </label>

            <input
                type="text"
                name="variants[<?php echo e($index); ?>][weight]"
                class="form-control"
                value="<?php echo e($variant?->weight ?? ''); ?>"
                placeholder="e.g. 1 Gram"
                required
            >

        </div>


        
        <div class="col-12 col-md-4">

            <label class="form-label">
                Stock
                <span class="text-danger">*</span>
            </label>

            <input
                type="number"
                name="variants[<?php echo e($index); ?>][stock]"
                class="form-control"
                value="<?php echo e($variant?->stock ?? 0); ?>"
                min="0"
                required
            >

        </div>


        
        <div class="col-12 col-md-4">

            <label class="form-label">
                Price
                <span class="text-danger">*</span>
            </label>

            <input
                type="number"
                name="variants[<?php echo e($index); ?>][price]"
                class="form-control"
                value="<?php echo e($variant?->price ?? ''); ?>"
                min="0"
                step="0.01"
                placeholder="0.00"
                required
            >

        </div>


        
        <div class="col-12 col-md-4">

            <label class="form-label">
                Sale Price
            </label>

            <input
                type="number"
                name="variants[<?php echo e($index); ?>][sale_price]"
                class="form-control"
                value="<?php echo e($variant?->sale_price ?? ''); ?>"
                min="0"
                step="0.01"
                placeholder="0.00"
            >

        </div>

        
        <div class="col-12 col-md-4">
            <label class="form-label">Cost Price <span class="text-danger">*</span></label>
            <input type="number" name="variants[<?php echo e($index); ?>][cost_price]" class="form-control" value="<?php echo e($variant?->cost_price ?? 0); ?>" min="0" step="0.01" placeholder="Purchase cost" required>
        </div>


        
        <div class="col-12 col-md-4">

            <label class="form-label">
                COD Available
            </label>

            <select
                name="variants[<?php echo e($index); ?>][cod_available]"
                class="form-select cod-available"
            >

                <option
                    value="1"
                    <?php if(
                        $variant
                            ? $variant->cod_available
                            : true
                    ): echo 'selected'; endif; ?>
                >
                    Yes
                </option>

                <option
                    value="0"
                    <?php if(
                        $variant
                            ? !$variant->cod_available
                            : false
                    ): echo 'selected'; endif; ?>
                >
                    No
                </option>

            </select>

        </div>


        
        <div class="col-12 col-md-6">

            <label class="form-label">
                COD Advance Amount
            </label>

            <select
                name="variants[<?php echo e($index); ?>][cod_advance_amount]"
                class="form-select"
            >

                <?php
                    $advance = $variant?->cod_advance_amount;
                ?>

                <option
                    value="100"
                    <?php if((string) $advance === '100'): echo 'selected'; endif; ?>
                >
                    ₹100
                </option>

                <option
                    value="200"
                    <?php if((string) $advance === '200'): echo 'selected'; endif; ?>
                >
                    ₹200
                </option>

                <option
                    value="300"
                    <?php if((string) $advance === '300'): echo 'selected'; endif; ?>
                >
                    ₹300
                </option>

                <option
                    value="full"
                    <?php if((string) $advance === 'full'): echo 'selected'; endif; ?>
                >
                    Full Payment
                </option>

            </select>

        </div>

    </div>

</div><?php /**PATH C:\php-8.2.12\xampp\htdocs\purusham_gold_dev\resources\views\admin\products\partials\variant-row.blade.php ENDPATH**/ ?>