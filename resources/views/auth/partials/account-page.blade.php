@php
    $porto = asset('porto_ecommerce/assets');
    $cart = session()->get('cart', []);
    $cartCount = collect($cart)->sum(fn ($item) => (int) ($item['qty'] ?? 1));
    $cartTotal = session()->get('cartItemsTotal', 0);
    $discountedCartTotal = session()->has('applied_coupon')
        ? $cartTotal - ($cartTotal * session()->get('applied_coupon')->discount / 100)
        : $cartTotal;
    $oldForm = old('form_type');
    $authMode = $authMode ?? 'login';
    $showLoginForm = $authMode === 'login';
    $showRegisterForm = $authMode === 'register';
    $authColumnClass = 'col-md-7 col-lg-6 mx-auto';
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{{ $pageTitle }} - Fashion Store</title>
    <meta name="description" content="Fashion Store customer account">
    <link rel="icon" type="image/x-icon" href="{{ $porto }}/images/icons/favicon.png">

    <script>
        WebFontConfig = {
            google: { families: [ 'Open+Sans:300,400,600,700,800', 'Poppins:300,400,500,600,700', 'Shadows+Into+Light:400' ] }
        };
        (function (d) {
            var wf = d.createElement('script'), s = d.scripts[0];
            wf.src = '{{ $porto }}/js/webfont.js';
            wf.async = true;
            s.parentNode.insertBefore(wf, s);
        })(document);
    </script>

    <link rel="stylesheet" href="{{ $porto }}/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ $porto }}/css/style.min.css">
    <link rel="stylesheet" type="text/css" href="{{ $porto }}/vendor/fontawesome-free/css/all.min.css">
    <style>
        .auth-page .login-container {
            padding-top: 4.5rem;
            padding-bottom: 5rem;
        }

        .auth-page .form-input.is-invalid {
            border-color: #dc3545;
        }

        .auth-page .invalid-feedback {
            display: block;
            margin-top: -1.2rem;
            margin-bottom: 1.4rem;
            font-size: 1.2rem;
        }

        .auth-page .account-panel {
            min-height: 100%;
        }

        .auth-page .auth-helper {
            color: #777;
            font-size: 1.3rem;
            line-height: 1.6;
            margin-bottom: 2.4rem;
        }

        .auth-page .auth-switch {
            color: #777;
            font-size: 1.3rem;
            margin-top: 1.6rem;
            text-align: center;
        }

        .auth-page .auth-switch a {
            color: #222529;
            font-weight: 600;
            text-decoration: underline;
        }
    </style>
</head>

