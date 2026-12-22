@extends('layouts.app')
@section('title', 'Cart | Mobile Accessories & Mobile Coversn')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/cart/cart.css') }}">
@endpush



@section('content')

  <section class="cart-secA">
    <div class="container">
      <div class="cart-top">
        <ol class="cart-steps" aria-label="Checkout progress">
          <li class="step is-active" aria-current="step">
            <span class="step-icon"><i class="fa-solid fa-bag-shopping" aria-hidden="true"></i></span>
            <span class="step-label">Bag</span>
          </li>
          <li class="step">
            <span class="step-icon"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span>
            <span class="step-label">Address</span>
          </li>
          <li class="step">
            <span class="step-icon"><i class="fa-solid fa-credit-card" aria-hidden="true"></i></span>
            <span class="step-label">Payment</span>
          </li>
        </ol>
        <span class="secure-tag"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
          Secure Payments</span>
      </div>

      <div class="cart-head">
        <div class="heading">
          <span>Your Selection</span>
          <h3>My <span>Bag</span></h3>
          <p>3 items · 80 units · <b>₹30,978</b></p>
        </div>
      </div>

      <div class="cart-layout">
        <div class="cart-main">
          <div class="ship-progress is-done" style="--p: 100%">
            <span class="ship-icon"><i class="fa-solid fa-truck-fast" aria-hidden="true"></i></span>
            <p>
              <b>Free Shipping</b>
              <span>On orders above ₹499</span>
            </p>
            <em>Auto Applied</em>
            <div class="ship-bar"><span></span></div>
          </div>

          <ul class="cart-list">
            <!-- Item 1 -->
            <li class="cart-item">
              <a class="item-img" href="product-detail.html">
                <img src="{{ asset('assets/images/home/cat1.jpg') }}" alt="Goolie 20W Fast Charger" width="92" height="92"
                  loading="lazy" />
              </a>
              <div class="item-info">
                <span class="item-cat">Chargers &amp; Adapters</span>
                <h4 class="item-name">
                  <a href="product-detail.html">Goolie 20W Fast Charger with Type-C Port</a>
                </h4>
                <ul class="item-meta">
                  <li><span>SKU</span><b>GLE-CHG-020</b></li>
                  <li>
                    <span>Colour</span><b><i class="dot" style="--c: #ffffff"></i> White</b>
                  </li>
                  <li><span>Variant</span><b>Charger Only</b></li>
                  <li><span>MOQ</span><b>10 Units</b></li>
                </ul>
                <div class="item-price">
                  <strong>₹329</strong><del>₹799</del><span class="item-off">59% OFF MRP</span>
                </div>
                <div class="item-notes">
                  <p class="item-extra">
                    Bulk price for 50 – 99 units · Margin ₹470 per unit
                  </p>
                  <p class="item-stock">
                    <i class="fa-solid fa-circle" aria-hidden="true"></i>
                    Bulk stock available
                  </p>
                  <p class="item-delivery">
                    <i class="fa-solid fa-arrow-trend-down" aria-hidden="true"></i>
                    Add 50 more units to get <b>₹309 per unit</b>
                  </p>
                </div>
                <div class="item-actions">
                  <div class="cart-qty" role="group" aria-label="Quantity for Goolie 20W Fast Charger">
                    <button type="button" class="qty-minus" aria-label="Decrease quantity">
                      <i class="fa-solid fa-minus" aria-hidden="true"></i>
                    </button>
                    <input type="text" class="qty-input" value="50" data-moq="10" inputmode="numeric"
                      aria-label="Quantity" />
                    <button type="button" class="qty-plus" aria-label="Increase quantity">
                      <i class="fa-solid fa-plus" aria-hidden="true"></i>
                    </button>
                  </div>
                  <button type="button" class="item-link">
                    <i class="fa-regular fa-heart" aria-hidden="true"></i>
                    Save for Later
                  </button>
                  <button type="button" class="item-link is-remove">
                    <i class="fa-regular fa-trash-can" aria-hidden="true"></i>
                    Remove
                  </button>
                </div>
              </div>
              <div class="item-total">
                <span>Item total</span>
                <strong>₹16,450</strong>
                <em>50 units × ₹329</em>
              </div>
            </li>

            <!-- Item 2 -->
            <li class="cart-item">
              <a class="item-img" href="product-detail.html">
                <img src="{{ asset('assets/images/home/cat4.jpg') }}" alt="Goolie USB-C Fast Charging Cable" width="92" height="92"
                  loading="lazy" />
              </a>
              <div class="item-info">
                <span class="item-cat">Charging Cables</span>
                <h4 class="item-name">
                  <a href="product-detail.html">Goolie USB-C Braided Fast Charging Cable, 1 m</a>
                </h4>
                <ul class="item-meta">
                  <li><span>Brand</span><b>Goolie</b></li>
                  <li><span>Port</span><b>USB-C</b></li>
                  <li><span>MOQ</span><b>10 Units</b></li>
                </ul>
                <div class="item-price">
                  <strong>₹249</strong><del>₹499</del><span class="item-off">50% OFF</span>
                </div>
                <div class="item-notes">
                  <p class="item-stock">
                    <i class="fa-solid fa-circle" aria-hidden="true"></i>
                    Bulk stock available
                  </p>
                  <p class="item-delivery">
                    <i class="fa-solid fa-truck-fast" aria-hidden="true"></i>
                    Bulk orders shipped across India
                  </p>
                </div>
                <div class="item-actions">
                  <div class="cart-qty" role="group" aria-label="Quantity for Goolie USB-C Braided Fast Charging Cable">
                    <button type="button" class="qty-minus" aria-label="Decrease quantity">
                      <i class="fa-solid fa-minus" aria-hidden="true"></i>
                    </button>
                    <input type="text" class="qty-input" value="20" data-moq="10" inputmode="numeric"
                      aria-label="Quantity" />
                    <button type="button" class="qty-plus" aria-label="Increase quantity">
                      <i class="fa-solid fa-plus" aria-hidden="true"></i>
                    </button>
                  </div>
                  <button type="button" class="item-link">
                    <i class="fa-regular fa-heart" aria-hidden="true"></i>
                    Save for Later
                  </button>
                  <button type="button" class="item-link is-remove">
                    <i class="fa-regular fa-trash-can" aria-hidden="true"></i>
                    Remove
                  </button>
                </div>
              </div>
              <div class="item-total">
                <span>Item total</span>
                <strong>₹4,980</strong>
                <em>20 units × ₹249</em>
              </div>
            </li>

            <!-- Item 3 -->
            <li class="cart-item">
              <a class="item-img" href="product-detail.html">
                <img src="{{ asset('assets/images/home/cat2.jpg') }}" alt="Goolie 10000mAh Power Bank" width="92" height="92"
                  loading="lazy" />
              </a>
              <div class="item-info">
                <span class="item-cat">Power Banks</span>
                <h4 class="item-name">
                  <a href="product-detail.html">Goolie 10000mAh Slim Power Bank with Dual Output</a>
                </h4>
                <ul class="item-meta">
                  <li><span>Brand</span><b>Goolie</b></li>
                  <li><span>Capacity</span><b>10000mAh</b></li>
                  <li><span>MOQ</span><b>10 Units</b></li>
                </ul>
                <div class="item-price">
                  <strong>₹1,299</strong><del>₹1,999</del><span class="item-off">35% OFF</span>
                </div>
                <div class="item-notes">
                  <p class="item-stock">
                    <i class="fa-solid fa-circle" aria-hidden="true"></i>
                    Bulk stock available
                  </p>
                  <p class="item-delivery">
                    <i class="fa-solid fa-box-open" aria-hidden="true"></i>
                    Packed in retail-ready cartons
                  </p>
                </div>
                <div class="item-actions">
                  <div class="cart-qty" role="group" aria-label="Quantity for Goolie 10000mAh Slim Power Bank">
                    <button type="button" class="qty-minus" aria-label="Decrease quantity">
                      <i class="fa-solid fa-minus" aria-hidden="true"></i>
                    </button>
                    <input type="text" class="qty-input" value="10" data-moq="10" inputmode="numeric"
                      aria-label="Quantity" />
                    <button type="button" class="qty-plus" aria-label="Increase quantity">
                      <i class="fa-solid fa-plus" aria-hidden="true"></i>
                    </button>
                  </div>
                  <button type="button" class="item-link">
                    <i class="fa-regular fa-heart" aria-hidden="true"></i>
                    Save for Later
                  </button>
                  <button type="button" class="item-link is-remove">
                    <i class="fa-regular fa-trash-can" aria-hidden="true"></i>
                    Remove
                  </button>
                </div>
              </div>
              <div class="item-total">
                <span>Item total</span>
                <strong>₹12,990</strong>
                <em>10 units × ₹1,299</em>
              </div>
            </li>
          </ul>

          <p class="cart-note">
            <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
            Minimum order is 10 units. Quantity changes in steps of 10.
          </p>

          <a href="shop.html" class="continue-link">
            <i class="fa-solid fa-arrow-left-long" aria-hidden="true"></i>
            Continue Shopping
          </a>
        </div>

        <aside class="cart-summary" aria-label="Order summary">
          <div class="sum-head">
            <h4>Order Summary</h4>
            <span>3 items</span>
          </div>

          <div class="box coupon-box">
            <h5>
              <i class="fa-solid fa-ticket" aria-hidden="true"></i> Coupons
              &amp; Offers
            </h5>
            <form class="form coupon-form" action="#" method="post" novalidate>
              <div class="form-group">
                <input type="text" id="couponInput" name="coupon" placeholder=" " autocomplete="off" />
                <label for="couponInput">Enter coupon code</label>
              </div>
              <button type="submit" class="btn btn-outline-black">
                Apply
              </button>
            </form>

            <div class="coupon-applied">
              <span class="applied-icon"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
              <div class="applied-text">
                <strong>GOOLIE10 applied</strong>
                <span>You saved ₹3,442 with this coupon</span>
              </div>
              <button type="button" class="applied-remove" aria-label="Remove coupon GOOLIE10">
                Remove
              </button>
            </div>

            <p class="offers-title">Available Offers</p>
            <ul class="offer-list">
              <li class="is-applied">
                <span class="offer-icon"><i class="fa-solid fa-tags" aria-hidden="true"></i></span>
                <div class="offer-text">
                  <span class="offer-code">GOOLIE10</span>
                  <p>10% Off Your First Order, on orders above ₹999</p>
                </div>
                <span class="offer-state">Applied</span>
              </li>
              <li>
                <span class="offer-icon"><i class="fa-solid fa-credit-card" aria-hidden="true"></i></span>
                <div class="offer-text">
                  <span class="offer-code">PREPAID5</span>
                  <p>Extra Off on Prepaid. Pay online and save more</p>
                </div>
                <button type="button" class="offer-apply" data-code="PREPAID5">
                  Apply
                </button>
              </li>
              <li>
                <span class="offer-icon"><i class="fa-solid fa-truck-fast" aria-hidden="true"></i></span>
                <div class="offer-text">
                  <span class="offer-code">Free Shipping</span>
                  <p>On orders above ₹499</p>
                </div>
                <span class="offer-state">Auto Applied</span>
              </li>
            </ul>
          </div>

          <div class="box delivery-box">
            <h5>
              <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
              Check Delivery
            </h5>
            <form class="form pin-form" action="#" method="post" novalidate>
              <div class="form-group">
                <input type="text" id="cartPin" name="pincode" inputmode="numeric" maxlength="6" placeholder=" " />
                <label for="cartPin">Pincode</label>
              </div>
              <button type="submit" class="btn btn-outline-black">
                Check
              </button>
            </form>
            <p class="pin-result">
              <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
              Enter your pincode to see delivery time for bulk orders.
            </p>
            <ul class="del-points">
              <li>
                <i class="fa-solid fa-truck-fast" aria-hidden="true"></i>
                Bulk orders shipped across India
              </li>
              <li>
                <i class="fa-solid fa-file-invoice" aria-hidden="true"></i>
                GST invoice with every order
              </li>
              <li>
                <i class="fa-solid fa-box-open" aria-hidden="true"></i>
                Packed in retail-ready cartons
              </li>
            </ul>
          </div>

          <div class="box price-box">
            <h5>Price Details</h5>
            <dl class="rows">
              <div class="row">
                <dt>Total MRP</dt>
                <dd>₹69,920</dd>
              </div>
              <div class="row is-green">
                <dt>Wholesale Discount</dt>
                <dd>−₹35,500</dd>
              </div>
              <div class="row is-green">
                <dt>Coupon (GOOLIE10)</dt>
                <dd>−₹3,442</dd>
              </div>
              <div class="row">
                <dt>Shipping Fee</dt>
                <dd class="is-green">Free</dd>
              </div>
              <div class="row row-total">
                <dt>
                  Total Amount<small>80 units · GST invoice on every order</small>
                </dt>
                <dd>₹30,978</dd>
              </div>
            </dl>
            <p class="save-chip">
              <i class="fa-solid fa-piggy-bank" aria-hidden="true"></i> You
              are saving ₹38,942 on this order
            </p>
            <a href="checkout.html" class="btn btn-black place-btn">
              Proceed to Address
              <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i>
            </a>
            <ul class="pay-methods" aria-label="Accepted payment methods">
              <li title="Visa">
                <i class="fa-brands fa-cc-visa" aria-hidden="true"></i><span class="sr-only">Visa</span>
              </li>
              <li title="Mastercard">
                <i class="fa-brands fa-cc-mastercard" aria-hidden="true"></i><span class="sr-only">Mastercard</span>
              </li>
              <li title="UPI">
                <i class="fa-solid fa-mobile-screen-button" aria-hidden="true"></i><span class="sr-only">UPI</span>
              </li>
              <li title="Net Banking">
                <i class="fa-solid fa-building-columns" aria-hidden="true"></i><span class="sr-only">Net Banking</span>
              </li>
            </ul>
          </div>

          <a href="javascript:void(0)" class="cart-help">
            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
            <span>Need a bigger quantity? <b>Talk to our team</b></span>
            <i class="fa-solid fa-arrow-right-long go" aria-hidden="true"></i>
          </a>
        </aside>
      </div>

      <div class="cart-bar">
        <div class="bar-total">
          <span>Total</span>
          <strong>₹30,978</strong>
        </div>
        <a href="checkout.html" class="btn btn-black">
          Proceed to Address
          <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i>
        </a>
      </div>
    </div>
  </section>

  <!-- Show this and hide .cart-secA when the bag has no items -->
  <div class="cart-empty" hidden>
    <span class="empty-ico"><i class="fa-solid fa-bag-shopping" aria-hidden="true"></i></span>
    <div class="heading">
      <span>My Bag</span>
      <h3>Your Bag is <span>Empty</span></h3>
      <p>Add chargers, earbuds, cables and power banks to your bag.</p>
    </div>
    <div class="empty-btns">
      <a href="shop.html" class="btn btn-black">Shop All Products</a>
      <a href="javascript:void(0)" class="btn btn-outline-black">Explore New Arrivals</a>
    </div>
    <ul class="empty-links">
      <li><a href="javascript:void(0)">Chargers &amp; Adapters</a></li>
      <li><a href="javascript:void(0)">Wireless Earbuds</a></li>
      <li><a href="javascript:void(0)">Charging Cables</a></li>
      <li><a href="javascript:void(0)">Power Banks</a></li>
      <li><a href="javascript:void(0)">Mobile Covers</a></li>
    </ul>
  </div>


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