@extends('layouts.app')
@section('title', 'Home | Shyamo Digital')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/home/home.css') }}">
@endpush

@section('content')

  <section class="home-banner">
    <div class="container">
      <div class="hb-grid">
        <div class="hb-content">
          <p class="hb-eyebrow">Mobile Accessories &amp; Covers</p>

          <h1>Power Your Everyday. <span>Style Your Device.</span></h1>

          <p class="hb-text">
            Discover smart mobile accessories and stylish phone covers
            designed to keep your everyday connected, protected and looking
            great.
          </p>

          <div class="hb-cta">
            <a href="all-product-listing.html" class="btn btn-black">Shop Accessories</a>
            <a href="category-listing.html" class="btn btn-outline-black">Explore Mobile Covers</a>
          </div>

          <!-- Shipping & returns: client se confirm karne ke baad hi publish karna -->
          <ul class="hb-points">
            <li>Free Shipping above ₹499</li>
            <li>Secure Payments</li>
            <li>Easy Returns</li>
          </ul>
        </div>

        <div class="hb-image">
          <span class="hb-panel"></span>
          <img src="{{ asset('assets/images/home/banner-hero.png')}}" alt="Goolie chargers, earbuds and mobile covers" />
        </div>
      </div>
    </div>
  </section>

  <section class="home-secB">
    <div class="container">
      <div class="heading">
        <span>Explore</span>
        <h2>Shop by <span>Category</span></h2>
        <p>
          Find the right accessories and styles for your everyday mobile
          needs.
        </p>
      </div>

      <div class="swiper-wrap">
        <div class="swiper commanSlider" data-mob="1.3" data-sm="2.3" data-lg="3.3" data-xl="4">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <a href="category-listing.html" class="cat-card">
                <span class="cat-img"><img src="{{ asset('assets/images/home/cat1.jpg')}}" alt="Chargers & Adapters"
                    loading="lazy" /></span>
                <span class="cat-foot">
                  <span class="cat-info">
                    <h4>Chargers &amp; Adapters</h4>
                    <small>Fast Chargers, Wall Adapters</small>
                  </span>
                  <i class="cat-go fa-solid fa-arrow-right"></i>
                </span>
              </a>
            </div>

            <div class="swiper-slide">
              <a href="category-listing.html" class="cat-card">
                <span class="cat-img"><img src="{{ asset('assets/images/home/cat2.jpg')}}" alt="Wireless Earbuds"
                    loading="lazy" /></span>
                <span class="cat-foot">
                  <span class="cat-info">
                    <h4>Wireless Earbuds</h4>
                    <small>Bluetooth Earbuds</small>
                  </span>
                  <i class="cat-go fa-solid fa-arrow-right"></i>
                </span>
              </a>
            </div>

            <div class="swiper-slide">
              <a href="category-listing.html" class="cat-card">
                <span class="cat-img"><img src="{{ asset('assets/images/home/cat3.jpg')}}" alt="Earphones" loading="lazy" /></span>
                <span class="cat-foot">
                  <span class="cat-info">
                    <h4>Earphones</h4>
                    <small>Wired Earphones</small>
                  </span>
                  <i class="cat-go fa-solid fa-arrow-right"></i>
                </span>
              </a>
            </div>

            <div class="swiper-slide">
              <a href="category-listing.html" class="cat-card">
                <span class="cat-img"><img src="{{ asset('assets/images/home/cat4.jpg')}}" alt="Charging Cables"
                    loading="lazy" /></span>
                <span class="cat-foot">
                  <span class="cat-info">
                    <h4>Charging Cables</h4>
                    <small>USB-C, Lightning &amp; more</small>
                  </span>
                  <i class="cat-go fa-solid fa-arrow-right"></i>
                </span>
              </a>
            </div>

            <div class="swiper-slide">
              <a href="category-listing.html" class="cat-card">
                <span class="cat-img"><img src="{{ asset('assets/images/home/cat5.jpg')}}" alt="Power Banks" loading="lazy" /></span>
                <span class="cat-foot">
                  <span class="cat-info">
                    <h4>Power Banks</h4>
                    <small>Portable Charging</small>
                  </span>
                  <i class="cat-go fa-solid fa-arrow-right"></i>
                </span>
              </a>
            </div>

            <div class="swiper-slide">
              <a href="category-listing.html" class="cat-card">
                <span class="cat-img"><img src="{{ asset('assets/images/home/cat6.jpg')}}" alt="Mobile Covers" loading="lazy" /></span>
                <span class="cat-foot">
                  <span class="cat-info">
                    <h4>Mobile Covers</h4>
                    <small>Back Covers &amp; Cases</small>
                  </span>
                  <i class="cat-go fa-solid fa-arrow-right"></i>
                </span>
              </a>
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

      <div class="sb-foot">
        <a href="all-categories.html" class="btn btn-black">View All Categories</a>
      </div>
    </div>
  </section>

  <section class="home-secC">
    <div class="container">
      <div class="heading">
        <span>Perfect Fit</span>
        <h3>Find Accessories for <span>Your Device</span></h3>
        <p>
          Choose your smartphone brand to discover compatible covers and
          accessories.
        </p>
      </div>

      <ul class="tab-nav dv-nav">
        <li data-tab="1" class="active">
          <img src="{{ asset('assets/icon/mobile.svg')}}" alt="" />Apple
        </li>
        <li data-tab="2">
          <img src="{{ asset('assets/icon/mobile.svg')}}" alt="" />Samsung
        </li>
        <li data-tab="3">
          <img src="{{ asset('assets/icon/mobile.svg')}}" alt="" />OnePlus
        </li>
        <li data-tab="4">
          <img src="{{ asset('assets/icon/mobile.svg')}}" alt="" />Xiaomi
        </li>
        <li data-tab="5">
          <img src="{{ asset('assets/icon/mobile.svg')}}" alt="" />Redmi
        </li>
        <li data-tab="6">
          <img src="{{ asset('assets/icon/mobile.svg')}}" alt="" />Vivo
        </li>
        <li data-tab="7">
          <img src="{{ asset('assets/icon/mobile.svg')}}" alt="" />OPPO
        </li>
        <li data-tab="8">
          <img src="{{ asset('assets/icon/mobile.svg')}}" alt="" />Realme
        </li>
        <li data-tab="9">
          <img src="{{ asset('assets/icon/mobile.svg')}}" alt="" />Motorola
        </li>
      </ul>

      <div class="tab-nav-content dv-content">
        <!-- 1 · APPLE -->
        <div class="tabs active" data-tab="1">
          <div class="swiper-wrap">
            <div class="swiper commanSlider" data-mob="2" data-sm="2.4" data-lg="3.4" data-xl="4">
              <div class="swiper-wrapper">
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">16 Series</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/iphone1.png')}}" alt="iPhone 16 Pro Max" loading="lazy" /></span><span
                      class="dv-info"><strong>iPhone 16 Pro Max</strong><small>View compatible covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">16 Series</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/iphone2.png')}}" alt="iPhone 16 Pro" loading="lazy" /></span><span
                      class="dv-info"><strong>iPhone 16 Pro</strong><small>View compatible covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">16 Series</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/iphone3.png')}}" alt="iPhone 16 Plus" loading="lazy" /></span><span
                      class="dv-info"><strong>iPhone 16 Plus</strong><small>View compatible covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">16 Series</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/iphone4.png')}}" alt="iPhone 16" loading="lazy" /></span><span
                      class="dv-info"><strong>iPhone 16</strong><small>View compatible covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">15 Series</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/iphone5.png')}}" alt="iPhone 15 Pro Max" loading="lazy" /></span><span
                      class="dv-info"><strong>iPhone 15 Pro Max</strong><small>View compatible covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">15 Series</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/iphone6.png')}}" alt="iPhone 15 Pro" loading="lazy" /></span><span
                      class="dv-info"><strong>iPhone 15 Pro</strong><small>View compatible covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">15 Series</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/iphone7.png')}}" alt="iPhone 15 Plus" loading="lazy" /></span><span
                      class="dv-info"><strong>iPhone 15 Plus</strong><small>View compatible covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">15 Series</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/iphone8.png')}}" alt="iPhone 15" loading="lazy" /></span><span
                      class="dv-info"><strong>iPhone 15</strong><small>View compatible covers</small></span></a>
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

        <!-- 2 · SAMSUNG -->
        <div class="tabs" data-tab="2">
          <div class="swiper-wrap">
            <div class="swiper commanSlider" data-mob="2" data-sm="2.4" data-lg="3.4" data-xl="4">
              <div class="swiper-wrapper">
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">S Series</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/samsung/galaxy-s24-ultra.png')}}" alt="Galaxy S24 Ultra"
                        loading="lazy" /></span><span class="dv-info"><strong>Galaxy S24 Ultra</strong><small>View
                        compatible covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">S Series</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/samsung/galaxy-s24-plus.png')}}" alt="Galaxy S24+"
                        loading="lazy" /></span><span class="dv-info"><strong>Galaxy S24+</strong><small>View compatible
                        covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">S Series</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/samsung/galaxy-s24.png')}}" alt="Galaxy S24"
                        loading="lazy" /></span><span class="dv-info"><strong>Galaxy S24</strong><small>View compatible
                        covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">S Series</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/samsung/galaxy-s23.png')}}" alt="Galaxy S23"
                        loading="lazy" /></span><span class="dv-info"><strong>Galaxy S23</strong><small>View compatible
                        covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">A Series</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/samsung/galaxy-a55.png')}}" alt="Galaxy A55"
                        loading="lazy" /></span><span class="dv-info"><strong>Galaxy A55</strong><small>View compatible
                        covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">A Series</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/samsung/galaxy-a35.png')}}" alt="Galaxy A35"
                        loading="lazy" /></span><span class="dv-info"><strong>Galaxy A35</strong><small>View compatible
                        covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">A Series</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/samsung/galaxy-a15.png')}}" alt="Galaxy A15"
                        loading="lazy" /></span><span class="dv-info"><strong>Galaxy A15</strong><small>View compatible
                        covers</small></span></a>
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

        <!-- 3 · ONEPLUS -->
        <div class="tabs" data-tab="3">
          <div class="swiper-wrap">
            <div class="swiper commanSlider" data-mob="2" data-sm="2.4" data-lg="3.4" data-xl="4">
              <div class="swiper-wrapper">
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">Flagship</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/oneplus/oneplus-12.png')}}" alt="OnePlus 12"
                        loading="lazy" /></span><span class="dv-info"><strong>OnePlus 12</strong><small>View compatible
                        covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">Flagship</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/oneplus/oneplus-12r.png')}}" alt="OnePlus 12R"
                        loading="lazy" /></span><span class="dv-info"><strong>OnePlus 12R</strong><small>View compatible
                        covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">Flagship</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/oneplus/oneplus-11.png')}}" alt="OnePlus 11"
                        loading="lazy" /></span><span class="dv-info"><strong>OnePlus 11</strong><small>View compatible
                        covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">Nord</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/oneplus/nord-4.png')}}" alt="Nord 4" loading="lazy" /></span><span
                      class="dv-info"><strong>Nord 4</strong><small>View compatible covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">Nord</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/oneplus/nord-ce4.png')}}" alt="Nord CE4" loading="lazy" /></span><span
                      class="dv-info"><strong>Nord CE4</strong><small>View compatible covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">Nord</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/oneplus/nord-ce3.png')}}" alt="Nord CE3" loading="lazy" /></span><span
                      class="dv-info"><strong>Nord CE3</strong><small>View compatible covers</small></span></a>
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

        <!-- 4 · XIAOMI -->
        <div class="tabs" data-tab="4">
          <div class="swiper-wrap">
            <div class="swiper commanSlider" data-mob="2" data-sm="2.4" data-lg="3.4" data-xl="4">
              <div class="swiper-wrapper">
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">Xiaomi</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/xiaomi/xiaomi-14.png')}}" alt="Xiaomi 14"
                        loading="lazy" /></span><span class="dv-info"><strong>Xiaomi 14</strong><small>View compatible
                        covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">Xiaomi</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/xiaomi/xiaomi-13t.png')}}" alt="Xiaomi 13T"
                        loading="lazy" /></span><span class="dv-info"><strong>Xiaomi 13T</strong><small>View compatible
                        covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">Xiaomi</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/xiaomi/xiaomi-13.png')}}" alt="Xiaomi 13"
                        loading="lazy" /></span><span class="dv-info"><strong>Xiaomi 13</strong><small>View compatible
                        covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">Poco</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/xiaomi/poco-x6-pro.png')}}" alt="Poco X6 Pro"
                        loading="lazy" /></span><span class="dv-info"><strong>Poco X6 Pro</strong><small>View compatible
                        covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">Poco</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/xiaomi/poco-f6.png')}}" alt="Poco F6" loading="lazy" /></span><span
                      class="dv-info"><strong>Poco F6</strong><small>View compatible covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">Poco</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/xiaomi/poco-m6.png')}}" alt="Poco M6" loading="lazy" /></span><span
                      class="dv-info"><strong>Poco M6</strong><small>View compatible covers</small></span></a>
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

        <!-- 5 · REDMI -->
        <div class="tabs" data-tab="5">
          <div class="swiper-wrap">
            <div class="swiper commanSlider" data-mob="2" data-sm="2.4" data-lg="3.4" data-xl="4">
              <div class="swiper-wrapper">
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">Note</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/redmi/redmi-note-13-pro-plus.png')}}" alt="Redmi Note 13 Pro+"
                        loading="lazy" /></span><span class="dv-info"><strong>Redmi Note 13 Pro+</strong><small>View
                        compatible covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">Note</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/redmi/redmi-note-13-pro.png')}}" alt="Redmi Note 13 Pro"
                        loading="lazy" /></span><span class="dv-info"><strong>Redmi Note 13 Pro</strong><small>View
                        compatible covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">Note</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/redmi/redmi-note-13.png')}}" alt="Redmi Note 13"
                        loading="lazy" /></span><span class="dv-info"><strong>Redmi Note 13</strong><small>View compatible
                        covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">Number</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/redmi/redmi-13c.png')}}" alt="Redmi 13C" loading="lazy" /></span><span
                      class="dv-info"><strong>Redmi 13C</strong><small>View compatible covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">Number</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/redmi/redmi-12.png')}}" alt="Redmi 12" loading="lazy" /></span><span
                      class="dv-info"><strong>Redmi 12</strong><small>View compatible covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">Number</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/redmi/redmi-a3.png')}}" alt="Redmi A3" loading="lazy" /></span><span
                      class="dv-info"><strong>Redmi A3</strong><small>View compatible covers</small></span></a>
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

        <!-- 6 · VIVO -->
        <div class="tabs" data-tab="6">
          <div class="swiper-wrap">
            <div class="swiper commanSlider" data-mob="2" data-sm="2.4" data-lg="3.4" data-xl="4">
              <div class="swiper-wrapper">
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">V Series</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/vivo/vivo-v40.png')}}" alt="Vivo V40" loading="lazy" /></span><span
                      class="dv-info"><strong>Vivo V40</strong><small>View compatible covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">V Series</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/vivo/vivo-v30.png')}}" alt="Vivo V30" loading="lazy" /></span><span
                      class="dv-info"><strong>Vivo V30</strong><small>View compatible covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">V Series</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/vivo/vivo-v29.png')}}" alt="Vivo V29" loading="lazy" /></span><span
                      class="dv-info"><strong>Vivo V29</strong><small>View compatible covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">Y Series</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/vivo/vivo-y200.png')}}" alt="Vivo Y200" loading="lazy" /></span><span
                      class="dv-info"><strong>Vivo Y200</strong><small>View compatible covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">Y Series</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/vivo/vivo-y100.png')}}" alt="Vivo Y100" loading="lazy" /></span><span
                      class="dv-info"><strong>Vivo Y100</strong><small>View compatible covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">Y Series</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/vivo/vivo-y28.png')}}" alt="Vivo Y28" loading="lazy" /></span><span
                      class="dv-info"><strong>Vivo Y28</strong><small>View compatible covers</small></span></a>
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

        <!-- 7 · OPPO -->
        <div class="tabs" data-tab="7">
          <div class="swiper-wrap">
            <div class="swiper commanSlider" data-mob="2" data-sm="2.4" data-lg="3.4" data-xl="4">
              <div class="swiper-wrapper">
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">Reno</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/oppo/reno-12-pro.png')}}" alt="Reno 12 Pro"
                        loading="lazy" /></span><span class="dv-info"><strong>Reno 12 Pro</strong><small>View compatible
                        covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">Reno</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/oppo/reno-12.png')}}" alt="Reno 12" loading="lazy" /></span><span
                      class="dv-info"><strong>Reno 12</strong><small>View compatible covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">Reno</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/oppo/reno-11.png')}}" alt="Reno 11" loading="lazy" /></span><span
                      class="dv-info"><strong>Reno 11</strong><small>View compatible covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">F Series</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/oppo/oppo-f25-pro.png')}}" alt="OPPO F25 Pro"
                        loading="lazy" /></span><span class="dv-info"><strong>OPPO F25 Pro</strong><small>View compatible
                        covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">A Series</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/oppo/oppo-a79.png')}}" alt="OPPO A79" loading="lazy" /></span><span
                      class="dv-info"><strong>OPPO A79</strong><small>View compatible covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">A Series</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/oppo/oppo-a59.png')}}" alt="OPPO A59" loading="lazy" /></span><span
                      class="dv-info"><strong>OPPO A59</strong><small>View compatible covers</small></span></a>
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

        <!-- 8 · REALME -->
        <div class="tabs" data-tab="8">
          <div class="swiper-wrap">
            <div class="swiper commanSlider" data-mob="2" data-sm="2.4" data-lg="3.4" data-xl="4">
              <div class="swiper-wrapper">
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">Number</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/realme/realme-13-pro-plus.png')}}" alt="Realme 13 Pro+"
                        loading="lazy" /></span><span class="dv-info"><strong>Realme 13 Pro+</strong><small>View
                        compatible covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">Number</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/realme/realme-12-pro.png')}}" alt="Realme 12 Pro"
                        loading="lazy" /></span><span class="dv-info"><strong>Realme 12 Pro</strong><small>View compatible
                        covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">Number</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/realme/realme-12.png')}}" alt="Realme 12"
                        loading="lazy" /></span><span class="dv-info"><strong>Realme 12</strong><small>View compatible
                        covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">Narzo</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/realme/narzo-70-pro.png')}}" alt="Narzo 70 Pro"
                        loading="lazy" /></span><span class="dv-info"><strong>Narzo 70 Pro</strong><small>View compatible
                        covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">Narzo</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/realme/narzo-70x.png')}}" alt="Narzo 70x"
                        loading="lazy" /></span><span class="dv-info"><strong>Narzo 70x</strong><small>View compatible
                        covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">Narzo</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/realme/narzo-n65.png')}}" alt="Narzo N65"
                        loading="lazy" /></span><span class="dv-info"><strong>Narzo N65</strong><small>View compatible
                        covers</small></span></a>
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

        <!-- 9 · MOTOROLA -->
        <div class="tabs" data-tab="9">
          <div class="swiper-wrap">
            <div class="swiper commanSlider" data-mob="2" data-sm="2.4" data-lg="3.4" data-xl="4">
              <div class="swiper-wrapper">
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">Edge</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/motorola/edge-50-pro.png')}}" alt="Edge 50 Pro"
                        loading="lazy" /></span><span class="dv-info"><strong>Edge 50 Pro</strong><small>View compatible
                        covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">Edge</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/motorola/edge-50-fusion.png')}}" alt="Edge 50 Fusion"
                        loading="lazy" /></span><span class="dv-info"><strong>Edge 50 Fusion</strong><small>View
                        compatible covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">Edge</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/motorola/edge-40.png')}}" alt="Edge 40" loading="lazy" /></span><span
                      class="dv-info"><strong>Edge 40</strong><small>View compatible covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">Moto G</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/motorola/moto-g84.png')}}" alt="Moto G84"
                        loading="lazy" /></span><span class="dv-info"><strong>Moto G84</strong><small>View compatible
                        covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">Moto G</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/motorola/moto-g64.png')}}" alt="Moto G64"
                        loading="lazy" /></span><span class="dv-info"><strong>Moto G64</strong><small>View compatible
                        covers</small></span></a>
                </div>
                <div class="swiper-slide">
                  <a href="all-product-listing.html" class="dv-card"><span class="dv-tag">Moto G</span><i
                      class="dv-go fa-solid fa-arrow-up-right"></i><span class="dv-pic"><img
                        src="{{ asset('assets/images/home/devices/motorola/moto-g54.png')}}" alt="Moto G54"
                        loading="lazy" /></span><span class="dv-info"><strong>Moto G54</strong><small>View compatible
                        covers</small></span></a>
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
      </div>

      <div class="dv-foot">
        <a href="all-product-listing.html" class="btn btn-black">View All Devices</a>
      </div>
    </div>
  </section>

  <section class="home-secE">
    <div class="container">
      <div class="heading">
        <span>Best Sellers</span>
        <h3>Customer <span>Favourites</span></h3>
        <p>
          Explore the accessories and essentials customers love the most.
        </p>
      </div>

      <div class="swiper-wrap">
        <div class="swiper commanSlider" data-mob="2" data-sm="2.5" data-lg="3.5" data-xl="4">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <article class="prod_card">
                <div class="pc-media">
                  <span class="pc-badge">Best Seller</span>
                  <div class="pc-actions">
                    <button type="button" class="pc-act wish-btn" aria-label="Add to wishlist">
                      <i class="fa-regular fa-heart"></i>
                    </button>
                    <button type="button" class="pc-act" data-quick-view aria-label="Quick view">
                      <i class="fa-regular fa-eye"></i>
                    </button>
                  </div>
                  <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat1.jpg')}}"
                      alt="Goolie 20W Fast Charger" loading="lazy" /></a>
                </div>
                <div class="pc-body">
                  <div class="pc-meta">
                    <span class="pc-brand">Goolie</span>
                    <span class="pc-rate"><i class="fa-solid fa-star"></i>4.6
                      <small>(1,248)</small></span>
                  </div>
                  <h4 class="pc-name">
                    <a href="product-detail.html">Goolie 20W Fast Charger with Type-C Port</a>
                  </h4>
                  <div class="pc-price">
                    <strong class="price-now">₹499</strong>
                    <del class="price-old">₹799</del>
                    <span class="pc-off">38% OFF</span>
                  </div>
                  <p class="pc-save">You save ₹300</p>
                  <div class="pc-btns">
                    <button type="button" class="pc-cart" data-id="SKU-CHG-20W"
                      data-name="Goolie 20W Fast Charger with Type-C Port" data-toast-title="Added to Cart"
                      data-toast-text="Goolie 20W Fast Charger with Type-C Port has been added to your cart."
                      data-toast-type="success">
                      Add to Cart
                    </button>
                    <a href="product-detail.html" class="pc-buy">Buy Now</a>
                  </div>
                </div>
              </article>
            </div>

            <div class="swiper-slide">
              <article class="prod_card">
                <div class="pc-media">
                  <span class="pc-badge">Top Rated</span>
                  <div class="pc-actions">
                    <button type="button" class="pc-act wish-btn" aria-label="Add to wishlist">
                      <i class="fa-regular fa-heart"></i>
                    </button>
                    <button type="button" class="pc-act" data-quick-view aria-label="Quick view">
                      <i class="fa-regular fa-eye"></i>
                    </button>
                  </div>
                  <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat2.jpg')}}"
                      alt="Goolie Wireless Earbuds" loading="lazy" /></a>
                </div>
                <div class="pc-body">
                  <div class="pc-meta">
                    <span class="pc-brand">Goolie</span>
                    <span class="pc-rate"><i class="fa-solid fa-star"></i>4.5
                      <small>(986)</small></span>
                  </div>
                  <h4 class="pc-name">
                    <a href="product-detail.html">Goolie Bluetooth Wireless Earbuds with Charging
                      Case</a>
                  </h4>
                  <div class="pc-price">
                    <strong class="price-now">₹1,499</strong>
                    <del class="price-old">₹2,999</del>
                    <span class="pc-off">50% OFF</span>
                  </div>
                  <p class="pc-save">You save ₹1,500</p>
                  <div class="pc-btns">
                    <button type="button" class="pc-cart" data-id="SKU-EAR-TWS"
                      data-name="Goolie Bluetooth Wireless Earbuds with Charging Case" data-toast-title="Added to Cart"
                      data-toast-text="Goolie Bluetooth Wireless Earbuds with Charging Case has been added to your cart."
                      data-toast-type="success">
                      Add to Cart
                    </button>
                    <a href="product-detail.html" class="pc-buy">Buy Now</a>
                  </div>
                </div>
              </article>
            </div>

            <div class="swiper-slide">
              <article class="prod_card">
                <div class="pc-media">
                  <div class="pc-actions">
                    <button type="button" class="pc-act wish-btn" aria-label="Add to wishlist">
                      <i class="fa-regular fa-heart"></i>
                    </button>
                    <button type="button" class="pc-act" data-quick-view aria-label="Quick view">
                      <i class="fa-regular fa-eye"></i>
                    </button>
                  </div>
                  <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat3.jpg')}}"
                      alt="Goolie Wired Earphones" loading="lazy" /></a>
                </div>
                <div class="pc-body">
                  <div class="pc-meta">
                    <span class="pc-brand">Goolie</span>
                    <span class="pc-rate"><i class="fa-solid fa-star"></i>4.3
                      <small>(642)</small></span>
                  </div>
                  <h4 class="pc-name">
                    <a href="product-detail.html">Goolie Wired Earphones with Mic and Deep Bass</a>
                  </h4>
                  <div class="pc-price">
                    <strong class="price-now">₹399</strong>
                    <del class="price-old">₹699</del>
                    <span class="pc-off">43% OFF</span>
                  </div>
                  <p class="pc-save">You save ₹300</p>
                  <div class="pc-btns">
                    <button type="button" class="pc-cart" data-id="SKU-EAR-WIRED"
                      data-name="Goolie Wired Earphones with Mic and Deep Bass" data-toast-title="Added to Cart"
                      data-toast-text="Goolie Wired Earphones with Mic and Deep Bass has been added to your cart."
                      data-toast-type="success">
                      Add to Cart
                    </button>
                    <a href="product-detail.html" class="pc-buy">Buy Now</a>
                  </div>
                </div>
              </article>
            </div>

            <div class="swiper-slide">
              <article class="prod_card">
                <div class="pc-media">
                  <span class="pc-badge">Best Seller</span>
                  <div class="pc-actions">
                    <button type="button" class="pc-act wish-btn" aria-label="Add to wishlist">
                      <i class="fa-regular fa-heart"></i>
                    </button>
                    <button type="button" class="pc-act" data-quick-view aria-label="Quick view">
                      <i class="fa-regular fa-eye"></i>
                    </button>
                  </div>
                  <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat4.jpg')}}"
                      alt="Goolie USB-C Fast Charging Cable" loading="lazy" /></a>
                </div>
                <div class="pc-body">
                  <div class="pc-meta">
                    <span class="pc-brand">Goolie</span>
                    <span class="pc-rate"><i class="fa-solid fa-star"></i>4.7
                      <small>(2,031)</small></span>
                  </div>
                  <h4 class="pc-name">
                    <a href="product-detail.html">Goolie USB-C Braided Fast Charging Cable, 1 m</a>
                  </h4>
                  <div class="pc-price">
                    <strong class="price-now">₹249</strong>
                    <del class="price-old">₹499</del>
                    <span class="pc-off">50% OFF</span>
                  </div>
                  <p class="pc-save">You save ₹250</p>
                  <div class="pc-btns">
                    <button type="button" class="pc-cart" data-id="SKU-CAB-USBC"
                      data-name="Goolie USB-C Braided Fast Charging Cable, 1 m" data-toast-title="Added to Cart"
                      data-toast-text="Goolie USB-C Braided Fast Charging Cable, 1 m has been added to your cart."
                      data-toast-type="success">
                      Add to Cart
                    </button>
                    <a href="product-detail.html" class="pc-buy">Buy Now</a>
                  </div>
                </div>
              </article>
            </div>

            <div class="swiper-slide">
              <article class="prod_card">
                <div class="pc-media">
                  <span class="pc-badge">New</span>
                  <div class="pc-actions">
                    <button type="button" class="pc-act wish-btn" aria-label="Add to wishlist">
                      <i class="fa-regular fa-heart"></i>
                    </button>
                    <button type="button" class="pc-act" data-quick-view aria-label="Quick view">
                      <i class="fa-regular fa-eye"></i>
                    </button>
                  </div>
                  <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat5.jpg')}}"
                      alt="Goolie 10000mAh Power Bank" loading="lazy" /></a>
                </div>
                <div class="pc-body">
                  <div class="pc-meta">
                    <span class="pc-brand">Goolie</span>
                    <span class="pc-rate"><i class="fa-solid fa-star"></i>4.4
                      <small>(517)</small></span>
                  </div>
                  <h4 class="pc-name">
                    <a href="product-detail.html">Goolie 10000mAh Slim Power Bank with Dual Output</a>
                  </h4>
                  <div class="pc-price">
                    <strong class="price-now">₹1,299</strong>
                    <del class="price-old">₹1,999</del>
                    <span class="pc-off">35% OFF</span>
                  </div>
                  <p class="pc-save">You save ₹700</p>
                  <div class="pc-btns">
                    <button type="button" class="pc-cart" data-id="SKU-PB-10K"
                      data-name="Goolie 10000mAh Slim Power Bank with Dual Output" data-toast-title="Added to Cart"
                      data-toast-text="Goolie 10000mAh Slim Power Bank with Dual Output has been added to your cart."
                      data-toast-type="success">
                      Add to Cart
                    </button>
                    <a href="product-detail.html" class="pc-buy">Buy Now</a>
                  </div>
                </div>
              </article>
            </div>

            <div class="swiper-slide">
              <article class="prod_card">
                <div class="pc-media">
                  <span class="pc-badge">Best Seller</span>
                  <div class="pc-actions">
                    <button type="button" class="pc-act wish-btn" aria-label="Add to wishlist">
                      <i class="fa-regular fa-heart"></i>
                    </button>
                    <button type="button" class="pc-act" data-quick-view aria-label="Quick view">
                      <i class="fa-regular fa-eye"></i>
                    </button>
                  </div>
                  <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat6.jpg')}}"
                      alt="Goolie Shockproof Back Cover" loading="lazy" /></a>
                </div>
                <div class="pc-body">
                  <div class="pc-meta">
                    <span class="pc-brand">Goolie</span>
                    <span class="pc-rate"><i class="fa-solid fa-star"></i>4.6
                      <small>(1,576)</small></span>
                  </div>
                  <h4 class="pc-name">
                    <a href="product-detail.html">Goolie Shockproof Back Cover for iPhone 16 Pro</a>
                  </h4>
                  <div class="pc-price">
                    <strong class="price-now">₹299</strong>
                    <del class="price-old">₹599</del>
                    <span class="pc-off">50% OFF</span>
                  </div>
                  <p class="pc-save">You save ₹300</p>
                  <div class="pc-btns">
                    <button type="button" class="pc-cart" data-id="SKU-COV-IP16P"
                      data-name="Goolie Shockproof Back Cover for iPhone 16 Pro" data-toast-title="Added to Cart"
                      data-toast-text="Goolie Shockproof Back Cover for iPhone 16 Pro has been added to your cart."
                      data-toast-type="success">
                      Add to Cart
                    </button>
                    <a href="product-detail.html" class="pc-buy">Buy Now</a>
                  </div>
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

      <div class="se-foot">
        <a href="all-product-listing.html" class="btn btn-outline-black">View All Best Sellers</a>
      </div>
    </div>
  </section>

  <section class="home-secD">
    <div class="container">
      <div class="heading">
        <span>Our Brands</span>
        <h3>Explore Our <span>Brands</span></h3>
        <p>
          Discover products from the brands available in our collection.
        </p>
      </div>
    </div>

    <div class="swiper-wrap">
      <div class="swiper commanSlider" data-mob="1.2" data-sm="1.2" data-lg="2" data-xl="2">
        <div class="swiper-wrapper">
          <div class="swiper-slide">
            <article class="br-panel">
              <img class="br-img" src="{{ asset('assets/images/home/banner3.jpg')}}" alt="Goolie mobile accessories and covers"
                loading="lazy" />
              <span class="br-logo"><img src="{{ asset('assets/images/logo.png')}}" alt="Goolie" loading="lazy" /></span>
              <div class="br-content">
                <span class="br-label">Our Brand</span>
                <h4 class="br-title">Power Your Everyday</h4>
                <p class="br-desc">
                  Smart mobile accessories and stylish phone covers designed
                  for your everyday.
                </p>
                <a href="all-product-listing.html" class="btn btn-white">
                  Shop Goolie
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                    stroke-linejoin="round">
                    <path d="M4 12h16M14 6l6 6-6 6"></path>
                  </svg>
                </a>
              </div>
            </article>
          </div>

          <div class="swiper-slide">
            <article class="br-panel">
              <img class="br-img" src="{{ asset('assets/images/home/comman1.png')}}" alt="Shyamo Digital, the company behind Goolie"
                loading="lazy" />
              <span class="br-logo"><img src="{{ asset('assets/images/logo2.png')}}" alt="Shyamo Digital" loading="lazy" /></span>
              <div class="br-content">
                <span class="br-label">Our Company</span>
                <h4 class="br-title">The Company Behind Goolie</h4>
                <p class="br-desc">
                  Shyamo Digital brings you reliable everyday mobile
                  essentials you can trust.
                </p>
                <a href="all-product-listing.html" class="btn btn-white">
                  View All Products
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                    stroke-linejoin="round">
                    <path d="M4 12h16M14 6l6 6-6 6"></path>
                  </svg>
                </a>
              </div>
            </article>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="home-secF">
    <div class="container">
      <div class="heading">
        <span>New Arrivals</span>
        <h3>Fresh Finds, <span>Just Arrived</span></h3>
        <p>
          Be the first to explore our latest mobile accessories and styles.
        </p>
      </div>

      <div class="swiper-wrap">
        <div class="swiper commanSlider" data-mob="2" data-sm="2.5" data-lg="3.5" data-xl="4">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <article class="prod_card">
                <div class="pc-media">
                  <span class="pc-badge">New</span>
                  <div class="pc-actions">
                    <button type="button" class="pc-act wish-btn" aria-label="Add to wishlist">
                      <i class="fa-regular fa-heart"></i>
                    </button>
                    <button type="button" class="pc-act" data-quick-view aria-label="Quick view">
                      <i class="fa-regular fa-eye"></i>
                    </button>
                  </div>
                  <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat1.jpg')}}"
                      alt="Goolie 20W Fast Charger" loading="lazy" /></a>
                </div>
                <div class="pc-body">
                  <div class="pc-meta">
                    <span class="pc-brand">Goolie</span>
                    <span class="pc-rate"><i class="fa-solid fa-star"></i>4.6
                      <small>(1,248)</small></span>
                  </div>
                  <h4 class="pc-name">
                    <a href="product-detail.html">Goolie 20W Fast Charger with Type-C Port</a>
                  </h4>
                  <div class="pc-price">
                    <strong class="price-now">₹499</strong>
                    <del class="price-old">₹799</del>
                    <span class="pc-off">38% OFF</span>
                  </div>
                  <p class="pc-save">You save ₹300</p>
                  <div class="pc-btns">
                    <button type="button" class="pc-cart" data-id="SKU-CHG-20W"
                      data-name="Goolie 20W Fast Charger with Type-C Port" data-toast-title="Added to Cart"
                      data-toast-text="Goolie 20W Fast Charger with Type-C Port has been added to your cart."
                      data-toast-type="success">
                      Add to Cart
                    </button>
                    <a href="product-detail.html" class="pc-buy">Buy Now</a>
                  </div>
                </div>
              </article>
            </div>

            <div class="swiper-slide">
              <article class="prod_card">
                <div class="pc-media">
                  <span class="pc-badge">New</span>
                  <div class="pc-actions">
                    <button type="button" class="pc-act wish-btn" aria-label="Add to wishlist">
                      <i class="fa-regular fa-heart"></i>
                    </button>
                    <button type="button" class="pc-act" data-quick-view aria-label="Quick view">
                      <i class="fa-regular fa-eye"></i>
                    </button>
                  </div>
                  <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat2.jpg')}}"
                      alt="Goolie Wireless Earbuds" loading="lazy" /></a>
                </div>
                <div class="pc-body">
                  <div class="pc-meta">
                    <span class="pc-brand">Goolie</span>
                    <span class="pc-rate"><i class="fa-solid fa-star"></i>4.5
                      <small>(986)</small></span>
                  </div>
                  <h4 class="pc-name">
                    <a href="product-detail.html">Goolie Bluetooth Wireless Earbuds with Charging
                      Case</a>
                  </h4>
                  <div class="pc-price">
                    <strong class="price-now">₹1,499</strong>
                    <del class="price-old">₹2,999</del>
                    <span class="pc-off">50% OFF</span>
                  </div>
                  <p class="pc-save">You save ₹1,500</p>
                  <div class="pc-btns">
                    <button type="button" class="pc-cart" data-id="SKU-EAR-TWS"
                      data-name="Goolie Bluetooth Wireless Earbuds with Charging Case" data-toast-title="Added to Cart"
                      data-toast-text="Goolie Bluetooth Wireless Earbuds with Charging Case has been added to your cart."
                      data-toast-type="success">
                      Add to Cart
                    </button>
                    <a href="product-detail.html" class="pc-buy">Buy Now</a>
                  </div>
                </div>
              </article>
            </div>

            <div class="swiper-slide">
              <article class="prod_card">
                <div class="pc-media">
                  <span class="pc-badge">New</span>
                  <div class="pc-actions">
                    <button type="button" class="pc-act wish-btn" aria-label="Add to wishlist">
                      <i class="fa-regular fa-heart"></i>
                    </button>
                    <button type="button" class="pc-act" data-quick-view aria-label="Quick view">
                      <i class="fa-regular fa-eye"></i>
                    </button>
                  </div>
                  <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat3.jpg')}}"
                      alt="Goolie Wired Earphones" loading="lazy" /></a>
                </div>
                <div class="pc-body">
                  <div class="pc-meta">
                    <span class="pc-brand">Goolie</span>
                    <span class="pc-rate"><i class="fa-solid fa-star"></i>4.3
                      <small>(642)</small></span>
                  </div>
                  <h4 class="pc-name">
                    <a href="product-detail.html">Goolie Wired Earphones with Mic and Deep Bass</a>
                  </h4>
                  <div class="pc-price">
                    <strong class="price-now">₹399</strong>
                    <del class="price-old">₹699</del>
                    <span class="pc-off">43% OFF</span>
                  </div>
                  <p class="pc-save">You save ₹300</p>
                  <div class="pc-btns">
                    <button type="button" class="pc-cart" data-id="SKU-EAR-WIRED"
                      data-name="Goolie Wired Earphones with Mic and Deep Bass" data-toast-title="Added to Cart"
                      data-toast-text="Goolie Wired Earphones with Mic and Deep Bass has been added to your cart."
                      data-toast-type="success">
                      Add to Cart
                    </button>
                    <a href="product-detail.html" class="pc-buy">Buy Now</a>
                  </div>
                </div>
              </article>
            </div>

            <div class="swiper-slide">
              <article class="prod_card">
                <div class="pc-media">
                  <span class="pc-badge">New</span>
                  <div class="pc-actions">
                    <button type="button" class="pc-act wish-btn" aria-label="Add to wishlist">
                      <i class="fa-regular fa-heart"></i>
                    </button>
                    <button type="button" class="pc-act" data-quick-view aria-label="Quick view">
                      <i class="fa-regular fa-eye"></i>
                    </button>
                  </div>
                  <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat4.jpg')}}"
                      alt="Goolie USB-C Fast Charging Cable" loading="lazy" /></a>
                </div>
                <div class="pc-body">
                  <div class="pc-meta">
                    <span class="pc-brand">Goolie</span>
                    <span class="pc-rate"><i class="fa-solid fa-star"></i>4.7
                      <small>(2,031)</small></span>
                  </div>
                  <h4 class="pc-name">
                    <a href="product-detail.html">Goolie USB-C Braided Fast Charging Cable, 1 m</a>
                  </h4>
                  <div class="pc-price">
                    <strong class="price-now">₹249</strong>
                    <del class="price-old">₹499</del>
                    <span class="pc-off">50% OFF</span>
                  </div>
                  <p class="pc-save">You save ₹250</p>
                  <div class="pc-btns">
                    <button type="button" class="pc-cart" data-id="SKU-CAB-USBC"
                      data-name="Goolie USB-C Braided Fast Charging Cable, 1 m" data-toast-title="Added to Cart"
                      data-toast-text="Goolie USB-C Braided Fast Charging Cable, 1 m has been added to your cart."
                      data-toast-type="success">
                      Add to Cart
                    </button>
                    <a href="product-detail.html" class="pc-buy">Buy Now</a>
                  </div>
                </div>
              </article>
            </div>

            <div class="swiper-slide">
              <article class="prod_card">
                <div class="pc-media">
                  <span class="pc-badge">New</span>
                  <div class="pc-actions">
                    <button type="button" class="pc-act wish-btn" aria-label="Add to wishlist">
                      <i class="fa-regular fa-heart"></i>
                    </button>
                    <button type="button" class="pc-act" data-quick-view aria-label="Quick view">
                      <i class="fa-regular fa-eye"></i>
                    </button>
                  </div>
                  <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat5.jpg')}}"
                      alt="Goolie 10000mAh Power Bank" loading="lazy" /></a>
                </div>
                <div class="pc-body">
                  <div class="pc-meta">
                    <span class="pc-brand">Goolie</span>
                    <span class="pc-rate"><i class="fa-solid fa-star"></i>4.4
                      <small>(517)</small></span>
                  </div>
                  <h4 class="pc-name">
                    <a href="product-detail.html">Goolie 10000mAh Slim Power Bank with Dual Output</a>
                  </h4>
                  <div class="pc-price">
                    <strong class="price-now">₹1,299</strong>
                    <del class="price-old">₹1,999</del>
                    <span class="pc-off">35% OFF</span>
                  </div>
                  <p class="pc-save">You save ₹700</p>
                  <div class="pc-btns">
                    <button type="button" class="pc-cart" data-id="SKU-PB-10K"
                      data-name="Goolie 10000mAh Slim Power Bank with Dual Output" data-toast-title="Added to Cart"
                      data-toast-text="Goolie 10000mAh Slim Power Bank with Dual Output has been added to your cart."
                      data-toast-type="success">
                      Add to Cart
                    </button>
                    <a href="product-detail.html" class="pc-buy">Buy Now</a>
                  </div>
                </div>
              </article>
            </div>

            <div class="swiper-slide">
              <article class="prod_card">
                <div class="pc-media">
                  <span class="pc-badge">New</span>
                  <div class="pc-actions">
                    <button type="button" class="pc-act wish-btn" aria-label="Add to wishlist">
                      <i class="fa-regular fa-heart"></i>
                    </button>
                    <button type="button" class="pc-act" data-quick-view aria-label="Quick view">
                      <i class="fa-regular fa-eye"></i>
                    </button>
                  </div>
                  <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat6.jpg')}}"
                      alt="Goolie Shockproof Back Cover" loading="lazy" /></a>
                </div>
                <div class="pc-body">
                  <div class="pc-meta">
                    <span class="pc-brand">Goolie</span>
                    <span class="pc-rate"><i class="fa-solid fa-star"></i>4.6
                      <small>(1,576)</small></span>
                  </div>
                  <h4 class="pc-name">
                    <a href="product-detail.html">Goolie Shockproof Back Cover for iPhone 16 Pro</a>
                  </h4>
                  <div class="pc-price">
                    <strong class="price-now">₹299</strong>
                    <del class="price-old">₹599</del>
                    <span class="pc-off">50% OFF</span>
                  </div>
                  <p class="pc-save">You save ₹300</p>
                  <div class="pc-btns">
                    <button type="button" class="pc-cart" data-id="SKU-COV-IP16P"
                      data-name="Goolie Shockproof Back Cover for iPhone 16 Pro" data-toast-title="Added to Cart"
                      data-toast-text="Goolie Shockproof Back Cover for iPhone 16 Pro has been added to your cart."
                      data-toast-type="success">
                      Add to Cart
                    </button>
                    <a href="product-detail.html" class="pc-buy">Buy Now</a>
                  </div>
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

      <div class="sf-foot">
        <a href="all-product-listing.html" class="btn btn-outline-black">Explore New Arrivals</a>
      </div>
    </div>
  </section>

  <section class="home-secG">
    <div class="container">
      <div class="heading">
        <span>Shop by Budget</span>
        <h3>Great Accessories. <span>Every Budget.</span></h3>
        <p>Find your everyday essentials at a price that works for you.</p>
      </div>

      <div class="swiper-wrap">
        <div class="swiper commanSlider" data-mob="2" data-sm="2.4" data-lg="3.4" data-xl="5">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <a href="all-product-listing.html" class="bt-tag">
                <span class="bt-body">
                  <span class="bt-hole"></span>
                  <span class="bt-price">
                    <small>Under</small>
                    <strong>₹299</strong>
                  </span>
                  <span class="bt-pic">
                    <img src="{{ asset('assets/images/home/cat1.jpg')}}" alt="Charging Cables" loading="lazy" />
                    <span class="bt-go"><i class="fa-solid fa-arrow-right"></i></span>
                  </span>
                </span>
              </a>
            </div>

            <div class="swiper-slide">
              <a href="all-product-listing.html" class="bt-tag">
                <span class="bt-body">
                  <span class="bt-hole"></span>
                  <span class="bt-price">
                    <small>Under</small>
                    <strong>₹499</strong>
                  </span>
                  <span class="bt-pic">
                    <img src="{{ asset('assets/images/home/cat4.jpg')}}" alt="Earphones" loading="lazy" />
                    <span class="bt-go"><i class="fa-solid fa-arrow-right"></i></span>
                  </span>
                </span>
              </a>
            </div>

            <div class="swiper-slide">
              <a href="all-product-listing.html" class="bt-tag">
                <span class="bt-body">
                  <span class="bt-hole"></span>
                  <span class="bt-price">
                    <small>Under</small>
                    <strong>₹999</strong>
                  </span>
                  <span class="bt-pic">
                    <img src="{{ asset('assets/images/home/cat3.jpg')}}" alt="Chargers &amp; Adapters" loading="lazy" />
                    <span class="bt-go"><i class="fa-solid fa-arrow-right"></i></span>
                  </span>
                </span>
              </a>
            </div>

            <div class="swiper-slide">
              <a href="all-product-listing.html" class="bt-tag">
                <span class="bt-body">
                  <span class="bt-hole"></span>
                  <span class="bt-price">
                    <small>Under</small>
                    <strong>₹1,499</strong>
                  </span>
                  <span class="bt-pic">
                    <img src="{{ asset('assets/images/home/cat1.jpg')}}" alt="Power Banks" loading="lazy" />
                    <span class="bt-go"><i class="fa-solid fa-arrow-right"></i></span>
                  </span>
                </span>
              </a>
            </div>

            <div class="swiper-slide">
              <a href="all-product-listing.html" class="bt-tag">
                <span class="bt-body">
                  <span class="bt-hole"></span>
                  <span class="bt-price">
                    <small>Above</small>
                    <strong>₹1,499</strong>
                  </span>
                  <span class="bt-pic">
                    <img src="{{ asset('assets/images/home/cat2.jpg')}}" alt="Wireless Earbuds" loading="lazy" />
                    <span class="bt-go"><i class="fa-solid fa-arrow-right"></i></span>
                  </span>
                </span>
              </a>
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

      <div class="bt-foot">
        <a href="all-product-listing.html" class="btn btn-black">Shop All Products</a>
      </div>
    </div>
  </section>
  <section class="home-secH">
    <div class="container">
      <ul class="tab-nav mc-nav">
        <li data-tab="covers" class="active">Mobile Covers</li>
        <li data-tab="accessories">Mobile Accessories</li>
      </ul>

      <div class="tab-nav-content">
        <!-- ========== MOBILE COVERS ========== -->
        <div class="tabs active" data-tab="covers">
          <div class="mc-grid">
            <div class="mc-banner">
              <img src="{{ asset('assets/images/home/comman3.png')}}" alt="Mobile Covers" loading="lazy" />
              <div class="mc-content">
                <h4>Mobile Covers</h4>
                <p>
                  Stylish covers that bring personality and protection to
                  your phone.
                </p>
                <a href="category-listing.html" class="btn btn-white">Explore All Covers</a>
              </div>
            </div>

            <div class="mc-right">
              <div class="heading">
                <span>Featured Collection</span>
                <h3>Make Your Phone <span>Uniquely Yours.</span></h3>
                <p>
                  Discover stylish mobile covers that bring personality and
                  protection to your device.
                </p>
              </div>

              <div class="swiper-wrap">
                <div class="swiper commanSlider" data-mob="2" data-sm="2.4" data-lg="3" data-xl="3">
                  <div class="swiper-wrapper">
                    <div class="swiper-slide">
                      <div class="mc-card">
                        <a href="all-product-listing.html" class="mc-pic"><img src="{{ asset('assets/images/home/cat6.jpg')}}"
                            alt="Transparent Covers" loading="lazy" /></a>
                        <div class="mc-info">
                          <div class="mc-text">
                            <h4>Transparent Covers</h4>
                            <p>Clear protection that shows your phone.</p>
                          </div>
                          <a href="all-product-listing.html" class="mc-link">Explore All</a>
                        </div>
                      </div>
                    </div>

                    <div class="swiper-slide">
                      <div class="mc-card">
                        <a href="all-product-listing.html" class="mc-pic"><img src="{{ asset('assets/images/home/cat4.jpg')}}"
                            alt="Minimal Covers" loading="lazy" /></a>
                        <div class="mc-info">
                          <div class="mc-text">
                            <h4>Minimal Covers</h4>
                            <p>Simple, clean designs for daily use.</p>
                          </div>
                          <a href="all-product-listing.html" class="mc-link">Explore All</a>
                        </div>
                      </div>
                    </div>

                    <div class="swiper-slide">
                      <div class="mc-card">
                        <a href="all-product-listing.html" class="mc-pic"><img src="{{ asset('assets/images/home/cat1.jpg')}}"
                            alt="Printed Covers" loading="lazy" /></a>
                        <div class="mc-info">
                          <div class="mc-text">
                            <h4>Printed Covers</h4>
                            <p>Designs that match your personality.</p>
                          </div>
                          <a href="all-product-listing.html" class="mc-link">Explore All</a>
                        </div>
                      </div>
                    </div>

                    <div class="swiper-slide">
                      <div class="mc-card">
                        <a href="all-product-listing.html" class="mc-pic"><img src="{{ asset('assets/images/home/cat2.jpg')}}"
                            alt="Premium Covers" loading="lazy" /></a>
                        <div class="mc-info">
                          <div class="mc-text">
                            <h4>Premium Covers</h4>
                            <p>A refined look and feel for your phone.</p>
                          </div>
                          <a href="all-product-listing.html" class="mc-link">Explore All</a>
                        </div>
                      </div>
                    </div>

                    <div class="swiper-slide">
                      <div class="mc-card">
                        <a href="all-product-listing.html" class="mc-pic"><img src="{{ asset('assets/images/home/cat3.jpg')}}"
                            alt="Protective Cases" loading="lazy" /></a>
                        <div class="mc-info">
                          <div class="mc-text">
                            <h4>Protective Cases</h4>
                            <p>Added coverage against everyday bumps.</p>
                          </div>
                          <a href="all-product-listing.html" class="mc-link">Explore All</a>
                        </div>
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
            </div>
          </div>
        </div>

        <!-- ========== MOBILE ACCESSORIES ========== -->
        <div class="tabs" data-tab="accessories">
          <div class="mc-grid mc-flip">
            <div class="mc-banner">
              <img src="{{ asset('assets/images/home/mobile2.png')}}" alt="Mobile Accessories" loading="lazy" />
              <div class="mc-content">
                <h4>Mobile Accessories</h4>
                <p>
                  Find the right accessories and styles for your everyday
                  mobile needs.
                </p>
                <a href="category-listing.html" class="btn btn-white">Shop Accessories</a>
              </div>
            </div>

            <div class="mc-right">
              <div class="heading">
                <span>Featured Collection</span>
                <h3>Smart Accessories for <span>Everyday Life.</span></h3>
                <p>
                  From seamless charging to everyday connectivity, find the
                  essentials that keep you going.
                </p>
              </div>

              <div class="swiper-wrap">
                <div class="swiper commanSlider" data-mob="1.4" data-sm="2.4" data-lg="3" data-xl="3">
                  <div class="swiper-wrapper">
                    <div class="swiper-slide">
                      <div class="mc-card">
                        <a href="all-product-listing.html" class="mc-pic"><img
                            src="https://images.openai.com/static-rsc-4/FrHEw8nFrv3-ihEO0XlF4IXokolIez0cPQYdKgBSapKmEbvX34M1g5IxdMsjQynBXfJePuHixiqLsyAjaj92GxIkh64SHdoyxLmdzB6QCxEUSFwwR7rtpSBRF4wc40AMn3LB7MGwrePiiQDhSoOTe5PlygQg-wv6Vr6AN1UeA68?purpose=inline"
                            alt="Fast Chargers" loading="lazy" /></a>
                        <div class="mc-info">
                          <div class="mc-text">
                            <h4>Fast Chargers</h4>
                            <p>Fast Chargers, Wall Adapters</p>
                          </div>
                          <a href="all-product-listing.html" class="mc-link">Explore All</a>
                        </div>
                      </div>
                    </div>

                    <div class="swiper-slide">
                      <div class="mc-card">
                        <a href="all-product-listing.html" class="mc-pic"><img
                            src="https://images.openai.com/static-rsc-4/tldbT8dAHEPX3ZIG5mmbxiy3bUN_bOgtYC9toGlM-10e6i3ZH_121_QfNcbDRzkK2mYxjetwNj4b_TaY9GC6qPMkTWLtxY8wgYglnvVT1mZImLk0_CQhDtPQiImKGwjYwompjYkCat476GbHR-Nxvtra8ClhAGAybeRREwMACck?purpose=inline"
                            alt="Wireless Earbuds" loading="lazy" /></a>
                        <div class="mc-info">
                          <div class="mc-text">
                            <h4>Wireless Earbuds</h4>
                            <p>Bluetooth Earbuds</p>
                          </div>
                          <a href="all-product-listing.html" class="mc-link">Explore All</a>
                        </div>
                      </div>
                    </div>

                    <div class="swiper-slide">
                      <div class="mc-card">
                        <a href="all-product-listing.html" class="mc-pic"><img
                            src="https://images.openai.com/static-rsc-4/FrHEw8nFrv3-ihEO0XlF4IXokolIez0cPQYdKgBSapKmEbvX34M1g5IxdMsjQynBXfJePuHixiqLsyAjaj92GxIkh64SHdoyxLmdzB6QCxEUSFwwR7rtpSBRF4wc40AMn3LB7MGwrePiiQDhSoOTe5PlygQg-wv6Vr6AN1UeA68?purpose=inline"
                            alt="Charging Cables" loading="lazy" /></a>
                        <div class="mc-info">
                          <div class="mc-text">
                            <h4>Charging Cables</h4>
                            <p>USB-C, Lightning &amp; more</p>
                          </div>
                          <a href="all-product-listing.html" class="mc-link">Explore All</a>
                        </div>
                      </div>
                    </div>

                    <div class="swiper-slide">
                      <div class="mc-card">
                        <a href="all-product-listing.html" class="mc-pic"><img
                            src="https://images.openai.com/static-rsc-4/tldbT8dAHEPX3ZIG5mmbxiy3bUN_bOgtYC9toGlM-10e6i3ZH_121_QfNcbDRzkK2mYxjetwNj4b_TaY9GC6qPMkTWLtxY8wgYglnvVT1mZImLk0_CQhDtPQiImKGwjYwompjYkCat476GbHR-Nxvtra8ClhAGAybeRREwMACck?purpose=inline"
                            alt="Power Banks" loading="lazy" /></a>
                        <div class="mc-info">
                          <div class="mc-text">
                            <h4>Power Banks</h4>
                            <p>Portable Charging</p>
                          </div>
                          <a href="all-product-listing.html" class="mc-link">Explore All</a>
                        </div>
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
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="home-secI">
    <div class="container">
      <div class="heading">
        <span>Deals &amp; Offers</span>
        <h3>Deals Worth <span>Plugging Into.</span></h3>
        <p>
          Discover special prices on selected mobile accessories and
          everyday essentials.
        </p>
      </div>

      <div class="ds-banner">
        <div class="ds-content">
          <span class="ds-label"><i class="fa-solid fa-bolt"></i>Limited Time Deals</span>

          <h4 class="ds-title">Up to <span>50% OFF</span></h4>

          <p class="ds-text">
            Special prices on chargers, earbuds, cables, power banks and
            covers. Grab them before the offer ends.
          </p>

          <!-- Timer sirf tab chalana jab offer genuine ho, warna .ds-count poora hata do -->
          <div class="ds-count">
            <p class="ds-count-label">Offer ends in</p>
            <ul class="ds-timer" data-end="2026-12-31T23:59:59">
              <li><strong data-d>00</strong><small>Days</small></li>
              <li><strong data-h>00</strong><small>Hours</small></li>
              <li><strong data-m>00</strong><small>Mins</small></li>
              <li><strong data-s>00</strong><small>Secs</small></li>
            </ul>
          </div>

          <div class="ds-actions">
            <!-- Coupon code client se confirm karna -->
            <div class="ds-coupon">
              <span class="ds-code"><small>Use code</small><strong>GOOLIE10</strong></span>
              <button type="button" class="ds-copy" data-copy="GOOLIE10">
                Copy
              </button>
            </div>
            <a href="all-product-listing.html" class="btn btn-white">Shop All Deals</a>
          </div>
        </div>

        <div class="ds-pic">
          <span class="ds-panel"></span>
          <span class="ds-off"><small>Save up to</small><strong>₹1,500</strong></span>
          <img src="{{ asset('assets/images/home/banner-hero.png')}}" alt="Goolie deals on mobile accessories" loading="lazy" />
        </div>
      </div>

      <div class="swiper-wrap">
        <div class="swiper commanSlider" data-mob="2" data-sm="2.5" data-lg="3.5" data-xl="4">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <article class="prod_card">
                <div class="pc-media">
                  <span class="pc-badge">Hot Deal</span>
                  <div class="pc-actions">
                    <button type="button" class="pc-act wish-btn" aria-label="Add to wishlist">
                      <i class="fa-regular fa-heart"></i>
                    </button>
                    <button type="button" class="pc-act" data-quick-view aria-label="Quick view">
                      <i class="fa-regular fa-eye"></i>
                    </button>
                  </div>
                  <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat2.jpg')}}"
                      alt="Goolie Wireless Earbuds" loading="lazy" /></a>
                </div>
                <div class="pc-body">
                  <div class="pc-meta">
                    <span class="pc-brand">Goolie</span>
                    <span class="pc-rate"><i class="fa-solid fa-star"></i>4.5
                      <small>(986)</small></span>
                  </div>
                  <h4 class="pc-name">
                    <a href="product-detail.html">Goolie Bluetooth Wireless Earbuds with Charging
                      Case</a>
                  </h4>
                  <div class="pc-price">
                    <strong class="price-now">₹1,499</strong>
                    <del class="price-old">₹2,999</del>
                    <span class="pc-off">50% OFF</span>
                  </div>
                  <p class="pc-save">You save ₹1,500</p>
                  <div class="pc-btns">
                    <button type="button" class="pc-cart" data-id="SKU-EAR-TWS"
                      data-name="Goolie Bluetooth Wireless Earbuds with Charging Case" data-toast-title="Added to Cart"
                      data-toast-text="Goolie Bluetooth Wireless Earbuds with Charging Case has been added to your cart."
                      data-toast-type="success">
                      Add to Cart
                    </button>
                    <a href="product-detail.html" class="pc-buy">Buy Now</a>
                  </div>
                </div>
              </article>
            </div>

            <div class="swiper-slide">
              <article class="prod_card">
                <div class="pc-media">
                  <span class="pc-badge">Hot Deal</span>
                  <div class="pc-actions">
                    <button type="button" class="pc-act wish-btn" aria-label="Add to wishlist">
                      <i class="fa-regular fa-heart"></i>
                    </button>
                    <button type="button" class="pc-act" data-quick-view aria-label="Quick view">
                      <i class="fa-regular fa-eye"></i>
                    </button>
                  </div>
                  <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat4.jpg')}}"
                      alt="Goolie USB-C Fast Charging Cable" loading="lazy" /></a>
                </div>
                <div class="pc-body">
                  <div class="pc-meta">
                    <span class="pc-brand">Goolie</span>
                    <span class="pc-rate"><i class="fa-solid fa-star"></i>4.7
                      <small>(2,031)</small></span>
                  </div>
                  <h4 class="pc-name">
                    <a href="product-detail.html">Goolie USB-C Braided Fast Charging Cable, 1 m</a>
                  </h4>
                  <div class="pc-price">
                    <strong class="price-now">₹249</strong>
                    <del class="price-old">₹499</del>
                    <span class="pc-off">50% OFF</span>
                  </div>
                  <p class="pc-save">You save ₹250</p>
                  <div class="pc-btns">
                    <button type="button" class="pc-cart" data-id="SKU-CAB-USBC"
                      data-name="Goolie USB-C Braided Fast Charging Cable, 1 m" data-toast-title="Added to Cart"
                      data-toast-text="Goolie USB-C Braided Fast Charging Cable, 1 m has been added to your cart."
                      data-toast-type="success">
                      Add to Cart
                    </button>
                    <a href="product-detail.html" class="pc-buy">Buy Now</a>
                  </div>
                </div>
              </article>
            </div>

            <div class="swiper-slide">
              <article class="prod_card">
                <div class="pc-media">
                  <span class="pc-badge">Hot Deal</span>
                  <div class="pc-actions">
                    <button type="button" class="pc-act wish-btn" aria-label="Add to wishlist">
                      <i class="fa-regular fa-heart"></i>
                    </button>
                    <button type="button" class="pc-act" data-quick-view aria-label="Quick view">
                      <i class="fa-regular fa-eye"></i>
                    </button>
                  </div>
                  <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat1.jpg')}}"
                      alt="Goolie 20W Fast Charger" loading="lazy" /></a>
                </div>
                <div class="pc-body">
                  <div class="pc-meta">
                    <span class="pc-brand">Goolie</span>
                    <span class="pc-rate"><i class="fa-solid fa-star"></i>4.6
                      <small>(1,248)</small></span>
                  </div>
                  <h4 class="pc-name">
                    <a href="product-detail.html">Goolie 20W Fast Charger with Type-C Port</a>
                  </h4>
                  <div class="pc-price">
                    <strong class="price-now">₹499</strong>
                    <del class="price-old">₹799</del>
                    <span class="pc-off">38% OFF</span>
                  </div>
                  <p class="pc-save">You save ₹300</p>
                  <div class="pc-btns">
                    <button type="button" class="pc-cart" data-id="SKU-CHG-20W"
                      data-name="Goolie 20W Fast Charger with Type-C Port" data-toast-title="Added to Cart"
                      data-toast-text="Goolie 20W Fast Charger with Type-C Port has been added to your cart."
                      data-toast-type="success">
                      Add to Cart
                    </button>
                    <a href="product-detail.html" class="pc-buy">Buy Now</a>
                  </div>
                </div>
              </article>
            </div>

            <div class="swiper-slide">
              <article class="prod_card">
                <div class="pc-media">
                  <span class="pc-badge">Hot Deal</span>
                  <div class="pc-actions">
                    <button type="button" class="pc-act wish-btn" aria-label="Add to wishlist">
                      <i class="fa-regular fa-heart"></i>
                    </button>
                    <button type="button" class="pc-act" data-quick-view aria-label="Quick view">
                      <i class="fa-regular fa-eye"></i>
                    </button>
                  </div>
                  <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat6.jpg')}}"
                      alt="Goolie Shockproof Back Cover" loading="lazy" /></a>
                </div>
                <div class="pc-body">
                  <div class="pc-meta">
                    <span class="pc-brand">Goolie</span>
                    <span class="pc-rate"><i class="fa-solid fa-star"></i>4.6
                      <small>(1,576)</small></span>
                  </div>
                  <h4 class="pc-name">
                    <a href="product-detail.html">Goolie Shockproof Back Cover for iPhone 16 Pro</a>
                  </h4>
                  <div class="pc-price">
                    <strong class="price-now">₹299</strong>
                    <del class="price-old">₹599</del>
                    <span class="pc-off">50% OFF</span>
                  </div>
                  <p class="pc-save">You save ₹300</p>
                  <div class="pc-btns">
                    <button type="button" class="pc-cart" data-id="SKU-COV-IP16P"
                      data-name="Goolie Shockproof Back Cover for iPhone 16 Pro" data-toast-title="Added to Cart"
                      data-toast-text="Goolie Shockproof Back Cover for iPhone 16 Pro has been added to your cart."
                      data-toast-type="success">
                      Add to Cart
                    </button>
                    <a href="product-detail.html" class="pc-buy">Buy Now</a>
                  </div>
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

      <!-- Saare coupon codes aur offers client se confirm karne ke baad hi publish karna -->
      <ul class="ds-offers">
        <li class="ds-ticket">
          <span class="ds-ico"><i class="fa-solid fa-tags"></i></span>
          <div class="ds-tinfo">
            <h4>10% Off Your First Order</h4>
            <p>On orders above ₹999</p>
          </div>
          <button type="button" class="ds-tcopy" data-copy="GOOLIE10">
            GOOLIE10
          </button>
        </li>

        <li class="ds-ticket">
          <span class="ds-ico"><i class="fa-solid fa-credit-card"></i></span>
          <div class="ds-tinfo">
            <h4>Extra Off on Prepaid</h4>
            <p>Pay online and save more</p>
          </div>
          <button type="button" class="ds-tcopy" data-copy="PREPAID5">
            PREPAID5
          </button>
        </li>

        <li class="ds-ticket">
          <span class="ds-ico"><i class="fa-solid fa-truck-fast"></i></span>
          <div class="ds-tinfo">
            <h4>Free Shipping</h4>
            <p>On orders above ₹499</p>
          </div>
          <span class="ds-auto">Auto Applied</span>
        </li>
      </ul>
    </div>
  </section>

  <section class="home-secJ">
    <div class="container">
      <div class="heading">
        <span>Combo Deals</span>
        <h3>More Essentials. <span>Better Together.</span></h3>
        <p>
          Pair your favourite accessories and discover convenient combo
          deals.
        </p>
      </div>

      <div class="swiper-wrap">
        <div class="swiper commanSlider" data-mob="1.2" data-sm="2.2" data-lg="3" data-xl="4">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <article class="bd-card">
                <div class="bd-media">
                  <span class="bd-tag">Combo</span>
                  <span class="bd-save">Save ₹149</span>
                  <a href="product-detail.html" class="bd-link"><img src="{{ asset('assets/images/home/cat1.jpg')}}"
                      alt="Charger and cable combo" loading="lazy" /></a>
                </div>

                <div class="bd-body">
                  <h4 class="bd-name">
                    <a href="product-detail.html">Charger + Cable Combo</a>
                  </h4>

                  <ul class="bd-list">
                    <li>
                      <span>Goolie 20W Fast Charger</span><strong>₹499</strong>
                    </li>
                    <li>
                      <span>USB-C Braided Cable, 1 m</span><strong>₹249</strong>
                    </li>
                  </ul>

                  <div class="bd-price">
                    <strong class="bd-now">₹599</strong>
                    <del class="bd-old">₹748</del>
                    <span class="bd-off">20% OFF</span>
                  </div>

                  <button type="button" class="btn btn-black bd-cart" data-id="SKU-CMB-CHG-CAB"
                    data-name="Charger + Cable Combo" data-toast-title="Added to Cart"
                    data-toast-text="Charger + Cable Combo has been added to your cart." data-toast-type="success">
                    Add Bundle to Cart
                  </button>
                </div>
              </article>
            </div>

            <div class="swiper-slide">
              <article class="bd-card">
                <div class="bd-media">
                  <span class="bd-tag">Best Value</span>
                  <span class="bd-save">Save ₹448</span>
                  <a href="product-detail.html" class="bd-link"><img src="{{ asset('assets/images/home/cat2.jpg')}}"
                      alt="Earbuds with charger and cable combo" loading="lazy" /></a>
                </div>

                <div class="bd-body">
                  <h4 class="bd-name">
                    <a href="product-detail.html">Earbuds + Charging Essentials</a>
                  </h4>

                  <ul class="bd-list">
                    <li>
                      <span>Bluetooth Wireless Earbuds</span><strong>₹1,499</strong>
                    </li>
                    <li>
                      <span>Goolie 20W Fast Charger</span><strong>₹499</strong>
                    </li>
                    <li>
                      <span>USB-C Braided Cable, 1 m</span><strong>₹249</strong>
                    </li>
                  </ul>

                  <div class="bd-price">
                    <strong class="bd-now">₹1,799</strong>
                    <del class="bd-old">₹2,247</del>
                    <span class="bd-off">20% OFF</span>
                  </div>

                  <button type="button" class="btn btn-black bd-cart" data-id="SKU-CMB-EAR-ESS"
                    data-name="Earbuds + Charging Essentials" data-toast-title="Added to Cart"
                    data-toast-text="Earbuds + Charging Essentials has been added to your cart."
                    data-toast-type="success">
                    Add Bundle to Cart
                  </button>
                </div>
              </article>
            </div>

            <div class="swiper-slide">
              <article class="bd-card">
                <div class="bd-media">
                  <span class="bd-tag">Combo</span>
                  <span class="bd-save">Save ₹349</span>
                  <a href="product-detail.html" class="bd-link"><img src="{{ asset('assets/images/home/cat3.jpg')}}"
                      alt="Power bank and cable combo" loading="lazy" /></a>
                </div>

                <div class="bd-body">
                  <h4 class="bd-name">
                    <a href="product-detail.html">Power Bank + Cable Combo</a>
                  </h4>

                  <ul class="bd-list">
                    <li>
                      <span>10000mAh Slim Power Bank</span><strong>₹1,299</strong>
                    </li>
                    <li>
                      <span>USB-C Braided Cable, 1 m</span><strong>₹249</strong>
                    </li>
                  </ul>

                  <div class="bd-price">
                    <strong class="bd-now">₹1,199</strong>
                    <del class="bd-old">₹1,548</del>
                    <span class="bd-off">23% OFF</span>
                  </div>

                  <button type="button" class="btn btn-black bd-cart" data-id="SKU-CMB-PB-CAB"
                    data-name="Power Bank + Cable Combo" data-toast-title="Added to Cart"
                    data-toast-text="Power Bank + Cable Combo has been added to your cart." data-toast-type="success">
                    Add Bundle to Cart
                  </button>
                </div>
              </article>
            </div>

            <div class="swiper-slide">
              <article class="bd-card">
                <div class="bd-media">
                  <span class="bd-tag">Combo</span>
                  <span class="bd-save">Save ₹149</span>
                  <a href="product-detail.html" class="bd-link"><img src="{{ asset('assets/images/home/cat6.jpg')}}"
                      alt="Mobile cover and charger combo" loading="lazy" /></a>
                </div>

                <div class="bd-body">
                  <h4 class="bd-name">
                    <a href="product-detail.html">Cover + Charger Combo</a>
                  </h4>

                  <ul class="bd-list">
                    <li>
                      <span>Shockproof Back Cover</span><strong>₹299</strong>
                    </li>
                    <li>
                      <span>Goolie 20W Fast Charger</span><strong>₹499</strong>
                    </li>
                  </ul>

                  <div class="bd-price">
                    <strong class="bd-now">₹649</strong>
                    <del class="bd-old">₹798</del>
                    <span class="bd-off">19% OFF</span>
                  </div>

                  <button type="button" class="btn btn-black bd-cart" data-id="SKU-CMB-COV-CHG"
                    data-name="Cover + Charger Combo" data-toast-title="Added to Cart"
                    data-toast-text="Cover + Charger Combo has been added to your cart." data-toast-type="success">
                    Add Bundle to Cart
                  </button>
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

      <div class="bd-foot">
        <a href="all-product-listing.html" class="btn btn-outline-black">Explore Combo Deals</a>
      </div>
    </div>
  </section>

  <section class="home-secK">
    <div class="container">
      <div class="kw-grid">
        <div class="kw-pic">
          <img src="{{ asset('assets/images/home/why.png')}}" alt="Goolie accessories in everyday life" loading="lazy" />
          <span class="kw-chip"><i class="fa-solid fa-bolt"></i>Made for Everyday</span>
        </div>

        <div class="kw-right">
          <div class="heading">
            <span>Why Goolie</span>
            <h3>Why Make Goolie <span>Your Everyday Choice?</span></h3>
            <p>
              Because the little things that connect your day deserve
              attention too.
            </p>
          </div>

          <ul class="kw-list">
            <li class="kw-item">
              <span class="kw-ico"><i class="fa-solid fa-mobile-screen-button"></i></span>
              <h4>Everyday Essentials</h4>
              <p>Accessories for your daily mobile needs.</p>
              <em>01</em>
            </li>

            <li class="kw-item">
              <span class="kw-ico"><i class="fa-solid fa-wand-magic-sparkles"></i></span>
              <h4>Style Meets Function</h4>
              <p>Products that complement your devices.</p>
              <em>02</em>
            </li>

            <li class="kw-item">
              <span class="kw-ico"><i class="fa-solid fa-bag-shopping"></i></span>
              <h4>Convenient Shopping</h4>
              <p>Find what you need with ease.</p>
              <em>03</em>
            </li>

            <li class="kw-item">
              <span class="kw-ico"><i class="fa-solid fa-headset"></i></span>
              <h4>Customer-First Experience</h4>
              <p>Support throughout your shopping journey.</p>
              <em>04</em>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <section class="home-secN">
    <div class="container">
      <div class="rvw-grid">
        <div class="rvw-side">
          <span class="rvw-arch"></span>

          <div class="heading">
            <span>Recently Viewed</span>
            <h3>Pick Up Where <span>You Left Off</span></h3>
            <p>Take another look at products you've recently explored.</p>
          </div>

          <div class="rvw-count">
            <strong>06</strong>
            <small>Products Viewed</small>
          </div>

          <div class="rvw-actions">
            <a href="all-product-listing.html" class="btn btn-black">Continue Shopping</a>
            <button type="button" class="rvw-clear">Clear History</button>
          </div>
        </div>

        <div class="swiper-wrap">
          <div class="swiper commanSlider" data-mob="2" data-sm="2.5" data-lg="2.5" data-xl="3">
            <div class="swiper-wrapper">
              <div class="swiper-slide">
                <article class="prod_card">
                  <div class="pc-media">
                    <span class="pc-badge">Best Seller</span>
                    <div class="pc-actions">
                      <button type="button" class="pc-act wish-btn" aria-label="Add to wishlist">
                        <i class="fa-regular fa-heart"></i>
                      </button>
                      <button type="button" class="pc-act" data-quick-view aria-label="Quick view">
                        <i class="fa-regular fa-eye"></i>
                      </button>
                    </div>
                    <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat1.jpg')}}"
                        alt="Goolie 20W Fast Charger" loading="lazy" /></a>
                  </div>
                  <div class="pc-body">
                    <div class="pc-meta">
                      <span class="pc-brand">Goolie</span>
                      <span class="pc-rate"><i class="fa-solid fa-star"></i>4.6
                        <small>(1,248)</small></span>
                    </div>
                    <h4 class="pc-name">
                      <a href="product-detail.html">Goolie 20W Fast Charger with Type-C Port</a>
                    </h4>
                    <div class="pc-price">
                      <strong class="price-now">₹499</strong>
                      <del class="price-old">₹799</del>
                      <span class="pc-off">38% OFF</span>
                    </div>
                    <p class="pc-save">You save ₹300</p>
                    <div class="pc-btns">
                      <button type="button" class="pc-cart" data-id="SKU-CHG-20W"
                        data-name="Goolie 20W Fast Charger with Type-C Port" data-toast-title="Added to Cart"
                        data-toast-text="Goolie 20W Fast Charger with Type-C Port has been added to your cart."
                        data-toast-type="success">
                        Add to Cart
                      </button>
                      <a href="product-detail.html" class="pc-buy">Buy Now</a>
                    </div>
                  </div>
                </article>
              </div>

              <div class="swiper-slide">
                <article class="prod_card">
                  <div class="pc-media">
                    <span class="pc-badge">Top Rated</span>
                    <div class="pc-actions">
                      <button type="button" class="pc-act wish-btn" aria-label="Add to wishlist">
                        <i class="fa-regular fa-heart"></i>
                      </button>
                      <button type="button" class="pc-act" data-quick-view aria-label="Quick view">
                        <i class="fa-regular fa-eye"></i>
                      </button>
                    </div>
                    <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat2.jpg')}}"
                        alt="Goolie Wireless Earbuds" loading="lazy" /></a>
                  </div>
                  <div class="pc-body">
                    <div class="pc-meta">
                      <span class="pc-brand">Goolie</span>
                      <span class="pc-rate"><i class="fa-solid fa-star"></i>4.5
                        <small>(986)</small></span>
                    </div>
                    <h4 class="pc-name">
                      <a href="product-detail.html">Goolie Bluetooth Wireless Earbuds with Charging
                        Case</a>
                    </h4>
                    <div class="pc-price">
                      <strong class="price-now">₹1,499</strong>
                      <del class="price-old">₹2,999</del>
                      <span class="pc-off">50% OFF</span>
                    </div>
                    <p class="pc-save">You save ₹1,500</p>
                    <div class="pc-btns">
                      <button type="button" class="pc-cart" data-id="SKU-EAR-TWS"
                        data-name="Goolie Bluetooth Wireless Earbuds with Charging Case" data-toast-title="Added to Cart"
                        data-toast-text="Goolie Bluetooth Wireless Earbuds with Charging Case has been added to your cart."
                        data-toast-type="success">
                        Add to Cart
                      </button>
                      <a href="product-detail.html" class="pc-buy">Buy Now</a>
                    </div>
                  </div>
                </article>
              </div>

              <div class="swiper-slide">
                <article class="prod_card">
                  <div class="pc-media">
                    <div class="pc-actions">
                      <button type="button" class="pc-act wish-btn" aria-label="Add to wishlist">
                        <i class="fa-regular fa-heart"></i>
                      </button>
                      <button type="button" class="pc-act" data-quick-view aria-label="Quick view">
                        <i class="fa-regular fa-eye"></i>
                      </button>
                    </div>
                    <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat3.jpg')}}"
                        alt="Goolie Wired Earphones" loading="lazy" /></a>
                  </div>
                  <div class="pc-body">
                    <div class="pc-meta">
                      <span class="pc-brand">Goolie</span>
                      <span class="pc-rate"><i class="fa-solid fa-star"></i>4.3
                        <small>(642)</small></span>
                    </div>
                    <h4 class="pc-name">
                      <a href="product-detail.html">Goolie Wired Earphones with Mic and Deep Bass</a>
                    </h4>
                    <div class="pc-price">
                      <strong class="price-now">₹399</strong>
                      <del class="price-old">₹699</del>
                      <span class="pc-off">43% OFF</span>
                    </div>
                    <p class="pc-save">You save ₹300</p>
                    <div class="pc-btns">
                      <button type="button" class="pc-cart" data-id="SKU-EAR-WIRED"
                        data-name="Goolie Wired Earphones with Mic and Deep Bass" data-toast-title="Added to Cart"
                        data-toast-text="Goolie Wired Earphones with Mic and Deep Bass has been added to your cart."
                        data-toast-type="success">
                        Add to Cart
                      </button>
                      <a href="product-detail.html" class="pc-buy">Buy Now</a>
                    </div>
                  </div>
                </article>
              </div>

              <div class="swiper-slide">
                <article class="prod_card">
                  <div class="pc-media">
                    <span class="pc-badge">Best Seller</span>
                    <div class="pc-actions">
                      <button type="button" class="pc-act wish-btn" aria-label="Add to wishlist">
                        <i class="fa-regular fa-heart"></i>
                      </button>
                      <button type="button" class="pc-act" data-quick-view aria-label="Quick view">
                        <i class="fa-regular fa-eye"></i>
                      </button>
                    </div>
                    <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat4.jpg')}}"
                        alt="Goolie USB-C Fast Charging Cable" loading="lazy" /></a>
                  </div>
                  <div class="pc-body">
                    <div class="pc-meta">
                      <span class="pc-brand">Goolie</span>
                      <span class="pc-rate"><i class="fa-solid fa-star"></i>4.7
                        <small>(2,031)</small></span>
                    </div>
                    <h4 class="pc-name">
                      <a href="product-detail.html">Goolie USB-C Braided Fast Charging Cable, 1 m</a>
                    </h4>
                    <div class="pc-price">
                      <strong class="price-now">₹249</strong>
                      <del class="price-old">₹499</del>
                      <span class="pc-off">50% OFF</span>
                    </div>
                    <p class="pc-save">You save ₹250</p>
                    <div class="pc-btns">
                      <button type="button" class="pc-cart" data-id="SKU-CAB-USBC"
                        data-name="Goolie USB-C Braided Fast Charging Cable, 1 m" data-toast-title="Added to Cart"
                        data-toast-text="Goolie USB-C Braided Fast Charging Cable, 1 m has been added to your cart."
                        data-toast-type="success">
                        Add to Cart
                      </button>
                      <a href="product-detail.html" class="pc-buy">Buy Now</a>
                    </div>
                  </div>
                </article>
              </div>

              <div class="swiper-slide">
                <article class="prod_card">
                  <div class="pc-media">
                    <span class="pc-badge">New</span>
                    <div class="pc-actions">
                      <button type="button" class="pc-act wish-btn" aria-label="Add to wishlist">
                        <i class="fa-regular fa-heart"></i>
                      </button>
                      <button type="button" class="pc-act" data-quick-view aria-label="Quick view">
                        <i class="fa-regular fa-eye"></i>
                      </button>
                    </div>
                    <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat5.jpg')}}"
                        alt="Goolie 10000mAh Power Bank" loading="lazy" /></a>
                  </div>
                  <div class="pc-body">
                    <div class="pc-meta">
                      <span class="pc-brand">Goolie</span>
                      <span class="pc-rate"><i class="fa-solid fa-star"></i>4.4
                        <small>(517)</small></span>
                    </div>
                    <h4 class="pc-name">
                      <a href="product-detail.html">Goolie 10000mAh Slim Power Bank with Dual Output</a>
                    </h4>
                    <div class="pc-price">
                      <strong class="price-now">₹1,299</strong>
                      <del class="price-old">₹1,999</del>
                      <span class="pc-off">35% OFF</span>
                    </div>
                    <p class="pc-save">You save ₹700</p>
                    <div class="pc-btns">
                      <button type="button" class="pc-cart" data-id="SKU-PB-10K"
                        data-name="Goolie 10000mAh Slim Power Bank with Dual Output" data-toast-title="Added to Cart"
                        data-toast-text="Goolie 10000mAh Slim Power Bank with Dual Output has been added to your cart."
                        data-toast-type="success">
                        Add to Cart
                      </button>
                      <a href="product-detail.html" class="pc-buy">Buy Now</a>
                    </div>
                  </div>
                </article>
              </div>

              <div class="swiper-slide">
                <article class="prod_card">
                  <div class="pc-media">
                    <span class="pc-badge">Best Seller</span>
                    <div class="pc-actions">
                      <button type="button" class="pc-act wish-btn" aria-label="Add to wishlist">
                        <i class="fa-regular fa-heart"></i>
                      </button>
                      <button type="button" class="pc-act" data-quick-view aria-label="Quick view">
                        <i class="fa-regular fa-eye"></i>
                      </button>
                    </div>
                    <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat6.jpg')}}"
                        alt="Goolie Shockproof Back Cover" loading="lazy" /></a>
                  </div>
                  <div class="pc-body">
                    <div class="pc-meta">
                      <span class="pc-brand">Goolie</span>
                      <span class="pc-rate"><i class="fa-solid fa-star"></i>4.6
                        <small>(1,576)</small></span>
                    </div>
                    <h4 class="pc-name">
                      <a href="product-detail.html">Goolie Shockproof Back Cover for iPhone 16 Pro</a>
                    </h4>
                    <div class="pc-price">
                      <strong class="price-now">₹299</strong>
                      <del class="price-old">₹599</del>
                      <span class="pc-off">50% OFF</span>
                    </div>
                    <p class="pc-save">You save ₹300</p>
                    <div class="pc-btns">
                      <button type="button" class="pc-cart" data-id="SKU-COV-IP16P"
                        data-name="Goolie Shockproof Back Cover for iPhone 16 Pro" data-toast-title="Added to Cart"
                        data-toast-text="Goolie Shockproof Back Cover for iPhone 16 Pro has been added to your cart."
                        data-toast-type="success">
                        Add to Cart
                      </button>
                      <a href="product-detail.html" class="pc-buy">Buy Now</a>
                    </div>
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
    </div>
  </section>

  <section class="home-secL">
    <div class="container">
      <div class="heading">
        <span>Lifestyle</span>
        <h3>Made for Your <span>Everyday Moments.</span></h3>
        <p>
          From staying connected to adding a personal touch to your phone,
          discover accessories that fit naturally into your routine.
        </p>
      </div>

      <div class="swiper-wrap">
        <div class="swiper commanSlider" data-mob="2" data-sm="2.1" data-lg="3" data-xl="3">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <a href="all-product-listing.html" class="ls-card">
                <span class="ls-pic">
                  <img src="{{ asset('assets/images/home/comman1.png')}}" alt="Wireless listening with earbuds" loading="lazy" />
                  <span class="ls-num">01</span>
                  <i class="ls-go fa-solid fa-arrow-right"></i>
                </span>
                <span class="ls-info">
                  <small>Wireless Listening</small>
                  <h4>Music, Calls &amp; Everything In Between</h4>
                  <p>Stay connected wherever your day takes you.</p>
                </span>
              </a>
            </div>

            <div class="swiper-slide">
              <a href="all-product-listing.html" class="ls-card">
                <span class="ls-pic">
                  <img src="{{ asset('assets/images/home/comman2.png')}}" alt="Charging your device" loading="lazy" />
                  <span class="ls-num">02</span>
                  <i class="ls-go fa-solid fa-arrow-right"></i>
                </span>
                <span class="ls-info">
                  <small>Charging Your Device</small>
                  <h4>Stay Powered Through Your Day</h4>
                  <p>Chargers, cables and power banks for every routine.</p>
                </span>
              </a>
            </div>

            <div class="swiper-slide">
              <a href="all-product-listing.html" class="ls-card">
                <span class="ls-pic">
                  <img src="{{ asset('assets/images/home/comman4.png')}}" alt="Protecting and styling your phone" loading="lazy" />
                  <span class="ls-num">03</span>
                  <i class="ls-go fa-solid fa-arrow-right"></i>
                </span>
                <span class="ls-info">
                  <small>Protect &amp; Style</small>
                  <h4>Add a Personal Touch to Your Phone</h4>
                  <p>Covers that fit your device and your style.</p>
                </span>
              </a>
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

      <div class="ls-foot">
        <a href="all-product-listing.html" class="btn btn-black">Shop All Products</a>
      </div>
    </div>
  </section>

  <section class="home-secM">
    <div class="container">
      <div class="heading">
        <span>Reviews</span>
        <h3>Loved by <span>Our Customers</span></h3>
        <p>Real experiences from people who shop with Goolie.</p>
      </div>

      <div class="swiper-wrap">
        <div class="swiper singleSlider">
          <div class="swiper-wrapper">
            <!-- Har slide me sirf asli customer review lagao, naam customer ki permission ke saath -->
            <div class="swiper-slide">
              <div class="rv-slide">
                <p class="rv-text">
                  The 20W charger fills my phone from 20% to 70% in about
                  half an hour. It stays cool, the build feels solid, and it
                  has not missed a single day since I bought it.
                </p>
                <span class="rv-name">Rohit Sharma</span>
                <span class="rv-verified"><i class="fa-solid fa-circle-check"></i>Verified
                  Purchase</span>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="rv-slide">
                <p class="rv-text">
                  Battery on these earbuds easily lasts my whole workday and
                  the sound is clear on calls. For this price I honestly did
                  not expect this much bass.
                </p>
                <span class="rv-name">Priya Verma</span>
                <span class="rv-verified"><i class="fa-solid fa-circle-check"></i>Verified
                  Purchase</span>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="rv-slide">
                <p class="rv-text">
                  Ordered the shockproof cover for my iPhone and it fit
                  perfectly on day one. Already survived two drops from my
                  desk without a single scratch.
                </p>
                <span class="rv-name">Aman Gupta</span>
                <span class="rv-verified"><i class="fa-solid fa-circle-check"></i>Verified
                  Purchase</span>
              </div>
            </div>

            <div class="swiper-slide">
              <div class="rv-slide">
                <p class="rv-text">
                  The braided USB-C cable feels far stronger than the ones I
                  kept replacing. Fast charging works properly and delivery
                  reached me in just three days.
                </p>
                <span class="rv-name">Sneha Iyer</span>
                <span class="rv-verified"><i class="fa-solid fa-circle-check"></i>Verified
                  Purchase</span>
              </div>
            </div>
          </div>

          <div class="swiper-pagination"></div>
        </div>
      </div>

      <!-- Numbers sirf tab dikhana jab client asli data de, warna .rv-stats poora hata do -->
      <div class="rv-stats">
        <div class="rv-stat">
          <strong>100k</strong>
          <h4>Happy Customers</h4>
          <p>Shoppers who trust Goolie every day.</p>
        </div>

        <div class="rv-stat">
          <strong>100k</strong>
          <h4>Orders Delivered</h4>
          <p>Packed with care and sent across India.</p>
        </div>
      </div>

      <div class="rv-foot">
        <a href="javascript:void(0)" class="btn btn-outline-black">Read All Reviews</a>
      </div>
    </div>
  </section>

  <section class="home-secR">
    <div class="container">
      <div class="heading">
        <span>Goolie Reels</span>
        <h3>Watch. Explore. <span>Get Inspired.</span></h3>
        <p>
          Discover the latest trends, products and everyday tech inspiration
          through Goolie Reels.
        </p>
      </div>

      <div class="swiper-wrap">
        <div class="swiper commanSlider" data-mob="2" data-sm="3.2" data-lg="4" data-xl="4">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <article class="rl-card" tabindex="0" role="button" aria-label="Play reel" data-index="0"
                data-video="{{ asset('assets/video/reel1.mp4')}}">
                <img class="rl-img" src="{{ asset('assets/images/home/cat1.jpg')}}" alt="Fast charger demo" loading="lazy" />
                <span class="rl-tag"><i class="fa-brands fa-instagram"></i>Reel</span>
                <div class="rl-over">
                  <div class="rl-text">
                    <h4>Fast Charger Demo</h4>
                    <small>See it in action</small>
                  </div>
                  <button type="button" class="play-btn" aria-label="Play"></button>
                </div>
              </article>
            </div>

            <div class="swiper-slide">
              <article class="rl-card" tabindex="0" role="button" aria-label="Play reel" data-index="1"
                data-video="{{ asset('assets/video/reel2.mp4')}}">
                <img class="rl-img" src="{{ asset('assets/images/home/cat6.jpg')}}" alt="Wireless earbuds unboxing" loading="lazy" />
                <span class="rl-tag"><i class="fa-brands fa-instagram"></i>Reel</span>
                <div class="rl-over">
                  <div class="rl-text">
                    <h4>Earbuds Unboxing</h4>
                    <small>Sound that moves with you</small>
                  </div>
                  <button type="button" class="play-btn" aria-label="Play"></button>
                </div>
              </article>
            </div>

            <div class="swiper-slide">
              <article class="rl-card" tabindex="0" role="button" aria-label="Play reel" data-index="2"
                data-video="{{ asset('assets/video/reel3.mp4')}}">
                <img class="rl-img" src="{{ asset('assets/images/home/cat3.jpg')}}" alt="Shockproof cover drop test" loading="lazy" />
                <span class="rl-tag"><i class="fa-brands fa-instagram"></i>Reel</span>
                <div class="rl-over">
                  <div class="rl-text">
                    <h4>Cover Drop Test</h4>
                    <small>Protection you can see</small>
                  </div>
                  <button type="button" class="play-btn" aria-label="Play"></button>
                </div>
              </article>
            </div>

            <div class="swiper-slide">
              <article class="rl-card" tabindex="0" role="button" aria-label="Play reel" data-index="3"
                data-video="{{ asset('assets/video/reel4.mp4')}}">
                <img class="rl-img" src="{{ asset('assets/images/home/cat4.jpg')}}" alt="Everyday carry accessories" loading="lazy" />
                <span class="rl-tag"><i class="fa-brands fa-instagram"></i>Reel</span>
                <div class="rl-over">
                  <div class="rl-text">
                    <h4>Everyday Carry</h4>
                    <small>Cables, power banks &amp; more</small>
                  </div>
                  <button type="button" class="play-btn" aria-label="Play"></button>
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

      <div class="rl-foot">
        <a href="javascript:void(0)" target="_blank" rel="noopener" class="btn btn-black">
          Follow Us on Instagram
          <i class="fa-brands fa-instagram"></i>
        </a>
      </div>
    </div>
  </section>

  <section class="home-secO">
    <div class="container">
      <div class="heading">
        <span>FAQ</span>
        <h3>Got Questions? <br /><span>We've Got Answers.</span></h3>
        <p>Quick answers to the things customers ask us the most.</p>
      </div>

      <div class="accordion-wrapper fq-list">
        <div class="accordion-item fq-item">
          <div class="accordion-header fq-head">
            <h4>How can I find a cover compatible with my phone?</h4>
            <span class="accordion-icon">+</span>
          </div>
          <div class="accordion-content fq-body">
            <p>
              Use the Find Accessories for Your Device section on the
              homepage. Choose your phone brand and model, and you will see
              covers made for your exact device.
            </p>
          </div>
        </div>

        <div class="accordion-item fq-item">
          <div class="accordion-header fq-head">
            <h4>
              How do I know if a charger is compatible with my device?
            </h4>
            <span class="accordion-icon">+</span>
          </div>
          <div class="accordion-content fq-body">
            <p>
              Check your phone's charging port type and its supported
              charging speed. Pick a charger that matches the port and
              offers the same or higher wattage.
            </p>
          </div>
        </div>

        <div class="accordion-item fq-item">
          <div class="accordion-header fq-head">
            <h4>What payment methods are accepted?</h4>
            <span class="accordion-icon">+</span>
          </div>
          <div class="accordion-content fq-body">
            <p>
              Payment methods accepted on the store will be listed here.
              Final details to be confirmed with the client.
            </p>
          </div>
        </div>

        <div class="accordion-item fq-item">
          <div class="accordion-header fq-head">
            <h4>How can I track my order?</h4>
            <span class="accordion-icon">+</span>
          </div>
          <div class="accordion-content fq-body">
            <p>
              Once your order is shipped, you will receive tracking details.
              You can also check the status anytime from the My Orders
              section of your account.
            </p>
          </div>
        </div>

        <div class="accordion-item fq-item">
          <div class="accordion-header fq-head">
            <h4>What is the return and replacement policy?</h4>
            <span class="accordion-icon">+</span>
          </div>
          <div class="accordion-content fq-body">
            <p>
              Return and replacement terms, including the time window and
              conditions, will be listed here. Final policy to be confirmed
              with the client.
            </p>
            <a href="javascript:void(0)" class="fq-link">View Policy</a>
          </div>
        </div>

        <div class="accordion-item fq-item">
          <div class="accordion-header fq-head">
            <h4>How can I contact customer support?</h4>
            <span class="accordion-icon">+</span>
          </div>
          <div class="accordion-content fq-body">
            <p>
              You can reach our support team through the Contact page.
              Support email, phone number and timings will be added here
              once confirmed.
            </p>
            <a href="javascript:void(0)" class="fq-link">Contact Support</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="home-secQ">
    <div class="container">
      <div class="nl-grid">
        <div class="nl-left">
          <div class="heading">
            <span>Newsletter</span>
            <h3>Stay Connected <br /><span>with Goolie.</span></h3>
            <p>
              Subscribe to get updates on new arrivals, exclusive deals and
              the latest collections.
            </p>
          </div>

          <ul class="nl-points">
            <li><i class="fa-solid fa-bolt"></i>New Arrivals</li>
            <li><i class="fa-solid fa-tags"></i>Exclusive Deals</li>
            <li>
              <i class="fa-solid fa-wand-magic-sparkles"></i>Latest
              Collections
            </li>
          </ul>
        </div>

        <div class="nl-card">
          <span class="nl-arch"></span>

          <form class="form nl-form" action="javascript:void(0)">
            <div class="nl-row">
              <div class="form-group">
                <input type="email" id="nlEmail" name="email" placeholder=" " required />
                <label for="nlEmail">Enter your email address</label>
              </div>
              <button type="submit" class="btn btn-black">
                Subscribe Now
              </button>
            </div>

            <label class="nl-consent" for="nlConsent">
              <input type="checkbox" id="nlConsent" name="consent" required />
              <span>I agree to receive emails from Goolie about offers and new
                products. You can unsubscribe anytime. Read our
                <a href="javascript:void(0)">Privacy Policy</a>.</span>
            </label>
          </form>
        </div>
      </div>
    </div>
  </section>

@endsection