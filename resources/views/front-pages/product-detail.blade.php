@extends('layouts.app')
@section('title', 'Product Detail | Mobile Accessories & Mobile Covers')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/detail/detail.css') }}">
@endpush


@section('content')

  <!-- ================= SECTION A ================= -->
  <section class="detail-secA">
    <div class="container">
      <ul class="crumb">
        <li><a href="index.html">Home</a></li>
        <li><i class="fa-solid fa-chevron-right"></i></li>
        <li><a href="shop.html">Shop All</a></li>
        <li><i class="fa-solid fa-chevron-right"></i></li>
        <li><a href="javascript:void(0)">Chargers &amp; Adapters</a></li>
        <li><i class="fa-solid fa-chevron-right"></i></li>
        <li class="current">Goolie 20W Fast Charger</li>
      </ul>

      <div class="detail-layout">
        <!-- LEFT : GALLERY -->
        <div class="detail-left">
          <div class="detail-gallery">
            <div class="thumb-list">
              <button type="button" class="active" aria-label="View image 1">
                <img src="{{ asset('assets/images/home/cat1.jpg') }}" alt="" loading="lazy" />
              </button>
              <button type="button" aria-label="View image 2">
                <img src="{{ asset('assets/images/home/cat2.jpg') }}" alt="" loading="lazy" />
              </button>
              <button type="button" aria-label="View image 3">
                <img src="{{ asset('assets/images/home/cat3.jpg') }}" alt="" loading="lazy" />
              </button>
              <button type="button" aria-label="View image 4">
                <img src="{{ asset('assets/images/home/cat4.jpg') }}" alt="" loading="lazy" />
              </button>
              <button type="button" aria-label="View image 5">
                <img src="{{ asset('assets/images/home/cat2.jpg') }}" alt="" loading="lazy" />
              </button>
            </div>

            <div class="gallery-main">
              <span class="gallery-tag">Best Seller</span>
              <span class="gallery-moq"><i class="fa-solid fa-boxes-stacked"></i> MOQ 10
                Units</span>
              <div class="swiper detailMain">
                <div class="swiper-wrapper">
                  <div class="swiper-slide">
                    <a href="{{ asset('assets/images/home/cat1.jpg') }}" class="gallery-img glightbox" data-gallery="product"><img
                        src="{{ asset('assets/images/home/cat1.jpg') }}" alt="Goolie 20W Fast Charger front view"
                        fetchpriority="high" /></a>
                  </div>
                  <div class="swiper-slide">
                    <a href="{{ asset('assets/images/home/cat2.jpg') }}" class="gallery-img glightbox" data-gallery="product"><img
                        src="{{ asset('assets/images/home/cat2.jpg') }}" alt="Goolie 20W Fast Charger side view" loading="lazy" /></a>
                  </div>
                  <div class="swiper-slide">
                    <a href="{{ asset('assets/images/home/cat3.jpg') }}" class="gallery-img glightbox" data-gallery="product"><img
                        src="{{ asset('assets/images/home/cat3.jpg') }}" alt="Goolie 20W Fast Charger with cable" loading="lazy" /></a>
                  </div>
                  <div class="swiper-slide">
                    <a href="{{ asset('assets/images/home/cat4.jpg') }}" class="gallery-img glightbox" data-gallery="product"><img
                        src="{{ asset('assets/images/home/cat4.jpg') }}" alt="Goolie 20W Fast Charger port detail" loading="lazy" /></a>
                  </div>
                  <div class="swiper-slide">
                    <a href="{{ asset('assets/images/home/cat2.jpg') }}" class="gallery-img glightbox" data-gallery="product"><img
                        src="{{ asset('assets/images/home/cat2.jpg') }}" alt="Goolie 20W Fast Charger retail pack" loading="lazy" /></a>
                  </div>
                </div>
              </div>
              <button type="button" class="g-prev" aria-label="Previous image">
                <i class="fa-solid fa-chevron-left"></i>
              </button>
              <button type="button" class="g-next" aria-label="Next image">
                <i class="fa-solid fa-chevron-right"></i>
              </button>
              <span class="gallery-counter">01 / 05</span>
            </div>
          </div>

          <ul class="gallery-trust">
            <li>
              <i class="fa-solid fa-box-open"></i>
              <div>
                <b>Retail-Ready</b><small>Boxed, shelf friendly</small>
              </div>
            </li>
            <li>
              <i class="fa-solid fa-file-invoice"></i>
              <div><b>GST Invoice</b><small>On every order</small></div>
            </li>
            <li>
              <i class="fa-solid fa-truck-fast"></i>
              <div><b>Pan-India</b><small>Tracked delivery</small></div>
            </li>
          </ul>
        </div>

        <!-- RIGHT : ALL DETAILS -->
        <div class="detail-info">
          <span class="eyebrow">Chargers &amp; Adapters</span>
          <h1>Goolie 20W Fast Charger with Type-C Port</h1>

          <div class="info-rate">
            <span class="rate-pill"><i class="fa-solid fa-star"></i> 4.6</span>
            <a href="#reviews" class="rate-count">1,248 Reviews</a>
            <span class="info-sku">SKU: GLE-CHG-020</span>
          </div>

          <div class="info-price">
            <span class="price-now" id="unitPrice">₹349</span>
            <span class="price-old">₹799</span>
            <span class="price-off" id="unitOff">56% OFF MRP</span>
            <p class="price-tax">Wholesale price per unit · MRP ₹799</p>
          </div>

          <!-- MOQ -->
          <div class="info-moq">
            <div class="moq-num"><small>MOQ</small><b>10</b></div>
            <div class="moq-text">
              <small>Minimum Order Quantity</small>
              <strong>10 Units per order</strong>
              <p>Sold in multiples of 10 · Carton of 100 units</p>
            </div>
            <span class="moq-tag"><i class="fa-solid fa-store"></i> Retailers Only</span>
          </div>

          <!-- BULK PRICING -->
          <div class="info-tiers">
            <div class="tiers-head">
              <h3>Bulk Pricing</h3>
              <small>Price per unit · Buy more, pay less</small>
            </div>

            <div class="swiper-wrap">
              <div class="swiper commanSlider" data-mob="2.2" data-sm="3.2" data-lg="4" data-xl="4">
                <div class="swiper-wrapper">
                  <div class="swiper-slide">
                    <button type="button" class="tier-card active" data-min="10">
                      <i class="tier-check fa-solid fa-check"></i>
                      <em class="tier-tag">Base</em>
                      <span class="tier-range">10 – 49 units</span>
                      <strong class="tier-price">₹349</strong>
                      <span class="tier-meta">Margin ₹450</span>
                    </button>
                  </div>
                  <div class="swiper-slide">
                    <button type="button" class="tier-card" data-min="50">
                      <i class="tier-check fa-solid fa-check"></i>
                      <em class="tier-tag">Save ₹20</em>
                      <span class="tier-range">50 – 99 units</span>
                      <strong class="tier-price">₹329</strong>
                      <span class="tier-meta">Margin ₹470</span>
                    </button>
                  </div>
                  <div class="swiper-slide">
                    <button type="button" class="tier-card" data-min="100">
                      <i class="tier-check fa-solid fa-check"></i>
                      <em class="tier-tag">Save ₹40</em>
                      <span class="tier-range">100 – 249 units</span>
                      <strong class="tier-price">₹309</strong>
                      <span class="tier-meta">Margin ₹490</span>
                    </button>
                  </div>
                  <div class="swiper-slide">
                    <button type="button" class="tier-card" data-min="250">
                      <i class="tier-check fa-solid fa-check"></i>
                      <em class="tier-tag">Save ₹60</em>
                      <span class="tier-range">250+ units</span>
                      <strong class="tier-price">₹289</strong>
                      <span class="tier-meta">Margin ₹510</span>
                    </button>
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

            <p class="tier-hint">
              <i class="fa-solid fa-arrow-trend-down"></i><span id="tierHint">Add 40 more units to get ₹329 per
                unit.</span>
            </p>
          </div>

          <p class="info-desc">
            A compact 20W fast charger with a Type-C port, built for
            everyday use. Fills compatible phones quickly and stays cool,
            which makes it a dependable repeat-sell for your counter.
          </p>

          <ul class="info-facts">
            <li><small>Brand</small><b>Goolie</b></li>
            <li><small>Output</small><b>20W Fast Charging</b></li>
            <li><small>Port</small><b>Type-C</b></li>
            <li><small>Min. Order</small><b>10 Units</b></li>
          </ul>

          <div class="opt-group">
            <div class="opt-head">
              <span>Colour</span><b class="opt-value" id="colorName">White</b>
            </div>
            <div class="opt-swatches">
              <label class="opt-swatch" title="White"><input type="radio" name="color" value="white" data-name="White"
                  checked /><span style="--c: #ffffff"></span></label>
              <label class="opt-swatch" title="Black"><input type="radio" name="color" value="black"
                  data-name="Black" /><span style="--c: #222222"></span></label>
              <label class="opt-swatch" title="Powder Blue"><input type="radio" name="color" value="blue"
                  data-name="Powder Blue" /><span style="--c: #b9d3ea"></span></label>
            </div>
          </div>

          <div class="opt-group">
            <div class="opt-head">
              <span>Variant</span><b class="opt-value" id="sizeName">Charger Only</b>
              <button type="button" class="size-guide" data-model=".size-pop">
                <i class="fa-solid fa-circle-question"></i> Compatibility
                Guide
              </button>
            </div>
            <div class="opt-sizes">
              <label class="opt-size"><input type="radio" name="size" value="charger" checked /><span>Charger
                  Only</span></label>
              <label class="opt-size"><input type="radio" name="size" value="cable" /><span>Charger + Cable</span></label>
              <label class="opt-size"><input type="radio" name="size" value="dual" disabled /><span>Dual
                  Port</span></label>
            </div>
            <p class="opt-note">
              <i class="fa-solid fa-circle-info"></i> Total order quantity
              must meet the 10-unit minimum.
            </p>
          </div>

          <!-- BUY BOX -->
          <div class="info-actions">
            <p class="info-stock">
              <i class="fa-solid fa-circle"></i><b>In Stock</b><em>Bulk stock available</em>
            </p>

            <div class="act-top">
              <div class="qty-box">
                <button type="button" class="qty-minus" aria-label="Decrease quantity">
                  <i class="fa-solid fa-minus"></i>
                </button>
                <input type="text" class="qty-input" value="10" data-moq="10" inputmode="numeric" aria-label="Quantity" />
                <button type="button" class="qty-plus" aria-label="Increase quantity">
                  <i class="fa-solid fa-plus"></i>
                </button>
              </div>
              <div class="order-total">
                <small>Order Value</small>
                <strong id="orderTotal">₹3,490</strong>
                <em id="orderUnits">10 units × ₹349</em>
              </div>
            </div>

            <p class="moq-note">
              <i class="fa-solid fa-triangle-exclamation"></i> Minimum order
              is 10 units. Quantity changes in steps of 10.
            </p>

            <div class="act-btns">
              <button type="button" data-id="SKU-G1" data-qty="10" data-price="349"
                data-name="Goolie 20W Fast Charger with Type-C Port" data-toast-title="Added to Cart"
                data-toast-text="Goolie 20W Fast Charger (10 units) has been added to your cart."
                data-toast-type="success" class="btn btn-outline-black">
                Add to Cart
              </button>
              <a href="cart.html" class="btn btn-black">Buy Now</a>
            </div>
            <button type="button" class="wish-link">
              <i class="fa-regular fa-heart"></i> Save for Later
            </button>
          </div>

          <!-- DELIVERY -->
          <div class="info-delivery">
            <div class="del-head">
              <i class="fa-solid fa-location-dot"></i><b>Check Delivery</b>
            </div>
            <form class="pin-form" action="#" method="post">
              <input type="text" name="pincode" inputmode="numeric" maxlength="6" placeholder="Enter your pincode"
                aria-label="Pincode" />
              <button type="submit">Check</button>
            </form>
            <p class="pin-result">
              <i class="fa-solid fa-circle-info"></i><span>Enter your pincode to see delivery time for bulk
                orders.</span>
            </p>
            <ul class="del-points">
              <li>
                <i class="fa-solid fa-truck-fast"></i> Bulk orders shipped
                across India
              </li>
              <li>
                <i class="fa-solid fa-file-invoice"></i> GST invoice with
                every order
              </li>
              <li>
                <i class="fa-solid fa-box-open"></i> Packed in retail-ready
                cartons
              </li>
            </ul>
          </div>

          <!-- RETAILER BENEFITS -->
          <div class="info-offers">
            <div class="offers-head">
              <h3>Retailer Benefits</h3>
            </div>
            <div class="offer-row">
              <span class="offer-ico"><i class="fa-solid fa-percent"></i></span>
              <div class="offer-text">
                <b>Bulk Pricing</b>
                <p>Better rate per unit as your quantity grows.</p>
              </div>
            </div>
            <div class="offer-row">
              <span class="offer-ico"><i class="fa-solid fa-rotate"></i></span>
              <div class="offer-text">
                <b>Easy Reorders</b>
                <p>Repeat your last order in a few taps.</p>
              </div>
            </div>
            <div class="offer-row">
              <span class="offer-ico"><i class="fa-solid fa-headset"></i></span>
              <div class="offer-text">
                <b>Retailer Support</b>
                <p>Talk to our team about bulk requirements.</p>
              </div>
            </div>
          </div>

          <!-- HELP -->
          <div class="info-help">
            <div class="help-text">
              <b>Need a bigger quantity?</b>
              <p>
                Talk to our team for custom bulk quotes and repeat orders.
              </p>
            </div>
            <div class="help-links">
              <a href="javascript:void(0)" class="help-link"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a>
              <a href="javascript:void(0)" class="help-link"><i class="fa-solid fa-phone"></i> Call Us</a>
            </div>
          </div>

          <!-- ACCORDION -->
          <div class="accordion-wrapper">
            <div class="accordion-item active">
              <button type="button" class="accordion-header">
                <h3>Product Details</h3>
                <span class="accordion-icon">+</span>
              </button>
              <div class="accordion-content">
                <ul class="spec-list">
                  <li><span>Brand</span><b>Goolie</b></li>
                  <li><span>Output</span><b>20W Fast Charging</b></li>
                  <li><span>Port</span><b>Type-C</b></li>
                  <li>
                    <span>Compatibility</span><b>Type-C phones and accessories</b>
                  </li>
                  <li>
                    <span>Colours</span><b>White, Black, Powder Blue</b>
                  </li>
                  <li>
                    <span>Minimum Order Quantity</span><b>10 Units</b>
                  </li>
                </ul>
                <button type="button" class="policy-link" data-model=".size-pop">
                  Open Compatibility Guide
                  <i class="fa-solid fa-arrow-right-long"></i>
                </button>
              </div>
            </div>
            <div class="accordion-item">
              <button type="button" class="accordion-header">
                <h3>Bulk Order Details</h3>
                <span class="accordion-icon">+</span>
              </button>
              <div class="accordion-content">
                <ul class="info-points">
                  <li>Minimum Order Quantity is 10 units per order.</li>
                  <li>Quantity increases in multiples of 10.</li>
                  <li>Per unit price drops at 50, 100 and 250 units.</li>
                  <li>One carton holds 100 units.</li>
                </ul>
              </div>
            </div>
            <div class="accordion-item">
              <button type="button" class="accordion-header">
                <h3>What's in the Box</h3>
                <span class="accordion-icon">+</span>
              </button>
              <div class="accordion-content">
                <ul class="info-points">
                  <li>1 Goolie 20W Fast Charger.</li>
                  <li>Charger + Cable variant includes a Type-C cable.</li>
                  <li>User manual.</li>
                </ul>
              </div>
            </div>
            <div class="accordion-item">
              <button type="button" class="accordion-header">
                <h3>Shipping &amp; Delivery</h3>
                <span class="accordion-icon">+</span>
              </button>
              <div class="accordion-content">
                <ul class="info-points">
                  <li>
                    Dispatch and delivery timelines are shown at checkout.
                  </li>
                  <li>
                    Bulk orders are packed in cartons for safe transit.
                  </li>
                  <li>A tracking link is shared by email and SMS.</li>
                </ul>
              </div>
            </div>
            <div class="accordion-item">
              <button type="button" class="accordion-header">
                <h3>Returns &amp; Warranty</h3>
                <span class="accordion-icon">+</span>
              </button>
              <div class="accordion-content">
                <p>
                  Return, replacement and warranty terms for retailer orders
                  will be listed here once confirmed.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= SECTION B ================= -->
  <section class="detail-secB">
    <div class="container">
      <div class="craft-grid">
        <div class="craft-content">
          <div class="heading">
            <span>Built for Retail</span>
            <h3>Easy to Stock,<br /><span>Easy to Sell</span></h3>
            <p>
              A fast moving everyday accessory that your customers already
              ask for.
            </p>
          </div>

          <ol class="rt-steps">
            <li>
              <span class="rt-ico"><i class="fa-solid fa-boxes-stacked"></i></span>
              <div>
                <small>Step 01</small><b>Order from 10 Units</b>
                <p>
                  Start small, then scale up as the product sells at your
                  counter.
                </p>
              </div>
            </li>
            <li>
              <span class="rt-ico"><i class="fa-solid fa-box-open"></i></span>
              <div>
                <small>Step 02</small><b>Packed Retail Ready</b>
                <p>
                  Each charger comes boxed, so it can go straight onto your
                  shelf.
                </p>
              </div>
            </li>
            <li>
              <span class="rt-ico"><i class="fa-solid fa-truck-fast"></i></span>
              <div>
                <small>Step 03</small><b>Delivered Across India</b>
                <p>Tracked shipping with a GST invoice on every order.</p>
              </div>
            </li>
          </ol>

          <ul class="craft-stats">
            <li><b>10</b><small>Minimum units</small></li>
            <li><b>3</b><small>Bulk price slabs</small></li>
            <li><b>20W</b><small>Fast charging</small></li>
          </ul>
        </div>

        <div class="craft-visual">
          <figure class="craft-photo">
            <img src="{{ asset('assets/images/home/why.png') }}" alt="Goolie chargers packed for retail" loading="lazy" />
            <figcaption class="craft-cap">
              <i class="fa-solid fa-bolt"></i> Goolie by Shyamo Digital
            </figcaption>
          </figure>
          <div class="craft-badge">
            <small>Carton Pack</small><b>100 units per carton</b>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= SECTION C : REVIEWS ================= -->
  <section class="detail-secC" id="reviews">
    <div class="container">
      <div class="heading">
        <span>Customer Reviews</span>
        <h3>What Buyers <span>Say About It</span></h3>
        <p>Honest words from people who use and sell Goolie.</p>
      </div>

      <div class="review-summary">
        <div class="rs-score">
          <b>4.6</b><span>/ 5</span>
          <div class="rs-stars">
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
              class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
          </div>
          <p>Based on 1,248 reviews</p>
        </div>

        <ul class="rs-bars">
          <li>
            <span>5 <i class="fa-solid fa-star"></i></span>
            <div class="bar"><i style="width: 72%"></i></div>
            <em>898</em>
          </li>
          <li>
            <span>4 <i class="fa-solid fa-star"></i></span>
            <div class="bar"><i style="width: 18%"></i></div>
            <em>225</em>
          </li>
          <li>
            <span>3 <i class="fa-solid fa-star"></i></span>
            <div class="bar"><i style="width: 6%"></i></div>
            <em>75</em>
          </li>
          <li>
            <span>2 <i class="fa-solid fa-star"></i></span>
            <div class="bar"><i style="width: 3%"></i></div>
            <em>37</em>
          </li>
          <li>
            <span>1 <i class="fa-solid fa-star"></i></span>
            <div class="bar"><i style="width: 1%"></i></div>
            <em>13</em>
          </li>
        </ul>

        <div class="rs-fit">
          <h3>How does it perform?</h3>
          <div class="fit-meter">
            <i style="width: 86%"></i><i style="width: 9%"></i><i style="width: 5%"></i>
          </div>
          <ul class="fit-legend">
            <li><span></span>As described <em>86%</em></li>
            <li><span></span>Average <em>9%</em></li>
            <li><span></span>Needs work <em>5%</em></li>
          </ul>
          <div class="rs-btns">
            <button type="button" class="btn btn-black" data-model=".review-pop">
              Write a Review
            </button>
          </div>
        </div>
      </div>

      <div class="review-photos">
        <h3>Customer Photos <span>(38)</span></h3>
        <div class="rp-grid">
          <a href="{{ asset('assets/images/home/cat1.jpg') }}" class="rp-item glightbox" data-gallery="customer-photos"><img
              src="{{ asset('assets/images/home/cat1.jpg') }}" alt="Customer photo 1" loading="lazy" /></a>
          <a href="{{ asset('assets/images/home/cat2.jpg') }}" class="rp-item glightbox" data-gallery="customer-photos"><img
              src="{{ asset('assets/images/home/cat2.jpg') }}" alt="Customer photo 2" loading="lazy" /></a>
          <a href="{{ asset('assets/images/home/cat3.jpg') }}" class="rp-item glightbox" data-gallery="customer-photos"><img
              src="{{ asset('assets/images/home/cat3.jpg') }}" alt="Customer photo 3" loading="lazy" /></a>
          <a href="{{ asset('assets/images/home/cat4.jpg') }}" class="rp-item glightbox" data-gallery="customer-photos"><img
              src="{{ asset('assets/images/home/cat4.jpg') }}" alt="Customer photo 4" loading="lazy" /></a>
          <a href="{{ asset('assets/images/home/cat2.jpg') }}" class="rp-item glightbox" data-gallery="customer-photos"><img
              src="{{ asset('assets/images/home/cat2.jpg') }}" alt="Customer photo 5" loading="lazy" /></a>
          <a href="{{ asset('assets/images/home/cat6.jpg') }}" class="rp-item more glightbox" data-gallery="customer-photos"><img
              src="{{ asset('assets/images/home/cat6.jpg') }}" alt="More customer photos" loading="lazy" /><span>+33</span></a>
        </div>
      </div>

      <div class="review-bar">
        <ul class="tab-nav">
          <li class="active" data-tab="1">All (1,248)</li>
          <li data-tab="2">Retailers (86)</li>
          <li data-tab="3">5 Star (898)</li>
        </ul>
        <div class="review-sort">
          <select aria-label="Sort reviews">
            <option>Most Recent</option>
            <option>Most Helpful</option>
            <option>Highest Rating</option>
            <option>Lowest Rating</option>
          </select>
        </div>
      </div>

      <div class="tab-nav-content">
        <!-- TAB 1 -->
        <div class="tabs active" data-tab="1">
          <div class="swiper-wrap">
            <div class="swiper commanSlider" data-mob="1.1" data-sm="2.2" data-lg="3" data-xl="3">
              <div class="swiper-wrapper">
                <div class="swiper-slide">
                  <div class="rev-card">
                    <div class="rev-top">
                      <span class="rev-avatar">RS</span>
                      <div>
                        <h5>Rohit Sharma</h5>
                        <span class="rev-verified"><i class="fa-solid fa-circle-check"></i> Verified
                          Purchase</span>
                      </div>
                    </div>
                    <div class="rev-stars">
                      <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                    </div>
                    <h6>Charges fast and stays cool</h6>
                    <p>
                      Goes from 20% to 70% in about half an hour. Build
                      feels solid and it has worked daily without any issue.
                    </p>
                    <ul class="rev-meta">
                      <li>Qty: 1</li>
                      <li>Colour: White</li>
                      <li>Charger Only</li>
                    </ul>
                    <div class="rev-photos">
                      <a href="{{ asset('assets/images/home/cat1.jpg') }}" class="glightbox" data-gallery="rv-a1"><img
                          src="{{ asset('assets/images/home/cat1.jpg') }}" alt="Review photo" loading="lazy" /></a>
                      <a href="{{ asset('assets/images/home/cat4.jpg') }}" class="glightbox" data-gallery="rv-a1"><img
                          src="{{ asset('assets/images/home/cat4.jpg') }}" alt="Review photo" loading="lazy" /></a>
                    </div>
                    <div class="rev-foot">
                      <span class="rev-date">November 2026</span><button type="button" class="rv-helpful">
                        <i class="fa-regular fa-thumbs-up"></i> Helpful (14)
                      </button>
                    </div>
                  </div>
                </div>

                <div class="swiper-slide">
                  <div class="rev-card">
                    <div class="rev-top">
                      <span class="rev-avatar">AM</span>
                      <div>
                        <h5>Amit Mobile Point</h5>
                        <span class="rev-verified"><i class="fa-solid fa-circle-check"></i> Verified
                          Retailer</span>
                      </div>
                    </div>
                    <div class="rev-stars">
                      <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                    </div>
                    <h6>Sells out every week</h6>
                    <p>
                      Ordered 50 units for my shop. Packaging is neat and
                      customers pick it up quickly at this price.
                    </p>
                    <ul class="rev-meta">
                      <li>Qty: 50</li>
                      <li>Colour: Black</li>
                      <li>Retailer</li>
                    </ul>
                    <div class="rev-photos">
                      <a href="{{ asset('assets/images/home/cat2.jpg') }}" class="glightbox" data-gallery="rv-a2"><img
                          src="{{ asset('assets/images/home/cat2.jpg') }}" alt="Review photo" loading="lazy" /></a>
                      <a href="{{ asset('assets/images/home/cat3.jpg') }}" class="glightbox" data-gallery="rv-a2"><img
                          src="{{ asset('assets/images/home/cat3.jpg') }}" alt="Review photo" loading="lazy" /></a>
                      <a href="{{ asset('assets/images/home/cat6.jpg') }}" class="glightbox" data-gallery="rv-a2"><img
                          src="{{ asset('assets/images/home/cat6.jpg') }}" alt="Review photo" loading="lazy" /></a>
                    </div>
                    <div class="rev-foot">
                      <span class="rev-date">November 2026</span><button type="button" class="rv-helpful">
                        <i class="fa-regular fa-thumbs-up"></i> Helpful (22)
                      </button>
                    </div>
                  </div>
                </div>

                <div class="swiper-slide">
                  <div class="rev-card">
                    <div class="rev-top">
                      <span class="rev-avatar">PV</span>
                      <div>
                        <h5>Priya Verma</h5>
                        <span class="rev-verified"><i class="fa-solid fa-circle-check"></i> Verified
                          Purchase</span>
                      </div>
                    </div>
                    <div class="rev-stars">
                      <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                        class="fa-solid fa-star"></i><i class="fa-regular fa-star"></i>
                    </div>
                    <h6>Good for the price</h6>
                    <p>
                      Works well with my phone and the size is handy for
                      travel. Delivery was a day later than expected.
                    </p>
                    <ul class="rev-meta">
                      <li>Qty: 1</li>
                      <li>Colour: Blue</li>
                      <li>Charger + Cable</li>
                    </ul>
                    <div class="rev-photos">
                      <a href="{{ asset('assets/images/home/cat3.jpg') }}" class="glightbox" data-gallery="rv-a3"><img
                          src="{{ asset('assets/images/home/cat3.jpg') }}" alt="Review photo" loading="lazy" /></a>
                    </div>
                    <div class="rev-foot">
                      <span class="rev-date">October 2026</span><button type="button" class="rv-helpful">
                        <i class="fa-regular fa-thumbs-up"></i> Helpful (6)
                      </button>
                    </div>
                  </div>
                </div>

                <div class="swiper-slide">
                  <div class="rev-card">
                    <div class="rev-top">
                      <span class="rev-avatar">SG</span>
                      <div>
                        <h5>Shree Gadgets</h5>
                        <span class="rev-verified"><i class="fa-solid fa-circle-check"></i> Verified
                          Retailer</span>
                      </div>
                    </div>
                    <div class="rev-stars">
                      <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                    </div>
                    <h6>Reordered within a month</h6>
                    <p>
                      Very few complaints from customers. The bulk slabs
                      help with margins, so I moved up to 100 units.
                    </p>
                    <ul class="rev-meta">
                      <li>Qty: 100</li>
                      <li>Colour: White</li>
                      <li>Retailer</li>
                    </ul>
                    <div class="rev-photos">
                      <a href="{{ asset('assets/images/home/cat1.jpg') }}" class="glightbox" data-gallery="rv-a4"><img
                          src="{{ asset('assets/images/home/cat1.jpg') }}" alt="Review photo" loading="lazy" /></a>
                      <a href="{{ asset('assets/images/home/cat2.jpg') }}" class="glightbox" data-gallery="rv-a4"><img
                          src="{{ asset('assets/images/home/cat2.jpg') }}" alt="Review photo" loading="lazy" /></a>
                    </div>
                    <div class="rev-foot">
                      <span class="rev-date">October 2026</span><button type="button" class="rv-helpful">
                        <i class="fa-regular fa-thumbs-up"></i> Helpful (18)
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="swiper-group">
              <button type="button" class="btn-prev" aria-label="Previous">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                  stroke-linejoin="round">
                  <path d="M15 5l-7 7 7 7" />
                </svg>
              </button>
              <button type="button" class="btn-next" aria-label="Next">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                  stroke-linejoin="round">
                  <path d="M9 5l7 7-7 7" />
                </svg>
              </button>
            </div>
          </div>
        </div>

        <!-- TAB 2 -->
        <div class="tabs" data-tab="2">
          <div class="swiper-wrap">
            <div class="swiper commanSlider" data-mob="1.1" data-sm="2.2" data-lg="3" data-xl="3">
              <div class="swiper-wrapper">
                <div class="swiper-slide">
                  <div class="rev-card">
                    <div class="rev-top">
                      <span class="rev-avatar">AM</span>
                      <div>
                        <h5>Amit Mobile Point</h5>
                        <span class="rev-verified"><i class="fa-solid fa-circle-check"></i> Verified
                          Retailer</span>
                      </div>
                    </div>
                    <div class="rev-stars">
                      <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                    </div>
                    <h6>Sells out every week</h6>
                    <p>
                      Ordered 50 units for my shop. Packaging is neat and
                      customers pick it up quickly at this price.
                    </p>
                    <ul class="rev-meta">
                      <li>Qty: 50</li>
                      <li>Colour: Black</li>
                      <li>Retailer</li>
                    </ul>
                    <div class="rev-photos">
                      <a href="{{ asset('assets/images/home/cat2.jpg') }}" class="glightbox" data-gallery="rv-b1"><img
                          src="{{ asset('assets/images/home/cat2.jpg') }}" alt="Review photo" loading="lazy" /></a>
                      <a href="{{ asset('assets/images/home/cat3.jpg') }}" class="glightbox" data-gallery="rv-b1"><img
                          src="{{ asset('assets/images/home/cat3.jpg') }}" alt="Review photo" loading="lazy" /></a>
                      <a href="{{ asset('assets/images/home/cat6.jpg') }}" class="glightbox" data-gallery="rv-b1"><img
                          src="{{ asset('assets/images/home/cat6.jpg') }}" alt="Review photo" loading="lazy" /></a>
                    </div>
                    <div class="rev-foot">
                      <span class="rev-date">November 2026</span><button type="button" class="rv-helpful">
                        <i class="fa-regular fa-thumbs-up"></i> Helpful (22)
                      </button>
                    </div>
                  </div>
                </div>
                <div class="swiper-slide">
                  <div class="rev-card">
                    <div class="rev-top">
                      <span class="rev-avatar">SG</span>
                      <div>
                        <h5>Shree Gadgets</h5>
                        <span class="rev-verified"><i class="fa-solid fa-circle-check"></i> Verified
                          Retailer</span>
                      </div>
                    </div>
                    <div class="rev-stars">
                      <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                    </div>
                    <h6>Reordered within a month</h6>
                    <p>
                      Very few complaints from customers. The bulk slabs
                      help with margins, so I moved up to 100 units.
                    </p>
                    <ul class="rev-meta">
                      <li>Qty: 100</li>
                      <li>Colour: White</li>
                      <li>Retailer</li>
                    </ul>
                    <div class="rev-photos">
                      <a href="{{ asset('assets/images/home/cat1.jpg') }}" class="glightbox" data-gallery="rv-b2"><img
                          src="{{ asset('assets/images/home/cat1.jpg') }}" alt="Review photo" loading="lazy" /></a>
                      <a href="{{ asset('assets/images/home/cat2.jpg') }}" class="glightbox" data-gallery="rv-b2"><img
                          src="{{ asset('assets/images/home/cat2.jpg') }}" alt="Review photo" loading="lazy" /></a>
                    </div>
                    <div class="rev-foot">
                      <span class="rev-date">October 2026</span><button type="button" class="rv-helpful">
                        <i class="fa-regular fa-thumbs-up"></i> Helpful (18)
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="swiper-group">
              <button type="button" class="btn-prev" aria-label="Previous">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                  stroke-linejoin="round">
                  <path d="M15 5l-7 7 7 7" />
                </svg>
              </button>
              <button type="button" class="btn-next" aria-label="Next">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                  stroke-linejoin="round">
                  <path d="M9 5l7 7-7 7" />
                </svg>
              </button>
            </div>
          </div>
        </div>

        <!-- TAB 3 -->
        <div class="tabs" data-tab="3">
          <div class="swiper-wrap">
            <div class="swiper commanSlider" data-mob="1.1" data-sm="2.2" data-lg="3" data-xl="3">
              <div class="swiper-wrapper">
                <div class="swiper-slide">
                  <div class="rev-card">
                    <div class="rev-top">
                      <span class="rev-avatar">RS</span>
                      <div>
                        <h5>Rohit Sharma</h5>
                        <span class="rev-verified"><i class="fa-solid fa-circle-check"></i> Verified
                          Purchase</span>
                      </div>
                    </div>
                    <div class="rev-stars">
                      <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                    </div>
                    <h6>Charges fast and stays cool</h6>
                    <p>
                      Goes from 20% to 70% in about half an hour. Build
                      feels solid and it has worked daily without any issue.
                    </p>
                    <ul class="rev-meta">
                      <li>Qty: 1</li>
                      <li>Colour: White</li>
                      <li>Charger Only</li>
                    </ul>
                    <div class="rev-photos">
                      <a href="{{ asset('assets/images/home/cat1.jpg') }}" class="glightbox" data-gallery="rv-c1"><img
                          src="{{ asset('assets/images/home/cat1.jpg') }}" alt="Review photo" loading="lazy" /></a>
                      <a href="{{ asset('assets/images/home/cat4.jpg') }}" class="glightbox" data-gallery="rv-c1"><img
                          src="{{ asset('assets/images/home/cat4.jpg') }}" alt="Review photo" loading="lazy" /></a>
                    </div>
                    <div class="rev-foot">
                      <span class="rev-date">November 2026</span><button type="button" class="rv-helpful">
                        <i class="fa-regular fa-thumbs-up"></i> Helpful (14)
                      </button>
                    </div>
                  </div>
                </div>
                <div class="swiper-slide">
                  <div class="rev-card">
                    <div class="rev-top">
                      <span class="rev-avatar">AM</span>
                      <div>
                        <h5>Amit Mobile Point</h5>
                        <span class="rev-verified"><i class="fa-solid fa-circle-check"></i> Verified
                          Retailer</span>
                      </div>
                    </div>
                    <div class="rev-stars">
                      <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                    </div>
                    <h6>Sells out every week</h6>
                    <p>
                      Ordered 50 units for my shop. Packaging is neat and
                      customers pick it up quickly at this price.
                    </p>
                    <ul class="rev-meta">
                      <li>Qty: 50</li>
                      <li>Colour: Black</li>
                      <li>Retailer</li>
                    </ul>
                    <div class="rev-photos">
                      <a href="{{ asset('assets/images/home/cat2.jpg') }}" class="glightbox" data-gallery="rv-c2"><img
                          src="{{ asset('assets/images/home/cat2.jpg') }}" alt="Review photo" loading="lazy" /></a>
                      <a href="{{ asset('assets/images/home/cat3.jpg') }}" class="glightbox" data-gallery="rv-c2"><img
                          src="{{ asset('assets/images/home/cat3.jpg') }}" alt="Review photo" loading="lazy" /></a>
                    </div>
                    <div class="rev-foot">
                      <span class="rev-date">November 2026</span><button type="button" class="rv-helpful">
                        <i class="fa-regular fa-thumbs-up"></i> Helpful (22)
                      </button>
                    </div>
                  </div>
                </div>
                <div class="swiper-slide">
                  <div class="rev-card">
                    <div class="rev-top">
                      <span class="rev-avatar">SG</span>
                      <div>
                        <h5>Shree Gadgets</h5>
                        <span class="rev-verified"><i class="fa-solid fa-circle-check"></i> Verified
                          Retailer</span>
                      </div>
                    </div>
                    <div class="rev-stars">
                      <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
                        class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                    </div>
                    <h6>Reordered within a month</h6>
                    <p>
                      Very few complaints from customers. The bulk slabs
                      help with margins, so I moved up to 100 units.
                    </p>
                    <ul class="rev-meta">
                      <li>Qty: 100</li>
                      <li>Colour: White</li>
                      <li>Retailer</li>
                    </ul>
                    <div class="rev-photos">
                      <a href="{{ asset('assets/images/home/cat1.jpg') }}" class="glightbox" data-gallery="rv-c3"><img
                          src="{{ asset('assets/images/home/cat1.jpg') }}" alt="Review photo" loading="lazy" /></a>
                      <a href="{{ asset('assets/images/home/cat2.jpg') }}" class="glightbox" data-gallery="rv-c3"><img
                          src="{{ asset('assets/images/home/cat2.jpg') }}" alt="Review photo" loading="lazy" /></a>
                    </div>
                    <div class="rev-foot">
                      <span class="rev-date">October 2026</span><button type="button" class="rv-helpful">
                        <i class="fa-regular fa-thumbs-up"></i> Helpful (18)
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="swiper-group">
              <button type="button" class="btn-prev" aria-label="Previous">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                  stroke-linejoin="round">
                  <path d="M15 5l-7 7 7 7" />
                </svg>
              </button>
              <button type="button" class="btn-next" aria-label="Next">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                  stroke-linejoin="round">
                  <path d="M9 5l7 7-7 7" />
                </svg>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= SECTION D ================= -->
  <section class="detail-secD">
    <div class="container">
      <div class="heading">
        <span>Curated for You</span>
        <h3>You May <span>Also Like</span></h3>
        <p>Add these to the same order and save on shipping.</p>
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

  <!-- ================= SECTION E ================= -->
  <section class="detail-secE">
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
                      alt="Goolie 20W Charger and Braided Cable Kit" loading="lazy" /></a>
                </div>
                <div class="pc-body">
                  <div class="pc-meta">
                    <span class="pc-brand">Goolie</span><span class="pc-rate"><i class="fa-solid fa-star"></i>4.5
                      <small>(905)</small></span>
                  </div>
                  <h4 class="pc-name">
                    <a href="product-detail.html">Goolie 20W Charger + Braided Cable Kit</a>
                  </h4>
                  <div class="pc-price">
                    <strong class="price-now">₹599</strong><del class="price-old">₹899</del><span class="pc-off">33%
                      OFF</span>
                  </div>
                  <p class="pc-save">You save ₹300</p>
                  <div class="pc-btns">
                    <button type="button" class="pc-cart" data-id="SKU-KIT-20W-CAB"
                      data-name="Goolie 20W Charger + Braided Cable Kit" data-toast-title="Added to Cart"
                      data-toast-text="Goolie 20W Charger + Braided Cable Kit has been added to your cart."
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
  <!-- ================= STICKY BAR ================= -->
  <div class="detail-sticky" aria-hidden="true">
    <div class="ds-product">
      <img src="{{ asset('assets/images/home/cat1.jpg') }}" alt="Goolie 20W Fast Charger" loading="lazy" />
      <div class="ds-text">
        <b>Goolie 20W Fast Charger with Type-C Port</b>
        <span><strong id="stickyPrice">₹349</strong><em>MOQ 10 Units</em></span>
      </div>
    </div>
    <div class="ds-actions">
      <div class="qty-box">
        <button type="button" class="qty-minus" aria-label="Decrease quantity">
          <i class="fa-solid fa-minus"></i>
        </button>
        <input type="text" class="qty-input" value="10" data-moq="10" inputmode="numeric" aria-label="Quantity" />
        <button type="button" class="qty-plus" aria-label="Increase quantity">
          <i class="fa-solid fa-plus"></i>
        </button>
      </div>
      <button type="button" data-id="SKU-G1" data-qty="10" data-price="349"
        data-name="Goolie 20W Fast Charger with Type-C Port" data-toast-title="Added to Cart"
        data-toast-text="Goolie 20W Fast Charger (10 units) has been added to your cart." data-toast-type="success"
        class="btn btn-outline-black">
        Add to Cart
      </button>
      <a href="cart.html" class="btn btn-black">Buy Now</a>
    </div>
  </div>


  <!-- ===================== REVIEW POP ===================== -->
  <div class="model review-pop">
    <button type="button" class="close" aria-label="Close review">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
        <path d="M5 5l14 14M19 5L5 19" />
      </svg>
    </button>
    <div class="model-body">
      <div class="title">
        <h4>Write a Review</h4>
        <p>Goolie 20W Fast Charger with Type-C Port</p>
      </div>
      <form class="form review-form" action="#" method="post" enctype="multipart/form-data">
        <div class="rf-rate">
          <span>Your Rating</span>
          <div class="rate-input">
            <input type="radio" name="rating" id="rate5" value="5" /><label for="rate5" aria-label="5 stars"><i
                class="fa-solid fa-star"></i></label>
            <input type="radio" name="rating" id="rate4" value="4" /><label for="rate4" aria-label="4 stars"><i
                class="fa-solid fa-star"></i></label>
            <input type="radio" name="rating" id="rate3" value="3" /><label for="rate3" aria-label="3 stars"><i
                class="fa-solid fa-star"></i></label>
            <input type="radio" name="rating" id="rate2" value="2" /><label for="rate2" aria-label="2 stars"><i
                class="fa-solid fa-star"></i></label>
            <input type="radio" name="rating" id="rate1" value="1" /><label for="rate1" aria-label="1 star"><i
                class="fa-solid fa-star"></i></label>
          </div>
        </div>
        <div class="form-group">
          <input type="text" id="rvTitle" name="title" placeholder=" " required />
          <label for="rvTitle">Review Title</label>
        </div>
        <div class="form-group">
          <textarea id="rvText" name="review" placeholder=" " required></textarea>
          <label for="rvText">Tell us about charging speed, build and value</label>
        </div>
        <div class="rf-row">
          <div class="form-group">
            <input type="text" id="rvName" name="name" placeholder=" " required />
            <label for="rvName">Your Name</label>
          </div>
          <div class="form-group">
            <input type="email" id="rvEmail" name="email" placeholder=" " required />
            <label for="rvEmail">Email Address</label>
          </div>
        </div>
        <div class="rf-upload">
          <label class="upload-box" for="rvPhotos">
            <i class="fa-regular fa-image"></i>
            <b>Add Photos <em>(optional)</em></b>
            <span>Up to 5 photos · JPG or PNG · max 5MB each</span>
            <input type="file" id="rvPhotos" name="photos[]" accept="image/*" multiple />
          </label>
          <div class="upload-preview"></div>
        </div>
        <div class="rf-submit">
          <button type="submit" class="btn btn-black">Submit Review</button>
          <p>
            Your email will not be published. Reviews appear after approval.
          </p>
        </div>
      </form>
    </div>
  </div>

  <!-- ===================== COMPATIBILITY GUIDE (size-pop) ===================== -->
  <div class="model size-pop">
    <button type="button" class="close" aria-label="Close guide">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
        <path d="M5 5l14 14M19 5L5 19" />
      </svg>
    </button>
    <div class="model-body">
      <div class="title">
        <h4>Compatibility Guide</h4>
        <p>See how the Goolie 20W charger works with different devices.</p>
      </div>
      <div class="size-table-wrap">
        <table class="size-table">
          <thead>
            <tr>
              <th>Device</th>
              <th>With 20W</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Phones with 18–20W charging</td>
              <td><span class="st st-ok">Full speed</span></td>
            </tr>
            <tr>
              <td>Phones with 25W+ charging</td>
              <td><span class="st st-mid">Works, up to 20W</span></td>
            </tr>
            <tr>
              <td>Earbuds &amp; smartwatches</td>
              <td><span class="st st-ok">Safe, normal speed</span></td>
            </tr>
            <tr>
              <td>Tablets</td>
              <td><span class="st st-mid">Works, slower</span></td>
            </tr>
            <tr>
              <td>Laptops</td>
              <td><span class="st st-no">Not suitable</span></td>
            </tr>
          </tbody>
        </table>
      </div>
      <ul class="size-tips">
        <li>
          <b>Port:</b> this charger has a Type-C port, so use a Type-C cable.
        </li>
        <li>
          <b>Cable:</b> "Charger Only" does not include a cable. Choose
          "Charger + Cable" if your customers need one.
        </li>
        <li>
          <b>Speed:</b> charging speed depends on the phone's own maximum
          supported wattage.
        </li>
        <li>
          Not sure which device it suits? Message our team on WhatsApp before
          ordering.
        </li>
      </ul>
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
    $(function () {
      var pad = function (n) {
        return ("0" + n).slice(-2);
      };

      /* ---------- GALLERY ---------- */
      var main = new Swiper(".detailMain", {
        speed: 600,
        navigation: { nextEl: ".g-next", prevEl: ".g-prev" },
        pagination: {
          el: ".gallery-counter",
          type: "fraction",
          formatFractionCurrent: pad,
          formatFractionTotal: pad,
        },
      });

      main.on("slideChange", function () {
        $(".thumb-list button")
          .removeClass("active")
          .eq(main.activeIndex)
          .addClass("active");
      });

      $(".thumb-list button").on("click", function () {
        main.slideTo($(this).index());
      });

      /* ---------- OPTIONS ---------- */
      $(".opt-swatch input").on("change", function () {
        $("#colorName").text($(this).data("name"));
      });
      $(".opt-size input").on("change", function () {
        $("#sizeName").text($(this).next().text());
      });

      /* ---------- MOQ + BULK PRICING ---------- */
      var MOQ = 10,
        STEP = 10,
        MAX = 10000,
        MRP = 799;
      var TIERS = [
        { min: 10, price: 349 },
        { min: 50, price: 329 },
        { min: 100, price: 309 },
      ];
      var inr = function (n) {
        return "₹" + n.toLocaleString("en-IN");
      };
      var unitFor = function (q) {
        var p = TIERS[0].price;
        TIERS.forEach(function (t) {
          if (q >= t.min) p = t.price;
        });
        return p;
      };
      var normalize = function (v) {
        v = parseInt(String(v).replace(/\D/g, ""), 10) || MOQ;
        v = Math.min(MAX, Math.max(MOQ, v));
        return Math.ceil(v / STEP) * STEP;
      };

      function render(q) {
        var price = unitFor(q);
        var off = Math.round(((MRP - price) / MRP) * 100);

        $(".qty-input").val(q);
        $(".qty-minus").prop("disabled", q <= MOQ);
        $("#unitPrice, #stickyPrice").text(inr(price));
        $("#unitOff").text(off + "% OFF MRP");
        $("#orderTotal").text(inr(q * price));
        $("#orderUnits").text(q + " units × " + inr(price));

        // active tier card
        var active = 0;
        TIERS.forEach(function (t, i) {
          if (q >= t.min) active = i;
        });
        $(".tier-card").removeClass("active").eq(active).addClass("active");

        // hint
        var next = TIERS[active + 1];
        $("#tierHint").text(
          next
            ? "Add " +
            (next.min - q) +
            " more units to get " +
            inr(next.price) +
            " per unit."
            : "Best rate unlocked: " + inr(price) + " per unit.",
        );

        // cart buttons
        $("[data-id='SKU-G1']")
          .attr("data-qty", q)
          .attr("data-price", price)
          .attr(
            "data-toast-text",
            "Goolie 20W Fast Charger (" +
            q +
            " units) has been added to your cart.",
          );
      }

      // purane qty handlers hata ke naye lagao
      $(document).off("click", ".qty-plus, .qty-minus");
      $(document).on("click", ".qty-plus, .qty-minus", function () {
        var cur = normalize($(this).siblings(".qty-input").val());
        render(
          normalize($(this).hasClass("qty-plus") ? cur + STEP : cur - STEP),
        );
      });

      $(document).on("input", ".qty-input", function () {
        this.value = this.value.replace(/\D/g, "");
      });
      $(document).on("change blur", ".qty-input", function () {
        render(normalize(this.value));
      });

      // tier card click = qty us slab par jump
      $(document).on("click", ".tier-card", function () {
        render(normalize($(this).data("min")));
      });

      render(MOQ);

      /* ---------- STICKY BAR ---------- */
      var bar = document.querySelector(".detail-sticky");
      var target = document.querySelector(".info-actions");
      if (bar && target) {
        new IntersectionObserver(function (e) {
          bar.classList.toggle(
            "show",
            !e[0].isIntersecting && e[0].boundingClientRect.top < 0,
          );
        }).observe(target);
      }

      GLightbox({
        selector: ".glightbox",
        touchNavigation: true,
        loop: true,
      });
    });
  </script>

@endpush