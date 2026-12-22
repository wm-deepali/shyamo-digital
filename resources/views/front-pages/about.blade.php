@extends('layouts.app')
@section('title', 'About Us | Orizaa in Style')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/sass/about/about.css') }}">
@endpush

@section('content')

  <section class="comman-banner">
    <!-- full background image -->
    <div class="banner-visual">
      <img src="{{ asset('assets/images/new/banner2.png') }}" alt="Lucknow heritage" />
      <div class="img-tag">
        <span class="tag-gem"></span>
        <span class="tag-text">
          <b>Inspired by Lucknow</b>
          <small>Heritage, made modern</small>
        </span>
      </div>
    </div>

    <div class="container">
      <ul class="crumb">
        <li><a href="index.html">Home</a></li>
        <li><i class="fa-solid fa-chevron-right"></i></li>
        <li class="current">About Us</li>
      </ul>

      <div class="banner-grid">
        <div class="banner-content">
          <span class="eyebrow">Our Story</span>
          <h1 class="banner-title">About Orizaa</h1>
          <p class="banner-desc">
            Inspired by the artistry of Lucknow, Orizaa brings heritage and
            contemporary elegance together in every unstitched set.
          </p>
        </div>
      </div>
    </div>
  </section>

  <section class="about-secA texture">
    <div class="container">
      <div class="about-hero">
        <div class="about-hero-text">
          <div class="heading">
            <span>Our Story</span>
            <h3>A Legacy of Elegance, <span>Woven for Today</span></h3>
            <p>
              Orizaa celebrates the timeless beauty of Lucknowi Chikankari
              through hand-embroidered unstitched sets, made by skilled
              artisans of Lucknow. Choose your fabric set, get it tailored
              exactly the way you love, and wear a piece of heritage that
              feels graceful, personal, and effortlessly beautiful.
            </p>
          </div>
          <div class="btn-group">
            <a href="#about-who" class="btn btn-primary"
              >Discover Our Story</a
            >
          </div>
        </div>

        <figure class="about-hero-img">
          <img
            src="{{ asset('assets/images/home/banner.webp') }}"
            alt="Orizaa Chikankari unstitched suit editorial"
          />
          <figcaption class="img-tag">
            <span class="tag-gem"></span>
            <span class="tag-text">
              <b>Inspired by Lucknow</b>
              <small>Heritage, made modern</small>
            </span>
          </figcaption>
        </figure>
      </div>

      <ul class="intro-stats">
        <li>
          <b class="countNum" data-num="25" data-num-icon="+">0+</b
          ><span>Years of Experience</span>
        </li>
        <li>
          <b class="countNum" data-num="120" data-num-icon="+">0+</b
          ><span>Curated Collections</span>
        </li>
        <li>
          <b class="countNum" data-num="10000" data-num-icon="+">0+</b
          ><span>Happy Customers</span>
        </li>
        <li>
          <b class="countNum" data-num="5000" data-num-icon="+">0+</b
          ><span>Celebrations Dressed</span>
        </li>
      </ul>
    </div>
  </section>

  <section class="about-secB" id="about-who">
    <div class="container">
      <div class="who-grid">
        <div class="who-media">
          <figure class="who-main">
            <img
              src="{{ asset('assets/images/new/model1.png') }}"
              alt="Lucknowi chikankari embroidery detail on unstitched fabric"
              loading="lazy"
            />
          </figure>
          <figure class="who-sub">
            <img
              src="{{ asset('assets/images/new/model1-c.png') }}"
              alt="Lucknow artisan hand embroidering chikankari"
              loading="lazy"
            />
          </figure>
          <span class="who-seal">
            <svg
              viewBox="0 0 80 40"
              fill="none"
              stroke="currentColor"
              stroke-width="1.2"
              aria-hidden="true"
            >
              <path d="M8 40V22a32 32 0 0164 0v18" />
              <path d="M20 40V24a20 20 0 0140 0v16" />
            </svg>
            <b>Lucknow</b>
            <small>City of Nawabs</small>
          </span>
        </div>

        <div class="who-text">
          <div class="heading">
            <span>Who We Are</span>
            <h3>
              Bringing Tradition <span>and Modern Style Together</span>
            </h3>
            <p>
              Orizaa is a Lucknow-inspired brand of hand-embroidered
              Chikankari unstitched sets, made for the way modern women love
              to dress. We believe heritage should not stay in the past. It
              should be tailored, worn, enjoyed and passed on.
            </p>
          </div>

          <blockquote class="who-quote">
            Tradition is not something we keep behind us. It is something we
            wear forward.
          </blockquote>

          <ul class="who-points">
            <li>Authentic Lucknowi hand embroidery</li>
            <li>Unstitched sets, tailored your way</li>
            <li>Designed for the modern woman</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <section class="about-secC">
    <figure class="phil-bg">
      <img src="{{ asset('assets/images/new/suit-banner.png') }}" alt="" loading="lazy" />
    </figure>

    <div class="container">
      <div class="phil-panel">
        <svg
          class="phil-ornament"
          viewBox="0 0 80 40"
          fill="none"
          stroke="currentColor"
          stroke-width="1"
          aria-hidden="true"
        >
          <path d="M8 40V22a32 32 0 0164 0v18" />
          <path d="M20 40V24a20 20 0 0140 0v16" />
        </svg>

        <div class="heading">
          <span>Our Philosophy</span>
          <h3>Style That Feels Personal</h3>
          <p>
            Fashion should feel like you. Every Orizaa unstitched set is
            chosen with care, so that once it is tailored, what you wear is
            comfortable, beautifully made and worth keeping for years.
          </p>
        </div>

        <ol class="phil-list">
          <li class="rise">
            <b>01</b>
            <h4>Thoughtful Design</h4>
            <p>
              Every motif and layout is considered, so it flatters once
              stitched to your measure.
            </p>
          </li>
          <li class="rise d2">
            <b>02</b>
            <h4>Timeless Elegance</h4>
            <p>
              We choose sets that stay graceful long after the season ends.
            </p>
          </li>
          <li class="rise d3">
            <b>03</b>
            <h4>Fabric and Quality</h4>
            <p>
              Soft mul cotton, georgette and kota, checked with care for
              all-day ease.
            </p>
          </li>
          <li class="rise d4">
            <b>04</b>
            <h4>Meaningful Craft</h4>
            <p>Handwork that carries the skill and story of its makers.</p>
          </li>
        </ol>
      </div>
    </div>
  </section>

  <section class="about-secD texture">
    <div class="container">
      <div class="saree-grid">
        <div class="saree-text">
          <div class="heading">
            <span>The Art of the Unstitched Set</span>
            <h3>Every Set <span>Tells a Story</span></h3>
            <p>
              An unstitched set is a canvas of fine fabric and hand
              embroidery, waiting to become yours. Choose the set you love,
              get it tailored your way, and wear tradition with effortless
              confidence.
            </p>
          </div>

          <ul class="saree-notes">
            <li>
              <h4>The Fabric</h4>
              <p>
                Mul cotton, georgette and kota that feel as good as they
                look.
              </p>
            </li>
            <li>
              <h4>The Embroidery</h4>
              <p>
                Shadow work, tepchi, murri and jaali, stitched by hand in
                Lucknow.
              </p>
            </li>
            <li>
              <h4>Tailored Your Way</h4>
              <p>
                Your neckline, your fit, your length, stitched exactly the
                way you like.
              </p>
            </li>
          </ul>

          <div class="btn-group">
            <a href="all-product-listing.html" class="btn btn-outline-black"
              >Explore the Collection</a
            >
          </div>
        </div>

        <div class="saree-media">
          <figure class="saree-a">
            <img
              src="{{ asset('assets/images/new/cat1.png') }}"
              alt="Chikankari Suits Unstitched Sets"
              loading="lazy"
            />
          </figure>
          <figure class="saree-b">
            <img
              src="{{ asset('assets/images/new/cat2.png') }}"
              alt="Chikankari Lehenga Unstitched Sets"
              loading="lazy"
            />
          </figure>
          <span class="saree-tag">Unstitched · Tailored your way</span>
        </div>
      </div>
    </div>
  </section>

  <section class="about-secE">
    <div class="container">
      <div class="heading">
        <span>The Art of Craftsmanship</span>
        <h3>Beauty in <span>Every Detail</span></h3>
        <p>
          From a single thread to a finished motif, Lucknowi Chikankari is
          patient, skilled work. We celebrate it in every unstitched set we
          bring to you.
        </p>
      </div>

      <div class="craft-story">
        <figure class="cs-main">
          <img
            src="{{ asset('assets/images/new/closer1.png') }}"
            alt="Tepchi stitch on a hand-embroidered Chikankari suit"
            loading="lazy"
          />
          <figcaption>
            <small>Hand Embroidery</small>
            <h4>Every petal and leaf, stitched by hand</h4>
          </figcaption>
        </figure>

        <div class="cs-side">
          <p class="cs-lead">
            Delicate floral motifs, fine jaali work and soft fabrics come
            together in a craft that is as quiet as it is beautiful.
          </p>

          <div class="cs-pair">
            <figure>
              <img
                src="{{ asset('assets/images/new/closer3.png') }}"
                alt="Jaali work on a Chikankari suit"
                loading="lazy"
              />
              <figcaption>Jaali Work</figcaption>
            </figure>
            <figure>
              <img
                src="{{ asset('assets/images/new/closer2.png') }}"
                alt="Bakhiya shadow work on a Chikankari suit"
                loading="lazy"
              />
              <figcaption>Shadow Work</figcaption>
            </figure>
          </div>

          <ul class="cs-tags">
            <li>Chikankari</li>
            <li>Jaali</li>
            <li>Mukaish</li>
            <li>Fine Finishing</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <section class="about-secF">
    <div class="container">
      <div class="heading">
        <span>The Orizaa Experience</span>
        <h3>Thoughtfully Curated for You</h3>
        <p>
          From the first look to the final stitch, we want finding your
          style to feel calm, personal and a little bit special.
        </p>
      </div>

      <div class="exp-grid">
        <article class="exp-item rise">
          <figure class="exp-arch">
            <img
              src="{{ asset('assets/images/new/best-img1_22_11zon.png') }}"
              alt="Mul Cotton Chikankari 3-Piece Unstitched Suit - White"
              loading="lazy"
            />
          </figure>
          <small>Curated Edits</small>
          <h4>Sets chosen with intention</h4>
          <p>
            A focused collection of unstitched sets, so you spend less time
            searching and more time loving what you find.
          </p>
        </article>

        <article class="exp-item rise d2">
          <figure class="exp-arch">
            <img
              src="{{ asset('assets/images/new/arrival3_5_11zon.png') }}"
              alt="Traditional Lucknowi Chikankari 3-Piece Unstitched Suit - Powder Blue"
              loading="lazy"
            />
          </figure>
          <small>Honest Details</small>
          <h4>Know what you are choosing</h4>
          <p>
            Clear fabric, set contents and care information on every piece,
            so there are no surprises.
          </p>
        </article>

        <article class="exp-item rise d3">
          <figure class="exp-arch">
            <img
              src="{{ asset('assets/images/new/new1_10_11zon.png') }}"
              alt="Zari Work Chikankari Wedding Unstitched Suit - Wine"
              loading="lazy"
            />
          </figure>
          <small>Personal Support</small>
          <h4>Help whenever you need it</h4>
          <p>
            Friendly guidance on fabric, measurements, tailoring and
            occasions, from our team to you.
          </p>
        </article>
      </div>
    </div>
  </section>

  <section class="about-secG texture">
    <div class="container">
      <div class="heading">
        <span>Your Style Journey</span>
        <h3>
          From Discovery <br />
          <span>To Your Doorstep</span>
        </h3>
        <p>
          Four simple steps from the first look to a set you will love
          wearing.
        </p>
      </div>

      <ol class="journey">
        <li>
          <span class="step-ico"
            ><i class="fa-solid fa-compass" aria-hidden="true"></i
          ></span>
          <small>Step 01</small>
          <h4>Discover Your Set</h4>
          <p>Browse unstitched edits made for every mood and occasion.</p>
        </li>
        <li>
          <span class="step-ico"
            ><i class="fa-regular fa-heart" aria-hidden="true"></i
          ></span>
          <small>Step 02</small>
          <h4>Explore Your Favourites</h4>
          <p>Look closely at the fabric, embroidery and dupatta.</p>
        </li>
        <li>
          <span class="step-ico"
            ><i class="fa-solid fa-ruler-combined" aria-hidden="true"></i
          ></span>
          <small>Step 03</small>
          <h4>Get It Tailored Your Way</h4>
          <p>Use our size guide and stitch it to your exact fit.</p>
        </li>
        <li>
          <span class="step-ico"
            ><i class="fa-solid fa-shield-halved" aria-hidden="true"></i
          ></span>
          <small>Step 04</small>
          <h4>Shop with Confidence</h4>
          <p>Secure checkout and careful delivery to your door.</p>
        </li>
      </ol>
    </div>
  </section>

  <section class="about-secH">
    <div class="container">
      <div class="heading">
        <span>Why Orizaa</span>
        <h3>The Values <span>We Stitch In</span></h3>
        <p>Six things we hold on to in every collection we bring to you.</p>
      </div>

      <ul class="vals">
        <li>
          <span class="val-ico"
            ><i
              class="fa-solid fa-wand-magic-sparkles"
              aria-hidden="true"
            ></i
          ></span>
          <div>
            <h4>Thoughtfully Curated Sets</h4>
            <p>Every unstitched set earns its place in the collection.</p>
          </div>
        </li>
        <li>
          <span class="val-ico"
            ><i class="fa-solid fa-landmark" aria-hidden="true"></i
          ></span>
          <div>
            <h4>Timeless Indian Elegance</h4>
            <p>Designs that stay graceful beyond a season.</p>
          </div>
        </li>
        <li>
          <span class="val-ico"
            ><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i
          ></span>
          <div>
            <h4>Attention to Detail</h4>
            <p>From the first stitch to the final finish.</p>
          </div>
        </li>
        <li>
          <span class="val-ico"
            ><i class="fa-solid fa-circle-check" aria-hidden="true"></i
          ></span>
          <div>
            <h4>Quality-Focused Selection</h4>
            <p>Fabrics and embroidery checked with care.</p>
          </div>
        </li>
        <li>
          <span class="val-ico"
            ><i
              class="fa-solid fa-hand-holding-heart"
              aria-hidden="true"
            ></i
          ></span>
          <div>
            <h4>Inspired by Indian Craft</h4>
            <p>Celebrating the skilled hands behind every motif.</p>
          </div>
        </li>
        <li>
          <span class="val-ico"
            ><i class="fa-solid fa-calendar-check" aria-hidden="true"></i
          ></span>
          <div>
            <h4>Sets for Every Occasion</h4>
            <p>From everyday ease to your biggest celebrations.</p>
          </div>
        </li>
      </ul>
    </div>
  </section>

  <section class="about-secI texture">
    <div class="container">
      <div class="founder-grid">
        <figure class="founder-img">
          <!-- Replace with the real founders photo -->
          <img
            src="{{ asset('assets/images/new/suit.png') }}"
            alt="Anjum and Rimsha Fatima, founders of Orizaa in Style"
            loading="lazy"
          />
          <figcaption>Founders, Orizaa in Style</figcaption>
        </figure>

        <div class="founder-text">
          <div class="heading">
            <span>A Personal Touch</span>
            <h3>The Vision <br /><span>Behind Orizaa</span></h3>
          </div>

          <blockquote class="founder-quote">
            <i class="fa-solid fa-quote-left" aria-hidden="true"></i>
            We started Orizaa with one simple belief: the beauty of Lucknowi
            Chikankari should be easy to love and easy to wear. Every set
            carries the patience of the hands that stitched it, and we hope
            it carries a little of your story too.
          </blockquote>

          <p>
            Orizaa was born from a deep love for Lucknowi craft and the
            skilled artisans who keep it alive. Every unstitched set we
            bring you is chosen with care, so you can have it tailored
            exactly the way you love. We hope each piece lets you wear a
            little of Lucknow's heritage with confidence, comfort and grace.
          </p>

          <div class="founder-sign">
            <span class="sign-line"></span>
            <b>Anjum &amp; Rimsha Fatima</b>
            <small>Founders, Orizaa in Style</small>
          </div>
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
        <div
          class="swiper fourSlider"
          data-mob="1.1"
          data-sm="2.2"
          data-lg="3"
          data-xl="3"
        >
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <div class="rev-card">
                <span class="rev-quote"
                  ><i class="fas fa-quote-left" aria-hidden="true"></i
                ></span>
                <div class="rev-stars" aria-label="Rating">
                  <i class="fas fa-star" aria-hidden="true"></i>
                  <i class="fas fa-star" aria-hidden="true"></i>
                  <i class="fas fa-star" aria-hidden="true"></i>
                  <i class="fas fa-star" aria-hidden="true"></i>
                  <i class="fas fa-star" aria-hidden="true"></i>
                </div>
                <p class="rev-text">
                  The chikankari work on my unstitched suit is so fine and
                  delicate. The fabric is soft, and my tailor stitched it
                  beautifully for my cousin's wedding.
                </p>
                <div class="rev-user">
                  <span class="rev-avatar">
                    <b class="rev-letter">P</b>
                    <img
                      src=""
                      alt="Priya Sharma"
                      onerror="this.remove()"
                    />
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
                <span class="rev-quote"
                  ><i class="fas fa-quote-left" aria-hidden="true"></i
                ></span>
                <div class="rev-stars" aria-label="Rating">
                  <i class="fas fa-star" aria-hidden="true"></i>
                  <i class="fas fa-star" aria-hidden="true"></i>
                  <i class="fas fa-star" aria-hidden="true"></i>
                  <i class="fas fa-star" aria-hidden="true"></i>
                  <i class="fas fa-star" aria-hidden="true"></i>
                </div>
                <p class="rev-text">
                  Packaging was neat and the fabric quality is spotless. The
                  colour looked exactly like the photos, and I loved getting
                  the set tailored to my own fit.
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
                <span class="rev-quote"
                  ><i class="fas fa-quote-left" aria-hidden="true"></i
                ></span>
                <div class="rev-stars" aria-label="Rating">
                  <i class="fas fa-star" aria-hidden="true"></i>
                  <i class="fas fa-star" aria-hidden="true"></i>
                  <i class="fas fa-star" aria-hidden="true"></i>
                  <i class="fas fa-star" aria-hidden="true"></i>
                  <i class="far fa-star" aria-hidden="true"></i>
                </div>
                <p class="rev-text">
                  Lovely embroidery and very comfortable once stitched.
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
          <button
            type="button"
            class="TestimonialSlider-prev btn-prev"
            aria-label="Previous"
          >
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1024">
              <path
                fill="#ffff"
                d="M609.408 149.376L277.76 489.6a32 32 0 0 0 0 44.672l331.648 340.352a29.12 29.12 0 0 0 41.728 0a30.59 30.59 0 0 0 0-42.752L339.264 511.936l311.872-319.872a30.59 30.59 0 0 0 0-42.688a29.12 29.12 0 0 0-41.728 0"
              ></path>
            </svg>
          </button>
          <button
            type="button"
            class="TestimonialSlider-next btn-next"
            aria-label="Next"
          >
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1024 1024">
              <path
                fill="#ffff"
                d="M609.408 149.376L277.76 489.6a32 32 0 0 0 0 44.672l331.648 340.352a29.12 29.12 0 0 0 41.728 0a30.59 30.59 0 0 0 0-42.752L339.264 511.936l311.872-319.872a30.59 30.59 0 0 0 0-42.688a29.12 29.12 0 0 0-41.728 0"
              ></path>
            </svg>
          </button>
        </div>
      </div>
    </div>
  </section>

  <section class="about-secJ texture">
    <div class="container">
      <div class="cta-panel">
        <figure class="cta-img cta-l">
          <img
            src="{{ asset('assets/images/new/cat3.png') }}"
            alt="Bridal Chikankari Unstitched Sets"
            loading="lazy"
          />
        </figure>

        <div class="cta-body">
          <div class="heading">
            <span>Begin Your Orizaa Story</span>
            <h3>
              Discover Your <br />
              <span>Signature Style</span>
            </h3>
            <p>
              Explore hand-embroidered unstitched sets that celebrate
              timeless elegance, beautiful craftsmanship, and the way you
              love to dress, tailored exactly your way.
            </p>
          </div>
          <div class="btn-group">
            <a href="all-product-listing.html" class="btn btn-primary"
              >Explore Our Collection</a
            >
          </div>
        </div>

        <figure class="cta-img cta-r">
          <img
            src="{{ asset('assets/images/new/cat5.png') }}"
            alt="Party Wear Chikankari Unstitched Sets"
            loading="lazy"
          />
        </figure>
      </div>
    </div>
  </section>

@endsection