@extends('layouts.app')
@section('title', 'Payment | Mobile Accessories & Mobile Covers')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/payment/payment.css') }}">
@endpush

@section('content')

  <section class="payment-secA">
    <div class="container">
      <!-- TOP : STEPPER -->
      <div class="pay-top">
        <ol class="pay-steps" aria-label="Checkout progress">
          <li class="step is-done">
            <a href="cart.html" class="step-link">
              <span class="step-icon"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
              <span class="step-label">Bag</span>
            </a>
          </li>
          <li class="step is-done">
            <a href="checkout.html" class="step-link">
              <span class="step-icon"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
              <span class="step-label">Address</span>
            </a>
          </li>
          <li class="step is-active" aria-current="step">
            <span class="step-icon"><i class="fa-solid fa-credit-card" aria-hidden="true"></i></span>
            <span class="step-label">Payment</span>
          </li>
        </ol>
        <span class="secure-tag">
          <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
          Secure Payments
        </span>
      </div>

      <!-- HEAD -->
      <div class="pay-head">
        <a href="checkout.html" class="back-link">
          <i class="fa-solid fa-arrow-left-long" aria-hidden="true"></i>
          Back to address
        </a>
        <div class="heading">
          <span>Final Step</span>
          <h3>Secure <span>Payment</span></h3>
          <p>Choose how you would like to pay for your bulk order.</p>
        </div>
      </div>

      <!-- Payment failed: remove the hidden attribute to show -->
      <div class="pay-alert" role="alert" hidden>
        <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
        <p>
          <strong>Payment failed.</strong> Your payment of ₹30,978 could not
          be completed. Please try again.
        </p>
        <a href="#pmTabs" class="alert-link">Try again</a>
      </div>

      <form class="pay-layout form" id="payForm" action="/checkout/payment/confirm" method="post" novalidate>
        <div class="pay-card">
          <!-- Row 1 : Deliver to -->
          <div class="pay-sec ship-to">
            <span class="ship-icon"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span>
            <p class="ship-text">
              <strong>Deliver to Ananya Kapoor, 122001</strong>
              <small>Kapoor Mobile Hub, Shop 12, Sadar Bazar Market, Gurugram ·
                Tracked delivery</small>
            </p>
            <a href="checkout.html" class="ship-change">Change</a>
          </div>

          <!-- Row 2 : Payment method -->
          <div class="pay-sec pm">
            <h4 class="sec-label">Choose how to pay</h4>

            <input type="radio" name="payment" id="pmOnline" class="pm-radio" value="online" checked />
            <input type="radio" name="payment" id="pmCod" class="pm-radio" value="cod" />

            <div class="pm-tabs" id="pmTabs" role="radiogroup" aria-label="Choose a payment method">
              <label for="pmOnline" class="pm-tab">
                <span class="pm-icon"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i></span>
                <span class="pm-text">
                  <strong>Pay Online</strong>
                  <small>UPI, Cards, Net Banking</small>
                </span>
                <span class="radio-dot" aria-hidden="true"></span>
                <span class="pm-badge">Instant confirmation</span>
              </label>

              <!-- Cash on Delivery for bulk orders: confirm with client before publishing, or remove this tile and the .pm-cod line below -->
              <label for="pmCod" class="pm-tab">
                <span class="pm-icon"><i class="fa-solid fa-indian-rupee-sign" aria-hidden="true"></i></span>
                <span class="pm-text">
                  <strong>Cash on Delivery</strong>
                  <small>Pay when your order arrives</small>
                </span>
                <span class="radio-dot" aria-hidden="true"></span>
                <span class="pm-badge">Pay at the door</span>
              </label>
            </div>

            <p class="pm-info pm-online">
              <i class="fa-solid fa-lock" aria-hidden="true"></i>
              <span>
                You will pay on our secure page. We never store your card or
                bank details.
                <span class="pm-chips">
                  <em>UPI</em><em>Visa</em><em>Mastercard</em><em>Net Banking</em>
                </span>
              </span>
            </p>
            <p class="pm-info pm-cod">
              <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
              <span>Cash on Delivery availability is checked for your PIN code.
                Please keep the exact amount ready for our delivery
                partner.</span>
            </p>
          </div>

          <!-- Row 3 : Billing -->
          <div class="pay-sec bill">
            <label class="check">
              <input type="checkbox" id="billSame" name="billing_same" checked />
              <span>My billing address is the same as my delivery address</span>
            </label>

            <div class="bill-form">
              <div class="fields">
                <div class="form-group s-12">
                  <input type="text" id="bBusiness" name="bill_business" placeholder=" " autocomplete="organization" />
                  <label for="bBusiness">Shop / Business name</label>
                </div>
                <div class="form-group s-12">
                  <input type="text" id="bGst" name="bill_gstin" placeholder=" " maxlength="15" />
                  <label for="bGst">GSTIN (for GST invoice)</label>
                </div>
                <div class="form-group s-5">
                  <input type="text" id="bHouse" name="bill_house" placeholder=" " autocomplete="billing address-line1" />
                  <label for="bHouse">Shop / Building no.</label>
                </div>
                <div class="form-group s-7">
                  <input type="text" id="bStreet" name="bill_street" placeholder=" "
                    autocomplete="billing address-line2" />
                  <label for="bStreet">Street / Area / Locality</label>
                </div>
                <div class="form-group s-4">
                  <input type="text" id="bPin" name="bill_pin" placeholder=" " inputmode="numeric" maxlength="6"
                    autocomplete="billing postal-code" />
                  <label for="bPin">PIN code</label>
                </div>
                <div class="form-group s-4">
                  <input type="text" id="bCity" name="bill_city" placeholder=" " autocomplete="billing address-level2" />
                  <label for="bCity">City</label>
                </div>
                <div class="form-group s-4">
                  <input type="text" id="bState" name="bill_state" placeholder=" " list="stateList"
                    autocomplete="billing address-level1" />
                  <label for="bState">State</label>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- SUMMARY -->
        <aside class="pay-summary" aria-label="Order summary">
          <div class="box">
            <div class="mini-row">
              <ul class="mini-imgs">
                <li>
                  <img src="{{ asset('assets/images/home/cat1.jpg') }}" alt="Goolie 20W Fast Charger" width="44" height="44"
                    loading="lazy" />
                </li>
                <li>
                  <img src="{{ asset('assets/images/home/cat4.jpg') }}" alt="Goolie USB-C Braided Cable" width="44" height="44"
                    loading="lazy" />
                </li>
                <li>
                  <img src="{{ asset('assets/images/home/cat2.jpg') }}" alt="Goolie 10000mAh Power Bank" width="44" height="44"
                    loading="lazy" />
                </li>
              </ul>
              <p class="mini-text">
                <strong>Order Summary</strong>
                <small>3 items · 80 units</small>
              </p>
              <a href="cart.html" class="mini-edit">Edit bag</a>
            </div>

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
                <dd class="is-green"><del>₹149</del> Free</dd>
              </div>
              <div class="row row-total">
                <dt>Amount Payable</dt>
                <dd>₹30,978</dd>
              </div>
            </dl>

            <p class="save-chip">
              <i class="fa-solid fa-piggy-bank" aria-hidden="true"></i> You
              are saving ₹38,942 · GST invoice on every order
            </p>

            <a href="order-confirmed.html" class="btn btn-black place-btn pay-btn">
              <i class="fa-solid fa-lock" aria-hidden="true"></i> Pay
              ₹30,978 Securely
            </a>
            <button type="submit" class="btn btn-black place-btn cod-btn">
              Place Order
              <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i>
            </button>
            <p class="terms-note">
              By continuing, you agree to our
              <a href="javascript:void(0)">Terms</a> and
              <a href="javascript:void(0)">Privacy Policy</a>.
            </p>
          </div>

          <ul class="trust-list">
            <li>
              <i class="fa-solid fa-file-invoice" aria-hidden="true"></i>
              GST invoice
            </li>
            <li>
              <i class="fa-solid fa-box-open" aria-hidden="true"></i>
              Retail-ready cartons
            </li>
            <li>
              <i class="fa-solid fa-truck-fast" aria-hidden="true"></i>
              Tracked delivery
            </li>
          </ul>
        </aside>

        <datalist id="stateList">
          <option value="Andhra Pradesh"></option>
          <option value="Delhi"></option>
          <option value="Gujarat"></option>
          <option value="Haryana"></option>
          <option value="Karnataka"></option>
          <option value="Kerala"></option>
          <option value="Maharashtra"></option>
          <option value="Punjab"></option>
          <option value="Rajasthan"></option>
          <option value="Tamil Nadu"></option>
          <option value="Telangana"></option>
          <option value="Uttar Pradesh"></option>
          <option value="West Bengal"></option>
        </datalist>
      </form>

      <!-- MOBILE BAR -->
      <div class="pay-bar">
        <div class="bar-total">
          <span>Amount Payable</span>
          <strong>₹30,978</strong>
        </div>
        <a href="order-confirmed.html" class="btn btn-black bar-pay">
          <i class="fa-solid fa-lock" aria-hidden="true"></i> Pay Securely
        </a>
        <button type="submit" form="payForm" class="btn btn-black bar-cod">
          Place Order
          <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i>
        </button>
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