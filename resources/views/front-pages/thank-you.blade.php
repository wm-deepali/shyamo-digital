@extends('layouts.app')
@section('title', 'Thank You for Your Order | Mobile Accessories & Mobile Covers')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/other/other.css') }}">
@endpush

@section('content')

  <section class="comman-banner order-success">
    <div class="container">
      <div class="success-card">
        <!-- LEFT -->
        <div class="ty-left">
  <div class="ty-top">
    <div class="success-icon">
      <svg viewBox="0 0 52 52" aria-hidden="true">
        <circle class="ring" cx="26" cy="26" r="24" fill="none" />
        <path class="tick" fill="none" d="M15 27l7.5 7.5L37 19" />
      </svg>
      <i class="dot d1"></i><i class="dot d2"></i><i class="dot d3"></i>
      <i class="dot d4"></i><i class="dot d5"></i><i class="dot d6"></i>
    </div>
    <span class="status">Order Confirmed</span>
  </div>

  <div class="heading">
    <h3>Thank You, <span>Order Placed</span></h3>
    <p class="msg">
      Your GST invoice has been sent to your email. We will pack your
      order in retail-ready cartons and ship it with tracking.
    </p>
  </div>

  <ul class="order-meta">
    <li><span>Order ID</span><strong>#GLE-20481</strong></li>
    <li><span>Date</span><strong>18 Dec 2026</strong></li>
    <li><span>Payment</span><strong>Paid Online</strong></li>
    <li><span>Units</span><strong>80 Units</strong></li>
  </ul>

  <div class="btn-grp">
    <a href="javascript:void(0)" id="trackBtn" class="btn btn-black">
      <i class="fa-solid fa-box" aria-hidden="true"></i> Track Order
    </a>
    <a href="all-product-listing.html" id="shopBtn" class="btn btn-outline-black">
      <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i> Continue Shopping
    </a>
  </div>
</div>

        <!-- RIGHT -->
        <div class="order-summary">
          <ul class="order-items">
            <li>
              <img class="thumb" src="{{ asset('assets/images/home/cat1.jpg') }}" alt="Goolie 20W Fast Charger" width="48" height="48" loading="lazy" />
              <div class="info">
                <h4>Goolie 20W Fast Charger with Type-C Port</h4>
                <p>50 units × ₹329</p>
              </div>
              <span class="price">₹16,450</span>
            </li>
            <li>
              <img class="thumb" src="{{ asset('assets/images/home/cat4.jpg') }}" alt="Goolie USB-C Braided Cable" width="48" height="48" loading="lazy" />
              <div class="info">
                <h4>Goolie USB-C Braided Fast Charging Cable, 1 m</h4>
                <p>20 units × ₹249</p>
              </div>
              <span class="price">₹4,980</span>
            </li>
            <li>
              <img class="thumb" src="{{ asset('assets/images/home/cat2.jpg') }}" alt="Goolie 10000mAh Power Bank" width="48" height="48" loading="lazy" />
              <div class="info">
                <h4>Goolie 10000mAh Slim Power Bank</h4>
                <p>10 units × ₹1,299</p>
              </div>
              <span class="price">₹12,990</span>
            </li>
          </ul>

          <ul class="order-totals">
            <li><span>Total MRP</span><strong>₹69,920</strong></li>
            <li><span>Discounts (incl. GOOLIE10)</span><strong class="is-green">−₹38,942</strong></li>
            <li><span>Shipping</span><strong class="is-green"><del>₹149</del> Free</strong></li>
            <li class="grand"><span>Total Paid</span><strong>₹30,978</strong></li>
          </ul>
        </div>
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