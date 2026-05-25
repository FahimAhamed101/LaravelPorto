@php
    $porto = $porto ?? asset('porto_ecommerce/assets');
    $productIndex = (($productIndex ?? 1) - 1) % 10 + 2;
    $fallbackPath = 'porto_ecommerce/assets/images/demoes/demo1/products/small/product-'.$productIndex.'.jpg';
    $fallbackImage = file_exists(public_path($fallbackPath))
        ? asset($fallbackPath)
        : $porto.'/images/demoes/demo1/products/product-'.((($productIndex - 1) % 5) + 1).'.jpg';
    $thumbnailPath = $product->thumbnail ? ltrim($product->thumbnail, '/') : null;
    $imageUrl = $thumbnailPath && file_exists(public_path($thumbnailPath)) ? asset($product->thumbnail) : $fallbackImage;
    $rating = (float) ($product->avgRating() ?? 0);
    $ratingWidth = max(0, min(100, $rating * 20));
@endphp

<div class="product-default left-details product-widget">
    <figure>
        <a href="{{ route('products.show', $product->slug) }}">
            <img src="{{ $imageUrl }}" width="84" height="84" alt="{{ $product->name }}">
        </a>
    </figure>

    <div class="product-details">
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
            <span class="product-price">${{ number_format($product->price, 2) }}</span>
        </div>
    </div>
</div>
