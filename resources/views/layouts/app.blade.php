<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title', $general->site_name ?: 'Orizaa in Style')</title>
  @if ($general->favicon_url)
    <link rel="icon" href="{{ $general->favicon_url }}" />
  @endif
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
  <link rel="stylesheet" href="{{ asset('assets/font/font.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/sass/header/header.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/sass/footer/footer.css') }}" />
  <!-- ================= Animation / Popup CSS ================= -->
  <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/fancybox.css') }}" />

  @include('layouts.tracking-head')
  @stack('styles')
</head>

<body>

  @include('layouts.tracking-body-top')
  @if(!empty($seo?->body_scripts))
    {!! $seo->body_scripts !!}
  @endif

  {{-- First collection marked "show in navbar": used for the single top-level collection link --}}
  @php $featuredCol = $navCollections->first(); @endphp

  <div class="toaster" id="toaster"></div>

  <header>
    <div class="top_header">
      <div class="container-fluid">
        <div class="swiper announcement-swiper">
          <div class="swiper-wrapper">
            @foreach ($announcements as $a)
              <div class="swiper-slide">
                <p>
                  <span class="gem"></span>@if ($a->link)<a href="{{ $a->link }}">{{ $a->title }}</a>@else{{ $a->title }}@endif<span class="gem"></span>
                </p>
              </div>
            @endforeach
          </div>
        </div>

        <ul class="top-links">
          <li><a href="{{ route('user.dashboard.index') }}#tab-2">Track Order</a></li>
          <li><a href="returns-exchange.html">Returns</a></li>
          <li><a href="{{ route('contact') }}">Contact</a></li>
        </ul>

        <button type="button" class="bar-close" aria-label="Close">
          <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round">
            <path d="M5 5l14 14M19 5L5 19" />
          </svg>
        </button>
      </div>
    </div>

    <div class="container-fluid">
      <div class="header-wrapper">
        <div class="colA">
          <button type="button" class="ham-btn" data-model=".ham-pop" aria-label="Menu">
            <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.5"
              stroke-linecap="round">
              <path d="M3 6h18M3 12h18M3 18h18" />
            </svg>
          </button>
          <a href="{{ route('home') }}" class="logo">
            <img src="{{ $general->header_logo ? $general->header_logo_url : asset('assets/images/logo2.png') }}"
              alt="{{ $general->site_name ?: 'Orizaa in Style' }}" title="{{ $general->site_name ?: 'Orizaa in Style' }}" />
          </a>
        </div>

        <div class="colB">
          <ul class="menu-list">
            <li class="active"><a href="{{ route('home') }}">Home</a></li>

            <!-- SHOP BY STYLE (dynamic: parent categories + subcategories) -->
            <li class="hasMega">
              <a href="{{ route('products') }}">
                Shop by Style
                <svg class="chev" viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor"
                  stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M6 9l6 6 6-6" />
                </svg>
              </a>
              <div class="mega-menu mega-cat">
                <div class="mega-inner">
                  @php
                    $navFeature = $navCategories->firstWhere('is_featured', 1) ?? $navCategories->first(fn($c) => $c->image);
                  @endphp

                  <div class="mega-cols">
                    @foreach ($navCategories as $nc)
                      <div class="mega-col">
                        <h4><a href="{{ route('category.show', $nc->slug) }}">{{ $nc->name }}</a></h4>
                        <ul>
                          @foreach ($nc->children as $sub)
                            <li>
                              <a
                                href="{{ route('category.show', ['slug' => $nc->slug, 'sub' => $sub->slug]) }}">{{ $sub->name }}</a>
                            </li>
                          @endforeach
                        </ul>
                      </div>
                    @endforeach
                  </div>

                  @if ($navFeature)
                    <a href="{{ route('category.show', $navFeature->slug) }}" class="mega-feature">
                      <img src="{{ $navFeature->image_url }}" alt="{{ $navFeature->name }}" loading="lazy" />
                      <span class="feature-text">
                        <span class="feature-label">{{ $navFeature->name }}</span>
                        <span class="feature-desc">{{ $navFeature->sub_title }}</span>
                        <span class="feature-link">
                          Explore {{ $navFeature->name }}
                          <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 12h18M15 6l6 6-6 6" />
                          </svg>
                        </span>
                      </span>
                    </a>
                  @endif
                </div>
              </div>
            </li>

            <!-- SHOP BY COLLECTION (dynamic: occasions, attributes, price) -->
            <li class="hasMega">
              <a href="{{ route('products') }}">
                Shop by Collection
                <svg class="chev" viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor"
                  stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M6 9l6 6 6-6" />
                </svg>
              </a>
              <div class="mega-menu mega-collection">
                <div class="mega-collection-inner">

                  @if ($navOccasions->isNotEmpty())
                    <div class="mega-col mega-occasion">
                      <h4>By Occasions</h4>
                      <ul>
                        @foreach ($navOccasions as $o)
                          <li><a href="{{ route('products', ['occasion' => [$o->id]]) }}">{{ $o->title }}</a></li>
                        @endforeach
                      </ul>
                    </div>
                  @endif

                  @foreach ($navAttributes as $attr)
                    <div class="mega-col mega-{{ $attr->slug }}">
                      <h4>By {{ $attr->name }}</h4>
                      <ul>
                        @foreach ($attr->values as $v)
                          <li>
                            <a
                              href="{{ route('products', ['attr' => [$attr->id => [$v->id]]]) }}">{{ $v->value ?? $v->name }}</a>
                          </li>
                        @endforeach
                      </ul>
                    </div>
                  @endforeach

                  <div class="mega-col mega-price">
                    <h4>By Price</h4>
                    <ul>
                      @foreach ($navPriceRanges as [$label, $pMin, $pMax])
                        <li>
                          <a
                            href="{{ route('products', array_filter(['price_min' => $pMin, 'price_max' => $pMax])) }}">{{ $label }}</a>
                        </li>
                      @endforeach
                    </ul>
                  </div>
                </div>

                <div class="mega-strip">
                  <span>Handcrafted in Lucknow · Free shipping across India</span>
                  <a href="{{ route('products') }}">
                    Shop All Products
                    <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2"
                      stroke-linecap="round" stroke-linejoin="round">
                      <path d="M3 12h18M15 6l6 6-6 6" />
                    </svg>
                  </a>
                </div>
              </div>
            </li>

            <!-- First collection with "show in navbar" -->
            @if ($featuredCol)
              <li>
                <a href="{{ route('products', ['collection' => [$featuredCol->id]]) }}">{{ $featuredCol->name }}</a>
              </li>
            @endif

            <!-- EXPLORE WHAT'S TRENDING (dynamic: all navbar collections) -->
            @if ($navCollections->isNotEmpty())
              <li class="hasMega hasDrop hide-lg">
                <a href="{{ route('products') }}">
                  Explore What's Trending
                  <svg class="chev" viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 9l6 6 6-6" />
                  </svg>
                </a>
                <div class="mega-menu mega-drop">
                  <div class="mega-drop-inner">
                    <div class="mega-col">
                      <ul>
                        @foreach ($navCollections as $c)
                          <li><a href="{{ route('products', ['collection' => [$c->id]]) }}">{{ $c->name }}</a></li>
                        @endforeach
                      </ul>
                    </div>
                  </div>
                </div>
              </li>
            @endif

            <li class="hide-lg"><a href="{{ route('about') }}">Our Story</a></li>
          </ul>
        </div>

        <div class="colC">
          <div class="search-box-wrapper">
            <button type="button" class="action-link search-btn" aria-label="Search">
              <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5"
                stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="7.5" />
                <path d="M16.5 16.5L21 21" />
              </svg>
            </button>
            <div class="formField">
              <input type="text" class="searchInput" placeholder="Search chikankari suits, unstitched sets..."
                autocomplete="off" />
              <div class="search-results">
                <p class="res-title">Suggestions</p>
                <ul class="res-list"></ul>
                <p class="res-empty" style="display:none">
                  No products found. Try a different keyword.
                </p>
                <a href="{{ route('products') }}" class="res-all">
                  View all results
                  <i class="fa-solid fa-arrow-right-long"></i>
                </a>
              </div>
            </div>
          </div>

          @php $authCustomer = auth('customer')->user(); @endphp
          <div class="account-wrapper">
            @if ($authCustomer)
              <a href="{{ route('user.dashboard.index') }}" class="action-link account-btn" aria-label="Account">
                <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5"
                  stroke-linecap="round" stroke-linejoin="round">
                  <circle cx="12" cy="8" r="4.2" />
                  <path d="M4 21c0-4.4 3.6-7.5 8-7.5s8 3.1 8 7.5" />
                </svg>
              </a>
              <div class="account-drop">
                <div class="acc-profile">
                  <span
                    class="acc-avatar">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($authCustomer->name ?: 'U', 0, 1)) }}</span>
                  <div class="acc-info">
                    <h6>{{ $authCustomer->name }}</h6>
                    <p>{{ $authCustomer->email }}</p>
                  </div>
                </div>
                <ul class="acc-list">
                  <li>
                    <a href="{{ route('user.dashboard.index') }}#tab-1"><i class="fa-solid fa-table-columns"></i> My
                      Account</a>
                  </li>
                  <li>
                    <a href="{{ route('user.dashboard.index') }}#tab-2"><i class="fa-solid fa-truck-fast"></i> Track
                      Order</a>
                  </li>
                  <li>
                    <a href="{{ route('user.dashboard.index') }}#tab-3"><i class="fa-solid fa-box-open"></i> My Orders</a>
                  </li>
                  <li>
                    <a href="{{ route('user.dashboard.index') }}#tab-4"><i class="fa-regular fa-heart"></i> My
                      Wishlist</a>
                  </li>
                  <li>
                    <a href="{{ route('user.dashboard.index') }}#tab-5"><i class="fa-regular fa-user"></i> My Profile</a>
                  </li>
                  <li>
                    <a href="{{ route('contact') }}"><i class="fa-solid fa-headset"></i> Contact Us</a>
                  </li>
                  <li class="acc-out">
                    <a href="javascript:void(0)" onclick="document.getElementById('logoutForm').submit()"><i
                        class="fa-solid fa-right-from-bracket"></i> Sign Out</a>
                  </li>
                </ul>
                <form id="logoutForm" action="{{ route('user.logout') }}" method="post" hidden>@csrf</form>
              </div>
            @else
              <button type="button" data-model=".login-pop" class="action-link account-btn" aria-label="Login">
                <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5"
                  stroke-linecap="round" stroke-linejoin="round">
                  <circle cx="12" cy="8" r="4.2" />
                  <path d="M4 21c0-4.4 3.6-7.5 8-7.5s8 3.1 8 7.5" />
                </svg>
              </button>
            @endif
          </div>

          @auth('customer')
            <a href="{{ route('user.dashboard.index') }}#tab-4" class="action-link" aria-label="Wishlist">
              <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 20.5s-8-4.9-8-11A4.6 4.6 0 0112 6.8a4.6 4.6 0 018 2.7c0 6.1-8 11-8 11z" />
              </svg>
            </a>
          @else
            <button type="button" data-model=".login-pop" class="action-link" aria-label="Wishlist">
              <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 20.5s-8-4.9-8-11A4.6 4.6 0 0112 6.8a4.6 4.6 0 018 2.7c0 6.1-8 11-8 11z" />
              </svg>
            </button>
          @endauth

          <button data-model=".cart-pop" class="action-link" aria-label="Bag">
            <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5"
              stroke-linecap="round" stroke-linejoin="round">
              <path d="M5 8h14l-1 12.5H6L5 8z" />
              <path d="M8.5 8V6.5a3.5 3.5 0 017 0V8" />
            </svg>
            <span class="count">{{ $cartCount ?? 0 }}</span>
          </button>
        </div>
      </div>
    </div>

    <nav class="quick-nav" aria-label="Quick menu">
      <ul class="quick-nav-list">
        <li>
          <button type="button" class="qn-all" data-model=".ham-pop">
            <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.2"
              stroke-linecap="round">
              <path d="M3 6h18M3 12h18M3 18h18" />
            </svg>
            All Menu
          </button>
        </li>
        <li>
          <a href="{{ route('products', ['sort' => 'newest']) }}">New Arrivals</a>
        </li>
        <li><a href="{{ route('products') }}">Shop by Style</a></li>
        <li><a href="{{ route('products') }}">Occasions</a></li>
        <li><a href="{{ route('products') }}">Pattern</a></li>
        <li><a href="{{ route('products') }}">Work</a></li>
        <li><a href="{{ route('products') }}">Fabric</a></li>
        @if ($featuredCol)
          <li>
            <a href="{{ route('products', ['collection' => [$featuredCol->id]]) }}">{{ $featuredCol->name }}</a>
          </li>
        @endif
        <li>
          <a href="{{ route('products', ['sort' => 'discount']) }}" class="qn-sale">Sale</a>
        </li>
        <li><a href="{{ route('about') }}">Our Story</a></li>
      </ul>
    </nav>
  </header>

  <main>
    @yield('content')
  </main>

  <footer>
    <div class="footer-wrapper">
      <ul class="footer-top">
        <li>
          <i class="fa-regular fa-gem"></i>
          <div class="content">
            <p>Handcrafted Chikankari</p>
            <span>Lucknowi hand embroidery</span>
          </div>
        </li>
        <li>
          <i class="fa-solid fa-truck-fast"></i>
          <div class="content">
            <p>Pan-India Delivery</p>
            <span>Carefully packed, safely shipped</span>
          </div>
        </li>
        <li>
          <i class="fa-solid fa-rotate-left"></i>
          <div class="content">
            <p>Returns &amp; Exchange</p>
            <span>Hassle-free, as per our policy</span>
          </div>
        </li>
        <li>
          <i class="fa-solid fa-shield-halved"></i>
          <div class="content">
            <p>Secure Payments</p>
            <span>Safe and trusted checkout</span>
          </div>
        </li>
      </ul>
    </div>

    <div class="footer-wrapper-bottom">
      <div class="footer-middle">
        <div class="container">
          <div class="colA">
            <a href="{{ route('home') }}" class="logo">
              <img src="{{ $general->footer_logo ? $general->footer_logo_url : asset('assets/images/logo2.png') }}"
                alt="{{ $general->site_name ?: 'Orizaa in Style' }}" />
            </a>
            <p class="brand-desc">
              {{ $general->footer_description ?: 'Orizaa in Style brings you hand-embroidered Lucknowi Chikankari unstitched suits and premium collections, inspired by the timeless art of Lucknow and ready to be tailored your way.' }}
            </p>
            <ul class="social">
              @foreach ($general->socialLinks() as $s)
                <li>
                  <a href="{{ $s['url'] }}" target="_blank" rel="noopener" aria-label="{{ $s['label'] }}">
                    <i class="{{ $s['icon'] }}"></i>
                  </a>
                </li>
              @endforeach
            </ul>
          </div>

          <div class="colB">
            <h5>Shop</h5>
            <ul>
              @foreach ($navCategories->take(6) as $nc)
                <li><a href="{{ route('category.show', $nc->slug) }}">{{ $nc->name }}</a></li>
              @endforeach
              <li><a href="{{ route('products', ['sort' => 'newest']) }}">New Arrivals</a></li>
              <li><a href="{{ route('products', ['sort' => 'discount']) }}">Stock Clearance</a></li>
            </ul>
          </div>

          <div class="colC">
            <h5>Information</h5>
            <ul>
              <li><a href="{{ route('about') }}">About Us</a></li>
              <li><a href="{{ route('blog') }}">Blogs</a></li>
              <li><a href="{{ route('contact') }}">Contact Us</a></li>
              <li><a href="privacy-policy.html">Privacy Policy</a></li>
              <li>
                <a href="terms-conditions.html">Terms &amp; Conditions</a>
              </li>
              <li><a href="shipping-policy.html">Shipping Policy</a></li>
              <li>
                <a href="refund-cancellation-policy.html">Refund &amp; Cancellation Policy</a>
              </li>
            </ul>
          </div>

          <div class="colD">
            <h5>Customer Care</h5>
            <ul>
              <li><a href="{{ route('user.dashboard.index') }}#tab-1">My Account</a></li>
              <li><a href="{{ route('user.dashboard.index') }}#tab-3">My Orders</a></li>
              <li><a href="{{ route('user.dashboard.index') }}#tab-4">Wishlist</a></li>
              <li><a href="shipping-policy.html">Shipping Information</a></li>
              <li>
                <a href="returns-exchange.html">Returns &amp; Exchange</a>
              </li>
              <li><a href="{{ route('faq') }}">FAQs</a></li>
            </ul>
          </div>

          <div class="colE">
            <h5>Contact</h5>
            <h6 class="help-title">Need Help? We're Here for You.</h6>
            <p class="desc">
              Get in touch with our team for help with styles, tailoring,
              orders and more.
            </p>

            <form class="form" action="#" method="post">
              <div class="form-group">
                <input type="email" id="footEmail" name="email" placeholder=" " required />
                <label for="footEmail">Enter your email address</label>
              </div>
              <button type="submit" class="sub-btn">
                Join the Orizaa List
              </button>
            </form>
          </div>
        </div>
      </div>

      <div class="footer-bottom">
        <div class="container">
          <p class="copyright">{{ $general->footer_copyright ?: '© ' . date('Y') . ' ' . ($general->site_name ?: 'Orizaa in Style') }}</p>

          <p class="credit">
            Design &amp; Developed by
            <a href="javascript:void(0)" target="_blank" rel="noopener">Web Mingo</a>.
          </p>

          <ul class="payment">
            <li><i class="fa-brands fa-cc-visa" aria-label="Visa"></i></li>
            <li>
              <i class="fa-brands fa-cc-mastercard" aria-label="Mastercard"></i>
            </li>
            <li>
              <i class="fa-brands fa-cc-amex" aria-label="American Express"></i>
            </li>
            <li>
              <i class="fa-brands fa-google-pay" aria-label="Google Pay"></i>
            </li>
          </ul>
        </div>
      </div>
    </div>

    <nav class="float-menu" aria-label="Quick navigation">
      <a href="{{ route('home') }}" class="float-link active"><i class="fa-solid fa-house"></i><span>Home</span></a>
      <button type="button" class="float-link" data-model=".ham-pop" aria-label="Menu">
        <i class="fa-solid fa-bars"></i><span>Menu</span>
      </button>
      @auth('customer')
        <a href="{{ route('user.dashboard.index') }}#tab-4" class="float-link">
          <i class="fa-regular fa-heart"></i><span>Wishlist</span><b class="f-count">0</b>
        </a>
      @else
        <button type="button" class="float-link" data-model=".login-pop">
          <i class="fa-regular fa-heart"></i><span>Wishlist</span><b class="f-count" data-wish-count>0</b>
        </button>
      @endauth
      <a href="{{ route('cart') }}" class="float-link">
        <i class="fa-solid fa-bag-shopping"></i><span>Bag</span><b class="f-count">{{ $cartCount ?? 0 }}</b>
      </a>
      @auth('customer')
        <a href="{{ route('user.dashboard.index') }}#tab-1" class="float-link">
          <i class="fa-regular fa-user"></i><span>Account</span>
        </a>
      @else
        <button type="button" class="float-link" data-model=".login-pop">
          <i class="fa-regular fa-user"></i><span>Account</span>
        </button>
      @endauth
    </nav>
  </footer>

  @if ($general->whatsapp_url)
  <div class="fixed-media">
    <a href="{{ $general->whatsapp_url }}" target="_blank" rel="noopener" class="wts" aria-label="Chat on WhatsApp">
      <svg viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <path
          d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z" />
      </svg>
    </a>
  </div>
  @endif

  <!-- ===================== CART POP ===================== -->
  <div class="model cart-pop">
    <button class="close" type="button">
      <p>Close</p>
      <svg width="20" height="20" viewBox="0 0 26 26" fill="none">
        <path d="M0.5 0.5L25.5 25.5M0.5 25.5L25.5 0.5" stroke="black" stroke-linecap="round" stroke-linejoin="round" />
      </svg>
    </button>

    <div class="model-body" id="miniCartBody">
      @include('layouts.mini-cart', ['miniCart' => $miniCart ?? null])
    </div>
  </div>

  <div class="ham-pop">
    <div class="ham-body">
      <div class="ham-top">
        <button type="button" class="ham-back" data-ham-back>
          <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
          <span>Back</span>
        </button>

        <a href="{{ route('home') }}" class="ham-logo">
          <img src="{{ $general->header_logo ? $general->header_logo_url : asset('assets/images/logo2.png') }}"
            alt="{{ $general->site_name ?: 'Orizaa in Style' }}" title="{{ $general->site_name ?: 'Orizaa in Style' }}" />
        </a>

        <button class="close close-btn" type="button" aria-label="Close menu">
          <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>
      </div>

      <div class="ham-views">
        <!-- MAIN MENU -->
        <div class="ham-view is-active" data-ham-view="main" data-ham-title="Menu">
          <ul class="ham-list">
            <li class="active"><a href="{{ route('home') }}">Home</a></li>
            <li>
              <button type="button" class="ham-link" data-ham-open="style">
                <span class="ham-link-text">Shop by Style</span>
                <span class="ham-arrow"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
              </button>
            </li>
            <li>
              <button type="button" class="ham-link" data-ham-open="collection">
                <span class="ham-link-text">Shop by Collection</span>
                <span class="ham-arrow"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
              </button>
            </li>
            @if ($featuredCol)
              <li>
                <a href="{{ route('products', ['collection' => [$featuredCol->id]]) }}">{{ $featuredCol->name }}</a>
              </li>
            @endif
            @if ($navCollections->isNotEmpty())
              <li>
                <button type="button" class="ham-link" data-ham-open="trending">
                  <span class="ham-link-text">Explore What's Trending</span>
                  <span class="ham-arrow"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                </button>
              </li>
            @endif
            <li>
              <a href="{{ route('products', ['sort' => 'discount']) }}">Sale</a>
            </li>
            <li><a href="{{ route('about') }}">Our Story</a></li>
            <li><a href="{{ route('blog') }}">The Orizaa Journal</a></li>
            <li><a href="{{ route('user.dashboard.index') }}#tab-2">Track Order</a></li>
            <li><a href="returns-exchange.html">Returns</a></li>
            <li><a href="{{ route('contact') }}">Contact Us</a></li>
          </ul>
        </div>

        <!-- SHOP BY STYLE -->
        <div class="ham-view" data-ham-view="style" data-ham-title="Shop by Style" aria-hidden="true">
          <div class="ham-head">
            <h3 class="ham-title">Shop by Style</h3>
            <p class="ham-sub">
              Handcrafted unstitched suits, made to be tailored your way.
            </p>
          </div>
          <ul class="ham-list">
            @foreach ($navCategories as $nc)
              <li>
                <button type="button" class="ham-link" data-ham-open="style-{{ $nc->slug }}">
                  <span class="ham-link-text">{{ $nc->name }}</span>
                  <span class="ham-arrow"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                </button>
              </li>
            @endforeach
            <li><a href="{{ route('products') }}">Explore All Suits &rarr;</a></li>
          </ul>
        </div>

        {{-- one sub-view per category --}}
        @foreach ($navCategories as $nc)
          <div class="ham-view" data-ham-view="style-{{ $nc->slug }}" data-ham-title="Shop by Style" aria-hidden="true">
            <div class="ham-head">
              <h3 class="ham-title">{{ $nc->name }}</h3>
              @if ($nc->sub_title)
                <p class="ham-sub">{{ $nc->sub_title }}</p>
              @endif
            </div>
            <ul class="ham-list ham-list--sub">
              @foreach ($nc->children as $sub)
                <li><a href="{{ route('category.show', ['slug' => $nc->slug, 'sub' => $sub->slug]) }}">{{ $sub->name }}</a>
                </li>
              @endforeach
              <li><a href="{{ route('category.show', $nc->slug) }}">Explore All {{ $nc->name }} &rarr;</a></li>
            </ul>
          </div>
        @endforeach

        <!-- SHOP BY COLLECTION -->
        <div class="ham-view" data-ham-view="collection" data-ham-title="Shop by Collection" aria-hidden="true">
          <div class="ham-head">
            <h3 class="ham-title">Shop by Collection</h3>
          </div>
          <ul class="ham-list">
            @if ($navOccasions->isNotEmpty())
              <li>
                <button type="button" class="ham-link" data-ham-open="collection-occasion">
                  <span class="ham-link-text">By Occasions</span>
                  <span class="ham-arrow"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                </button>
              </li>
            @endif
            @foreach ($navAttributes as $attr)
              <li>
                <button type="button" class="ham-link" data-ham-open="collection-attr-{{ $attr->id }}">
                  <span class="ham-link-text">By {{ $attr->name }}</span>
                  <span class="ham-arrow"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                </button>
              </li>
            @endforeach
            <li>
              <button type="button" class="ham-link" data-ham-open="collection-price">
                <span class="ham-link-text">By Price</span>
                <span class="ham-arrow"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
              </button>
            </li>
            <li><a href="{{ route('products') }}">Shop All Products &rarr;</a></li>
          </ul>
        </div>

        <div class="ham-view" data-ham-view="collection-occasion" data-ham-title="Shop by Collection"
          aria-hidden="true">
          <div class="ham-head">
            <h3 class="ham-title">By Occasions</h3>
          </div>
          <ul class="ham-list ham-list--sub">
            @foreach ($navOccasions as $o)
              <li><a href="{{ route('products', ['occasion' => [$o->id]]) }}">{{ $o->title }}</a></li>
            @endforeach
          </ul>
        </div>

        @foreach ($navAttributes as $attr)
          <div class="ham-view" data-ham-view="collection-attr-{{ $attr->id }}" data-ham-title="Shop by Collection"
            aria-hidden="true">
            <div class="ham-head">
              <h3 class="ham-title">By {{ $attr->name }}</h3>
            </div>
            <ul class="ham-list ham-list--sub">
              @foreach ($attr->values as $v)
                <li><a href="{{ route('products', ['attr' => [$attr->id => [$v->id]]]) }}">{{ $v->value ?? $v->name }}</a>
                </li>
              @endforeach
            </ul>
          </div>
        @endforeach

        <div class="ham-view" data-ham-view="collection-price" data-ham-title="Shop by Collection" aria-hidden="true">
          <div class="ham-head">
            <h3 class="ham-title">By Price</h3>
          </div>
          <ul class="ham-list ham-list--sub">
            @foreach ($navPriceRanges as [$label, $pMin, $pMax])
              <li><a
                  href="{{ route('products', array_filter(['price_min' => $pMin, 'price_max' => $pMax])) }}">{{ $label }}</a>
              </li>
            @endforeach
          </ul>
        </div>

        <!-- EXPLORE WHAT'S TRENDING -->
        <div class="ham-view" data-ham-view="trending" data-ham-title="Explore What's Trending" aria-hidden="true">
          <div class="ham-head">
            <h3 class="ham-title">Explore What's Trending</h3>
          </div>
          <ul class="ham-list ham-list--sub">
            @foreach ($navCollections as $c)
              <li><a href="{{ route('products', ['collection' => [$c->id]]) }}">{{ $c->name }}</a></li>
            @endforeach
          </ul>
        </div>
      </div>

      <div class="ham-bottom">
        <div class="ham-social">
          @foreach ($general->socialLinks() as $s)
            <a href="{{ $s['url'] }}" target="_blank" rel="noopener" title="{{ $s['label'] }}"
              aria-label="{{ $s['label'] }}"><i class="{{ $s['icon'] }}"></i></a>
          @endforeach
        </div>

        <a href="{{ route('products', ['sort' => 'newest']) }}" class="btn btn-primary header-cta">
          <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
          Shop New Arrivals
        </a>
      </div>
    </div>
  </div>

  @guest('customer')
    <!-- ===================== LOGIN POP ===================== -->
    <div class="model login-pop">
      <button class="close" type="button">
        <p>Close</p>
        <svg width="20" height="20" viewBox="0 0 26 26" fill="none">
          <path d="M0.5 0.5L25.5 25.5M0.5 25.5L25.5 0.5" stroke="black" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
      </button>

      <div class="model-body">
        <a href="javascript:void(0);" class="pop-logo" aria-label="Orizaa Home">
          <img src="{{ $general->footer_logo_url }}" alt="{{ $general->site_name ?: 'Orizaa in Style' }}" />
        </a>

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
          <!-- LOGIN -->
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
              <button type="submit" class="btn btn-primary pop-submit">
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

          <!-- CREATE ACCOUNT -->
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
              <button type="submit" class="btn btn-primary pop-submit">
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

  <!-- ===================== QUICK VIEW POP ===================== -->
  <div class="model product-view-pop">
    <div class="model-body">
      <button class="close close-btn" type="button" aria-label="Close quick view">
        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
      </button>

      <div class="pvp-grid">
        <div class="pvp-visual">
          <img src="" alt="" id="pvpImg" />
          <span class="pvp-badge" id="pvpBadge" style="display:none"></span>
        </div>

        <div class="pvp-content">
          <div class="pvp-meta">
            <span class="pvp-cat" id="pvpCat"></span>
            <span class="pvp-rate" id="pvpRate" style="display:none"><i class="fa-solid fa-star"></i>
              <span></span></span>
          </div>

          <h4 class="pvp-title" id="pvpTitle">Loading...</h4>

          <div class="pvp-price">
            <span class="price-now" id="pvpPrice"></span>
            <del class="price-old" id="pvpOld"></del>
            <span class="price-off" id="pvpOff"></span>
          </div>

          <p class="pvp-desc" id="pvpDesc"></p>

          <div id="pvpOptions"></div>
          <p class="info-stock" id="pvpStock" style="margin:8px 0"></p>

          <div class="pvp-actions">
            <div class="pvp-qty qty">
              <button type="button" class="pvp-minus" aria-label="Decrease quantity"><i
                  class="fa-solid fa-minus"></i></button>
              <input type="text" id="pvpQty" class="qty-input" value="1" readonly />
              <button type="button" class="pvp-plus" aria-label="Increase quantity"><i
                  class="fa-solid fa-plus"></i></button>
            </div>
            <button type="button" class="btn btn-outline-black pvp-cart" id="pvpCart">Add to Cart</button>
          </div>

          <button type="button" class="btn btn-primary pvp-buy" id="pvpBuy">
            Buy Now <i class="fa-solid fa-arrow-right-long"></i>
          </button>
          <a href="#" id="pvpFull" style="display:block;text-align:center;margin-top:10px">View full details</a>
        </div>
      </div>
    </div>
  </div>

  @if ($offerModal->isVisible())
    <!-- ===================== OFFER POP ===================== -->
    <div class="model offer-pop">
      <div class="model-body">
        <button class="close close-btn" type="button" aria-label="Close offer">
          <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>

        <div class="op-grid">
          <div class="op-visual">
            <img src="{{ $offerModal->image_url ?: asset('assets/images/new/offer.png') }}" alt="{{ $offerModal->title }}"
              loading="lazy" />
          </div>

          <div class="op-content">
            @if ($offerModal->sub_title)
              <span class="op-eyebrow">{{ $offerModal->sub_title }}</span>
            @endif
            <h4 class="op-title">{{ $offerModal->title }}</h4>
            @if ($offerModal->short_content)
              <p class="op-desc">{{ $offerModal->short_content }}</p>
            @endif

            @if ($offerModal->coupon_text || $offerModal->coupon_sub_text)
              <div class="op-price">
                <span class="op-save">{{ $offerModal->coupon_text }}</span>
                <span class="op-min">{{ $offerModal->coupon_sub_text }}</span>
              </div>
            @endif

            @if ($offerModal->coupon_code)
              <div class="op-coupon">
                <span class="op-label">Use Coupon Code</span>
                <div class="op-code-box">
                  <span class="op-code">{{ $offerModal->coupon_code }}</span>
                  <button type="button" class="op-copy coupon-copy" data-code="{{ $offerModal->coupon_code }}">
                    <span>Copy Code</span>
                  </button>
                </div>
              </div>
            @endif

            @if (count($offerModal->terms_list))
              <ul class="op-points">
                @foreach ($offerModal->terms_list as $term)
                  <li><i class="fa-solid fa-check"></i> {{ $term }}</li>
                @endforeach
              </ul>
            @endif

            <div class="op-btns">
              <a href="{{ $offerModal->button_link ?: route('products') }}" class="btn btn-primary">
                {{ $offerModal->button_text ?: 'Shop Now' }} <i class="fa-solid fa-arrow-right-long"></i>
              </a>
              <a href="{{ route('products') }}" class="btn btn-outline-primary">View All Offers</a>
            </div>

            <p class="op-note">*Terms &amp; conditions apply.</p>
          </div>
        </div>
      </div>
    </div>
  @endif

  <div class="model video-pop">
    <div class="model-body">
      <button class="close-video close">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M0.75 0.75L23.25 23.25M0.75 23.25L23.25 0.75" stroke="black" stroke-linecap="round"
            stroke-linejoin="round" />
        </svg>
      </button>

      <iframe id="iframe1" allow="autoplay; fullscreen" src=""></iframe>
    </div>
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

  <script src="https://cdnjs.cloudflare.com/ajax/libs/glightbox/3.3.0/js/glightbox.min.js"></script>
  <!-- ================= Swiper ================= -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.min.js"></script>

  <!-- ================= Project JS ================= -->
  <script src="{{ asset('assets/js/animate.js') }}"></script>
  <script src="{{ asset('assets/js/fancybox.js') }}"></script>
  <script src="{{ asset('assets/js/function.js') }}"></script>
  <script src="{{ asset('assets/js/main.js') }}"></script>

  <script>
    window.SHOP = {
      csrf: "{{ csrf_token() }}",
      urls: {
        cart: "{{ route('cart.add') }}",
        cartPage: "{{ route('cart') }}",
        wishlist: "{{ route('wishlist.toggle') }}",
        quick: "{{ route('product.quick', ['product' => '__ID__']) }}"
      }
    };
  </script>
  <script src="{{ asset('assets/js/shop-actions.js') }}"></script>
  @guest('customer')
    <script>
      $(function () {
        var URL = {
          login: "{{ route('checkout.ajax-login') }}",
          register: "{{ route('checkout.ajax-register') }}",
          google: "{{ route('user.google.login') }}"
        };
        var csrf = function () { return $('meta[name="csrf-token"]').attr("content"); };
        var notify = function (type, title, text) {
          if (typeof window.showToast === "function") window.showToast(title, text || "", type);
          else window.alert((title ? title + ": " : "") + (text || ""));
        };
        var failMessage = function (xhr) {
          var j = xhr.responseJSON || {};
          if (j.errors) return j.errors[Object.keys(j.errors)[0]][0];
          if (j.message) return j.message;
          if (xhr.status === 419) return "Your session expired. Please refresh the page.";
          if (xhr.status === 429) return "Too many attempts. Please try again in a minute.";
          return "Something went wrong. Please try again.";
        };

        // forms: login / create account (bubble phase; the payment page captures first while an order is waiting)
        $(document).on("submit", ".login-pop form.pop-form", function (e) {
          e.preventDefault();
          var $form = $(this);
          if ($form.data("busy")) return;

          var isReg = $form.closest(".tabs").data("tab") === "pop-register";
          var url, data, title = isReg ? "Create account" : "Login";

          if (isReg) {
            data = {
              name: $.trim($form.find('[name="full_name"]').val()),
              email: $.trim($form.find('[name="email"]').val()),
              mobile: $.trim($form.find('[name="mobile"]').val()),
              alternate_mobile: $.trim($form.find('[name="alternate_mobile"]').val()),
              password: $form.find('[name="password"]').val(),
              password_confirmation: $form.find('[name="password_confirmation"]').val()
            };
            if (!data.name || !data.email || !data.mobile) return notify("error", title, "Please fill in your name, email and mobile number.");
            if (data.password.length < 8) return notify("error", title, "Password must be at least 8 characters.");
            if (data.password !== data.password_confirmation) return notify("error", title, "Password and confirm password do not match.");
            if (!data.alternate_mobile) delete data.alternate_mobile;
            url = URL.register;
          } else {
            data = { login_id: $.trim($form.find('[name="login_id"]').val()), password: $form.find('[name="password"]').val() };
            if (!data.login_id || !data.password) return notify("error", title, "Please enter your email / mobile and password.");
            url = URL.login;
          }

          var $btn = $form.find(".pop-submit").prop("disabled", true);
          $form.data("busy", true);

          $.ajax({ url: url, type: "POST", dataType: "json", data: data, headers: { "X-CSRF-TOKEN": csrf(), "Accept": "application/json" } })
            .done(function (r) {
              if (!r.success) return notify("error", title, r.message);
              window.location.reload(); // header, cart and wishlist now come from the logged-in session
            })
            .fail(function (xhr) { notify("error", title, failMessage(xhr)); })
            .always(function () { $form.data("busy", false); $btn.prop("disabled", false); });
        });

        // Continue with Google: comes back to the same page after login
        $(document).on("click", ".login-pop .pop-google", function () {
          window.location.href = URL.google + "?redirect=" + encodeURIComponent(window.location.href);
        });

        // /user/login and /user/register redirect back with a flash; open the popup on the right tab
        @if (session('open_auth'))
          $('.login-pop .tab-nav li[data-tab="pop-{{ session('open_auth') === 'register' ? 'register' : 'login' }}"]').trigger("click");
          $('[data-model=".login-pop"]').first().trigger("click");
        @endif
      });
    </script>
  @endguest
  <script>
    $(function () {
      var $input = $('.searchInput');
      if (!$input.length) return;

      var $box = $input.closest('.formField'),
        $list = $box.find('.res-list'),
        $title = $box.find('.res-title'),
        $empty = $box.find('.res-empty'),
        $all = $box.find('.res-all'),
        endpoint = "{{ route('search.suggest') }}",
        productsUrl = "{{ route('products') }}",
        timer, xhr, defaultsLoaded = false;

      var esc = function (s) {
        return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
          return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
      };

      var allUrl = function (term) {
        return term ? productsUrl + '?q=' + encodeURIComponent(term) : productsUrl;
      };

      var render = function (res) {
        var term = res.term || '', items = res.items || [];
        $title.text(term ? 'Results for "' + term + '"' : 'Suggestions');
        $all.attr('href', allUrl(term));

        if (!items.length) { $list.empty(); $empty.show(); return; }
        $empty.hide();

        $list.html(items.map(function (p) {
          return '<li><a href="' + esc(p.url) + '">' +
            '<img src="' + esc(p.img) + '" alt="' + esc(p.name) + '" />' +
            '<span class="res-text"><b>' + esc(p.name) + '</b><small>' + esc(p.sub) + '</small></span>' +
            '<span class="res-price">' + esc(p.price) + '</span>' +
            '</a></li>';
        }).join(''));
      };

      var load = function (term) {
        if (xhr) xhr.abort();
        xhr = $.getJSON(endpoint, { q: term }).done(render);
      };

      $input.on('focus', function () {
        if (!defaultsLoaded && !$.trim($input.val())) { defaultsLoaded = true; load(''); }
      });

      $input.on('input', function () {
        clearTimeout(timer);
        var term = $.trim($input.val());
        timer = setTimeout(function () { load(term); }, 250);
      });

      $input.on('keydown', function (e) {
        if (e.key === 'Enter') {
          e.preventDefault();
          var term = $.trim($input.val());
          if (term) window.location.href = allUrl(term);
        }
      });
    });
  </script>
  @stack('scripts')
  @include('layouts.tracking-body-bottom')

</body>

</html>