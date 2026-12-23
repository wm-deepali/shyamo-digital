<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title', $general->site_name ?: 'Shyamo Digital')</title>
  <!-- ================= Google Fonts ================= -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="" />
  <link
    href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&amp;display=swap"
    rel="stylesheet" />

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/glightbox/3.3.0/css/glightbox.min.css" />

  <!-- ================= Vendor CSS ================= -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" />
  <!-- ================= Project CSS ================= -->
  <link rel="stylesheet" href="{{ asset('assets/font/font.css')}}" />
  <link rel="stylesheet" href="{{ asset('assets/css/style.css')}}" />
  <link rel="stylesheet" href="{{ asset('assets/sass/header/header.css')}}" />
  <link rel="stylesheet" href="{{ asset('assets/sass/footer/footer.css')}}" />
  <!-- ================= Animation / Popup CSS ================= -->
  <link rel="stylesheet" href="{{ asset('assets/css/animate.css')}}" />
  <link rel="stylesheet" href="{{ asset('assets/css/fancybox.css')}}" />

  @include('layouts.tracking-head')
  @stack('styles')

</head>

<body>

  @php
    $authUser = auth('customer')->user();
    $wishCount = \App\Models\Wishlist::where($authUser ? 'customer_id' : 'session_id', $authUser->id ?? session()->getId())->count();
    $dash = fn($tab) => $authUser ? route('user.dashboard.index') . '#tab-' . $tab : 'javascript:void(0)';
  @endphp

  @include('layouts.tracking-body-top')
  @if(!empty($seo?->body_scripts))
    {!! $seo->body_scripts !!}
  @endif

  <div class="toaster" id="toaster"></div>


  <header>
    <!-- ================= TOP BAR ================= -->
    <div class="top_header">
      <div class="container-fluid">
        <div class="top-inner">
          <ul class="top-links">
            <li><a href="{{ $dash(2) }}" @guest('customer') data-model=".login-pop" @endguest>Order Tracking</a></li>
            <li><a href="{{ route('about') }}">About Us</a></li>
            <li><a href="{{ route('faqs') }}">FAQ</a></li>
            <li><a href="{{ route('contact') }}">Contact</a></li>
          </ul>
          <div class="swiper announcement-swiper">
            <div class="swiper-wrapper">
              <div class="swiper-slide">
                <p>Free Shipping on Orders Above ₹499</p>
              </div>
              <div class="swiper-slide">
                <p>Easy Returns &amp; Secure Payments</p>
              </div>
              <div class="swiper-slide">
                <p>Exclusive Deals on Mobile Accessories</p>
              </div>
            </div>
          </div>
          <div class="top-right">
            <ul class="top-social">
              <li>
                <a href="javascript:void(0)" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
              </li>
              <li>
                <a href="javascript:void(0)" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
              </li>
              <li>
                <a href="javascript:void(0)" aria-label="X"><i class="fa-brands fa-x-twitter"></i></a>
              </li>
              <li>
                <a href="javascript:void(0)" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
              </li>
            </ul>
            <button type="button" class="bar-close" aria-label="Close">
              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.5"
                stroke-linecap="round">
                <path d="M5 5l14 14M19 5L5 19" />
              </svg>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- ================= MAIN HEADER ================= -->
    <div class="header-main">
      <div class="container-fluid">
        <div class="header-wrapper">
          <div class="colA">
            <div class="brand-main">
              <a href="{{ route('home') }}" class="logo"><img src="{{ asset('assets/images/logo2.png') }}" alt="Goolie"
                  title="Goolie" /></a>
            </div>
            <span class="sd-logo"><img src="{{ asset('assets/images/logo.png') }}" alt="Shyamo Digital" /></span>
          </div>

          <div class="colB">
            <form class="search-form formField" action="javascript:void(0)" autocomplete="off">
              <svg class="s-ico" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor"
                stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="7.5" />
                <path d="M16.5 16.5L21 21" />
              </svg>
              <input type="text" class="searchInput" placeholder="Search chargers, earbuds, covers & more..."
                autocomplete="off" />
              <button type="submit" class="search-submit" aria-label="Search">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8"
                  stroke-linecap="round" stroke-linejoin="round">
                  <circle cx="11" cy="11" r="7.5" />
                  <path d="M16.5 16.5L21 21" />
                </svg>
              </button>
              <div class="search-results">
                <ul class="res-list">
                  <li data-name="fast charger 20w type c adapter chargers goolie iphone 15 samsung">
                    <a href="product-detail.html">
                      <img src="{{ asset('assets/images/home/cat1.jpg') }}" alt="" />
                      <span class="res-info"><strong>20W Fast Charger</strong><small>Chargers &amp;
                          Adapters</small></span>
                      <span class="res-price">₹499</span>
                    </a>
                  </li>
                  <li data-name="wireless earbuds bluetooth tws goolie">
                    <a href="product-detail.html">
                      <img src="{{ asset('assets/images/home/cat2.jpg') }}" alt="" />
                      <span class="res-info"><strong>Wireless Earbuds</strong><small>Earbuds</small></span>
                      <span class="res-price">₹999</span>
                    </a>
                  </li>
                  <li data-name="transparent back cover case iphone 15 iphone 14 covers">
                    <a href="product-detail.html">
                      <img src="{{ asset('assets/images/home/cat4.jpg') }}" alt="" />
                      <span class="res-info"><strong>Transparent Back Cover</strong><small>Mobile Covers</small></span>
                      <span class="res-price">₹299</span>
                    </a>
                  </li>
                  <li data-name="usb c braided cable charging cables fast charging goolie">
                    <a href="product-detail.html">
                      <img src="{{ asset('assets/images/home/cat6.jpg') }}" alt="" />
                      <span class="res-info"><strong>USB-C Braided Cable</strong><small>Charging Cables</small></span>
                      <span class="res-price">₹249</span>
                    </a>
                  </li>
                </ul>
                <p class="res-empty">
                  No products found. Try another keyword or phone model.
                </p>
                <div class="res-all">
                  <a href="all-product-listing.html">View all results</a>
                </div>
              </div>
            </form>
          </div>

          <div class="colC">
            <button type="button" class="action-link search-toggle" aria-label="Search">
              <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.4"
                stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="7.5" />
                <path d="M16.5 16.5L21 21" />
              </svg>
            </button>

            <!-- ACCOUNT -->
            <div class="account-wrap">
              <a href="{{ $dash(1) }}" @guest('customer') data-model=".login-pop" @endguest
                class="action-link account-btn" aria-label="Account" aria-haspopup="true">
                <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.4"
                  stroke-linecap="round" stroke-linejoin="round">
                  <circle cx="12" cy="8" r="4.2" />
                  <path d="M4 21c0-4.4 3.6-7.5 8-7.5s8 3.1 8 7.5" />
                </svg>
                <span class="act-label">Account</span>
              </a>

              <div class="account-menu">
                <div class="am-head">
                  <span class="am-avatar"><i class="fa-regular fa-user" aria-hidden="true"></i></span>
                  <div class="am-text">
                    <h3 class="am-title">{{ $authUser->name ?? 'My Account' }}</h3>
                    <p>{{ $authUser->email ?? 'Orders, wishlist & profile' }}</p>
                  </div>
                </div>

                <ul class="am-list">
                  @foreach ([[1, 'fa-solid fa-table-cells-large', 'Dashboard'], [3, 'fa-solid fa-box-open', 'My Orders'], [4, 'fa-regular fa-heart', 'My Wishlist'], [5, 'fa-solid fa-location-dot', 'Saved Addresses']] as [$tab, $icon, $label])
                    <li><a href="{{ $dash($tab) }}" @guest('customer') data-model=".login-pop" @endguest><i
                          class="{{ $icon }}" aria-hidden="true"></i><span>{{ $label }}</span></a></li>
                  @endforeach
                  <li><a href="{{ route('cart') }}"><i class="fa-solid fa-bag-shopping" aria-hidden="true"></i><span>My
                        Cart</span></a></li>
                  <li><a href="returns-exchange.html"><i class="fa-solid fa-rotate-left"
                        aria-hidden="true"></i><span>Returns &amp; Exchange</span></a></li>
                  <li><a href="{{ route('faqs') }}"><i class="fa-regular fa-circle-question"
                        aria-hidden="true"></i><span>Help &amp; FAQs</span></a></li>
                </ul>

                <div class="am-foot">
                  @auth('customer')
                    <a href="javascript:void(0)" class="am-logout"
                      onclick="document.getElementById('logoutForm').submit()">
                      <i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i> Logout
                    </a>
                    <form id="logoutForm" action="{{ route('user.logout') }}" method="POST" hidden>@csrf</form>
                  @else
                    <button type="button" class="am-login" data-model=".login-pop">
                      <i class="fa-regular fa-user" aria-hidden="true"></i> Login / Register
                    </button>
                  @endauth
                </div>
              </div>
            </div>

            <!-- WISHLIST -->
            <a href="{{ $dash(3) }}" @guest('customer') data-model=".login-pop" @endguest class="action-link hide-mob"
              aria-label="Wishlist">
              <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.4"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 20.5s-8-4.9-8-11A4.6 4.6 0 0112 6.8a4.6 4.6 0 018 2.7c0 6.1-8 11-8 11z" />
              </svg>
              <span class="act-label">Wishlist</span>
              <span class="count js-wish-count">{{ $wishCount }}</span>
            </a>

            <!-- CART -->
            <button type="button" data-model=".cart-pop" class="action-link" aria-label="Cart">
              <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.4"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M5 8h14l-1 12.5H6L5 8z" />
                <path d="M8.5 8V6.5a3.5 3.5 0 017 0V8" />
              </svg>
              <span class="act-label">Cart</span>
              <span class="count js-cart-count">{{ $cartCount }}</span>
            </button>

            <!-- MOBILE MENU TOGGLE -->
            <button type="button" class="action-link menu-toggle" aria-label="Menu" data-model=".ham-pop">
              <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.6"
                stroke-linecap="round">
                <path d="M4 7h16M4 12h16M4 17h16" />
              </svg>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- ================= NAV ROW (UPDATED) ================= -->
    <nav class="nav-row">
      <div class="container-fluid">
        <ul class="menu-list">
          <li class="active"><a href="{{ route('home') }}">Home</a></li>

          <!-- SHOP ALL: mega menu with only 2 options -->
          <li class="hasMega shop-menu">
            <a href="all-product-listing.html">
              Shop All
              <svg class="chev" viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor"
                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 9l6 6 6-6" />
              </svg>
            </a>
            <div class="mega-menu">
              <div class="mega-inner">
                <div class="mega-cats">
                  <div class="mega-col">
                    <h4>
                      <a href="category-listing.html">Mobile Accessories</a>
                    </h4>
                    <ul>
                      <li>
                        <a href="category-listing.html">Earbuds (TWS)</a>
                      </li>
                      <li>
                        <a href="category-listing.html">Neckband &amp; Bluetooth</a>
                      </li>
                      <li>
                        <a href="category-listing.html">Wired Earphones</a>
                      </li>
                      <li>
                        <a href="category-listing.html">Mobile Charging Adapters</a>
                      </li>
                      <li>
                        <a href="category-listing.html">Charging &amp; Data Cables</a>
                      </li>
                      <li>
                        <a href="category-listing.html">Bluetooth Speakers</a>
                      </li>
                    </ul>
                  </div>
                  <div class="mega-col">
                    <h4><a href="category-listing.html">LED TV</a></h4>
                  </div>
                </div>
                <a href="all-product-listing.html" class="mega-feature">
                  <img src="{{ asset('assets/images/home/cat1.jpg') }}" alt="Explore All Products" loading="lazy" />
                  <span class="feature-text">
                    <span class="feature-link">
                      Explore All
                      <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 12h16M14 6l6 6-6 6" />
                      </svg>
                    </span>
                  </span>
                </a>
              </div>
            </div>
          </li>

          <!-- MOBILE ACCESSORIES: simple dropdown (no sub-sub category) -->
          <li class="hasDrop">
            <a href="category-listing.html">
              Mobile Accessories
              <svg class="chev" viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor"
                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 9l6 6 6-6" />
              </svg>
            </a>
            <ul class="drop-menu">
              <li><a href="category-listing.html">Earbuds (TWS)</a></li>
              <li>
                <a href="category-listing.html">Neckband &amp; Bluetooth</a>
              </li>
              <li><a href="category-listing.html">Wired Earphones</a></li>
              <li>
                <a href="category-listing.html">Mobile Charging Adapters</a>
              </li>
              <li>
                <a href="category-listing.html">Charging &amp; Data Cables</a>
              </li>
              <li><a href="category-listing.html">Bluetooth Speakers</a></li>
            </ul>
          </li>

          <!-- LED TV: single link -->
          <li><a href="category-listing.html">LED TV</a></li>

          <!-- SHOP BY COLLECTION: mega menu, 4 columns -->
          <li class="hasMega collection-menu">
            <a href="all-product-listing.html">
              Shop by Collection
              <svg class="chev" viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor"
                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 9l6 6 6-6" />
              </svg>
            </a>
            <div class="mega-menu">
              <div class="mega-inner">
                <div class="mega-col">
                  <h4>Shop by Phone Model</h4>
                  <p>Select your Model to get the best accessories</p>
                  <ul>
                    <li>
                      <a href="all-product-listing.html">Apple iPhone</a>
                    </li>
                    <li>
                      <a href="all-product-listing.html">Samsung Galaxy</a>
                    </li>
                    <li><a href="all-product-listing.html">OnePlus</a></li>
                    <li>
                      <a href="all-product-listing.html">Redmi / Xiaomi</a>
                    </li>
                    <li><a href="all-product-listing.html">vivo</a></li>
                    <li><a href="all-product-listing.html">OPPO</a></li>
                    <li><a href="all-product-listing.html">Realme</a></li>
                  </ul>
                </div>
                <div class="mega-col">
                  <h4>Shop by Budget</h4>
                  <p>Browse the products based on your budget</p>
                  <ul>
                    <li><a href="all-product-listing.html">Under ₹299</a></li>
                    <li>
                      <a href="all-product-listing.html">₹300 – ₹499</a>
                    </li>
                    <li>
                      <a href="all-product-listing.html">₹500 – ₹999</a>
                    </li>
                    <li>
                      <a href="all-product-listing.html">₹1,000 – ₹1,999</a>
                    </li>
                    <li>
                      <a href="all-product-listing.html">₹2,000 &amp; Above</a>
                    </li>
                  </ul>
                </div>
                <div class="mega-col">
                  <h4>Featured Accessories</h4>
                  <p>Handpicked picks for audio &amp; charging</p>
                  <ul>
                    <li>
                      <a href="all-product-listing.html">Featured Audio</a>
                    </li>
                    <li>
                      <a href="all-product-listing.html">Featured Charging Accessories</a>
                    </li>
                    <li><a href="all-product-listing.html">Top Picks</a></li>
                    <li>
                      <a href="all-product-listing.html">Value for Money</a>
                    </li>
                  </ul>
                </div>
                <div class="mega-col">
                  <h4>Shop by Usage</h4>
                  <p>Shop by usage; fulfil your requirement fast.</p>
                  <ul>
                    <li>
                      <a href="all-product-listing.html">Everyday Essentials</a>
                    </li>
                    <li>
                      <a href="all-product-listing.html">Travel Essentials</a>
                    </li>
                    <li><a href="all-product-listing.html">Gaming</a></li>
                    <li>
                      <a href="all-product-listing.html">Audio &amp; Music</a>
                    </li>
                    <li>
                      <a href="all-product-listing.html">Fast Charging</a>
                    </li>
                  </ul>
                </div>
              </div>
            </div>
          </li>

          <li><a href="all-product-listing.html">New Arrivals</a></li>
          <li><a href="all-product-listing.html">Best Sellers</a></li>
          <li>
            <a href="all-product-listing.html">Discount &amp; Offers</a>
          </li>
        </ul>
      </div>
    </nav>
  </header>


  <main>
    @yield('content')
  </main>

  <footer>
    <div class="foot-main">
      <div class="container">
        <div class="foot-grid">
          <div class="foot-brand">
            <div class="foot-logos">
              <a href="{{ route('home') }}" class="foot-logo"><img src="{{ asset('assets/images/logo2.png') }}"
                  alt="Goolie" /></a>
              <span class="foot-sep"></span>
              <span class="foot-logo sd"><img src="{{ asset('assets/images/logo.png') }}" alt="Shyamo Digital" /></span>
            </div>
            <p class="foot-about">
              Smart mobile accessories and stylish phone covers designed to
              keep your everyday connected, protected and looking great.
            </p>
            <ul class="foot-social">
              <li>
                <a href="javascript:void(0)" target="_blank" rel="noopener" aria-label="Facebook"><i
                    class="fa-brands fa-facebook-f"></i></a>
              </li>
              <li>
                <a href="javascript:void(0)" target="_blank" rel="noopener" aria-label="Instagram"><i
                    class="fa-brands fa-instagram"></i></a>
              </li>
              <li>
                <a href="javascript:void(0)" target="_blank" rel="noopener" aria-label="X"><i
                    class="fa-brands fa-x-twitter"></i></a>
              </li>
              <li>
                <a href="javascript:void(0)" target="_blank" rel="noopener" aria-label="YouTube"><i
                    class="fa-brands fa-youtube"></i></a>
              </li>
            </ul>
          </div>

          <div class="foot-col">
            <h4>Shop</h4>
            <ul>
              <li><a href="all-product-listing.html">Shop All</a></li>
              <li>
                <a href="all-product-listing.html">Shop by Phone Model</a>
              </li>
              <li><a href="all-product-listing.html">Shop by Budget</a></li>
              <li>
                <a href="all-product-listing.html">Deals &amp; Offers</a>
              </li>
              <li><a href="all-product-listing.html">Shop by Usage</a></li>
            </ul>
          </div>

          <div class="foot-col">
            <h4>Customer Support</h4>
            <ul>
              <li><a href="{{ route('contact') }}">Contact Us</a></li>
              <li><a href="{{ route('faqs') }}">FAQs</a></li>
              <li><a href="{{ $dash(2) }}">Track Your Order</a></li>
              <li><a href="shipping-policy.html">Shipping Policy</a></li>
              <li>
                <a href="refund-cancellation-policy.html">Return &amp; Refund Policy</a>
              </li>
              <li>
                <a href="returns-exchange.html">Returns &amp; Exchange</a>
              </li>
            </ul>
          </div>

          <div class="foot-col">
            <h4>Company</h4>
            <ul>
              <li><a href="{{ route('about') }}">About Goolie</a></li>
              <li><a href="{{ route('about') }}">About Shyamo Digital</a></li>
              <li><a href="{{ route('blogs') }}">Blogs</a></li>
              <li><a href="privacy-policy.html">Privacy Policy</a></li>
              <li>
                <a href="terms-conditions.html">Terms &amp; Conditions</a>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <div class="foot-bottom">
      <div class="container">
        <div class="bottom-top">
          <div class="pay-wrap">
            <span class="pay-label">We Accept</span>
            <ul class="pay-list">
              <li><i class="fa-brands fa-cc-visa"></i></li>
              <li><i class="fa-brands fa-cc-mastercard"></i></li>
              <li>UPI</li>
              <li>Net Banking</li>
              <li>COD</li>
            </ul>
          </div>

          <ul class="foot-contact">
            <li>
              <i class="fa-solid fa-phone"></i><a href="tel:+910000000000">+91 00000 00000</a>
            </li>
            <li>
              <i class="fa-regular fa-envelope"></i><a href="mailto:care@goolie.com">care@goolie.com</a>
            </li>
          </ul>
        </div>

        <div class="bottom-inner">
          <p class="copyright">&copy; 2026 Goolie. All Rights Reserved.</p>
          <p class="credit">
            Design &amp; Developed by
            <a href="javascript:void(0)" target="_blank" rel="noopener">Web Mingo</a>.
          </p>
        </div>
      </div>
    </div>

    <nav class="float-menu" aria-label="Quick navigation">
      <a href="{{ route('home') }}" class="float-link active"><i class="fa-solid fa-house"></i><span>Home</span></a>
      <button type="button" class="float-link" aria-label="Menu" data-model=".ham-pop">
        <i class="fa-solid fa-bars"></i><span>Menu</span>
      </button>
      <a href="{{ $dash(3) }}" @guest('customer') data-model=".login-pop" @endguest class="float-link"><i
          class="fa-regular fa-heart"></i><span>Wishlist</span><b class="f-count js-wish-count">{{ $wishCount }}</b></a>
      <a href="{{ route('cart') }}" class="float-link"><i class="fa-solid fa-bag-shopping"></i><span>Bag</span><b
          class="f-count js-cart-count">{{ $cartCount }}</b></a>
      <a href="{{ $dash(1) }}" @guest('customer') data-model=".login-pop" @endguest class="float-link"><i
          class="fa-regular fa-user"></i><span>Account</span></a>
    </nav>
  </footer>

  <!-- ===================== models ===================== -->
  <div class="ham-pop">
    <div class="ham-body">
      <div class="ham-top">
        <button type="button" class="ham-back" data-ham-back>
          <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
          <span>Back</span>
        </button>
        <div class="ham-logos">
          <a href="{{ route('home') }}" class="ham-logo">
            <img src="{{ asset('assets/images/logo2.png') }}" alt="Goolie" title="Goolie" />
          </a>
          <span class="ham-sd">
            <img src="{{ asset('assets/images/logo.png') }}" alt="Shyamo Digital" title="Shyamo Digital" />
          </span>
        </div>
        <button class="close close-btn" type="button" aria-label="Close menu">
          <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>
      </div>

      <div class="ham-views">
        <!-- ========== MAIN MENU ========== -->
        <div class="ham-view is-active" data-ham-view="main" data-ham-title="Menu">
          <ul class="ham-list">
            <li class="active"><a href="{{ route('home') }}">Home</a></li>
            <li>
              <button type="button" class="ham-link" data-ham-open="shop">
                <span class="ham-link-text">Shop All</span>
                <span class="ham-arrow"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
              </button>
            </li>
            <li>
              <button type="button" class="ham-link" data-ham-open="accessories">
                <span class="ham-link-text">Mobile Accessories</span>
                <span class="ham-arrow"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
              </button>
            </li>
            <li><a href="category-listing.html">LED TV</a></li>
            <li>
              <button type="button" class="ham-link" data-ham-open="collection">
                <span class="ham-link-text">Shop by Collection</span>
                <span class="ham-arrow"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
              </button>
            </li>
            <li><a href="all-product-listing.html">New Arrivals</a></li>
            <li><a href="all-product-listing.html">Best Sellers</a></li>
            <li>
              <a href="all-product-listing.html">Discount &amp; Offers</a>
            </li>
            <li><a href="{{ $dash(2) }}" @guest('customer') data-model=".login-pop" @endguest>Order Tracking</a></li>
            <li><a href="{{ route('about') }}">About Us</a></li>
            <li><a href="{{ route('faqs') }}">FAQ</a></li>
          </ul>
        </div>

        <!-- ========== SHOP ALL (Mobile Accessories + LED TV) ========== -->
        <div class="ham-view" data-ham-view="shop" data-ham-title="Shop All" aria-hidden="true">
          <div class="ham-head">
            <h3 class="ham-title">Shop All</h3>
          </div>

          <div class="ham-group">
            <h4 class="ham-cat">
              <a href="category-listing.html">Mobile Accessories</a>
            </h4>
            <ul class="ham-list ham-list--sub">
              <li><a href="category-listing.html">Earbuds (TWS)</a></li>
              <li>
                <a href="category-listing.html">Neckband &amp; Bluetooth</a>
              </li>
              <li><a href="category-listing.html">Wired Earphones</a></li>
              <li>
                <a href="category-listing.html">Mobile Charging Adapters</a>
              </li>
              <li>
                <a href="category-listing.html">Charging &amp; Data Cables</a>
              </li>
              <li><a href="category-listing.html">Bluetooth Speakers</a></li>
            </ul>
          </div>

          <div class="ham-group">
            <h4 class="ham-cat">
              <a href="category-listing.html">LED TV</a>
            </h4>
            <ul class="ham-list ham-list--sub">
              <li class="ham-all">
                <a href="all-product-listing.html">Explore All Products &rarr;</a>
              </li>
            </ul>
          </div>
        </div>

        <!-- ========== MOBILE ACCESSORIES (simple list, no sub-sub category) ========== -->
        <div class="ham-view" data-ham-view="accessories" data-ham-title="Mobile Accessories" aria-hidden="true">
          <div class="ham-head">
            <h3 class="ham-title">Mobile Accessories</h3>
          </div>
          <ul class="ham-list ham-list--sub">
            <li><a href="category-listing.html">Earbuds (TWS)</a></li>
            <li>
              <a href="category-listing.html">Neckband &amp; Bluetooth</a>
            </li>
            <li><a href="category-listing.html">Wired Earphones</a></li>
            <li>
              <a href="category-listing.html">Mobile Charging Adapters</a>
            </li>
            <li>
              <a href="category-listing.html">Charging &amp; Data Cables</a>
            </li>
            <li><a href="category-listing.html">Bluetooth Speakers</a></li>
          </ul>
        </div>

        <!-- ========== SHOP BY COLLECTION ========== -->
        <div class="ham-view" data-ham-view="collection" data-ham-title="Shop by Collection" aria-hidden="true">
          <div class="ham-head">
            <h3 class="ham-title">Shop by Collection</h3>
          </div>
          <ul class="ham-list">
            <li>
              <button type="button" class="ham-link" data-ham-open="collection-model">
                <span class="ham-link-text">Shop by Phone Model</span>
                <span class="ham-arrow"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
              </button>
            </li>
            <li>
              <button type="button" class="ham-link" data-ham-open="collection-budget">
                <span class="ham-link-text">Shop by Budget</span>
                <span class="ham-arrow"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
              </button>
            </li>
            <li>
              <button type="button" class="ham-link" data-ham-open="collection-featured">
                <span class="ham-link-text">Featured Accessories</span>
                <span class="ham-arrow"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
              </button>
            </li>
            <li>
              <button type="button" class="ham-link" data-ham-open="collection-usage">
                <span class="ham-link-text">Shop by Usage</span>
                <span class="ham-arrow"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
              </button>
            </li>
          </ul>
        </div>

        <div class="ham-view" data-ham-view="collection-model" data-ham-title="Shop by Collection" aria-hidden="true">
          <div class="ham-head">
            <h3 class="ham-title">Shop by Phone Model</h3>
            <p class="ham-sub">
              Select your Model to get the best accessories
            </p>
          </div>
          <ul class="ham-list ham-list--sub">
            <li><a href="all-product-listing.html">Apple iPhone</a></li>
            <li><a href="all-product-listing.html">Samsung Galaxy</a></li>
            <li><a href="all-product-listing.html">OnePlus</a></li>
            <li><a href="all-product-listing.html">Redmi / Xiaomi</a></li>
            <li><a href="all-product-listing.html">vivo</a></li>
            <li><a href="all-product-listing.html">OPPO</a></li>
            <li><a href="all-product-listing.html">Realme</a></li>
          </ul>
        </div>

        <div class="ham-view" data-ham-view="collection-budget" data-ham-title="Shop by Collection" aria-hidden="true">
          <div class="ham-head">
            <h3 class="ham-title">Shop by Budget</h3>
            <p class="ham-sub">Browse the products based on your budget</p>
          </div>
          <ul class="ham-list ham-list--sub">
            <li><a href="all-product-listing.html">Under ₹299</a></li>
            <li><a href="all-product-listing.html">₹300 – ₹499</a></li>
            <li><a href="all-product-listing.html">₹500 – ₹999</a></li>
            <li><a href="all-product-listing.html">₹1,000 – ₹1,999</a></li>
            <li><a href="all-product-listing.html">₹2,000 &amp; Above</a></li>
          </ul>
        </div>

        <div class="ham-view" data-ham-view="collection-featured" data-ham-title="Shop by Collection"
          aria-hidden="true">
          <div class="ham-head">
            <h3 class="ham-title">Featured Accessories</h3>
            <p class="ham-sub">Handpicked picks for audio &amp; charging</p>
          </div>
          <ul class="ham-list ham-list--sub">
            <li><a href="all-product-listing.html">Featured Audio</a></li>
            <li>
              <a href="all-product-listing.html">Featured Charging Accessories</a>
            </li>
            <li><a href="all-product-listing.html">Top Picks</a></li>
            <li><a href="all-product-listing.html">Value for Money</a></li>
          </ul>
        </div>

        <div class="ham-view" data-ham-view="collection-usage" data-ham-title="Shop by Collection" aria-hidden="true">
          <div class="ham-head">
            <h3 class="ham-title">Shop by Usage</h3>
            <p class="ham-sub">
              Shop by usage; fulfil your requirement fast.
            </p>
          </div>
          <ul class="ham-list ham-list--sub">
            <li>
              <a href="all-product-listing.html">Everyday Essentials</a>
            </li>
            <li><a href="all-product-listing.html">Travel Essentials</a></li>
            <li><a href="all-product-listing.html">Gaming</a></li>
            <li><a href="all-product-listing.html">Audio &amp; Music</a></li>
            <li><a href="all-product-listing.html">Fast Charging</a></li>
          </ul>
        </div>
      </div>

      <!-- ========== BOTTOM ========== -->
      <div class="ham-bottom">
        <ul class="ham-quick">
          <li><a href="{{ $dash(1) }}" @guest('customer') data-model=".login-pop" @endguest><i
                class="fa-regular fa-user" aria-hidden="true"></i><span>Account</span></a></li>
          <li><a href="{{ $dash(3) }}" @guest('customer') data-model=".login-pop" @endguest><i
                class="fa-regular fa-heart" aria-hidden="true"></i><span>Wishlist</span></a></li>
          <li><a href="{{ route('cart') }}"><i class="fa-solid fa-bag-shopping"
                aria-hidden="true"></i><span>Cart</span></a></li>
          <li><a href="{{ $dash(2) }}" @guest('customer') data-model=".login-pop" @endguest><i
                class="fa-solid fa-truck-fast" aria-hidden="true"></i><span>Track</span></a></li>
        </ul>
        <div class="ham-social">
          <a href="javascript:void(0)" target="_blank" title="Facebook" aria-label="Facebook"><i
              class="fa-brands fa-facebook-f"></i></a>
          <a href="javascript:void(0)" target="_blank" title="Instagram" aria-label="Instagram"><i
              class="fa-brands fa-instagram"></i></a>
          <a href="javascript:void(0)" target="_blank" title="X" aria-label="X"><i
              class="fa-brands fa-x-twitter"></i></a>
          <a href="javascript:void(0)" target="_blank" title="YouTube" aria-label="YouTube"><i
              class="fa-brands fa-youtube"></i></a>
        </div>
        <a href="all-product-listing.html" class="btn btn-black header-cta">
          <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
          Shop New Arrivals
        </a>
      </div>
    </div>
  </div>

  @include('layouts.mini-cart')

  @guest('customer')
    <div class="model login-pop">
      <button class="close" type="button">
        <p>Close</p>
        <svg width="20" height="20" viewBox="0 0 26 26" fill="none">
          <path d="M0.5 0.5L25.5 25.5M0.5 25.5L25.5 0.5" stroke="black" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
      </button>

      <div class="model-body">
        <!-- LOGOS: Goolie first, then Shyamo Digital (same as header) -->
        <div class="pop-logos">
          <a href="{{ route('home') }}" class="pop-logo pop-logo-brand" aria-label="Goolie Home">
            <img src="{{ asset('assets/images/logo2.png') }}" alt="Goolie" />
          </a>
          <span class="pop-logo pop-logo-sd">
            <img src="{{ asset('assets/images/logo.png') }}" alt="Shyamo Digital" />
          </span>
        </div>

        <div class="pop-title">
          <h3>Welcome Back</h3>
          <p>
            Login or create an account to track your orders, save your wishlist
            and check out faster.
          </p>
        </div>

        <ul class="tab-nav">
          <li class="active" data-tab="pop-login">Login</li>
          <li data-tab="pop-register">Create Account</li>
        </ul>

        <div class="tab-nav-content">
          <!-- LOGIN TAB -->
          <div class="tabs active" data-tab="pop-login">
            <form class="form pop-form" novalidate>
              <div class="form-group">
                <input type="text" id="popLoginId" name="login_id" placeholder=" " autocomplete="username" />
                <label for="popLoginId">Email or Mobile Number</label>
              </div>
              <div class="form-group">
                <input type="password" id="popLoginPass" name="password" placeholder=" "
                  autocomplete="current-password" />
                <label for="popLoginPass">Password</label>
              </div>
              <div class="pop-meta">
                <a href="javascript:void(0);">Forgot password?</a>
              </div>
              <button type="submit" class="btn btn-black pop-submit">
                Login
              </button>
            </form>

            <div class="pop-divider"><span>or</span></div>

            <button type="button" class="pop-google">
              <svg width="18" height="18" viewBox="0 0 48 48" aria-hidden="true">
                <path fill="#EA4335"
                  d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z" />
                <path fill="#4285F4"
                  d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z" />
                <path fill="#FBBC05"
                  d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z" />
                <path fill="#34A853"
                  d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z" />
              </svg>
              Continue with Google
            </button>
          </div>

          <!-- REGISTER TAB -->
          <div class="tabs" data-tab="pop-register">
            <form class="form pop-form" novalidate>
              <div class="form-group">
                <input type="text" id="popRegName" name="full_name" placeholder=" " autocomplete="name" />
                <label for="popRegName">Full Name</label>
              </div>
              <div class="form-group">
                <input type="email" id="popRegEmail" name="email" placeholder=" " autocomplete="email" />
                <label for="popRegEmail">Email Address</label>
              </div>
              <div class="pop-row">
                <div class="form-group">
                  <input type="tel" id="popRegMobile" name="mobile" placeholder=" " inputmode="numeric" maxlength="10"
                    autocomplete="tel" />
                  <label for="popRegMobile">Mobile Number</label>
                </div>
                <div class="form-group">
                  <input type="tel" id="popRegAlt" name="alternate_mobile" placeholder=" " inputmode="numeric"
                    maxlength="10" autocomplete="off" />
                  <label for="popRegAlt">Alternate (optional)</label>
                </div>
              </div>
              <div class="form-group">
                <input type="password" id="popRegPass" name="password" placeholder=" " autocomplete="new-password" />
                <label for="popRegPass">Create Password</label>
              </div>
              <div class="form-group">
                <input type="password" id="popRegConfirm" name="password_confirmation" placeholder=" "
                  autocomplete="new-password" />
                <label for="popRegConfirm">Confirm Password</label>
              </div>
              <button type="submit" class="btn btn-black pop-submit">
                Create My Account
              </button>
              <p class="pop-note">
                By continuing, you agree to our
                <a href="javascript:void(0);">Terms &amp; Conditions</a> and
                <a href="javascript:void(0);">Privacy Policy</a>.
              </p>
            </form>

            <div class="pop-divider"><span>or</span></div>

            <button type="button" class="pop-google">
              <svg width="18" height="18" viewBox="0 0 48 48" aria-hidden="true">
                <path fill="#EA4335"
                  d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z" />
                <path fill="#4285F4"
                  d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z" />
                <path fill="#FBBC05"
                  d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z" />
                <path fill="#34A853"
                  d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z" />
              </svg>
              Continue with Google
            </button>
          </div>
        </div>
      </div>
    </div>
  @endguest

  <div class="model product-view-pop">
    <div class="model-body">
      <button class="close close-btn" type="button" aria-label="Close quick view">
        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
      </button>

      <div class="pvp-grid">
        <div class="pvp-visual">
          <img src="{{ asset('assets/images/home/cat1.jpg') }}" alt="Goolie 20W Fast Charger" />
          <span class="pvp-badge">Best Seller</span>
        </div>

        <div class="pvp-content">
          <div class="pvp-meta">
            <span class="pvp-cat">Chargers &amp; Adapters</span>
            <span class="pvp-rate"><i class="fa-solid fa-star"></i> 4.6</span>
          </div>

          <h3 class="pvp-title">Goolie 20W Fast Charger with Type-C Port</h3>

          <div class="pvp-price">
            <span class="price-now">₹499</span>
            <del class="price-old">₹799</del>
            <span class="price-off">38% OFF</span>
          </div>

          <p class="pvp-desc">
            A compact 20W fast charger with a Type-C port, built for everyday
            use. Charges compatible phones quickly and stays cool.
          </p>

          <div class="pvp-size">
            <span class="pvp-label">Select Variant</span>
            <div class="pvp-size-list">
              <input type="radio" name="pvpSize" id="pvpV1" checked />
              <label for="pvpV1">Charger Only</label>
              <input type="radio" name="pvpSize" id="pvpV2" />
              <label for="pvpV2">Charger + Cable</label>
            </div>
          </div>

          <div class="pvp-actions">
            <div class="pvp-qty qty">
              <button type="button" class="qty-minus" aria-label="Decrease quantity">
                <i class="fa-solid fa-minus"></i>
              </button>
              <input type="text" class="qty-input" value="1" readonly />
              <button type="button" class="qty-plus" aria-label="Increase quantity">
                <i class="fa-solid fa-plus"></i>
              </button>
            </div>

            <button type="button" data-id="SKU-G1" data-name="Goolie 20W Fast Charger" data-toast-title="Added to Cart"
              data-toast-text="Goolie 20W Fast Charger has been added to your cart." data-toast-type="success"
              class="btn btn-outline-black pvp-cart">
              Add to Cart
            </button>
          </div>

          <a href="{{ route('cart') }}" class="btn btn-black pvp-buy">
            Buy Now <i class="fa-solid fa-arrow-right-long"></i>
          </a>
        </div>
      </div>
    </div>
  </div>

  <div class="model offer-pop">
    <div class="model-body">
      <button class="close close-btn" type="button" aria-label="Close offer">
        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
      </button>

      <div class="op-grid">
        <div class="op-visual">
          <img src="{{ asset('assets/images/home/comman1.png') }}" alt="Goolie chargers, earbuds and mobile covers"
            loading="lazy" />
          <span class="op-badge"><b>10%</b> Off First Order</span>
        </div>

        <div class="op-content">
          <span class="op-eyebrow">A Little Welcome from Goolie</span>
          <h3 class="op-title">Power Up Your First Order</h3>
          <p class="op-desc">
            Get a special welcome offer on chargers, earbuds, cables, power
            banks and mobile covers.
          </p>

          <div class="op-price">
            <span class="op-save">Extra 10% Off</span>
            <span class="op-min">on orders above ₹999</span>
          </div>

          <div class="op-coupon">
            <span class="op-label">Use Coupon Code</span>
            <div class="op-code-box">
              <span class="op-code">GOOLIE10</span>
              <button type="button" class="op-copy coupon-copy" data-code="GOOLIE10">
                <span>Copy Code</span>
              </button>
            </div>
          </div>

          <ul class="op-points">
            <li>
              <i class="fa-solid fa-check"></i> Valid on all accessories
            </li>
            <li>
              <i class="fa-solid fa-check"></i> Free shipping above ₹499
            </li>
            <li><i class="fa-solid fa-check"></i> Limited time offer</li>
          </ul>

          <div class="op-btns">
            <a href="shop.html" class="btn btn-black">
              Shop Now <i class="fa-solid fa-arrow-right-long"></i>
            </a>
            <a href="shop.html" class="btn btn-outline-black">View All Offers</a>
          </div>

          <p class="op-note">*Terms &amp; conditions apply.</p>
        </div>
      </div>
    </div>
  </div>

  <div class="fixed-media">
    <a href="javascript:void()" target="_blank" rel="noopener" class="wts" aria-label="Chat on WhatsApp">
      <svg viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <path
          d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z">
        </path>
      </svg>
    </a>
  </div>

  <div class="overlay"></div>

  <!-- ================= jQuery ================= -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
    integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-visible/1.2.0/jquery.visible.min.js"
    integrity="sha512-771ZvVCYr4EfUGXr63AcX7thw7EKa6QE1fhxi8JG7mPacB/arC0cyvYPXKUkCrX2sYKnnFCZby3ZZik42jOuSQ=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.14.0/jquery-ui.min.js"
    integrity="sha512-MlEyuwT6VkRXExjj8CdBKNgd+e2H+aYZOCUaCrt9KRk6MlZDOs91V1yK22rwm8aCIsb5Ec1euL8f0g58RKT/Pg=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>

  <!-- ================= Swiper ================= -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/glightbox/3.3.0/js/glightbox.min.js"></script>

  <!-- ================= Project JS ================= -->
  <script type="text/javascript" src="{{ asset('assets/js/animate.js') }}"></script>
  <script type="text/javascript" src="{{ asset('assets/js/fancybox.js') }}"></script>
  <script type="text/javascript" src="{{ asset('assets/js/function.js') }}"></script>
  <script type="text/javascript" src="{{ asset('assets/js/main.js') }}"></script>

  <script>
    window.cartUrls = {
      quantity: "{{ route('cart.update-quantity') }}",
      remove: "{{ url('cart/remove') }}",
      applyCoupon: "{{ route('cart.apply.coupon') }}",
      removeCoupon: "{{ route('cart.remove.coupon') }}",
      wishlist: "{{ route('wishlist.toggle') }}",
      pincode: "{{ route('pincode.check') }}"
    };
  </script>
  <script src="{{ asset('assets/js/cart.js') }}"></script>

  @guest('customer')
    <script>
      $(function () {
        function submitAuth(form, url) {
          var data = { _token: "{{ csrf_token() }}" };
          form.serializeArray().forEach(function (f) { data[f.name] = f.value; });
          if (data.full_name !== undefined) data.name = data.full_name;

          var btn = form.find(".pop-submit").prop("disabled", true);

          $.ajax({ url: url, method: "POST", data: data, headers: { Accept: "application/json" } })
            .done(function () { location.reload(); })
            .fail(function (x) {
              var r = x.responseJSON || {};
              showToast("Oops", r.errors ? Object.values(r.errors)[0][0] : (r.message || "Please try again."), "error");
              btn.prop("disabled", false);
            });
        }

        $(".login-pop .tabs[data-tab='pop-login'] form").on("submit", function (e) {
          e.preventDefault();
          submitAuth($(this), "{{ route('checkout.ajax-login') }}");
        });

        $(".login-pop .tabs[data-tab='pop-register'] form").on("submit", function (e) {
          e.preventDefault();
          submitAuth($(this), "{{ route('checkout.ajax-register') }}");
        });

        $(".login-pop .pop-google").on("click", function () {
          location.href = "{{ route('user.google.login', ['redirect' => url()->current()]) }}";
        });

        @if (session('open_auth'))
          $(".am-login").trigger("click");
          $(".login-pop .tab-nav li[data-tab='pop-{{ session('open_auth') }}']").trigger("click");
        @endif
            });
    </script>
  @endguest
  <script>
    // capture phase, so the old static click handlers don't also run
    document.addEventListener("click", function (e) {
      var el = e.target.closest(".js-wish, .js-add-cart, .js-buy-now");
      if (!el) return;

      e.preventDefault();
      e.stopPropagation();

      var $el = $(el);
      if ($el.data("busy")) return;
      $el.data("busy", true);

      var isWish = $el.hasClass("js-wish");

      $.ajax({
        url: isWish ? "{{ route('wishlist.toggle') }}" : "{{ route('cart.add') }}",
        method: "POST",
        data: { _token: $('meta[name="csrf-token"]').attr("content"), product_id: $el.data("id") },
        headers: { Accept: "application/json" }
      })
        .done(function (res) {
          if (isWish) {
            var $all = $('.js-wish[data-id="' + $el.data("id") + '"]');
            $all.toggleClass("active", res.added).attr("aria-pressed", res.added);
            $all.find("i").toggleClass("fa-solid", res.added).toggleClass("fa-regular", !res.added);
            $(".js-wish-count").text(res.count);
            showToast("Wishlist", res.message, "success");
            return;
          }

          if ($el.hasClass("js-buy-now")) {
            window.location = "{{ route('checkout') }}";
            return;
          }

          $(".js-cart-count").text(res.cart_count);
          var $new = $(res.mini_cart_html).filter(".cart-pop");
          if ($new.length) $(".cart-pop").html($new.html());
          showToast("Added to Cart", res.message, "success");
        })
        .fail(function (x) {
          var r = x.responseJSON || {};
          showToast("Oops", r.message || "Please try again.", "error");
        })
        .always(function () { $el.data("busy", false); });
    }, true);
  </script>
  @stack('scripts')
  @include('layouts.tracking-body-bottom')

</body>

</html>