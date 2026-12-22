@extends('layouts.app')
@section('title', 'All categories listing | Mobile Accessories & Mobile Covers')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/sass/categories/categories.css') }}">
@endpush

@section('content')

    <section class="category-banner">
        <div class="container">
            <ul class="crumb">
                <li><a href="index.html">Home</a></li>
                <li><i class="fa-solid fa-chevron-right"></i></li>
                <li class="current">All Categories</li>
            </ul>

            <div class="banner-grid">
                <div class="banner-content">
                    <p class="eyebrow">Explore Goolie</p>

                    <h1>Find Everything <span>Your Phone Needs.</span></h1>

                    <p class="banner-text">
                        From everyday charging essentials to stylish mobile covers, explore
                        all our collections in one place and find exactly what you're looking
                        for.
                    </p>

                    <div class="banner-btns">
                        <a href="all-product-listing.html" class="btn btn-black">Shop Accessories</a>
                        <a href="category-listing.html" class="btn btn-outline-black">Explore Mobile Covers</a>
                    </div>

                    <ul class="banner-points">
                        <li>Free Shipping above ₹499</li>
                        <li>Secure Payments</li>
                        <li>Easy Returns</li>
                    </ul>
                </div>

                <div class="banner-visual">
                    <span class="banner-panel"></span>
                    <img src="{{ asset('assets/images/home/banner-hero.png') }}" alt="Goolie mobile accessories and covers" />
                    <span class="banner-tag"><i class="fa-solid fa-layer-group"></i>6 Collections</span>
                </div>
            </div>
        </div>
    </section>

    <section class="cat-secA">
        <div class="container">
            <div class="heading">
                <span>Shop by Category</span>
                <h3>Explore All <span>Categories</span></h3>
                <p>
                    Discover mobile accessories and stylish covers, organised to help you
                    find the right products with ease.
                </p>
            </div>

            <div class="ca-grid">
                <a href="category-listing.html" class="ca-card">
                    <span class="ca-pic">
                        <img src="{{ asset('assets/images/home/cat2.jpg') }}" alt="Earbuds & Earphones" loading="lazy" />
                        <i class="ca-go fa-solid fa-arrow-right"></i>
                    </span>
                    <span class="ca-body">
                        <h4>Earbuds &amp; Earphones</h4>
                        <p>Wireless audio and everyday listening.</p>
                        <span class="ca-link">Explore Category</span>
                    </span>
                </a>

                <a href="category-listing.html" class="ca-card">
                    <span class="ca-pic">
                        <img src="{{ asset('assets/images/home/cat1.jpg') }}" alt="Chargers & Adapters" loading="lazy" />
                        <i class="ca-go fa-solid fa-arrow-right"></i>
                    </span>
                    <span class="ca-body">
                        <h4>Chargers &amp; Adapters</h4>
                        <p>Charging solutions for your devices.</p>
                        <span class="ca-link">Explore Category</span>
                    </span>
                </a>

                <a href="category-listing.html" class="ca-card">
                    <span class="ca-pic">
                        <img src="{{ asset('assets/images/home/cat4.jpg') }}" alt="Charging Cables" loading="lazy" />
                        <i class="ca-go fa-solid fa-arrow-right"></i>
                    </span>
                    <span class="ca-body">
                        <h4>Charging Cables</h4>
                        <p>Everyday charging and connectivity.</p>
                        <span class="ca-link">Explore Category</span>
                    </span>
                </a>

                <a href="category-listing.html" class="ca-card">
                    <span class="ca-pic">
                        <img src="{{ asset('assets/images/home/cat6.jpg') }}" alt="Mobile Covers" loading="lazy" />
                        <i class="ca-go fa-solid fa-arrow-right"></i>
                    </span>
                    <span class="ca-body">
                        <h4>Mobile Covers</h4>
                        <p>Protection with a personal style.</p>
                        <span class="ca-link">Explore Category</span>
                    </span>
                </a>

                <a href="category-listing.html" class="ca-card">
                    <span class="ca-pic">
                        <img src="{{ asset('assets/images/home/cat3.jpg') }}" alt="Power Banks" loading="lazy" />
                        <i class="ca-go fa-solid fa-arrow-right"></i>
                    </span>
                    <span class="ca-body">
                        <h4>Power Banks</h4>
                        <p>Portable charging for everyday use.</p>
                        <span class="ca-link">Explore Category</span>
                    </span>
                </a>

                <a href="category-listing.html" class="ca-card">
                    <span class="ca-pic">
                        <img src="{{ asset('assets/images/home/cat2.jpg') }}" alt="Mobile Holders & Stands" loading="lazy" />
                        <i class="ca-go fa-solid fa-arrow-right"></i>
                    </span>
                    <span class="ca-body">
                        <h4>Mobile Holders &amp; Stands</h4>
                        <p>Convenient hands-free usage.</p>
                        <span class="ca-link">Explore Category</span>
                    </span>
                </a>

                <a href="category-listing.html" class="ca-card">
                    <span class="ca-pic">
                        <img src="{{ asset('assets/images/home/cat6.jpg') }}" alt="Screen Protectors" loading="lazy" />
                        <i class="ca-go fa-solid fa-arrow-right"></i>
                    </span>
                    <span class="ca-body">
                        <h4>Screen Protectors</h4>
                        <p>Clear, scratch-resistant screen care.</p>
                        <span class="ca-link">Explore Category</span>
                    </span>
                </a>

                <a href="category-listing.html" class="ca-card">
                    <span class="ca-pic">
                        <img src="{{ asset('assets/images/home/cat1.jpg') }}" alt="Car Accessories" loading="lazy" />
                        <i class="ca-go fa-solid fa-arrow-right"></i>
                    </span>
                    <span class="ca-body">
                        <h4>Car Accessories</h4>
                        <p>Chargers and mounts for the road.</p>
                        <span class="ca-link">Explore Category</span>
                    </span>
                </a>
            </div>

            <div class="ca-cta">
                <span class="ca-cta-arch"></span>
                <div class="ca-cta-text">
                    <h4>Not Sure Where to Start?</h4>
                    <p>Browse every product in one place, or find accessories made for your phone.</p>
                </div>
                <div class="ca-cta-btns">
                    <a href="all-product-listing.html" class="btn btn-black">Shop All Products</a>
                    <a href="javascript:void(0)" data-model=".filter-pop" class="btn btn-outline-black">Find Your Device</a>
                </div>
            </div>
        </div>
    </section>


    <section class="cat-secB">
        <div class="container">
            <div class="heading">
                <span>Perfect Fit</span>
                <h3>Find Accessories for <span>Your Device</span></h3>
                <p>Explore compatible accessories and covers for your smartphone.</p>
            </div>

            <div class="swiper-wrap">
                <div class="swiper commanSlider" data-mob="2.3" data-sm="3.3" data-lg="4.5" data-xl="6">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <a href="all-product-listing.html?brand=apple" class="cb-card">
                                <span class="cb-logo">
                                    <img src="{{ asset('assets/icon/mobile.svg') }}" alt="" />
                                    <strong>Apple</strong>
                                </span>
                                <span class="cb-foot">
                                    <span class="cb-link">View Models</span>
                                    <i class="cb-go fa-solid fa-arrow-right"></i>
                                </span>
                            </a>
                        </div>

                        <div class="swiper-slide">
                            <a href="all-product-listing.html?brand=samsung" class="cb-card">
                                <span class="cb-logo">
                                    <img src="{{ asset('assets/icon/mobile.svg') }}" alt="" />
                                    <strong>Samsung</strong>
                                </span>
                                <span class="cb-foot">
                                    <span class="cb-link">View Models</span>
                                    <i class="cb-go fa-solid fa-arrow-right"></i>
                                </span>
                            </a>
                        </div>

                        <div class="swiper-slide">
                            <a href="all-product-listing.html?brand=oneplus" class="cb-card">
                                <span class="cb-logo">
                                    <img src="{{ asset('assets/icon/mobile.svg') }}" alt="" />
                                    <strong>OnePlus</strong>
                                </span>
                                <span class="cb-foot">
                                    <span class="cb-link">View Models</span>
                                    <i class="cb-go fa-solid fa-arrow-right"></i>
                                </span>
                            </a>
                        </div>

                        <div class="swiper-slide">
                            <a href="all-product-listing.html?brand=xiaomi" class="cb-card">
                                <span class="cb-logo">
                                    <img src="{{ asset('assets/icon/mobile.svg') }}" alt="" />
                                    <strong>Xiaomi</strong>
                                </span>
                                <span class="cb-foot">
                                    <span class="cb-link">View Models</span>
                                    <i class="cb-go fa-solid fa-arrow-right"></i>
                                </span>
                            </a>
                        </div>

                        <div class="swiper-slide">
                            <a href="all-product-listing.html?brand=vivo" class="cb-card">
                                <span class="cb-logo">
                                    <img src="{{ asset('assets/icon/mobile.svg') }}" alt="" />
                                    <strong>Vivo</strong>
                                </span>
                                <span class="cb-foot">
                                    <span class="cb-link">View Models</span>
                                    <i class="cb-go fa-solid fa-arrow-right"></i>
                                </span>
                            </a>
                        </div>

                        <div class="swiper-slide">
                            <a href="all-product-listing.html?brand=oppo" class="cb-card">
                                <span class="cb-logo">
                                    <img src="{{ asset('assets/icon/mobile.svg') }}" alt="" />
                                    <strong>OPPO</strong>
                                </span>
                                <span class="cb-foot">
                                    <span class="cb-link">View Models</span>
                                    <i class="cb-go fa-solid fa-arrow-right"></i>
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

            <div class="cb-foot-btn">
                <a href="all-product-listing.html" class="btn btn-black">View All Devices</a>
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