@php
    $porto = asset('porto_ecommerce/assets');
    $cart = session()->get('cart', []);
    $cartCount = collect($cart)->sum(fn ($item) => (int) ($item['qty'] ?? 1));
    $wishlistCount = auth()->check() ? auth()->user()->wishlistProducts()->count() : 0;
    $wishlistProductIds = $wishlistProductIds ?? [];
    $cartTotal = session()->get('cartItemsTotal', 0);
    $discountedCartTotal = session()->has('applied_coupon')
        ? $cartTotal - ($cartTotal * session()->get('applied_coupon')->discount / 100)
        : $cartTotal;
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Fashion Store</title>
    <meta name="description" content="Fashion Store ecommerce">
    <link rel="icon" type="image/x-icon" href="{{ $porto }}/images/icons/favicon.png">
    <link rel="stylesheet" href="{{ $porto }}/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ $porto }}/css/demo1.min.css">
    <link rel="stylesheet" type="text/css" href="{{ $porto }}/vendor/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="{{ $porto }}/vendor/simple-line-icons/css/simple-line-icons.min.css">
    <style>
        .product-default figure img {
            object-fit: contain;
            background: #f7f7f7;
        }

        .cart-dropdown .product-image img {
            object-fit: cover;
        }

        .pagination {
            justify-content: center;
            margin-top: 2rem;
        }

        .pagination .page-link {
            color: #222529;
        }

        .pagination .active .page-link {
            background-color: #08c;
            border-color: #08c;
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
        <div class="top-notice text-white bg-dark">
            <div class="container text-center">
                <h5 class="d-inline-block mb-0">Get Up to <b>40% OFF</b> New-Season Styles</h5>
                <a href="{{ route('home') }}" class="category">MEN</a>
                <a href="{{ route('home') }}" class="category">WOMEN</a>
                <small>* Limited time only.</small>
            </div>
        </div>

        <header class="header home">
            <div class="header-top bg-primary text-uppercase">
                <div class="container">
                    <div class="header-left">
                        <div class="header-dropdown mr-auto mr-sm-3 mr-md-0">
                            <a href="#" class="pl-0"><i class="flag-us flag"></i>ENG</a>
                        </div>
                        <div class="header-dropdown ml-3 pl-1">
                            <a href="#">USD</a>
                        </div>
                    </div>

                    <div class="header-right header-dropdowns ml-0 ml-sm-auto">
                        <p class="top-message mb-0 d-none d-sm-block">Welcome To Fashion Store!</p>
                        <div class="header-dropdown dropdown-expanded mr-3">
                            <a href="#">Links</a>
                            <div class="header-menu">
                                <ul>
                                    @auth
                                        <li><a href="{{ route('user.profile') }}">My Account</a></li>
                                        <li><a href="{{ route('user.orders') }}">My Orders</a></li>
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

                        <div class="social-icons">
                            <a href="#" class="social-icon social-facebook icon-facebook ml-0"></a>
                            <a href="#" class="social-icon social-twitter icon-twitter ml-0"></a>
                            <a href="#" class="social-icon social-instagram icon-instagram ml-0"></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="header-middle text-dark sticky-header">
                <div class="container">
                    <div class="header-left col-lg-2 w-auto pl-0">
                        <button class="mobile-menu-toggler mr-2" type="button">
                            <i class="fas fa-bars"></i>
                        </button>
                        <a href="{{ route('home') }}" class="logo">
                            <img src="{{ $porto }}/images/logo.png" width="111" height="44" alt="Fashion Store">
                        </a>
                    </div>

                    <div class="header-right w-lg-max pl-2">
                        <div class="header-search header-icon header-search-inline header-search-category w-lg-max">
                            <a href="#" class="search-toggle" role="button"><i class="icon-search-3"></i></a>
                            <form action="{{ route('search.products') }}" method="get">
                                <div class="header-search-wrapper">
                                    <input type="search" class="form-control" name="searchTerm" value="{{ request('searchTerm') }}" placeholder="Search..." required>
                                    <div class="select-custom">
                                        <select name="cat" disabled>
                                            <option value="">All Categories</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->slug }}">{{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <button class="btn icon-magnifier" type="submit"></button>
                                </div>
                            </form>
                        </div>

                        <div class="header-contact d-none d-lg-flex align-items-center pr-xl-5 mr-5 mr-xl-3 ml-5">
                            <i class="icon-phone-2"></i>
                            <h6 class="pt-1 line-height-1">Call us now<a href="tel:+1235678890" class="d-block text-dark ls-10 pt-1">+123 5678 890</a></h6>
                        </div>

                        @auth
                            <a href="{{ route('user.profile') }}" class="header-icon header-icon-user"><i class="icon-user-2"></i></a>
                        @else
                            <a href="{{ route('login') }}" class="header-icon header-icon-user"><i class="icon-user-2"></i></a>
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
        </header>

        <main class="main home">
            <div class="container mb-2">
                <div class="info-boxes-container row row-joined mb-2 font2">
                    <div class="info-box info-box-icon-left col-lg-4">
                        <i class="icon-shipping"></i>
                        <div class="info-box-content">
                            <h4>FREE SHIPPING &amp; RETURN</h4>
                            <p class="text-body">Free shipping on all orders over $99</p>
                        </div>
                    </div>
                    <div class="info-box info-box-icon-left col-lg-4">
                        <i class="icon-money"></i>
                        <div class="info-box-content">
                            <h4>MONEY BACK GUARANTEE</h4>
                            <p class="text-body">100% money back guarantee</p>
                        </div>
                    </div>
                    <div class="info-box info-box-icon-left col-lg-4">
                        <i class="icon-support"></i>
                        <div class="info-box-content">
                            <h4>ONLINE SUPPORT 24/7</h4>
                            <p class="text-body">Support for every order.</p>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-9">
                        <div class="home-slider slide-animate owl-carousel owl-theme mb-2" data-owl-options="{ 'loop': false, 'dots': true, 'nav': false }">
                            <div class="home-slide home-slide1 banner banner-md-vw banner-sm-vw d-flex align-items-center">
                                <img class="slide-bg" style="background-color: #2699D0;" src="{{ $porto }}/images/demoes/demo1/slider/slide-1.png" width="880" height="428" alt="Summer Sale">
                                <div class="banner-layer appear-animate" data-animation-name="fadeInUpShorter">
                                    <h4 class="text-white mb-0">Find the Boundaries. Push Through!</h4>
                                    <h2 class="text-white mb-0">Summer Sale</h2>
                                    <h3 class="text-white text-uppercase m-b-3">70% Off</h3>
                                    <h5 class="text-white text-uppercase d-inline-block mb-0 ls-n-20 align-text-bottom">Starting At <b class="coupon-sale-text bg-secondary text-white d-inline-block">$<em class="align-text-top">199</em>99</b></h5>
                                    <a href="#featured-products" class="btn btn-dark btn-md ls-10">Shop Now!</a>
                                </div>
                            </div>

                            <div class="home-slide home-slide2 banner banner-md-vw banner-sm-vw d-flex align-items-center">
                                <img class="slide-bg" style="background-color: #dadada;" src="{{ $porto }}/images/demoes/demo1/slider/slide-2.jpg" width="880" height="428" alt="Great Deals">
                                <div class="banner-layer text-uppercase appear-animate" data-animation-name="fadeInUpShorter">
                                    <h4 class="m-b-2">Fresh deals from your catalog</h4>
                                    <h2 class="m-b-3">Great Deals</h2>
                                    <h5 class="d-inline-block mb-0 align-top mr-5 mb-2">Starting At <b>$<em>29</em>99</b></h5>
                                    <a href="#catalog-products" class="btn btn-dark btn-md ls-10">Get Yours!</a>
                                </div>
                            </div>

                            <div class="home-slide home-slide3 banner banner-md-vw banner-sm-vw d-flex align-items-center">
                                <img class="slide-bg" style="background-color: #e5e4e2;" src="{{ $porto }}/images/demoes/demo1/slider/slide-3.jpg" width="880" height="428" alt="New Arrivals">
                                <div class="banner-layer text-uppercase appear-animate" data-animation-name="fadeInUpShorter">
                                    <h4 class="m-b-2">New products just landed</h4>
                                    <h2 class="m-b-3">New Arrivals</h2>
                                    <h5 class="d-inline-block mb-0 align-top mr-5 mb-2">Browse <b>{{ $products->total() }}</b> items</h5>
                                    <a href="#catalog-products" class="btn btn-dark btn-md ls-10">Browse Now</a>
                                </div>
                            </div>
                        </div>

                        <div class="banners-container m-b-2 owl-carousel owl-theme" data-owl-options="{ 'dots': false, 'margin': 20, 'loop': false, 'responsive': { '480': { 'items': 2 }, '768': { 'items': 3 } } }">
                            <div class="banner banner1 banner-hover-shadow d-flex align-items-center mb-2 w-100 appear-animate" data-animation-name="fadeInLeftShorter" data-animation-delay="500">
                                <figure class="w-100">
                                    <img src="{{ $porto }}/images/demoes/demo1/banners/banner-1.jpg" style="background-color: #dadada;" alt="Watches">
                                </figure>
                                <div class="banner-layer">
                                    <h3 class="m-b-2">Featured Deals</h3>
                                    <h4 class="m-b-4 text-primary"><sup class="text-dark"><del>20%</del></sup>30%<sup>OFF</sup></h4>
                                    <a href="#featured-products" class="text-dark text-uppercase ls-10">Shop Now</a>
                                </div>
                            </div>
                            <div class="banner banner2 text-uppercase banner-hover-shadow d-flex align-items-center mb-2 w-100 appear-animate" data-animation-name="fadeInUpShorter" data-animation-delay="200">
                                <figure class="w-100">
                                    <img src="{{ $porto }}/images/demoes/demo1/banners/banner-2.jpg" style="background-color: #dadada;" alt="Deals">
                                </figure>
                                <div class="banner-layer text-center">
                                    <h3 class="m-b-1 ls-n-20">Deal Promos</h3>
                                    <h4 class="text-body">Starting at $99</h4>
                                    <a href="#catalog-products" class="text-dark text-uppercase ls-10">Shop Now</a>
                                </div>
                            </div>
                            <div class="banner banner3 banner-hover-shadow d-flex align-items-center mb-2 w-100 appear-animate" data-animation-name="fadeInRightShorter" data-animation-delay="500">
                                <figure class="w-100">
                                    <img src="{{ $porto }}/images/demoes/demo1/banners/banner-3.jpg" style="background-color: #dadada;" alt="Handbags">
                                </figure>
                                <div class="banner-layer text-right">
                                    <h3 class="m-b-2">New Arrivals</h3>
                                    <h4 class="mb-3 text-secondary text-uppercase">Updated daily</h4>
                                    <a href="#catalog-products" class="text-dark text-uppercase ls-10">Shop Now</a>
                                </div>
                            </div>
                        </div>

                        <h2 id="featured-products" class="section-title ls-n-10 m-b-4 appear-animate" data-animation-name="fadeInUpShorter">Featured Products</h2>

                        <div class="products-slider owl-carousel owl-theme dots-top dots-small m-b-1 pb-1 appear-animate" data-animation-name="fadeInUpShorter">
                            @forelse ($featuredProducts as $product)
                                @include('products.partials.porto-product-card', ['product' => $product, 'porto' => $porto, 'productIndex' => $loop->iteration])
                            @empty
                                <p>No products found.</p>
                            @endforelse
                        </div>

                        <h2 id="catalog-products" class="section-title ls-n-10 m-b-4 appear-animate" data-animation-name="fadeInUpShorter">All Products</h2>

                        <div class="row products-group">
                            @forelse ($products as $product)
                                <div class="col-6 col-md-4 col-xl-3">
                                    @include('products.partials.porto-product-card', ['product' => $product, 'porto' => $porto, 'productIndex' => $loop->iteration])
                                </div>
                            @empty
                                <div class="col-12">
                                    <div class="alert alert-info">
                                        No products found{{ request('searchTerm') ? ' for search term: '.request('searchTerm') : '' }}.
                                    </div>
                                </div>
                            @endforelse
                        </div>

                        {{ $products->appends(request()->query())->links() }}

                        <div class="brands-slider owl-carousel owl-theme images-center appear-animate" data-animation-name="fadeIn" data-animation-duration="700" data-owl-options="{ 'margin': 0, 'responsive': { '768': { 'items': 4 }, '991': { 'items': 4 }, '1200': { 'items': 5 } } }">
                            @for ($i = 1; $i <= 6; $i++)
                                <img src="{{ $porto }}/images/brands/small/brand{{ $i }}.png" width="140" height="60" alt="brand">
                            @endfor
                        </div>

                        <div class="row products-widgets">
                            <div class="col-sm-6 col-md-4 pb-4 pb-md-0 appear-animate" data-animation-name="fadeInLeftShorter" data-animation-delay="200">
                                <div class="product-column">
                                    <h3 class="section-sub-title ls-n-20">Top Rated Products</h3>
                                    @foreach ($topRatedProducts as $product)
                                        @include('products.partials.porto-widget-product', ['product' => $product, 'porto' => $porto, 'productIndex' => $loop->iteration + 2])
                                    @endforeach
                                </div>
                            </div>

                            <div class="col-sm-6 col-md-4 pb-4 pb-md-0 appear-animate" data-animation-name="fadeInLeftShorter" data-animation-delay="500">
                                <div class="product-column">
                                    <h3 class="section-sub-title ls-n-20">Best Selling Products</h3>
                                    @foreach ($bestSellingProducts as $product)
                                        @include('products.partials.porto-widget-product', ['product' => $product, 'porto' => $porto, 'productIndex' => $loop->iteration + 4])
                                    @endforeach
                                </div>
                            </div>

                            <div class="col-sm-6 col-md-4 pb-4 pb-md-0 appear-animate" data-animation-name="fadeInLeftShorter" data-animation-delay="800">
                                <div class="product-column">
                                    <h3 class="section-sub-title ls-n-20">Latest Products</h3>
                                    @foreach ($latestProducts as $product)
                                        @include('products.partials.porto-widget-product', ['product' => $product, 'porto' => $porto, 'productIndex' => $loop->iteration + 6])
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="sidebar-overlay"></div>
                    <div class="sidebar-toggle custom-sidebar-toggle"><i class="fas fa-sliders-h"></i></div>
                    <aside class="sidebar-home col-lg-3 order-lg-first mobile-sidebar">
                        <div class="side-menu-wrapper text-uppercase mb-2 d-none d-lg-block">
                            <h2 class="side-menu-title bg-gray ls-n-25">Browse Categories</h2>

                            <nav class="side-nav">
                                <ul class="menu menu-vertical sf-arrows">
                                    <li class="{{ request()->routeIs('home') ? 'active' : '' }}"><a href="{{ route('home') }}"><i class="icon-home"></i>Home</a></li>
                                    @foreach ($categories as $category)
                                        <li>
                                            <a href="{{ route('home') }}" class="sf-with-ul"><i class="sicon-badge"></i>{{ $category->name }}</a>
                                            @if ($category->subcategories->count())
                                                <div class="megamenu megamenu-fixed-width megamenu-3cols">
                                                    <div class="row">
                                                        @foreach ($category->subcategories as $subcategory)
                                                            <div class="col-lg-4">
                                                                <a href="{{ route('subcategory.products', $subcategory->slug) }}" class="nolink pl-0">
                                                                    {{ $subcategory->name }}
                                                                </a>
                                                                <ul class="submenu">
                                                                    @foreach ($subcategory->childcategories as $childcategory)
                                                                        <li>
                                                                            <a href="{{ route('childcategory.products', $childcategory->slug) }}">
                                                                                {{ $childcategory->name }}
                                                                            </a>
                                                                        </li>
                                                                    @endforeach
                                                                </ul>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </nav>
                        </div>

                        <div class="widget widget-banners px-3 pb-3 text-center">
                            <div class="owl-carousel owl-theme dots-small">
                                <div class="banner d-flex flex-column align-items-center">
                                    <h3 class="badge-sale bg-primary d-flex flex-column align-items-center justify-content-center text-uppercase">
                                        <em>Sale</em>Many Item
                                    </h3>
                                    <h4 class="sale-text text-uppercase"><small>UP TO</small>50<sup>%</sup><sub>off</sub></h4>
                                    <p>Bags, clothing, electronics, accessories and much more.</p>
                                    <a href="#catalog-products" class="btn btn-dark btn-md">View Sale</a>
                                </div>

                                <div class="banner banner4">
                                    <figure>
                                        <img src="{{ $porto }}/images/demoes/demo1/banners/banner-7.jpg" alt="banner">
                                    </figure>
                                    <div class="banner-layer">
                                        <div class="coupon-sale-content">
                                            <h4>FEATURED ITEMS</h4>
                                            <h5 class="coupon-sale-text text-gray ls-n-10 p-0 font1"><i>UP TO</i><b class="text-white bg-dark font1">$100</b> OFF</h5>
                                            <p class="ls-0">Top brands and models.</p>
                                            <a href="#featured-products" class="btn btn-inline-block btn-dark btn-black ls-0">VIEW SALE</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="widget widget-newsletters bg-gray text-center">
                            <h3 class="widget-title text-uppercase m-b-3">Subscribe Newsletter</h3>
                            <p class="mb-2">Get the latest information on sales and offers.</p>
                            <form action="{{ route('home') }}">
                                <div class="form-group position-relative sicon-envolope-letter">
                                    <input type="email" class="form-control" name="newsletter-email" placeholder="Email address">
                                </div>
                                <input type="submit" class="btn btn-primary btn-md" value="Subscribe">
                            </form>
                        </div>

                        <div class="widget widget-testimonials">
                            <div class="owl-carousel owl-theme dots-left dots-small">
                                <div class="testimonial">
                                    <div class="testimonial-owner">
                                        <figure>
                                            <img src="{{ $porto }}/images/clients/client-1.jpg" alt="client">
                                        </figure>
                                        <div>
                                            <h4 class="testimonial-title">John Smith</h4>
                                            <span>Customer</span>
                                        </div>
                                    </div>
                                    <blockquote class="ml-4 pr-0">
                                        <p>Fast checkout, clean catalog and reliable delivery.</p>
                                    </blockquote>
                                </div>
                            </div>
                        </div>
                    </aside>
                </div>
            </div>
        </main>

        <footer class="footer bg-dark position-relative">
            <div class="footer-middle">
                <div class="container position-static">
                    <div class="footer-ribbon">Get in touch</div>

                    <div class="row">
                        <div class="col-lg-3 col-sm-6 pb-2 pb-sm-0">
                            <div class="widget">
                                <h4 class="widget-title">About Us</h4>
                                <a href="{{ route('home') }}">
                                    <img src="{{ $porto }}/images/logo-footer.png" alt="Logo" class="logo-footer">
                                </a>
                                <p class="m-b-4">Fashion Store brings your Laravel product catalog into the Porto ecommerce design.</p>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-6 pb-4 pb-sm-0">
                            <div class="widget mb-2">
                                <h4 class="widget-title mb-1 pb-1">Contact Info</h4>
                                <ul class="contact-info m-b-4">
                                    <li><span class="contact-info-label">Address:</span>123 Street Name, City</li>
                                    <li><span class="contact-info-label">Phone:</span><a href="tel:+1234567890">(123) 456-7890</a></li>
                                    <li><span class="contact-info-label">Email:</span> <a href="mailto:support@example.com">support@example.com</a></li>
                                    <li><span class="contact-info-label">Working Days/Hours:</span> Mon - Sun / 9:00 AM - 8:00 PM</li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-6 pb-2 pb-sm-0">
                            <div class="widget">
                                <h4 class="widget-title pb-1">Customer Service</h4>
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

                        <div class="col-lg-3 col-sm-6 pb-0">
                            <div class="widget mb-1 mb-sm-3">
                                <h4 class="widget-title">Popular Tags</h4>
                                <div class="tagcloud">
                                    @foreach ($brands->take(10) as $brand)
                                        <a href="{{ route('brand.products', $brand->slug) }}">{{ $brand->name }}</a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container">
                <div class="footer-bottom d-sm-flex align-items-center">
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
                <ul class="mobile-menu menu-with-icon">
                    <li><a href="{{ route('home') }}"><i class="icon-home"></i>Home</a></li>
                    @foreach ($categories as $category)
                        <li>
                            <a href="#" class="sf-with-ul"><i class="sicon-badge"></i>{{ $category->name }}</a>
                            <ul>
                                @foreach ($category->subcategories as $subcategory)
                                    <li><a href="{{ route('subcategory.products', $subcategory->slug) }}">{{ $subcategory->name }}</a></li>
                                @endforeach
                            </ul>
                        </li>
                    @endforeach
                    <li><a href="{{ route('cart.index') }}"><i class="icon-shopping-cart"></i>Cart</a></li>
                    @auth
                        <li><a href="{{ route('user.profile') }}"><i class="icon-user-2"></i>Account</a></li>
                    @else
                        <li><a href="{{ route('login') }}"><i class="icon-user-2"></i>Login</a></li>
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
            <a href="#catalog-products"><i class="icon-bars"></i>Categories</a>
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
    <script src="{{ $porto }}/js/plugins.min.js"></script>
    <script src="{{ $porto }}/js/bootstrap.bundle.min.js"></script>
    <script src="{{ $porto }}/js/jquery.appear.min.js"></script>
    <script src="{{ $porto }}/js/jquery.plugin.min.js"></script>
    <script src="{{ $porto }}/js/jquery.countdown.min.js"></script>
    <script src="{{ $porto }}/js/main.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
