@php
    $porto = asset('porto_ecommerce/assets');
    $cart = session()->get('cart', []);
    $cartCount = collect($cart)->sum(fn ($item) => (int) ($item['qty'] ?? 1));
    $wishlistCount = auth()->check() ? auth()->user()->wishlistProducts()->count() : 0;
    $wishlistProductIds = $wishlistProductIds ?? [];
    $isProductWishlisted = in_array($product->id, $wishlistProductIds, true);
    $cartTotal = session()->get('cartItemsTotal', 0);
    $discountedCartTotal = session()->has('applied_coupon')
        ? $cartTotal - ($cartTotal * session()->get('applied_coupon')->discount / 100)
        : $cartTotal;
    $rating = (float) ($product->avgRating() ?? 0);
    $ratingWidth = max(0, min(100, $rating * 20));
    $gallery = [];

    foreach (['thumbnail', 'first_image', 'second_image', 'third_image'] as $field) {
        $image = $product->$field;
        if ($image && file_exists(public_path(ltrim($image, '/')))) {
            $gallery[] = [
                'large' => asset($image),
                'thumb' => asset($image),
            ];
        }
    }

    if (! count($gallery)) {
        for ($i = 1; $i <= 5; $i++) {
            $gallery[] = [
                'large' => $porto.'/images/products/zoom/product-'.$i.'-big.jpg',
                'thumb' => $porto.'/images/products/zoom/product-'.$i.'.jpg',
            ];
        }
    }

    $defaultSize = old('size', optional($product->sizes->first())->name);
    $defaultColor = old('color', optional($product->colors->first())->name);
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{{ $product->name }} - Fashion Store</title>
    <meta name="description" content="{{ strip_tags($product->description) }}">
    <link rel="icon" type="image/x-icon" href="{{ $porto }}/images/icons/favicon.png">
    <link rel="stylesheet" href="{{ $porto }}/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ $porto }}/css/style.min.css">
    <link rel="stylesheet" type="text/css" href="{{ $porto }}/vendor/fontawesome-free/css/all.min.css">
    <style>
        .product-single-image,
        .prod-thumbnail img,
        .product-default figure img,
        .product-image-container img {
            object-fit: contain;
            background: #f7f7f7;
        }

        .product-option-list {
            display: flex;
            flex-wrap: wrap;
            gap: .75rem;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .product-option {
            min-width: 4.2rem;
            height: 3.2rem;
            border: 1px solid #ddd;
            background: #fff;
            color: #222529;
            font-weight: 600;
            cursor: pointer;
        }

        .product-option.active {
            border-color: #222529;
            background: #222529;
            color: #fff;
        }

        .product-color-option {
            width: 3.2rem;
            min-width: 3.2rem;
            border-radius: 50%;
            border: 2px solid #ddd;
            position: relative;
        }

        .product-color-option.active {
            border-color: #222529;
            box-shadow: 0 0 0 2px #fff, 0 0 0 4px #222529;
        }

        .product-color-option.active::after {
            content: "\f00c";
            font-family: "Font Awesome 5 Free";
            font-weight: 900;
            color: #fff;
            text-shadow: 0 1px 2px rgba(0, 0, 0, .5);
        }

        .option-error {
            color: #dc3545;
            display: none;
            margin-top: .5rem;
        }

        .option-error.show {
            display: block;
        }

        .review-rating-select {
            max-width: 220px;
        }

        .wishlist-inline-form {
            display: inline-block;
        }

        .wishlist-action-button {
            border: 0;
            background: transparent;
            color: #222529;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            font-weight: 600;
            padding: 0;
            text-transform: uppercase;
        }

        .wishlist-action-button.active {
            color: #e02b2b;
        }

        .wishlist-card-form {
            margin: 0;
        }

        .wishlist-card-button {
            border: 0;
            background: transparent;
            color: #222529;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.7rem;
            padding: 0;
        }

        .wishlist-card-button.active {
            color: #e02b2b;
        }
    </style>
</head>
<body>
    <div class="page-wrapper">
        <div class="top-notice bg-primary text-white">
            <div class="container text-center">
                <h5 class="d-inline-block">Get Up to <b>40% OFF</b> New-Season Styles</h5>
                <a href="{{ route('home') }}" class="category">MEN</a>
                <a href="{{ route('home') }}" class="category ml-2 mr-3">WOMEN</a>
                <small>* Limited time only.</small>
            </div>
        </div>

        <header class="header">
            <div class="header-top">
                <div class="container">
                    <div class="header-left d-none d-sm-block">
                        <p class="top-message text-uppercase">FREE Returns. Standard Shipping Orders $99+</p>
                    </div>

                    <div class="header-right header-dropdowns ml-0 ml-sm-auto w-sm-100">
                        <div class="header-dropdown dropdown-expanded d-none d-lg-block">
                            <a href="#">Links</a>
                            <div class="header-menu">
                                <ul>
                                    @auth
                                        <li><a href="{{ route('user.profile') }}">My Account</a></li>
                                        <li><a href="{{ route('user.orders') }}">Orders History</a></li>
                                        <li>
                                            <a href="#" onclick="event.preventDefault(); document.getElementById('userLogoutFormTop').submit();">Log Out</a>
                                            <form id="userLogoutFormTop" action="{{ route('user.logout') }}" method="post" class="d-none">
                                                @csrf
                                            </form>
                                        </li>
                                    @else
                                        <li><a href="{{ route('login') }}">Log In</a></li>
                                        <li><a href="{{ route('user.register') }}">Register</a></li>
                                    @endauth
                                    <li><a href="{{ route('cart.index') }}">Cart</a></li>
                                </ul>
                            </div>
                        </div>

                        <span class="separator"></span>

                        <div class="header-dropdown">
                            <a href="#"><i class="flag-us flag"></i>ENG</a>
                        </div>

                        <div class="header-dropdown mr-auto mr-sm-3 mr-md-0">
                            <a href="#">USD</a>
                        </div>

                        <span class="separator"></span>

                        <div class="social-icons">
                            <a href="#" class="social-icon social-facebook icon-facebook"></a>
                            <a href="#" class="social-icon social-twitter icon-twitter"></a>
                            <a href="#" class="social-icon social-instagram icon-instagram"></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="header-middle sticky-header" data-sticky-options="{'mobile': true}">
                <div class="container">
                    <div class="header-left col-lg-2 w-auto pl-0">
                        <button class="mobile-menu-toggler text-primary mr-2" type="button">
                            <i class="fas fa-bars"></i>
                        </button>
                        <a href="{{ route('home') }}" class="logo">
                            <img src="{{ $porto }}/images/logo.png" width="111" height="44" alt="Fashion Store">
                        </a>
                    </div>

                    <div class="header-right w-lg-max">
                        <div class="header-icon header-search header-search-inline header-search-category w-lg-max text-right mt-0">
                            <a href="#" class="search-toggle" role="button"><i class="icon-search-3"></i></a>
                            <form action="{{ route('search.products') }}" method="get">
                                <div class="header-search-wrapper">
                                    <input type="search" class="form-control" name="searchTerm" value="{{ request('searchTerm') }}" placeholder="Search..." required>
                                    <div class="select-custom">
                                        <select disabled>
                                            <option value="">All Categories</option>
                                            @foreach ($categories as $category)
                                                <option>{{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <button class="btn icon-magnifier p-0" type="submit"></button>
                                </div>
                            </form>
                        </div>

                        <div class="header-contact d-none d-lg-flex pl-4 pr-4">
                            <img alt="phone" src="{{ $porto }}/images/phone.png" width="30" height="30" class="pb-1">
                            <h6><span>Call us now</span><a href="tel:+1235678890" class="text-dark font1">+123 5678 890</a></h6>
                        </div>

                        @auth
                            <a href="{{ route('user.profile') }}" class="header-icon" title="account"><i class="icon-user-2"></i></a>
                        @else
                            <a href="{{ route('login') }}" class="header-icon" title="login"><i class="icon-user-2"></i></a>
                        @endauth

                        <a href="{{ auth()->check() ? route('wishlist.index') : route('login') }}" class="header-icon position-relative" title="wishlist">
                            <i class="icon-wishlist-2"></i>
                            <span class="cart-count badge-circle">{{ $wishlistCount }}</span>
                        </a>

                        <div class="dropdown cart-dropdown">
                            <a href="#" title="Cart" class="dropdown-toggle dropdown-arrow cart-toggle" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-display="static">
                                <i class="minicart-icon"></i>
                                <span class="cart-count badge-circle">{{ $cartCount }}</span>
                            </a>

                            <div class="cart-overlay"></div>

                            <div class="dropdown-menu mobile-cart">
                                <a href="#" title="Close" class="btn-close">&times;</a>

                                <div class="dropdownmenu-wrapper custom-scrollbar">
                                    <div class="dropdown-cart-header">Shopping Cart</div>

                                    <div class="dropdown-cart-products">
                                        @forelse ($cart as $key => $item)
                                            @php
                                                $imagePath = $item['image'] ?? null;
                                                $imageUrl = $imagePath && file_exists(public_path(ltrim($imagePath, '/')))
                                                    ? asset($imagePath)
                                                    : $porto.'/images/products/product-1.jpg';
                                                $productUrl = ! empty($item['slug']) ? route('products.show', $item['slug']) : route('cart.index');
                                            @endphp
                                            <div class="product">
                                                <div class="product-details">
                                                    <h4 class="product-title">
                                                        <a href="{{ $productUrl }}">{{ $item['name'] }}</a>
                                                    </h4>
                                                    <span class="cart-product-info">
                                                        <span class="cart-product-qty">{{ $item['qty'] }}</span> x ${{ number_format($item['price'], 2) }}
                                                    </span>
                                                </div>

                                                <figure class="product-image-container">
                                                    <a href="{{ $productUrl }}" class="product-image">
                                                        <img src="{{ $imageUrl }}" alt="{{ $item['name'] }}" width="80" height="80">
                                                    </a>
                                                </figure>
                                            </div>
                                        @empty
                                            <p class="px-3 py-2 mb-0">Your cart is empty.</p>
                                        @endforelse
                                    </div>

                                    <div class="dropdown-cart-total">
                                        <span>SUBTOTAL:</span>
                                        <span class="cart-total-price float-right">${{ number_format($discountedCartTotal, 2) }}</span>
                                    </div>

                                    <div class="dropdown-cart-action">
                                        <a href="{{ route('cart.index') }}" class="btn btn-gray btn-block view-cart">View Cart</a>
                                        @auth
                                            <a href="{{ route('checkout.index') }}" class="btn btn-dark btn-block">Checkout</a>
                                        @else
                                            <a href="{{ route('login') }}" class="btn btn-dark btn-block">Checkout</a>
                                        @endauth
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="header-bottom sticky-header d-none d-lg-block" data-sticky-options="{'mobile': false}">
                <div class="container">
                    <nav class="main-nav w-100">
                        <ul class="menu">
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li>
                                <a href="{{ route('home') }}">Categories</a>
                                <div class="megamenu megamenu-fixed-width megamenu-3cols">
                                    <div class="row">
                                        @foreach ($categories->take(3) as $category)
                                            <div class="col-lg-4">
                                                <a href="{{ route('home') }}" class="nolink">{{ $category->name }}</a>
                                                <ul class="submenu">
                                                    @foreach ($category->subcategories as $subcategory)
                                                        <li><a href="{{ route('subcategory.products', $subcategory->slug) }}">{{ $subcategory->name }}</a></li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </li>
                            <li class="active"><a href="{{ route('products.show', $product->slug) }}">Products</a></li>
                            <li><a href="{{ route('cart.index') }}">Shopping Cart</a></li>
                            <li><a href="{{ route('home') }}">Special Offer!</a></li>
                        </ul>
                    </nav>
                </div>
            </div>
        </header>

        <main class="main">
            <div class="container">
                <nav aria-label="breadcrumb" class="breadcrumb-nav">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="icon-home"></i></a></li>
                        @if ($product->subcategory)
                            <li class="breadcrumb-item"><a href="{{ route('subcategory.products', $product->subcategory->slug) }}">{{ $product->subcategory->name }}</a></li>
                        @endif
                        <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
                    </ol>
                </nav>

                <div class="product-single-container product-single-default">
                    <div class="cart-message d-none">
                        <strong class="single-cart-notice">{{ $product->name }}</strong>
                        <span>has been added to your cart.</span>
                    </div>

                    <div class="row">
                        <div class="col-lg-5 col-md-6 product-single-gallery">
                            <div class="product-slider-container">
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

                                <div class="product-single-carousel owl-carousel owl-theme show-nav-hover">
                                    @foreach ($gallery as $image)
                                        <div class="product-item">
                                            <img class="product-single-image" src="{{ $image['large'] }}" data-zoom-image="{{ $image['large'] }}" width="468" height="468" alt="{{ $product->name }}">
                                        </div>
                                    @endforeach
                                </div>

                                <span class="prod-full-screen">
                                    <i class="icon-plus"></i>
                                </span>
                            </div>

                            <div class="prod-thumbnail owl-dots">
                                @foreach ($gallery as $image)
                                    <div class="owl-dot">
                                        <img src="{{ $image['thumb'] }}" width="110" height="110" alt="{{ $product->name }}">
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="col-lg-7 col-md-6 product-single-details">
                            <h1 class="product-title">{{ $product->name }}</h1>

                            <div class="product-nav">
                                @if ($previousProduct)
                                    <div class="product-prev">
                                        <a href="{{ route('products.show', $previousProduct->slug) }}">
                                            <span class="product-link"></span>
                                            <span class="product-popup">
                                                <span class="box-content">
                                                    <span>{{ $previousProduct->name }}</span>
                                                </span>
                                            </span>
                                        </a>
                                    </div>
                                @endif

                                @if ($nextProduct)
                                    <div class="product-next">
                                        <a href="{{ route('products.show', $nextProduct->slug) }}">
                                            <span class="product-link"></span>
                                            <span class="product-popup">
                                                <span class="box-content">
                                                    <span>{{ $nextProduct->name }}</span>
                                                </span>
                                            </span>
                                        </a>
                                    </div>
                                @endif
                            </div>

                            <div class="ratings-container">
                                <div class="product-ratings">
                                    <span class="ratings" style="width:{{ $ratingWidth }}%"></span>
                                    <span class="tooltiptext tooltip-top">{{ number_format($rating, 1) }}</span>
                                </div>
                                <a href="#product-reviews-content" class="rating-link">( {{ $product->reviews->count() }} {{ $product->reviews->count() === 1 ? 'Review' : 'Reviews' }} )</a>
                            </div>

                            <hr class="short-divider">

                            <div class="price-box">
                                @if ($product->old_price)
                                    <span class="old-price">${{ number_format($product->old_price, 2) }}</span>
                                @endif
                                <span class="new-price">${{ number_format($product->price, 2) }}</span>
                            </div>

                            <div class="product-desc">
                                {!! $product->description !!}
                            </div>

                            <ul class="single-info-list">
                                <li>SKU: <strong>SKU-{{ str_pad((string) $product->id, 6, '0', STR_PAD_LEFT) }}</strong></li>
                                <li>STATUS:
                                    <strong>{{ $product->status ? 'IN STOCK ('.$product->qty.' available)' : 'OUT OF STOCK' }}</strong>
                                </li>
                                @if ($product->category)
                                    <li>CATEGORY: <strong>{{ $product->category->name }}</strong></li>
                                @endif
                                @if ($product->brand)
                                    <li>BRAND: <strong><a href="{{ route('brand.products', $product->brand->slug) }}" class="product-category">{{ $product->brand->name }}</a></strong></li>
                                @endif
                            </ul>

                            <form action="{{ route('cart.add') }}" method="post" id="product-form">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="size" id="selected-size" value="{{ $defaultSize }}">
                                <input type="hidden" name="color" id="selected-color" value="{{ $defaultColor }}">

                                @if ($product->sizes->count())
                                    <div class="product-single-filter">
                                        <label>Size:</label>
                                        <ul class="product-option-list" id="size-options">
                                            @foreach ($product->sizes as $size)
                                                <li>
                                                    <button type="button" class="product-option size-option {{ $defaultSize === $size->name ? 'active' : '' }}" data-size="{{ $size->name }}">
                                                        {{ $size->name }}
                                                    </button>
                                                </li>
                                            @endforeach
                                        </ul>
                                        <span class="option-error" id="size-error">Please choose a size.</span>
                                    </div>
                                @endif

                                @if ($product->colors->count())
                                    <div class="product-single-filter">
                                        <label>Color:</label>
                                        <ul class="product-option-list" id="color-options">
                                            @foreach ($product->colors as $color)
                                                <li>
                                                    <button type="button" class="product-option product-color-option color-option {{ $defaultColor === $color->name ? 'active' : '' }}" data-color="{{ $color->name }}" title="{{ $color->name }}" style="background-color: {{ $color->name }};">
                                                        <span class="sr-only">{{ $color->name }}</span>
                                                    </button>
                                                </li>
                                            @endforeach
                                        </ul>
                                        <span class="option-error" id="color-error">Please choose a color.</span>
                                    </div>
                                @endif

                                <div class="product-action">
                                    <div class="product-single-qty">
                                        <input class="horizontal-quantity form-control" type="number" name="qty" min="1" max="{{ max(1, $product->qty) }}" value="{{ old('qty', 1) }}">
                                    </div>

                                    <button type="submit" class="btn btn-dark laravel-add-cart mr-2" title="Add to Cart" {{ !$product->status ? 'disabled' : '' }}>
                                        Add to Cart
                                    </button>

                                    <a href="{{ route('cart.index') }}" class="btn btn-gray view-cart">View cart</a>
                                </div>
                            </form>

                            <hr class="divider mb-0 mt-0">

                            <div class="product-single-share mb-3">
                                <label class="sr-only">Share:</label>
                                <div class="social-icons mr-2">
                                    <a href="#" class="social-icon social-facebook icon-facebook" title="Facebook"></a>
                                    <a href="#" class="social-icon social-twitter icon-twitter" title="Twitter"></a>
                                    <a href="#" class="social-icon social-linkedin fab fa-linkedin-in" title="Linkedin"></a>
                                    <a href="#" class="social-icon social-mail icon-mail-alt" title="Mail"></a>
                                </div>
                                @auth
                                    <form action="{{ $isProductWishlisted ? route('wishlist.destroy', $product->slug) : route('wishlist.store') }}" method="post" class="wishlist-inline-form">
                                        @csrf
                                        @if ($isProductWishlisted)
                                            @method('DELETE')
                                        @else
                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        @endif
                                        <button type="submit" class="wishlist-action-button {{ $isProductWishlisted ? 'active' : '' }}" title="{{ $isProductWishlisted ? 'Remove from Wishlist' : 'Add to Wishlist' }}">
                                            <i class="icon-wishlist-2"></i><span>{{ $isProductWishlisted ? 'Remove from Wishlist' : 'Add to Wishlist' }}</span>
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('login') }}" class="wishlist-action-button" title="Log in to add to Wishlist">
                                        <i class="icon-wishlist-2"></i><span>Add to Wishlist</span>
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>

                <div class="product-single-tabs">
                    <ul class="nav nav-tabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="product-tab-desc" data-toggle="tab" href="#product-desc-content" role="tab" aria-controls="product-desc-content" aria-selected="true">Description</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="product-tab-size" data-toggle="tab" href="#product-size-content" role="tab" aria-controls="product-size-content" aria-selected="false">Size Guide</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="product-tab-tags" data-toggle="tab" href="#product-tags-content" role="tab" aria-controls="product-tags-content" aria-selected="false">Additional Information</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="product-tab-reviews" data-toggle="tab" href="#product-reviews-content" role="tab" aria-controls="product-reviews-content" aria-selected="false">Reviews ({{ $product->reviews->count() }})</a>
                        </li>
                    </ul>

                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="product-desc-content" role="tabpanel" aria-labelledby="product-tab-desc">
                            <div class="product-desc-content">
                                {!! $product->description !!}
                            </div>
                        </div>

                        <div class="tab-pane fade" id="product-size-content" role="tabpanel" aria-labelledby="product-tab-size">
                            <div class="product-size-content">
                                <div class="row">
                                    <div class="col-md-4">
                                        <img src="{{ $porto }}/images/products/single/body-shape.png" alt="body shape" width="217" height="398">
                                    </div>
                                    <div class="col-md-8">
                                        <table class="table table-size">
                                            <thead>
                                                <tr>
                                                    <th>SIZE</th>
                                                    <th>CHEST(in.)</th>
                                                    <th>WAIST(in.)</th>
                                                    <th>HIPS(in.)</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr><td>XS</td><td>34-36</td><td>27-29</td><td>34.5-36.5</td></tr>
                                                <tr><td>S</td><td>36-38</td><td>29-31</td><td>36.5-38.5</td></tr>
                                                <tr><td>M</td><td>38-40</td><td>31-33</td><td>38.5-40.5</td></tr>
                                                <tr><td>L</td><td>40-42</td><td>33-36</td><td>40.5-43.5</td></tr>
                                                <tr><td>XL</td><td>42-45</td><td>36-40</td><td>43.5-47.5</td></tr>
                                                <tr><td>XXL</td><td>45-48</td><td>40-44</td><td>47.5-51.5</td></tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="product-tags-content" role="tabpanel" aria-labelledby="product-tab-tags">
                            <table class="table table-striped mt-2">
                                <tbody>
                                    @if ($product->brand)
                                        <tr><th>Brand</th><td>{{ $product->brand->name }}</td></tr>
                                    @endif
                                    @if ($product->colors->count())
                                        <tr><th>Color</th><td>{{ $product->colors->pluck('name')->join(', ') }}</td></tr>
                                    @endif
                                    @if ($product->sizes->count())
                                        <tr><th>Size</th><td>{{ $product->sizes->pluck('name')->join(', ') }}</td></tr>
                                    @endif
                                    <tr><th>Stock</th><td>{{ $product->qty }}</td></tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="tab-pane fade" id="product-reviews-content" role="tabpanel" aria-labelledby="product-tab-reviews">
                            <div class="product-reviews-content">
                                <h3 class="reviews-title">{{ $product->reviews->count() }} {{ $product->reviews->count() === 1 ? 'review' : 'reviews' }} for {{ $product->name }}</h3>

                                <div class="comment-list">
                                    @forelse ($product->reviews as $review)
                                        <div class="comments">
                                            <figure class="img-thumbnail">
                                                <img src="{{ asset($review->user->imagePath()) }}" alt="{{ $review->user->name }}" width="80" height="80">
                                            </figure>

                                            <div class="comment-block">
                                                <div class="comment-header">
                                                    <div class="comment-arrow"></div>
                                                    <div class="ratings-container float-sm-right">
                                                        <div class="product-ratings">
                                                            <span class="ratings" style="width:{{ max(0, min(100, $review->rating * 20)) }}%"></span>
                                                            <span class="tooltiptext tooltip-top">{{ $review->rating }}</span>
                                                        </div>
                                                    </div>

                                                    <span class="comment-by">
                                                        <strong>{{ $review->user->name }}</strong> - {{ $review->created_at }}
                                                    </span>
                                                </div>

                                                <div class="comment-content">
                                                    <strong>{{ $review->title }}</strong>
                                                    <p>{{ $review->body }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <p>No reviews yet.</p>
                                    @endforelse
                                </div>

                                <div class="divider"></div>

                                <div class="add-product-review">
                                    @auth
                                        @if ($product->isBoughtByUser($product->id))
                                            <h3 class="review-title">Add a review</h3>
                                            <form action="{{ route('review.store') }}" method="post" class="comment-form m-0">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $product->id }}">

                                                <div class="form-group">
                                                    <label>Review title <span class="required">*</span></label>
                                                    <input type="text" name="title" value="{{ old('title') }}" class="form-control form-control-sm @error('title') is-invalid @enderror" required>
                                                    @error('title')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="form-group">
                                                    <label>Your review <span class="required">*</span></label>
                                                    <textarea name="body" cols="5" rows="6" class="form-control form-control-sm @error('body') is-invalid @enderror" required>{{ old('body') }}</textarea>
                                                    @error('body')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="form-group">
                                                    <label for="rating">Your rating <span class="required">*</span></label>
                                                    <select name="rating" id="rating" class="form-control form-control-sm review-rating-select @error('rating') is-invalid @enderror" required>
                                                        <option value="">Rate...</option>
                                                        @for ($i = 5; $i >= 1; $i--)
                                                            <option value="{{ $i }}" @selected(old('rating') == $i)>{{ $i }} {{ $i === 1 ? 'star' : 'stars' }}</option>
                                                        @endfor
                                                    </select>
                                                    @error('rating')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <input type="submit" class="btn btn-primary" value="Submit">
                                            </form>
                                        @else
                                            <p>You can review this product after buying it.</p>
                                        @endif
                                    @else
                                        <p><a href="{{ route('login') }}">Log in</a> to leave a review.</p>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="products-section pt-0">
                    <h2 class="section-title">Related Products</h2>
                    <div class="products-slider owl-carousel owl-theme dots-top dots-small">
                        @forelse ($relatedProducts as $relatedProduct)
                            @include('products.partials.porto-product-card', ['product' => $relatedProduct, 'porto' => $porto, 'productIndex' => $loop->iteration])
                        @empty
                            <p>No related products found.</p>
                        @endforelse
                    </div>
                </div>

                <hr class="mt-0 m-b-5">

                <div class="product-widgets-container row pb-2">
                    <div class="col-lg-3 col-sm-6 pb-5 pb-md-0">
                        <h4 class="section-sub-title">Featured Products</h4>
                        @foreach ($relatedProducts->take(3) as $relatedProduct)
                            @include('products.partials.porto-widget-product', ['product' => $relatedProduct, 'porto' => $porto, 'productIndex' => $loop->iteration])
                        @endforeach
                    </div>

                    <div class="col-lg-3 col-sm-6 pb-5 pb-md-0">
                        <h4 class="section-sub-title">Best Selling Products</h4>
                        @foreach ($relatedProducts->skip(1)->take(3) as $relatedProduct)
                            @include('products.partials.porto-widget-product', ['product' => $relatedProduct, 'porto' => $porto, 'productIndex' => $loop->iteration + 3])
                        @endforeach
                    </div>

                    <div class="col-lg-3 col-sm-6 pb-5 pb-md-0">
                        <h4 class="section-sub-title">Latest Products</h4>
                        @foreach ($relatedProducts->skip(2)->take(3) as $relatedProduct)
                            @include('products.partials.porto-widget-product', ['product' => $relatedProduct, 'porto' => $porto, 'productIndex' => $loop->iteration + 6])
                        @endforeach
                    </div>

                    <div class="col-lg-3 col-sm-6 pb-5 pb-md-0">
                        <h4 class="section-sub-title">Top Rated Products</h4>
                        @foreach ($relatedProducts->take(3) as $relatedProduct)
                            @include('products.partials.porto-widget-product', ['product' => $relatedProduct, 'porto' => $porto, 'productIndex' => $loop->iteration + 9])
                        @endforeach
                    </div>
                </div>
            </div>
        </main>

        <footer class="footer bg-dark">
            <div class="footer-middle">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-3 col-sm-6">
                            <div class="widget">
                                <h4 class="widget-title">Contact Info</h4>
                                <ul class="contact-info">
                                    <li><span class="contact-info-label">Address:</span>123 Street Name, City</li>
                                    <li><span class="contact-info-label">Phone:</span><a href="tel:+1234567890">(123) 456-7890</a></li>
                                    <li><span class="contact-info-label">Email:</span> <a href="mailto:support@example.com">support@example.com</a></li>
                                    <li><span class="contact-info-label">Working Days/Hours:</span> Mon - Sun / 9:00 AM - 8:00 PM</li>
                                </ul>
                                <div class="social-icons">
                                    <a href="#" class="social-icon social-facebook icon-facebook" title="Facebook"></a>
                                    <a href="#" class="social-icon social-twitter icon-twitter" title="Twitter"></a>
                                    <a href="#" class="social-icon social-instagram icon-instagram" title="Instagram"></a>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-6">
                            <div class="widget">
                                <h4 class="widget-title">Customer Service</h4>
                                <ul class="links">
                                    <li><a href="{{ route('cart.index') }}">Shopping Cart</a></li>
                                    @auth
                                        <li><a href="{{ route('user.orders') }}">Orders History</a></li>
                                        <li><a href="{{ route('user.profile') }}">My Account</a></li>
                                    @else
                                        <li><a href="{{ route('login') }}">My Account</a></li>
                                    @endauth
                                    <li><a href="{{ route('home') }}">Advanced Search</a></li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-6">
                            <div class="widget">
                                <h4 class="widget-title">Popular Tags</h4>
                                <div class="tagcloud">
                                    @foreach ($brands->take(10) as $brand)
                                        <a href="{{ route('brand.products', $brand->slug) }}">{{ $brand->name }}</a>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-6">
                            <div class="widget widget-newsletter">
                                <h4 class="widget-title">Subscribe newsletter</h4>
                                <p>Get all the latest information on events, sales and offers.</p>
                                <form action="{{ route('home') }}" class="mb-0">
                                    <input type="email" class="form-control m-b-3" placeholder="Email address">
                                    <input type="submit" class="btn btn-primary shadow-none" value="Subscribe">
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container">
                <div class="footer-bottom">
                    <div class="container d-sm-flex align-items-center">
                        <div class="footer-left">
                            <span class="footer-copyright">&copy; Fashion Store. All Rights Reserved</span>
                        </div>

                        <div class="footer-right ml-auto mt-1 mt-sm-0">
                            <div class="payment-icons">
                                <span class="payment-icon visa" style="background-image: url({{ $porto }}/images/payments/payment-visa.svg)"></span>
                                <span class="payment-icon paypal" style="background-image: url({{ $porto }}/images/payments/payment-paypal.svg)"></span>
                                <span class="payment-icon stripe" style="background-image: url({{ $porto }}/images/payments/payment-stripe.png)"></span>
                                <span class="payment-icon verisign" style="background-image: url({{ $porto }}/images/payments/payment-verisign.svg)"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <div class="loading-overlay">
        <div class="bounce-loader">
            <div class="bounce1"></div>
            <div class="bounce2"></div>
            <div class="bounce3"></div>
        </div>
    </div>

    <div class="mobile-menu-overlay"></div>
    <div class="mobile-menu-container">
        <div class="mobile-menu-wrapper">
            <span class="mobile-menu-close"><i class="fa fa-times"></i></span>
            <nav class="mobile-nav">
                <ul class="mobile-menu">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    @foreach ($categories as $category)
                        <li>
                            <a href="#">{{ $category->name }}</a>
                            <ul>
                                @foreach ($category->subcategories as $subcategory)
                                    <li><a href="{{ route('subcategory.products', $subcategory->slug) }}">{{ $subcategory->name }}</a></li>
                                @endforeach
                            </ul>
                        </li>
                    @endforeach
                    <li><a href="{{ route('cart.index') }}">Cart</a></li>
                    @auth
                        <li><a href="{{ route('user.profile') }}">My Account</a></li>
                    @else
                        <li><a href="{{ route('login') }}">Log In</a></li>
                    @endauth
                </ul>
            </nav>

            <form class="search-wrapper mb-2" action="{{ route('search.products') }}">
                <input type="text" class="form-control mb-0" name="searchTerm" placeholder="Search..." required>
                <button class="btn icon-search text-white bg-transparent p-0" type="submit"></button>
            </form>
        </div>
    </div>

    <div class="sticky-navbar">
        <div class="sticky-info">
            <a href="{{ route('home') }}"><i class="icon-home"></i>Home</a>
        </div>
        <div class="sticky-info">
            <a href="{{ route('home') }}"><i class="icon-bars"></i>Categories</a>
        </div>
        <div class="sticky-info">
            <a href="{{ auth()->check() ? route('wishlist.index') : route('login') }}">
                <i class="icon-wishlist-2 position-relative">
                    <span class="cart-count badge-circle">{{ $wishlistCount }}</span>
                </i>Wishlist
            </a>
        </div>
        <div class="sticky-info">
            @auth
                <a href="{{ route('user.profile') }}"><i class="icon-user-2"></i>Account</a>
            @else
                <a href="{{ route('login') }}"><i class="icon-user-2"></i>Account</a>
            @endauth
        </div>
        <div class="sticky-info">
            <a href="{{ route('cart.index') }}">
                <i class="icon-shopping-cart position-relative">
                    <span class="cart-count badge-circle">{{ $cartCount }}</span>
                </i>Cart
            </a>
        </div>
    </div>

    <a id="scroll-top" href="#top" title="Top" role="button"><i class="icon-angle-up"></i></a>

    <script src="{{ $porto }}/js/jquery.min.js"></script>
    <script src="{{ $porto }}/js/bootstrap.bundle.min.js"></script>
    <script src="{{ $porto }}/js/plugins.min.js"></script>
    <script src="{{ $porto }}/js/main.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.querySelectorAll('.size-option').forEach((button) => {
            button.addEventListener('click', () => {
                document.querySelectorAll('.size-option').forEach((item) => item.classList.remove('active'));
                button.classList.add('active');
                document.getElementById('selected-size').value = button.dataset.size;
                document.getElementById('size-error')?.classList.remove('show');
            });
        });

        document.querySelectorAll('.color-option').forEach((button) => {
            button.addEventListener('click', () => {
                document.querySelectorAll('.color-option').forEach((item) => item.classList.remove('active'));
                button.classList.add('active');
                document.getElementById('selected-color').value = button.dataset.color;
                document.getElementById('color-error')?.classList.remove('show');
            });
        });

        document.getElementById('product-form')?.addEventListener('submit', (event) => {
            let valid = true;
            const sizeInput = document.getElementById('selected-size');
            const colorInput = document.getElementById('selected-color');

            if (document.getElementById('size-options') && !sizeInput.value) {
                document.getElementById('size-error')?.classList.add('show');
                valid = false;
            }

            if (document.getElementById('color-options') && !colorInput.value) {
                document.getElementById('color-error')?.classList.add('show');
                valid = false;
            }

            if (!valid) {
                event.preventDefault();
            }
        });
    </script>

    @session('success')
        <script>
            Swal.fire({ position: 'top-end', icon: 'success', title: "{{ session('success') }}", showConfirmButton: false, timer: 2500 });
        </script>
    @endsession
    @session('error')
        <script>
            Swal.fire({ position: 'top-end', icon: 'error', title: "{{ session('error') }}", showConfirmButton: false, timer: 2500 });
        </script>
    @endsession
    @session('info')
        <script>
            Swal.fire({ position: 'top-end', icon: 'info', title: "{{ session('info') }}", showConfirmButton: false, timer: 2500 });
        </script>
    @endsession
</body>
</html>
