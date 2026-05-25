@php
    $porto = $porto ?? asset('porto_ecommerce/assets');
    $productIndex = (($productIndex ?? 1) - 1) % 5 + 1;
    $fallbackPath = 'porto_ecommerce/assets/images/demoes/demo1/products/product-'.$productIndex.'.jpg';
    $fallbackHoverPath = 'porto_ecommerce/assets/images/demoes/demo1/products/product-'.$productIndex.'-2.jpg';
    $fallbackImage = asset($fallbackPath);
    $fallbackHoverImage = file_exists(public_path($fallbackHoverPath)) ? asset($fallbackHoverPath) : $fallbackImage;
    $thumbnailPath = $product->thumbnail ? ltrim($product->thumbnail, '/') : null;
    $hoverPath = $product->first_image ? ltrim($product->first_image, '/') : null;
    $imageUrl = $thumbnailPath && file_exists(public_path($thumbnailPath)) ? asset($product->thumbnail) : $fallbackImage;
    $hoverImageUrl = $hoverPath && file_exists(public_path($hoverPath)) ? asset($product->first_image) : $fallbackHoverImage;
    $rating = (float) ($product->avgRating() ?? 0);
    $ratingWidth = max(0, min(100, $rating * 20));
    $wishlistProductIds = $wishlistProductIds ?? [];
    $isWishlisted = in_array($product->id, $wishlistProductIds, true);
@endphp

<div class="product-default inner-quickview inner-icon">
    <figure class="img-effect">
        <a href="{{ route('products.show', $product->slug) }}">
            <img src="{{ $imageUrl }}" width="205" height="205" alt="{{ $product->name }}">
            <img src="{{ $hoverImageUrl }}" width="205" height="205" alt="{{ $product->name }}">
        </a>

        <div class="label-group">
            @if ($product->status)
                <div class="product-label label-hot">IN STOCK</div>
            @else
                <div class="product-label label-sale">OUT</div>
            @endif

            @if ($product->discount)
                <div class="product-label label-sale">-{{ $product->discount }}%</div>
            @endif
        </div>

        <div class="btn-icon-group">
            <a href="{{ route('products.show', $product->slug) }}" class="btn-icon btn-add-cart" title="View Product">
                <i class="fa fa-arrow-right"></i>
            </a>
        </div>

        <a href="{{ route('products.show', $product->slug) }}" class="btn-quickview" title="View Details">View Details</a>
    </figure>

    <div class="product-details">
        <div class="category-wrap">
            <div class="category-list">
                @if ($product->subcategory)
                    <a href="{{ route('subcategory.products', $product->subcategory->slug) }}" class="product-category">
                        {{ $product->subcategory->name }}
                    </a>
                @elseif ($product->category)
                    <span class="product-category">{{ $product->category->name }}</span>
                @endif
            </div>
            @auth
                <form action="{{ $isWishlisted ? route('wishlist.destroy', $product->slug) : route('wishlist.store') }}" method="post" class="wishlist-card-form">
                    @csrf
                    @if ($isWishlisted)
                        @method('DELETE')
                    @else
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                    @endif
                    <button type="submit" title="{{ $isWishlisted ? 'Remove from Wishlist' : 'Add to Wishlist' }}" class="wishlist-card-button {{ $isWishlisted ? 'active' : '' }}">
                        <i class="icon-heart"></i>
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" title="Log in to add to Wishlist" class="wishlist-card-button">
                    <i class="icon-heart"></i>
                </a>
            @endauth
        </div>

        <h3 class="product-title">
            <a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a>
        </h3>

        <div class="ratings-container">
            <div class="product-ratings">
                <span class="ratings" style="width:{{ $ratingWidth }}%"></span>
                <span class="tooltiptext tooltip-top">{{ number_format($rating, 1) }}</span>
            </div>
        </div>

        <div class="price-box">
            @if ($product->old_price)
                <span class="old-price">${{ number_format($product->old_price, 2) }}</span>
            @endif
            <span class="product-price">${{ number_format($product->price, 2) }}</span>
        </div>
    </div>
</div>
