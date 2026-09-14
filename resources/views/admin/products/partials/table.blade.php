@if($products->count())

<div class="table-responsive">
<table class="table table-dark table-hover align-middle mb-0">

    <thead>
        <tr>

            <th width="70">
                #
            </th>

            <th>
                Product
            </th>

            <th>
                Slug
            </th>

            <th>
                Status
            </th>

            <th width="180">
                Created
            </th>

            <th width="180" class="text-end">
                Actions
            </th>

        </tr>
    </thead>


    <tbody>

        @foreach($products as $product)

        <tr>

            <td>
                {{ $products->firstItem() + $loop->index }}
            </td>


            <td>

                <div class="d-flex align-items-center gap-3">

                    @if($product->featured_image)

                        <img
                            src="{{ asset('storage/' . $product->featured_image) }}"
                            alt="{{ $product->name }}"
                            width="55"
                            height="55"
                            class="rounded object-fit-contain"
                        >

                    @else

                        <div
                            class="bg-secondary rounded d-flex align-items-center justify-content-center"
                            style="width:55px;height:55px;"
                        >
                            —
                        </div>

                    @endif


                    <div>

                        <div class="fw-semibold">
                            {{ $product->name }}
                        </div>

                        @if($product->short_description)

                            <small class="text-muted">
                                {{ \Illuminate\Support\Str::limit($product->short_description, 50) }}
                            </small>

                        @endif

                    </div>

                </div>

            </td>


            <td>
                <small>
                    {{ $product->slug }}
                </small>
            </td>


            <td>

                @php
                    $status = $product->status;
                @endphp

                @if($status === 'active')
                    <span class="badge bg-success">
                        Active
                    </span>
                @elseif($status === 'coming_soon')
                    <span class="badge bg-warning text-dark">
                        Coming Soon
                    </span>
                @else
                    <span class="badge bg-secondary">
                        Inactive
                    </span>
                @endif

            </td>


            <td>
                {{ $product->created_at?->format('d M Y') }}
            </td>


            <td class="text-end">

                @if(auth('admin')->user()?->hasPermission('products.edit'))
                <a
                    href="{{ route('admin.products.edit', $product) }}"
                    class="btn btn-sm btn-outline-light"
                    title="Edit product"
                    aria-label="Edit product"
                >
                    <i class="bi bi-pencil" aria-hidden="true"></i>
                </a>
                @endif

                @if(auth('admin')->user()?->hasPermission('products.delete'))
                <button
                    type="button"
                    class="btn btn-sm btn-outline-danger"
                    onclick="deleteProduct({{ $product->id }})"
                    title="Delete product"
                    aria-label="Delete product"
                >
                    <i class="bi bi-trash" aria-hidden="true"></i>
                </button>
                @endif

            </td>

        </tr>

        @endforeach

    </tbody>

</table>
</div>

@else

<div class="text-center py-5">

    <h5>
        No products found
    </h5>

    <p class="text-muted mb-3">
        Add your first Purusham Gold product.
    </p>

    <a
        href="{{ route('admin.products.create') }}"
        class="btn btn-gold"
    >
        Add Product
    </a>

</div>

@endif
