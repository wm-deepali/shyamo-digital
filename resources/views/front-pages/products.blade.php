@extends('layouts.app')
@section('title', 'All product listing | Mobile Accessories & Mobile Covers')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/product-listing/product-listing.css') }}">
@endpush

@section('content')


  <section class="listing-banner">
    <div class="container">
      <ul class="crumb">
        <li><a href="index.html">Home</a></li>
        <li><i class="fa-solid fa-chevron-right"></i></li>
        <li class="current">Shop All</li>
      </ul>
      <div class="banner-grid">
        <div class="banner-content">
          <span class="eyebrow">Shop All Products</span>
          <h1 class="banner-title">
            Everything Your Phone <span>Needs.</span>
          </h1>
          <p class="banner-desc">
            Chargers, earbuds, cables, power banks and covers, all in one
            place. Filter by phone model, budget and usage to find your
            match.
          </p>
          <div class="banner-btns">
            <a href="all-product-listing.html" class="btn btn-black">Shop All Products</a>
            <a href="#listingCollect" class="btn btn-outline-black">Find Your Device</a>
          </div>
          <ul class="banner-note">
            <li>Free Shipping above ₹499</li>
            <li>Secure Payments</li>
            <li>Easy Returns</li>
          </ul>
        </div>
        <div class="banner-visual">
          <span class="banner-panel"></span>
          <img src="{{ asset('assets/images/home/banner-hero.png') }}" alt="Goolie chargers, earbuds and mobile covers" />
          <div class="img-tag">
            <span class="tag-gem"></span>
            <span class="tag-text">
              <b>Goolie</b>
              <small>by Shyamo Digital</small>
            </span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="listing-collect" id="listingCollect">
    <div class="container">
      <div class="heading">
        <span>Shop by Collection</span>
        <h3>Find Your <span>Perfect Match</span></h3>
        <p>
          Browse by category, phone model, budget, deals or the way you use
          your phone.
        </p>
      </div>

      <ul class="tab-nav cl-nav">
        <li data-tab="1" class="active">
          <i class="fa-solid fa-layer-group"></i>Categories
        </li>
        <li data-tab="2">
          <i class="fa-solid fa-mobile-screen-button"></i>Phone Model
        </li>
        <li data-tab="3">
          <i class="fa-solid fa-indian-rupee-sign"></i>Budget
        </li>
        <li data-tab="4">
          <i class="fa-solid fa-tags"></i>Deals &amp; Offers
        </li>
        <li data-tab="5"><i class="fa-solid fa-bolt"></i>Usage</li>
      </ul>

      <div class="tab-nav-content cl-content">
        <div class="tabs active" data-tab="1">
          <p class="cl-note">Pick a category to start shopping.</p>
          <div class="swiper-wrap">
            <div class="swiper commanSlider" data-mob="1.2" data-sm="2.2" data-lg="3" data-xl="3">
              <div class="swiper-wrapper">
                <div class="swiper-slide">
                  <article class="cl-cat">
                    <a href="javascript:void(0)" class="cl-cat-head">
                      <span class="cl-ico"><i class="fa-solid fa-plug"></i></span>
                      <div class="cl-cat-text">
                        <h4>Chargers &amp; Adapters</h4>
                        <small>Fast Chargers, Wall Adapters</small>
                      </div>
                      <i class="cl-go fa-solid fa-arrow-right"></i>
                    </a>
                  </article>
                </div>
                <div class="swiper-slide">
                  <article class="cl-cat">
                    <a href="javascript:void(0)" class="cl-cat-head">
                      <span class="cl-ico"><i class="fa-solid fa-headphones"></i></span>
                      <div class="cl-cat-text">
                        <h4>Wireless Earbuds</h4>
                        <small>Bluetooth Earbuds, Neckbands</small>
                      </div>
                      <i class="cl-go fa-solid fa-arrow-right"></i>
                    </a>
                  </article>
                </div>
                <div class="swiper-slide">
                  <article class="cl-cat">
                    <a href="javascript:void(0)" class="cl-cat-head">
                      <span class="cl-ico"><i class="fa-solid fa-headphones-simple"></i></span>
                      <div class="cl-cat-text">
                        <h4>Earphones</h4>
                        <small>Wired, With Mic</small>
                      </div>
                      <i class="cl-go fa-solid fa-arrow-right"></i>
                    </a>
                  </article>
                </div>
                <div class="swiper-slide">
                  <article class="cl-cat">
                    <a href="javascript:void(0)" class="cl-cat-head">
                      <span class="cl-ico"><i class="fa-solid fa-link"></i></span>
                      <div class="cl-cat-text">
                        <h4>Charging Cables</h4>
                        <small>USB-C, Lightning, Micro USB</small>
                      </div>
                      <i class="cl-go fa-solid fa-arrow-right"></i>
                    </a>
                  </article>
                </div>
                <div class="swiper-slide">
                  <article class="cl-cat">
                    <a href="javascript:void(0)" class="cl-cat-head">
                      <span class="cl-ico"><i class="fa-solid fa-battery-full"></i></span>
                      <div class="cl-cat-text">
                        <h4>Power Banks</h4>
                        <small>10000mAh, 20000mAh</small>
                      </div>
                      <i class="cl-go fa-solid fa-arrow-right"></i>
                    </a>
                  </article>
                </div>
                <div class="swiper-slide">
                  <article class="cl-cat">
                    <a href="javascript:void(0)" class="cl-cat-head">
                      <span class="cl-ico"><i class="fa-solid fa-mobile-screen-button"></i></span>
                      <div class="cl-cat-text">
                        <h4>Mobile Covers</h4>
                        <small>Back Covers &amp; Cases</small>
                      </div>
                      <i class="cl-go fa-solid fa-arrow-right"></i>
                    </a>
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

        <div class="tabs" data-tab="2">
          <p class="cl-note">
            Select your model to get the best accessories.
          </p>
          <div class="swiper-wrap">
            <div class="swiper commanSlider" data-mob="1.2" data-sm="2.2" data-lg="3" data-xl="4">
              <div class="swiper-wrapper">
                <div class="swiper-slide">
                  <a href="shop.html?brand=realme" class="cl-tile"><span class="cl-ico"><img src="{{ asset('assets/icon/mobile.svg') }}"
                        alt="" /></span><span class="cl-tile-text"><strong>Realme</strong><small>Covers &amp;
                        accessories</small></span><i class="cl-go fa-solid fa-arrow-right"></i></a>
                </div>
                <div class="swiper-slide">
                  <a href="shop.html?brand=oppo" class="cl-tile"><span class="cl-ico"><img src="{{ asset('assets/icon/mobile.svg') }}"
                        alt="" /></span><span class="cl-tile-text"><strong>OPPO</strong><small>Covers &amp;
                        accessories</small></span><i class="cl-go fa-solid fa-arrow-right"></i></a>
                </div>
                <div class="swiper-slide">
                  <a href="shop.html?brand=vivo" class="cl-tile"><span class="cl-ico"><img src="{{ asset('assets/icon/mobile.svg') }}"
                        alt="" /></span><span class="cl-tile-text"><strong>vivo</strong><small>Covers &amp;
                        accessories</small></span><i class="cl-go fa-solid fa-arrow-right"></i></a>
                </div>
                <div class="swiper-slide">
                  <a href="shop.html?brand=redmi-xiaomi" class="cl-tile"><span class="cl-ico"><img
                        src="{{ asset('assets/icon/mobile.svg') }}" alt="" /></span><span class="cl-tile-text"><strong>Redmi /
                        Xiaomi</strong><small>Covers &amp; accessories</small></span><i
                      class="cl-go fa-solid fa-arrow-right"></i></a>
                </div>
                <div class="swiper-slide">
                  <a href="shop.html?brand=oneplus" class="cl-tile"><span class="cl-ico"><img src="{{ asset('assets/icon/mobile.svg') }}"
                        alt="" /></span><span class="cl-tile-text"><strong>OnePlus</strong><small>Covers &amp;
                        accessories</small></span><i class="cl-go fa-solid fa-arrow-right"></i></a>
                </div>
                <div class="swiper-slide">
                  <a href="shop.html?brand=samsung" class="cl-tile"><span class="cl-ico"><img src="{{ asset('assets/icon/mobile.svg') }}"
                        alt="" /></span><span class="cl-tile-text"><strong>Samsung Galaxy</strong><small>Covers &amp;
                        accessories</small></span><i class="cl-go fa-solid fa-arrow-right"></i></a>
                </div>
                <div class="swiper-slide">
                  <a href="shop.html?brand=apple" class="cl-tile"><span class="cl-ico"><img src="{{ asset('assets/icon/mobile.svg') }}"
                        alt="" /></span><span class="cl-tile-text"><strong>Apple iPhone</strong><small>Covers &amp;
                        accessories</small></span><i class="cl-go fa-solid fa-arrow-right"></i></a>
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

        <div class="tabs" data-tab="3">
          <p class="cl-note">Browse the products based on your budget.</p>
          <div class="swiper-wrap">
            <div class="swiper commanSlider" data-mob="1.2" data-sm="2.2" data-lg="3" data-xl="4">
              <div class="swiper-wrapper">
                <div class="swiper-slide">
                  <a href="shop.html?min=2000" class="cl-tile"><span class="cl-ico"><i
                        class="fa-solid fa-indian-rupee-sign"></i></span><span class="cl-tile-text"><strong>₹2,000 &amp;
                        Above</strong><small>Premium picks</small></span><i class="cl-go fa-solid fa-arrow-right"></i></a>
                </div>
                <div class="swiper-slide">
                  <a href="shop.html?min=1000&max=1999" class="cl-tile"><span class="cl-ico"><i
                        class="fa-solid fa-indian-rupee-sign"></i></span><span class="cl-tile-text"><strong>₹1,000 –
                        ₹1,999</strong><small>Power banks &amp; combos</small></span><i
                      class="cl-go fa-solid fa-arrow-right"></i></a>
                </div>
                <div class="swiper-slide">
                  <a href="shop.html?min=500&max=999" class="cl-tile"><span class="cl-ico"><i
                        class="fa-solid fa-indian-rupee-sign"></i></span><span class="cl-tile-text"><strong>₹500 –
                        ₹999</strong><small>Adapters &amp; earbuds</small></span><i
                      class="cl-go fa-solid fa-arrow-right"></i></a>
                </div>
                <div class="swiper-slide">
                  <a href="shop.html?min=300&max=499" class="cl-tile"><span class="cl-ico"><i
                        class="fa-solid fa-indian-rupee-sign"></i></span><span class="cl-tile-text"><strong>₹300 –
                        ₹499</strong><small>Chargers &amp; earphones</small></span><i
                      class="cl-go fa-solid fa-arrow-right"></i></a>
                </div>
                <div class="swiper-slide">
                  <a href="shop.html?max=299" class="cl-tile"><span class="cl-ico"><i
                        class="fa-solid fa-indian-rupee-sign"></i></span><span class="cl-tile-text"><strong>Under
                        ₹299</strong><small>Cables, covers &amp; more</small></span><i
                      class="cl-go fa-solid fa-arrow-right"></i></a>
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

        <div class="tabs" data-tab="4">
          <p class="cl-note">
            Purchase with value deals &amp; ongoing offers.
          </p>
          <div class="swiper-wrap">
            <div class="swiper commanSlider" data-mob="1.2" data-sm="2.2" data-lg="3" data-xl="4">
              <div class="swiper-wrapper">
                <div class="swiper-slide">
                  <a href="shop.html?offer=clearance" class="cl-tile"><span class="cl-ico"><i
                        class="fa-solid fa-fire"></i></span><span class="cl-tile-text"><strong>Clearance
                        Sale</strong><small>Last pieces, lowest prices</small></span><i
                      class="cl-go fa-solid fa-arrow-right"></i></a>
                </div>
                <div class="swiper-slide">
                  <a href="shop.html?offer=best-deals" class="cl-tile"><span class="cl-ico"><i
                        class="fa-solid fa-percent"></i></span><span class="cl-tile-text"><strong>Best
                        Deals</strong><small>Top value picks</small></span><i
                      class="cl-go fa-solid fa-arrow-right"></i></a>
                </div>
                <div class="swiper-slide">
                  <a href="shop.html?offer=combo" class="cl-tile"><span class="cl-ico"><i
                        class="fa-solid fa-boxes-stacked"></i></span><span class="cl-tile-text"><strong>Combo
                        Deals</strong><small>Bundles that save more</small></span><i
                      class="cl-go fa-solid fa-arrow-right"></i></a>
                </div>
                <div class="swiper-slide">
                  <a href="shop.html?offer=special" class="cl-tile"><span class="cl-ico"><i
                        class="fa-solid fa-gift"></i></span><span class="cl-tile-text"><strong>Special
                        Offers</strong><small>Ongoing offers &amp; coupons</small></span><i
                      class="cl-go fa-solid fa-arrow-right"></i></a>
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

        <div class="tabs" data-tab="5">
          <p class="cl-note">
            Shop by usage and fulfil your requirement fast.
          </p>
          <div class="swiper-wrap">
            <div class="swiper commanSlider" data-mob="1.2" data-sm="2.2" data-lg="3" data-xl="4">
              <div class="swiper-wrapper">
                <div class="swiper-slide">
                  <a href="shop.html?usage=everyday" class="cl-tile"><span class="cl-ico"><i
                        class="fa-solid fa-mobile-screen-button"></i></span><span class="cl-tile-text"><strong>Everyday
                        Essentials</strong><small>Daily must-haves</small></span><i
                      class="cl-go fa-solid fa-arrow-right"></i></a>
                </div>
                <div class="swiper-slide">
                  <a href="shop.html?usage=travel" class="cl-tile"><span class="cl-ico"><i
                        class="fa-solid fa-suitcase-rolling"></i></span><span class="cl-tile-text"><strong>Travel
                        Essentials</strong><small>Pack light, stay charged</small></span><i
                      class="cl-go fa-solid fa-arrow-right"></i></a>
                </div>
                <div class="swiper-slide">
                  <a href="shop.html?usage=gaming" class="cl-tile"><span class="cl-ico"><i
                        class="fa-solid fa-gamepad"></i></span><span
                      class="cl-tile-text"><strong>Gaming</strong><small>Play longer, play better</small></span><i
                      class="cl-go fa-solid fa-arrow-right"></i></a>
                </div>
                <div class="swiper-slide">
                  <a href="shop.html?usage=audio" class="cl-tile"><span class="cl-ico"><i
                        class="fa-solid fa-headphones"></i></span><span class="cl-tile-text"><strong>Audio &amp;
                        Music</strong><small>Sound that moves with you</small></span><i
                      class="cl-go fa-solid fa-arrow-right"></i></a>
                </div>
                <div class="swiper-slide">
                  <a href="shop.html?usage=fast-charging" class="cl-tile"><span class="cl-ico"><i
                        class="fa-solid fa-bolt"></i></span><span class="cl-tile-text"><strong>Fast
                        Charging</strong><small>Top up quicker</small></span><i
                      class="cl-go fa-solid fa-arrow-right"></i></a>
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
  </section>

  <section class="listing-main" id="listingMain">
    <div class="container">
      <input type="checkbox" id="filterToggle" class="filter-toggle" hidden />

      <div class="listing-toolbar">
        <p class="listing-count">
          Showing <b>1–8</b> of <b>128</b> products
        </p>
        <div class="listing-tools">
          <label for="filterToggle" class="tool-btn"><i class="fa-solid fa-sliders"></i> Filter</label>
          <div class="view-switch" aria-label="Grid view">
            <button type="button" class="view-btn" data-cols="3" aria-label="3 columns">
              <i class="fa-solid fa-table-cells-large"></i>
            </button>
            <button type="button" class="view-btn active" data-cols="4" aria-label="4 columns">
              <i class="fa-solid fa-table-cells"></i>
            </button>
          </div>
          <div class="listing-sort">
            <label for="listingSort">Sort By</label>
            <div class="sort-box">
              <select id="listingSort" name="sort">
                <option value="recommended">Recommended</option>
                <option value="newest">New Arrivals</option>
                <option value="sold">Best Selling</option>
                <option value="rating">Customer Rating</option>
                <option value="discount">Biggest Discount</option>
                <option value="low">Price: Low to High</option>
                <option value="high">Price: High to Low</option>
              </select>
              <i class="fa-solid fa-chevron-down"></i>
            </div>
          </div>
        </div>
      </div>

      <div class="listing-layout">
        <label for="filterToggle" class="filter-overlay" aria-hidden="true"></label>

        <form class="listing-filter" id="filterPanel" action="#" method="get" aria-label="Product filters">
          <div class="f-head">
            <div class="f-ttl">
              <span class="f-icon"><i class="fa-solid fa-sliders"></i></span>
              <h4>Filter By</h4>
            </div>
            <button type="reset" class="f-clear">Clear All</button>
            <label for="filterToggle" class="f-close" aria-label="Close filters"><i class="fa-solid fa-xmark"></i></label>
          </div>

          <div class="f-scroll">
            <details class="f-group" open>
              <summary>
                <span class="f-ico"><i class="fa-solid fa-layer-group"></i></span>Category
              </summary>
              <div class="f-body">
                <div class="f-tree">
                  <div class="f-cat">
                    <label class="f-check f-parent"><input type="checkbox" name="category" value="chargers" /><span
                        class="f-box"></span><span class="f-text">Chargers &amp; Adapters</span></label>
                    <div class="f-sub">
                      <label class="f-check"><input type="checkbox" name="sub" value="fast-chargers" /><span
                          class="f-box"></span><span class="f-text">Fast Chargers</span></label>
                      <label class="f-check"><input type="checkbox" name="sub" value="wall-adapters" /><span
                          class="f-box"></span><span class="f-text">Wall Adapters</span></label>
                    </div>
                  </div>
                  <div class="f-cat">
                    <label class="f-check f-parent"><input type="checkbox" name="category" value="earbuds" /><span
                        class="f-box"></span><span class="f-text">Wireless Earbuds</span></label>
                    <div class="f-sub">
                      <label class="f-check"><input type="checkbox" name="sub" value="bluetooth-earbuds" /><span
                          class="f-box"></span><span class="f-text">Bluetooth Earbuds</span></label>
                      <label class="f-check"><input type="checkbox" name="sub" value="neckbands" /><span
                          class="f-box"></span><span class="f-text">Neckbands</span></label>
                    </div>
                  </div>
                  <div class="f-cat">
                    <label class="f-check f-parent"><input type="checkbox" name="category" value="earphones" /><span
                        class="f-box"></span><span class="f-text">Earphones</span></label>
                    <div class="f-sub">
                      <label class="f-check"><input type="checkbox" name="sub" value="wired-earphones" /><span
                          class="f-box"></span><span class="f-text">Wired Earphones</span></label>
                      <label class="f-check"><input type="checkbox" name="sub" value="earphones-mic" /><span
                          class="f-box"></span><span class="f-text">Earphones with Mic</span></label>
                    </div>
                  </div>
                  <div class="f-cat">
                    <label class="f-check f-parent"><input type="checkbox" name="category" value="cables" /><span
                        class="f-box"></span><span class="f-text">Charging Cables</span></label>
                    <div class="f-sub">
                      <label class="f-check"><input type="checkbox" name="sub" value="usb-c-cable" /><span
                          class="f-box"></span><span class="f-text">USB-C</span></label>
                      <label class="f-check"><input type="checkbox" name="sub" value="lightning-cable" /><span
                          class="f-box"></span><span class="f-text">Lightning</span></label>
                      <label class="f-check"><input type="checkbox" name="sub" value="micro-usb-cable" /><span
                          class="f-box"></span><span class="f-text">Micro USB</span></label>
                    </div>
                  </div>
                  <div class="f-cat">
                    <label class="f-check f-parent"><input type="checkbox" name="category" value="power-banks" /><span
                        class="f-box"></span><span class="f-text">Power Banks</span></label>
                    <div class="f-sub">
                      <label class="f-check"><input type="checkbox" name="sub" value="10000mah" /><span
                          class="f-box"></span><span class="f-text">10000mAh</span></label>
                      <label class="f-check"><input type="checkbox" name="sub" value="20000mah" /><span
                          class="f-box"></span><span class="f-text">20000mAh</span></label>
                    </div>
                  </div>
                  <div class="f-cat">
                    <label class="f-check f-parent"><input type="checkbox" name="category" value="covers" /><span
                        class="f-box"></span><span class="f-text">Mobile Covers</span></label>
                    <div class="f-sub">
                      <label class="f-check"><input type="checkbox" name="sub" value="transparent" /><span
                          class="f-box"></span><span class="f-text">Transparent</span></label>
                      <label class="f-check"><input type="checkbox" name="sub" value="minimal" /><span
                          class="f-box"></span><span class="f-text">Minimal</span></label>
                      <label class="f-check"><input type="checkbox" name="sub" value="printed" /><span
                          class="f-box"></span><span class="f-text">Printed</span></label>
                      <label class="f-check"><input type="checkbox" name="sub" value="premium" /><span
                          class="f-box"></span><span class="f-text">Premium</span></label>
                      <label class="f-check"><input type="checkbox" name="sub" value="protective" /><span
                          class="f-box"></span><span class="f-text">Protective</span></label>
                    </div>
                  </div>
                </div>
              </div>
            </details>

            <details class="f-group" open>
              <summary>
                <span class="f-ico"><i class="fa-solid fa-mobile-screen-button"></i></span>Phone Model
              </summary>
              <div class="f-body f-chips">
                <label class="f-chip"><input type="checkbox" name="model" value="realme" /><span>Realme</span></label>
                <label class="f-chip"><input type="checkbox" name="model" value="oppo" /><span>OPPO</span></label>
                <label class="f-chip"><input type="checkbox" name="model" value="vivo" /><span>vivo</span></label>
                <label class="f-chip"><input type="checkbox" name="model" value="redmi-xiaomi" /><span>Redmi /
                    Xiaomi</span></label>
                <label class="f-chip"><input type="checkbox" name="model" value="oneplus" /><span>OnePlus</span></label>
                <label class="f-chip"><input type="checkbox" name="model" value="samsung" /><span>Samsung
                    Galaxy</span></label>
                <label class="f-chip"><input type="checkbox" name="model" value="apple" /><span>Apple
                    iPhone</span></label>
              </div>
            </details>

            <details class="f-group" open>
              <summary>
                <span class="f-ico"><i class="fa-solid fa-indian-rupee-sign"></i></span>Price
              </summary>
              <div class="f-body f-price">
                <div>
                  <p class="f-label">Quick Budget</p>
                  <div class="f-chips">
                    <label class="f-chip"><input type="checkbox" name="budget" value="0-299" /><span>Under
                        ₹299</span></label>
                    <label class="f-chip"><input type="checkbox" name="budget" value="300-499" /><span>₹300 –
                        ₹499</span></label>
                    <label class="f-chip"><input type="checkbox" name="budget" value="500-999" /><span>₹500 –
                        ₹999</span></label>
                    <label class="f-chip"><input type="checkbox" name="budget" value="1000-1999" /><span>₹1,000 –
                        ₹1,999</span></label>
                    <label class="f-chip"><input type="checkbox" name="budget" value="2000+" /><span>₹2,000 &amp;
                        Above</span></label>
                  </div>
                </div>
                <div>
                  <p class="f-label">Custom Range</p>
                  <div class="price-range" data-min="0" data-max="5000">
                    <div class="range-track">
                      <span class="range-fill"></span>
                    </div>
                    <input type="range" class="range-min" min="0" max="5000" step="100" value="0"
                      aria-label="Minimum price" />
                    <input type="range" class="range-max" min="0" max="5000" step="100" value="5000"
                      aria-label="Maximum price" />
                  </div>
                  <div class="price-inputs">
                    <label><span>Min</span><b>₹</b><input type="number" name="price_min" class="in-min" value="0" min="0"
                        max="5000" step="100" /></label>
                    <i class="price-dash"></i>
                    <label><span>Max</span><b>₹</b><input type="number" name="price_max" class="in-max" value="5000"
                        min="0" max="5000" step="100" /></label>
                  </div>
                </div>
              </div>
            </details>

            <details class="f-group">
              <summary>
                <span class="f-ico"><i class="fa-solid fa-tags"></i></span>Deals &amp; Offers
              </summary>
              <div class="f-body f-switches">
                <label class="f-switch"><input type="checkbox" name="offer" value="clearance" /><span
                    class="f-text">Clearance Sale<small>Last pieces at special prices</small></span><span
                    class="f-track"></span></label>
                <label class="f-switch"><input type="checkbox" name="offer" value="best-deals" /><span class="f-text">Best
                    Deals<small>Top value picks</small></span><span class="f-track"></span></label>
                <label class="f-switch"><input type="checkbox" name="offer" value="combo" /><span class="f-text">Combo
                    Deals<small>Bundles that save more</small></span><span class="f-track"></span></label>
                <label class="f-switch"><input type="checkbox" name="offer" value="special" /><span class="f-text">Special
                    Offers<small>Ongoing offers and coupons</small></span><span class="f-track"></span></label>
              </div>
            </details>

            <details class="f-group">
              <summary>
                <span class="f-ico"><i class="fa-solid fa-bolt"></i></span>Usage
              </summary>
              <div class="f-body f-chips">
                <label class="f-chip"><input type="checkbox" name="usage" value="everyday" /><span>Everyday
                    Essentials</span></label>
                <label class="f-chip"><input type="checkbox" name="usage" value="travel" /><span>Travel
                    Essentials</span></label>
                <label class="f-chip"><input type="checkbox" name="usage" value="gaming" /><span>Gaming</span></label>
                <label class="f-chip"><input type="checkbox" name="usage" value="audio" /><span>Audio &amp;
                    Music</span></label>
                <label class="f-chip"><input type="checkbox" name="usage" value="fast-charging" /><span>Fast
                    Charging</span></label>
              </div>
            </details>

            <details class="f-group">
              <summary>
                <span class="f-ico"><i class="fa-solid fa-gauge-high"></i></span>Wattage
              </summary>
              <div class="f-body f-chips">
                <label class="f-chip"><input type="checkbox" name="wattage" value="10" /><span>Up to 10W</span></label>
                <label class="f-chip"><input type="checkbox" name="wattage" value="18" /><span>18W</span></label>
                <label class="f-chip"><input type="checkbox" name="wattage" value="20" /><span>20W</span></label>
                <label class="f-chip"><input type="checkbox" name="wattage" value="25" /><span>25W</span></label>
                <label class="f-chip"><input type="checkbox" name="wattage" value="30" /><span>30W</span></label>
                <label class="f-chip"><input type="checkbox" name="wattage" value="33" /><span>33W</span></label>
                <label class="f-chip"><input type="checkbox" name="wattage" value="45" /><span>45W &amp;
                    Above</span></label>
              </div>
            </details>

            <details class="f-group">
              <summary>
                <span class="f-ico"><i class="fa-solid fa-plug"></i></span>Port Type
              </summary>
              <div class="f-body f-chips">
                <label class="f-chip"><input type="checkbox" name="port" value="type-c" /><span>Type-C</span></label>
                <label class="f-chip"><input type="checkbox" name="port"
                    value="lightning" /><span>Lightning</span></label>
                <label class="f-chip"><input type="checkbox" name="port" value="usb-a" /><span>USB-A</span></label>
                <label class="f-chip"><input type="checkbox" name="port" value="micro-usb" /><span>Micro
                    USB</span></label>
                <label class="f-chip"><input type="checkbox" name="port" value="dual" /><span>Dual Port</span></label>
              </div>
            </details>

            <details class="f-group">
              <summary>
                <span class="f-ico"><i class="fa-solid fa-star"></i></span>Customer Rating
              </summary>
              <div class="f-body f-list">
                <label class="f-check"><input type="radio" name="rating" value="4.5" /><span
                    class="f-box is-radio"></span><span class="f-text f-stars"><i class="fa-solid fa-star"></i><i
                      class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                      class="fa-solid fa-star"></i><em>4.5 &amp; Above</em></span></label>
                <label class="f-check"><input type="radio" name="rating" value="4" /><span
                    class="f-box is-radio"></span><span class="f-text f-stars"><i class="fa-solid fa-star"></i><i
                      class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                      class="fa-regular fa-star"></i><em>4.0 &amp; Above</em></span></label>
                <label class="f-check"><input type="radio" name="rating" value="3" /><span
                    class="f-box is-radio"></span><span class="f-text f-stars"><i class="fa-solid fa-star"></i><i
                      class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-regular fa-star"></i><i
                      class="fa-regular fa-star"></i><em>3.0 &amp; Above</em></span></label>
              </div>
            </details>

            <details class="f-group">
              <summary>
                <span class="f-ico"><i class="fa-solid fa-box-open"></i></span>Availability
              </summary>
              <div class="f-body f-switches">
                <label class="f-switch"><input type="checkbox" name="availability" value="in-stock" /><span
                    class="f-text">In Stock Only</span><span class="f-track"></span></label>
                <label class="f-switch"><input type="checkbox" name="availability" value="new" /><span class="f-text">New
                    Arrivals</span><span class="f-track"></span></label>
              </div>
            </details>
          </div>

          <div class="f-foot">
            <button type="reset" class="btn btn-outline-black">
              Clear All
            </button>
            <button type="submit" class="btn btn-black">
              Apply Filters
            </button>
          </div>
        </form>

        <div class="listing-content">
          <div class="listing-grid" id="listingGrid">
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
                <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat1.jpg') }}"
                    alt="Goolie 20W Fast Charger" loading="lazy" /></a>
              </div>
              <div class="pc-body">
                <div class="pc-meta">
                  <span class="pc-brand">Goolie</span><span class="pc-rate"><i class="fa-solid fa-star"></i>4.6
                    <small>(1,248)</small></span>
                </div>
                <h4 class="pc-name">
                  <a href="product-detail.html">Goolie 20W Fast Charger with Type-C Port</a>
                </h4>
                <div class="pc-price">
                  <strong class="price-now">₹499</strong><del class="price-old">₹799</del><span class="pc-off">38%
                    OFF</span>
                </div>
                <p class="pc-save">You save ₹300</p>
                <div class="pc-btns">
                  <button type="button" class="pc-cart" data-id="SKU-CHG-20W"
                    data-name="Goolie 20W Fast Charger with Type-C Port" data-toast-title="Added to Cart"
                    data-toast-text="Goolie 20W Fast Charger with Type-C Port has been added to your cart."
                    data-toast-type="success">
                    Add to Cart</button><a href="product-detail.html" class="pc-buy">Buy Now</a>
                </div>
              </div>
            </article>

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
                <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat2.jpg') }}"
                    alt="Goolie Wireless Earbuds" loading="lazy" /></a>
              </div>
              <div class="pc-body">
                <div class="pc-meta">
                  <span class="pc-brand">Goolie</span><span class="pc-rate"><i class="fa-solid fa-star"></i>4.5
                    <small>(986)</small></span>
                </div>
                <h4 class="pc-name">
                  <a href="product-detail.html">Goolie Bluetooth Wireless Earbuds with Charging Case</a>
                </h4>
                <div class="pc-price">
                  <strong class="price-now">₹1,499</strong><del class="price-old">₹2,999</del><span class="pc-off">50%
                    OFF</span>
                </div>
                <p class="pc-save">You save ₹1,500</p>
                <div class="pc-btns">
                  <button type="button" class="pc-cart" data-id="SKU-EAR-TWS"
                    data-name="Goolie Bluetooth Wireless Earbuds with Charging Case" data-toast-title="Added to Cart"
                    data-toast-text="Goolie Bluetooth Wireless Earbuds with Charging Case has been added to your cart."
                    data-toast-type="success">
                    Add to Cart</button><a href="product-detail.html" class="pc-buy">Buy Now</a>
                </div>
              </div>
            </article>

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
                <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat3.jpg') }}"
                    alt="Goolie Wired Earphones" loading="lazy" /></a>
              </div>
              <div class="pc-body">
                <div class="pc-meta">
                  <span class="pc-brand">Goolie</span><span class="pc-rate"><i class="fa-solid fa-star"></i>4.3
                    <small>(642)</small></span>
                </div>
                <h4 class="pc-name">
                  <a href="product-detail.html">Goolie Wired Earphones with Mic and Deep Bass</a>
                </h4>
                <div class="pc-price">
                  <strong class="price-now">₹399</strong><del class="price-old">₹699</del><span class="pc-off">43%
                    OFF</span>
                </div>
                <p class="pc-save">You save ₹300</p>
                <div class="pc-btns">
                  <button type="button" class="pc-cart" data-id="SKU-EAR-WIRED"
                    data-name="Goolie Wired Earphones with Mic and Deep Bass" data-toast-title="Added to Cart"
                    data-toast-text="Goolie Wired Earphones with Mic and Deep Bass has been added to your cart."
                    data-toast-type="success">
                    Add to Cart</button><a href="product-detail.html" class="pc-buy">Buy Now</a>
                </div>
              </div>
            </article>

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
                <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat4.jpg') }}"
                    alt="Goolie USB-C Fast Charging Cable" loading="lazy" /></a>
              </div>
              <div class="pc-body">
                <div class="pc-meta">
                  <span class="pc-brand">Goolie</span><span class="pc-rate"><i class="fa-solid fa-star"></i>4.7
                    <small>(2,031)</small></span>
                </div>
                <h4 class="pc-name">
                  <a href="product-detail.html">Goolie USB-C Braided Fast Charging Cable, 1 m</a>
                </h4>
                <div class="pc-price">
                  <strong class="price-now">₹249</strong><del class="price-old">₹499</del><span class="pc-off">50%
                    OFF</span>
                </div>
                <p class="pc-save">You save ₹250</p>
                <div class="pc-btns">
                  <button type="button" class="pc-cart" data-id="SKU-CAB-USBC"
                    data-name="Goolie USB-C Braided Fast Charging Cable, 1 m" data-toast-title="Added to Cart"
                    data-toast-text="Goolie USB-C Braided Fast Charging Cable, 1 m has been added to your cart."
                    data-toast-type="success">
                    Add to Cart</button><a href="product-detail.html" class="pc-buy">Buy Now</a>
                </div>
              </div>
            </article>

            <div class="listing-promo">
              <span class="lp-ico"><i class="fa-solid fa-truck-fast"></i></span>
              <div class="lp-text">
                <h3>Free Shipping on Orders Above ₹499</h3>
                <p>
                  Easy returns and secure payments on every accessory you
                  order.
                </p>
              </div>
              <a href="all-product-listing.html" class="btn btn-black">Shop Best Deals</a>
            </div>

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
                <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat2.jpg') }}"
                    alt="Goolie 10000mAh Power Bank" loading="lazy" /></a>
              </div>
              <div class="pc-body">
                <div class="pc-meta">
                  <span class="pc-brand">Goolie</span><span class="pc-rate"><i class="fa-solid fa-star"></i>4.4
                    <small>(517)</small></span>
                </div>
                <h4 class="pc-name">
                  <a href="product-detail.html">Goolie 10000mAh Slim Power Bank with Dual Output</a>
                </h4>
                <div class="pc-price">
                  <strong class="price-now">₹1,299</strong><del class="price-old">₹1,999</del><span class="pc-off">35%
                    OFF</span>
                </div>
                <p class="pc-save">You save ₹700</p>
                <div class="pc-btns">
                  <button type="button" class="pc-cart" data-id="SKU-PB-10K"
                    data-name="Goolie 10000mAh Slim Power Bank with Dual Output" data-toast-title="Added to Cart"
                    data-toast-text="Goolie 10000mAh Slim Power Bank with Dual Output has been added to your cart."
                    data-toast-type="success">
                    Add to Cart</button><a href="product-detail.html" class="pc-buy">Buy Now</a>
                </div>
              </div>
            </article>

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
                <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat6.jpg') }}"
                    alt="Goolie Shockproof Back Cover" loading="lazy" /></a>
              </div>
              <div class="pc-body">
                <div class="pc-meta">
                  <span class="pc-brand">Goolie</span><span class="pc-rate"><i class="fa-solid fa-star"></i>4.6
                    <small>(1,576)</small></span>
                </div>
                <h4 class="pc-name">
                  <a href="product-detail.html">Goolie Shockproof Back Cover for iPhone 16 Pro</a>
                </h4>
                <div class="pc-price">
                  <strong class="price-now">₹299</strong><del class="price-old">₹599</del><span class="pc-off">50%
                    OFF</span>
                </div>
                <p class="pc-save">You save ₹300</p>
                <div class="pc-btns">
                  <button type="button" class="pc-cart" data-id="SKU-COV-IP16P"
                    data-name="Goolie Shockproof Back Cover for iPhone 16 Pro" data-toast-title="Added to Cart"
                    data-toast-text="Goolie Shockproof Back Cover for iPhone 16 Pro has been added to your cart."
                    data-toast-type="success">
                    Add to Cart</button><a href="product-detail.html" class="pc-buy">Buy Now</a>
                </div>
              </div>
            </article>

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
                <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat2.jpg') }}"
                    alt="Goolie 33W GaN Wall Adapter" loading="lazy" /></a>
              </div>
              <div class="pc-body">
                <div class="pc-meta">
                  <span class="pc-brand">Goolie</span><span class="pc-rate"><i class="fa-solid fa-star"></i>4.5
                    <small>(734)</small></span>
                </div>
                <h4 class="pc-name">
                  <a href="product-detail.html">Goolie 33W GaN Wall Adapter with Dual Port</a>
                </h4>
                <div class="pc-price">
                  <strong class="price-now">₹899</strong><del class="price-old">₹1,499</del><span class="pc-off">40%
                    OFF</span>
                </div>
                <p class="pc-save">You save ₹600</p>
                <div class="pc-btns">
                  <button type="button" class="pc-cart" data-id="SKU-CHG-33W"
                    data-name="Goolie 33W GaN Wall Adapter with Dual Port" data-toast-title="Added to Cart"
                    data-toast-text="Goolie 33W GaN Wall Adapter with Dual Port has been added to your cart."
                    data-toast-type="success">
                    Add to Cart</button><a href="product-detail.html" class="pc-buy">Buy Now</a>
                </div>
              </div>
            </article>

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
                <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat4.jpg') }}"
                    alt="Goolie 30W Type-C PD Wall Charger" loading="lazy" /></a>
              </div>
              <div class="pc-body">
                <div class="pc-meta">
                  <span class="pc-brand">Goolie</span><span class="pc-rate"><i class="fa-solid fa-star"></i>4.7
                    <small>(1,096)</small></span>
                </div>
                <h4 class="pc-name">
                  <a href="product-detail.html">Goolie 30W Type-C PD Wall Charger</a>
                </h4>
                <div class="pc-price">
                  <strong class="price-now">₹799</strong><del class="price-old">₹1,299</del><span class="pc-off">38%
                    OFF</span>
                </div>
                <p class="pc-save">You save ₹500</p>
                <div class="pc-btns">
                  <button type="button" class="pc-cart" data-id="SKU-CHG-30W"
                    data-name="Goolie 30W Type-C PD Wall Charger" data-toast-title="Added to Cart"
                    data-toast-text="Goolie 30W Type-C PD Wall Charger has been added to your cart."
                    data-toast-type="success">
                    Add to Cart</button><a href="product-detail.html" class="pc-buy">Buy Now</a>
                </div>
              </div>
            </article>
          </div>

          <nav class="listing-pagination" aria-label="Product pages">
            <a href="javascript:void(0)" class="pg-nav is-disabled" aria-disabled="true"><i
                class="fa-solid fa-arrow-left-long"></i> Previous</a>
            <ul>
              <li>
                <a href="javascript:void(0)" class="active" aria-current="page">01</a>
              </li>
              <li><a href="javascript:void(0)">02</a></li>
              <li><a href="javascript:void(0)">03</a></li>
              <li><a href="javascript:void(0)">04</a></li>
              <li class="dots">…</li>
              <li><a href="javascript:void(0)">16</a></li>
            </ul>
            <a href="javascript:void(0)" class="pg-nav">Next <i class="fa-solid fa-arrow-right-long"></i></a>
          </nav>
        </div>
      </div>
    </div>
  </section>

  <section class="listing-recent">
    <div class="container">
      <div class="heading">
        <span>Picked by You</span>
        <h3>Still on Your <span>Mind?</span></h3>
        <p>
          Revisit the products that caught your eye and pick up where you
          left off.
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
                  <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat1.jpg') }}"
                      alt="Goolie 20W Fast Charger" loading="lazy" /></a>
                </div>
                <div class="pc-body">
                  <div class="pc-meta">
                    <span class="pc-brand">Goolie</span><span class="pc-rate"><i class="fa-solid fa-star"></i>4.6
                      <small>(1,248)</small></span>
                  </div>
                  <h4 class="pc-name">
                    <a href="product-detail.html">Goolie 20W Fast Charger with Type-C Port</a>
                  </h4>
                  <div class="pc-price">
                    <strong class="price-now">₹499</strong><del class="price-old">₹799</del><span class="pc-off">38%
                      OFF</span>
                  </div>
                  <p class="pc-save">You save ₹300</p>
                  <div class="pc-btns">
                    <button type="button" class="pc-cart" data-id="SKU-CHG-20W"
                      data-name="Goolie 20W Fast Charger with Type-C Port" data-toast-title="Added to Cart"
                      data-toast-text="Goolie 20W Fast Charger with Type-C Port has been added to your cart."
                      data-toast-type="success">
                      Add to Cart</button><a href="product-detail.html" class="pc-buy">Buy Now</a>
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
                  <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat2.jpg') }}"
                      alt="Goolie Wireless Earbuds" loading="lazy" /></a>
                </div>
                <div class="pc-body">
                  <div class="pc-meta">
                    <span class="pc-brand">Goolie</span><span class="pc-rate"><i class="fa-solid fa-star"></i>4.5
                      <small>(986)</small></span>
                  </div>
                  <h4 class="pc-name">
                    <a href="product-detail.html">Goolie Bluetooth Wireless Earbuds with Charging
                      Case</a>
                  </h4>
                  <div class="pc-price">
                    <strong class="price-now">₹1,499</strong><del class="price-old">₹2,999</del><span class="pc-off">50%
                      OFF</span>
                  </div>
                  <p class="pc-save">You save ₹1,500</p>
                  <div class="pc-btns">
                    <button type="button" class="pc-cart" data-id="SKU-EAR-TWS"
                      data-name="Goolie Bluetooth Wireless Earbuds with Charging Case" data-toast-title="Added to Cart"
                      data-toast-text="Goolie Bluetooth Wireless Earbuds with Charging Case has been added to your cart."
                      data-toast-type="success">
                      Add to Cart</button><a href="product-detail.html" class="pc-buy">Buy Now</a>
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
                  <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat6.jpg') }}"
                      alt="Goolie Shockproof Back Cover" loading="lazy" /></a>
                </div>
                <div class="pc-body">
                  <div class="pc-meta">
                    <span class="pc-brand">Goolie</span><span class="pc-rate"><i class="fa-solid fa-star"></i>4.6
                      <small>(1,576)</small></span>
                  </div>
                  <h4 class="pc-name">
                    <a href="product-detail.html">Goolie Shockproof Back Cover for iPhone 16 Pro</a>
                  </h4>
                  <div class="pc-price">
                    <strong class="price-now">₹299</strong><del class="price-old">₹599</del><span class="pc-off">50%
                      OFF</span>
                  </div>
                  <p class="pc-save">You save ₹300</p>
                  <div class="pc-btns">
                    <button type="button" class="pc-cart" data-id="SKU-COV-IP16P"
                      data-name="Goolie Shockproof Back Cover for iPhone 16 Pro" data-toast-title="Added to Cart"
                      data-toast-text="Goolie Shockproof Back Cover for iPhone 16 Pro has been added to your cart."
                      data-toast-type="success">
                      Add to Cart</button><a href="product-detail.html" class="pc-buy">Buy Now</a>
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
                  <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat2.jpg') }}"
                      alt="Goolie 10000mAh Power Bank" loading="lazy" /></a>
                </div>
                <div class="pc-body">
                  <div class="pc-meta">
                    <span class="pc-brand">Goolie</span><span class="pc-rate"><i class="fa-solid fa-star"></i>4.4
                      <small>(517)</small></span>
                  </div>
                  <h4 class="pc-name">
                    <a href="product-detail.html">Goolie 10000mAh Slim Power Bank with Dual Output</a>
                  </h4>
                  <div class="pc-price">
                    <strong class="price-now">₹1,299</strong><del class="price-old">₹1,999</del><span class="pc-off">35%
                      OFF</span>
                  </div>
                  <p class="pc-save">You save ₹700</p>
                  <div class="pc-btns">
                    <button type="button" class="pc-cart" data-id="SKU-PB-10K"
                      data-name="Goolie 10000mAh Slim Power Bank with Dual Output" data-toast-title="Added to Cart"
                      data-toast-text="Goolie 10000mAh Slim Power Bank with Dual Output has been added to your cart."
                      data-toast-type="success">
                      Add to Cart</button><a href="product-detail.html" class="pc-buy">Buy Now</a>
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
      <div class="sec-foot">
        <a href="all-product-listing.html" class="btn btn-outline-black">View All</a>
      </div>
    </div>
  </section>

  <section class="listing-journal">
    <div class="container">
      <div class="pd-grid">
        <div class="pd-pic">
          <img src="{{ asset('assets/images/home/why.png') }}" alt="Shopping smart with Goolie" loading="lazy" />
          <span class="pd-chip"><i class="fa-solid fa-bolt"></i>Shopping Guide</span>
        </div>
        <div class="pd-right">
          <div class="heading">
            <span>Shopping Guide</span>
            <h3>Shop Smart, <span>Find Your Fit</span></h3>
            <p>
              Four quick steps to pick accessories that suit your phone,
              your budget and the way you use it every day.
            </p>
          </div>
          <ul class="pd-list">
            <li class="pd-item">
              <span class="pd-ico"><i class="fa-solid fa-mobile-screen-button"></i></span>
              <h4>Pick Your Phone Model</h4>
              <p>
                Covers and cables fit best when they match your exact
                device.
              </p>
              <em>01</em>
            </li>
            <li class="pd-item">
              <span class="pd-ico"><i class="fa-solid fa-layer-group"></i></span>
              <h4>Choose a Category</h4>
              <p>
                Start with chargers, earbuds, cables, power banks or covers.
              </p>
              <em>02</em>
            </li>
            <li class="pd-item">
              <span class="pd-ico"><i class="fa-solid fa-indian-rupee-sign"></i></span>
              <h4>Set Your Budget</h4>
              <p>Use the price range to see only what fits your spend.</p>
              <em>03</em>
            </li>
            <li class="pd-item">
              <span class="pd-ico"><i class="fa-solid fa-tags"></i></span>
              <h4>Look for Deals</h4>
              <p>Combo deals and offers help you get more for less.</p>
              <em>04</em>
            </li>
          </ul>
          <ul class="pd-watts">
            <li>
              <strong>Under ₹299</strong><small>Cables &amp; covers</small>
            </li>
            <li>
              <strong>₹300 – ₹499</strong><small>Chargers &amp; earphones</small>
            </li>
            <li>
              <strong>₹500 – ₹999</strong><small>Adapters &amp; earbuds</small>
            </li>
            <li>
              <strong>₹1,000+</strong><small>Power banks &amp; combos</small>
            </li>
          </ul>
          <div class="pd-btns">
            <a href="#listingMain" class="btn btn-black">Shop All Products</a>
            <a href="#listingCollect" class="btn btn-outline-black">Find Your Device</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="listing-like">
    <div class="container">
      <div class="heading">
        <span>Curated for You</span>
        <h3>You May <span>Also Like</span></h3>
        <p>
          Discover more accessories and essentials that pair well with your
          pick.
        </p>
      </div>
      <div class="swiper-wrap">
        <div class="swiper commanSlider" data-mob="2" data-sm="2.5" data-lg="3.5" data-xl="4">
          <div class="swiper-wrapper">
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
                  <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat3.jpg') }}"
                      alt="Goolie Wired Earphones" loading="lazy" /></a>
                </div>
                <div class="pc-body">
                  <div class="pc-meta">
                    <span class="pc-brand">Goolie</span><span class="pc-rate"><i class="fa-solid fa-star"></i>4.3
                      <small>(642)</small></span>
                  </div>
                  <h4 class="pc-name">
                    <a href="product-detail.html">Goolie Wired Earphones with Mic and Deep Bass</a>
                  </h4>
                  <div class="pc-price">
                    <strong class="price-now">₹399</strong><del class="price-old">₹699</del><span class="pc-off">43%
                      OFF</span>
                  </div>
                  <p class="pc-save">You save ₹300</p>
                  <div class="pc-btns">
                    <button type="button" class="pc-cart" data-id="SKU-EAR-WIRED"
                      data-name="Goolie Wired Earphones with Mic and Deep Bass" data-toast-title="Added to Cart"
                      data-toast-text="Goolie Wired Earphones with Mic and Deep Bass has been added to your cart."
                      data-toast-type="success">
                      Add to Cart</button><a href="product-detail.html" class="pc-buy">Buy Now</a>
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
                  <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat4.jpg') }}"
                      alt="Goolie USB-C Fast Charging Cable" loading="lazy" /></a>
                </div>
                <div class="pc-body">
                  <div class="pc-meta">
                    <span class="pc-brand">Goolie</span><span class="pc-rate"><i class="fa-solid fa-star"></i>4.7
                      <small>(2,031)</small></span>
                  </div>
                  <h4 class="pc-name">
                    <a href="product-detail.html">Goolie USB-C Braided Fast Charging Cable, 1 m</a>
                  </h4>
                  <div class="pc-price">
                    <strong class="price-now">₹249</strong><del class="price-old">₹499</del><span class="pc-off">50%
                      OFF</span>
                  </div>
                  <p class="pc-save">You save ₹250</p>
                  <div class="pc-btns">
                    <button type="button" class="pc-cart" data-id="SKU-CAB-USBC"
                      data-name="Goolie USB-C Braided Fast Charging Cable, 1 m" data-toast-title="Added to Cart"
                      data-toast-text="Goolie USB-C Braided Fast Charging Cable, 1 m has been added to your cart."
                      data-toast-type="success">
                      Add to Cart</button><a href="product-detail.html" class="pc-buy">Buy Now</a>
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
                  <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat4.jpg') }}"
                      alt="Goolie 30W Type-C PD Wall Charger" loading="lazy" /></a>
                </div>
                <div class="pc-body">
                  <div class="pc-meta">
                    <span class="pc-brand">Goolie</span><span class="pc-rate"><i class="fa-solid fa-star"></i>4.7
                      <small>(1,096)</small></span>
                  </div>
                  <h4 class="pc-name">
                    <a href="product-detail.html">Goolie 30W Type-C PD Wall Charger</a>
                  </h4>
                  <div class="pc-price">
                    <strong class="price-now">₹799</strong><del class="price-old">₹1,299</del><span class="pc-off">38%
                      OFF</span>
                  </div>
                  <p class="pc-save">You save ₹500</p>
                  <div class="pc-btns">
                    <button type="button" class="pc-cart" data-id="SKU-CHG-30W"
                      data-name="Goolie 30W Type-C PD Wall Charger" data-toast-title="Added to Cart"
                      data-toast-text="Goolie 30W Type-C PD Wall Charger has been added to your cart."
                      data-toast-type="success">
                      Add to Cart</button><a href="product-detail.html" class="pc-buy">Buy Now</a>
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
                  <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat2.jpg') }}"
                      alt="Goolie 33W GaN Wall Adapter" loading="lazy" /></a>
                </div>
                <div class="pc-body">
                  <div class="pc-meta">
                    <span class="pc-brand">Goolie</span><span class="pc-rate"><i class="fa-solid fa-star"></i>4.5
                      <small>(734)</small></span>
                  </div>
                  <h4 class="pc-name">
                    <a href="product-detail.html">Goolie 33W GaN Wall Adapter with Dual Port</a>
                  </h4>
                  <div class="pc-price">
                    <strong class="price-now">₹899</strong><del class="price-old">₹1,499</del><span class="pc-off">40%
                      OFF</span>
                  </div>
                  <p class="pc-save">You save ₹600</p>
                  <div class="pc-btns">
                    <button type="button" class="pc-cart" data-id="SKU-CHG-33W"
                      data-name="Goolie 33W GaN Wall Adapter with Dual Port" data-toast-title="Added to Cart"
                      data-toast-text="Goolie 33W GaN Wall Adapter with Dual Port has been added to your cart."
                      data-toast-type="success">
                      Add to Cart</button><a href="product-detail.html" class="pc-buy">Buy Now</a>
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
      <div class="sec-foot">
        <a href="all-product-listing.html" class="btn btn-outline-black">Explore All Products</a>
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


  <div class="model filter-pop">
    <button type="button" class="close" aria-label="Close filter">
      <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M0.5 0.5L25.5 25.5M0.5 25.5L25.5 0.5" stroke="currentColor" stroke-linecap="round"
          stroke-linejoin="round" />
      </svg>
    </button>

    <div class="model-body">
      <div class="title">
        <h4>Filter By</h4>
      </div>

      <div class="f-groups">
        <details class="f-group" open>
          <summary>Category <i class="fa-solid fa-chevron-down"></i></summary>
          <ul class="f-list">
            <li>
              <label><input type="checkbox" name="Category" value="chargers" />
                Chargers &amp; Adapters</label>
            </li>
            <li>
              <label><input type="checkbox" name="Category" value="earbuds" />
                Wireless Earbuds</label>
            </li>
            <li>
              <label><input type="checkbox" name="Category" value="earphones" />
                Earphones</label>
            </li>
            <li>
              <label><input type="checkbox" name="Category" value="cables" />
                Charging Cables</label>
            </li>
            <li>
              <label><input type="checkbox" name="Category" value="power-banks" />
                Power Banks</label>
            </li>
            <li>
              <label><input type="checkbox" name="Category" value="covers" />
                Mobile Covers</label>
            </li>
          </ul>
        </details>

        <details class="f-group" open>
          <summary>
            Compatible Device <i class="fa-solid fa-chevron-down"></i>
          </summary>
          <ul class="f-list">
            <li>
              <label><input type="checkbox" name="Device" value="apple" />
                Apple</label>
            </li>
            <li>
              <label><input type="checkbox" name="Device" value="samsung" />
                Samsung</label>
            </li>
            <li>
              <label><input type="checkbox" name="Device" value="oneplus" />
                OnePlus</label>
            </li>
            <li>
              <label><input type="checkbox" name="Device" value="xiaomi" />
                Xiaomi</label>
            </li>
            <li>
              <label><input type="checkbox" name="Device" value="redmi" />
                Redmi</label>
            </li>
            <li>
              <label><input type="checkbox" name="Device" value="vivo" />
                Vivo</label>
            </li>
            <li>
              <label><input type="checkbox" name="Device" value="oppo" />
                OPPO</label>
            </li>
            <li>
              <label><input type="checkbox" name="Device" value="realme" />
                Realme</label>
            </li>
            <li>
              <label><input type="checkbox" name="Device" value="motorola" />
                Motorola</label>
            </li>
          </ul>
        </details>

        <details class="f-group">
          <summary>Wattage <i class="fa-solid fa-chevron-down"></i></summary>
          <ul class="f-list">
            <li>
              <label><input type="checkbox" name="Wattage" value="10" /> Up to
                10W</label>
            </li>
            <li>
              <label><input type="checkbox" name="Wattage" value="18" />
                18W</label>
            </li>
            <li>
              <label><input type="checkbox" name="Wattage" value="20" />
                20W</label>
            </li>
            <li>
              <label><input type="checkbox" name="Wattage" value="25" />
                25W</label>
            </li>
            <li>
              <label><input type="checkbox" name="Wattage" value="30" />
                30W</label>
            </li>
            <li>
              <label><input type="checkbox" name="Wattage" value="33" />
                33W</label>
            </li>
            <li>
              <label><input type="checkbox" name="Wattage" value="45" /> 45W &amp;
                above</label>
            </li>
          </ul>
        </details>

        <details class="f-group">
          <summary>
            Port Type <i class="fa-solid fa-chevron-down"></i>
          </summary>
          <ul class="f-list">
            <li>
              <label><input type="checkbox" name="Port" value="type-c" />
                Type-C</label>
            </li>
            <li>
              <label><input type="checkbox" name="Port" value="lightning" />
                Lightning</label>
            </li>
            <li>
              <label><input type="checkbox" name="Port" value="usb-a" />
                USB-A</label>
            </li>
            <li>
              <label><input type="checkbox" name="Port" value="micro-usb" /> Micro
                USB</label>
            </li>
            <li>
              <label><input type="checkbox" name="Port" value="dual" /> Dual
                Port</label>
            </li>
          </ul>
        </details>

        <details class="f-group">
          <summary>
            Cover Type <i class="fa-solid fa-chevron-down"></i>
          </summary>
          <ul class="f-list">
            <li>
              <label><input type="checkbox" name="CoverType" value="transparent" />
                Transparent</label>
            </li>
            <li>
              <label><input type="checkbox" name="CoverType" value="minimal" />
                Minimal</label>
            </li>
            <li>
              <label><input type="checkbox" name="CoverType" value="printed" />
                Printed</label>
            </li>
            <li>
              <label><input type="checkbox" name="CoverType" value="premium" />
                Premium</label>
            </li>
            <li>
              <label><input type="checkbox" name="CoverType" value="protective" />
                Protective</label>
            </li>
          </ul>
        </details>

        <details class="f-group">
          <summary>Price <i class="fa-solid fa-chevron-down"></i></summary>
          <ul class="f-list">
            <li>
              <label><input type="checkbox" name="Price" value="0-299" /> Under
                ₹299</label>
            </li>
            <li>
              <label><input type="checkbox" name="Price" value="300-499" /> ₹300 –
                ₹499</label>
            </li>
            <li>
              <label><input type="checkbox" name="Price" value="500-999" /> ₹500 –
                ₹999</label>
            </li>
            <li>
              <label><input type="checkbox" name="Price" value="1000-1499" />
                ₹1,000 – ₹1,499</label>
            </li>
            <li>
              <label><input type="checkbox" name="Price" value="1500+" /> Above
                ₹1,499</label>
            </li>
          </ul>
        </details>

        <details class="f-group">
          <summary>
            Customer Rating <i class="fa-solid fa-chevron-down"></i>
          </summary>
          <ul class="f-list">
            <li>
              <label><input type="checkbox" name="Rating" value="4.5" /> 4.5
                <i class="fa-solid fa-star"></i> &amp; above</label>
            </li>
            <li>
              <label><input type="checkbox" name="Rating" value="4" /> 4.0
                <i class="fa-solid fa-star"></i> &amp; above</label>
            </li>
            <li>
              <label><input type="checkbox" name="Rating" value="3.5" /> 3.5
                <i class="fa-solid fa-star"></i> &amp; above</label>
            </li>
          </ul>
        </details>

        <details class="f-group">
          <summary>Offers <i class="fa-solid fa-chevron-down"></i></summary>
          <ul class="f-list">
            <li>
              <label><input type="checkbox" name="Offer" value="deal" /> Hot
                Deals</label>
            </li>
            <li>
              <label><input type="checkbox" name="Offer" value="combo" /> Combo
                Offers</label>
            </li>
            <li>
              <label><input type="checkbox" name="Offer" value="free-shipping" />
                Free Shipping</label>
            </li>
            <li>
              <label><input type="checkbox" name="Offer" value="new" /> New
                Arrivals</label>
            </li>
          </ul>
        </details>
      </div>

      <div class="f-foot">
        <button type="button" class="btn btn-outline-black">Clear All</button>
        <button type="button" class="btn btn-black">Apply Filters</button>
      </div>
    </div>
  </div>


