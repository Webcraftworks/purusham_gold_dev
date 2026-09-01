<div
    class="variant-row border rounded p-3 mb-3"
    data-index="{{ $index }}"
>

    @if($variant)
        <input
            type="hidden"
            name="variants[{{ $index }}][id]"
            value="{{ $variant->id }}"
        >
    @endif


    <div class="d-flex justify-content-between align-items-center mb-3">

        <strong>
            Variant #{{ $index + 1 }}
        </strong>

        <button
            type="button"
            class="btn btn-sm btn-outline-danger remove-variant"
        >
            Remove
        </button>

    </div>


    <div class="row g-3">

        {{-- Weight --}}
        <div class="col-12 col-md-4">

            <label class="form-label">
                Weight
                <span class="text-danger">*</span>
            </label>

            <input
                type="text"
                name="variants[{{ $index }}][weight]"
                class="form-control"
                value="{{ $variant?->weight ?? '' }}"
                placeholder="e.g. 1 Gram"
                required
            >

        </div>


        {{-- SKU --}}
        <div class="col-12 col-md-4">

            <label class="form-label">
                SKU
                <span class="text-danger">*</span>
            </label>

            <input
                type="text"
                name="variants[{{ $index }}][sku]"
                class="form-control"
                value="{{ $variant?->sku ?? '' }}"
                placeholder="PG-001"
                required
            >

        </div>


        {{-- Stock --}}
        <div class="col-12 col-md-4">

            <label class="form-label">
                Stock
                <span class="text-danger">*</span>
            </label>

            <input
                type="number"
                name="variants[{{ $index }}][stock]"
                class="form-control"
                value="{{ $variant?->stock ?? 0 }}"
                min="0"
                required
            >

        </div>


        {{-- Price --}}
        <div class="col-12 col-md-4">

            <label class="form-label">
                Price
                <span class="text-danger">*</span>
            </label>

            <input
                type="number"
                name="variants[{{ $index }}][price]"
                class="form-control"
                value="{{ $variant?->price ?? '' }}"
                min="0"
                step="0.01"
                placeholder="0.00"
                required
            >

        </div>


        {{-- Sale Price --}}
        <div class="col-12 col-md-4">

            <label class="form-label">
                Sale Price
            </label>

            <input
                type="number"
                name="variants[{{ $index }}][sale_price]"
                class="form-control"
                value="{{ $variant?->sale_price ?? '' }}"
                min="0"
                step="0.01"
                placeholder="0.00"
            >

        </div>


        {{-- COD --}}
        <div class="col-12 col-md-4">

            <label class="form-label">
                COD Available
            </label>

            <select
                name="variants[{{ $index }}][cod_available]"
                class="form-select cod-available"
            >

                <option
                    value="1"
                    @selected(
                        $variant
                            ? $variant->cod_available
                            : true
                    )
                >
                    Yes
                </option>

                <option
                    value="0"
                    @selected(
                        $variant
                            ? !$variant->cod_available
                            : false
                    )
                >
                    No
                </option>

            </select>

        </div>


        {{-- COD Advance --}}
        <div class="col-12 col-md-6">

            <label class="form-label">
                COD Advance Amount
            </label>

            <select
                name="variants[{{ $index }}][cod_advance_amount]"
                class="form-select"
            >

                @php
                    $advance = $variant?->cod_advance_amount;
                @endphp

                <option
                    value="100"
                    @selected((string) $advance === '100')
                >
                    ₹100
                </option>

                <option
                    value="200"
                    @selected((string) $advance === '200')
                >
                    ₹200
                </option>

                <option
                    value="300"
                    @selected((string) $advance === '300')
                >
                    ₹300
                </option>

                <option
                    value="full"
                    @selected((string) $advance === 'full')
                >
                    Full Payment
                </option>

            </select>

        </div>

    </div>

</div>