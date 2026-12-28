@extends('layouts.app')
@section('title', 'About Us | Mobile Accessories & Mobile Covers')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/about/about.css') }}">
@endpush

@section('content')


  <section class="comman-banner">
    <div class="container">
      <ul class="crumb">
        <li><a href="{{ route('home') }}">Home</a></li>
        <li><i class="fa-solid fa-chevron-right"></i></li>
        <li class="current">About Us</li>
      </ul>

      <div class="banner-grid">
        <div class="banner-content">
          <p class="eyebrow">Get to Know Goolie</p>

          <h1>
            More Than Accessories. <br />
            <span>A Better Everyday Mobile Experience.</span>
          </h1>

          <p class="banner-text">
            At Goolie, we bring together mobile accessories and stylish
            phone covers designed to complement your everyday life. From
            staying connected to expressing your personal style, we're here
            to make your mobile experience better.
          </p>

          <div class="banner-btns">
            <a href="all-product-listing.html" class="btn btn-black">Explore Our Collection</a>
            <a href="#about-story" class="btn btn-outline-black">Get to Know Us</a>
          </div>
        </div>

        <div class="banner-visual">
          <span class="banner-panel"></span>
          <img src="{{ asset('assets/images/home/banner-hero.png') }}" alt="Goolie mobile accessories and covers" />
          <span class="banner-tag"><i class="fa-solid fa-bolt"></i>Made for Everyday</span>
        </div>
      </div>
    </div>
  </section>

  <section class="about-secA" id="about-story">
    <div class="container">
      <div class="os-grid">
        <div class="os-pic">
          <div class="os-arch">
            <img src="{{ asset('assets/images/home/comman3.png') }}" alt="Goolie mobile accessories in everyday life" loading="lazy" />
          </div>

          <span class="os-chip"><i class="fa-solid fa-bolt"></i>Made for Everyday</span>

          <div class="os-card">
            <small>A brand by</small>
            <div class="os-logos">
              <img src="{{ asset('assets/images/logo.png') }}" alt="Goolie" loading="lazy" />
              <span class="os-x">×</span>
              <img src="{{ asset('assets/images/logo2.png') }}" alt="Shyamo Digital" loading="lazy" />
            </div>
          </div>
        </div>

        <div class="os-right">
          <div class="heading">
            <span>Our Story</span>
            <h3>A Simple Idea. <span>A Connected Everyday.</span></h3>
          </div>

          <p class="os-lead">
            Goolie is built around a simple idea: the accessories we use
            every day should make our mobile experience more convenient,
            expressive and enjoyable.
          </p>

          <div class="os-text">
            <p>
              From everyday charging essentials to wireless audio and mobile
              covers, Goolie brings different mobile needs together in one
              place.
            </p>
            <p>
              We aim to make discovering the right accessories easier while
              bringing together products that fit different devices,
              preferences and everyday routines.
            </p>
          </div>

          <ul class="os-pillars">
            <li>
              <span class="os-ico"><i class="fa-solid fa-bolt"></i></span>
              <h4>Charging</h4>
              <p>Everyday essentials</p>
            </li>
            <li>
              <span class="os-ico"><i class="fa-solid fa-headphones"></i></span>
              <h4>Wireless Audio</h4>
              <p>Music and calls</p>
            </li>
            <li>
              <span class="os-ico"><i class="fa-solid fa-mobile-screen-button"></i></span>
              <h4>Mobile Covers</h4>
              <p>Fit and style</p>
            </li>
          </ul>

          <div class="os-foot">
            <a href="all-product-listing.html" class="btn btn-black">Explore Our Collection</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="about-secB">
    <div class="container">
      <div class="co-grid">
        <div class="co-left">
          <div class="heading">
            <span>The Company Behind the Brand</span>
            <h3>
              Powered by Shyamo Digital.
              <span>Created for Everyday Needs.</span>
            </h3>
            <p>
              Goolie is the consumer-facing mobile accessories brand backed
              by Shyamo Digital. Together, the focus is on building a
              convenient online destination for discovering mobile
              accessories and covers.
            </p>
          </div>

          <ul class="co-list">
            <li>
              <em>01</em>
              <div>
                <h4>Goolie</h4>
                <p>Consumer Brand</p>
              </div>
            </li>
            <li>
              <em>02</em>
              <div>
                <h4>Shyamo Digital</h4>
                <p>Parent Company</p>
              </div>
            </li>
          </ul>

          <div class="co-foot">
            <p class="co-note">
              Two identities, <span>one brand relationship.</span>
            </p>
            <a href="all-product-listing.html" class="btn btn-black">Discover Goolie</a>
          </div>
        </div>

        <div class="co-visual">
          <div class="co-arch co-goolie">
            <span class="co-num">01</span>
            <span class="co-logo">
              <img src="{{ asset('assets/images/logo2.png') }}" alt="Goolie" loading="lazy" />
            </span>
            <span class="co-role">Consumer Brand</span>
            <h4>Goolie</h4>
          </div>

          <span class="co-node" aria-hidden="true"><i class="fa-solid fa-link"></i></span>

          <div class="co-arch co-shyamo">
            <span class="co-num">02</span>
            <span class="co-logo">
              <img src="{{ asset('assets/images/logo.png') }}" alt="Shyamo Digital" loading="lazy" />
            </span>
            <span class="co-role">Parent Company</span>
            <h4>Shyamo Digital</h4>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="about-secC">
    <div class="container">
      <div class="heading">
        <span>Our Purpose</span>
        <h3>Making Everyday Mobile Life <span>More Convenient.</span></h3>
        <p>
          Our purpose is to bring useful mobile essentials and personal
          style together, helping people find accessories that suit their
          devices and daily needs.
        </p>
      </div>

      <div class="swiper-wrap">
        <div class="swiper commanSlider" data-mob="1.3" data-sm="2.3" data-lg="3.3" data-xl="4">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <article class="pp-card">
                <span class="pp-ico"><i class="fa-solid fa-bolt"></i></span>
                <h4>Everyday Convenience</h4>
                <p>Accessories for the moments that keep you connected.</p>
              </article>
            </div>

            <div class="swiper-slide">
              <article class="pp-card">
                <span class="pp-ico"><i class="fa-solid fa-wand-magic-sparkles"></i></span>
                <h4>Personal Expression</h4>
                <p>Covers and styles that complement your device.</p>
              </article>
            </div>

            <div class="swiper-slide">
              <article class="pp-card">
                <span class="pp-ico"><i class="fa-solid fa-magnifying-glass"></i></span>
                <h4>Easy Discovery</h4>
                <p>A simpler way to explore mobile essentials.</p>
              </article>
            </div>

            <div class="swiper-slide">
              <article class="pp-card">
                <span class="pp-ico"><i class="fa-solid fa-mobile-screen-button"></i></span>
                <h4>Right Fit</h4>
                <p>Accessories that suit your device and daily needs.</p>
              </article>
            </div>
          </div>
        </div>

        <div class="swiper-group">
          <button type="button" class="btn-prev" aria-label="Previous">
            <i class="fa-solid fa-chevron-left"></i>
          </button>
          <button type="button" class="btn-next" aria-label="Next">
            <i class="fa-solid fa-chevron-right"></i>
          </button>
        </div>
      </div>
    </div>
  </section>

  <section class="about-secD">
    <div class="container">
      <div class="wo-grid">
        <div class="wo-pic">
          <img src="{{ asset('assets/images/home/comman5.png') }}" alt="Mobile accessories and covers" loading="lazy" />
        </div>

        <div class="wo-content">
          <div class="heading">
            <span>What We Offer</span>
            <h3>
              Everything Your Mobile Needs, <span>in One Place.</span>
            </h3>
            <p>
              Explore a collection of mobile accessories and covers made for
              different everyday needs, devices and preferences.
            </p>
          </div>

          <div class="swiper-wrap">
            <div class="swiper commanSlider" data-mob="2.2" data-sm="3.2" data-lg="3.3" data-xl="4">
              <div class="swiper-wrapper">
                <div class="swiper-slide">
                  <div class="wo-item">
                    <span class="wo-ico"><i class="fa-solid fa-plug"></i></span>
                    <h5>Chargers &amp; Adapters</h5>
                  </div>
                </div>

                <div class="swiper-slide">
                  <div class="wo-item">
                    <span class="wo-ico"><i class="fa-solid fa-headphones"></i></span>
                    <h5>Earbuds &amp; Earphones</h5>
                  </div>
                </div>

                <div class="swiper-slide">
                  <div class="wo-item">
                    <span class="wo-ico"><i class="fa-solid fa-charging-station"></i></span>
                    <h5>Charging Cables</h5>
                  </div>
                </div>

                <div class="swiper-slide">
                  <div class="wo-item">
                    <span class="wo-ico"><i class="fa-solid fa-layer-group"></i></span>
                    <h5>Other available accessories</h5>
                  </div>
                </div>

                <div class="swiper-slide">
                  <div class="wo-item">
                    <span class="wo-ico"><i class="fa-solid fa-wand-magic-sparkles"></i></span>
                    <h5>Stylish Covers</h5>
                  </div>
                </div>

                <div class="swiper-slide">
                  <div class="wo-item">
                    <span class="wo-ico"><i class="fa-solid fa-mobile-screen-button"></i></span>
                    <h5>Transparent Cases</h5>
                  </div>
                </div>

                <div class="swiper-slide">
                  <div class="wo-item">
                    <span class="wo-ico"><i class="fa-solid fa-palette"></i></span>
                    <h5>Printed Covers</h5>
                  </div>
                </div>

                <div class="swiper-slide">
                  <div class="wo-item">
                    <span class="wo-ico"><i class="fa-solid fa-shield-halved"></i></span>
                    <h5>Protective Cases</h5>
                  </div>
                </div>
              </div>
            </div>

            <div class="swiper-group">
              <button type="button" class="btn-prev" aria-label="Previous">
                <i class="fa-solid fa-chevron-left"></i>
              </button>
              <button type="button" class="btn-next" aria-label="Next">
                <i class="fa-solid fa-chevron-right"></i>
              </button>
            </div>
          </div>

          <div class="wo-cta">
            <a href="category-listing.html" class="btn btn-black">Explore Accessories</a>
            <a href="category-listing.html" class="btn btn-outline-black">Explore Mobile Covers</a>
          </div>
        </div>
      </div>
    </div>
  </section>
  <section class="about-secH">
    <div class="vm-wrap">
      <ul class="tab-nav vm-nav">
        <li data-tab="vision" class="active">Our Vision</li>
        <li data-tab="mission">Our Mission</li>
      </ul>

      <div class="tab-nav-content">
        <!-- ========== VISION ========== -->
        <div class="tabs active" data-tab="vision">
          <div class="vm-banner">
            <img class="vm-img" src="{{ asset('assets/images/home/banner3.jpg') }}" alt="Goolie mobile accessories in everyday life"
              loading="lazy" />
            <div class="container">
              <div class="vm-content">
                <span class="vm-label">Looking Ahead</span>
                <h3>Building a More Connected Everyday.</h3>
                <p>
                  Our vision is to continue growing Goolie as a convenient
                  destination for mobile accessories and covers, bringing
                  together useful products, thoughtful discovery and a
                  shopping experience that keeps getting better.
                </p>
                <a href="all-product-listing.html" class="btn btn-white">Explore Goolie</a>
              </div>

              <ul class="vm-points">
                <li>
                  <i class="fa-solid fa-bag-shopping"></i>
                  <h4>One Convenient Destination</h4>
                  <p>Mobile accessories and covers in one place.</p>
                </li>
                <li>
                  <i class="fa-solid fa-magnifying-glass"></i>
                  <h4>Thoughtful Discovery</h4>
                  <p>Finding the right product, made simpler.</p>
                </li>
                <li>
                  <i class="fa-solid fa-arrow-trend-up"></i>
                  <h4>Always Getting Better</h4>
                  <p>A shopping experience that keeps improving.</p>
                </li>
              </ul>
            </div>
          </div>
        </div>

        <!-- ========== MISSION ========== -->
        <div class="tabs" data-tab="mission">
          <div class="vm-banner">
            <img class="vm-img" src="{{ asset('assets/images/home/bg.jpg') }}" alt="Mobile accessories and covers from Goolie"
              loading="lazy" />
            <div class="container">
              <div class="vm-content">
                <span class="vm-label">What Drives Us</span>
                <h3>Making Mobile Life Simple and Personal.</h3>
                <p>
                  Our mission is to make discovering mobile accessories and
                  covers simple, clear and enjoyable, with useful products
                  that suit your devices, your style and your daily needs.
                </p>
                <a href="all-product-listing.html" class="btn btn-white">Shop Accessories</a>
              </div>

              <ul class="vm-points">
                <li>
                  <i class="fa-solid fa-bolt"></i>
                  <h4>Useful Everyday Products</h4>
                  <p>
                    Essentials for charging, listening and staying
                    connected.
                  </p>
                </li>
                <li>
                  <i class="fa-solid fa-mobile-screen-button"></i>
                  <h4>The Right Fit</h4>
                  <p>Accessories that suit your smartphone model.</p>
                </li>
                <li>
                  <i class="fa-solid fa-wand-magic-sparkles"></i>
                  <h4>Personal Style</h4>
                  <p>Covers and looks that complement your preferences.</p>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="about-secE">
    <div class="container">
      <div class="heading">
        <span>Our Approach</span>
        <h3>
          Thoughtful Choices. <span>Better Shopping Experiences.</span>
        </h3>
        <p>
          We believe finding the right mobile accessory should feel simple,
          clear and convenient.
        </p>
      </div>

      <div class="swiper-wrap">
        <div class="swiper commanSlider" data-mob="1.2" data-sm="2.2" data-lg="3.2" data-xl="4">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <article class="ap-card">
                <div class="ap-top">
                  <span class="ap-ico"><i class="fa-solid fa-mobile-screen-button"></i></span>
                  <em class="ap-num">01</em>
                </div>
                <div class="ap-info">
                  <h4>Device Compatibility</h4>
                  <p>
                    Helping customers explore products suited to their
                    smartphone models.
                  </p>
                </div>
              </article>
            </div>

            <div class="swiper-slide">
              <article class="ap-card">
                <div class="ap-top">
                  <span class="ap-ico"><i class="fa-solid fa-magnifying-glass"></i></span>
                  <em class="ap-num">02</em>
                </div>
                <div class="ap-info">
                  <h4>Easy Product Discovery</h4>
                  <p>
                    Making it easier to browse accessories by category,
                    brand and budget.
                  </p>
                </div>
              </article>
            </div>

            <div class="swiper-slide">
              <article class="ap-card">
                <div class="ap-top">
                  <span class="ap-ico"><i class="fa-solid fa-headset"></i></span>
                  <em class="ap-num">03</em>
                </div>
                <div class="ap-info">
                  <h4>Customer-Focused Experience</h4>
                  <p>
                    Keeping convenience and helpful information at the
                    centre of shopping.
                  </p>
                </div>
              </article>
            </div>

            <div class="swiper-slide">
              <article class="ap-card">
                <div class="ap-top">
                  <span class="ap-ico"><i class="fa-solid fa-bag-shopping"></i></span>
                  <em class="ap-num">04</em>
                </div>
                <div class="ap-info">
                  <h4>Everyday Essentials</h4>
                  <p>
                    Bringing useful mobile products and personal style
                    together.
                  </p>
                </div>
              </article>
            </div>
          </div>
        </div>

        <div class="swiper-group">
          <button type="button" class="btn-prev" aria-label="Previous">
            <i class="fa-solid fa-chevron-left"></i>
          </button>
          <button type="button" class="btn-next" aria-label="Next">
            <i class="fa-solid fa-chevron-right"></i>
          </button>
        </div>
      </div>
    </div>
  </section>

  <section class="about-secF">
    <div class="container">
      <div class="wc-grid">
        <div class="wc-pic">
          <img src="{{ asset('assets/images/home/comman4.png') }}" alt="Person using a smartphone with Goolie accessories"
            loading="lazy" />
          <span class="wc-logo">
            <img src="{{ asset('assets/images/logo2.png') }}" alt="Goolie" loading="lazy" />
          </span>
          <span class="wc-chip"><i class="fa-solid fa-bolt"></i>The Goolie Difference</span>
        </div>

        <div class="wc-right">
          <div class="heading">
            <span>The Goolie Difference</span>
            <h3>Why Make Goolie <span>Your Everyday Choice?</span></h3>
            <p>
              A shopping experience designed around the products you use,
              the devices you own and the convenience you expect.
            </p>
          </div>

          <ul class="wc-list">
            <li class="wc-item">
              <span class="wc-ico"><i class="fa-solid fa-bolt"></i></span>
              <div class="wc-text">
                <h4>Accessories for Every Day</h4>
                <p>
                  Explore essentials for charging, listening and staying
                  connected.
                </p>
              </div>
              <em>01</em>
            </li>

            <li class="wc-item">
              <span class="wc-ico"><i class="fa-solid fa-wand-magic-sparkles"></i></span>
              <div class="wc-text">
                <h4>Style That Fits You</h4>
                <p>Find mobile covers that complement your preferences.</p>
              </div>
              <em>02</em>
            </li>

            <li class="wc-item">
              <span class="wc-ico"><i class="fa-solid fa-magnifying-glass"></i></span>
              <div class="wc-text">
                <h4>Shop with Clarity</h4>
                <p>
                  Explore product information and compatibility before
                  choosing.
                </p>
              </div>
              <em>03</em>
            </li>

            <li class="wc-item">
              <span class="wc-ico"><i class="fa-solid fa-bag-shopping"></i></span>
              <div class="wc-text">
                <h4>Convenient Shopping</h4>
                <p>Discover, compare and shop from one destination.</p>
              </div>
              <em>04</em>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <section class="about-secG">
    <div class="container">
      <div class="heading">
        <span>Shopping Made Simple</span>
        <h3>From Discovery to Delivery, <span>Made Easy.</span></h3>
        <p>
          Finding the right mobile accessory shouldn't be complicated.
          Explore, choose and shop with a simple online experience.
        </p>
      </div>

      <ul class="hw-list">
        <li class="hw-step">
          <span class="hw-ico"><i class="fa-solid fa-compass"></i></span>
          <small>Step 01</small>
          <h4>Discover</h4>
          <p>Browse mobile accessories and covers that match your needs.</p>
        </li>

        <li class="hw-step">
          <span class="hw-ico"><i class="fa-solid fa-circle-check"></i></span>
          <small>Step 02</small>
          <h4>Choose</h4>
          <p>
            Check product details, variants and smartphone compatibility.
          </p>
        </li>

        <li class="hw-step">
          <span class="hw-ico"><i class="fa-solid fa-cart-shopping"></i></span>
          <small>Step 03</small>
          <h4>Order</h4>
          <p>
            Add your favourites to the cart and complete your purchase
            securely.
          </p>
        </li>

        <li class="hw-step">
          <span class="hw-ico"><i class="fa-solid fa-truck-fast"></i></span>
          <small>Step 04</small>
          <h4>Receive</h4>
          <p>
            Track your order and receive your products at your doorstep.
          </p>
        </li>
      </ul>
    </div>
  </section>

  <section class="about-secI">
    <div class="container">
      <div class="fd-grid">
        <div class="fd-content">
          <div class="heading">
            <span>Meet the Founder</span>
            <h3>The Person Behind <span>Goolie.</span></h3>
            <p>
              Goolie started with a simple belief: everyday mobile
              accessories should be easy to find, easy to trust and a
              pleasure to use.
            </p>
          </div>

          <blockquote class="fd-quote">
            <i class="fa-solid fa-quote-left"></i>
            <p>
              We want every customer to find the right accessory for their
              device without confusion, and to enjoy the experience of
              shopping with us.
            </p>
          </blockquote>

          <ul class="fd-values">
            <li><i class="fa-solid fa-bolt"></i>Everyday Convenience</li>
            <li>
              <i class="fa-solid fa-wand-magic-sparkles"></i>Personal Style
            </li>
            <li><i class="fa-solid fa-headset"></i>Customer First</li>
          </ul>

          <div class="fd-foot">
            <div class="fd-sign">
              <strong>Founder Name</strong>
              <small>Founder, Shyamo Digital</small>
            </div>
            <a href="all-product-listing.html" class="btn btn-black">Explore Goolie</a>
          </div>
        </div>

        <div class="fd-pic">
          <div class="fd-arch">
            <img src="{{ asset('assets/images/home/comman3.png') }}" alt="Founder of Goolie" loading="lazy" />
          </div>
          <div class="fd-card">
            <small>Founder</small>
            <strong>Founder Name</strong>
            <span>Shyamo Digital</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="comman-cta">
    <div class="container">
      <div class="cta-box">
        <div class="heading">
          <span>Still Need Help?</span>
          <h3>We Would Love to <br /><span>Hear from You</span></h3>
          <p>Our support team is here to help with your questions.</p>
        </div>

        <div class="cta-btns">
          <a href="contact.html#contact-form" class="btn btn-white">
            <i class="fa-solid fa-headset" aria-hidden="true"></i>
            Contact Our Team
          </a>
          <a href="shop.html" class="btn btn-outline-white">
            <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
            Explore Collection
          </a>
        </div>

        <ul class="cta-points">
          <li>Product &amp; compatibility help</li>
          <li>Order &amp; delivery support</li>
          <li>Returns &amp; replacements</li>
        </ul>
      </div>
    </div>
  </section>

@endsection

@push('scripts')

  <script>
    $(window).on("load", function () {
      setInterval(function () {
        $("header").addClass("header-fixed");
      }, 100);
    });
  </script>

@endpush