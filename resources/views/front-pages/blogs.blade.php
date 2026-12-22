@extends('layouts.app')
@section('title', 'Blog listing | Mobile Accessories & Mobile Covers')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/sass/blogs/blogs.css') }}">
@endpush

@section('content')

      <section class="comman-banner">
        <div class="container">
          <ul class="crumb">
            <li><a href="index.html">Home</a></li>
            <li><i class="fa-solid fa-chevron-right"></i></li>
            <li class="current">Blog</li>
          </ul>

          <div class="banner-grid">
            <div class="banner-content">
              <p class="eyebrow">The Goolie Journal</p>

              <h1>
                Smart Reads for <br />
                <span>Smarter Everyday Tech.</span>
              </h1>

              <p class="banner-text">
                Buying guides, care tips and style ideas for chargers, earbuds,
                cables, power banks and phone covers, written to help you choose
                with confidence.
              </p>

              <div class="banner-btns">
                <a href="#blog-latest" class="btn btn-black"
                  >Read Latest Stories</a
                >
                <a href="all-product-listing.html" class="btn btn-outline-black"
                  >Shop Accessories</a
                >
              </div>
            </div>

            <div class="banner-visual">
              <span class="banner-panel"></span>
              <img
                src="{{ asset('assets/images/home/banner-hero.png') }}"
                alt="Goolie chargers, earbuds and mobile covers"
              />
              <span class="banner-tag"
                ><i class="fa-solid fa-bolt"></i>Fresh Reads Weekly</span
              >
            </div>
          </div>
        </div>
      </section>

      <section class="blog-secA">
        <div class="container">
          <div class="heading">
            <span>The Journal</span>
            <h3>Guides Worth <br /><span>Plugging Into</span></h3>
            <p>Browse by topic or start with our featured read of the month.</p>
          </div>

          <ul class="blog-cats">
            <li><a href="#" class="active">All Stories</a></li>
            <li><a href="#">Chargers</a></li>
            <li><a href="#">Earbuds</a></li>
            <li><a href="#">Mobile Covers</a></li>
            <li><a href="#">Buying Guides</a></li>
            <li><a href="#">Tips &amp; Care</a></li>
          </ul>

          <article class="feat-card">
            <a
              href="blog-detail.html"
              class="feat-pic"
              aria-label="Read featured story"
            >
              <span class="feat-arch">
                <img
                  src="{{ asset('assets/images/home/comman5.png') }}"
                  alt="Goolie chargers and mobile accessories"
                  loading="lazy"
                />
              </span>
              <span class="feat-chip"
                ><i class="fa-solid fa-bolt"></i>Featured Read</span
              >
            </a>

            <div class="feat-body">
              <span class="feat-cat">Buying Guide</span>

              <h4 class="feat-title">
                <a href="blog-detail.html"
                  >How to Choose the Right Fast Charger for Your Phone</a
                >
              </h4>

              <p class="feat-text">
                Wattage, ports and cables can feel confusing. Here is a simple
                way to pick a charger that suits your phone and your daily
                routine.
              </p>

              <ul class="feat-meta">
                <li>
                  <i class="fa-regular fa-calendar" aria-hidden="true"></i>
                  <time datetime="2026-12-17">17 Dec 2026</time>
                </li>
                <li>
                  <i class="fa-regular fa-clock" aria-hidden="true"></i>
                  6 min read
                </li>
                <li>
                  <i class="fa-regular fa-user" aria-hidden="true"></i>
                  Goolie Team
                </li>
              </ul>

              <a href="blog-detail.html" class="btn btn-black">
                Read Full Story
                <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i>
              </a>
            </div>
          </article>
        </div>
      </section>

      <section class="blog-secB" id="blog-latest">
        <div class="container">
          <div class="heading">
            <span>Latest Stories</span>
            <h3>Fresh From <span>the Journal</span></h3>
            <p>Simple guides and everyday tips, one story at a time.</p>
          </div>

          <div class="blog-grid">
            <article class="blog-card">
              <a href="blog-detail.html" class="bc-img">
                <img
                  src="{{ asset('assets/images/home/cat1.jpg') }}"
                  alt="20W and 30W chargers"
                  loading="lazy"
                />
                <span class="bc-cat">Chargers</span>
                <span class="bc-time"
                  ><i class="fa-regular fa-clock" aria-hidden="true"></i>5 min
                  read</span
                >
              </a>
              <div class="bc-body">
                <h4>
                  <a href="blog-detail.html"
                    >20W vs 30W Chargers: What Does Your Phone Really Need?</a
                  >
                </h4>
                <p>
                  A quick comparison of charging speeds and when a higher
                  wattage actually makes a difference.
                </p>
                <div class="bc-foot">
                  <span class="bc-date"
                    ><i class="fa-regular fa-calendar" aria-hidden="true"></i
                    ><time datetime="2026-12-14">14 Dec 2026</time></span
                  >
                  <a
                    href="blog-detail.html"
                    class="bc-go"
                    aria-label="Read story"
                    ><i class="fa-solid fa-arrow-right"></i
                  ></a>
                </div>
              </div>
            </article>

            <article class="blog-card">
              <a href="blog-detail.html" class="bc-img">
                <img
                  src="{{ asset('assets/images/home/cat2.jpg') }}"
                  alt="Wireless earbuds"
                  loading="lazy"
                />
                <span class="bc-cat">Earbuds</span>
                <span class="bc-time"
                  ><i class="fa-regular fa-clock" aria-hidden="true"></i>6 min
                  read</span
                >
              </a>
              <div class="bc-body">
                <h4>
                  <a href="blog-detail.html"
                    >Wireless Earbuds Buying Guide: What to Check Before You
                    Buy</a
                  >
                </h4>
                <p>
                  Battery life, fit, call quality and charging case: the points
                  that matter for everyday listening.
                </p>
                <div class="bc-foot">
                  <span class="bc-date"
                    ><i class="fa-regular fa-calendar" aria-hidden="true"></i
                    ><time datetime="2026-12-10">10 Dec 2026</time></span
                  >
                  <a
                    href="blog-detail.html"
                    class="bc-go"
                    aria-label="Read story"
                    ><i class="fa-solid fa-arrow-right"></i
                  ></a>
                </div>
              </div>
            </article>

            <article class="blog-card">
              <a href="blog-detail.html" class="bc-img">
                <img
                  src="{{ asset('assets/images/home/cat6.jpg') }}"
                  alt="Phone covers"
                  loading="lazy"
                />
                <span class="bc-cat">Mobile Covers</span>
                <span class="bc-time"
                  ><i class="fa-regular fa-clock" aria-hidden="true"></i>4 min
                  read</span
                >
              </a>
              <div class="bc-body">
                <h4>
                  <a href="blog-detail.html"
                    >Shockproof, Clear or Printed? Picking the Right Phone
                    Cover</a
                  >
                </h4>
                <p>
                  Protection and style do not have to compete. Here is how to
                  match a cover to your routine.
                </p>
                <div class="bc-foot">
                  <span class="bc-date"
                    ><i class="fa-regular fa-calendar" aria-hidden="true"></i
                    ><time datetime="2026-12-05">05 Dec 2026</time></span
                  >
                  <a
                    href="blog-detail.html"
                    class="bc-go"
                    aria-label="Read story"
                    ><i class="fa-solid fa-arrow-right"></i
                  ></a>
                </div>
              </div>
            </article>

            <article class="blog-card">
              <a href="blog-detail.html" class="bc-img">
                <img
                  src="{{ asset('assets/images/home/cat4.jpg') }}"
                  alt="Braided charging cable"
                  loading="lazy"
                />
                <span class="bc-cat">Tips &amp; Care</span>
                <span class="bc-time"
                  ><i class="fa-regular fa-clock" aria-hidden="true"></i>4 min
                  read</span
                >
              </a>
              <div class="bc-body">
                <h4>
                  <a href="blog-detail.html"
                    >Why a Braided Cable Lasts Longer and How to Care for It</a
                  >
                </h4>
                <p>
                  Simple habits that keep your charging cable strong, tidy and
                  working every single day.
                </p>
                <div class="bc-foot">
                  <span class="bc-date"
                    ><i class="fa-regular fa-calendar" aria-hidden="true"></i
                    ><time datetime="2026-11-29">29 Nov 2026</time></span
                  >
                  <a
                    href="blog-detail.html"
                    class="bc-go"
                    aria-label="Read story"
                    ><i class="fa-solid fa-arrow-right"></i
                  ></a>
                </div>
              </div>
            </article>

            <article class="blog-card">
              <a href="blog-detail.html" class="bc-img">
                <img
                  src="{{ asset('assets/images/home/cat1.jpg') }}"
                  alt="Slim power bank"
                  loading="lazy"
                />
                <span class="bc-cat">Buying Guides</span>
                <span class="bc-time"
                  ><i class="fa-regular fa-clock" aria-hidden="true"></i>5 min
                  read</span
                >
              </a>
              <div class="bc-body">
                <h4>
                  <a href="blog-detail.html"
                    >Power Bank Basics: Capacity, Output and Everyday Use</a
                  >
                </h4>
                <p>
                  Understand mAh, ports and output so you can carry a power bank
                  that actually fits your day.
                </p>
                <div class="bc-foot">
                  <span class="bc-date"
                    ><i class="fa-regular fa-calendar" aria-hidden="true"></i
                    ><time datetime="2026-11-24">24 Nov 2026</time></span
                  >
                  <a
                    href="blog-detail.html"
                    class="bc-go"
                    aria-label="Read story"
                    ><i class="fa-solid fa-arrow-right"></i
                  ></a>
                </div>
              </div>
            </article>

            <article class="blog-card">
              <a href="blog-detail.html" class="bc-img">
                <img
                  src="{{ asset('assets/images/home/cat3.jpg') }}"
                  alt="Wired earphones"
                  loading="lazy"
                />
                <span class="bc-cat">Earbuds</span>
                <span class="bc-time"
                  ><i class="fa-regular fa-clock" aria-hidden="true"></i>4 min
                  read</span
                >
              </a>
              <div class="bc-body">
                <h4>
                  <a href="blog-detail.html"
                    >Wired vs Wireless: Which Audio Style Suits Your Routine?</a
                  >
                </h4>
                <p>
                  Commute, workouts, calls or study time. See which option fits
                  the way you listen.
                </p>
                <div class="bc-foot">
                  <span class="bc-date"
                    ><i class="fa-regular fa-calendar" aria-hidden="true"></i
                    ><time datetime="2026-11-18">18 Nov 2026</time></span
                  >
                  <a
                    href="blog-detail.html"
                    class="bc-go"
                    aria-label="Read story"
                    ><i class="fa-solid fa-arrow-right"></i
                  ></a>
                </div>
              </div>
            </article>
          </div>

          <ul class="blog-pager">
            <li>
              <a href="#" aria-label="Previous page"
                ><i class="fa-solid fa-arrow-left-long"></i
              ></a>
            </li>
            <li><a href="#" class="active">1</a></li>
            <li><a href="#">2</a></li>
            <li><a href="#">3</a></li>
            <li>
              <a href="#" aria-label="Next page"
                ><i class="fa-solid fa-arrow-right-long"></i
              ></a>
            </li>
          </ul>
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
              <a href="all-product-listing.html" class="btn btn-outline-white">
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
