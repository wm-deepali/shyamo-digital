@extends('layouts.app')
@section('title', 'Blog Detail | Orizaa in Style')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/sass/blog-detail/blog-detail.css') }}">
@endpush

@section('content')

  <section class="comman-banner">
    <!-- full background image -->
    <div class="banner-visual">
      <img
        src="{{ asset('assets/images/new/banner2.png') }}"
        alt="Chikankari embroidery"
      />
      <div class="img-tag">
        <span class="tag-gem"></span>
        <span class="tag-text">
          <b>The Orizaa Journal</b>
          <small>6 min read</small>
        </span>
      </div>
    </div>

    <div class="container">
      <ul class="crumb">
        <li><a href="index.html">Home</a></li>
        <li><i class="fa-solid fa-chevron-right"></i></li>
        <li><a href="blog.html">Blog</a></li>
        <li><i class="fa-solid fa-chevron-right"></i></li>
        <li class="current">Chikankari Story</li>
      </ul>

      <div class="banner-grid">
        <div class="banner-content">
          <span class="eyebrow">Heritage</span>
          <h1 class="banner-title">The Story of Lucknowi Chikankari</h1>
          <p class="banner-desc">
            From the courts of the Nawabs to your unstitched set, how a
            quiet hand embroidery became a loved craft.
          </p>
        </div>
      </div>
    </div>
  </section>

  <section class="detail-secA texture">
    <div class="container">
      <div class="detail-layout">
        <article class="detail-article">
          <ul class="detail-meta">
            <li class="dm-cat">Heritage</li>
            <li>
              <i class="fa-regular fa-calendar" aria-hidden="true"></i>
              <time datetime="2026-10-22">22 Oct 2026</time>
            </li>
            <li>
              <i class="fa-regular fa-clock" aria-hidden="true"></i>
              6 min read
            </li>
            <li>
              <i class="fa-regular fa-user" aria-hidden="true"></i>
              Orizaa Style Team
            </li>
          </ul>

          <figure class="detail-cover">
            <img
              src="{{ asset('assets/images/new/model1.png') }}"
              alt="Lucknowi chikankari embroidery detail on unstitched fabric"
            />
          </figure>

          <!-- BACKEND EDITOR CONTENT: yahan koi bhi tag aa sakta hai -->
          <div class="blog-content">
            <p>
              Chikankari is patient work. Every motif is stitched by hand,
              one thread at a time, and that is what gives it a
              <strong>soft, unhurried beauty</strong>.
            </p>

            <h2>1. Where it began</h2>
            <p>
              Born in Lucknow, the craft grew under the patronage of the
              Nawabs. Explore our
              <a href="all-product-listing.html"
                >Chikankari unstitched collection</a
              >
              to see it today.
            </p>

            <h2>2. The stitches that matter</h2>
            <ul>
              <li><strong>Jaali:</strong> a delicate net-like openwork.</li>
              <li>
                <strong>Bakhiya:</strong> a shadow stitch on the reverse.
              </li>
              <li><strong>Murri:</strong> tiny grain-like knots.</li>
            </ul>

            <h3>What to look for</h3>
            <ol>
              <li>Even, tight stitches with clean finishing.</li>
              <li>Motifs that are balanced across the fabric.</li>
              <li>
                Soft fabric that will feel light on the skin once stitched.
              </li>
            </ol>

            <blockquote>
              Tradition is not something we keep behind us. It is something
              we wear forward.
            </blockquote>

            <figure>
              <img
                src="{{ asset('assets/images/new/closer3.png') }}"
                alt="Jaali work on a Chikankari suit"
              />
              <figcaption>Fine jaali work on soft fabric</figcaption>
            </figure>

            <h2>3. From unstitched set to your fit</h2>
            <p>
              Every Orizaa set arrives unstitched, so you can choose your
              neckline, length and fit and have it tailored exactly your
              way.
            </p>

            <p>
              Not sure which style suits you? Reach us on the
              <a href="contact.html">contact page</a> and our team will
              help.
            </p>
          </div>

          <div class="detail-foot">
            <!-- Backend: tags comma-separated aate hain (e.g. "Chikankari,Heritage,Lucknow").
             Unhe split karke har tag ke liye ek <li><a> loop karna -->
            <ul class="detail-tags" aria-label="Tags">
              <li><a href="blog.html?tag=chikankari">Chikankari</a></li>
              <li><a href="blog.html?tag=heritage">Heritage</a></li>
              <li><a href="blog.html?tag=lucknow">Lucknow</a></li>
            </ul>

            <div class="detail-share">
              <span>Share:</span>
              <a href="javascript:void(0);" aria-label="Share on Facebook"
                ><i class="fa-brands fa-facebook-f"></i
              ></a>
              <a href="javascript:void(0);" aria-label="Share on X"
                ><i class="fa-brands fa-x-twitter"></i
              ></a>
              <a href="javascript:void(0);" aria-label="Share on WhatsApp"
                ><i class="fa-brands fa-whatsapp"></i
              ></a>
              <button type="button" class="copyLink" aria-label="Copy link">
                <i class="fa-solid fa-link"></i>
              </button>
            </div>
          </div>
        </article>

        <aside class="detail-side">
          <div class="side-card side-author">
            <span class="sa-avatar"
              ><i class="fa-regular fa-user" aria-hidden="true"></i
            ></span>
            <small>Written by</small>
            <h4>Orizaa Style Team</h4>
            <p>
              Simple tailoring and care guides to help you wear Chikankari
              with confidence.
            </p>
          </div>

          <div class="side-card">
            <h4>Recent Stories</h4>
            <ul class="side-recent">
              <li>
                <a href="blog-detail.html" class="sr-img"
                  ><img
                    src="{{ asset('assets/images/new/best-img1_22_11zon.png') }}"
                    alt="Unstitched suit tailoring"
                    loading="lazy"
                /></a>
                <div>
                  <a href="blog-detail.html"
                    >Tailoring Your Unstitched Chikankari Suit</a
                  >
                  <small>18 Oct 2026</small>
                </div>
              </li>
              <li>
                <a href="blog-detail.html" class="sr-img"
                  ><img
                    src="{{ asset('assets/images/new/oriza-img2_2_11zon.png') }}"
                    alt="Care guide"
                    loading="lazy"
                /></a>
                <div>
                  <a href="blog-detail.html">Caring for Your Chikankari</a>
                  <small>14 Oct 2026</small>
                </div>
              </li>
              <li>
                <a href="blog-detail.html" class="sr-img"
                  ><img
                    src="{{ asset('assets/images/new/cat3.png') }}"
                    alt="Bridal guide"
                    loading="lazy"
                /></a>
                <div>
                  <a href="blog-detail.html"
                    >Bridal Chikankari Sets Guide</a
                  >
                  <small>09 Oct 2026</small>
                </div>
              </li>
            </ul>
          </div>

          <div class="side-card side-shop">
            <small>Ready to Shop?</small>
            <h4>Wear the Craft</h4>
            <p>Explore unstitched Chikankari sets chosen with care.</p>
            <a href="all-product-listing.html" class="btn btn-white"
              >Shop Now</a
            >
          </div>
        </aside>
      </div>
    </div>
  </section>

  <section class="detail-secB">
    <div class="container">
      <div class="heading">
        <span>Keep Reading</span>
        <h3>Related <span>Stories</span></h3>
        <p>More from the journal, picked for you.</p>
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
              <article class="blog-card">
                <a href="blog-detail.html" class="bc-img">
                  <img
                    src="{{ asset('assets/images/new/best-img1_22_11zon.png') }}"
                    alt="Mul Cotton Chikankari 3-Piece Unstitched Suit - White"
                    loading="lazy"
                  />
                  <span class="bc-date"><b>18</b><small>Oct</small></span>
                </a>
                <div class="bc-body">
                  <span class="bc-cat">Styling</span>
                  <h4>
                    <a href="blog-detail.html"
                      >How to Get Your Unstitched Chikankari Suit Tailored
                      Right</a
                    >
                  </h4>
                  <p>
                    Simple tailoring and styling ideas to turn one
                    unstitched set into a fit that feels made for you.
                  </p>
                  <div class="bc-foot">
                    <span class="bc-time"
                      ><i
                        class="fa-regular fa-clock"
                        aria-hidden="true"
                      ></i>
                      5 min read</span
                    >
                    <a href="blog-detail.html" class="bc-link"
                      >Read Story
                      <i
                        class="fa-solid fa-arrow-right-long"
                        aria-hidden="true"
                      ></i
                    ></a>
                  </div>
                </div>
              </article>
            </div>

            <div class="swiper-slide">
              <article class="blog-card">
                <a href="blog-detail.html" class="bc-img">
                  <img
                    src="{{ asset('assets/images/new/oriza-img2_2_11zon.png') }}"
                    alt="Minimal Chikankari 2-Piece Unstitched Set - Off White"
                    loading="lazy"
                  />
                  <span class="bc-date"><b>14</b><small>Oct</small></span>
                </a>
                <div class="bc-body">
                  <span class="bc-cat">Care Guide</span>
                  <h4>
                    <a href="blog-detail.html"
                      >Caring for Your Chikankari: Wash, Dry and Store
                      Right</a
                    >
                  </h4>
                  <p>
                    Easy care tips, before and after stitching, that keep
                    the embroidery crisp and the fabric soft for years.
                  </p>
                  <div class="bc-foot">
                    <span class="bc-time"
                      ><i
                        class="fa-regular fa-clock"
                        aria-hidden="true"
                      ></i>
                      4 min read</span
                    >
                    <a href="blog-detail.html" class="bc-link"
                      >Read Story
                      <i
                        class="fa-solid fa-arrow-right-long"
                        aria-hidden="true"
                      ></i
                    ></a>
                  </div>
                </div>
              </article>
            </div>

            <div class="swiper-slide">
              <article class="blog-card">
                <a href="blog-detail.html" class="bc-img">
                  <img
                    src="{{ asset('assets/images/new/cat3.png') }}"
                    alt="Bridal Chikankari Unstitched Sets"
                    loading="lazy"
                  />
                  <span class="bc-date"><b>09</b><small>Oct</small></span>
                </a>
                <div class="bc-body">
                  <span class="bc-cat">Bridal</span>
                  <h4>
                    <a href="blog-detail.html"
                      >Bridal Chikankari Sets: Picking Your Perfect Wedding
                      Look</a
                    >
                  </h4>
                  <p>
                    Fabric, colour and embroidery pointers to help you
                    choose your bridal unstitched set with confidence.
                  </p>
                  <div class="bc-foot">
                    <span class="bc-time"
                      ><i
                        class="fa-regular fa-clock"
                        aria-hidden="true"
                      ></i>
                      7 min read</span
                    >
                    <a href="blog-detail.html" class="bc-link"
                      >Read Story
                      <i
                        class="fa-solid fa-arrow-right-long"
                        aria-hidden="true"
                      ></i
                    ></a>
                  </div>
                </div>
              </article>
            </div>

            <div class="swiper-slide">
              <article class="blog-card">
                <a href="blog-detail.html" class="bc-img">
                  <img
                    src="{{ asset('assets/images/new/Occasion2.png') }}"
                    alt="Eid and Diwali Chikankari Suits"
                    loading="lazy"
                  />
                  <span class="bc-date"><b>29</b><small>Sep</small></span>
                </a>
                <div class="bc-body">
                  <span class="bc-cat">Festive</span>
                  <h4>
                    <a href="blog-detail.html"
                      >Festive Edit: What to Wear This Diwali</a
                    >
                  </h4>
                  <p>
                    Festive unstitched sets in colours and fabrics that glow
                    in candlelight, ready to be tailored your way.
                  </p>
                  <div class="bc-foot">
                    <span class="bc-time"
                      ><i
                        class="fa-regular fa-clock"
                        aria-hidden="true"
                      ></i>
                      4 min read</span
                    >
                    <a href="blog-detail.html" class="bc-link"
                      >Read Story
                      <i
                        class="fa-solid fa-arrow-right-long"
                        aria-hidden="true"
                      ></i
                    ></a>
                  </div>
                </div>
              </article>
            </div>

            <div class="swiper-slide">
              <article class="blog-card">
                <a href="blog-detail.html" class="bc-img">
                  <img
                    src="{{ asset('assets/images/new/oriza-img3_10_11zon.png') }}"
                    alt="Buti Chikankari Unstitched Suit with Dupatta - Yellow"
                    loading="lazy"
                  />
                  <span class="bc-date"><b>24</b><small>Sep</small></span>
                </a>
                <div class="bc-body">
                  <span class="bc-cat">Care Guide</span>
                  <h4>
                    <a href="blog-detail.html"
                      >Mul Cotton, Georgette or Kota: Choosing the Right
                      Fabric</a
                    >
                  </h4>
                  <p>
                    A quick comparison of drape, weight and comfort to help
                    you pick your unstitched set well.
                  </p>
                  <div class="bc-foot">
                    <span class="bc-time"
                      ><i
                        class="fa-regular fa-clock"
                        aria-hidden="true"
                      ></i>
                      5 min read</span
                    >
                    <a href="blog-detail.html" class="bc-link"
                      >Read Story
                      <i
                        class="fa-solid fa-arrow-right-long"
                        aria-hidden="true"
                      ></i
                    ></a>
                  </div>
                </div>
              </article>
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

@endsection