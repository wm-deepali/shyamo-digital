@extends('layouts.app')
@section('title', 'Contact Us | Mobile Accessories & Mobile Covers')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/sass/contact/contact.css') }}">
@endpush

@section('content')


      <section class="comman-banner">
        <div class="container">
          <ul class="crumb">
            <li><a href="{{ route('home') }}">Home</a></li>
            <li><i class="fa-solid fa-chevron-right"></i></li>
            <li class="current">Contact Us</li>
          </ul>

          <div class="banner-grid">
            <div class="banner-content">
              <p class="eyebrow">We're Here to Help</p>

              <h1>
                Let's Talk. <br />
                <span>We're Just a Message Away.</span>
              </h1>

              <p class="banner-text">
                Have a question about a product, need help with your order or
                looking for the right accessory for your device? We're here to
                make things easier.
              </p>

              <div class="banner-btns">
                <a href="#contact-form" class="btn btn-black">Get in Touch</a>
              </div>
            </div>

            <div class="banner-visual">
              <span class="banner-panel"></span>
              <img
                src="{{ asset('assets/images/home/banner-hero.png')}}"
                alt="Contact Goolie for mobile accessories and covers"
              />
              <span class="banner-tag"
                ><i class="fa-solid fa-headset"></i>Here to Help</span
              >
            </div>
          </div>
        </div>
      </section>

      <section class="contact-secA">
        <div class="container">
          <ul class="ci-list">
            <li class="ci-card">
              <span class="ci-ico"><i class="fa-solid fa-phone"></i></span>
              <h4>Call Us</h4>
              <p>Speak with our support team.</p>
              <a href="tel:+91XXXXXXXXXX" class="ci-link">+91 XXXXX XXXXX</a>
            </li>

            <li class="ci-card">
              <span class="ci-ico"><i class="fa-brands fa-whatsapp"></i></span>
              <h4>WhatsApp</h4>
              <p>Get quick assistance.</p>
              <a
                href="https://wa.me/91XXXXXXXXXX"
                target="_blank"
                rel="noopener"
                class="ci-link"
                >Chat with Us</a
              >
            </li>

            <li class="ci-card">
              <span class="ci-ico"><i class="fa-solid fa-envelope"></i></span>
              <h4>Email Us</h4>
              <p>Send us your queries.</p>
              <a href="mailto:support@example.com" class="ci-link"
                >Support Email</a
              >
            </li>

            <li class="ci-card">
              <span class="ci-ico"><i class="fa-solid fa-clock"></i></span>
              <h4>Support Hours</h4>
              <p>We're available to help.</p>
              <span class="ci-link">Business Hours</span>
            </li>
          </ul>
        </div>
      </section>

      <section class="contact-secB" id="contact-form">
        <div class="container">
          <div class="heading">
            <span>Send Us a Message</span>
            <h3>How Can We Help <br /><span>You Today?</span></h3>
            <p>
              Whether it's a product question, order update or anything else,
              tell us what you need. Our team will be happy to assist.
            </p>
          </div>

          <div class="cf-grid">
            <!-- ========== FORM ========== -->
            <div class="cf-card">
              <div class="cf-head">
                <h4>Send Us an Enquiry</h4>
                <p>Fill in the details below and we'll get back to you.</p>
              </div>

              <form class="form cf-form" action="javascript:void(0)">
                <div class="cf-row">
                  <div class="form-group">
                    <input
                      type="text"
                      id="cfName"
                      name="name"
                      placeholder=" "
                      required
                    />
                    <label for="cfName">Full Name *</label>
                  </div>

                  <div class="form-group">
                    <input
                      type="tel"
                      id="cfPhone"
                      name="phone"
                      placeholder=" "
                      required
                    />
                    <label for="cfPhone">Phone Number *</label>
                  </div>

                  <div class="form-group">
                    <input
                      type="email"
                      id="cfEmail"
                      name="email"
                      placeholder=" "
                      required
                    />
                    <label for="cfEmail">Email Address *</label>
                  </div>

                  <div class="form-group">
                    <select id="cfType" name="enquiry_type" required>
                      <option value="">Select your enquiry type</option>
                      <option>Product Information</option>
                      <option>Product Compatibility</option>
                      <option>Order Status</option>
                      <option>Payment Related</option>
                      <option>Shipping &amp; Delivery</option>
                      <option>Return &amp; Replacement</option>
                      <option>General Enquiry</option>
                    </select>
                    <label for="cfType">Enquiry Type *</label>
                  </div>

                  <div class="form-group cf-full">
                    <input
                      type="text"
                      id="cfOrder"
                      name="order_id"
                      placeholder=" "
                    />
                    <label for="cfOrder">Order ID (Optional)</label>
                  </div>

                  <div class="form-group cf-full">
                    <textarea
                      id="cfMsg"
                      name="message"
                      placeholder=" "
                      required
                    ></textarea>
                    <label for="cfMsg">Your Message *</label>
                  </div>
                </div>

                <div class="submit-grp text-left cf-submit">
                  <button type="submit" class="btn btn-black">
                    Send Enquiry
                    <svg
                      viewBox="0 0 24 24"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="1.8"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    >
                      <path d="M4 12h16M14 6l6 6-6 6"></path>
                    </svg>
                  </button>
                  <p class="cf-note">
                    Your information will be handled according to our
                    <a href="javascript:void(0)">Privacy Policy</a>.
                  </p>
                </div>
              </form>
            </div>

            <!-- ========== RIGHT SIDE ========== -->
            <div class="cf-side">
              <aside class="cf-info">
                <h4 class="cf-info-title">Contact Details</h4>

                <ul class="cf-list">
                  <li>
                    <span class="cf-ico"
                      ><i class="fa-solid fa-phone"></i
                    ></span>
                    <div>
                      <small>Phone</small>
                      <a href="tel:+91XXXXXXXXXX">+91 XXXXX XXXXX</a>
                    </div>
                  </li>
                  <li>
                    <span class="cf-ico"
                      ><i class="fa-solid fa-envelope"></i
                    ></span>
                    <div>
                      <small>Email</small>
                      <a href="mailto:support@example.com"
                        >support@example.com</a
                      >
                    </div>
                  </li>
                  <li>
                    <span class="cf-ico"
                      ><i class="fa-brands fa-whatsapp"></i
                    ></span>
                    <div>
                      <small>WhatsApp Support</small>
                      <a
                        href="https://wa.me/91XXXXXXXXXX"
                        target="_blank"
                        rel="noopener"
                        >Chat with Us</a
                      >
                    </div>
                  </li>
                  <li>
                    <span class="cf-ico"
                      ><i class="fa-solid fa-clock"></i
                    ></span>
                    <div>
                      <small>Support Availability</small>
                      <span>Mon – Sat, 10 AM – 7 PM</span>
                    </div>
                  </li>
                </ul>
              </aside>

              <div class="cf-follow">
                <h4>Follow our latest edits</h4>
                <ul class="cf-social">
                  <li>
                    <a href="javascript:void(0)" aria-label="Instagram"
                      ><i class="fa-brands fa-instagram"></i
                    ></a>
                  </li>
                  <li>
                    <a href="javascript:void(0)" aria-label="Facebook"
                      ><i class="fa-brands fa-facebook-f"></i
                    ></a>
                  </li>
                  <li>
                    <a href="javascript:void(0)" aria-label="Pinterest"
                      ><i class="fa-brands fa-pinterest-p"></i
                    ></a>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="contact-secC">
        <div class="container">
          <div class="hp-grid">
            <div class="hp-left">
              <div class="heading">
                <span>Customer Support</span>
                <h3>We're Here for <span>Every Little Query.</span></h3>
                <p>
                  From choosing the right accessory to tracking your order,
                  we're here to make your Goolie experience simple.
                </p>
              </div>
            </div>

            <ul class="hp-list">
              <li>
                <a
                  href="#contact-form"
                  class="hp-row"
                  data-type="Product Compatibility"
                >
                  <span class="hp-ico"
                    ><i class="fa-solid fa-mobile-screen-button"></i
                  ></span>
                  <span class="hp-info">
                    <h4>Product &amp; Compatibility Help</h4>
                    <p>
                      Need help finding the right cover or accessory for your
                      phone model?
                    </p>
                  </span>
                  <span class="hp-go">
                    Get Product Help
                    <i class="fa-solid fa-arrow-right"></i>
                  </span>
                </a>
              </li>

              <li>
                <a href="#contact-form" class="hp-row" data-type="Order Status">
                  <span class="hp-ico"
                    ><i class="fa-solid fa-truck-fast"></i
                  ></span>
                  <span class="hp-info">
                    <h4>Order &amp; Delivery Support</h4>
                    <p>
                      Questions about order confirmation, shipping or delivery
                      updates?
                    </p>
                  </span>
                  <span class="hp-go">
                    Get Order Help
                    <i class="fa-solid fa-arrow-right"></i>
                  </span>
                </a>
              </li>

              <li>
                <a
                  href="#contact-form"
                  class="hp-row"
                  data-type="Return &amp; Replacement"
                >
                  <span class="hp-ico"
                    ><i class="fa-solid fa-rotate-left"></i
                  ></span>
                  <span class="hp-info">
                    <h4>Returns &amp; Replacements</h4>
                    <p>
                      Need assistance with an eligible return, replacement or
                      damaged product?
                    </p>
                  </span>
                  <span class="hp-go">
                    Get Return Help
                    <i class="fa-solid fa-arrow-right"></i>
                  </span>
                </a>
              </li>

              <li>
                <a
                  href="#contact-form"
                  class="hp-row"
                  data-type="Payment Related"
                >
                  <span class="hp-ico"
                    ><i class="fa-solid fa-credit-card"></i
                  ></span>
                  <span class="hp-info">
                    <h4>Payment &amp; Checkout Help</h4>
                    <p>
                      Facing an issue while placing an order or completing
                      payment?
                    </p>
                  </span>
                  <span class="hp-go">
                    Get Payment Help
                    <i class="fa-solid fa-arrow-right"></i>
                  </span>
                </a>
              </li>
            </ul>
          </div>
        </div>
      </section>

      <section class="contact-secD">
        <div class="container">
          <div class="sc-grid">
            <div class="sc-pic">
              <div class="sc-arch">
                <img
                  src="{{ asset('assets/images/home/contact.jpg') }}"
                  alt="Stay connected with Goolie"
                  loading="lazy"
                />
              </div>
            </div>

            <div class="sc-right">
              <div class="heading">
                <span>Follow Our Journey</span>
                <h3>Stay Connected <br /><span>with Goolie.</span></h3>
                <p>
                  Discover new arrivals, explore our latest products and stay
                  updated with everything happening at Goolie.
                </p>
              </div>

              <ul class="sc-social">
                <li>
                  <a href="javascript:void(0)" target="_blank" rel="noopener">
                    <span class="sc-ico"
                      ><i class="fa-brands fa-instagram"></i
                    ></span>
                    <span class="sc-name">Instagram</span>
                    <i class="sc-go fa-solid fa-arrow-up-right"></i>
                  </a>
                </li>
                <li>
                  <a href="javascript:void(0)" target="_blank" rel="noopener">
                    <span class="sc-ico"
                      ><i class="fa-brands fa-facebook-f"></i
                    ></span>
                    <span class="sc-name">Facebook</span>
                    <i class="sc-go fa-solid fa-arrow-up-right"></i>
                  </a>
                </li>
                <li>
                  <a href="javascript:void(0)" target="_blank" rel="noopener">
                    <span class="sc-ico"
                      ><i class="fa-brands fa-youtube"></i
                    ></span>
                    <span class="sc-name">YouTube</span>
                    <i class="sc-go fa-solid fa-arrow-up-right"></i>
                  </a>
                </li>
                <li>
                  <a href="javascript:void(0)" target="_blank" rel="noopener">
                    <span class="sc-ico"
                      ><i class="fa-brands fa-x-twitter"></i
                    ></span>
                    <span class="sc-name">X</span>
                    <i class="sc-go fa-solid fa-arrow-up-right"></i>
                  </a>
                </li>
                <li>
                  <a href="javascript:void(0)" target="_blank" rel="noopener">
                    <span class="sc-ico"
                      ><i class="fa-brands fa-pinterest-p"></i
                    ></span>
                    <span class="sc-name">Pinterest</span>
                    <i class="sc-go fa-solid fa-arrow-up-right"></i>
                  </a>
                </li>
                <li>
                  <a href="javascript:void(0)" target="_blank" rel="noopener">
                    <span class="sc-ico"
                      ><i class="fa-brands fa-linkedin-in"></i
                    ></span>
                    <span class="sc-name">LinkedIn</span>
                    <i class="sc-go fa-solid fa-arrow-up-right"></i>
                  </a>
                </li>
              </ul>

              <div class="sc-foot">
                <a href="#contact-form" class="btn btn-black">Contact Us</a>
                <a href="shop.html" class="btn btn-outline-black"
                  >Explore Collection</a
                >
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="contact-secE">
        <div class="container">
          <div class="heading">
            <span>Find Us</span>
            <h3>
              We'd Love to Connect <br />
              <span>in Person.</span>
            </h3>
            <p>Looking to visit us? Find our location and get directions.</p>
          </div>

          <div class="vu-wrap">
            <div class="vu-grid">
              <!-- ========== ADDRESS CARD ========== -->
              <div class="vu-card">
                <ul class="vu-list">
                  <li>
                    <span class="vu-ico"
                      ><i class="fa-solid fa-store"></i
                    ></span>
                    <div>
                      <small>Showroom</small>
                      <strong>Showroom Name</strong>
                    </div>
                  </li>
                  <li>
                    <span class="vu-ico"
                      ><i class="fa-solid fa-location-dot"></i
                    ></span>
                    <div>
                      <small>Address</small>
                      <span>Complete address, City, State – PIN Code</span>
                    </div>
                  </li>
                  <li>
                    <span class="vu-ico"
                      ><i class="fa-solid fa-clock"></i
                    ></span>
                    <div>
                      <small>Visiting Hours</small>
                      <span>Days, 00 AM – 00 PM</span>
                    </div>
                  </li>
                  <li>
                    <span class="vu-ico"
                      ><i class="fa-solid fa-phone"></i
                    ></span>
                    <div>
                      <small>Contact Number</small>
                      <a href="tel:+91XXXXXXXXXX">+91 XXXXX XXXXX</a>
                    </div>
                  </li>
                </ul>

                <div class="vu-foot">
                  <a
                    href="https://www.google.com/maps/dir/?api=1&destination=New+Delhi+India"
                    target="_blank"
                    rel="noopener"
                    class="btn btn-black"
                  >
                    Get Directions
                    <svg
                      viewBox="0 0 24 24"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="1.8"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    >
                      <path d="M4 12h16M14 6l6 6-6 6"></path>
                    </svg>
                  </a>
                </div>
              </div>

              <!-- ========== GOOGLE MAP ========== -->
              <div class="vu-map">
                <iframe
                  src="https://www.google.com/maps?q=New+Delhi+India&output=embed"
                  title="Goolie location"
                  loading="lazy"
                  allowfullscreen
                  referrerpolicy="no-referrer-when-downgrade"
                ></iframe>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="contact-secF">
        <div class="container">
          <div class="fq-grid">
            <!-- ========== LEFT ========== -->
            <div class="fq-left">
              <div class="heading">
                <span>Quick Answers</span>
                <h3>
                  Have a Question?<br />
                  <span>We Have Answers.</span>
                </h3>
                <p>
                  Find answers to some common questions about shopping and
                  getting support from Goolie.
                </p>
              </div>

              <div class="fq-help">
                <h4>Still need help?</h4>
                <p>Our support team is here to help with your questions.</p>
                <a href="#contact-form" class="btn btn-black"
                  >Contact Our Team</a
                >
              </div>
            </div>

            <!-- ========== RIGHT : ACCORDION ========== -->
            <div class="accordion-wrapper fq-list">
              <div class="accordion-item fq-item">
                <div class="accordion-header fq-head">
                  <h4>How can I contact Goolie's customer support?</h4>
                  <span class="accordion-icon">+</span>
                </div>
                <div class="accordion-content fq-body">
                  <p>
                    You can reach our support team through the Contact page.
                    Support email, phone number and timings will be added here
                    once confirmed.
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
                    Use the Find Accessories for Your Device section on the
                    homepage. Choose your phone brand and model, and you will
                    see covers made for your exact device.
                  </p>
                </div>
              </div>

              <div class="accordion-item fq-item">
                <div class="accordion-header fq-head">
                  <h4>How can I track my order?</h4>
                  <span class="accordion-icon">+</span>
                </div>
                <div class="accordion-content fq-body">
                  <p>
                    Once your order is shipped, you will receive tracking
                    details. You can also check the status anytime from the My
                    Orders section of your account.
                  </p>
                </div>
              </div>

              <div class="accordion-item fq-item">
                <div class="accordion-header fq-head">
                  <h4>How can I request a return or replacement?</h4>
                  <span class="accordion-icon">+</span>
                </div>
                <div class="accordion-content fq-body">
                  <p>
                    Return and replacement terms, including the time window and
                    conditions, will be listed here. Final policy to be
                    confirmed with the client.
                  </p>
                </div>
              </div>

              <div class="accordion-item fq-item">
                <div class="accordion-header fq-head">
                  <h4>What payment methods are available?</h4>
                  <span class="accordion-icon">+</span>
                </div>
                <div class="accordion-content fq-body">
                  <p>
                    Payment methods accepted on the store will be listed here.
                    Final details to be confirmed with the client.
                  </p>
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