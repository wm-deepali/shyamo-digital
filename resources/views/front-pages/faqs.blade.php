@extends('layouts.app')
@section('title', 'Faqs | Mobile Accessories & Mobile Covers')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/faqs/faqs.css') }}">
@endpush

@section('content')


  <section class="comman-banner">
    <div class="container">
      <ul class="crumb">
        <li><a href="index.html">Home</a></li>
        <li><i class="fa-solid fa-chevron-right"></i></li>
        <li class="current">FAQs</li>
      </ul>

      <div class="banner-grid">
        <div class="banner-content">
          <p class="eyebrow">Help &amp; Information</p>

          <h1>
            Frequently Asked <br />
            <span>Questions</span>
          </h1>

          <p class="banner-text">
            Quick answers about mobile accessories, compatibility, orders,
            delivery and returns, all in one place.
          </p>

          <div class="banner-btns">
            <a href="contact.html#contact-form" class="btn btn-black">Contact Our Team</a>
            <a href="shop.html" class="btn btn-outline-black">Explore Collection</a>
          </div>
        </div>

        <div class="banner-visual">
          <span class="banner-panel"></span>
          <img src="{{ asset('assets/images/home/banner-hero.png')}}" alt="Goolie mobile accessories and covers" />
          <span class="banner-tag"><i class="fa-solid fa-headset"></i>Here to Help</span>
        </div>
      </div>
    </div>
  </section>

  <section class="faq-secA">
    <div class="container">
      <div class="heading">
        <span>Need Some Help?</span>
        <h3>
          Everything You Need <br />
          <span>to Know</span>
        </h3>
        <p>
          Choose a topic and find a quick answer before you shop, order or
          write to us.
        </p>
      </div>

      <div class="faq-grid">
        <!-- ========== LEFT : STICKY TAB NAV ========== -->
        <ul class="tab-nav">
          <li class="active" data-tab="1">
            <span class="tab-ico"><i class="fa-solid fa-mobile-screen-button"></i></span>
            <span class="tab-txt">Product &amp; Compatibility</span>
          </li>
          <li data-tab="2">
            <span class="tab-ico"><i class="fa-solid fa-credit-card"></i></span>
            <span class="tab-txt">Orders &amp; Payments</span>
          </li>
          <li data-tab="3">
            <span class="tab-ico"><i class="fa-solid fa-truck-fast"></i></span>
            <span class="tab-txt">Shipping &amp; Delivery</span>
          </li>
          <li data-tab="4">
            <span class="tab-ico"><i class="fa-solid fa-rotate-left"></i></span>
            <span class="tab-txt">Returns &amp; Replacements</span>
          </li>
          <li data-tab="5">
            <span class="tab-ico"><i class="fa-solid fa-headset"></i></span>
            <span class="tab-txt">Support &amp; Contact</span>
          </li>
        </ul>

        <!-- ========== RIGHT : ACCORDIONS ========== -->
        <div class="tab-nav-content">
          <!-- TAB 1 -->
          <div class="tabs active" data-tab="1">
            <div class="accordion-wrapper fq-list">
              <div class="accordion-item fq-item">
                <div class="accordion-header fq-head">
                  <h4>How can I find a cover compatible with my phone?</h4>
                  <span class="accordion-icon">+</span>
                </div>
                <div class="accordion-content fq-body">
                  <p>
                    Use the Find Accessories for Your Device section on the
                    homepage. Choose your phone brand and model, and you
                    will see covers made for your exact device.
                  </p>
                </div>
              </div>

              <div class="accordion-item fq-item">
                <div class="accordion-header fq-head">
                  <h4>
                    How can I check whether a product is compatible with my
                    phone?
                  </h4>
                  <span class="accordion-icon">+</span>
                </div>
                <div class="accordion-content fq-body">
                  <p>
                    Pick your brand from Apple, Samsung, OnePlus, Xiaomi,
                    Redmi, Vivo, OPPO, Realme or Motorola, then choose your
                    model to view compatible covers. Still unsure? Our team
                    will be happy to help from the
                    <a href="contact.html#contact-form">contact page</a>.
                  </p>
                </div>
              </div>

              <div class="accordion-item fq-item">
                <div class="accordion-header fq-head">
                  <h4>
                    How do I know if a charger is compatible with my device?
                  </h4>
                  <span class="accordion-icon">+</span>
                </div>
                <div class="accordion-content fq-body">
                  <p>
                    Check your phone's charging port type and its supported
                    charging speed. Pick a charger that matches the port and
                    offers the same or higher wattage.
                  </p>
                </div>
              </div>

              <div class="accordion-item fq-item">
                <div class="accordion-header fq-head">
                  <h4>What can I shop at Goolie?</h4>
                  <span class="accordion-icon">+</span>
                </div>
                <div class="accordion-content fq-body">
                  <p>
                    Our collection includes chargers and adapters, wireless
                    earbuds, earphones, charging cables, power banks and
                    mobile covers. Browse everything on the
                    <a href="shop.html">shop</a> page.
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- TAB 2 -->
          <div class="tabs" data-tab="2">
            <div class="accordion-wrapper fq-list">
              <div class="accordion-item fq-item">
                <div class="accordion-header fq-head">
                  <h4>What payment methods are available?</h4>
                  <span class="accordion-icon">+</span>
                </div>
                <div class="accordion-content fq-body">
                  <p>
                    Payment methods accepted on the store will be listed
                    here. Final details to be confirmed with the client.
                  </p>
                </div>
              </div>

              <div class="accordion-item fq-item">
                <div class="accordion-header fq-head">
                  <h4>Can I change or cancel my order?</h4>
                  <span class="accordion-icon">+</span>
                </div>
                <div class="accordion-content fq-body">
                  <p>
                    Change and cancellation terms will be listed here. Final
                    policy to be confirmed with the client. Meanwhile,
                    please
                    <a href="contact.html#contact-form">contact us</a> with
                    your order ID as early as possible.
                  </p>
                </div>
              </div>

              <div class="accordion-item fq-item">
                <div class="accordion-header fq-head">
                  <h4>Where can I find deals and offers?</h4>
                  <span class="accordion-icon">+</span>
                </div>
                <div class="accordion-content fq-body">
                  <p>
                    Special prices on selected mobile accessories and
                    everyday essentials are shown in the Deals &amp; Offers
                    section of the homepage, along with combo deals on
                    accessories that work well together.
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- TAB 3 -->
          <div class="tabs" data-tab="3">
            <div class="accordion-wrapper fq-list">
              <div class="accordion-item fq-item">
                <div class="accordion-header fq-head">
                  <h4>How can I track my order?</h4>
                  <span class="accordion-icon">+</span>
                </div>
                <div class="accordion-content fq-body">
                  <p>
                    Once your order is shipped, you will receive tracking
                    details. You can also check the status anytime from the
                    My Orders section of your account.
                  </p>
                </div>
              </div>

              <div class="accordion-item fq-item">
                <div class="accordion-header fq-head">
                  <h4>How long will my order take to arrive?</h4>
                  <span class="accordion-icon">+</span>
                </div>
                <div class="accordion-content fq-body">
                  <p>
                    Delivery timelines will be listed here. Final details to
                    be confirmed with the client. For order updates, you can
                    also reach us from the
                    <a href="contact.html#contact-form">contact page</a>.
                  </p>
                </div>
              </div>

              <div class="accordion-item fq-item">
                <div class="accordion-header fq-head">
                  <h4>Is shipping free?</h4>
                  <span class="accordion-icon">+</span>
                </div>
                <div class="accordion-content fq-body">
                  <p>
                    Shipping charges, including any free shipping offer,
                    will be listed here. Final details to be confirmed with
                    the client.
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- TAB 4 -->
          <div class="tabs" data-tab="4">
            <div class="accordion-wrapper fq-list">
              <div class="accordion-item fq-item">
                <div class="accordion-header fq-head">
                  <h4>How can I request a return or replacement?</h4>
                  <span class="accordion-icon">+</span>
                </div>
                <div class="accordion-content fq-body">
                  <p>
                    Return and replacement terms, including the time window
                    and conditions, will be listed here. Final policy to be
                    confirmed with the client.
                  </p>
                </div>
              </div>

              <div class="accordion-item fq-item">
                <div class="accordion-header fq-head">
                  <h4>What should I do if I receive a damaged product?</h4>
                  <span class="accordion-icon">+</span>
                </div>
                <div class="accordion-content fq-body">
                  <p>
                    Send us an enquiry from the
                    <a href="contact.html#contact-form">contact page</a> and
                    choose Return &amp; Replacement as the enquiry type. Add
                    your order ID so our team can assist you faster.
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- TAB 5 -->
          <div class="tabs" data-tab="5">
            <div class="accordion-wrapper fq-list">
              <div class="accordion-item fq-item">
                <div class="accordion-header fq-head">
                  <h4>How can I contact Goolie's customer support?</h4>
                  <span class="accordion-icon">+</span>
                </div>
                <div class="accordion-content fq-body">
                  <p>
                    You can reach our support team through the
                    <a href="contact.html">Contact page</a>. Support email,
                    phone number and timings will be added here once
                    confirmed.
                  </p>
                </div>
              </div>

              <div class="accordion-item fq-item">
                <div class="accordion-header fq-head">
                  <h4>What can I ask in the enquiry form?</h4>
                  <span class="accordion-icon">+</span>
                </div>
                <div class="accordion-content fq-body">
                  <p>
                    You can choose from Product Information, Product
                    Compatibility, Order Status, Payment Related, Shipping
                    &amp; Delivery, Return &amp; Replacement or General
                    Enquiry. Add your order ID if your question is about an
                    existing order.
                  </p>
                </div>
              </div>

              <div class="accordion-item fq-item">
                <div class="accordion-header fq-head">
                  <h4>How long does it take to receive a response?</h4>
                  <span class="accordion-icon">+</span>
                </div>
                <div class="accordion-content fq-body">
                  <p>
                    Our response time will be listed here. Final details to
                    be confirmed with the client.
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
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