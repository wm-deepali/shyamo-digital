<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title', $general->site_name ?: 'Shyamo Digital')</title>
  @if ($general->favicon_url)
    <link rel="icon" href="{{ $general->favicon_url }}">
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
    $brand = $general->brand_name ?: 'Goolie';
    $social = $general->socialLinks();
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
              @foreach ($announcements as $a)
                <div class="swiper-slide">
                  <p>
                    @if ($a->link)
                      <a href="{{ $a->link }}">{{ $a->title }}</a>
                    @else
                      {{ $a->title }}
                    @endif
                  </p>
                </div>
              @endforeach
            </div>
          </div>
          <div class="top-right">
            <ul class="top-social">
              @foreach ($social as $s)
                <li><a href="{{ $s['url'] }}" target="_blank" rel="noopener" aria-label="{{ $s['label'] }}"><i
                      class="{{ $s['icon'] }}"></i></a></li>
              @endforeach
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
              <a href="{{ route('home') }}" class="logo"><img src="{{ $general->brand_logo_url }}" alt="{{ $brand }}"
                  title="{{ $brand }}" /></a>
            </div>
            <span class="sd-logo"><img src="{{ $general->header_logo_url }}" alt="{{ $general->site_name }}" /></span>
          </div>

          <div class="colB">
            <form class="search-form formField" action="{{ url('products') }}" method="get" autocomplete="off">
              <svg class="s-ico" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor"
                stroke-width="1.6">
                <circle cx="11" cy="11" r="7.5" />
                <path d="M16.5 16.5L21 21" />
              </svg>
              <input type="text" name="q" class="searchInput" value="{{ request('q') }}"
                placeholder="Search chargers, earbuds, covers & more..." autocomplete="off" />
              <button type="submit" class="search-submit" aria-label="Search">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.6">
                  <circle cx="11" cy="11" r="7.5" />
                  <path d="M16.5 16.5L21 21" />
                </svg>
              </button>
              <div class="search-results">
                <ul class="res-list"></ul>
                <p class="res-empty" style="display:none">No products found. Try another keyword or phone model.</p>
                <div class="res-all"><a href="{{ url('products') }}">View all results</a></div>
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

              @auth('customer')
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
              @endauth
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
            <a href="{{ url('products') }}">
              Shop All
              <svg class="chev" viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor"
                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 9l6 6 6-6" />
              </svg>
            </a>
            <div class="mega-menu">
              <div class="mega-inner">
                <div class="mega-cats">
                  @foreach ($shopMenu as $col)
                    <div class="mega-col">
                      <h4><a href="{{ $col['url'] }}">{{ $col['name'] }}</a></h4>
                      @if ($col['items']->isNotEmpty())
                        <ul>
                          @foreach ($col['items'] as $item)
                            <li><a href="{{ $item->menu_url ?? url('category/' . $item->slug) }}">{{ $item->name }}</a></li>
                          @endforeach
                        </ul>
                      @endif
                    </div>
                  @endforeach
                </div>
                <a href="{{ url('products') }}" class="mega-feature">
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
          @foreach ($navMenu as $menu)
            @if ($menu['items']->isNotEmpty())
              <li class="hasDrop">
                <a href="{{ $menu['url'] }}">
                  {{ $menu['name'] }}
                  <svg class="chev" viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor"
                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 9l6 6 6-6" />
                  </svg>
                </a>
                <ul class="drop-menu">
                  @foreach ($menu['items'] as $item)
                    <li><a href="{{ $item->menu_url }}">{{ $item->name }}</a></li>
                  @endforeach
                </ul>
              </li>
            @else
              <li><a href="{{ $menu['url'] }}">{{ $menu['name'] }}</a></li>
            @endif
          @endforeach

          <!-- LED TV: single link -->

          <li class="hasMega collection-menu">
            <a href="{{ url('products') }}">
              Shop by Collection
              <svg class="chev" viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor"
                stroke-width="1.8">
                <path d="M6 9l6 6 6-6" />
              </svg>
            </a>
            <div class="mega-menu">
              <div class="mega-inner">
                @foreach ($collectionMenu as $col)
                  <div class="mega-col">
                    <h4>{{ $col['title'] }}</h4>
                    <ul>
                      @foreach ($col['links'] as $item)
                        <li><a href="{{ $item['url'] }}">{{ $item['label'] }}</a></li>
                      @endforeach
                    </ul>
                  </div>
                @endforeach
              </div>
            </div>
          </li>

          @foreach ($navCollections as $c)
            <li><a href="{{ url('products') }}?collection[]={{ $c->slug }}#listingMain">{{ $c->name }}</a></li>
          @endforeach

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
              <a href="{{ route('home') }}" class="foot-logo"><img src="{{ $general->brand_logo_url }}"
                  alt="{{ $brand }}" /></a>
              <span class="foot-sep"></span>
              <span class="foot-logo sd"><img src="{{ $general->footer_logo_url }}"
                  alt="{{ $general->site_name }}" /></span>
            </div>
            <p class="foot-about">{{ $general->footer_description }}</p>

            <ul class="foot-social">
              @foreach ($social as $s)
                <li><a href="{{ $s['url'] }}" target="_blank" rel="noopener" aria-label="{{ $s['label'] }}"><i
                      class="{{ $s['icon'] }}"></i></a></li>
              @endforeach
            </ul>
          </div>

          <div class="foot-col">
            <h4>Shop</h4>
            <ul>
              <li><a href="{{ url('products') }}">Shop All</a></li>
              @foreach ($footerCategories as $category)
                <li><a href="{{ url('category/' . $category->slug) }}">{{ $category->name }}</a></li>
              @endforeach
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
            @if ($general->phone)
              <li><i class="fa-solid fa-phone"></i><a
                  href="tel:{{ preg_replace('/[^\d+]/', '', $general->phone) }}">{{ $general->phone }}</a></li>
            @endif
            @if ($general->support_email)
              <li><i class="fa-regular fa-envelope"></i><a
                  href="mailto:{{ $general->support_email }}">{{ $general->support_email }}</a></li>
            @endif
          </ul>
        </div>

        <div class="bottom-inner">
          <p class="copyright">
            {{ $general->footer_copyright ?: '© ' . date('Y') . ' ' . $brand . '. All Rights Reserved.' }}
          </p>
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
            <img src="{{ $general->brand_logo_url }}" alt="{{ $brand }}" />
          </a>
          <span class="ham-sd">
            <img src="{{ $general->header_logo_url }}" alt="{{ $general->site_name }}" />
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
            @foreach ($navMenu as $menu)
              <li>
                @if ($menu['items']->isNotEmpty())
                  <button type="button" class="ham-link" data-ham-open="menu-{{ $loop->index }}">
                    <span class="ham-link-text">{{ $menu['name'] }}</span>
                    <span class="ham-arrow"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                  </button>
                @else
                  <a href="{{ $menu['url'] }}">{{ $menu['name'] }}</a>
                @endif
              </li>
            @endforeach

            <li>
              <button type="button" class="ham-link" data-ham-open="collection">
                <span class="ham-link-text">Shop by Collection</span>
                <span class="ham-arrow"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
              </button>
            </li>
            @foreach ($navCollections as $c)
              <li><a href="{{ url('products') }}?collection[]={{ $c->slug }}#listingMain">{{ $c->name }}</a></li>
            @endforeach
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

          @foreach ($shopMenu as $col)
            <div class="ham-group">
              <h4 class="ham-cat"><a href="{{ $col['url'] }}">{{ $col['name'] }}</a></h4>
              @if ($col['items']->isNotEmpty())
                <ul class="ham-list ham-list--sub">
                  @foreach ($col['items'] as $item)
                    <li><a href="{{ $item->menu_url ?? url('category/' . $item->slug) }}">{{ $item->name }}</a></li>
                  @endforeach
                </ul>
              @endif
            </div>
          @endforeach

          <ul class="ham-list ham-list--sub">
            <li class="ham-all"><a href="{{ url('products') }}">Explore All Products &rarr;</a></li>
          </ul>
        </div>

        <!-- ========== MOBILE ACCESSORIES (simple list, no sub-sub category) ========== -->
        @foreach ($navMenu as $menu)
          @if ($menu['items']->isNotEmpty())
            <div class="ham-view" data-ham-view="menu-{{ $loop->index }}" data-ham-title="{{ $menu['name'] }}"
              aria-hidden="true">
              <div class="ham-head">
                <h3 class="ham-title">{{ $menu['name'] }}</h3>
              </div>
              <ul class="ham-list ham-list--sub">
                @foreach ($menu['items'] as $item)
                  <li><a href="{{ $item->menu_url }}">{{ $item->name }}</a></li>
                @endforeach
                <li class="ham-all"><a href="{{ $menu['url'] }}">View All &rarr;</a></li>
              </ul>
            </div>
          @endif
        @endforeach

        <div class="ham-view" data-ham-view="collection" data-ham-title="Shop by Collection" aria-hidden="true">
          <div class="ham-head">
            <h3 class="ham-title">Shop by Collection</h3>
          </div>
          <ul class="ham-list">
            @foreach ($collectionMenu as $col)
              <li>
                <button type="button" class="ham-link" data-ham-open="collection-{{ $loop->index }}">
                  <span class="ham-link-text">{{ $col['title'] }}</span>
                  <span class="ham-arrow"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                </button>
              </li>
            @endforeach
          </ul>
        </div>

        @foreach ($collectionMenu as $col)
          <div class="ham-view" data-ham-view="collection-{{ $loop->index }}" data-ham-title="Shop by Collection"
            aria-hidden="true">
            <div class="ham-head">
              <h3 class="ham-title">{{ $col['title'] }}</h3>
            </div>
            <ul class="ham-list ham-list--sub">
              @foreach ($col['links'] as $item)
                <li><a href="{{ $item['url'] }}">{{ $item['label'] }}</a></li>
              @endforeach
            </ul>
          </div>
        @endforeach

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
          @foreach ($social as $s)
            <a href="{{ $s['url'] }}" target="_blank" rel="noopener" aria-label="{{ $s['label'] }}"><i
                class="{{ $s['icon'] }}"></i></a>
          @endforeach
        </div>
        <a href="{{ url('products') }}?sort=newest#listingMain" class="btn btn-black header-cta">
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
          <a href="{{ route('home') }}" class="pop-logo pop-logo-brand" aria-label="{{ $brand }} Home">
            <img src="{{ $general->brand_logo_url }}" alt="{{ $brand }}" />
          </a>
          <span class="pop-logo pop-logo-sd">
            <img src="{{ $general->header_logo_url }}" alt="{{ $general->site_name }}" />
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
      <div class="pvp-ajax"></div>
    </div>
  </div>
  <button type="button" class="pvp-trigger" data-model=".product-view-pop" hidden></button>

  @if ($offerModal->isVisible())
    <div class="model offer-pop">
      <div class="model-body">
        <button class="close close-btn" type="button" aria-label="Close offer">
          <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>

        <div class="op-grid">
          <div class="op-visual">
            <img src="{{ $offerModal->image_url ?? asset('assets/images/home/comman1.png') }}"
              alt="{{ $offerModal->title }}" loading="lazy" />
          </div>

          <div class="op-content">
            @if ($offerModal->sub_title)
              <span class="op-eyebrow">{{ $offerModal->sub_title }}</span>
            @endif

            <h3 class="op-title">{{ $offerModal->title }}</h3>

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

            @if ($offerModal->terms_list)
              <ul class="op-points">
                @foreach ($offerModal->terms_list as $term)
                  <li><i class="fa-solid fa-check"></i> {{ $term }}</li>
                @endforeach
              </ul>
            @endif

            <div class="op-btns">
              <a href="{{ $offerModal->button_link ?: url('products') }}" class="btn btn-black">
                {{ $offerModal->button_text ?: 'Shop Now' }} <i class="fa-solid fa-arrow-right-long"></i>
              </a>
              <a href="{{ url('products') }}?sort=discount#listingMain" class="btn btn-outline-black">View All Offers</a>
            </div>

            <p class="op-note">*Terms &amp; conditions apply.</p>
          </div>
        </div>
      </div>
    </div>
  @endif

  @if ($general->whatsapp_url)
    <div class="fixed-media">
      <a href="{{ $general->whatsapp_url }}" target="_blank" rel="noopener" class="wts" aria-label="Chat on WhatsApp">
        <svg viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
          <path
            d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.8 34.9 56.2 81.2 56.1 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z">
          </path>
        </svg>
      </a>
    </div>
  @endif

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

  @php
    // in pages par login ke baad wahi rehna hai
    $afterLogin = request()->routeIs('checkout', 'cart', 'product.show')
      ? url()->current()
      : route('user.dashboard.index');
  @endphp

  @guest('customer')
    <script>
      $(function () {
        function submitAuth(form, url) {
          var data = { _token: "{{ csrf_token() }}" };
          form.serializeArray().forEach(function (f) { data[f.name] = f.value; });
          if (data.full_name !== undefined) data.name = data.full_name;

          var btn = form.find(".pop-submit").prop("disabled", true);

          $.ajax({ url: url, method: "POST", data: data, headers: { Accept: "application/json" } })
            .done(function () {
              form[0].reset();
              $(".login-pop, .overlay").removeClass("is-open");
              $("body").removeClass("overflow-hidden");
              location.href = @json($afterLogin);
            })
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
          location.href = @json(route('user.google.login', ['redirect' => $afterLogin]));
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
        data: {
          _token: $('meta[name="csrf-token"]').attr("content"),
          product_id: $el.data("id"),
          quantity: $el.attr("data-qty") || 1
        },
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
  <script>
    $(function () {
      var $form = $('.search-form'), $input = $form.find('.searchInput');
      var $list = $form.find('.res-list'), $empty = $form.find('.res-empty');
      var timer, request, lastTerm = null;
      var listUrl = "{{ url('products') }}";

      function load() {
        var term = $input.val().trim();
        if (term === lastTerm) return;
        lastTerm = term;
        if (request) request.abort();

        $form.find('.res-all a').attr('href', listUrl + (term ? '?q=' + encodeURIComponent(term) + '#listingMain' : ''));

        request = $.getJSON("{{ route('search.suggestions') }}", { q: term }, function (items) {
          $list.empty();

          items.forEach(function (p) {
            var $a = $('<a>').attr('href', p.url);
            $('<img alt="">').attr('src', p.image).appendTo($a);
            $('<span class="res-info">')
              .append($('<strong>').text(p.name), $('<small>').text(p.category || ''))
              .appendTo($a);
            $('<span class="res-price">').text(p.price).appendTo($a);
            $('<li>').attr('data-name', term.toLowerCase()).append($a).appendTo($list);
          });

          $empty.toggle(!items.length);
        });
      }

      $input.on('focus', load).on('input', function () {
        clearTimeout(timer);
        timer = setTimeout(load, 300);
      });

      $form.on('submit', function (e) {
        e.preventDefault();
        window.location = listUrl + '?q=' + encodeURIComponent($input.val().trim()) + '#listingMain';
      });
    });
  </script>
  <script>
    (function () {
      var request;

      // capture phase, so old static handlers don't also run
      document.addEventListener("click", function (e) {
        var el = e.target.closest("[data-quick-view], .pvp-thumb, .pvp-qty .qty-minus, .pvp-qty .qty-plus");
        if (!el) return;

        e.preventDefault();
        e.stopPropagation();
        var $el = $(el);

        if ($el.is("[data-quick-view]")) {
          var $box = $(".product-view-pop .pvp-ajax").html('<p style="padding:60px;text-align:center">Loading...</p>');
          $(".pvp-trigger").trigger("click");

          if (request) request.abort();
          request = $.get("{{ url('quick-view') }}/" + $el.data("id"))
            .done(function (html) { $box.html(html); })
            .fail(function (x, status) {
              if (status !== "abort") $box.html('<p style="padding:60px;text-align:center">Could not load this product.</p>');
            });
          return;
        }

        if ($el.hasClass("pvp-thumb")) {
          $(".pvp-main-img").attr("src", $el.data("src"));
          return;
        }

        var $content = $el.closest(".pvp-content");
        var $input = $content.find(".qty-input");
        var qty = parseInt($input.val(), 10) + ($el.hasClass("qty-plus") ? 1 : -1);
        qty = Math.max($input.data("min"), Math.min($input.data("max"), qty));

        $input.val(qty);
        $content.find(".js-add-cart, .js-buy-now").attr("data-qty", qty);

        // slab pricing
        var price = $content.data("base");
        $.each($content.data("slabs"), function (i, s) {
          if (qty >= s.min) price = s.price;
        });

        var mrp = $content.data("mrp");
        $content.find(".price-now").text("₹" + Math.round(price).toLocaleString("en-IN"));
        $content.find(".price-old, .price-off").toggle(mrp > price);
        if (mrp > price) $content.find(".price-off").text(Math.round((mrp - price) / mrp * 100) + "% OFF");
      }, true);
    })();
  </script>
  <script>
    (function () {
      var base = @json(url('/'));
      var pageLoggedIn = @json(auth('customer')->check());

      function status() {
        return fetch(base + '/auth-status?t=' + Date.now(), { cache: 'no-store', credentials: 'same-origin' })
          .then(function (r) { return r.json(); });
      }

      // back karne par page purana ho to reload
      window.addEventListener('pageshow', function (e) {
        var nav = performance.getEntriesByType('navigation')[0];
        if (!e.persisted && nav && nav.type === 'reload') return;

        status().then(function (d) {
          if (d.logged_in !== pageLoggedIn) location.reload();
        });
      });

      // popup kholne se pehle login check
      window.addEventListener('click', function (e) {
        var el = e.target.closest('[data-model=".login-pop"]');
        if (!el || el.dataset.checked) return;

        e.preventDefault();
        e.stopImmediatePropagation();

        function openPopup() {
          el.dataset.checked = '1';
          el.click();
          delete el.dataset.checked;
        }

        status().then(function (d) {
          if (d.logged_in) location.href = base + '/user/dashboard';
          else openPopup();
        }).catch(openPopup);
      }, true);
    })();
  </script>
  @stack('scripts')
  @include('layouts.tracking-body-bottom')

</body>

</html>