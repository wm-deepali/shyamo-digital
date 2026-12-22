@extends('layouts.app')
@section('title', 'Contact Us | Orizaa in Style')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/sass/contact/contact.css') }}">
@endpush

@section('content')

  <section class="comman-banner">
    <!-- full background image -->
    <div class="banner-visual">
      <img
        src="{{ asset('assets/images/new/banner2.png') }}"
        alt="Orizaa Chikankari collection"
      />
      <div class="img-tag">
        <span class="tag-gem"></span>
        <span class="tag-text">
          <b>Personal Assistance</b>
          <small>We reply within one business day</small>
        </span>
      </div>
    </div>

    <div class="container">
      <ul class="crumb">
        <li><a href="index.html">Home</a></li>
        <li><i class="fa-solid fa-chevron-right"></i></li>
        <li class="current">Contact Us</li>
      </ul>

      <div class="banner-grid">
        <div class="banner-content">
          <span class="eyebrow">Get in Touch</span>
          <h1 class="banner-title">Contact Orizaa</h1>
          <p class="banner-desc">
            Questions about a set, fabric, tailoring or your order? Our team
            is happy to help, just one message away.
          </p>
        </div>
      </div>
    </div>
  </section>

  <section class="contact-secA texture">
    <div class="container">
      <ul class="quick-bar">
        <li>
          <div class="qb-ico">
            <i class="fa-solid fa-phone" aria-hidden="true"></i>
          </div>
          <div class="qb-text">
            <small>Call Us</small>
            <a href="tel:+919911645425">+91 99116 45425</a>
            <p>Mon – Sat, 10:30 AM – 8:30 PM</p>
          </div>
        </li>
        <li>
          <div class="qb-ico">
            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
          </div>
          <div class="qb-text">
            <small>WhatsApp</small>
            <a
              href="https://wa.me/919911645425"
              target="_blank"
              rel="noopener"
              >+91 99116 45425</a
            >
            <p>Quick replies, photos welcome</p>
          </div>
        </li>
        <li>
          <div class="qb-ico">
            <i class="fa-solid fa-envelope" aria-hidden="true"></i>
          </div>
          <div class="qb-text">
            <small>Email Us</small>
            <a href="mailto:hello@orizaa.com">hello@orizaa.com</a>
            <p>We reply within one business day</p>
          </div>
        </li>
        <li>
          <div class="qb-ico">
            <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
          </div>
          <div class="qb-text">
            <small>Visit Us</small>
            <a href="#storeLocation">Mahanagar, Lucknow</a>
            <p>Open all seven days</p>
          </div>
        </li>
      </ul>
    </div>
  </section>

  <section class="contact-secB">
    <div class="container">
      <div class="heading">
        <span>Write to Us</span>
        <h3>Tell Us What <span>You Need</span></h3>
        <p>
          Share a few details and our team will get back to you with the
          right help.
        </p>
      </div>

      <div class="ct-layout">
        <div class="ct-form-card">
          <div class="ct-form-head">
            <h4>Send Us an Enquiry</h4>
            <p>Fill in the details below and we will take it from there.</p>
          </div>

          <form
            id="contactForm"
            class="form ct-form"
            action=""
            method="post"
            novalidate
          >
