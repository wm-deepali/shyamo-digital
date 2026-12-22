@extends('layouts.app')
@section('title', 'Faq\'s | Orizaa in Style')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/sass/faqs/faqs.css') }}">
@endpush

@section('content')

  <section class="comman-banner">
    <!-- full background image -->
    <div class="banner-visual">
      <img
        src="{{ asset('assets/images/new/banner1.png') }}"
        alt="Orizaa Chikankari collection"
      />
      <div class="img-tag">
        <span class="tag-gem"></span>
        <span class="tag-text">
          <b>Here to Help</b>
          <small>Answers to what customers ask most</small>
        </span>
      </div>
    </div>

    <div class="container">
      <ul class="crumb">
        <li><a href="index.html">Home</a></li>
        <li><i class="fa-solid fa-chevron-right"></i></li>
        <li class="current">FAQs</li>
      </ul>

      <div class="banner-grid">
        <div class="banner-content">
          <span class="eyebrow">Help &amp; Information</span>
          <h1 class="banner-title">Frequently Asked Questions</h1>
          <p class="banner-desc">
            Quick answers about our Chikankari styles, sizing, orders,
            delivery and returns, all in one place.
          </p>
        </div>
      </div>
    </div>
  </section>

  <section class="faq-secA texture">
    <div class="container">
      <div class="heading">
        <span>Need Some Help?</span>
        <h3>
          Everything You Need <br />
          <span>to Know</span>
        </h3>
        <p>
          Choose a topic below and find a quick answer before you shop,
          order or write to us.
        </p>
      </div>

      <ul class="tab-nav">
        <li class="active" data-tab="1">
          <span class="tab-ico"
            ><i class="fa-solid fa-bag-shopping"></i
          ></span>
          <span class="tab-txt">Shopping &amp; Products</span>
        </li>
        <li data-tab="2">
          <span class="tab-ico"
            ><i class="fa-solid fa-ruler-combined"></i
          ></span>
          <span class="tab-txt">Size &amp; Fit</span>
        </li>
        <li data-tab="3">
          <span class="tab-ico"
            ><i class="fa-solid fa-credit-card"></i
          ></span>
          <span class="tab-txt">Orders &amp; Payments</span>
        </li>
        <li data-tab="4">
          <span class="tab-ico"
            ><i class="fa-solid fa-truck-fast"></i
          ></span>
          <span class="tab-txt">Shipping &amp; Delivery</span>
        </li>
        <li data-tab="5">
          <span class="tab-ico"
            ><i class="fa-solid fa-rotate-left"></i
          ></span>
          <span class="tab-txt">Returns &amp; Exchange</span>
        </li>
        <li data-tab="6">
          <span class="tab-ico"
            ><i class="fa-solid fa-hands-bubbles"></i
          ></span>
          <span class="tab-txt">Care &amp; Support</span>
        </li>
      </ul>

      <div class="tab-nav-content">
        <!-- TAB 1 -->
        <div class="tabs active" data-tab="1">
          <div class="accordion-wrapper">
            <div class="accordion-item">
              <button type="button" class="accordion-header">
                <h4>What is Lucknowi Chikankari?</h4>
                <span class="accordion-icon">+</span>
              </button>
              <div class="accordion-content">
                <p>
                  Chikankari is a traditional hand embroidery from Lucknow,
                  worked with fine thread on soft fabrics like cotton,
                  mulmul and georgette. Each piece is stitched by skilled
                  artisans, which is why no two outfits are exactly alike.
                </p>
              </div>
            </div>

            <div class="accordion-item">
              <button type="button" class="accordion-header">
                <h4>What can I shop at Orizaa?</h4>
                <span class="accordion-icon">+</span>
              </button>
              <div class="accordion-content">
                <p>
                  Our collection includes Chikankari suits, anarkalis,
                  shararas, kurta sets, bridal and lehenga styles, plus
                  party and everyday wear. Browse everything on the
                  <a href="all-product-listing.html">all products</a> page.
                </p>
              </div>
            </div>

            <div class="accordion-item">
              <button type="button" class="accordion-header">
                <h4>How do I choose a style for an occasion?</h4>
                <span class="accordion-icon">+</span>
              </button>
              <div class="accordion-content">
                <p>
                  For weddings and grand occasions, look at our bridal and
                  premium pieces. Festive and party styles suit
                  celebrations, while lighter Chikankari sets work well for
                  everyday wear. You can also ask our team for suggestions.
                </p>
              </div>
            </div>

            <div class="accordion-item">
              <button type="button" class="accordion-header">
                <h4>Are the products really handcrafted?</h4>
                <span class="accordion-icon">+</span>
              </button>
              <div class="accordion-content">
                <p>
                  Yes. The embroidery on our Chikankari pieces is done by
                  hand and checked carefully before packing. Small natural
                  variations are part of the beauty of handwork.
                </p>
              </div>
            </div>

            <div class="accordion-item">
              <button type="button" class="accordion-header">
                <h4>Will the colour look the same as in the photos?</h4>
                <span class="accordion-icon">+</span>
              </button>
              <div class="accordion-content">
                <p>
                  We try to show colours as accurately as possible. Slight
                  differences can happen because of lighting and your screen
                  settings.
                </p>
              </div>
            </div>
          </div>
        </div>

        <!-- TAB 2 -->
        <div class="tabs" data-tab="2">
          <div class="accordion-wrapper">
            <div class="accordion-item">
              <button type="button" class="accordion-header">
                <h4>How do I choose the right size?</h4>
                <span class="accordion-icon">+</span>
              </button>
              <div class="accordion-content">
                <p>
                  Check the size chart on each product page and compare it
                  with your own measurements. If you are between two sizes,
                  we suggest choosing the larger one for a more comfortable
                  fit.
                </p>
              </div>
            </div>

            <div class="accordion-item">
              <button type="button" class="accordion-header">
                <h4>Do you offer made to measure stitching?</h4>
                <span class="accordion-icon">+</span>
              </button>
              <div class="accordion-content">
                <p>
                  Yes, selected styles can be stitched to your measurements
                  for a small additional charge. Made to measure orders
                  usually dispatch in 7–9 days.
                </p>
              </div>
            </div>

            <div class="accordion-item">
              <button type="button" class="accordion-header">
                <h4>Can you help me with my measurements?</h4>
                <span class="accordion-icon">+</span>
              </button>
              <div class="accordion-content">
                <p>
                  Of course. Share your measurements and the style you like,
                  and our team will guide you to the right size before you
                  order.
                </p>
              </div>
            </div>

            <div class="accordion-item">
              <button type="button" class="accordion-header">
                <h4>How can I check if a size is available?</h4>
                <span class="accordion-icon">+</span>
              </button>
              <div class="accordion-content">
                <p>
                  Available sizes and colours are shown on the product page.
                  If something is out of stock, use the Notify Me option in
                  your wishlist or <a href="contact.html">contact us</a>.
                </p>
              </div>
            </div>
          </div>
        </div>

        <!-- TAB 3 -->
        <div class="tabs" data-tab="3">
          <div class="accordion-wrapper">
            <div class="accordion-item">
              <button type="button" class="accordion-header">
                <h4>How do I place an order?</h4>
                <span class="accordion-icon">+</span>
              </button>
              <div class="accordion-content">
                <p>
                  Choose your style, select the size and colour, add it to
                  your bag and follow the checkout steps: Bag, Address and
                  Payment.
                </p>
              </div>
            </div>

            <div class="accordion-item">
              <button type="button" class="accordion-header">
                <h4>What payment methods do you accept?</h4>
                <span class="accordion-icon">+</span>
              </button>
              <div class="accordion-content">
                <p>
                  We accept cards, UPI and wallets, net banking and Cash on
                  Delivery on eligible orders. Available options are shown
                  at checkout.
                </p>
              </div>
            </div>

            <div class="accordion-item">
              <button type="button" class="accordion-header">
                <h4>How do I use a coupon code?</h4>
                <span class="accordion-icon">+</span>
              </button>
              <div class="accordion-content">
                <p>
                  Enter your code in the Coupons &amp; Offers box on the bag
                  page and tap Apply. For example, ORIAZA10 gives 10% off on
                  your first order.
                </p>
              </div>
            </div>

            <div class="accordion-item">
              <button type="button" class="accordion-header">
                <h4>Can I cancel my order?</h4>
                <span class="accordion-icon">+</span>
              </button>
              <div class="accordion-content">
                <p>
                  You can cancel an order before it is dispatched. Please
                  <a href="contact.html">contact us</a> with your order
                  number as early as possible. Refunds go back to your
                  original payment method.
                </p>
              </div>
            </div>

            <div class="accordion-item">
              <button type="button" class="accordion-header">
                <h4>How long does a refund take?</h4>
                <span class="accordion-icon">+</span>
              </button>
              <div class="accordion-content">
                <p>
                  Once a refund is initiated, the amount usually reflects in
                  5–7 working days, depending on your bank.
                </p>
              </div>
            </div>
          </div>
        </div>

        <!-- TAB 4 -->
        <div class="tabs" data-tab="4">
          <div class="accordion-wrapper">
            <div class="accordion-item">
              <button type="button" class="accordion-header">
                <h4>How long will my order take to arrive?</h4>
                <span class="accordion-icon">+</span>
              </button>
              <div class="accordion-content">
                <p>
                  Ready to ship styles dispatch in 2–4 working days, and
                  made to measure styles in 7–9 days. Delivery time then
                  depends on your location. See our
                  <a href="shipping-policy.html">shipping policy</a>.
                </p>
              </div>
            </div>

            <div class="accordion-item">
              <button type="button" class="accordion-header">
                <h4>Is shipping free?</h4>
                <span class="accordion-icon">+</span>
              </button>
              <div class="accordion-content">
                <p>
                  Shipping is free on orders above ₹2,999. For smaller
                  orders, the shipping fee is shown in your bag before
                  payment.
                </p>
              </div>
            </div>

            <div class="accordion-item">
              <button type="button" class="accordion-header">
                <h4>How can I track my order?</h4>
                <span class="accordion-icon">+</span>
              </button>
              <div class="accordion-content">
                <p>
                  Once your order ships, you will get a tracking link by
                  email and SMS. You can also track it anytime from
                  <a href="dashboard.html#tab-2">your account</a>.
                </p>
              </div>
            </div>

            <div class="accordion-item">
              <button type="button" class="accordion-header">
                <h4>Do you deliver across India?</h4>
                <span class="accordion-icon">+</span>
              </button>
              <div class="accordion-content">
                <p>
                  Yes, we deliver pan-India. Enter your pincode on the bag
                  page to check delivery availability and the estimated
                  date.
                </p>
              </div>
            </div>
          </div>
        </div>

        <!-- TAB 5 -->
        <div class="tabs" data-tab="5">
          <div class="accordion-wrapper">
            <div class="accordion-item">
              <button type="button" class="accordion-header">
                <h4>Do you offer returns or exchanges?</h4>
                <span class="accordion-icon">+</span>
              </button>
              <div class="accordion-content">
                <p>
                  Yes, unused items with original tags can be returned or
                  exchanged within the return window mentioned in our
                  <a href="returns-exchange.html">returns &amp; exchange</a>
                  policy. Please contact us first so we can guide you.
                </p>
              </div>
            </div>

            <div class="accordion-item">
              <button type="button" class="accordion-header">
                <h4>How do I start a return or exchange?</h4>
                <span class="accordion-icon">+</span>
              </button>
              <div class="accordion-content">
                <p>
                  Open My Orders in your account, choose the delivered order
                  and select Return / Exchange. Our team will take it from
                  there.
                </p>
              </div>
            </div>

            <div class="accordion-item">
              <button type="button" class="accordion-header">
                <h4>What if I receive a damaged or wrong item?</h4>
                <span class="accordion-icon">+</span>
              </button>
              <div class="accordion-content">
                <p>
                  Contact us as soon as you receive the parcel with your
                  order number and a few photos. We will arrange the right
                  solution as per our policy.
                </p>
              </div>
            </div>

            <div class="accordion-item">
              <button type="button" class="accordion-header">
                <h4>Can made to measure items be returned?</h4>
                <span class="accordion-icon">+</span>
              </button>
              <div class="accordion-content">
                <p>
                  Made to measure pieces are stitched especially for you, so
                  different conditions may apply. Please check our returns
                  policy or ask our team before ordering.
                </p>
              </div>
            </div>
          </div>
        </div>

        <!-- TAB 6 -->
        <div class="tabs" data-tab="6">
          <div class="accordion-wrapper">
            <div class="accordion-item">
              <button type="button" class="accordion-header">
                <h4>How should I care for my embroidered outfit?</h4>
                <span class="accordion-icon">+</span>
              </button>
              <div class="accordion-content">
                <p>
                  We recommend dry cleaning for the first wash. Later, you
                  can hand wash gently in cold water with a mild detergent,
                  dry in shade, and iron on the reverse side at low heat.
                </p>
              </div>
            </div>

            <div class="accordion-item">
              <button type="button" class="accordion-header">
                <h4>Can I visit the store in person?</h4>
                <span class="accordion-icon">+</span>
              </button>
              <div class="accordion-content">
                <p>
                  Yes, you are welcome at our Hazratganj store in Lucknow.
                  Please call or WhatsApp us first so we can keep your
                  favourites ready. Find directions on the
                  <a href="contact.html#storeLocation">contact page</a>.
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
                  You can reach us by phone, WhatsApp or email from our
                  <a href="contact.html">contact page</a>. We usually reply
                  within one business day.
                </p>
              </div>
            </div>

            <div class="accordion-item">
              <button type="button" class="accordion-header">
                <h4>How do I join the Orizaa list?</h4>
                <span class="accordion-icon">+</span>
              </button>
              <div class="accordion-content">
                <p>
                  Add your email in the “Join the Orizaa List” box at the
                  bottom of any page to hear first about new collections and
                  exclusive offers.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="faq-secB">
    <div class="container">
      <div class="cta-box">
        <div class="heading">
          <span>Still Have a Question?</span>
          <h3>We Would Love to <br />Hear from You</h3>
          <p>
            Talk to us and let us help you find a piece you will love
            wearing.
          </p>
        </div>

        <div class="cta-btns">
          <a
            href="https://wa.me/919876543210"
            class="btn btn-white"
            target="_blank"
            rel="noopener"
          >
            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
            WhatsApp Us
          </a>
          <a href="tel:+919876543210" class="btn btn-outline-white">
            <i class="fa-solid fa-phone" aria-hidden="true"></i> Call Us
          </a>
        </div>

        <ul class="cta-points">
          <li>Reply within one business day</li>
          <li>Free styling advice</li>
          <li>Easy size help</li>
        </ul>
      </div>
    </div>
  </section>

@endsection