<body class="auth-page">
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
                                    <li><a href="{{ route('login') }}">My Account</a></li>
                                    <li><a href="{{ route('home') }}">Shop</a></li>
                                    <li><a href="{{ route('cart.index') }}">Cart</a></li>
                                    <li><a href="{{ route('login') }}">Log In</a></li>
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

                        <a href="{{ route('login') }}" class="header-icon" title="login"><i class="icon-user-2"></i></a>
                        <a href="{{ route('login') }}" class="header-icon" title="wishlist"><i class="icon-wishlist-2"></i></a>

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
                                        @forelse ($cart as $item)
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
                                        <a href="{{ route('login') }}" class="btn btn-dark btn-block">Checkout</a>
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
                            <li><a href="{{ route('home') }}#catalog-products">Products</a></li>
                            <li><a href="{{ route('cart.index') }}">Shopping Cart</a></li>
                            <li class="active"><a href="{{ route('login') }}">My Account</a></li>
                            <li><a href="{{ route('home') }}">Special Offer!</a></li>
                        </ul>
                    </nav>
                </div>
            </div>
        </header>

        <main class="main">
            <div class="page-header">
                <div class="container d-flex flex-column align-items-center">
                    <nav aria-label="breadcrumb" class="breadcrumb-nav">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Shop</a></li>
                            <li class="breadcrumb-item active" aria-current="page">My Account</li>
                        </ol>
                    </nav>

                    <h1>My Account</h1>
                </div>
            </div>

            <div class="container login-container">
                <div class="row">
                    <div class="col-lg-10 mx-auto">
                        <div class="row">
                            @if ($showLoginForm)
                            <div class="{{ $authColumnClass }}">
                                <div class="account-panel">
                                    <div class="heading mb-1">
                                        <h2 class="title">Login</h2>
                                    </div>
                                    <p class="auth-helper">Access your profile, wishlist, orders and checkout faster.</p>

                                    <form action="{{ route('user.auth') }}" method="post" novalidate>
                                        @csrf
                                        <input type="hidden" name="form_type" value="login">

                                        <label for="login-email">
                                            Email address
                                            <span class="required">*</span>
                                        </label>
                                        <input
                                            type="email"
                                            class="form-input form-wide {{ $errors->login->has('email') ? 'is-invalid' : '' }}"
                                            id="login-email"
                                            name="email"
                                            value="{{ $oldForm === 'login' ? old('email') : '' }}"
                                            required
                                        >
                                        @if ($errors->login->has('email'))
                                            <span class="invalid-feedback">{{ $errors->login->first('email') }}</span>
                                        @endif

                                        <label for="login-password">
                                            Password
                                            <span class="required">*</span>
                                        </label>
                                        <input
                                            type="password"
                                            class="form-input form-wide {{ $errors->login->has('password') ? 'is-invalid' : '' }}"
                                            id="login-password"
                                            name="password"
                                            required
                                        >
                                        @if ($errors->login->has('password'))
                                            <span class="invalid-feedback">{{ $errors->login->first('password') }}</span>
                                        @endif

                                        <div class="form-footer">
                                            <div class="custom-control custom-checkbox mb-0">
                                                <input type="checkbox" class="custom-control-input" id="remember-me" name="remember">
                                                <label class="custom-control-label mb-0" for="remember-me">Remember me</label>
                                            </div>
                                        </div>

                                        <button type="submit" class="btn btn-dark btn-md w-100">
                                            Login
                                        </button>

                                        <p class="auth-switch">
                                            Don't have an account?
                                            <a href="{{ route('user.register') }}">Register now</a>
                                        </p>
                                    </form>
                                </div>
                            </div>
                            @endif

                            @if ($showRegisterForm)
                            <div class="{{ $authColumnClass }}">
                                <div class="account-panel">
                                    <div class="heading mb-1">
                                        <h2 class="title">Register</h2>
                                    </div>
                                    <p class="auth-helper">Create an account to save your cart and track your orders.</p>

                                    <form action="{{ route('user.store') }}" method="post" novalidate>
                                        @csrf
                                        <input type="hidden" name="form_type" value="register">

                                        <label for="register-name">
                                            Name
                                            <span class="required">*</span>
                                        </label>
                                        <input
                                            type="text"
                                            class="form-input form-wide {{ $errors->register->has('name') ? 'is-invalid' : '' }}"
                                            id="register-name"
                                            name="name"
                                            value="{{ $oldForm === 'register' ? old('name') : '' }}"
                                            required
                                        >
                                        @if ($errors->register->has('name'))
                                            <span class="invalid-feedback">{{ $errors->register->first('name') }}</span>
                                        @endif

                                        <label for="register-email">
                                            Email address
                                            <span class="required">*</span>
                                        </label>
                                        <input
                                            type="email"
                                            class="form-input form-wide {{ $errors->register->has('email') ? 'is-invalid' : '' }}"
                                            id="register-email"
                                            name="email"
                                            value="{{ $oldForm === 'register' ? old('email') : '' }}"
                                            required
                                        >
                                        @if ($errors->register->has('email'))
                                            <span class="invalid-feedback">{{ $errors->register->first('email') }}</span>
                                        @endif

                                        <label for="register-password">
                                            Password
                                            <span class="required">*</span>
                                        </label>
                                        <input
                                            type="password"
                                            class="form-input form-wide {{ $errors->register->has('password') ? 'is-invalid' : '' }}"
                                            id="register-password"
                                            name="password"
                                            required
                                        >
                                        @if ($errors->register->has('password'))
                                            <span class="invalid-feedback">{{ $errors->register->first('password') }}</span>
                                        @endif

                                        <div class="form-footer mb-2">
                                            <button type="submit" class="btn btn-dark btn-md w-100 mr-0">
                                                Register
                                            </button>
                                        </div>

                                        <p class="auth-switch">
                                            Already have an account?
                                            <a href="{{ route('login') }}">Login</a>
                                        </p>
                                    </form>
                                </div>
                            </div>
                            @endif
                        </div>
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
                                    <li><a href="{{ route('login') }}">My Account</a></li>
                                    <li><a href="{{ route('home') }}">Advanced Search</a></li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-6">
                            <div class="widget">
                                <h4 class="widget-title">Popular Tags</h4>
                                <div class="tagcloud">
                                    <a href="{{ route('home') }}">Fashion</a>
                                    <a href="{{ route('home') }}">Electronics</a>
                                    <a href="{{ route('home') }}">Clothes</a>
                                    <a href="{{ route('home') }}">Shoes</a>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-3 col-sm-6">
                            <div class="widget widget-newsletter">
                                <h4 class="widget-title">Subscribe newsletter</h4>
                                <p>Get the latest information on events, sales and offers.</p>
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
                    <li><a href="{{ route('home') }}#catalog-products">Products</a></li>
                    <li><a href="{{ route('cart.index') }}">Cart</a></li>
                    <li><a href="{{ route('login') }}">Log In</a></li>
                    <li><a href="{{ route('user.register') }}">Register</a></li>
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
            <a href="{{ route('home') }}#catalog-products"><i class="icon-bars"></i>Products</a>
        </div>
        <div class="sticky-info">
            <a href="{{ route('login') }}"><i class="icon-wishlist-2"></i>Wishlist</a>
        </div>
        <div class="sticky-info">
            <a href="{{ route('login') }}"><i class="icon-user-2"></i>Account</a>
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
    @if ($errors->login->any() || $errors->register->any())
        <script>
            Swal.fire({ position: 'top-end', icon: 'error', title: 'Please check the highlighted fields.', showConfirmButton: false, timer: 2500 });
        </script>
    @endif
</body>
</html>
