@php
    $porto = asset('porto_ecommerce/assets');
    $cart = $cart ?? [];
    $cartCount = collect($cart)->sum(fn ($item) => (int) ($item['qty'] ?? 1));
    $wishlistCount = auth()->check() ? auth()->user()->wishlistProducts()->count() : 0;
    $cartTotal = session()->get('cartItemsTotal', collect($cart)->sum(fn ($item) => $item['price'] * $item['qty']));
    $appliedCoupon = session()->get('applied_coupon');
    $discountAmount = $appliedCoupon ? $cartTotal * $appliedCoupon->discount / 100 : 0;
    $discountedCartTotal = max(0, $cartTotal - $discountAmount);
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Your Cart - Fashion Store</title>
    <meta name="description" content="Fashion Store shopping cart">
    <link rel="icon" type="image/x-icon" href="{{ $porto }}/images/icons/favicon.png">
    <link rel="stylesheet" href="{{ $porto }}/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ $porto }}/css/style.min.css">
    <link rel="stylesheet" type="text/css" href="{{ $porto }}/vendor/fontawesome-free/css/all.min.css">
    <style>
        .cart-table .product-image img,
        .cart-dropdown .product-image img {
            object-fit: contain;
            background: #f7f7f7;
        }

        .cart-product-meta {
            display: flex;
            flex-wrap: wrap;
            gap: .6rem;
            margin-top: .6rem;
            font-size: 1.2rem;
            color: #777;
        }

        .cart-color-swatch {
            display: inline-block;
            width: 1.4rem;
            height: 1.4rem;
            border: 1px solid #ccc;
            vertical-align: middle;
            margin-right: .3rem;
        }

        .cart-qty-form {
            display: flex;
            align-items: center;
            gap: .6rem;
        }

        .cart-qty-form .form-control {
            max-width: 8rem;
        }

        .cart-remove-form {
            display: inline;
        }

        .cart-remove-form .btn-remove {
            border: 0;
            background: transparent;
            cursor: pointer;
        }

        .empty-cart-panel {
            padding: 5rem 2rem;
            text-align: center;
            background: #f8f8f8;
        }

        .coupon-remove-link {
            display: inline-block;
            margin-top: .6rem;
            font-size: 1.2rem;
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
                                                $productId = (int) explode('-', $key, 2)[0];
                                                $cartProduct = $cartProducts->get($productId);
                                                $productUrl = $cartProduct ? route('products.show', $cartProduct->slug) : route('cart.index');
                                                $imagePath = $item['image'] ?? null;
                                                $imageUrl = $imagePath && file_exists(public_path(ltrim($imagePath, '/')))
                                                    ? asset($imagePath)
                                                    : $porto.'/images/products/product-1.jpg';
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
                            <li><a href="{{ route('home') }}#catalog-products">Products</a></li>
                            <li class="active"><a href="{{ route('cart.index') }}">Shopping Cart</a></li>
                            <li><a href="{{ route('home') }}">Special Offer!</a></li>
                        </ul>
                    </nav>
                </div>
            </div>
        </header>

        <main class="main">
            <div class="container">
                <ul class="checkout-progress-bar d-flex justify-content-center flex-wrap">
                    <li class="active">
                        <a href="{{ route('cart.index') }}">Shopping Cart</a>
                    </li>
                    <li>
                        @auth
                            <a href="{{ route('checkout.index') }}">Checkout</a>
                        @else
                            <a href="{{ route('login') }}">Checkout</a>
                        @endauth
                    </li>
                    <li class="disabled">
                        <a href="#">Order Complete</a>
                    </li>
                </ul>

                @if (empty($cart))
                    <div class="empty-cart-panel">
                        <h2>Your cart is empty.</h2>
                        <p class="mb-3">Add products to your cart and they will appear here.</p>
                        <a href="{{ route('home') }}" class="btn btn-dark">Back to Shop</a>
                    </div>
                @else
                    <div class="row">
                        <div class="col-lg-8">
                            <div class="cart-table-container">
                                <table class="table table-cart">
                                    <thead>
                                        <tr>
                                            <th class="thumbnail-col"></th>
                                            <th class="product-col">Product</th>
                                            <th class="price-col">Price</th>
                                            <th class="qty-col">Quantity</th>
                                            <th class="text-right">Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($cart as $key => $item)
                                            @php
                                                $productId = (int) explode('-', $key, 2)[0];
                                                $cartProduct = $cartProducts->get($productId);
                                                $productUrl = $cartProduct ? route('products.show', $cartProduct->slug) : route('cart.index');
                                                $maxQty = $item['maxQty'] ?? optional($cartProduct)->qty ?? $item['qty'];
                                                $imagePath = $item['image'] ?? null;
                                                $imageUrl = $imagePath && file_exists(public_path(ltrim($imagePath, '/')))
                                                    ? asset($imagePath)
                                                    : $porto.'/images/products/product-1.jpg';
                                            @endphp

                                            <tr class="product-row">
                                                <td>
                                                    <figure class="product-image-container">
                                                        <a href="{{ $productUrl }}" class="product-image">
                                                            <img src="{{ $imageUrl }}" alt="{{ $item['name'] }}">
                                                        </a>

                                                        <form action="{{ route('cart.remove') }}" method="post" class="cart-remove-form">
                                                            @csrf
                                                            <input type="hidden" name="product_id" value="{{ $productId }}">
                                                            <input type="hidden" name="color" value="{{ $item['color'] }}">
                                                            <input type="hidden" name="size" value="{{ $item['size'] }}">
                                                            <button type="submit" class="btn-remove icon-cancel" title="Remove Product"></button>
                                                        </form>
                                                    </figure>
                                                </td>
                                                <td class="product-col">
                                                    <h5 class="product-title">
                                                        <a href="{{ $productUrl }}">{{ $item['name'] }}</a>
                                                    </h5>
                                                    <div class="cart-product-meta">
                                                        <span>Size: <strong>{{ $item['size'] }}</strong></span>
                                                        <span>
                                                            Color:
                                                            <span class="cart-color-swatch" style="background-color: {{ $item['color'] }}"></span>
                                                            <strong>{{ $item['color'] }}</strong>
                                                        </span>
                                                    </div>
                                                </td>
                                                <td>${{ number_format($item['price'], 2) }}</td>
                                                <td>
                                                    <form action="{{ route('cart.update') }}" method="post" class="cart-qty-form">
                                                        @csrf
                                                        <input type="hidden" name="product_id" value="{{ $productId }}">
                                                        <input type="hidden" name="color" value="{{ $item['color'] }}">
                                                        <input type="hidden" name="size" value="{{ $item['size'] }}">
                                                        <div class="product-single-qty">
                                                            <input class="horizontal-quantity form-control" type="number" name="qty" min="1" max="{{ $maxQty }}" value="{{ $item['qty'] }}">
                                                        </div>
                                                        <button type="submit" class="btn btn-sm btn-shop">Update</button>
                                                    </form>
                                                </td>
                                                <td class="text-right">
                                                    <span class="subtotal-price">${{ number_format($item['price'] * $item['qty'], 2) }}</span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>

                                    <tfoot>
                                        <tr>
                                            <td colspan="5" class="clearfix">
                                                <div class="float-left">
                                                    <div class="cart-discount">
                                                        @auth
                                                            <form action="{{ route('apply.coupon') }}" method="post">
                                                                @csrf
                                                                <div class="input-group">
                                                                    <input type="text" name="name" class="form-control form-control-sm" placeholder="Coupon Code" value="{{ old('name') }}" required>
                                                                    <div class="input-group-append">
                                                                        <button class="btn btn-sm" type="submit">Apply Coupon</button>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                            @if ($appliedCoupon)
                                                                <a href="{{ route('remove.coupon') }}" class="coupon-remove-link">Remove {{ $appliedCoupon->name }}</a>
                                                            @endif
                                                        @else
                                                            <a href="{{ route('login') }}" class="btn btn-sm">Log in to apply coupon</a>
                                                        @endauth
                                                    </div>
                                                </div>

                                                <div class="float-right">
                                                    <form action="{{ route('cart.clear') }}" method="post">
                                                        @csrf
                                                        <button type="submit" class="btn btn-shop btn-update-cart">Clear Cart</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="cart-summary">
                                <h3>CART TOTALS</h3>

                                <table class="table table-totals">
                                    <tbody>
                                        <tr>
                                            <td>Subtotal</td>
                                            <td>${{ number_format($cartTotal, 2) }}</td>
                                        </tr>

                                        @if ($appliedCoupon)
                                            <tr>
                                                <td>Coupon ({{ $appliedCoupon->discount }}%)</td>
                                                <td>- ${{ number_format($discountAmount, 2) }}</td>
                                            </tr>
                                        @endif

                                        <tr>
                                            <td colspan="2" class="text-left">
                                                <h4>Shipping</h4>

                                                <div class="form-group form-group-custom-control">
                                                    <div class="custom-control custom-radio">
                                                        <input type="radio" class="custom-control-input" name="shipping_method" checked>
                                                        <label class="custom-control-label">Local pickup</label>
                                                    </div>
                                                </div>

                                                <div class="form-group form-group-custom-control mb-0">
                                                    <div class="custom-control custom-radio mb-0">
                                                        <input type="radio" name="shipping_method" class="custom-control-input">
                                                        <label class="custom-control-label">Flat rate</label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>

                                    <tfoot>
                                        <tr>
                                            <td>Total</td>
                                            <td>${{ number_format($discountedCartTotal, 2) }}</td>
                                        </tr>
                                    </tfoot>
                                </table>

                                <div class="checkout-methods">
                                    @auth
                                        <a href="{{ route('checkout.index') }}" class="btn btn-block btn-dark">
                                            Proceed to Checkout <i class="fa fa-arrow-right"></i>
                                        </a>
                                    @else
                                        <a href="{{ route('login') }}" class="btn btn-block btn-dark">
                                            Log in to Checkout <i class="fa fa-arrow-right"></i>
                                        </a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <div class="mb-6"></div>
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
