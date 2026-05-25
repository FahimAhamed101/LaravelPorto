@php
    $porto = asset('porto_ecommerce/assets');
    $navCart = session()->get('cart', []);
    $navCartCount = collect($navCart)->sum(fn ($item) => (int) ($item['qty'] ?? 1));
    $navCartTotal = session()->get('cartItemsTotal', collect($navCart)->sum(fn ($item) => $item['price'] * $item['qty']));
    $navDiscountedCartTotal = session()->has('applied_coupon')
        ? $navCartTotal - ($navCartTotal * session()->get('applied_coupon')->discount / 100)
        : $navCartTotal;
    $navWishlistCount = auth()->check() ? auth()->user()->wishlistProducts()->count() : 0;
@endphp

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
                                <li><a href="{{ route('wishlist.index') }}">My Wishlist</a></li>
                                <li>
                                    <a href="#" onclick="event.preventDefault(); document.getElementById('portoLogoutTop').submit();">Log Out</a>
                                    <form id="portoLogoutTop" action="{{ route('user.logout') }}" method="post" class="d-none">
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
                    <a href="#" class="social-icon social-facebook icon-facebook" title="Facebook"></a>
                    <a href="#" class="social-icon social-twitter icon-twitter" title="Twitter"></a>
                    <a href="#" class="social-icon social-instagram icon-instagram" title="Instagram"></a>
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
                    <span class="cart-count badge-circle">{{ $navWishlistCount }}</span>
                </a>

                <div class="dropdown cart-dropdown">
                    <a href="#" title="Cart" class="dropdown-toggle dropdown-arrow cart-toggle" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-display="static">
                        <i class="minicart-icon"></i>
                        <span class="cart-count badge-circle">{{ $navCartCount }}</span>
                    </a>

                    <div class="cart-overlay"></div>

                    <div class="dropdown-menu mobile-cart">
                        <a href="#" title="Close" class="btn-close">&times;</a>
                        <div class="dropdownmenu-wrapper custom-scrollbar">
                            <div class="dropdown-cart-header">Shopping Cart</div>

                            <div class="dropdown-cart-products">
                                @forelse ($navCart as $item)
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
                                <span class="cart-total-price float-right">${{ number_format($navDiscountedCartTotal, 2) }}</span>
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
                    <li class="{{ request()->routeIs('home') ? 'active' : '' }}"><a href="{{ route('home') }}">Home</a></li>
                    <li>
                        <a href="{{ route('home') }}#catalog-products">Categories</a>
                        @if ($categories->count())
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
                        @endif
                    </li>
                    <li><a href="{{ route('home') }}#catalog-products">Products</a></li>
                    <li class="{{ request()->routeIs('cart.index') ? 'active' : '' }}"><a href="{{ route('cart.index') }}">Shopping Cart</a></li>
                    @auth
                        <li class="{{ request()->routeIs('user.*') ? 'active' : '' }}"><a href="{{ route('user.profile') }}">My Account</a></li>
                    @else
                        <li class="{{ request()->routeIs('login') || request()->routeIs('user.register') ? 'active' : '' }}"><a href="{{ route('login') }}">My Account</a></li>
                    @endauth
                    <li><a href="{{ route('home') }}">Special Offer!</a></li>
                </ul>
            </nav>
        </div>
    </div>
</header>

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
                    <li><a href="{{ route('wishlist.index') }}">Wishlist</a></li>
                    <li><a href="{{ route('user.profile') }}">My Account</a></li>
                    <li><a href="{{ route('user.orders') }}">Orders</a></li>
                    <li>
                        <a href="#" onclick="event.preventDefault(); document.getElementById('portoLogoutMobile').submit();">Log Out</a>
                        <form id="portoLogoutMobile" action="{{ route('user.logout') }}" method="post" class="d-none">
                            @csrf
                        </form>
                    </li>
                @else
                    <li><a href="{{ route('login') }}">Log In</a></li>
                    <li><a href="{{ route('user.register') }}">Register</a></li>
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
        <a href="{{ route('home') }}#catalog-products"><i class="icon-bars"></i>Categories</a>
    </div>
    <div class="sticky-info">
        <a href="{{ auth()->check() ? route('wishlist.index') : route('login') }}">
            <i class="icon-wishlist-2 position-relative">
                <span class="cart-count badge-circle">{{ $navWishlistCount }}</span>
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
                <span class="cart-count badge-circle">{{ $navCartCount }}</span>
            </i>Cart
        </a>
    </div>
</div>
