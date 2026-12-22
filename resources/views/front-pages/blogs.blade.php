@extends('layouts.app')
@section('title', 'Blogs | Orizaa in Style')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/sass/blogs/blogs.css') }}">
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
          <b>Read and Be Inspired</b>
          <small>New stories every week</small>
        </span>
      </div>
    </div>

    <div class="container">
      <ul class="crumb">
        <li><a href="index.html">Home</a></li>
        <li><i class="fa-solid fa-chevron-right"></i></li>
        <li class="current">Blog</li>
      </ul>

      <div class="banner-grid">
        <div class="banner-content">
          <span class="eyebrow">The Orizaa Journal</span>
          <h1 class="banner-title">Stories &amp; Style Notes</h1>
          <p class="banner-desc">
            Chikankari stories, tailoring ideas and care guides, written for
            the women who love Lucknowi craft.
          </p>
        </div>
      </div>
    </div>
  </section>

  <section class="blog-secA texture">
    <div class="container">
      <div class="heading">
        <span>The Journal</span>
        <h3>Stories Woven <br /><span>with Heritage</span></h3>
        <p>Browse by topic or start with our featured read of the month.</p>
      </div>

      <ul class="blog-cats">
        <li><a href="#" class="active">All Stories</a></li>
        <li><a href="#">Styling</a></li>
        <li><a href="#">Heritage</a></li>
        <li><a href="#">Care Guide</a></li>
        <li><a href="#">Bridal</a></li>
        <li><a href="#">Festive</a></li>
      </ul>

      <article class="feat-card">
        <a href="blog-detail.html" class="feat-img">
          <img
            src="{{ asset('assets/images/new/model1.png') }}"
            alt="Lucknowi chikankari embroidery detail on unstitched fabric"
          />
          <span class="feat-tag">Featured</span>
        </a>

        <div class="feat-body">
          <span class="feat-cat">Heritage</span>
          <h2>
            <a href="blog-detail.html"
              >The Story of Lucknowi Chikankari: Every Stitch Has a
              Heritage</a
            >
          </h2>
          <p>
            From the courts of the Nawabs to your unstitched set, discover
            how a quiet hand embroidery grew into one of India's most loved
            crafts.
          </p>

          <ul class="feat-meta">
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

          <a href="blog-detail.html" class="btn btn-primary">
            Read Full Story
            <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i>
          </a>
        </div>
      </article>
    </div>
  </section>

  <section class="blog-secB">
    <div class="container">
      <div class="heading">
        <span>Latest Stories</span>
        <h3>Fresh From <span>the Journal</span></h3>
        <p>Simple guides and style ideas, one story at a time.</p>
      </div>

      <div class="blog-grid">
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
              Simple tailoring and styling ideas to turn one unstitched set
              into a fit that feels made for you.
            </p>
            <div class="bc-foot">
              <span class="bc-time"
                ><i class="fa-regular fa-clock" aria-hidden="true"></i> 5
                min read</span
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
                >Caring for Your Chikankari: Wash, Dry and Store Right</a
              >
            </h4>
            <p>
              Easy care tips, before and after stitching, that keep the
              embroidery crisp and the fabric soft for years.
            </p>
            <div class="bc-foot">
              <span class="bc-time"
                ><i class="fa-regular fa-clock" aria-hidden="true"></i> 4
                min read</span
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
              Fabric, colour and embroidery pointers to help you choose your
              bridal unstitched set with confidence.
            </p>
            <div class="bc-foot">
              <span class="bc-time"
                ><i class="fa-regular fa-clock" aria-hidden="true"></i> 7
                min read</span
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

        <article class="blog-card">
          <a href="blog-detail.html" class="bc-img">
            <img
              src="{{ asset('assets/images/new/closer3.png') }}"
              alt="Jaali work on a Chikankari suit"
              loading="lazy"
            />
            <span class="bc-date"><b>04</b><small>Oct</small></span>
          </a>
          <div class="bc-body">
            <span class="bc-cat">Heritage</span>
            <h4>
              <a href="blog-detail.html"
                >Understanding Jaali Work: Delicate Details Explained</a
              >
            </h4>
            <p>
              A closer look at the net-like stitch that gives Chikankari its
              airy charm.
            </p>
            <div class="bc-foot">
              <span class="bc-time"
                ><i class="fa-regular fa-clock" aria-hidden="true"></i> 5
                min read</span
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
              Festive unstitched sets in colours and fabrics that glow in
              candlelight, ready to be tailored your way.
            </p>
            <div class="bc-foot">
              <span class="bc-time"
                ><i class="fa-regular fa-clock" aria-hidden="true"></i> 4
                min read</span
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
                >Mul Cotton, Georgette or Kota: Choosing the Right Fabric</a
              >
            </h4>
            <p>
              A quick comparison of drape, weight and comfort to help you
              pick your unstitched set well.
            </p>
            <div class="bc-foot">
              <span class="bc-time"
                ><i class="fa-regular fa-clock" aria-hidden="true"></i> 5
                min read</span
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

      <ul class="blog-pager">
        <li>
          <a href="#" class="pg-arrow" aria-label="Previous page"
            ><i class="fa-solid fa-arrow-left-long"></i
          ></a>
        </li>
        <li><a href="#" class="active">1</a></li>
        <li><a href="#">2</a></li>
        <li><a href="#">3</a></li>
        <li>
          <a href="#" class="pg-arrow" aria-label="Next page"
            ><i class="fa-solid fa-arrow-right-long"></i
          ></a>
        </li>
      </ul>
    </div>
  </section>

  <section class="blog-secC">
    <div class="container">
      <div class="cta-box">
        <div class="heading">
          <span>Ready to Shop?</span>
          <h3>Find a Set <br />You Will Love Wearing</h3>
          <p>
            Explore our hand-embroidered Chikankari unstitched suits and
            lehenga sets, chosen for the moments that matter.
          </p>
        </div>

        <div class="cta-btns">
          <a href="all-product-listing.html" class="btn btn-white">
            Shop the Collection
            <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i>
          </a>
          <a href="contact.html" class="btn btn-outline-white">
            <i class="fa-solid fa-phone" aria-hidden="true"></i> Talk to Us
          </a>
        </div>

        <ul class="cta-points">
          <li>New stories every week</li>
          <li>Free styling advice</li>
          <li>Easy tailoring help</li>
        </ul>
      </div>
    </div>
  </section>

@endsection