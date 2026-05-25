@php
    $porto = asset('porto_ecommerce/assets');
@endphp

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
                                <li><a href="{{ route('wishlist.index') }}">My Wishlist</a></li>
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
                            <a href="{{ route('home') }}">Fashion</a>
                            <a href="{{ route('home') }}">Electronics</a>
                            <a href="{{ route('home') }}">Clothes</a>
                            <a href="{{ route('home') }}">Shoes</a>
                            <a href="{{ route('home') }}">Sports</a>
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
