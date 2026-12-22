@extends('layouts.app')
@section('title', 'Home | Orizaa in Style')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/sass/home/home.css') }}">
@endpush

@section('content')

        <section class="home-banner">
            <div class="swiper singleSlider">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="slide-img">
                            <img src="assets/images/home/banner.webp" alt="Lucknowi Chikankari unstitched suit editorial" />
                            <div class="img-tag">
                                <span class="tag-gem"></span>
                                <span class="tag-text">
                                    <b>Lucknowi Chikankari</b>
                                    <small>Delicate hand embroidery</small>
                                </span>
                            </div>
                        </div>

                        <div class="container">
                            <div class="hero-grid">
                                <div class="slide-content">
                                    <span class="hero-eyebrow">The Art of Lucknowi</span>
                                    <h1 class="hero-title">
                                        Elegance, Woven<br />in Every Detail
                                    </h1>
                                    <p class="hero-desc">
                                        Discover the timeless beauty of Lucknowi Chikankari, where
                                        delicate hand embroidery meets contemporary elegance, in
                                        unstitched suits made for you.
                                    </p>
                                    <div class="hero-btns">
                                        <a href="all-product-listing.html?category=lucknowi-chikankari"
                                            class="btn btn-primary">Explore Chikankari</a>
                                        <a href="about.html" class="btn btn-outline-white">Discover Our Craft</a>
                                    </div>
                                    <p class="hero-note">
                                        Unstitched suits · Intricate embroidery · Timeless style
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="slide-img">
                            <img src="assets/images/home/banner.jpg"
                                alt="Unstitched suits from Jaipur, Gujarat, Madhya Pradesh and Bengal" />
                            <div class="img-tag">
                                <span class="tag-gem"></span>
                                <span class="tag-text">
                                    <b>Suits Collection</b>
                                    <small>Handcrafted across India</small>
                                </span>
                            </div>
                        </div>

                        <div class="container">
                            <div class="hero-grid">
                                <div class="slide-content">
                                    <span class="hero-eyebrow">Shop by Style</span>
                                    <h1 class="hero-title">Every Style,<br />One Collection</h1>
                                    <p class="hero-desc">
                                        From Lucknow and Jaipur to Gujarat, Madhya Pradesh and
                                        Bengal, find handcrafted prints and embroidery in
                                        unstitched sets, made for every occasion.
                                    </p>
                                    <div class="hero-btns">
                                        <a href="all-product-listing.html?category=all-suits-collection"
                                            class="btn btn-primary">Shop All Suits</a>
                                        <a href="category-listing.html" class="btn btn-outline-white">Shop by
                                            Collection</a>
                                    </div>
                                    <p class="hero-note">
                                        Hand block prints · Regional textiles · Designer picks
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="slider-ui">
                    <div class="swiper-pagination"></div>
                </div>
            </div>
        </section>

        <section class="home-secA texture">
            <div class="container">
                <div class="heading">
                    <span>SHOP BY STYLE</span>
                    <h3>Find Your <span>Signature Style</span></h3>
                    <p>
                        Authentic unstitched suits from Lucknow, Jaipur, Gujarat, Madhya
                        Pradesh and Bengal. Handcrafted Chikankari, hand block prints and
                        regional textiles, made for every moment and tailored your way.
                    </p>
                </div>

                <div class="swiper-wrap">
                    <div class="swiper fourSlider" data-mob="1.5" data-sm="2.5" data-lg="3.3" data-xl="4">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <a href="all-product-listing.html?category=lucknowi-chikankari" class="cat_card">
                                    <figure>
                                        <picture><img src="assets/images/new/cat1.png"
                                                alt="Lucknowi Chikankari Unstitched Suits" loading="lazy" /></picture>
                                    </figure>
                                    <div>
                                        <div>
                                            <h2>Lucknowi Chikankari</h2>
                                            <p>Timeless hand embroidery from Lucknow</p>
                                        </div>
                                        <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M3 12h18M15 6l6 6-6 6" />
                                            </svg></span>
                                    </div>
                                </a>
                            </div>

                            <div class="swiper-slide">
                                <a href="all-product-listing.html?category=jaipur-suits-collection" class="cat_card">
                                    <figure>
                                        <picture><img src="assets/images/new/cat2.png"
                                                alt="Jaipur Suits Collection Hand Block Print Unstitched Suits"
                                                loading="lazy" /></picture>
                                    </figure>
                                    <div>
                                        <div>
                                            <h2>Jaipur Suits Collection</h2>
                                            <p>Hand block prints, classic Jaipuri charm</p>
                                        </div>
                                        <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M3 12h18M15 6l6 6-6 6" />
                                            </svg></span>
                                    </div>
                                </a>
                            </div>

                            <div class="swiper-slide">
                                <a href="all-product-listing.html?category=gujrati-prints-suits" class="cat_card">
                                    <figure>
                                        <picture><img src="assets/images/new/cat3.png"
                                                alt="Gujrati Prints Suits Unstitched Suits" loading="lazy" /></picture>
                                    </figure>
                                    <div>
                                        <div>
                                            <h2>Gujrati Prints Suits</h2>
                                            <p>Traditional Gujarati prints, rich and vibrant</p>
                                        </div>
                                        <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M3 12h18M15 6l6 6-6 6" />
                                            </svg></span>
                                    </div>
                                </a>
                            </div>

                            <div class="swiper-slide">
                                <a href="all-product-listing.html?category=madhya-pradesh-suits" class="cat_card">
                                    <figure>
                                        <picture><img src="assets/images/new/cat4.png"
                                                alt="Madhya Pradesh Suits Unstitched Suits" loading="lazy" /></picture>
                                    </figure>
                                    <div>
                                        <div>
                                            <h2>Madhya Pradesh Suits</h2>
                                            <p>Regional prints, exclusive and designer picks</p>
                                        </div>
                                        <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M3 12h18M15 6l6 6-6 6" />
                                            </svg></span>
                                    </div>
                                </a>
                            </div>

                            <div class="swiper-slide">
                                <a href="all-product-listing.html?category=bangali-suits-collection" class="cat_card">
                                    <figure>
                                        <picture><img src="assets/images/new/cat5.png"
                                                alt="Bangali Suits Collection Bengali Textile Unstitched Suits"
                                                loading="lazy" /></picture>
                                    </figure>
                                    <div>
                                        <div>
                                            <h2>Bangali Suits Collection</h2>
                                            <p>Traditional Bengali textiles, graceful designs</p>
                                        </div>
                                        <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M3 12h18M15 6l6 6-6 6" />
                                            </svg></span>
                                    </div>
                                </a>
                            </div>

                            <div class="swiper-slide">
                                <a href="all-product-listing.html?category=all-suits-collection" class="cat_card">
                                    <figure>
                                        <picture><img src="assets/images/new/cat6.png"
                                                alt="All Suits Collection Unstitched Suit Sets" loading="lazy" />
                                        </picture>
                                    </figure>
                                    <div>
                                        <div>
                                            <h2>All Suits Collection</h2>
                                            <p>Every unstitched suit, 2-piece and 3-piece sets</p>
                                        </div>
                                        <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M3 12h18M15 6l6 6-6 6" />
                                            </svg></span>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="swiper-group">
                        <button type="button" class="btn-prev" aria-label="Previous">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M15 5l-7 7 7 7" />
                            </svg>
                        </button>
                        <button type="button" class="btn-next" aria-label="Next">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <section class="home-secB">
            <div class="container">
                <div class="craft-grid">
                    <div class="craft-side">
                        <div class="heading">
                            <span>CRAFTED ACROSS INDIA</span>
                            <h3>
                                The Art Behind <br />
                                <span>Every Regional Suit</span>
                            </h3>
                            <p>
                                Orizaa brings together India's finest textile traditions in
                                one place. From Lucknowi Chikankari and Jaipur hand block
                                prints to Gujarati, Madhya Pradesh and Bengali collections,
                                choose your unstitched set and have it tailored exactly the
                                way you love.
                            </p>
                        </div>

                        <ul>
                            <li>Lucknowi Chikankari &amp; Jaipur Hand Block Prints</li>
                            <li>Gujarati, Madhya Pradesh &amp; Bengali Collections</li>
                            <li>2-Piece, 3-Piece &amp; Dupatta Sets, Tailored Your Way</li>
                        </ul>

                        <div class="btn-group">
                            <a href="about.html" class="btn btn-outline-black">Our Craft Story</a>
                            <a href="shop.html" class="btn btn-primary">SHOP ALL SUITS</a>
                        </div>
                    </div>

                    <figure class="craft-main">
                        <picture><img src="assets/images/new/model1.png"
                                alt="Traditional Indian regional print unstitched suit fabric" loading="lazy" />
                        </picture>
                        <div class="craft-sub">
                            <picture><img src="assets/images/new/model1-c.png"
                                    alt="Close-up of handcrafted embroidery and block print detail" loading="lazy" />
                            </picture>
                        </div>
                    </figure>
                </div>
            </div>
        </section>

        <section class="home-secC texture">
            <div class="container">
                <div class="heading">
                    <span>Bestselling Unstitched Suits</span>
                    <h3>Regional Favourites Our<span> Customers Love</span></h3>
                    <p>
                        From Chikankari and Jaipur hand block prints to Pashmina classics,
                        Bengali Kaantha work, Banarsi Bandhini and Chinon silk, these are
                        the unstitched suits our customers pick most.
                    </p>
                </div>

                <div class="swiper-wrap">
                    <div class="swiper fourSlider" data-mob="2" data-sm="2" data-lg="3" data-xl="4">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="prod_cart">
                                    <div class="prod-img">
                                        <a href="product-detail.html" class="prod-link">
                                            <img src="assets/images/new/best-img1_22_11zon.png"
                                                alt="White-on-White Chikankari 3-Piece Unstitched Suit - White"
                                                loading="lazy" />
                                            <img src="assets/images/new/best-img-1h_21_11zon.png" alt="" loading="lazy" />
                                        </a>
                                        <span class="prod-badge">Bestseller</span>
                                        <div class="prod-actions">
                                            <button type="button" class="act-btn wish-btn" aria-label="Wishlist">
                                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                    stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path
                                                        d="M12 20.5s-8-4.9-8-11A4.6 4.6 0 0112 6.8a4.6 4.6 0 018 2.7c0 6.1-8 11-8 11z" />
                                                </svg>
                                            </button>
                                            <button type="button" class="act-btn" data-model=".product-view-pop">
                                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                    stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" />
                                                    <circle cx="12" cy="12" r="3" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="prod-info">
                                        <div class="prod-meta">
                                            <span class="prod-cat">White-on-White Collection</span>
                                            <span class="prod-rate">★ 4.8</span>
                                        </div>
                                        <h5 class="prod-name">
                                            <a href="product-detail.html">White-on-White Chikankari 3-Piece Unstitched
                                                Suit -
                                                White</a>
                                        </h5>
                                        <div class="prod-price">
                                            <span class="price-now">₹6,499</span>
                                            <span class="price-old">₹7,999</span>
                                            <span class="price-off">19% OFF</span>
                                        </div>
                                        <p class="prod-save">You save ₹1,500</p>
                                        <div class="prod-btns">
                                            <button type="button" data-id="SKU-C1"
                                                data-name="White-on-White Chikankari 3-Piece Unstitched Suit - White"
                                                data-toast-title="Added to Cart"
                                                data-toast-text="White-on-White Chikankari 3-Piece Unstitched Suit - White has been added to your cart."
                                                data-toast-type="success" class="btn btn-outline-black prod-cta">
                                                Add to Cart
                                            </button>
                                            <a href="product-detail.html" class="btn btn-primary prod-cta">Buy Now</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="prod_cart">
                                    <div class="prod-img">
                                        <a href="product-detail.html" class="prod-link">
                                            <img src="assets/images/new/jaipuri1.png"
                                                alt="Traditional Jaipur Hand Block Print Unstitched Suit - Pink"
                                                loading="lazy" />
                                            <img src="assets/images/new/jaipuri1-h.png" alt="" loading="lazy" />
                                        </a>
                                        <span class="prod-badge">Bestseller</span>
                                        <div class="prod-actions">
                                            <button type="button" class="act-btn wish-btn" aria-label="Wishlist">
                                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                    stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path
                                                        d="M12 20.5s-8-4.9-8-11A4.6 4.6 0 0112 6.8a4.6 4.6 0 018 2.7c0 6.1-8 11-8 11z" />
                                                </svg>
                                            </button>
                                            <button type="button" class="act-btn" data-model=".product-view-pop">
                                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                    stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" />
                                                    <circle cx="12" cy="12" r="3" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="prod-info">
                                        <div class="prod-meta">
                                            <span class="prod-cat">Traditional Jaipur Hand Block Prints</span>
                                            <span class="prod-rate">★ 4.7</span>
                                        </div>
                                        <h5 class="prod-name">
                                            <a href="product-detail.html">Traditional Jaipur Hand Block Print Unstitched
                                                Suit -
                                                Pink</a>
                                        </h5>
                                        <div class="prod-price">
                                            <span class="price-now">₹4,499</span>
                                            <span class="price-old">₹5,999</span>
                                            <span class="price-off">25% OFF</span>
                                        </div>
                                        <p class="prod-save">You save ₹1,500</p>
                                        <div class="prod-btns">
                                            <button type="button" data-id="SKU-C2"
                                                data-name="Traditional Jaipur Hand Block Print Unstitched Suit - Pink"
                                                data-toast-title="Added to Cart"
                                                data-toast-text="Traditional Jaipur Hand Block Print Unstitched Suit - Pink has been added to your cart."
                                                data-toast-type="success" class="btn btn-outline-black prod-cta">
                                                Add to Cart
                                            </button>
                                            <a href="product-detail.html" class="btn btn-primary prod-cta">Buy Now</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="prod_cart">
                                    <div class="prod-img">
                                        <a href="product-detail.html" class="prod-link">
                                            <img src="assets/images/new/timeless1.png"
                                                alt="Kaani Woollen Pashmina Suit - Magenta Pink" loading="lazy" />
                                            <img src="assets/images/new/timeless1-h.png" alt="" loading="lazy" />
                                        </a>
                                        <span class="prod-badge">Bestseller</span>
                                        <div class="prod-actions">
                                            <button type="button" class="act-btn wish-btn" aria-label="Wishlist">
                                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                    stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path
                                                        d="M12 20.5s-8-4.9-8-11A4.6 4.6 0 0112 6.8a4.6 4.6 0 018 2.7c0 6.1-8 11-8 11z" />
                                                </svg>
                                            </button>
                                            <button type="button" class="act-btn" data-model=".product-view-pop">
                                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                    stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" />
                                                    <circle cx="12" cy="12" r="3" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="prod-info">
                                        <div class="prod-meta">
                                            <span class="prod-cat">Timeless Classics</span>
                                            <span class="prod-rate">★ 4.9</span>
                                        </div>
                                        <h5 class="prod-name">
                                            <a href="product-detail.html">Kaani Woollen Pashmina Suit - Magenta Pink</a>
                                        </h5>
                                        <div class="prod-price">
                                            <span class="price-now">₹3,146</span>
                                            <span class="price-old">₹3,495</span>
                                            <span class="price-off">10% OFF</span>
                                        </div>
                                        <p class="prod-save">You save ₹349</p>
                                        <div class="prod-btns">
                                            <button type="button" data-id="DVC001"
                                                data-name="Kaani Woollen Pashmina Suit - Magenta Pink"
                                                data-toast-title="Added to Cart"
                                                data-toast-text="Kaani Woollen Pashmina Suit - Magenta Pink has been added to your cart."
                                                data-toast-type="success" class="btn btn-outline-black prod-cta">
                                                Add to Cart
                                            </button>
                                            <a href="product-detail.html" class="btn btn-primary prod-cta">Buy Now</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="prod_cart">
                                    <div class="prod-img">
                                        <a href="product-detail.html" class="prod-link">
                                            <img src="assets/images/new/trad1.png"
                                                alt="Kaantha Work Russian Silk Suit - Pink" loading="lazy" />
                                            <img src="assets/images/new/trad1-h.png" alt="" loading="lazy" />
                                        </a>
                                        <span class="prod-badge">Bestseller</span>
                                        <div class="prod-actions">
                                            <button type="button" class="act-btn wish-btn" aria-label="Wishlist">
                                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                    stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path
                                                        d="M12 20.5s-8-4.9-8-11A4.6 4.6 0 0112 6.8a4.6 4.6 0 018 2.7c0 6.1-8 11-8 11z" />
                                                </svg>
                                            </button>
                                            <button type="button" class="act-btn" data-model=".product-view-pop">
                                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                    stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" />
                                                    <circle cx="12" cy="12" r="3" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="prod-info">
                                        <div class="prod-meta">
                                            <span class="prod-cat">Traditional Bengali Textiles</span>
                                            <span class="prod-rate">★ 4.8</span>
                                        </div>
                                        <h5 class="prod-name">
                                            <a href="product-detail.html">Kaantha Work Russian Silk Suit - Pink</a>
                                        </h5>
                                        <div class="prod-price">
                                            <span class="price-now">₹3,799</span>
                                            <span class="price-old">₹4,999</span>
                                            <span class="price-off">24% OFF</span>
                                        </div>
                                        <p class="prod-save">You save ₹1,200</p>
                                        <div class="prod-btns">
                                            <button type="button" data-id="DVC007"
                                                data-name="Kaantha Work Russian Silk Suit - Pink"
                                                data-toast-title="Added to Cart"
                                                data-toast-text="Kaantha Work Russian Silk Suit - Pink has been added to your cart."
                                                data-toast-type="success" class="btn btn-outline-black prod-cta">
                                                Add to Cart
                                            </button>
                                            <a href="product-detail.html" class="btn btn-primary prod-cta">Buy Now</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="prod_cart">
                                    <div class="prod-img">
                                        <a href="product-detail.html" class="prod-link">
                                            <img src="assets/images/new/all-type1.png"
                                                alt="All-over Knot Work Chinon Silk Suit - Lovely Lavender"
                                                loading="lazy" />
                                            <img src="assets/images/new/all-type1-h.png" alt="" loading="lazy" />
                                        </a>
                                        <span class="prod-badge">Bestseller</span>
                                        <div class="prod-actions">
                                            <button type="button" class="act-btn wish-btn" aria-label="Wishlist">
                                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                    stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path
                                                        d="M12 20.5s-8-4.9-8-11A4.6 4.6 0 0112 6.8a4.6 4.6 0 018 2.7c0 6.1-8 11-8 11z" />
                                                </svg>
                                            </button>
                                            <button type="button" class="act-btn" data-model=".product-view-pop">
                                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                    stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" />
                                                    <circle cx="12" cy="12" r="3" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="prod-info">
                                        <div class="prod-meta">
                                            <span class="prod-cat">All Unstitched Suits</span>
                                            <span class="prod-rate">★ 4.6</span>
                                        </div>
                                        <h5 class="prod-name">
                                            <a href="product-detail.html">All-over Knot Work Chinon Silk Suit - Lovely
                                                Lavender</a>
                                        </h5>
                                        <div class="prod-price">
                                            <span class="price-now">₹2,895</span>
                                        </div>
                                        <div class="prod-btns">
                                            <button type="button" data-id="DVC030"
                                                data-name="All-over Knot Work Chinon Silk Suit - Lovely Lavender"
                                                data-toast-title="Added to Cart"
                                                data-toast-text="All-over Knot Work Chinon Silk Suit - Lovely Lavender has been added to your cart."
                                                data-toast-type="success" class="btn btn-outline-black prod-cta">
                                                Add to Cart
                                            </button>
                                            <a href="product-detail.html" class="btn btn-primary prod-cta">Buy Now</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="prod_cart">
                                    <div class="prod-img">
                                        <a href="product-detail.html" class="prod-link">
                                            <img src="assets/images/new/best-img6_12_11zon.png"
                                                alt="Bandhini on Banarsi Modal Silk 3-Piece Suit - Maroon" loading="lazy" />
                                            <img src="assets/images/new/best-img-6h_11_11zon.png" alt="" loading="lazy" />
                                        </a>
                                        <span class="prod-badge">Bestseller</span>
                                        <div class="prod-actions">
                                            <button type="button" class="act-btn wish-btn" aria-label="Wishlist">
                                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                    stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path
                                                        d="M12 20.5s-8-4.9-8-11A4.6 4.6 0 0112 6.8a4.6 4.6 0 018 2.7c0 6.1-8 11-8 11z" />
                                                </svg>
                                            </button>
                                            <button type="button" class="act-btn" data-model=".product-view-pop">
                                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                    stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" />
                                                    <circle cx="12" cy="12" r="3" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="prod-info">
                                        <div class="prod-meta">
                                            <span class="prod-cat">3-Piece Suit Sets</span>
                                            <span class="prod-rate">★ 4.7</span>
                                        </div>
                                        <h5 class="prod-name">
                                            <a href="product-detail.html">Bandhini on Banarsi Modal Silk 3-Piece Suit -
                                                Maroon</a>
                                        </h5>
                                        <div class="prod-price">
                                            <span class="price-now">₹6,595</span>
                                        </div>
                                        <div class="prod-btns">
                                            <button type="button" data-id="DVC049"
                                                data-name="Bandhini on Banarsi Modal Silk 3-Piece Suit - Maroon"
                                                data-toast-title="Added to Cart"
                                                data-toast-text="Bandhini on Banarsi Modal Silk 3-Piece Suit - Maroon has been added to your cart."
                                                data-toast-type="success" class="btn btn-outline-black prod-cta">
                                                Add to Cart
                                            </button>
                                            <a href="product-detail.html" class="btn btn-primary prod-cta">Buy Now</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="swiper-group">
                        <button type="button" class="TestimonialSlider-prev btn-prev" aria-label="Previous">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1024">
                                <path fill="#ffff"
                                    d="M609.408 149.376L277.76 489.6a32 32 0 0 0 0 44.672l331.648 340.352a29.12 29.12 0 0 0 41.728 0a30.59 30.59 0 0 0 0-42.752L339.264 511.936l311.872-319.872a30.59 30.59 0 0 0 0-42.688a29.12 29.12 0 0 0-41.728 0">
                                </path>
                            </svg>
                        </button>
                        <button type="button" class="TestimonialSlider-next btn-next" aria-label="Next">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1024">
                                <path fill="#ffff"
                                    d="M609.408 149.376L277.76 489.6a32 32 0 0 0 0 44.672l331.648 340.352a29.12 29.12 0 0 0 41.728 0a30.59 30.59 0 0 0 0-42.752L339.264 511.936l311.872-319.872a30.59 30.59 0 0 0 0-42.688a29.12 29.12 0 0 0-41.728 0">
                                </path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <section class="home-secD">
            <div class="container">
                <div class="offer-grid">
                    <div class="offer-visual">
                        <figure class="offer-img">
                            <img src="assets/images/new/offer.png" alt="Orizaa welcome offer on unstitched suits"
                                loading="lazy" />
                        </figure>

                        <div class="offer-stamp">
                            <small>Welcome</small>
                            <b>Gift for<br />You</b>
                        </div>
                    </div>

                    <div class="offer-body">
                        <span class="offer-eyebrow">A Little Privilege from Orizaa</span>
                        <h3 class="offer-title">Your First <em>Orizaa Suit</em></h3>

                        <div class="offer-big">
                            <div class="offer-num">20<sup>%</sup></div>
                            <div class="offer-off">
                                <small>Up to</small>
                                <b>Off</b>
                                <span>on your first order</span>
                            </div>
                        </div>

                        <p class="offer-desc">
                            Start with 10% off your first order, or unlock 20% off when you
                            shop above ₹10,000. Choose from Chikankari, Jaipur, Gujarati,
                            Madhya Pradesh and Bengali unstitched suits.
                        </p>

                        <div class="offer-coupons">
                            <div class="offer-coupon">
                                <span class="coupon-save"><small>Save</small><b>10%</b></span>
                                <div class="coupon-info">
                                    <small>On your first order</small>
                                    <strong class="coupon-code">ORIAZA10</strong>
                                </div>
                                <button type="button" class="coupon-copy" data-copy="ORIAZA10"
                                    aria-label="Copy coupon code">
                                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor"
                                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="9" y="9" width="11" height="11" rx="2" />
                                        <path d="M5 15V6a2 2 0 012-2h9" />
                                    </svg>
                                    <span>Copy</span>
                                </button>
                            </div>

                            <div class="offer-coupon">
                                <span class="coupon-save"><small>Save</small><b>20%</b></span>
                                <div class="coupon-info">
                                    <small>On orders above ₹10,000</small>
                                    <strong class="coupon-code">ORIAZA20</strong>
                                </div>
                                <button type="button" class="coupon-copy" data-copy="ORIAZA20"
                                    aria-label="Copy coupon code">
                                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor"
                                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="9" y="9" width="11" height="11" rx="2" />
                                        <path d="M5 15V6a2 2 0 012-2h9" />
                                    </svg>
                                    <span>Copy</span>
                                </button>
                            </div>
                        </div>

                        <div class="offer-btns">
                            <a href="all-product-listing.html" class="btn btn-primary">Shop All Suits</a>
                            <a href="category-listing.html" class="btn btn-outline-black">Shop by Collection</a>
                        </div>

                        <ul class="offer-perks">
                            <li>Handcrafted regional weaves</li>
                            <li>Free shipping across India</li>
                            <li>Unstitched, tailored your way</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <section class="home-secE texture">
            <div class="container">
                <div class="heading">
                    <span>Shop by Occasion</span>
                    <h3>Dressed for Every <span>Occasion</span></h3>
                    <p>
                        From casual and office wear to weddings, Eid and Diwali, find
                        unstitched suits for every occasion, tailored exactly your way.
                    </p>
                </div>

                <div class="occ-grid">
                    <a href="all-product-listing.html?occasion=wedding-collection" class="occ-card occ-feature is-active">
                        <img src="assets/images/new/Occasion1.png" alt="Wedding Collection Unstitched Suits"
                            loading="lazy" />
                        <span class="occ-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 3h12l3 5-9 13L3 8z" />
                                <path d="M3 8h18M9 3l3 5 3-5M12 8v13" />
                            </svg>
                        </span>
                        <span class="occ-vertical" aria-hidden="true">Wedding Collection</span>
                        <div class="occ-content">
                            <small>Weddings, Haldi &amp; Mehendi</small>
                            <div class="occ-row">
                                <h4>Wedding Collection</h4>
                                <svg class="occ-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 12h18M15 6l6 6-6 6" />
                                </svg>
                            </div>
                            <p>
                                Banarsi silk, Chanderi and hand-embroidered unstitched suits
                                for the big day and every function around it.
                            </p>
                        </div>
                    </a>

                    <a href="all-product-listing.html?occasion=eid-special" class="occ-card occ-festive">
                        <img src="assets/images/new/Occasion2.png" alt="Eid and Diwali Unstitched Suits" loading="lazy" />
                        <span class="occ-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8z" />
                                <path d="M19 15l.8 2.2L22 18l-2.2.8L19 21l-.8-2.2L16 18l2.2-.8z" />
                            </svg>
                        </span>
                        <span class="occ-vertical" aria-hidden="true">Eid &amp; Diwali</span>
                        <div class="occ-content">
                            <small>Eid Special &amp; Diwali Collection</small>
                            <div class="occ-row">
                                <h4>Eid &amp; Diwali</h4>
                                <svg class="occ-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 12h18M15 6l6 6-6 6" />
                                </svg>
                            </div>
                            <p>
                                Rich Banarsi weaves and embroidered silks in festive colours
                                to light up every gathering.
                            </p>
                        </div>
                    </a>

                    <a href="all-product-listing.html?occasion=party-wear" class="occ-card occ-party">
                        <img src="assets/images/new/Occasion3.png" alt="Party Wear Unstitched Suits" loading="lazy" />
                        <span class="occ-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M7 3h10l-1 7a4 4 0 01-8 0z" />
                                <path d="M12 14v7M8 21h8" />
                            </svg>
                        </span>
                        <span class="occ-vertical" aria-hidden="true">Party Wear</span>
                        <div class="occ-content">
                            <small>Evenings Out</small>
                            <div class="occ-row">
                                <h4>Party Wear</h4>
                                <svg class="occ-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 12h18M15 6l6 6-6 6" />
                                </svg>
                            </div>
                            <p>
                                Designer Kaantha and Chanderi silk suits with sequin
                                detailing, for evenings that call for a little drama.
                            </p>
                        </div>
                    </a>

                    <a href="all-product-listing.html?occasion=casual-everyday" class="occ-card occ-everyday">
                        <img src="assets/images/new/Occasion4.png" alt="Casual and Everyday Unstitched Suits"
                            loading="lazy" />
                        <span class="occ-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="4" />
                                <path
                                    d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4" />
                            </svg>
                        </span>
                        <span class="occ-vertical" aria-hidden="true">Casual / Everyday</span>
                        <div class="occ-content">
                            <small>Office / Formal Wear &amp; Everyday</small>
                            <div class="occ-row">
                                <h4>Casual / Everyday</h4>
                                <svg class="occ-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 12h18M15 6l6 6-6 6" />
                                </svg>
                            </div>
                            <p>
                                Light, easy-to-wear unstitched suits you can tailor for the
                                office, brunch or any day in between.
                            </p>
                        </div>
                    </a>
                </div>
            </div>
        </section>

        <section class="home-secF">
            <video class="lk-bg" autoplay muted loop playsinline preload="metadata" poster="assets/video/poster/banner.png">
                <source src="assets/video/banner.mp4" type="video/mp4" />
            </video>

            <div class="container">
                <div class="lk-panel">
                    <div class="lk-wrap">
                        <div class="lk-content">
                            <span class="lk-eyebrow">Crafted Across India</span>
                            <h3 class="lk-title">
                                A Little <em>India</em> in Every Unstitched Suit
                            </h3>
                            <p class="lk-desc">
                                Orizaa brings India's textile traditions together in one
                                place. From Lucknowi Chikankari and Jaipur hand block prints
                                to Gujarati, Madhya Pradesh and Bengali collections, every
                                suit set is chosen for its craft and tailored your way.
                            </p>

                            <div class="lk-btns">
                                <a href="about.html" class="btn btn-white">Discover the Orizaa Story</a>
                                <a href="all-product-listing.html" class="btn btn-outline-white">Explore All Suits</a>
                            </div>
                        </div>

                        <div class="lk-visual">
                            <figure class="lk-photo">
                                <div class="lk-photo-in">
                                    <img src="assets/images/new/lk.png" alt="Orizaa regional unstitched suit"
                                        loading="lazy" />
                                </div>
                                <figcaption class="lk-cap">The Orizaa Edit</figcaption>
                            </figure>
                        </div>
                    </div>

                    <ul class="lk-points">
                        <li>
                            <span class="lk-no">01</span>
                            <div>
                                <h5>Hand-Embroidered Artistry</h5>
                                <p>
                                    Kaantha, knot and jaal embroidery worked by hand on
                                    Chanderi, Chinon and Russian silk.
                                </p>
                            </div>
                        </li>
                        <li>
                            <span class="lk-no">02</span>
                            <div>
                                <h5>Six Regional Collections</h5>
                                <p>
                                    Lucknowi Chikankari, Jaipur, Gujarati, Madhya Pradesh and
                                    Bengali suits, plus 2-piece, 3-piece and dupatta sets.
                                </p>
                            </div>
                        </li>
                        <li>
                            <span class="lk-no">03</span>
                            <div>
                                <h5>Banarsi Weaves &amp; Block Prints</h5>
                                <p>
                                    Banarsi silk, Bandhini and hand block prints that bring
                                    festive detail to every suit set.
                                </p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="home-secG">
            <div class="container">
                <div class="heading">
                    <span>Special Offers &amp; Stock Clearance</span>
                    <h3>Handcrafted Suits, <span>Special Prices</span></h3>
                    <p>
                        Pashmina, Chanderi, Banarsi and Chinon unstitched suits from our
                        Timeless Classics, Bengali and All Suits collections, at special
                        prices through our Stock Clearance and Festive Season Sale.
                    </p>
                </div>

                <div class="swiper-wrap">
                    <div class="swiper fourSlider" data-mob="2" data-sm="2" data-lg="3" data-xl="4">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="prod_cart">
                                    <div class="prod-img">
                                        <a href="product-detail.html" class="prod-link">
                                            <img src="assets/images/new/all-type1.png"
                                                alt="All-Over Knot Work Chinon Silk Suit - Dark Peach" loading="lazy" />
                                            <img src="assets/images/new/all-type1-h.png" alt="" loading="lazy" />
                                        </a>
                                        <span class="prod-badge">20% OFF</span>
                                        <div class="prod-actions">
                                            <button type="button" class="act-btn wish-btn" aria-label="Wishlist">
                                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                    stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path
                                                        d="M12 20.5s-8-4.9-8-11A4.6 4.6 0 0112 6.8a4.6 4.6 0 018 2.7c0 6.1-8 11-8 11z" />
                                                </svg>
                                            </button>
                                            <button type="button" class="act-btn" data-model=".product-view-pop">
                                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                    stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" />
                                                    <circle cx="12" cy="12" r="3" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="prod-info">
                                        <div class="prod-meta">
                                            <span class="prod-cat">3-Piece Suit Sets</span>
                                            <span class="prod-rate">★ 4.6</span>
                                        </div>
                                        <h5 class="prod-name">
                                            <a href="product-detail.html">All-Over Knot Work Chinon Silk Suit - Dark
                                                Peach</a>
                                        </h5>
                                        <div class="prod-price">
                                            <span class="price-now">₹2,895</span>
                                            <span class="price-old">₹3,619</span>
                                        </div>
                                        <p class="prod-save">You save ₹724</p>
                                        <div class="prod-btns">
                                            <button type="button" data-id="DVC036"
                                                data-name="All-Over Knot Work Chinon Silk Suit - Dark Peach"
                                                data-toast-title="Added to Cart"
                                                data-toast-text="All-Over Knot Work Chinon Silk Suit - Dark Peach has been added to your cart."
                                                data-toast-type="success" class="btn btn-outline-black prod-cta">
                                                Add to Cart
                                            </button>
                                            <a href="product-detail.html" class="btn btn-primary prod-cta">Buy Now</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="prod_cart">
                                    <div class="prod-img">
                                        <a href="product-detail.html" class="prod-link">
                                            <img src="assets/images/new/trad1.png"
                                                alt="All-Over Kaantha Work Chanderi Silk Suit - Lemon Yellow"
                                                loading="lazy" />
                                            <img src="assets/images/new/trad1-h.png" alt="" loading="lazy" />
                                        </a>
                                        <span class="prod-badge">25% OFF</span>
                                        <div class="prod-actions">
                                            <button type="button" class="act-btn wish-btn" aria-label="Wishlist">
                                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                    stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path
                                                        d="M12 20.5s-8-4.9-8-11A4.6 4.6 0 0112 6.8a4.6 4.6 0 018 2.7c0 6.1-8 11-8 11z" />
                                                </svg>
                                            </button>
                                            <button type="button" class="act-btn" data-model=".product-view-pop">
                                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                    stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" />
                                                    <circle cx="12" cy="12" r="3" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="prod-info">
                                        <div class="prod-meta">
                                            <span class="prod-cat">Traditional Bengali Textiles</span>
                                            <span class="prod-rate">★ 4.6</span>
                                        </div>
                                        <h5 class="prod-name">
                                            <a href="product-detail.html">All-Over Kaantha Work Chanderi Silk Suit -
                                                Lemon
                                                Yellow</a>
                                        </h5>
                                        <div class="prod-price">
                                            <span class="price-now">₹5,999</span>
                                            <span class="price-old">₹7,999</span>
                                        </div>
                                        <p class="prod-save">You save ₹2,000</p>
                                        <div class="prod-btns">
                                            <button type="button" data-id="DVC018"
                                                data-name="All-Over Kaantha Work Chanderi Silk Suit - Lemon Yellow"
                                                data-toast-title="Added to Cart"
                                                data-toast-text="All-Over Kaantha Work Chanderi Silk Suit - Lemon Yellow has been added to your cart."
                                                data-toast-type="success" class="btn btn-outline-black prod-cta">
                                                Add to Cart
                                            </button>
                                            <a href="product-detail.html" class="btn btn-primary prod-cta">Buy Now</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="prod_cart">
                                    <div class="prod-img">
                                        <a href="product-detail.html" class="prod-link">
                                            <img src="assets/images/new/oriza-img4_8_11zon.png"
                                                alt="Banarsi Silk Designer Suit - Fuchsia" loading="lazy" />
                                            <img src="assets/images/new/oriza-img4h_7_11zon.png" alt="" loading="lazy" />
                                        </a>
                                        <span class="prod-badge">18% OFF</span>
                                        <div class="prod-actions">
                                            <button type="button" class="act-btn wish-btn" aria-label="Wishlist">
                                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                    stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path
                                                        d="M12 20.5s-8-4.9-8-11A4.6 4.6 0 0112 6.8a4.6 4.6 0 018 2.7c0 6.1-8 11-8 11z" />
                                                </svg>
                                            </button>
                                            <button type="button" class="act-btn" data-model=".product-view-pop">
                                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                    stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" />
                                                    <circle cx="12" cy="12" r="3" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="prod-info">
                                        <div class="prod-meta">
                                            <span class="prod-cat">Suit Sets with Dupatta</span>
                                            <span class="prod-rate">★ 4.7</span>
                                        </div>
                                        <h5 class="prod-name">
                                            <a href="product-detail.html">Banarsi Silk Designer Suit - Fuchsia</a>
                                        </h5>
                                        <div class="prod-price">
                                            <span class="price-now">₹8,999</span>
                                            <span class="price-old">₹10,999</span>
                                        </div>
                                        <p class="prod-save">You save ₹2,000</p>
                                        <div class="prod-btns">
                                            <button type="button" data-id="DVC041"
                                                data-name="Banarsi Silk Designer Suit - Fuchsia"
                                                data-toast-title="Added to Cart"
                                                data-toast-text="Banarsi Silk Designer Suit - Fuchsia has been added to your cart."
                                                data-toast-type="success" class="btn btn-outline-black prod-cta">
                                                Add to Cart
                                            </button>
                                            <a href="product-detail.html" class="btn btn-primary prod-cta">Buy Now</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="prod_cart">
                                    <div class="prod-img">
                                        <a href="product-detail.html" class="prod-link">
                                            <img src="assets/images/new/timeless1.png"
                                                alt="Kaani Woollen Pashmina Suit - Rust" loading="lazy" />
                                            <img src="assets/images/new/timeless1-h.png" alt="" loading="lazy" />
                                        </a>
                                        <span class="prod-badge">10% OFF</span>
                                        <div class="prod-actions">
                                            <button type="button" class="act-btn wish-btn" aria-label="Wishlist">
                                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                    stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path
                                                        d="M12 20.5s-8-4.9-8-11A4.6 4.6 0 0112 6.8a4.6 4.6 0 018 2.7c0 6.1-8 11-8 11z" />
                                                </svg>
                                            </button>
                                            <button type="button" class="act-btn" data-model=".product-view-pop">
                                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                    stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" />
                                                    <circle cx="12" cy="12" r="3" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="prod-info">
                                        <div class="prod-meta">
                                            <span class="prod-cat">Timeless Classics</span>
                                            <span class="prod-rate">★ 4.8</span>
                                        </div>
                                        <h5 class="prod-name">
                                            <a href="product-detail.html">Kaani Woollen Pashmina Suit - Rust</a>
                                        </h5>
                                        <div class="prod-price">
                                            <span class="price-now">₹3,146</span>
                                            <span class="price-old">₹3,495</span>
                                        </div>
                                        <p class="prod-save">You save ₹349</p>
                                        <div class="prod-btns">
                                            <button type="button" data-id="DVC002"
                                                data-name="Kaani Woollen Pashmina Suit - Rust"
                                                data-toast-title="Added to Cart"
                                                data-toast-text="Kaani Woollen Pashmina Suit - Rust has been added to your cart."
                                                data-toast-type="success" class="btn btn-outline-black prod-cta">
                                                Add to Cart
                                            </button>
                                            <a href="product-detail.html" class="btn btn-primary prod-cta">Buy Now</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="prod_cart">
                                    <div class="prod-img">
                                        <a href="product-detail.html" class="prod-link">
                                            <img src="assets/images/new/oriza-img2_2_11zon.png"
                                                alt="Jaal Embroidered Chandery Silk Suit - Beige" loading="lazy" />
                                            <img src="assets/images/new/oriza-img2h_1_11zon.png" alt="" loading="lazy" />
                                        </a>
                                        <span class="prod-badge">20% OFF</span>
                                        <div class="prod-actions">
                                            <button type="button" class="act-btn wish-btn" aria-label="Wishlist">
                                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                    stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path
                                                        d="M12 20.5s-8-4.9-8-11A4.6 4.6 0 0112 6.8a4.6 4.6 0 018 2.7c0 6.1-8 11-8 11z" />
                                                </svg>
                                            </button>
                                            <button type="button" class="act-btn" data-model=".product-view-pop">
                                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                    stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" />
                                                    <circle cx="12" cy="12" r="3" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="prod-info">
                                        <div class="prod-meta">
                                            <span class="prod-cat">Exclusive Bengali Collection</span>
                                            <span class="prod-rate">★ 4.7</span>
                                        </div>
                                        <h5 class="prod-name">
                                            <a href="product-detail.html">Jaal Embroidered Chandery Silk Suit -
                                                Beige</a>
                                        </h5>
                                        <div class="prod-price">
                                            <span class="price-now">₹2,999</span>
                                            <span class="price-old">₹3,749</span>
                                        </div>
                                        <p class="prod-save">You save ₹750</p>
                                        <div class="prod-btns">
                                            <button type="button" data-id="DVC011"
                                                data-name="Jaal Embroidered Chandery Silk Suit - Beige"
                                                data-toast-title="Added to Cart"
                                                data-toast-text="Jaal Embroidered Chandery Silk Suit - Beige has been added to your cart."
                                                data-toast-type="success" class="btn btn-outline-black prod-cta">
                                                Add to Cart
                                            </button>
                                            <a href="product-detail.html" class="btn btn-primary prod-cta">Buy Now</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="swiper-group">
                        <button type="button" class="TestimonialSlider-prev btn-prev" aria-label="Previous">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1024">
                                <path fill="#ffff"
                                    d="M609.408 149.376L277.76 489.6a32 32 0 0 0 0 44.672l331.648 340.352a29.12 29.12 0 0 0 41.728 0a30.59 30.59 0 0 0 0-42.752L339.264 511.936l311.872-319.872a30.59 30.59 0 0 0 0-42.688a29.12 29.12 0 0 0-41.728 0">
                                </path>
                            </svg>
                        </button>
                        <button type="button" class="TestimonialSlider-next btn-next" aria-label="Next">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1024">
                                <path fill="#ffff"
                                    d="M609.408 149.376L277.76 489.6a32 32 0 0 0 0 44.672l331.648 340.352a29.12 29.12 0 0 0 41.728 0a30.59 30.59 0 0 0 0-42.752L339.264 511.936l311.872-319.872a30.59 30.59 0 0 0 0-42.688a29.12 29.12 0 0 0-41.728 0">
                                </path>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="deals-cta">
                    <a href="all-product-listing.html?collection=special-offers" class="btn btn-outline-black">Shop All
                        Offers</a>
                </div>
            </div>
        </section>

        <section class="home-secH texture">
            <div class="container">
                <div class="prem-stage">
                    <figure class="prem-bg">
                        <img src="assets/images/new/suit-banner.png" alt="" loading="lazy" />
                    </figure>

                    <figure class="prem-arch">
                        <img src="assets/images/new/suit.png" alt="Model wearing an Orizaa premium unstitched suit"
                            loading="lazy" />
                    </figure>

                    <div class="prem-panel">
                        <span class="prem-eyebrow">The Premium Collection</span>
                        <h3 class="prem-title">Rich Weaves for Moments That Matter</h3>
                        <p class="prem-desc">
                            Banarsi silk, Chanderi, Pashmina and hand-embroidered designer
                            suits, picked for weddings, festive evenings and every
                            celebration worth dressing up for.
                        </p>
                        <a href="all-product-listing.html?collection=premium-collection" class="btn btn-white">Explore
                            Premium Suits</a>
                        <p class="prem-note">
                            Handcrafted · Premium Fabrics · Tailored Your Way
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section class="home-secI">
            <div class="container">
                <div class="heading">
                    <span>New Arrivals</span>
                    <h3>Fresh From Every <br /><span>Region of India</span></h3>
                    <p>
                        Explore the latest unstitched suits from our Lucknowi Chikankari,
                        Jaipur, Gujarati, Madhya Pradesh and Bengali collections, plus
                        every suit set in one place.
                    </p>
                </div>

                <ul class="tab-nav">
                    <li class="active" data-tab="1">Lucknowi Chikankari</li>
                    <li data-tab="2">Jaipur Suits</li>
                    <li data-tab="3">Gujrati Prints</li>
                    <li data-tab="4">Madhya Pradesh</li>
                    <li data-tab="5">Bangali Suits</li>
                    <li data-tab="6">All Suits</li>
                </ul>

                <div class="tab-nav-content">
                    <!-- ================= TAB 1 : LUCKNOWI CHIKANKARI ================= -->
                    <div class="tabs active" data-tab="1">
                        <div class="swiper-wrap">
                            <div class="swiper fourSlider" data-mob="2" data-sm="2" data-lg="3" data-xl="4">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <div class="prod_cart">
                                            <div class="prod-img">
                                                <a href="product-detail.html" class="prod-link">
                                                    <img src="assets/images/new/arrival1_9_11zon.png"
                                                        alt="Hand Embroidered Chikankari 3-Piece Unstitched Suit - Mint"
                                                        loading="lazy" />
                                                    <img src="assets/images/new/arrival1h_8_11zon.png" alt=""
                                                        loading="lazy" />
                                                </a>
                                                <span class="prod-badge">New</span>
                                                <div class="prod-actions">
                                                    <button type="button" class="act-btn wish-btn" aria-label="Wishlist">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path
                                                                d="M12 20.5s-8-4.9-8-11A4.6 4.6 0 0112 6.8a4.6 4.6 0 018 2.7c0 6.1-8 11-8 11z" />
                                                        </svg>
                                                    </button>
                                                    <button type="button" class="act-btn" data-model=".product-view-pop">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" />
                                                            <circle cx="12" cy="12" r="3" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="prod-info">
                                                <div class="prod-meta">
                                                    <span class="prod-cat">Traditional Lucknowi Chikankari</span>
                                                    <span class="prod-rate">★ 4.8</span>
                                                </div>
                                                <h5 class="prod-name">
                                                    <a href="product-detail.html">Hand Embroidered Chikankari 3-Piece
                                                        Unstitched
                                                        Suit - Mint</a>
                                                </h5>
                                                <div class="prod-price">
                                                    <span class="price-now">₹3,499</span>
                                                    <span class="price-old">₹4,499</span>
                                                    <span class="price-off">22% OFF</span>
                                                </div>
                                                <p class="prod-save">You save ₹1,000</p>
                                                <div class="prod-btns">
                                                    <button type="button" data-id="SKU-C21"
                                                        data-name="Hand Embroidered Chikankari 3-Piece Unstitched Suit - Mint"
                                                        data-toast-title="Added to Cart"
                                                        data-toast-text="Hand Embroidered Chikankari 3-Piece Unstitched Suit - Mint has been added to your cart."
                                                        data-toast-type="success" class="btn btn-outline-black prod-cta">
                                                        Add to Cart
                                                    </button>
                                                    <a href="product-detail.html" class="btn btn-primary prod-cta">Buy
                                                        Now</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="swiper-slide">
                                        <div class="prod_cart">
                                            <div class="prod-img">
                                                <a href="product-detail.html" class="prod-link">
                                                    <img src="assets/images/new/arrival2_7_11zon.png"
                                                        alt="White-on-White Chikankari 3-Piece Unstitched Suit - Ivory"
                                                        loading="lazy" />
                                                    <img src="assets/images/new/arrival2h_6_11zon.png" alt=""
                                                        loading="lazy" />
                                                </a>
                                                <span class="prod-badge">New</span>
                                                <div class="prod-actions">
                                                    <button type="button" class="act-btn wish-btn" aria-label="Wishlist">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path
                                                                d="M12 20.5s-8-4.9-8-11A4.6 4.6 0 0112 6.8a4.6 4.6 0 018 2.7c0 6.1-8 11-8 11z" />
                                                        </svg>
                                                    </button>
                                                    <button type="button" class="act-btn" data-model=".product-view-pop">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" />
                                                            <circle cx="12" cy="12" r="3" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="prod-info">
                                                <div class="prod-meta">
                                                    <span class="prod-cat">White-on-White Collection</span>
                                                    <span class="prod-rate">★ 4.8</span>
                                                </div>
                                                <h5 class="prod-name">
                                                    <a href="product-detail.html">White-on-White Chikankari 3-Piece
                                                        Unstitched Suit
                                                        - Ivory</a>
                                                </h5>
                                                <div class="prod-price">
                                                    <span class="price-now">₹6,499</span>
                                                    <span class="price-old">₹7,999</span>
                                                    <span class="price-off">19% OFF</span>
                                                </div>
                                                <p class="prod-save">You save ₹1,500</p>
                                                <div class="prod-btns">
                                                    <button type="button" data-id="SKU-C22"
                                                        data-name="White-on-White Chikankari 3-Piece Unstitched Suit - Ivory"
                                                        data-toast-title="Added to Cart"
                                                        data-toast-text="White-on-White Chikankari 3-Piece Unstitched Suit - Ivory has been added to your cart."
                                                        data-toast-type="success" class="btn btn-outline-black prod-cta">
                                                        Add to Cart
                                                    </button>
                                                    <a href="product-detail.html" class="btn btn-primary prod-cta">Buy
                                                        Now</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="swiper-slide">
                                        <div class="prod_cart">
                                            <div class="prod-img">
                                                <a href="product-detail.html" class="prod-link">
                                                    <img src="assets/images/new/timeless1.png"
                                                        alt="Kaani Woollen Pashmina Suit - Magenta Pink" loading="lazy" />
                                                    <img src="assets/images/new/timeless1-h.png" alt="" loading="lazy" />
                                                </a>
                                                <span class="prod-badge">New</span>
                                                <div class="prod-actions">
                                                    <button type="button" class="act-btn wish-btn" aria-label="Wishlist">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path
                                                                d="M12 20.5s-8-4.9-8-11A4.6 4.6 0 0112 6.8a4.6 4.6 0 018 2.7c0 6.1-8 11-8 11z" />
                                                        </svg>
                                                    </button>
                                                    <button type="button" class="act-btn" data-model=".product-view-pop">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" />
                                                            <circle cx="12" cy="12" r="3" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="prod-info">
                                                <div class="prod-meta">
                                                    <span class="prod-cat">Timeless Classics</span>
                                                    <span class="prod-rate">★ 4.9</span>
                                                </div>
                                                <h5 class="prod-name">
                                                    <a href="product-detail.html">Kaani Woollen Pashmina Suit - Magenta
                                                        Pink</a>
                                                </h5>
                                                <div class="prod-price">
                                                    <span class="price-now">₹3,146</span>
                                                    <span class="price-old">₹3,495</span>
                                                    <span class="price-off">10% OFF</span>
                                                </div>
                                                <p class="prod-save">You save ₹349</p>
                                                <div class="prod-btns">
                                                    <button type="button" data-id="DVC001"
                                                        data-name="Kaani Woollen Pashmina Suit - Magenta Pink"
                                                        data-toast-title="Added to Cart"
                                                        data-toast-text="Kaani Woollen Pashmina Suit - Magenta Pink has been added to your cart."
                                                        data-toast-type="success" class="btn btn-outline-black prod-cta">
                                                        Add to Cart
                                                    </button>
                                                    <a href="product-detail.html" class="btn btn-primary prod-cta">Buy
                                                        Now</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="swiper-slide">
                                        <div class="prod_cart">
                                            <div class="prod-img">
                                                <a href="product-detail.html" class="prod-link">
                                                    <img src="assets/images/new/new1_10_11zon.png"
                                                        alt="Designer Zari Chikankari 3-Piece Unstitched Suit - Wine"
                                                        loading="lazy" />
                                                    <img src="assets/images/new/new1h_9_11zon.png" alt="" loading="lazy" />
                                                </a>
                                                <span class="prod-badge">New</span>
                                                <div class="prod-actions">
                                                    <button type="button" class="act-btn wish-btn" aria-label="Wishlist">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path
                                                                d="M12 20.5s-8-4.9-8-11A4.6 4.6 0 0112 6.8a4.6 4.6 0 018 2.7c0 6.1-8 11-8 11z" />
                                                        </svg>
                                                    </button>
                                                    <button type="button" class="act-btn" data-model=".product-view-pop">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" />
                                                            <circle cx="12" cy="12" r="3" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="prod-info">
                                                <div class="prod-meta">
                                                    <span class="prod-cat">Designer Chikankari Suits</span>
                                                    <span class="prod-rate">★ 4.8</span>
                                                </div>
                                                <h5 class="prod-name">
                                                    <a href="product-detail.html">Designer Zari Chikankari 3-Piece
                                                        Unstitched Suit
                                                        - Wine</a>
                                                </h5>
                                                <div class="prod-price">
                                                    <span class="price-now">₹12,499</span>
                                                    <span class="price-old">₹14,999</span>
                                                    <span class="price-off">17% OFF</span>
                                                </div>
                                                <p class="prod-save">You save ₹2,500</p>
                                                <div class="prod-btns">
                                                    <button type="button" data-id="SKU-C24"
                                                        data-name="Designer Zari Chikankari 3-Piece Unstitched Suit - Wine"
                                                        data-toast-title="Added to Cart"
                                                        data-toast-text="Designer Zari Chikankari 3-Piece Unstitched Suit - Wine has been added to your cart."
                                                        data-toast-type="success" class="btn btn-outline-black prod-cta">
                                                        Add to Cart
                                                    </button>
                                                    <a href="product-detail.html" class="btn btn-primary prod-cta">Buy
                                                        Now</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-group">
                                <button type="button" class="TestimonialSlider-prev btn-prev" aria-label="Previous">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1024">
                                        <path fill="#ffff"
                                            d="M609.408 149.376L277.76 489.6a32 32 0 0 0 0 44.672l331.648 340.352a29.12 29.12 0 0 0 41.728 0a30.59 30.59 0 0 0 0-42.752L339.264 511.936l311.872-319.872a30.59 30.59 0 0 0 0-42.688a29.12 29.12 0 0 0-41.728 0">
                                        </path>
                                    </svg>
                                </button>
                                <button type="button" class="TestimonialSlider-next btn-next" aria-label="Next">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1024">
                                        <path fill="#ffff"
                                            d="M609.408 149.376L277.76 489.6a32 32 0 0 0 0 44.672l331.648 340.352a29.12 29.12 0 0 0 41.728 0a30.59 30.59 0 0 0 0-42.752L339.264 511.936l311.872-319.872a30.59 30.59 0 0 0 0-42.688a29.12 29.12 0 0 0-41.728 0">
                                        </path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- ================= TAB 2 : JAIPUR SUITS ================= -->
                    <div class="tabs" data-tab="2">
                        <div class="swiper-wrap">
                            <div class="swiper fourSlider" data-mob="2" data-sm="2" data-lg="3" data-xl="4">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <div class="prod_cart">
                                            <div class="prod-img">
                                                <a href="product-detail.html" class="prod-link">
                                                    <img src="assets/images/new/arrival4_3_11zon.png"
                                                        alt="Hand Block Print Cotton 3-Piece Unstitched Suit - Indigo"
                                                        loading="lazy" />
                                                    <img src="assets/images/new/arrival4h_4_11zon.png" alt=""
                                                        loading="lazy" />
                                                </a>
                                                <span class="prod-badge">New</span>
                                                <div class="prod-actions">
                                                    <button type="button" class="act-btn wish-btn" aria-label="Wishlist">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path
                                                                d="M12 20.5s-8-4.9-8-11A4.6 4.6 0 0112 6.8a4.6 4.6 0 018 2.7c0 6.1-8 11-8 11z" />
                                                        </svg>
                                                    </button>
                                                    <button type="button" class="act-btn" data-model=".product-view-pop">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" />
                                                            <circle cx="12" cy="12" r="3" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="prod-info">
                                                <div class="prod-meta">
                                                    <span class="prod-cat">Traditional Jaipur Hand Block Prints</span>
                                                    <span class="prod-rate">★ 4.8</span>
                                                </div>
                                                <h5 class="prod-name">
                                                    <a href="product-detail.html">Hand Block Print Cotton 3-Piece
                                                        Unstitched Suit -
                                                        Indigo</a>
                                                </h5>
                                                <div class="prod-price">
                                                    <span class="price-now">₹4,499</span>
                                                    <span class="price-old">₹5,999</span>
                                                    <span class="price-off">25% OFF</span>
                                                </div>
                                                <p class="prod-save">You save ₹1,500</p>
                                                <div class="prod-btns">
                                                    <button type="button" data-id="SKU-C31"
                                                        data-name="Hand Block Print Cotton 3-Piece Unstitched Suit - Indigo"
                                                        data-toast-title="Added to Cart"
                                                        data-toast-text="Hand Block Print Cotton 3-Piece Unstitched Suit - Indigo has been added to your cart."
                                                        data-toast-type="success" class="btn btn-outline-black prod-cta">
                                                        Add to Cart
                                                    </button>
                                                    <a href="product-detail.html" class="btn btn-primary prod-cta">Buy
                                                        Now</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="swiper-slide">
                                        <div class="prod_cart">
                                            <div class="prod-img">
                                                <a href="product-detail.html" class="prod-link">
                                                    <img src="assets/images/new/jaipuri1.png"
                                                        alt="Classic Jaipuri Hand Block Print Suit Set with Dupatta - Peach"
                                                        loading="lazy" />
                                                    <img src="assets/images/new/jaipuri1-h.png" alt="" loading="lazy" />
                                                </a>
                                                <span class="prod-badge">New</span>
                                                <div class="prod-actions">
                                                    <button type="button" class="act-btn wish-btn" aria-label="Wishlist">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path
                                                                d="M12 20.5s-8-4.9-8-11A4.6 4.6 0 0112 6.8a4.6 4.6 0 018 2.7c0 6.1-8 11-8 11z" />
                                                        </svg>
                                                    </button>
                                                    <button type="button" class="act-btn" data-model=".product-view-pop">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" />
                                                            <circle cx="12" cy="12" r="3" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="prod-info">
                                                <div class="prod-meta">
                                                    <span class="prod-cat">Classic Jaipuri Collection</span>
                                                    <span class="prod-rate">★ 4.7</span>
                                                </div>
                                                <h5 class="prod-name">
                                                    <a href="product-detail.html">Classic Jaipuri Hand Block Print Suit
                                                        Set with
                                                        Dupatta - Peach</a>
                                                </h5>
                                                <div class="prod-price">
                                                    <span class="price-now">₹4,799</span>
                                                    <span class="price-old">₹5,999</span>
                                                    <span class="price-off">20% OFF</span>
                                                </div>
                                                <p class="prod-save">You save ₹1,200</p>
                                                <div class="prod-btns">
                                                    <button type="button" data-id="SKU-C32"
                                                        data-name="Classic Jaipuri Hand Block Print Suit Set with Dupatta - Peach"
                                                        data-toast-title="Added to Cart"
                                                        data-toast-text="Classic Jaipuri Hand Block Print Suit Set with Dupatta - Peach has been added to your cart."
                                                        data-toast-type="success" class="btn btn-outline-black prod-cta">
                                                        Add to Cart
                                                    </button>
                                                    <a href="product-detail.html" class="btn btn-primary prod-cta">Buy
                                                        Now</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="swiper-slide">
                                        <div class="prod_cart">
                                            <div class="prod-img">
                                                <a href="product-detail.html" class="prod-link">
                                                    <img src="assets/images/new/new2_8_11zon.png"
                                                        alt="Designer Jaipur Hand Block Print 3-Piece Unstitched Suit - Emerald"
                                                        loading="lazy" />
                                                    <img src="assets/images/new/new2h_7_11zon.png" alt="" loading="lazy" />
                                                </a>
                                                <span class="prod-badge">New</span>
                                                <div class="prod-actions">
                                                    <button type="button" class="act-btn wish-btn" aria-label="Wishlist">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path
                                                                d="M12 20.5s-8-4.9-8-11A4.6 4.6 0 0112 6.8a4.6 4.6 0 018 2.7c0 6.1-8 11-8 11z" />
                                                        </svg>
                                                    </button>
                                                    <button type="button" class="act-btn" data-model=".product-view-pop">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" />
                                                            <circle cx="12" cy="12" r="3" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="prod-info">
                                                <div class="prod-meta">
                                                    <span class="prod-cat">Designer Jaipur Suit Collection</span>
                                                    <span class="prod-rate">★ 4.9</span>
                                                </div>
                                                <h5 class="prod-name">
                                                    <a href="product-detail.html">Designer Jaipur Hand Block Print
                                                        3-Piece
                                                        Unstitched Suit - Emerald</a>
                                                </h5>
                                                <div class="prod-price">
                                                    <span class="price-now">₹14,999</span>
                                                    <span class="price-old">₹17,999</span>
                                                    <span class="price-off">17% OFF</span>
                                                </div>
                                                <p class="prod-save">You save ₹3,000</p>
                                                <div class="prod-btns">
                                                    <button type="button" data-id="SKU-C33"
                                                        data-name="Designer Jaipur Hand Block Print 3-Piece Unstitched Suit - Emerald"
                                                        data-toast-title="Added to Cart"
                                                        data-toast-text="Designer Jaipur Hand Block Print 3-Piece Unstitched Suit - Emerald has been added to your cart."
                                                        data-toast-type="success" class="btn btn-outline-black prod-cta">
                                                        Add to Cart
                                                    </button>
                                                    <a href="product-detail.html" class="btn btn-primary prod-cta">Buy
                                                        Now</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="swiper-slide">
                                        <div class="prod_cart">
                                            <div class="prod-img">
                                                <a href="product-detail.html" class="prod-link">
                                                    <img src="assets/images/new/new3_6_11zon.png"
                                                        alt="Exclusive Jaipur Hand Block Print Unstitched Suit - Rust"
                                                        loading="lazy" />
                                                    <img src="assets/images/new/new3h_5_11zon.png" alt="" loading="lazy" />
                                                </a>
                                                <span class="prod-badge">New</span>
                                                <div class="prod-actions">
                                                    <button type="button" class="act-btn wish-btn" aria-label="Wishlist">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path
                                                                d="M12 20.5s-8-4.9-8-11A4.6 4.6 0 0112 6.8a4.6 4.6 0 018 2.7c0 6.1-8 11-8 11z" />
                                                        </svg>
                                                    </button>
                                                    <button type="button" class="act-btn" data-model=".product-view-pop">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" />
                                                            <circle cx="12" cy="12" r="3" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="prod-info">
                                                <div class="prod-meta">
                                                    <span class="prod-cat">Exclusive Jaipur Collection</span>
                                                    <span class="prod-rate">★ 4.8</span>
                                                </div>
                                                <h5 class="prod-name">
                                                    <a href="product-detail.html">Exclusive Jaipur Hand Block Print
                                                        Unstitched Suit
                                                        - Rust</a>
                                                </h5>
                                                <div class="prod-price">
                                                    <span class="price-now">₹9,999</span>
                                                    <span class="price-old">₹11,999</span>
                                                    <span class="price-off">17% OFF</span>
                                                </div>
                                                <p class="prod-save">You save ₹2,000</p>
                                                <div class="prod-btns">
                                                    <button type="button" data-id="SKU-C34"
                                                        data-name="Exclusive Jaipur Hand Block Print Unstitched Suit - Rust"
                                                        data-toast-title="Added to Cart"
                                                        data-toast-text="Exclusive Jaipur Hand Block Print Unstitched Suit - Rust has been added to your cart."
                                                        data-toast-type="success" class="btn btn-outline-black prod-cta">
                                                        Add to Cart
                                                    </button>
                                                    <a href="product-detail.html" class="btn btn-primary prod-cta">Buy
                                                        Now</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-group">
                                <button type="button" class="TestimonialSlider-prev btn-prev" aria-label="Previous">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1024">
                                        <path fill="#ffff"
                                            d="M609.408 149.376L277.76 489.6a32 32 0 0 0 0 44.672l331.648 340.352a29.12 29.12 0 0 0 41.728 0a30.59 30.59 0 0 0 0-42.752L339.264 511.936l311.872-319.872a30.59 30.59 0 0 0 0-42.688a29.12 29.12 0 0 0-41.728 0">
                                        </path>
                                    </svg>
                                </button>
                                <button type="button" class="TestimonialSlider-next btn-next" aria-label="Next">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1024">
                                        <path fill="#ffff"
                                            d="M609.408 149.376L277.76 489.6a32 32 0 0 0 0 44.672l331.648 340.352a29.12 29.12 0 0 0 41.728 0a30.59 30.59 0 0 0 0-42.752L339.264 511.936l311.872-319.872a30.59 30.59 0 0 0 0-42.688a29.12 29.12 0 0 0-41.728 0">
                                        </path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- ================= TAB 3 : GUJRATI PRINTS SUITS ================= -->
                    <div class="tabs" data-tab="3">
                        <div class="swiper-wrap">
                            <div class="swiper fourSlider" data-mob="2" data-sm="2" data-lg="3" data-xl="4">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <div class="prod_cart">
                                            <div class="prod-img">
                                                <a href="product-detail.html" class="prod-link">
                                                    <img src="assets/images/new/arrival3_5_11zon.png"
                                                        alt="Traditional Gujarati Print 3-Piece Unstitched Suit - Powder Blue"
                                                        loading="lazy" />
                                                    <img src="assets/images/new/arrival3h_10_11zon.png" alt=""
                                                        loading="lazy" />
                                                </a>
                                                <span class="prod-badge">New</span>
                                                <div class="prod-actions">
                                                    <button type="button" class="act-btn wish-btn" aria-label="Wishlist">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path
                                                                d="M12 20.5s-8-4.9-8-11A4.6 4.6 0 0112 6.8a4.6 4.6 0 018 2.7c0 6.1-8 11-8 11z" />
                                                        </svg>
                                                    </button>
                                                    <button type="button" class="act-btn" data-model=".product-view-pop">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" />
                                                            <circle cx="12" cy="12" r="3" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="prod-info">
                                                <div class="prod-meta">
                                                    <span class="prod-cat">Traditional Gujarati Prints</span>
                                                    <span class="prod-rate">★ 4.9</span>
                                                </div>
                                                <h5 class="prod-name">
                                                    <a href="product-detail.html">Traditional Gujarati Print 3-Piece
                                                        Unstitched
                                                        Suit - Powder Blue</a>
                                                </h5>
                                                <div class="prod-price">
                                                    <span class="price-now">₹5,499</span>
                                                    <span class="price-old">₹6,999</span>
                                                    <span class="price-off">21% OFF</span>
                                                </div>
                                                <p class="prod-save">You save ₹1,500</p>
                                                <div class="prod-btns">
                                                    <button type="button" data-id="SKU-C41"
                                                        data-name="Traditional Gujarati Print 3-Piece Unstitched Suit - Powder Blue"
                                                        data-toast-title="Added to Cart"
                                                        data-toast-text="Traditional Gujarati Print 3-Piece Unstitched Suit - Powder Blue has been added to your cart."
                                                        data-toast-type="success" class="btn btn-outline-black prod-cta">
                                                        Add to Cart
                                                    </button>
                                                    <a href="product-detail.html" class="btn btn-primary prod-cta">Buy
                                                        Now</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="swiper-slide">
                                        <div class="prod_cart">
                                            <div class="prod-img">
                                                <a href="product-detail.html" class="prod-link">
                                                    <img src="assets/images/new/new3_6_11zon.png"
                                                        alt="Exclusive Gujarati Print Unstitched Suit - Rose Gold"
                                                        loading="lazy" />
                                                    <img src="assets/images/new/new3h_5_11zon.png" alt="" loading="lazy" />
                                                </a>
                                                <span class="prod-badge">New</span>
                                                <div class="prod-actions">
                                                    <button type="button" class="act-btn wish-btn" aria-label="Wishlist">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path
                                                                d="M12 20.5s-8-4.9-8-11A4.6 4.6 0 0112 6.8a4.6 4.6 0 018 2.7c0 6.1-8 11-8 11z" />
                                                        </svg>
                                                    </button>
                                                    <button type="button" class="act-btn" data-model=".product-view-pop">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" />
                                                            <circle cx="12" cy="12" r="3" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="prod-info">
                                                <div class="prod-meta">
                                                    <span class="prod-cat">Exclusive Gujarati Collection</span>
                                                    <span class="prod-rate">★ 4.8</span>
                                                </div>
                                                <h5 class="prod-name">
                                                    <a href="product-detail.html">Exclusive Gujarati Print Unstitched
                                                        Suit - Rose
                                                        Gold</a>
                                                </h5>
                                                <div class="prod-price">
                                                    <span class="price-now">₹10,999</span>
                                                    <span class="price-old">₹12,999</span>
                                                    <span class="price-off">15% OFF</span>
                                                </div>
                                                <p class="prod-save">You save ₹2,000</p>
                                                <div class="prod-btns">
                                                    <button type="button" data-id="SKU-C42"
                                                        data-name="Exclusive Gujarati Print Unstitched Suit - Rose Gold"
                                                        data-toast-title="Added to Cart"
                                                        data-toast-text="Exclusive Gujarati Print Unstitched Suit - Rose Gold has been added to your cart."
                                                        data-toast-type="success" class="btn btn-outline-black prod-cta">
                                                        Add to Cart
                                                    </button>
                                                    <a href="product-detail.html" class="btn btn-primary prod-cta">Buy
                                                        Now</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="swiper-slide">
                                        <div class="prod_cart">
                                            <div class="prod-img">
                                                <a href="product-detail.html" class="prod-link">
                                                    <img src="assets/images/new/best-img3_18_11zon.png"
                                                        alt="Designer Gujarati Print 3-Piece Unstitched Suit - Black"
                                                        loading="lazy" />
                                                    <img src="assets/images/new/best-img-3h_17_11zon.png" alt=""
                                                        loading="lazy" />
                                                </a>
                                                <span class="prod-badge">New</span>
                                                <div class="prod-actions">
                                                    <button type="button" class="act-btn wish-btn" aria-label="Wishlist">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path
                                                                d="M12 20.5s-8-4.9-8-11A4.6 4.6 0 0112 6.8a4.6 4.6 0 018 2.7c0 6.1-8 11-8 11z" />
                                                        </svg>
                                                    </button>
                                                    <button type="button" class="act-btn" data-model=".product-view-pop">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" />
                                                            <circle cx="12" cy="12" r="3" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="prod-info">
                                                <div class="prod-meta">
                                                    <span class="prod-cat">Designer Gujarati Suits</span>
                                                    <span class="prod-rate">★ 4.9</span>
                                                </div>
                                                <h5 class="prod-name">
                                                    <a href="product-detail.html">Designer Gujarati Print 3-Piece
                                                        Unstitched Suit -
                                                        Black</a>
                                                </h5>
                                                <div class="prod-price">
                                                    <span class="price-now">₹11,499</span>
                                                    <span class="price-old">₹13,999</span>
                                                    <span class="price-off">18% OFF</span>
                                                </div>
                                                <p class="prod-save">You save ₹2,500</p>
                                                <div class="prod-btns">
                                                    <button type="button" data-id="SKU-C43"
                                                        data-name="Designer Gujarati Print 3-Piece Unstitched Suit - Black"
                                                        data-toast-title="Added to Cart"
                                                        data-toast-text="Designer Gujarati Print 3-Piece Unstitched Suit - Black has been added to your cart."
                                                        data-toast-type="success" class="btn btn-outline-black prod-cta">
                                                        Add to Cart
                                                    </button>
                                                    <a href="product-detail.html" class="btn btn-primary prod-cta">Buy
                                                        Now</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-group">
                                <button type="button" class="TestimonialSlider-prev btn-prev" aria-label="Previous">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1024">
                                        <path fill="#ffff"
                                            d="M609.408 149.376L277.76 489.6a32 32 0 0 0 0 44.672l331.648 340.352a29.12 29.12 0 0 0 41.728 0a30.59 30.59 0 0 0 0-42.752L339.264 511.936l311.872-319.872a30.59 30.59 0 0 0 0-42.688a29.12 29.12 0 0 0-41.728 0">
                                        </path>
                                    </svg>
                                </button>
                                <button type="button" class="TestimonialSlider-next btn-next" aria-label="Next">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1024">
                                        <path fill="#ffff"
                                            d="M609.408 149.376L277.76 489.6a32 32 0 0 0 0 44.672l331.648 340.352a29.12 29.12 0 0 0 41.728 0a30.59 30.59 0 0 0 0-42.752L339.264 511.936l311.872-319.872a30.59 30.59 0 0 0 0-42.688a29.12 29.12 0 0 0-41.728 0">
                                        </path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- ================= TAB 4 : MADHYA PRADESH SUITS ================= -->
                    <div class="tabs" data-tab="4">
                        <div class="swiper-wrap">
                            <div class="swiper fourSlider" data-mob="2" data-sm="2" data-lg="3" data-xl="4">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <div class="prod_cart">
                                            <div class="prod-img">
                                                <a href="product-detail.html" class="prod-link">
                                                    <img src="assets/images/new/arrival4_3_11zon.png"
                                                        alt="Chanderi Regional Print Unstitched Suit - Ivory"
                                                        loading="lazy" />
                                                    <img src="assets/images/new/arrival4h_4_11zon.png" alt=""
                                                        loading="lazy" />
                                                </a>
                                                <span class="prod-badge">New</span>
                                                <div class="prod-actions">
                                                    <button type="button" class="act-btn wish-btn" aria-label="Wishlist">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path
                                                                d="M12 20.5s-8-4.9-8-11A4.6 4.6 0 0112 6.8a4.6 4.6 0 018 2.7c0 6.1-8 11-8 11z" />
                                                        </svg>
                                                    </button>
                                                    <button type="button" class="act-btn" data-model=".product-view-pop">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" />
                                                            <circle cx="12" cy="12" r="3" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="prod-info">
                                                <div class="prod-meta">
                                                    <span class="prod-cat">Traditional Regional Prints</span>
                                                    <span class="prod-rate">★ 4.6</span>
                                                </div>
                                                <h5 class="prod-name">
                                                    <a href="product-detail.html">Chanderi Regional Print Unstitched
                                                        Suit -
                                                        Ivory</a>
                                                </h5>
                                                <div class="prod-price">
                                                    <span class="price-now">₹6,199</span>
                                                    <span class="price-old">₹7,749</span>
                                                    <span class="price-off">20% OFF</span>
                                                </div>
                                                <p class="prod-save">You save ₹1,550</p>
                                                <div class="prod-btns">
                                                    <button type="button" data-id="SKU-C51"
                                                        data-name="Chanderi Regional Print Unstitched Suit - Ivory"
                                                        data-toast-title="Added to Cart"
                                                        data-toast-text="Chanderi Regional Print Unstitched Suit - Ivory has been added to your cart."
                                                        data-toast-type="success" class="btn btn-outline-black prod-cta">
                                                        Add to Cart
                                                    </button>
                                                    <a href="product-detail.html" class="btn btn-primary prod-cta">Buy
                                                        Now</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="swiper-slide">
                                        <div class="prod_cart">
                                            <div class="prod-img">
                                                <a href="product-detail.html" class="prod-link">
                                                    <img src="assets/images/new/oriza-img1_4_11zon.png"
                                                        alt="Exclusive Maheshwari Silk Unstitched Suit - Wine"
                                                        loading="lazy" />
                                                    <img src="assets/images/new/oriza-img1h_3_11zon.png" alt=""
                                                        loading="lazy" />
                                                </a>
                                                <span class="prod-badge">New</span>
                                                <div class="prod-actions">
                                                    <button type="button" class="act-btn wish-btn" aria-label="Wishlist">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path
                                                                d="M12 20.5s-8-4.9-8-11A4.6 4.6 0 0112 6.8a4.6 4.6 0 018 2.7c0 6.1-8 11-8 11z" />
                                                        </svg>
                                                    </button>
                                                    <button type="button" class="act-btn" data-model=".product-view-pop">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" />
                                                            <circle cx="12" cy="12" r="3" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="prod-info">
                                                <div class="prod-meta">
                                                    <span class="prod-cat">Exclusive Madhya Pradesh Collection</span>
                                                    <span class="prod-rate">★ 4.7</span>
                                                </div>
                                                <h5 class="prod-name">
                                                    <a href="product-detail.html">Exclusive Maheshwari Silk Unstitched
                                                        Suit -
                                                        Wine</a>
                                                </h5>
                                                <div class="prod-price">
                                                    <span class="price-now">₹8,999</span>
                                                    <span class="price-old">₹10,999</span>
                                                    <span class="price-off">18% OFF</span>
                                                </div>
                                                <p class="prod-save">You save ₹2,000</p>
                                                <div class="prod-btns">
                                                    <button type="button" data-id="SKU-C52"
                                                        data-name="Exclusive Maheshwari Silk Unstitched Suit - Wine"
                                                        data-toast-title="Added to Cart"
                                                        data-toast-text="Exclusive Maheshwari Silk Unstitched Suit - Wine has been added to your cart."
                                                        data-toast-type="success" class="btn btn-outline-black prod-cta">
                                                        Add to Cart
                                                    </button>
                                                    <a href="product-detail.html" class="btn btn-primary prod-cta">Buy
                                                        Now</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="swiper-slide">
                                        <div class="prod_cart">
                                            <div class="prod-img">
                                                <a href="product-detail.html" class="prod-link">
                                                    <img src="assets/images/new/new4_4_11zon.png"
                                                        alt="Designer Madhya Pradesh Regional Print Unstitched Suit - Midnight Blue"
                                                        loading="lazy" />
                                                    <img src="assets/images/new/new4h_3_11zon.png" alt="" loading="lazy" />
                                                </a>
                                                <span class="prod-badge">New</span>
                                                <div class="prod-actions">
                                                    <button type="button" class="act-btn wish-btn" aria-label="Wishlist">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path
                                                                d="M12 20.5s-8-4.9-8-11A4.6 4.6 0 0112 6.8a4.6 4.6 0 018 2.7c0 6.1-8 11-8 11z" />
                                                        </svg>
                                                    </button>
                                                    <button type="button" class="act-btn" data-model=".product-view-pop">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" />
                                                            <circle cx="12" cy="12" r="3" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="prod-info">
                                                <div class="prod-meta">
                                                    <span class="prod-cat">Designer Madhya Pradesh Suits</span>
                                                    <span class="prod-rate">★ 4.7</span>
                                                </div>
                                                <h5 class="prod-name">
                                                    <a href="product-detail.html">Designer Madhya Pradesh Regional Print
                                                        Unstitched
                                                        Suit - Midnight Blue</a>
                                                </h5>
                                                <div class="prod-price">
                                                    <span class="price-now">₹9,799</span>
                                                    <span class="price-old">₹11,999</span>
                                                    <span class="price-off">18% OFF</span>
                                                </div>
                                                <p class="prod-save">You save ₹2,200</p>
                                                <div class="prod-btns">
                                                    <button type="button" data-id="SKU-C53"
                                                        data-name="Designer Madhya Pradesh Regional Print Unstitched Suit - Midnight Blue"
                                                        data-toast-title="Added to Cart"
                                                        data-toast-text="Designer Madhya Pradesh Regional Print Unstitched Suit - Midnight Blue has been added to your cart."
                                                        data-toast-type="success" class="btn btn-outline-black prod-cta">
                                                        Add to Cart
                                                    </button>
                                                    <a href="product-detail.html" class="btn btn-primary prod-cta">Buy
                                                        Now</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-group">
                                <button type="button" class="TestimonialSlider-prev btn-prev" aria-label="Previous">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1024">
                                        <path fill="#ffff"
                                            d="M609.408 149.376L277.76 489.6a32 32 0 0 0 0 44.672l331.648 340.352a29.12 29.12 0 0 0 41.728 0a30.59 30.59 0 0 0 0-42.752L339.264 511.936l311.872-319.872a30.59 30.59 0 0 0 0-42.688a29.12 29.12 0 0 0-41.728 0">
                                        </path>
                                    </svg>
                                </button>
                                <button type="button" class="TestimonialSlider-next btn-next" aria-label="Next">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1024">
                                        <path fill="#ffff"
                                            d="M609.408 149.376L277.76 489.6a32 32 0 0 0 0 44.672l331.648 340.352a29.12 29.12 0 0 0 41.728 0a30.59 30.59 0 0 0 0-42.752L339.264 511.936l311.872-319.872a30.59 30.59 0 0 0 0-42.688a29.12 29.12 0 0 0-41.728 0">
                                        </path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- ================= TAB 5 : BANGALI SUITS COLLECTION ================= -->
                    <div class="tabs" data-tab="5">
                        <div class="swiper-wrap">
                            <div class="swiper fourSlider" data-mob="2" data-sm="2" data-lg="3" data-xl="4">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <div class="prod_cart">
                                            <div class="prod-img">
                                                <a href="product-detail.html" class="prod-link">
                                                    <img src="assets/images/new/trad1.png"
                                                        alt="Kaantha Work Russian Silk Suit - Pink" loading="lazy" />
                                                    <img src="assets/images/new/trad1-h.png" alt="" loading="lazy" />
                                                </a>
                                                <span class="prod-badge">New</span>
                                                <div class="prod-actions">
                                                    <button type="button" class="act-btn wish-btn" aria-label="Wishlist">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path
                                                                d="M12 20.5s-8-4.9-8-11A4.6 4.6 0 0112 6.8a4.6 4.6 0 018 2.7c0 6.1-8 11-8 11z" />
                                                        </svg>
                                                    </button>
                                                    <button type="button" class="act-btn" data-model=".product-view-pop">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" />
                                                            <circle cx="12" cy="12" r="3" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="prod-info">
                                                <div class="prod-meta">
                                                    <span class="prod-cat">Traditional Bengali Textiles</span>
                                                    <span class="prod-rate">★ 4.7</span>
                                                </div>
                                                <h5 class="prod-name">
                                                    <a href="product-detail.html">Kaantha Work Russian Silk Suit -
                                                        Pink</a>
                                                </h5>
                                                <div class="prod-price">
                                                    <span class="price-now">₹3,799</span>
                                                    <span class="price-old">₹4,999</span>
                                                    <span class="price-off">24% OFF</span>
                                                </div>
                                                <p class="prod-save">You save ₹1,200</p>
                                                <div class="prod-btns">
                                                    <button type="button" data-id="DVC007"
                                                        data-name="Kaantha Work Russian Silk Suit - Pink"
                                                        data-toast-title="Added to Cart"
                                                        data-toast-text="Kaantha Work Russian Silk Suit - Pink has been added to your cart."
                                                        data-toast-type="success" class="btn btn-outline-black prod-cta">
                                                        Add to Cart
                                                    </button>
                                                    <a href="product-detail.html" class="btn btn-primary prod-cta">Buy
                                                        Now</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="swiper-slide">
                                        <div class="prod_cart">
                                            <div class="prod-img">
                                                <a href="product-detail.html" class="prod-link">
                                                    <img src="assets/images/new/new5_2_11zon.png"
                                                        alt="Jaal Embroidered Chandery Silk Suit - Pink" loading="lazy" />
                                                    <img src="assets/images/new/new5h_1_11zon.png" alt="" loading="lazy" />
                                                </a>
                                                <span class="prod-badge">New</span>
                                                <div class="prod-actions">
                                                    <button type="button" class="act-btn wish-btn" aria-label="Wishlist">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path
                                                                d="M12 20.5s-8-4.9-8-11A4.6 4.6 0 0112 6.8a4.6 4.6 0 018 2.7c0 6.1-8 11-8 11z" />
                                                        </svg>
                                                    </button>
                                                    <button type="button" class="act-btn" data-model=".product-view-pop">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" />
                                                            <circle cx="12" cy="12" r="3" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="prod-info">
                                                <div class="prod-meta">
                                                    <span class="prod-cat">Exclusive Bengali Collection</span>
                                                    <span class="prod-rate">★ 4.6</span>
                                                </div>
                                                <h5 class="prod-name">
                                                    <a href="product-detail.html">Jaal Embroidered Chandery Silk Suit -
                                                        Pink</a>
                                                </h5>
                                                <div class="prod-price">
                                                    <span class="price-now">₹8,299</span>
                                                    <span class="price-old">₹9,999</span>
                                                    <span class="price-off">17% OFF</span>
                                                </div>
                                                <p class="prod-save">You save ₹1,700</p>
                                                <div class="prod-btns">
                                                    <button type="button" data-id="DVC012"
                                                        data-name="Jaal Embroidered Chandery Silk Suit - Pink"
                                                        data-toast-title="Added to Cart"
                                                        data-toast-text="Jaal Embroidered Chandery Silk Suit - Pink has been added to your cart."
                                                        data-toast-type="success" class="btn btn-outline-black prod-cta">
                                                        Add to Cart
                                                    </button>
                                                    <a href="product-detail.html" class="btn btn-primary prod-cta">Buy
                                                        Now</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="swiper-slide">
                                        <div class="prod_cart">
                                            <div class="prod-img">
                                                <a href="product-detail.html" class="prod-link">
                                                    <img src="assets/images/new/oriza-img2_2_11zon.png"
                                                        alt="Embroidered Neck &amp; Banarsi Border Chandery Silk Suit - Blue"
                                                        loading="lazy" />
                                                    <img src="assets/images/new/oriza-img2h_1_11zon.png" alt=""
                                                        loading="lazy" />
                                                </a>
                                                <span class="prod-badge">New</span>
                                                <div class="prod-actions">
                                                    <button type="button" class="act-btn wish-btn" aria-label="Wishlist">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path
                                                                d="M12 20.5s-8-4.9-8-11A4.6 4.6 0 0112 6.8a4.6 4.6 0 018 2.7c0 6.1-8 11-8 11z" />
                                                        </svg>
                                                    </button>
                                                    <button type="button" class="act-btn" data-model=".product-view-pop">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" />
                                                            <circle cx="12" cy="12" r="3" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="prod-info">
                                                <div class="prod-meta">
                                                    <span class="prod-cat">Designer Bengali Suits</span>
                                                    <span class="prod-rate">★ 4.7</span>
                                                </div>
                                                <h5 class="prod-name">
                                                    <a href="product-detail.html">Embroidered Neck &amp; Banarsi Border
                                                        Chandery
                                                        Silk Suit - Blue</a>
                                                </h5>
                                                <div class="prod-price">
                                                    <span class="price-now">₹9,499</span>
                                                    <span class="price-old">₹11,499</span>
                                                    <span class="price-off">17% OFF</span>
                                                </div>
                                                <p class="prod-save">You save ₹2,000</p>
                                                <div class="prod-btns">
                                                    <button type="button" data-id="DVC020"
                                                        data-name="Embroidered Neck &amp; Banarsi Border Chandery Silk Suit - Blue"
                                                        data-toast-title="Added to Cart"
                                                        data-toast-text="Embroidered Neck &amp; Banarsi Border Chandery Silk Suit - Blue has been added to your cart."
                                                        data-toast-type="success" class="btn btn-outline-black prod-cta">
                                                        Add to Cart
                                                    </button>
                                                    <a href="product-detail.html" class="btn btn-primary prod-cta">Buy
                                                        Now</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-group">
                                <button type="button" class="TestimonialSlider-prev btn-prev" aria-label="Previous">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1024">
                                        <path fill="#ffff"
                                            d="M609.408 149.376L277.76 489.6a32 32 0 0 0 0 44.672l331.648 340.352a29.12 29.12 0 0 0 41.728 0a30.59 30.59 0 0 0 0-42.752L339.264 511.936l311.872-319.872a30.59 30.59 0 0 0 0-42.688a29.12 29.12 0 0 0-41.728 0">
                                        </path>
                                    </svg>
                                </button>
                                <button type="button" class="TestimonialSlider-next btn-next" aria-label="Next">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1024">
                                        <path fill="#ffff"
                                            d="M609.408 149.376L277.76 489.6a32 32 0 0 0 0 44.672l331.648 340.352a29.12 29.12 0 0 0 41.728 0a30.59 30.59 0 0 0 0-42.752L339.264 511.936l311.872-319.872a30.59 30.59 0 0 0 0-42.688a29.12 29.12 0 0 0-41.728 0">
                                        </path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- ================= TAB 6 : ALL SUITS COLLECTION ================= -->
                    <div class="tabs" data-tab="6">
                        <div class="swiper-wrap">
                            <div class="swiper fourSlider" data-mob="2" data-sm="2" data-lg="3" data-xl="4">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <div class="prod_cart">
                                            <div class="prod-img">
                                                <a href="product-detail.html" class="prod-link">
                                                    <img src="assets/images/new/arrival1_9_11zon.png"
                                                        alt="All-over Knot Work Chinon Silk Suit - Sap Green"
                                                        loading="lazy" />
                                                    <img src="assets/images/new/arrival1h_8_11zon.png" alt=""
                                                        loading="lazy" />
                                                </a>
                                                <span class="prod-badge">New</span>
                                                <div class="prod-actions">
                                                    <button type="button" class="act-btn wish-btn" aria-label="Wishlist">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path
                                                                d="M12 20.5s-8-4.9-8-11A4.6 4.6 0 0112 6.8a4.6 4.6 0 018 2.7c0 6.1-8 11-8 11z" />
                                                        </svg>
                                                    </button>
                                                    <button type="button" class="act-btn" data-model=".product-view-pop">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" />
                                                            <circle cx="12" cy="12" r="3" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="prod-info">
                                                <div class="prod-meta">
                                                    <span class="prod-cat">All Unstitched Suits</span>
                                                    <span class="prod-rate">★ 4.8</span>
                                                </div>
                                                <h5 class="prod-name">
                                                    <a href="product-detail.html">All-over Knot Work Chinon Silk Suit -
                                                        Sap
                                                        Green</a>
                                                </h5>
                                                <div class="prod-price">
                                                    <span class="price-now">₹2,895</span>
                                                </div>
                                                <div class="prod-btns">
                                                    <button type="button" data-id="DVC032"
                                                        data-name="All-over Knot Work Chinon Silk Suit - Sap Green"
                                                        data-toast-title="Added to Cart"
                                                        data-toast-text="All-over Knot Work Chinon Silk Suit - Sap Green has been added to your cart."
                                                        data-toast-type="success" class="btn btn-outline-black prod-cta">
                                                        Add to Cart
                                                    </button>
                                                    <a href="product-detail.html" class="btn btn-primary prod-cta">Buy
                                                        Now</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="swiper-slide">
                                        <div class="prod_cart">
                                            <div class="prod-img">
                                                <a href="product-detail.html" class="prod-link">
                                                    <img src="assets/images/new/oriza-img2_2_11zon.png"
                                                        alt="Minimal Chikankari 2-Piece Unstitched Set - Off White"
                                                        loading="lazy" />
                                                    <img src="assets/images/new/oriza-img2h_1_11zon.png" alt=""
                                                        loading="lazy" />
                                                </a>
                                                <span class="prod-badge">New</span>
                                                <div class="prod-actions">
                                                    <button type="button" class="act-btn wish-btn" aria-label="Wishlist">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path
                                                                d="M12 20.5s-8-4.9-8-11A4.6 4.6 0 0112 6.8a4.6 4.6 0 018 2.7c0 6.1-8 11-8 11z" />
                                                        </svg>
                                                    </button>
                                                    <button type="button" class="act-btn" data-model=".product-view-pop">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" />
                                                            <circle cx="12" cy="12" r="3" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="prod-info">
                                                <div class="prod-meta">
                                                    <span class="prod-cat">2-Piece Suit Sets</span>
                                                    <span class="prod-rate">★ 4.7</span>
                                                </div>
                                                <h5 class="prod-name">
                                                    <a href="product-detail.html">Minimal Chikankari 2-Piece Unstitched
                                                        Set - Off
                                                        White</a>
                                                </h5>
                                                <div class="prod-price">
                                                    <span class="price-now">₹2,999</span>
                                                    <span class="price-old">₹3,749</span>
                                                    <span class="price-off">20% OFF</span>
                                                </div>
                                                <p class="prod-save">You save ₹750</p>
                                                <div class="prod-btns">
                                                    <button type="button" data-id="SKU-C62"
                                                        data-name="Minimal Chikankari 2-Piece Unstitched Set - Off White"
                                                        data-toast-title="Added to Cart"
                                                        data-toast-text="Minimal Chikankari 2-Piece Unstitched Set - Off White has been added to your cart."
                                                        data-toast-type="success" class="btn btn-outline-black prod-cta">
                                                        Add to Cart
                                                    </button>
                                                    <a href="product-detail.html" class="btn btn-primary prod-cta">Buy
                                                        Now</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="swiper-slide">
                                        <div class="prod_cart">
                                            <div class="prod-img">
                                                <a href="product-detail.html" class="prod-link">
                                                    <img src="assets/images/new/new1_10_11zon.png"
                                                        alt="Bandhini on Banarsi Modal Silk 3-Piece Suit - Maroon"
                                                        loading="lazy" />
                                                    <img src="assets/images/new/new1h_9_11zon.png" alt="" loading="lazy" />
                                                </a>
                                                <span class="prod-badge">New</span>
                                                <div class="prod-actions">
                                                    <button type="button" class="act-btn wish-btn" aria-label="Wishlist">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path
                                                                d="M12 20.5s-8-4.9-8-11A4.6 4.6 0 0112 6.8a4.6 4.6 0 018 2.7c0 6.1-8 11-8 11z" />
                                                        </svg>
                                                    </button>
                                                    <button type="button" class="act-btn" data-model=".product-view-pop">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" />
                                                            <circle cx="12" cy="12" r="3" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="prod-info">
                                                <div class="prod-meta">
                                                    <span class="prod-cat">3-Piece Suit Sets</span>
                                                    <span class="prod-rate">★ 4.9</span>
                                                </div>
                                                <h5 class="prod-name">
                                                    <a href="product-detail.html">Bandhini on Banarsi Modal Silk 3-Piece
                                                        Suit -
                                                        Maroon</a>
                                                </h5>
                                                <div class="prod-price">
                                                    <span class="price-now">₹6,595</span>
                                                </div>
                                                <div class="prod-btns">
                                                    <button type="button" data-id="DVC049"
                                                        data-name="Bandhini on Banarsi Modal Silk 3-Piece Suit - Maroon"
                                                        data-toast-title="Added to Cart"
                                                        data-toast-text="Bandhini on Banarsi Modal Silk 3-Piece Suit - Maroon has been added to your cart."
                                                        data-toast-type="success" class="btn btn-outline-black prod-cta">
                                                        Add to Cart
                                                    </button>
                                                    <a href="product-detail.html" class="btn btn-primary prod-cta">Buy
                                                        Now</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="swiper-slide">
                                        <div class="prod_cart">
                                            <div class="prod-img">
                                                <a href="product-detail.html" class="prod-link">
                                                    <img src="assets/images/new/all-type1.png"
                                                        alt="Banarsi Silk Designer Suit with Dupatta - Purple"
                                                        loading="lazy" />
                                                    <img src="assets/images/new/all-type1-h.png" alt="" loading="lazy" />
                                                </a>
                                                <span class="prod-badge">New</span>
                                                <div class="prod-actions">
                                                    <button type="button" class="act-btn wish-btn" aria-label="Wishlist">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path
                                                                d="M12 20.5s-8-4.9-8-11A4.6 4.6 0 0112 6.8a4.6 4.6 0 018 2.7c0 6.1-8 11-8 11z" />
                                                        </svg>
                                                    </button>
                                                    <button type="button" class="act-btn" data-model=".product-view-pop">
                                                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                                            stroke-linejoin="round">
                                                            <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" />
                                                            <circle cx="12" cy="12" r="3" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="prod-info">
                                                <div class="prod-meta">
                                                    <span class="prod-cat">Suit Sets with Dupatta</span>
                                                    <span class="prod-rate">★ 4.8</span>
                                                </div>
                                                <h5 class="prod-name">
                                                    <a href="product-detail.html">Banarsi Silk Designer Suit with
                                                        Dupatta -
                                                        Purple</a>
                                                </h5>
                                                <div class="prod-price">
                                                    <span class="price-now">₹7,499</span>
                                                    <span class="price-old">₹8,999</span>
                                                    <span class="price-off">17% OFF</span>
                                                </div>
                                                <p class="prod-save">You save ₹1,500</p>
                                                <div class="prod-btns">
                                                    <button type="button" data-id="DVC038"
                                                        data-name="Banarsi Silk Designer Suit with Dupatta - Purple"
                                                        data-toast-title="Added to Cart"
                                                        data-toast-text="Banarsi Silk Designer Suit with Dupatta - Purple has been added to your cart."
                                                        data-toast-type="success" class="btn btn-outline-black prod-cta">
                                                        Add to Cart
                                                    </button>
                                                    <a href="product-detail.html" class="btn btn-primary prod-cta">Buy
                                                        Now</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-group">
                                <button type="button" class="TestimonialSlider-prev btn-prev" aria-label="Previous">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1024">
                                        <path fill="#ffff"
                                            d="M609.408 149.376L277.76 489.6a32 32 0 0 0 0 44.672l331.648 340.352a29.12 29.12 0 0 0 41.728 0a30.59 30.59 0 0 0 0-42.752L339.264 511.936l311.872-319.872a30.59 30.59 0 0 0 0-42.688a29.12 29.12 0 0 0-41.728 0">
                                        </path>
                                    </svg>
                                </button>
                                <button type="button" class="TestimonialSlider-next btn-next" aria-label="Next">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1024">
                                        <path fill="#ffff"
                                            d="M609.408 149.376L277.76 489.6a32 32 0 0 0 0 44.672l331.648 340.352a29.12 29.12 0 0 0 41.728 0a30.59 30.59 0 0 0 0-42.752L339.264 511.936l311.872-319.872a30.59 30.59 0 0 0 0-42.688a29.12 29.12 0 0 0-41.728 0">
                                        </path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="arrivals-cta">
                    <a href="all-product-listing.html?collection=new-arrival" class="btn btn-outline-black">View All New
                        Arrivals</a>
                </div>
            </div>
        </section>

        <section class="product-secD texture">
            <div class="container">
                <div class="heading">
                    <span>Picked by You</span>
                    <h3>Still on Your <span>Mind?</span></h3>
                    <p>
                        Revisit the handcrafted suits that caught your eye, from Lucknowi
                        chikankari to Jaipur block prints and Bengali kaantha work.
                    </p>
                </div>

                <div class="swiper-wrap">
                    <div class="swiper fourSlider" data-mob="2" data-sm="2" data-lg="3" data-xl="4">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="prod_cart">
                                    <div class="prod-img">
                                        <a href="product-detail.html" class="prod-link">
                                            <img src="assets/images/new/all-type1.png"
                                                alt="Hand Embroidered Chikankari 3-Piece Unstitched Suit - White"
                                                loading="lazy" />
                                            <img src="assets/images/new/all-type1-h.png" alt="" loading="lazy" />
                                        </a>
                                        <span class="prod-badge">Bestseller</span>
                                        <div class="prod-actions">
                                            <button type="button" class="act-btn wish-btn" aria-label="Wishlist">
                                                <i class="fa-regular fa-heart"></i>
                                            </button>
                                            <button type="button" class="act-btn quick-btn" data-model=".product-view-pop">
                                                <i class="fa-regular fa-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="prod-info">
                                        <div class="prod-meta">
                                            <span class="prod-cat">Traditional Lucknowi Chikankari</span>
                                            <span class="prod-rate"><i class="fa-solid fa-star"></i> 4.8</span>
                                        </div>
                                        <h5 class="prod-name">
                                            <a href="product-detail.html">Hand Embroidered Chikankari 3-Piece Unstitched
                                                Suit -
                                                White</a>
                                        </h5>
                                        <div class="prod-price">
                                            <span class="price-now">₹6,499</span>
                                            <span class="price-old">₹7,999</span>
                                            <span class="price-off">19% OFF</span>
                                        </div>
                                        <p class="prod-save">You save ₹1,500</p>
                                        <div class="prod-btns">
                                            <button type="button" data-id="SKU-C1"
                                                data-name="Hand Embroidered Chikankari 3-Piece Unstitched Suit - White"
                                                data-toast-title="Added to Cart"
                                                data-toast-text="Hand Embroidered Chikankari 3-Piece Unstitched Suit - White has been added to your cart."
                                                data-toast-type="success" class="btn btn-outline-black prod-cta">
                                                Add to Cart
                                            </button>
                                            <a href="product-detail.html" class="btn btn-primary prod-cta">Buy Now</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="prod_cart">
                                    <div class="prod-img">
                                        <a href="product-detail.html" class="prod-link">
                                            <img src="assets/images/new/arrival1_9_11zon.png"
                                                alt="White-on-White Chikankari 2-Piece Unstitched Set - Ivory"
                                                loading="lazy" />
                                            <img src="assets/images/new/arrival1h_8_11zon.png" alt="" loading="lazy" />
                                        </a>
                                        <span class="prod-badge">New</span>
                                        <div class="prod-actions">
                                            <button type="button" class="act-btn wish-btn" aria-label="Wishlist">
                                                <i class="fa-regular fa-heart"></i>
                                            </button>
                                            <button type="button" class="act-btn quick-btn" data-model=".product-view-pop">
                                                <i class="fa-regular fa-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="prod-info">
                                        <div class="prod-meta">
                                            <span class="prod-cat">White-on-White Collection</span>
                                            <span class="prod-rate"><i class="fa-solid fa-star"></i> 4.8</span>
                                        </div>
                                        <h5 class="prod-name">
                                            <a href="product-detail.html">White-on-White Chikankari 2-Piece Unstitched
                                                Set -
                                                Ivory</a>
                                        </h5>
                                        <div class="prod-price">
                                            <span class="price-now">₹3,499</span>
                                            <span class="price-old">₹4,499</span>
                                            <span class="price-off">22% OFF</span>
                                        </div>
                                        <p class="prod-save">You save ₹1,000</p>
                                        <div class="prod-btns">
                                            <button type="button" data-id="SKU-C12"
                                                data-name="White-on-White Chikankari 2-Piece Unstitched Set - Ivory"
                                                data-toast-title="Added to Cart"
                                                data-toast-text="White-on-White Chikankari 2-Piece Unstitched Set - Ivory has been added to your cart."
                                                data-toast-type="success" class="btn btn-outline-black prod-cta">
                                                Add to Cart
                                            </button>
                                            <a href="product-detail.html" class="btn btn-primary prod-cta">Buy Now</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="prod_cart">
                                    <div class="prod-img">
                                        <a href="product-detail.html" class="prod-link">
                                            <img src="assets/images/new/timeless1.png"
                                                alt="Designer Zari Chikankari 3-Piece Unstitched Suit - Wine"
                                                loading="lazy" />
                                            <img src="assets/images/new/timeless1-h.png" alt="" loading="lazy" />
                                        </a>
                                        <span class="prod-badge">New</span>
                                        <div class="prod-actions">
                                            <button type="button" class="act-btn wish-btn" aria-label="Wishlist">
                                                <i class="fa-regular fa-heart"></i>
                                            </button>
                                            <button type="button" class="act-btn quick-btn" data-model=".product-view-pop">
                                                <i class="fa-regular fa-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="prod-info">
                                        <div class="prod-meta">
                                            <span class="prod-cat">Designer Chikankari Suits</span>
                                            <span class="prod-rate"><i class="fa-solid fa-star"></i> 4.8</span>
                                        </div>
                                        <h5 class="prod-name">
                                            <a href="product-detail.html">Designer Zari Chikankari 3-Piece Unstitched
                                                Suit -
                                                Wine</a>
                                        </h5>
                                        <div class="prod-price">
                                            <span class="price-now">₹12,499</span>
                                            <span class="price-old">₹14,999</span>
                                            <span class="price-off">17% OFF</span>
                                        </div>
                                        <p class="prod-save">You save ₹2,500</p>
                                        <div class="prod-btns">
                                            <button type="button" data-id="SKU-C7"
                                                data-name="Designer Zari Chikankari 3-Piece Unstitched Suit - Wine"
                                                data-toast-title="Added to Cart"
                                                data-toast-text="Designer Zari Chikankari 3-Piece Unstitched Suit - Wine has been added to your cart."
                                                data-toast-type="success" class="btn btn-outline-black prod-cta">
                                                Add to Cart
                                            </button>
                                            <a href="product-detail.html" class="btn btn-primary prod-cta">Buy Now</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="prod_cart">
                                    <div class="prod-img">
                                        <a href="product-detail.html" class="prod-link">
                                            <img src="assets/images/new/jaipuri1.png"
                                                alt="Hand Block Print Cotton 3-Piece Unstitched Suit - Indigo"
                                                loading="lazy" />
                                            <img src="assets/images/new/jaipuri1-h.png" alt="" loading="lazy" />
                                        </a>
                                        <span class="prod-badge">25% OFF</span>
                                        <div class="prod-actions">
                                            <button type="button" class="act-btn wish-btn" aria-label="Wishlist">
                                                <i class="fa-regular fa-heart"></i>
                                            </button>
                                            <button type="button" class="act-btn quick-btn" data-model=".product-view-pop">
                                                <i class="fa-regular fa-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="prod-info">
                                        <div class="prod-meta">
                                            <span class="prod-cat">Traditional Jaipur Hand Block Prints</span>
                                            <span class="prod-rate"><i class="fa-solid fa-star"></i> 4.8</span>
                                        </div>
                                        <h5 class="prod-name">
                                            <a href="product-detail.html">Hand Block Print Cotton 3-Piece Unstitched
                                                Suit -
                                                Indigo</a>
                                        </h5>
                                        <div class="prod-price">
                                            <span class="price-now">₹4,499</span>
                                            <span class="price-old">₹5,999</span>
                                        </div>
                                        <p class="prod-save">You save ₹1,500</p>
                                        <div class="prod-btns">
                                            <button type="button" data-id="SKU-C9"
                                                data-name="Hand Block Print Cotton 3-Piece Unstitched Suit - Indigo"
                                                data-toast-title="Added to Cart"
                                                data-toast-text="Hand Block Print Cotton 3-Piece Unstitched Suit - Indigo has been added to your cart."
                                                data-toast-type="success" class="btn btn-outline-black prod-cta">
                                                Add to Cart
                                            </button>
                                            <a href="product-detail.html" class="btn btn-primary prod-cta">Buy Now</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="prod_cart">
                                    <div class="prod-img">
                                        <a href="product-detail.html" class="prod-link">
                                            <img src="assets/images/new/best-img3_18_11zon.png"
                                                alt="Designer Gujarati Print 3-Piece Unstitched Suit - Black"
                                                loading="lazy" />
                                            <img src="assets/images/new/best-img-3h_17_11zon.png" alt="" loading="lazy" />
                                        </a>
                                        <span class="prod-badge">Bestseller</span>
                                        <div class="prod-actions">
                                            <button type="button" class="act-btn wish-btn" aria-label="Wishlist">
                                                <i class="fa-regular fa-heart"></i>
                                            </button>
                                            <button type="button" class="act-btn quick-btn" data-model=".product-view-pop">
                                                <i class="fa-regular fa-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="prod-info">
                                        <div class="prod-meta">
                                            <span class="prod-cat">Designer Gujarati Suits</span>
                                            <span class="prod-rate"><i class="fa-solid fa-star"></i> 4.9</span>
                                        </div>
                                        <h5 class="prod-name">
                                            <a href="product-detail.html">Designer Gujarati Print 3-Piece Unstitched
                                                Suit -
                                                Black</a>
                                        </h5>
                                        <div class="prod-price">
                                            <span class="price-now">₹11,499</span>
                                            <span class="price-old">₹13,999</span>
                                            <span class="price-off">18% OFF</span>
                                        </div>
                                        <p class="prod-save">You save ₹2,500</p>
                                        <div class="prod-btns">
                                            <button type="button" data-id="SKU-C3"
                                                data-name="Designer Gujarati Print 3-Piece Unstitched Suit - Black"
                                                data-toast-title="Added to Cart"
                                                data-toast-text="Designer Gujarati Print 3-Piece Unstitched Suit - Black has been added to your cart."
                                                data-toast-type="success" class="btn btn-outline-black prod-cta">
                                                Add to Cart
                                            </button>
                                            <a href="product-detail.html" class="btn btn-primary prod-cta">Buy Now</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="prod_cart">
                                    <div class="prod-img">
                                        <a href="product-detail.html" class="prod-link">
                                            <img src="assets/images/new/arrival2_7_11zon.png"
                                                alt="Chanderi Regional Print Unstitched Suit with Dupatta - Peach"
                                                loading="lazy" />
                                            <img src="assets/images/new/arrival2h_6_11zon.png" alt="" loading="lazy" />
                                        </a>
                                        <span class="prod-badge">New</span>
                                        <div class="prod-actions">
                                            <button type="button" class="act-btn wish-btn" aria-label="Wishlist">
                                                <i class="fa-regular fa-heart"></i>
                                            </button>
                                            <button type="button" class="act-btn quick-btn" data-model=".product-view-pop">
                                                <i class="fa-regular fa-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="prod-info">
                                        <div class="prod-meta">
                                            <span class="prod-cat">Traditional Regional Prints</span>
                                            <span class="prod-rate"><i class="fa-solid fa-star"></i> 4.7</span>
                                        </div>
                                        <h5 class="prod-name">
                                            <a href="product-detail.html">Chanderi Regional Print Unstitched Suit with
                                                Dupatta
                                                - Peach</a>
                                        </h5>
                                        <div class="prod-price">
                                            <span class="price-now">₹4,799</span>
                                            <span class="price-old">₹5,999</span>
                                            <span class="price-off">20% OFF</span>
                                        </div>
                                        <p class="prod-save">You save ₹1,200</p>
                                        <div class="prod-btns">
                                            <button type="button" data-id="SKU-C13"
                                                data-name="Chanderi Regional Print Unstitched Suit with Dupatta - Peach"
                                                data-toast-title="Added to Cart"
                                                data-toast-text="Chanderi Regional Print Unstitched Suit with Dupatta - Peach has been added to your cart."
                                                data-toast-type="success" class="btn btn-outline-black prod-cta">
                                                Add to Cart
                                            </button>
                                            <a href="product-detail.html" class="btn btn-primary prod-cta">Buy Now</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="prod_cart">
                                    <div class="prod-img">
                                        <a href="product-detail.html" class="prod-link">
                                            <img src="assets/images/new/trad1.png"
                                                alt="Kaantha Work Russian Silk Suit - Pink" loading="lazy" />
                                            <img src="assets/images/new/trad1-h.png" alt="" loading="lazy" />
                                        </a>
                                        <span class="prod-badge">20% OFF</span>
                                        <div class="prod-actions">
                                            <button type="button" class="act-btn wish-btn" aria-label="Wishlist">
                                                <i class="fa-regular fa-heart"></i>
                                            </button>
                                            <button type="button" class="act-btn quick-btn" data-model=".product-view-pop">
                                                <i class="fa-regular fa-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="prod-info">
                                        <div class="prod-meta">
                                            <span class="prod-cat">Traditional Bengali Textiles</span>
                                            <span class="prod-rate"><i class="fa-solid fa-star"></i> 4.7</span>
                                        </div>
                                        <h5 class="prod-name">
                                            <a href="product-detail.html">Kaantha Work Russian Silk Suit - Pink</a>
                                        </h5>
                                        <div class="prod-price">
                                            <span class="price-now">₹2,999</span>
                                            <span class="price-old">₹3,749</span>
                                        </div>
                                        <p class="prod-save">You save ₹750</p>
                                        <div class="prod-btns">
                                            <button type="button" data-id="SKU-C10"
                                                data-name="Kaantha Work Russian Silk Suit - Pink"
                                                data-toast-title="Added to Cart"
                                                data-toast-text="Kaantha Work Russian Silk Suit - Pink has been added to your cart."
                                                data-toast-type="success" class="btn btn-outline-black prod-cta">
                                                Add to Cart
                                            </button>
                                            <a href="product-detail.html" class="btn btn-primary prod-cta">Buy Now</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="prod_cart">
                                    <div class="prod-img">
                                        <a href="product-detail.html" class="prod-link">
                                            <img src="assets/images/new/new4_4_11zon.png"
                                                alt="Jaal Embroidered Chandery Silk Suit - Pink" loading="lazy" />
                                            <img src="assets/images/new/new4h_3_11zon.png" alt="" loading="lazy" />
                                        </a>
                                        <span class="prod-badge">New</span>
                                        <div class="prod-actions">
                                            <button type="button" class="act-btn wish-btn" aria-label="Wishlist">
                                                <i class="fa-regular fa-heart"></i>
                                            </button>
                                            <button type="button" class="act-btn quick-btn" data-model=".product-view-pop">
                                                <i class="fa-regular fa-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="prod-info">
                                        <div class="prod-meta">
                                            <span class="prod-cat">Exclusive Bengali Collection</span>
                                            <span class="prod-rate"><i class="fa-solid fa-star"></i> 4.7</span>
                                        </div>
                                        <h5 class="prod-name">
                                            <a href="product-detail.html">Jaal Embroidered Chandery Silk Suit - Pink</a>
                                        </h5>
                                        <div class="prod-price">
                                            <span class="price-now">₹9,799</span>
                                            <span class="price-old">₹11,999</span>
                                            <span class="price-off">18% OFF</span>
                                        </div>
                                        <p class="prod-save">You save ₹2,200</p>
                                        <div class="prod-btns">
                                            <button type="button" data-id="SKU-C18"
                                                data-name="Jaal Embroidered Chandery Silk Suit - Pink"
                                                data-toast-title="Added to Cart"
                                                data-toast-text="Jaal Embroidered Chandery Silk Suit - Pink has been added to your cart."
                                                data-toast-type="success" class="btn btn-outline-black prod-cta">
                                                Add to Cart
                                            </button>
                                            <a href="product-detail.html" class="btn btn-primary prod-cta">Buy Now</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="swiper-group">
                        <button type="button" class="TestimonialSlider-prev btn-prev" aria-label="Previous">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1024">
                                <path fill="#ffff"
                                    d="M609.408 149.376L277.76 489.6a32 32 0 0 0 0 44.672l331.648 340.352a29.12 29.12 0 0 0 41.728 0a30.59 30.59 0 0 0 0-42.752L339.264 511.936l311.872-319.872a30.59 30.59 0 0 0 0-42.688a29.12 29.12 0 0 0-41.728 0">
                                </path>
                            </svg>
                        </button>
                        <button type="button" class="TestimonialSlider-next btn-next" aria-label="Next">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1024">
                                <path fill="#ffff"
                                    d="M609.408 149.376L277.76 489.6a32 32 0 0 0 0 44.672l331.648 340.352a29.12 29.12 0 0 0 41.728 0a30.59 30.59 0 0 0 0-42.752L339.264 511.936l311.872-319.872a30.59 30.59 0 0 0 0-42.688a29.12 29.12 0 0 0-41.728 0">
                                </path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <section class="home-secJ">
            <div class="container">
                <div class="heading">
                    <span>Behind the Beauty</span>
                    <h3>A Closer Look at <span>the Craft</span></h3>
                    <i class="orn" aria-hidden="true"></i>
                    <p>
                        Born in the lanes of Lucknow, Chikankari is stitched by hand on
                        fine cotton, mul and georgette. Here are the stitches behind every
                        suit.
                    </p>
                </div>

                <div class="swiper-wrap">
                    <div class="swiper fourSlider" data-mob="1.5" data-sm="2.5" data-lg="3.3" data-xl="4">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="craft-item">
                                    <div class="craft-hoop">
                                        <div class="craft-media">
                                            <span class="knob" aria-hidden="true"></span>
                                            <div class="craft-img">
                                                <img src="assets/images/new/closer1.png"
                                                    alt="Tepchi stitch on a hand-embroidered Chikankari suit"
                                                    loading="lazy" />
                                            </div>
                                            <span class="craft-no">01</span>
                                        </div>
                                    </div>
                                    <div class="craft-cap">
                                        <small>Hand Embroidered</small>
                                        <h4>Tepchi: The Foundation Stitch</h4>
                                        <p>
                                            A fine running stitch worked on the surface, the first
                                            step of most Chikankari motifs.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="craft-item">
                                    <div class="craft-hoop">
                                        <div class="craft-media">
                                            <span class="knob" aria-hidden="true"></span>
                                            <div class="craft-img">
                                                <img src="assets/images/new/closer2.png"
                                                    alt="Bakhiya shadow work on a Chikankari suit" loading="lazy" />
                                            </div>
                                            <span class="craft-no">02</span>
                                        </div>
                                    </div>
                                    <div class="craft-cap">
                                        <small>Bakhiya</small>
                                        <h4>Shadow Work</h4>
                                        <p>
                                            Stitched on the reverse side so a soft, shadowy outline
                                            shows through on the front.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="craft-item">
                                    <div class="craft-hoop">
                                        <div class="craft-media">
                                            <span class="knob" aria-hidden="true"></span>
                                            <div class="craft-img">
                                                <img src="assets/images/new/closer3.png"
                                                    alt="Jaali work on a Chikankari suit" loading="lazy" />
                                            </div>
                                            <span class="craft-no">03</span>
                                        </div>
                                    </div>
                                    <div class="craft-cap">
                                        <small>Jaali Work</small>
                                        <h4>The Lace-Like Net</h4>
                                        <p>
                                            Fabric threads are gently drawn apart, never cut, to
                                            form tiny net-like openings.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="craft-item">
                                    <div class="craft-hoop">
                                        <div class="craft-media">
                                            <span class="knob" aria-hidden="true"></span>
                                            <div class="craft-img">
                                                <img src="assets/images/new/closer4.png"
                                                    alt="Murri and Phanda knot stitches forming flower centres"
                                                    loading="lazy" />
                                            </div>
                                            <span class="craft-no">04</span>
                                        </div>
                                    </div>
                                    <div class="craft-cap">
                                        <small>Murri &amp; Phanda</small>
                                        <h4>Tiny Knots, Big Detail</h4>
                                        <p>
                                            Grain-shaped knots that form the centres of flowers and
                                            give the motifs their texture.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="craft-item">
                                    <div class="craft-hoop">
                                        <div class="craft-media">
                                            <span class="knob" aria-hidden="true"></span>
                                            <div class="craft-img">
                                                <img src="assets/images/new/closer5.png"
                                                    alt="Mukaish work shimmer on a Lucknowi suit" loading="lazy" />
                                            </div>
                                            <span class="craft-no">05</span>
                                        </div>
                                    </div>
                                    <div class="craft-cap">
                                        <small>Mukaish Work</small>
                                        <h4>A Soft Metallic Sparkle</h4>
                                        <p>
                                            Fine metal wire twisted into the fabric, a Lucknow
                                            speciality for festive and occasion wear.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="swiper-group">
                        <button type="button" class="btn-prev" aria-label="Previous">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M15 5l-7 7 7 7" />
                            </svg>
                        </button>
                        <button type="button" class="btn-next" aria-label="Next">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="craft-foot">
                    <p class="craft-quote">
                        From the block-printed outline to the final wash, every suit
                        passes <br />
                        through many skilled hands.
                    </p>
                    <a href="all-product-listing.html" class="btn btn-outline-black">Shop Chikankari Suits</a>
                </div>
            </div>
        </section>

        <section class="home-secK texture">
            <div class="container">
                <div class="heading">
                    <span>Why Orizaa</span>
                    <h3>The Values We <span>Stitch In</span></h3>
                    <p>
                        Every detail celebrates authentic craftsmanship, timeless beauty,
                        and effortless elegance.
                    </p>
                </div>

                <div class="swiper-wrap">
                    <div class="swiper fourSlider" data-mob="1.4" data-sm="2.4" data-lg="4" data-xl="4">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="val-card">
                                    <span class="val-icon">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 21V11a8 8 0 0116 0v10" />
                                            <path d="M8 21v-9a4 4 0 018 0v9" />
                                            <path d="M2 21h20" />
                                            <path d="M12 1.5v1.5" />
                                        </svg>
                                    </span>
                                    <h4>Lucknow Inspired</h4>
                                    <p>A timeless cultural influence.</p>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="val-card">
                                    <span class="val-icon">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="12" cy="12" r="2.2" />
                                            <path d="M12 9.8c-1.6-2.6-1.2-5.6 0-7 1.2 1.4 1.6 4.4 0 7z" />
                                            <path d="M12 14.2c1.6 2.6 1.2 5.6 0 7-1.2-1.4-1.6-4.4 0-7z" />
                                            <path d="M9.8 12c-2.6-1.6-5.6-1.2-7 0 1.4 1.2 4.4 1.6 7 0z" />
                                            <path d="M14.2 12c2.6 1.6 5.6 1.2 7 0-1.4-1.2-4.4-1.6-7 0z" />
                                        </svg>
                                    </span>
                                    <h4>Intricate Details</h4>
                                    <p>Beautiful embroidery and finishing.</p>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="val-card">
                                    <span class="val-icon">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M12 3a2 2 0 11-2 2" />
                                            <path d="M12 7v2" />
                                            <path d="M12 9l9 6.2a1 1 0 01-.6 1.8H3.6a1 1 0 01-.6-1.8L12 9z" />
                                        </svg>
                                    </span>
                                    <h4>Thoughtful Style</h4>
                                    <p>Elegant styles for every occasion.</p>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="val-card">
                                    <span class="val-icon">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path
                                                d="M12 20.5s-8-4.9-8-11A4.6 4.6 0 0112 6.8a4.6 4.6 0 018 2.7c0 6.1-8 11-8 11z" />
                                        </svg>
                                    </span>
                                    <h4>Made to Be Cherished</h4>
                                    <p>Pieces to treasure beyond a season.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="swiper-group">
                        <button type="button" class="TestimonialSlider-prev btn-prev" aria-label="Previous">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1024">
                                <path fill="#ffff"
                                    d="M609.408 149.376L277.76 489.6a32 32 0 0 0 0 44.672l331.648 340.352a29.12 29.12 0 0 0 41.728 0a30.59 30.59 0 0 0 0-42.752L339.264 511.936l311.872-319.872a30.59 30.59 0 0 0 0-42.688a29.12 29.12 0 0 0-41.728 0">
                                </path>
                            </svg>
                        </button>
                        <button type="button" class="TestimonialSlider-next btn-next" aria-label="Next">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1024">
                                <path fill="#ffff"
                                    d="M609.408 149.376L277.76 489.6a32 32 0 0 0 0 44.672l331.648 340.352a29.12 29.12 0 0 0 41.728 0a30.59 30.59 0 0 0 0-42.752L339.264 511.936l311.872-319.872a30.59 30.59 0 0 0 0-42.688a29.12 29.12 0 0 0-41.728 0">
                                </path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <section class="home-secL">
            <div class="container">
                <div class="heading">
                    <span>THE ORIZAA EXPERIENCE</span>
                    <h3>Loved for the <span>Little Details</span></h3>
                    <p>A little love from the women who wear Orizaa.</p>
                </div>

                <div class="swiper-wrap">
                    <div class="swiper fourSlider" data-mob="1.1" data-sm="2.2" data-lg="3" data-xl="3">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="rev-card">
                                    <span class="rev-quote"><i class="fas fa-quote-left" aria-hidden="true"></i></span>
                                    <div class="rev-stars" aria-label="Rating">
                                        <i class="fas fa-star" aria-hidden="true"></i>
                                        <i class="fas fa-star" aria-hidden="true"></i>
                                        <i class="fas fa-star" aria-hidden="true"></i>
                                        <i class="fas fa-star" aria-hidden="true"></i>
                                        <i class="fas fa-star" aria-hidden="true"></i>
                                    </div>
                                    <p class="rev-text">
                                        The chikankari work on my saree is so fine and delicate.
                                        The fabric feels soft, and I got compliments all evening
                                        at my cousin's wedding.
                                    </p>
                                    <div class="rev-user">
                                        <span class="rev-avatar">
                                            <b class="rev-letter">P</b>
                                            <img src="" alt="Priya Sharma" onerror="this.remove()" />
                                        </span>
                                        <div class="rev-info">
                                            <h4>Priya Sharma</h4>
                                            <span class="rev-sub">
                                                <i class="fas fa-check" aria-hidden="true"></i>
                                                <em>Verified Purchase</em>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="rev-card">
                                    <span class="rev-quote"><i class="fas fa-quote-left" aria-hidden="true"></i></span>
                                    <div class="rev-stars" aria-label="Rating">
                                        <i class="fas fa-star" aria-hidden="true"></i>
                                        <i class="fas fa-star" aria-hidden="true"></i>
                                        <i class="fas fa-star" aria-hidden="true"></i>
                                        <i class="fas fa-star" aria-hidden="true"></i>
                                        <i class="fas fa-star" aria-hidden="true"></i>
                                    </div>
                                    <p class="rev-text">
                                        Packaging was neat and the stitching is spotless. The
                                        colour looked exactly like the photos, and the fit was
                                        perfect without any alteration.
                                    </p>
                                    <div class="rev-user">
                                        <span class="rev-avatar">
                                            <b class="rev-letter">N</b>
                                            <img src="" alt="Neha Verma" onerror="this.remove()" />
                                        </span>
                                        <div class="rev-info">
                                            <h4>Neha Verma</h4>
                                            <span class="rev-sub">
                                                <i class="fas fa-check" aria-hidden="true"></i>
                                                <em>Verified Purchase</em>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="rev-card">
                                    <span class="rev-quote"><i class="fas fa-quote-left" aria-hidden="true"></i></span>
                                    <div class="rev-stars" aria-label="Rating">
                                        <i class="fas fa-star" aria-hidden="true"></i>
                                        <i class="fas fa-star" aria-hidden="true"></i>
                                        <i class="fas fa-star" aria-hidden="true"></i>
                                        <i class="fas fa-star" aria-hidden="true"></i>
                                        <i class="far fa-star" aria-hidden="true"></i>
                                    </div>
                                    <p class="rev-text">
                                        Lovely embroidery and very comfortable to wear all day.
                                        Delivery took a day longer than expected, but the quality
                                        made up for it.
                                    </p>
                                    <div class="rev-user">
                                        <span class="rev-avatar">
                                            <b class="rev-letter">A</b>
                                            <img src="" alt="Ayesha Khan" onerror="this.remove()" />
                                        </span>
                                        <div class="rev-info">
                                            <h4>Ayesha Khan</h4>
                                            <span class="rev-sub">
                                                <i class="fas fa-check" aria-hidden="true"></i>
                                                <em>Verified Purchase</em>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="swiper-group">
                        <button type="button" class="TestimonialSlider-prev btn-prev" aria-label="Previous">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1024">
                                <path fill="#ffff"
                                    d="M609.408 149.376L277.76 489.6a32 32 0 0 0 0 44.672l331.648 340.352a29.12 29.12 0 0 0 41.728 0a30.59 30.59 0 0 0 0-42.752L339.264 511.936l311.872-319.872a30.59 30.59 0 0 0 0-42.688a29.12 29.12 0 0 0-41.728 0">
                                </path>
                            </svg>
                        </button>
                        <button type="button" class="TestimonialSlider-next btn-next" aria-label="Next">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1024">
                                <path fill="#ffff"
                                    d="M609.408 149.376L277.76 489.6a32 32 0 0 0 0 44.672l331.648 340.352a29.12 29.12 0 0 0 41.728 0a30.59 30.59 0 0 0 0-42.752L339.264 511.936l311.872-319.872a30.59 30.59 0 0 0 0-42.688a29.12 29.12 0 0 0-41.728 0">
                                </path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <section class="home-secN texture">
            <div class="container">
                <div class="heading">
                    <h3>
                        <i class="fab fa-instagram heading-ico" aria-hidden="true"></i>
                        The Orizaa Journal
                    </h3>
                    <p>
                        Watch our latest reels: behind the scenes, store moments and
                        Chikankari styling ideas from Orizaa.
                    </p>
                </div>

                <div class="swiper-wrap">
                    <div class="swiper fourSlider" data-mob="1.4" data-sm="2.4" data-lg="4" data-xl="4">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="insta-card">
                                    <figure>
                                        <img src="assets/video/poster/reel1.png" alt="Welcome to the Orizaa store"
                                            loading="lazy" />
                                    </figure>
                                    <span class="insta-ico"><i class="fab fa-instagram" aria-hidden="true"></i></span>
                                    <div class="content-wrapper">
                                        <div class="left">
                                            <h4>Welcome to Orizaa</h4>
                                            <p>A warm hello from our Chikankari store.</p>
                                        </div>
                                        <div class="right">
                                            <button type="button" class="play-btn" data-video="assets/video/reel1.mp4"
                                                aria-label="Play"></button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="insta-card">
                                    <figure>
                                        <img src="assets/video/poster/reel2.png" alt="Orizaa at the exhibition"
                                            loading="lazy" />
                                    </figure>
                                    <span class="insta-ico"><i class="fab fa-instagram" aria-hidden="true"></i></span>
                                    <div class="content-wrapper">
                                        <div class="left">
                                            <h4>Orizaa at the Exhibition</h4>
                                            <p>Meet us and explore our latest collection.</p>
                                        </div>
                                        <div class="right">
                                            <button type="button" class="play-btn" data-video="assets/video/reel2.mp4"
                                                aria-label="Play"></button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="insta-card">
                                    <figure>
                                        <img src="assets/video/poster/reel3.png" alt="Styling a Chikankari suit"
                                            loading="lazy" />
                                    </figure>
                                    <span class="insta-ico"><i class="fab fa-instagram" aria-hidden="true"></i></span>
                                    <div class="content-wrapper">
                                        <div class="left">
                                            <h4>Styling a Chikankari Suit</h4>
                                            <p>Easy ideas to wear one suit set your way.</p>
                                        </div>
                                        <div class="right">
                                            <button type="button" class="play-btn" data-video="assets/video/reel3.mp4"
                                                aria-label="Play"></button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="insta-card">
                                    <figure>
                                        <img src="assets/video/poster/reel4.png" alt="Embroidery details up close"
                                            loading="lazy" />
                                    </figure>
                                    <span class="insta-ico"><i class="fab fa-instagram" aria-hidden="true"></i></span>
                                    <div class="content-wrapper">
                                        <div class="left">
                                            <h4>Details Up Close</h4>
                                            <p>A closer look at rich hand embroidery.</p>
                                        </div>
                                        <div class="right">
                                            <button type="button" class="play-btn" data-video="assets/video/reel4.mp4"
                                                aria-label="Play"></button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="insta-card">
                                    <figure>
                                        <img src="assets/video/poster/reel5.png" alt="Chikankari suit with dupatta"
                                            loading="lazy" />
                                    </figure>
                                    <span class="insta-ico"><i class="fab fa-instagram" aria-hidden="true"></i></span>
                                    <div class="content-wrapper">
                                        <div class="left">
                                            <h4>Suit Set with Dupatta</h4>
                                            <p>Soft Chikankari looks for everyday elegance.</p>
                                        </div>
                                        <div class="right">
                                            <button type="button" class="play-btn" data-video="assets/video/reel5.mp4"
                                                aria-label="Play"></button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="swiper-group">
                        <button type="button" class="btn-prev" aria-label="Previous">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M15 5l-7 7 7 7" />
                            </svg>
                        </button>
                        <button type="button" class="btn-next" aria-label="Next">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 5l7 7-7 7" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="insta-cta-wrap">
                    <a href="https://www.instagram.com/orizaa.style/" class="insta-cta" target="_blank"
                        rel="noopener">Follow @orizaa.instyle</a>
                </div>
            </div>
        </section>

        <section class="home-secM">
            <div class="container">
                <div class="news-box">
                    <div class="news-img">
                        <img src="assets/images/new/newslater.png" alt="" loading="lazy" onerror="this.remove()" />
                    </div>

                    <div class="news-content">
                        <div class="heading">
                            <span class="news-eyebrow">Newsletter</span>
                            <h3>A Little Elegance in Your Inbox</h3>
                            <p>
                                Be the first to discover new collections, exclusive offers and
                                the latest from Orizaa.
                            </p>
                        </div>

                        <form class="form" action="#" method="post">
                            <div class="news-row">
                                <div class="form-group">
                                    <input type="email" id="newsEmail" name="email" placeholder=" " required />
                                    <label for="newsEmail">Enter your email address</label>
                                </div>
                                <button type="submit" class="news-btn">
                                    Join the Orizaa List
                                </button>
                            </div>
                        </form>

                        <ul class="news-perks">
                            <li>New arrivals first</li>
                            <li>Members-only offers</li>
                            <li>Styling inspiration</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <section class="home-secS">
            <div class="container">
                <div class="heading">
                    <h3>Frequently Asked <span> Questions</span></h3>
                </div>

                <div class="accordion-wrapper">
                    <div class="accordion-item">
                        <button type="button" class="accordion-header">
                            <h4>What is Lucknowi Chikankari?</h4>
                            <span class="accordion-icon">+</span>
                        </button>
                        <div class="accordion-content">
                            <p>
                                Chikankari is a traditional hand embroidery from Lucknow,
                                worked with fine thread on soft fabrics like cotton, mulmul
                                and georgette. You can explore it in many styles, from classic
                                white-on-white to Mukaish, Zari, sequins and mirror work. Each
                                piece is stitched by skilled artisans, so no two outfits are
                                exactly alike.
                            </p>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <button type="button" class="accordion-header">
                            <h4>Are your suits stitched or unstitched?</h4>
                            <span class="accordion-icon">+</span>
                        </button>
                        <div class="accordion-content">
                            <p>
                                All our suits are unstitched, so you can get them tailored to
                                your own size and style. You do not need to pick a size while
                                ordering. Just take the fabric to your tailor.
                            </p>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <button type="button" class="accordion-header">
                            <h4>What is included in a suit set?</h4>
                            <span class="accordion-icon">+</span>
                        </button>
                        <div class="accordion-content">
                            <p>
                                Our 3-piece sets include an upper (kurta), a bottom and a
                                dupatta, with 2.5 metres of fabric for each piece. We also
                                offer 2-piece sets and suit sets with dupatta. You can browse
                                them all under
                                <a href="all-product-listing.html?category=all-suits-collection">All Suits
                                    Collection</a>.
                            </p>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <button type="button" class="accordion-header">
                            <h4>Which fabrics and styles do you offer?</h4>
                            <span class="accordion-icon">+</span>
                        </button>
                        <div class="accordion-content">
                            <p>
                                You will find cotton, mulmul, georgette, Chanderi, Banarasi
                                silk, Russian silk, Pashmina and more. Styles include Lucknowi
                                Chikankari, Jaipur block prints, Gujarati prints, Madhya
                                Pradesh regional prints and Bengali kaantha work. Use
                                <a href="category-listing.html">Shop by Collection</a> to
                                filter by occasion, pattern, work, fabric or price.
                            </p>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <button type="button" class="accordion-header">
                            <h4>How should I care for my embroidered outfit?</h4>
                            <span class="accordion-icon">+</span>
                        </button>
                        <div class="accordion-content">
                            <p>
                                Dry clean the outfit first. After that, you can gently hand
                                wash it separately in cold water with a mild detergent. Avoid
                                bleaching, soaking, scrubbing and wringing. Dry it in shade,
                                away from direct sunlight, and iron on low heat when needed.
                                For delicate and embellished pieces, dry cleaning is
                                recommended.
                            </p>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <button type="button" class="accordion-header">
                            <h4>Do you offer returns or exchanges?</h4>
                            <span class="accordion-icon">+</span>
                        </button>
                        <div class="accordion-content">
                            <p>
                                Our products are not eligible for return, exchange or refund.
                                As every suit is unstitched and handcrafted, please check the
                                fabric, colour and details carefully before ordering. You can
                                read the full policy on our
                                <a href="returns-exchange.html">Returns &amp; Exchange</a>
                                page.
                            </p>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <button type="button" class="accordion-header">
                            <h4>
                                Do you offer free shipping, and how can I track my order?
                            </h4>
                            <span class="accordion-icon">+</span>
                        </button>
                        <div class="accordion-content">
                            <p>
                                Yes, we offer free shipping across India. Once your order is
                                shipped, you will receive a tracking link by email and SMS.
                                You can also check your order status anytime on the
                                <a href="dashboard.html#tab-2">Track Order</a> page.
                            </p>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <button type="button" class="accordion-header">
                            <h4>How can I contact Orizaa?</h4>
                            <span class="accordion-icon">+</span>
                        </button>
                        <div class="accordion-content">
                            <p>
                                You can reach our team through the
                                <a href="contact.html">Contact</a> page. Please keep your
                                order details handy so we can help you faster.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

@endsection