@csrf
            <div class="ct-fields">
              <div class="form-group">
                <input
                  type="text"
                  class="form-control"
                  id="cName"
                  name="name"
                  placeholder=" "
                  autocomplete="name"
                  required
                />
                <label for="cName">Full Name *</label>
                <span class="error" hidden></span>
              </div>

              <div class="form-group">
                <input
                  type="tel"
                  class="form-control"
                  id="cPhone"
                  name="phone"
                  placeholder=" "
                  autocomplete="tel"
                  required
                />
                <label for="cPhone">Phone Number *</label>
                <span class="error" hidden></span>
              </div>

              <div class="form-group">
                <input
                  type="email"
                  class="form-control"
                  id="cEmail"
                  name="email"
                  placeholder=" "
                  autocomplete="email"
                  required
                />
                <label for="cEmail">Email Address *</label>
                <span class="error" hidden></span>
              </div>

              <div class="form-group">
                <select class="form-control" id="cType" name="type">
                  <option value="">Enquiry Type</option>
                  <option value="Style Enquiry">Style Enquiry</option>
                  <option value="Size Guidance">
                    Size &amp; Tailoring Guidance
                  </option>
                  <option value="Product Availability">
                    Product Availability
                  </option>
                  <option value="Order Assistance">Order Assistance</option>
                  <option value="Returns and Exchange">
                    Returns &amp; Exchange
                  </option>
                  <option value="General Enquiry">General Enquiry</option>
                </select>
              </div>

              <div class="form-group ct-full">
                <textarea
                  class="form-control"
                  id="cMessage"
                  name="message"
                  placeholder=" "
                  required
                ></textarea>
                <label for="cMessage">Your Message *</label>
                <span class="error" hidden></span>
              </div>
            </div>

            <p class="ct-status" id="ctStatus" role="alert" hidden></p>

            <div class="ct-actions">
              <button type="submit" class="btn btn-primary">
                Send Enquiry
                <i
                  class="fa-solid fa-arrow-right-long"
                  aria-hidden="true"
                ></i>
              </button>
              <p class="ct-note">
                <i class="fa-solid fa-lock" aria-hidden="true"></i>
                Your details are safe with us.
              </p>
            </div>
          </form>
        </div>

        <aside class="ct-side">
          <div class="side-card">
            <h4>Contact Details</h4>
            <ul class="side-list">
              <li>
                <div class="sd-ico">
                  <i class="fa-solid fa-phone" aria-hidden="true"></i>
                </div>
                <div>
                  <b>Phone</b>
                  <a href="tel:+919911645425">+91 99116 45425</a>
                </div>
              </li>
              <li>
                <div class="sd-ico">
                  <i class="fa-solid fa-envelope" aria-hidden="true"></i>
                </div>
                <div>
                  <b>Email</b>
                  <a href="mailto:hello@orizaa.com">hello@orizaa.com</a>
                </div>
              </li>
              <li>
                <div class="sd-ico">
                  <i
                    class="fa-solid fa-location-dot"
                    aria-hidden="true"
                  ></i>
                </div>
                <div>
                  <b>Store Address</b>
                  <p>
                    New Gole Market, Mahanagar, Lucknow, Uttar Pradesh,
                    India – 226006
                  </p>
                </div>
              </li>
            </ul>
          </div>

          <div class="side-card side-follow">
            <p>Follow our latest edits</p>
            <ul class="ct-social">
              <li>
                <a
                  href="https://www.instagram.com/orizaa.style/"
                  target="_blank"
                  rel="noopener"
                  aria-label="Instagram"
                  ><i class="fa-brands fa-instagram" aria-hidden="true"></i
                ></a>
              </li>
              <li>
                <a
                  href="https://www.facebook.com/orizaastyle/"
                  target="_blank"
                  rel="noopener"
                  aria-label="Facebook"
                  ><i class="fa-brands fa-facebook-f" aria-hidden="true"></i
                ></a>
              </li>
              <li>
                <a
                  href="https://www.youtube.com/@OrizaaStyle"
                  target="_blank"
                  rel="noopener"
                  aria-label="YouTube"
                  ><i class="fa-brands fa-youtube" aria-hidden="true"></i
                ></a>
              </li>
            </ul>
          </div>
        </aside>
      </div>
    </div>
  </section>

  <section class="contact-secC">
    <div class="container">
      <div class="help-split">
        <figure class="help-media">
          <img
            src="{{ asset('assets/images/new/lk.png') }}"
            alt="Orizaa Chikankari suit"
            loading="lazy"
          />
          <figcaption class="help-badge">
            <b>Free Styling Advice</b>
            <small>On call, chat or in store</small>
          </figcaption>
        </figure>

        <div class="help-body">
          <div class="heading">
            <span>How Can We Help</span>
            <h3>
              Here for Every<br />
              <span>Little Question</span>
            </h3>
            <p>
              From choosing an unstitched set to tracking your parcel, these
              are the things we help with most.
            </p>
          </div>

          <ol class="help-list">
            <li>
              <div class="help-ico">
                <i
                  class="fa-solid fa-wand-magic-sparkles"
                  aria-hidden="true"
                ></i>
              </div>
              <div>
                <h4>Styling Help</h4>
                <p>
                  Not sure what to pick for an occasion? We will suggest
                  sets that suit you.
                </p>
              </div>
            </li>
            <li>
              <div class="help-ico">
                <i
                  class="fa-solid fa-ruler-combined"
                  aria-hidden="true"
                ></i>
              </div>
              <div>
                <h4>Size &amp; Tailoring Guidance</h4>
                <p>
                  Share your measurements and we will help you get your
                  unstitched set tailored to the right fit.
                </p>
              </div>
            </li>
            <li>
              <div class="help-ico">
                <i class="fa-solid fa-box-open" aria-hidden="true"></i>
              </div>
              <div>
                <h4>Order Support</h4>
                <p>
                  Tracking, delivery or payment questions, we will sort them
                  out for you.
                </p>
              </div>
            </li>
            <li>
              <div class="help-ico">
                <i class="fa-solid fa-rotate-left" aria-hidden="true"></i>
              </div>
              <div>
                <h4>Returns &amp; Exchange</h4>
                <p>
                  We will guide you through each step of a return or an
                  exchange.
                </p>
              </div>
            </li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <section class="contact-secD texture" id="storeLocation">
    <div class="container">
      <div class="heading">
        <span>Visit Us</span>
        <h3>See Orizaa <span>in Person</span></h3>
        <p>
          Prefer to see the fabric and embroidery up close? Come and meet
          our team.
        </p>
      </div>

      <div class="loc-stage">
        <div class="loc-map">
          <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3558.915543145934!2d80.95560656105953!3d26.87442427657284!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x399bfd6593d3971f%3A0x4058a2501c5449b3!2sGole%20Market%2C%20Mahanagar%2C%20Lucknow%2C%20Uttar%20Pradesh%20226006!5e0!3m2!1sen!2sin!4v1795517759180!5m2!1sen!2sin"
            width="600"
            height="450"
            style="border: 0"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="strict-origin-when-cross-origin"
          ></iframe>
        </div>

        <div class="loc-card">
          <small class="loc-tag">Flagship Store</small>
          <h4>Orizaa in Style, Mahanagar</h4>

          <ul class="loc-meta">
            <li>
              <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
              <div>
                <b>Address</b>
                <p>
                  New Gole Market, Mahanagar, Lucknow, Uttar Pradesh, India
                  – 226006
                </p>
              </div>
            </li>
            <li>
              <i class="fa-regular fa-clock" aria-hidden="true"></i>
              <div>
                <b>Visiting Hours</b>
                <p>
                  Mon – Sat: 10:30 AM – 8:30 PM<br />Sunday: 11:00 AM – 7:00
                  PM
                </p>
              </div>
            </li>
            <li>
              <i class="fa-solid fa-phone" aria-hidden="true"></i>
              <div>
                <b>Before You Visit</b>
                <p>
                  Call or WhatsApp us on +91 99116 45425 first, so we can
                  keep your favourites ready.
                </p>
              </div>
            </li>
          </ul>

          <a
            href="https://www.google.com/maps/dir/?api=1&destination=New+Gole+Market,+Mahanagar,+Lucknow+226006"
            class="btn btn-primary"
            target="_blank"
            rel="noopener"
          >
            Get Directions
            <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i>
          </a>
        </div>
      </div>
    </div>
  </section>

  <section class="contact-secE">
    <div class="container">
      <div class="faq-grid">
        <div class="faq-intro">
          <div class="heading">
            <span>Quick Answers</span>
            <h3>Before You <span>Write to Us</span></h3>
            <p>The questions we hear most often, answered in one place.</p>
          </div>

          <div class="faq-help">
            <p>Did not find your answer? Talk to our team directly.</p>
            <a href="tel:+919911645425" class="btn btn-outline-black">
              <i class="fa-solid fa-phone" aria-hidden="true"></i> Call Us
              Now
            </a>
          </div>
        </div>

        <div class="accordion-wrapper">
          <div class="accordion-item">
            <button type="button" class="accordion-header">
              <h4>How soon will I hear back?</h4>
              <span class="accordion-icon">+</span>
            </button>
            <div class="accordion-content">
              <p>
                We usually reply within one business day. For quicker help,
                you can call or message us on WhatsApp.
              </p>
            </div>
          </div>

          <div class="accordion-item">
            <button type="button" class="accordion-header">
              <h4>Can you help me with sizing and tailoring?</h4>
              <span class="accordion-icon">+</span>
            </button>
            <div class="accordion-content">
              <p>
                Yes. Share your measurements and the style you like, and our
                team will guide you on getting your unstitched set tailored
                to the right fit.
              </p>
            </div>
          </div>

          <div class="accordion-item">
            <button type="button" class="accordion-header">
              <h4>Can I check if a set is available?</h4>
              <span class="accordion-icon">+</span>
            </button>
            <div class="accordion-content">
              <p>
                Of course. Send us the product name or link and we will
                confirm availability for you.
              </p>
            </div>
          </div>

          <div class="accordion-item">
            <button type="button" class="accordion-header">
              <h4>I need help with an existing order. What should I do?</h4>
              <span class="accordion-icon">+</span>
            </button>
            <div class="accordion-content">
              <p>
                Please contact us with your order details and our team will
                check it for you.
              </p>
            </div>
          </div>

          <div class="accordion-item">
            <button type="button" class="accordion-header">
              <h4>Can I visit and see the collection in person?</h4>
              <span class="accordion-icon">+</span>
            </button>
            <div class="accordion-content">
              <p>
                Yes, you are welcome at our New Gole Market, Mahanagar
                store. Please call or WhatsApp us before visiting so we can
                be ready for you.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="contact-secF">
    <div class="container">
      <div class="cta-box">
        <div class="heading">
          <span>Still Have a Question?</span>
          <h3>We Would Love to <br />Hear from You</h3>
          <p>
            Talk to us and let us help you find an unstitched set you will
            love wearing.
          </p>
        </div>

        <div class="cta-btns">
          <a
            href="https://wa.me/919911645425"
            class="btn btn-white"
            target="_blank"
            rel="noopener"
          >
            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
            WhatsApp Us
          </a>
          <a href="tel:+919911645425" class="btn btn-outline-white">
            <i class="fa-solid fa-phone" aria-hidden="true"></i> Call Us
          </a>
        </div>

        <ul class="cta-points">
          <li>Reply within one business day</li>
          <li>Free styling advice</li>
          <li>Easy tailoring help</li>
        </ul>
      </div>
    </div>
  </section>

@endsection