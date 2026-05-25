@extends('layouts.app')

@section('title')
    Wishlist
@endsection

@section('styles')
    <style>
        .wishlist-product-image {
            width: 76px;
            height: 76px;
            object-fit: contain;
            background: #f7f7f7;
        }

        .wishlist-actions {
            min-width: 210px;
        }
    </style>
@endsection

@section('content')
    <div class="row my-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 class="h3 mb-0">Wishlist</h1>
                <a href="{{ route('home') }}" class="btn btn-outline-dark btn-sm">
                    Continue Shopping
                </a>
            </div>

            @if ($wishlistProducts->isEmpty())
                <div class="bg-white shadow-sm p-5 text-center">
                    <h2 class="h4">Your wishlist is empty.</h2>
                    <p class="text-muted mb-3">Save products here so you can find them later.</p>
                    <a href="{{ route('home') }}" class="btn btn-dark">Back to Shop</a>
                </div>
            @else
                <div class="table-responsive bg-white shadow-sm">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($wishlistProducts as $product)
                                @php
                                    $image = $product->thumbnail && file_exists(public_path(ltrim($product->thumbnail, '/')))
                                        ? asset($product->thumbnail)
                                        : asset('porto_ecommerce/assets/images/products/product-1.jpg');
                                    $defaultSize = optional($product->sizes->first())->name ?? 'Default';
                                    $defaultColor = optional($product->colors->first())->name ?? 'Default';
                                @endphp
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <a href="{{ route('products.show', $product->slug) }}">
                                                <img src="{{ $image }}" class="wishlist-product-image rounded" alt="{{ $product->name }}">
                                            </a>
                                            <div>
                                                <a href="{{ route('products.show', $product->slug) }}" class="text-dark fw-bold text-decoration-none">
                                                    {{ $product->name }}
                                                </a>
                                                <div class="small text-muted">
                                                    {{ optional($product->category)->name }}
                                                    @if ($product->brand)
                                                        - {{ $product->brand->name }}
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if ($product->old_price)
                                            <span class="text-muted text-decoration-line-through me-1">
                                                ${{ number_format($product->old_price, 2) }}
                                            </span>
                                        @endif
                                        <strong>${{ number_format($product->price, 2) }}</strong>
                                    </td>
                                    <td>
                                        @if ($product->status && $product->qty > 0)
                                            <span class="badge bg-success">In Stock</span>
                                        @else
                                            <span class="badge bg-danger">Out of Stock</span>
                                        @endif
                                    </td>
                                    <td class="text-end wishlist-actions">
                                        <div class="d-flex justify-content-end gap-2">
                                            <form action="{{ route('cart.add') }}" method="post">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                <input type="hidden" name="size" value="{{ $defaultSize }}">
                                                <input type="hidden" name="color" value="{{ $defaultColor }}">
                                                <input type="hidden" name="qty" value="1">
                                                <button type="submit" class="btn btn-dark btn-sm" @disabled(! $product->status || $product->qty < 1)>
                                                    Add to Cart
                                                </button>
                                            </form>

                                            <form action="{{ route('wishlist.destroy', $product->slug) }}" method="post">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                                    Remove
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