@endsection

@push('scripts')

  <script>
    $(window).on("load", function () {
      setInterval(function () {
        $("header").addClass("header-fixed");
      }, 100);
    });
  </script>
  <script>
    (function () {
      var range = document.querySelector(".price-range");
      if (range) {
        var form = range.closest("form");
        var minR = range.querySelector(".range-min");
        var maxR = range.querySelector(".range-max");
        var fill = range.querySelector(".range-fill");
        var minI = form.querySelector(".in-min");
        var maxI = form.querySelector(".in-max");
        var MIN = parseInt(range.dataset.min, 10);
        var MAX = parseInt(range.dataset.max, 10);
        var GAP = 500;

        function paint() {
          var a = parseInt(minR.value, 10);
          var b = parseInt(maxR.value, 10);
          fill.style.left = ((a - MIN) / (MAX - MIN)) * 100 + "%";
          fill.style.right = 100 - ((b - MIN) / (MAX - MIN)) * 100 + "%";
          minR.style.zIndex = a > MAX - (MAX - MIN) * 0.1 ? 3 : 2;
          maxR.style.zIndex = 2;
        }

        function fromRange(e) {
          var a = parseInt(minR.value, 10);
          var b = parseInt(maxR.value, 10);
          if (b - a < GAP) {
            if (e.target === minR) {
              a = b - GAP;
              minR.value = a;
            } else {
              b = a + GAP;
              maxR.value = b;
            }
          }
          minI.value = a;
          maxI.value = b;
          paint();
        }

        function fromInput() {
          var a = parseInt(minI.value, 10);
          var b = parseInt(maxI.value, 10);
          if (isNaN(a)) a = MIN;
          if (isNaN(b)) b = MAX;
          a = Math.max(MIN, Math.min(a, MAX - GAP));
          b = Math.min(MAX, Math.max(b, a + GAP));
          minI.value = a;
          maxI.value = b;
          minR.value = a;
          maxR.value = b;
          paint();
        }

        minR.addEventListener("input", fromRange);
        maxR.addEventListener("input", fromRange);
        minI.addEventListener("change", fromInput);
        maxI.addEventListener("change", fromInput);
        form.addEventListener("reset", function () {
          setTimeout(function () {
            minR.value = MIN;
            maxR.value = MAX;
            minI.value = MIN;
            maxI.value = MAX;
            paint();
          }, 0);
        });
        paint();
      }

      var grid = document.getElementById("listingGrid");
      var btns = document.querySelectorAll(".view-switch .view-btn");
      if (grid && btns.length) {
        btns.forEach(function (btn) {
          btn.addEventListener("click", function () {
            btns.forEach(function (b) {
              b.classList.remove("active");
            });
            btn.classList.add("active");
            grid.classList.toggle("is-3", btn.dataset.cols === "3");
          });
        });
      }
    })();
  </script>
@endpush