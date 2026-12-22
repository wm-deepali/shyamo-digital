@extends('layouts.app')
@section('title', 'Category listing | Mobile Accessories & Mobile Covers')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/listing/listing.css') }}">
@endpush


@section('content')


  <section class="product-banner">
    <div class="container">
      <ul class="crumb">
        <li><a href="index.html">Home</a></li>
        <li><i class="fa-solid fa-chevron-right"></i></li>
        <li><a href="javascript:void(0)">Shop All</a></li>
        <li><i class="fa-solid fa-chevron-right"></i></li>
        <li class="current">Chargers &amp; Adapters</li>
      </ul>

      <div class="banner-grid">
        <div class="banner-content">
          <p class="eyebrow">Chargers &amp; Adapters</p>

          <h1>Charge Faster. <span>Stay Powered.</span></h1>

          <p class="banner-text">
            Fast chargers and wall adapters built for everyday use. Find the
            right wattage and port for your phone.
          </p>

          <div class="banner-btns">
            <a href="javascript:void(0)" class="btn btn-black">Shop Fast Chargers</a>
            <a href="javascript:void(0)" data-model="filter-pop" class="btn btn-outline-black">Find Your Device</a>
          </div>

          <ul class="banner-points">
            <li>Free Shipping above ₹499</li>
            <li>Secure Payments</li>
            <li>Easy Returns</li>
          </ul>
        </div>

        <div class="banner-visual">
          <span class="banner-panel"></span>
          <img src="{{ asset('assets/images/home/banner-hero.png') }}" alt="Goolie chargers and adapters" />
        </div>
      </div>
    </div>
  </section>

  <section class="product-secB">
    <div class="container">
      <ul class="tab-nav pb-nav">
        <li data-tab="1" class="active">All Chargers</li>
        <li data-tab="2">Fast Chargers</li>
        <li data-tab="3">Wall Adapters</li>
        <li data-tab="4">20W Fast Charger</li>
      </ul>

      <div class="tab-nav-content">
        <div class="tabs active" data-tab="1">
          <div class="heading">
            <span>The Charger Range</span>
            <h3>Find the Right <span>Charger</span></h3>
            <p>
              Fast, safe and reliable charging for every phone and every
              budget.
            </p>
          </div>

          <div class="pb-toolbar">
            <p class="pb-count"><b>48</b> Products</p>

            <div class="pb-tools">
              <button type="button" class="tool-btn filter-btn" data-model=".filter-pop">
                <i class="fa-solid fa-sliders"></i> Filter
              </button>
              <button type="button" class="tool-btn sort-btn" aria-expanded="false">
                <i class="fa-solid fa-arrow-down-wide-short"></i> Sort
              </button>
            </div>

            <div class="pb-sort">
              <label for="pbSort1">Sort By</label>
              <div class="sort-box">
                <select id="pbSort1" class="custom-select">
                  <option value="recommended">Recommended</option>
                  <option value="newest">New Arrivals</option>
                  <option value="sold">Best Selling</option>
                  <option value="low">Price: Low to High</option>
                  <option value="high">Price: High to Low</option>
                  <option value="rating">Customer Rating</option>
                </select>
                <i class="fa-solid fa-chevron-down"></i>
              </div>

              <span class="sort-overlay"></span>
              <div class="sort-modal" role="dialog" aria-label="Sort products">
                <div class="sm-head">
                  <h4>Sort By</h4>
                  <button type="button" class="sm-close" aria-label="Close sort">
                    <i class="fa-solid fa-xmark"></i>
                  </button>
                </div>
                <ul class="sm-list">
                  <li>
                    <label>
                      <input type="radio" name="pbSortM" value="recommended" checked />
                      <span class="sm-text">Recommended</span>
                      <i class="sm-tick fa-solid fa-check"></i>
                    </label>
                  </li>
                  <li>
                    <label>
                      <input type="radio" name="pbSortM" value="newest" />
                      <span class="sm-text">New Arrivals</span>
                      <i class="sm-tick fa-solid fa-check"></i>
                    </label>
                  </li>
                  <li>
                    <label>
                      <input type="radio" name="pbSortM" value="sold" />
                      <span class="sm-text">Best Selling</span>
                      <i class="sm-tick fa-solid fa-check"></i>
                    </label>
                  </li>
                  <li>
                    <label>
                      <input type="radio" name="pbSortM" value="low" />
                      <span class="sm-text">Price: Low to High</span>
                      <i class="sm-tick fa-solid fa-check"></i>
                    </label>
                  </li>
                  <li>
                    <label>
                      <input type="radio" name="pbSortM" value="high" />
                      <span class="sm-text">Price: High to Low</span>
                      <i class="sm-tick fa-solid fa-check"></i>
                    </label>
                  </li>
                  <li>
                    <label>
                      <input type="radio" name="pbSortM" value="rating" />
                      <span class="sm-text">Customer Rating</span>
                      <i class="sm-tick fa-solid fa-check"></i>
                    </label>
                  </li>
                </ul>
              </div>
            </div>

            <div class="pb-chips">
              <span class="pb-chip"><input type="radio" name="pbPrice" id="pbc1" checked /><label
                  for="pbc1">All</label></span>
              <span class="pb-chip"><input type="radio" name="pbPrice" id="pbc2" /><label for="pbc2">Under
                  ₹499</label></span>
              <span class="pb-chip"><input type="radio" name="pbPrice" id="pbc3" /><label for="pbc3">₹500 –
                  ₹999</label></span>
              <span class="pb-chip"><input type="radio" name="pbPrice" id="pbc4" /><label for="pbc4">Above
                  ₹999</label></span>
              <span class="pb-chip"><input type="radio" name="pbPrice" id="pbc5" /><label for="pbc5">Dual
                  Port</label></span>
            </div>
          </div>

          <div class="pb-grid">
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
                  <span class="pc-brand">Goolie</span>
                  <span class="pc-rate"><i class="fa-solid fa-star"></i>4.5
                    <small>(734)</small></span>
                </div>
                <h4 class="pc-name">
                  <a href="product-detail.html">Goolie 33W GaN Wall Adapter with Dual Port</a>
                </h4>
                <div class="pc-price">
                  <strong class="price-now">₹899</strong>
                  <del class="price-old">₹1,499</del>
                  <span class="pc-off">40% OFF</span>
                </div>
                <p class="pc-save">You save ₹600</p>
                <div class="pc-btns">
                  <button type="button" class="pc-cart" data-id="SKU-CHG-33W"
                    data-name="Goolie 33W GaN Wall Adapter with Dual Port" data-toast-title="Added to Cart"
                    data-toast-text="Goolie 33W GaN Wall Adapter with Dual Port has been added to your cart."
                    data-toast-type="success">
                    Add to Cart
                  </button>
                  <a href="product-detail.html" class="pc-buy">Buy Now</a>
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
                    alt="Goolie 25W Super Fast Charger" loading="lazy" /></a>
              </div>
              <div class="pc-body">
                <div class="pc-meta">
                  <span class="pc-brand">Goolie</span>
                  <span class="pc-rate"><i class="fa-solid fa-star"></i>4.4
                    <small>(512)</small></span>
                </div>
                <h4 class="pc-name">
                  <a href="product-detail.html">Goolie 25W Super Fast Charger with Cable</a>
                </h4>
                <div class="pc-price">
                  <strong class="price-now">₹649</strong>
                  <del class="price-old">₹999</del>
                  <span class="pc-off">35% OFF</span>
                </div>
                <p class="pc-save">You save ₹350</p>
                <div class="pc-btns">
                  <button type="button" class="pc-cart" data-id="SKU-CHG-25W"
                    data-name="Goolie 25W Super Fast Charger with Cable" data-toast-title="Added to Cart"
                    data-toast-text="Goolie 25W Super Fast Charger with Cable has been added to your cart."
                    data-toast-type="success">
                    Add to Cart
                  </button>
                  <a href="product-detail.html" class="pc-buy">Buy Now</a>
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
                  <span class="pc-brand">Goolie</span>
                  <span class="pc-rate"><i class="fa-solid fa-star"></i>4.7
                    <small>(1,096)</small></span>
                </div>
                <h4 class="pc-name">
                  <a href="product-detail.html">Goolie 30W Type-C PD Wall Charger</a>
                </h4>
                <div class="pc-price">
                  <strong class="price-now">₹799</strong>
                  <del class="price-old">₹1,299</del>
                  <span class="pc-off">38% OFF</span>
                </div>
                <p class="pc-save">You save ₹500</p>
                <div class="pc-btns">
                  <button type="button" class="pc-cart" data-id="SKU-CHG-30W"
                    data-name="Goolie 30W Type-C PD Wall Charger" data-toast-title="Added to Cart"
                    data-toast-text="Goolie 30W Type-C PD Wall Charger has been added to your cart."
                    data-toast-type="success">
                    Add to Cart
                  </button>
                  <a href="product-detail.html" class="pc-buy">Buy Now</a>
                </div>
              </div>
            </article>

            <div class="pb-promo">
              <span class="pb-promo-ico"><i class="fa-solid fa-truck-fast"></i></span>
              <div class="pb-promo-text">
                <h3>Free Shipping on Orders Above ₹499</h3>
                <p>
                  Easy returns and secure payments on every charger you
                  order.
                </p>
              </div>
              <a href="all-product-listing.html" class="btn btn-black">Shop 20W+ Chargers</a>
            </div>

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
                <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat2.jpg') }}"
                    alt="Goolie 18W Quick Charge Adapter" loading="lazy" /></a>
              </div>
              <div class="pc-body">
                <div class="pc-meta">
                  <span class="pc-brand">Goolie</span>
                  <span class="pc-rate"><i class="fa-solid fa-star"></i>4.3
                    <small>(642)</small></span>
                </div>
                <h4 class="pc-name">
                  <a href="product-detail.html">Goolie 18W Quick Charge Adapter</a>
                </h4>
                <div class="pc-price">
                  <strong class="price-now">₹399</strong>
                  <del class="price-old">₹699</del>
                  <span class="pc-off">43% OFF</span>
                </div>
                <p class="pc-save">You save ₹300</p>
                <div class="pc-btns">
                  <button type="button" class="pc-cart" data-id="SKU-CHG-18W" data-name="Goolie 18W Quick Charge Adapter"
                    data-toast-title="Added to Cart"
                    data-toast-text="Goolie 18W Quick Charge Adapter has been added to your cart."
                    data-toast-type="success">
                    Add to Cart
                  </button>
                  <a href="product-detail.html" class="pc-buy">Buy Now</a>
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
                    alt="Goolie 45W Dual Port Fast Charger" loading="lazy" /></a>
              </div>
              <div class="pc-body">
                <div class="pc-meta">
                  <span class="pc-brand">Goolie</span>
                  <span class="pc-rate"><i class="fa-solid fa-star"></i>4.6
                    <small>(389)</small></span>
                </div>
                <h4 class="pc-name">
                  <a href="product-detail.html">Goolie 45W Dual Port Fast Charger</a>
                </h4>
                <div class="pc-price">
                  <strong class="price-now">₹1,199</strong>
                  <del class="price-old">₹1,999</del>
                  <span class="pc-off">40% OFF</span>
                </div>
                <p class="pc-save">You save ₹800</p>
                <div class="pc-btns">
                  <button type="button" class="pc-cart" data-id="SKU-CHG-45W"
                    data-name="Goolie 45W Dual Port Fast Charger" data-toast-title="Added to Cart"
                    data-toast-text="Goolie 45W Dual Port Fast Charger has been added to your cart."
                    data-toast-type="success">
                    Add to Cart
                  </button>
                  <a href="product-detail.html" class="pc-buy">Buy Now</a>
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
                <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat1.jpg') }}"
                    alt="Goolie 20W Charger and Braided Cable Kit" loading="lazy" /></a>
              </div>
              <div class="pc-body">
                <div class="pc-meta">
                  <span class="pc-brand">Goolie</span>
                  <span class="pc-rate"><i class="fa-solid fa-star"></i>4.5
                    <small>(905)</small></span>
                </div>
                <h4 class="pc-name">
                  <a href="product-detail.html">Goolie 20W Charger + Braided Cable Kit</a>
                </h4>
                <div class="pc-price">
                  <strong class="price-now">₹599</strong>
                  <del class="price-old">₹899</del>
                  <span class="pc-off">33% OFF</span>
                </div>
                <p class="pc-save">You save ₹300</p>
                <div class="pc-btns">
                  <button type="button" class="pc-cart" data-id="SKU-KIT-20W-CAB"
                    data-name="Goolie 20W Charger + Braided Cable Kit" data-toast-title="Added to Cart"
                    data-toast-text="Goolie 20W Charger + Braided Cable Kit has been added to your cart."
                    data-toast-type="success">
                    Add to Cart
                  </button>
                  <a href="product-detail.html" class="pc-buy">Buy Now</a>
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
                <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat2.jpg') }}"
                    alt="Goolie Compact Travel Adapter" loading="lazy" /></a>
              </div>
              <div class="pc-body">
                <div class="pc-meta">
                  <span class="pc-brand">Goolie</span>
                  <span class="pc-rate"><i class="fa-solid fa-star"></i>4.2
                    <small>(271)</small></span>
                </div>
                <h4 class="pc-name">
                  <a href="product-detail.html">Goolie Compact Travel Adapter, 2 Port</a>
                </h4>
                <div class="pc-price">
                  <strong class="price-now">₹449</strong>
                  <del class="price-old">₹799</del>
                  <span class="pc-off">44% OFF</span>
                </div>
                <p class="pc-save">You save ₹350</p>
                <div class="pc-btns">
                  <button type="button" class="pc-cart" data-id="SKU-ADP-TRAVEL-2P"
                    data-name="Goolie Compact Travel Adapter, 2 Port" data-toast-title="Added to Cart"
                    data-toast-text="Goolie Compact Travel Adapter, 2 Port has been added to your cart."
                    data-toast-type="success">
                    Add to Cart
                  </button>
                  <a href="product-detail.html" class="pc-buy">Buy Now</a>
                </div>
              </div>
            </article>
          </div>

          <div class="pb-more">
            <button type="button" class="btn btn-outline-black">
              Load More Products
            </button>
            <span class="pb-bar"><i></i></span>
            <p>Showing 8 of 48 products</p>
          </div>
        </div>

        <div class="tabs" data-tab="2"></div>
        <div class="tabs" data-tab="3"></div>
        <div class="tabs" data-tab="4"></div>
      </div>
    </div>
  </section>

  <section class="product-secC">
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
                  <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat4.jpg') }}"
                      alt="Goolie 30W Type-C PD Wall Charger" loading="lazy" /></a>
                </div>
                <div class="pc-body">
                  <div class="pc-meta">
                    <span class="pc-brand">Goolie</span>
                    <span class="pc-rate"><i class="fa-solid fa-star"></i>4.7
                      <small>(1,096)</small></span>
                  </div>
                  <h4 class="pc-name">
                    <a href="product-detail.html">Goolie 30W Type-C PD Wall Charger</a>
                  </h4>
                  <div class="pc-price">
                    <strong class="price-now">₹799</strong>
                    <del class="price-old">₹1,299</del>
                    <span class="pc-off">38% OFF</span>
                  </div>
                  <p class="pc-save">You save ₹500</p>
                  <div class="pc-btns">
                    <button type="button" class="pc-cart" data-id="SKU-CHG-30W"
                      data-name="Goolie 30W Type-C PD Wall Charger" data-toast-title="Added to Cart"
                      data-toast-text="Goolie 30W Type-C PD Wall Charger has been added to your cart."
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
                  <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat6.jpg') }}"
                      alt="Goolie 45W Dual Port Fast Charger" loading="lazy" /></a>
                </div>
                <div class="pc-body">
                  <div class="pc-meta">
                    <span class="pc-brand">Goolie</span>
                    <span class="pc-rate"><i class="fa-solid fa-star"></i>4.6
                      <small>(389)</small></span>
                  </div>
                  <h4 class="pc-name">
                    <a href="product-detail.html">Goolie 45W Dual Port Fast Charger</a>
                  </h4>
                  <div class="pc-price">
                    <strong class="price-now">₹1,199</strong>
                    <del class="price-old">₹1,999</del>
                    <span class="pc-off">40% OFF</span>
                  </div>
                  <p class="pc-save">You save ₹800</p>
                  <div class="pc-btns">
                    <button type="button" class="pc-cart" data-id="SKU-CHG-45W"
                      data-name="Goolie 45W Dual Port Fast Charger" data-toast-title="Added to Cart"
                      data-toast-text="Goolie 45W Dual Port Fast Charger has been added to your cart."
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
                  <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat2.jpg') }}"
                      alt="Goolie 33W GaN Wall Adapter" loading="lazy" /></a>
                </div>
                <div class="pc-body">
                  <div class="pc-meta">
                    <span class="pc-brand">Goolie</span>
                    <span class="pc-rate"><i class="fa-solid fa-star"></i>4.5
                      <small>(734)</small></span>
                  </div>
                  <h4 class="pc-name">
                    <a href="product-detail.html">Goolie 33W GaN Wall Adapter with Dual Port</a>
                  </h4>
                  <div class="pc-price">
                    <strong class="price-now">₹899</strong>
                    <del class="price-old">₹1,499</del>
                    <span class="pc-off">40% OFF</span>
                  </div>
                  <p class="pc-save">You save ₹600</p>
                  <div class="pc-btns">
                    <button type="button" class="pc-cart" data-id="SKU-CHG-33W"
                      data-name="Goolie 33W GaN Wall Adapter with Dual Port" data-toast-title="Added to Cart"
                      data-toast-text="Goolie 33W GaN Wall Adapter with Dual Port has been added to your cart."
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
                  <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat1.jpg') }}"
                      alt="Goolie 20W Charger and Braided Cable Kit" loading="lazy" /></a>
                </div>
                <div class="pc-body">
                  <div class="pc-meta">
                    <span class="pc-brand">Goolie</span>
                    <span class="pc-rate"><i class="fa-solid fa-star"></i>4.5
                      <small>(905)</small></span>
                  </div>
                  <h4 class="pc-name">
                    <a href="product-detail.html">Goolie 20W Charger + Braided Cable Kit</a>
                  </h4>
                  <div class="pc-price">
                    <strong class="price-now">₹599</strong>
                    <del class="price-old">₹899</del>
                    <span class="pc-off">33% OFF</span>
                  </div>
                  <p class="pc-save">You save ₹300</p>
                  <div class="pc-btns">
                    <button type="button" class="pc-cart" data-id="SKU-KIT-20W-CAB"
                      data-name="Goolie 20W Charger + Braided Cable Kit" data-toast-title="Added to Cart"
                      data-toast-text="Goolie 20W Charger + Braided Cable Kit has been added to your cart."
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

      <div class="sec-foot">
        <a href="all-product-listing.html" class="btn btn-outline-black">View All</a>
      </div>
    </div>
  </section>

  <section class="product-secD">
    <div class="container">
      <div class="pd-grid">
        <div class="pd-pic">
          <img src="{{ asset('assets/images/home/why.png') }}" alt="Choosing the right Goolie charger" loading="lazy" />
          <span class="pd-chip"><i class="fa-solid fa-bolt"></i>Buying Guide</span>
        </div>

        <div class="pd-right">
          <div class="heading">
            <span>Buying Guide</span>
            <h3>Pick the Right <span>Charger</span></h3>
            <p>
              Four quick checks to make sure your charger fits your phone
              and charges it the way it should.
            </p>
          </div>

          <ul class="pd-list">
            <li class="pd-item">
              <span class="pd-ico"><i class="fa-solid fa-plug"></i></span>
              <h4>Check the Port</h4>
              <p>
                Match the connector on your phone, like Type-C or Lightning.
              </p>
              <em>01</em>
            </li>
            <li class="pd-item">
              <span class="pd-ico"><i class="fa-solid fa-gauge-high"></i></span>
              <h4>Match the Wattage</h4>
              <p>
                Choose the same or higher wattage than your phone supports.
              </p>
              <em>02</em>
            </li>
            <li class="pd-item">
              <span class="pd-ico"><i class="fa-solid fa-shield-halved"></i></span>
              <h4>Look for Safety</h4>
              <p>
                Pick chargers with overheat and short-circuit protection.
              </p>
              <em>03</em>
            </li>
            <li class="pd-item">
              <span class="pd-ico"><i class="fa-solid fa-link"></i></span>
              <h4>Pair a Good Cable</h4>
              <p>
                A sturdy braided cable helps you get the full charging
                speed.
              </p>
              <em>04</em>
            </li>
          </ul>

          <ul class="pd-watts">
            <li>
              <strong>5 – 10W</strong><small>Earbuds &amp; gadgets</small>
            </li>
            <li><strong>18 – 25W</strong><small>Everyday phones</small></li>
            <li>
              <strong>30 – 45W</strong><small>Fast charging phones</small>
            </li>
            <li>
              <strong>45W+</strong><small>Tablets &amp; laptops</small>
            </li>
          </ul>

          <div class="pd-btns">
            <a href="javascript:void(0)" class="btn btn-black">Shop Fast Chargers</a>
            <a href="javascript:void(0)" data-model=".filter-pop" class="btn btn-outline-black">Find Your Device</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="product-secE">
    <div class="container">
      <div class="heading">
        <span>Curated for You</span>
        <h3>You May <span>Also Like</span></h3>
        <p>
          Discover more chargers and essentials that pair well with your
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
                      alt="Goolie 25W Super Fast Charger" loading="lazy" /></a>
                </div>
                <div class="pc-body">
                  <div class="pc-meta">
                    <span class="pc-brand">Goolie</span>
                    <span class="pc-rate"><i class="fa-solid fa-star"></i>4.4
                      <small>(512)</small></span>
                  </div>
                  <h4 class="pc-name">
                    <a href="product-detail.html">Goolie 25W Super Fast Charger with Cable</a>
                  </h4>
                  <div class="pc-price">
                    <strong class="price-now">₹649</strong>
                    <del class="price-old">₹999</del>
                    <span class="pc-off">35% OFF</span>
                  </div>
                  <p class="pc-save">You save ₹350</p>
                  <div class="pc-btns">
                    <button type="button" class="pc-cart" data-id="SKU-CHG-25W"
                      data-name="Goolie 25W Super Fast Charger with Cable" data-toast-title="Added to Cart"
                      data-toast-text="Goolie 25W Super Fast Charger with Cable has been added to your cart."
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
                  <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat2.jpg') }}"
                      alt="Goolie 18W Quick Charge Adapter" loading="lazy" /></a>
                </div>
                <div class="pc-body">
                  <div class="pc-meta">
                    <span class="pc-brand">Goolie</span>
                    <span class="pc-rate"><i class="fa-solid fa-star"></i>4.3
                      <small>(642)</small></span>
                  </div>
                  <h4 class="pc-name">
                    <a href="product-detail.html">Goolie 18W Quick Charge Adapter</a>
                  </h4>
                  <div class="pc-price">
                    <strong class="price-now">₹399</strong>
                    <del class="price-old">₹699</del>
                    <span class="pc-off">43% OFF</span>
                  </div>
                  <p class="pc-save">You save ₹300</p>
                  <div class="pc-btns">
                    <button type="button" class="pc-cart" data-id="SKU-CHG-18W"
                      data-name="Goolie 18W Quick Charge Adapter" data-toast-title="Added to Cart"
                      data-toast-text="Goolie 18W Quick Charge Adapter has been added to your cart."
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
                  <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat2.jpg') }}"
                      alt="Goolie Compact Travel Adapter" loading="lazy" /></a>
                </div>
                <div class="pc-body">
                  <div class="pc-meta">
                    <span class="pc-brand">Goolie</span>
                    <span class="pc-rate"><i class="fa-solid fa-star"></i>4.2
                      <small>(271)</small></span>
                  </div>
                  <h4 class="pc-name">
                    <a href="product-detail.html">Goolie Compact Travel Adapter, 2 Port</a>
                  </h4>
                  <div class="pc-price">
                    <strong class="price-now">₹449</strong>
                    <del class="price-old">₹799</del>
                    <span class="pc-off">44% OFF</span>
                  </div>
                  <p class="pc-save">You save ₹350</p>
                  <div class="pc-btns">
                    <button type="button" class="pc-cart" data-id="SKU-ADP-TRAVEL-2P"
                      data-name="Goolie Compact Travel Adapter, 2 Port" data-toast-title="Added to Cart"
                      data-toast-text="Goolie Compact Travel Adapter, 2 Port has been added to your cart."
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
                  <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat4.jpg') }}"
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
                  <a href="product-detail.html" class="pc-link"><img src="{{ asset('assets/images/home/cat2.jpg') }}"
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

@endpush