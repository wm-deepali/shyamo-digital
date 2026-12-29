@extends('layouts.app')
@section('title', 'Contact Us | Mobile Accessories & Mobile Covers')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/contact/contact.css') }}">
@endpush

@section('content')
  @php
    $socials = $setting->socialLinks();
    $arrow = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h16M14 6l6 6-6 6"></path></svg>';
  @endphp

  @include('partials.page-hero', ['page' => 'contact', 'crumb' => 'Contact Us', 'icon' => 'fa-headset'])

  <section class="contact-secA">
    <div class="container">
      <ul class="ci-list">
        @if ($setting->phone)
          <li class="ci-card">
            <span class="ci-ico"><i class="fa-solid fa-phone"></i></span>
            <h4>Call Us</h4>
            <p>Speak with our support team.</p>
            <a href="tel:{{ $tel }}" class="ci-link">{{ $setting->phone }}</a>
          </li>
        @endif
        @if ($setting->whatsapp_url)
          <li class="ci-card">
            <span class="ci-ico"><i class="fa-brands fa-whatsapp"></i></span>
            <h4>WhatsApp</h4>
            <p>Get quick assistance.</p>
            <a href="{{ $setting->whatsapp_url }}" target="_blank" rel="noopener" class="ci-link">Chat with Us</a>
          </li>
        @endif
        @if ($setting->support_email)
          <li class="ci-card">
            <span class="ci-ico"><i class="fa-solid fa-envelope"></i></span>
            <h4>Email Us</h4>
            <p>Send us your queries.</p>
            <a href="mailto:{{ $setting->support_email }}" class="ci-link">{{ $setting->support_email }}</a>
          </li>
        @endif
        @if ($setting->business_hours)
          <li class="ci-card">
            <span class="ci-ico"><i class="fa-solid fa-clock"></i></span>
            <h4>Support Hours</h4>
            <p>We're available to help.</p>
            <span class="ci-link">{{ $setting->business_hours }}</span>
          </li>
        @endif
      </ul>
    </div>
  </section>

  <section class="contact-secB" id="contact-form">
    <div class="container">
      <div class="heading">
        <span>Send Us a Message</span>
        <h3>How Can We Help <br /><span>You Today?</span></h3>
        <p>Whether it's a product question, order update or anything else, tell us what you need. Our team will be happy
          to assist.</p>
      </div>

      <div class="cf-grid">
        <div class="cf-card">
          <div class="cf-head">
            <h4>Send Us an Enquiry</h4>
            <p>Fill in the details below and we'll get back to you.</p>
          </div>

          <form class="form cf-form" id="cfForm" action="{{ route('contact.store') }}" method="POST">
            @csrf
            <div class="cf-row">
              <div class="form-group">
                <input type="text" id="cfName" name="name" placeholder=" " maxlength="100" value="{{ old('name') }}"
                  required />
                <label for="cfName">Full Name *</label>
              </div>
              <div class="form-group">
                <input type="tel" id="cfPhone" name="phone" placeholder=" " maxlength="20" value="{{ old('phone') }}"
                  required />
                <label for="cfPhone">Phone Number *</label>
              </div>
              <div class="form-group">
                <input type="email" id="cfEmail" name="email" placeholder=" " maxlength="150" value="{{ old('email') }}"
                  required />
                <label for="cfEmail">Email Address *</label>
              </div>
              <div class="form-group">
                <select id="cfType" name="enquiry_type" required>
                  <option value="">Select your enquiry type</option>
                  @foreach ($types as $type)
                    <option value="{{ $type }}" @selected(old('enquiry_type') === $type)>{{ $type }}</option>
                  @endforeach
                </select>
                <label for="cfType">Enquiry Type *</label>
              </div>
              <div class="form-group cf-full">
                <input type="text" id="cfOrder" name="order_id" placeholder=" " maxlength="50"
                  value="{{ old('order_id') }}" />
                <label for="cfOrder">Order ID (Optional)</label>
              </div>
              <div class="form-group cf-full">
                <textarea id="cfMsg" name="message" placeholder=" " maxlength="2000"
                  required>{{ old('message') }}</textarea>
                <label for="cfMsg">Your Message *</label>
              </div>
            </div>

            <div class="submit-grp text-left cf-submit">
              <button type="submit" class="btn btn-black">Send Enquiry {!! $arrow !!}</button>
              <p class="cf-note">Your information will be handled according to our <a
                  href="{{ route('page.show', 'privacy-policy') }}">Privacy Policy</a>.</p>
              <p class="cf-note" id="cfStatus" role="status">{{ session('success') ?? $errors->first() }}</p>
            </div>
          </form>
        </div>

        <div class="cf-side">
          <aside class="cf-info">
            <h4 class="cf-info-title">Contact Details</h4>
            <ul class="cf-list">
              @if ($setting->phone)
                <li>
                  <span class="cf-ico"><i class="fa-solid fa-phone"></i></span>
                  <div><small>Phone</small><a href="tel:{{ $tel }}">{{ $setting->phone }}</a></div>
                </li>
              @endif
              @if ($setting->support_email)
                <li>
                  <span class="cf-ico"><i class="fa-solid fa-envelope"></i></span>
                  <div><small>Email</small><a href="mailto:{{ $setting->support_email }}">{{ $setting->support_email }}</a>
                  </div>
                </li>
              @endif
              @if ($setting->whatsapp_url)
                <li>
                  <span class="cf-ico"><i class="fa-brands fa-whatsapp"></i></span>
                  <div><small>WhatsApp Support</small><a href="{{ $setting->whatsapp_url }}" target="_blank"
                      rel="noopener">Chat with Us</a></div>
                </li>
              @endif
              @if ($setting->business_hours)
                <li>
                  <span class="cf-ico"><i class="fa-solid fa-clock"></i></span>
                  <div><small>Support Availability</small><span>{{ $setting->business_hours }}</span></div>
                </li>
              @endif
            </ul>
          </aside>

          @if ($socials)
            <div class="cf-follow">
              <h4>Follow our latest edits</h4>
              <ul class="cf-social">
                @foreach ($socials as $s)
                  <li><a href="{{ $s['url'] }}" target="_blank" rel="noopener" aria-label="{{ $s['label'] }}"><i
                        class="{{ $s['icon'] }}"></i></a></li>
                @endforeach
              </ul>
            </div>
          @endif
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
            <p>From choosing the right accessory to tracking your order, we're here to make your Goolie experience simple.
            </p>
          </div>
        </div>
        <ul class="hp-list">
          @foreach ([
              ['Product Compatibility', 'fa-mobile-screen-button', 'Product & Compatibility Help', 'Need help finding the right cover or accessory for your phone model?', 'Get Product Help'],
              ['Order Status', 'fa-truck-fast', 'Order & Delivery Support', 'Questions about order confirmation, shipping or delivery updates?', 'Get Order Help'],
              ['Return & Replacement', 'fa-rotate-left', 'Returns & Replacements', 'Need assistance with an eligible return, replacement or damaged product?', 'Get Return Help'],
              ['Payment Related', 'fa-credit-card', 'Payment & Checkout Help', 'Facing an issue while placing an order or completing payment?', 'Get Payment Help'],
            ] as [$type, $icon, $title, $text, $cta])
            <li>
              <a href="#contact-form" class="hp-row" data-type="{{ $type }}">
                <span class="hp-ico"><i class="fa-solid {{ $icon }}"></i></span>
                <span class="hp-info">
                  <h4>{{ $title }}</h4>
                  <p>{{ $text }}</p>
                </span>
                <span class="hp-go">{{ $cta }} <i class="fa-solid fa-arrow-right"></i></span>
              </a>
            </li>
          @endforeach
        </ul>
      </div>
    </div>
  </section>

  <section class="contact-secD">
    <div class="container">
      <div class="sc-grid">
        <div class="sc-pic">
          <div class="sc-arch">
            <img src="{{ asset('assets/images/home/contact.jpg') }}" alt="Stay connected with Goolie" loading="lazy" />
          </div>
        </div>
        <div class="sc-right">
          <div class="heading">
            <span>Follow Our Journey</span>
            <h3>Stay Connected <br /><span>with Goolie.</span></h3>
            <p>Discover new arrivals, explore our latest products and stay updated with everything happening at Goolie.
            </p>
          </div>
          <ul class="sc-social">
            @foreach ($socials as $s)
              <li>
                <a href="{{ $s['url'] }}" target="_blank" rel="noopener">
                  <span class="sc-ico"><i class="{{ $s['icon'] }}"></i></span>
                  <span class="sc-name">{{ $s['label'] }}</span>
                  <i class="sc-go fa-solid fa-arrow-up-right"></i>
                </a>
              </li>
            @endforeach
          </ul>
          <div class="sc-foot">
            <a href="#contact-form" class="btn btn-black">Contact Us</a>
            <a href="{{ route('products') }}" class="btn btn-outline-black">Explore Collection</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="contact-secE">
    <div class="container">
      <div class="heading">
        <span>Find Us</span>
        <h3>We'd Love to Connect <br /><span>in Person.</span></h3>
        <p>Looking to visit us? Find our location and get directions.</p>
      </div>
      <div class="vu-wrap">
        <div class="vu-grid">
          <div class="vu-card">
            <ul class="vu-list">
              <li>
                <span class="vu-ico"><i class="fa-solid fa-store"></i></span>
                <div><small>Showroom</small><strong>{{ $setting->brand_name ?: 'Goolie' }}</strong></div>
              </li>
              @if ($setting->business_address)
                <li>
                  <span class="vu-ico"><i class="fa-solid fa-location-dot"></i></span>
                  <div><small>Address</small><span>{{ $setting->business_address }}</span></div>
                </li>
              @endif
              @if ($setting->business_hours)
                <li>
                  <span class="vu-ico"><i class="fa-solid fa-clock"></i></span>
                  <div><small>Visiting Hours</small><span>{{ $setting->business_hours }}</span></div>
                </li>
              @endif
              @if ($setting->phone)
                <li>
                  <span class="vu-ico"><i class="fa-solid fa-phone"></i></span>
                  <div><small>Contact Number</small><a href="tel:{{ $tel }}">{{ $setting->phone }}</a></div>
                </li>
              @endif
            </ul>
            <div class="vu-foot">
              <a href="{{ $directionsUrl }}" target="_blank" rel="noopener" class="btn btn-black">Get Directions
                {!! $arrow !!}</a>
            </div>
          </div>
          <div class="vu-map">
            <iframe src="{{ $mapSrc }}" title="Goolie location" loading="lazy" allowfullscreen
              referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>
        </div>
      </div>
    </div>
  </section>

  @if ($faqs->isNotEmpty())
    <section class="contact-secF">
      <div class="container">
        <div class="fq-grid">
          <div class="fq-left">
            <div class="heading">
              <span>Quick Answers</span>
              <h3>Have a Question?<br /><span>We Have Answers.</span></h3>
              <p>Find answers to some common questions about shopping and getting support from Goolie.</p>
            </div>
            <div class="fq-help">
              <h4>Still need help?</h4>
              <p>Our support team is here to help with your questions.</p>
              <a href="#contact-form" class="btn btn-black">Contact Our Team</a>
            </div>
          </div>
          <div class="accordion-wrapper fq-list">
            @foreach ($faqs as $faq)
              <div class="accordion-item fq-item">
                <div class="accordion-header fq-head">
                  <h4>{{ $faq->question }}</h4>
                  <span class="accordion-icon">+</span>
                </div>
                <div class="accordion-content fq-body">{!! $faq->answer !!}</div>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </section>
  @endif

  <section class="comman-cta">
    <div class="container">
      <div class="cta-box">
        <div class="heading">
          <span>Still Need Help?</span>
          <h3>We Would Love to <br /><span>Hear from You</span></h3>
          <p>Our support team is here to help with your questions.</p>
        </div>
        <div class="cta-btns">
          <a href="#contact-form" class="btn btn-white"><i class="fa-solid fa-headset" aria-hidden="true"></i> Contact Our
            Team</a>
          <a href="{{ route('products') }}" class="btn btn-outline-white"><i class="fa-solid fa-bag-shopping"
              aria-hidden="true"></i> Explore Collection</a>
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
      setInterval(function () { $("header").addClass("header-fixed"); }, 100);
    });

    // support rows pre-select the enquiry type
    document.querySelectorAll('.hp-row[data-type]').forEach(row => {
      row.addEventListener('click', () => document.getElementById('cfType').value = row.dataset.type);
    });

    const cfForm = document.getElementById('cfForm');
    cfForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const btn = cfForm.querySelector('[type="submit"]');
      const status = document.getElementById('cfStatus');
      btn.disabled = true;
      status.textContent = 'Sending...';

      try {
        const res = await fetch(cfForm.action, {
          method: 'POST',
          headers: { Accept: 'application/json' },
          body: new FormData(cfForm),
        });
        const data = await res.json();

        if (res.ok) {
          status.textContent = data.message;
          cfForm.reset();
        } else if (res.status === 422) {
          status.textContent = Object.values(data.errors)[0][0];
        } else {
          status.textContent = res.status === 429
            ? 'Too many attempts. Please try again in a minute.'
            : 'Something went wrong. Please refresh and try again.';
        }
      } catch (err) {
        status.textContent = 'Network error. Please try again.';
      } finally {
        btn.disabled = false;
      }
    });
  </script>
@endpush