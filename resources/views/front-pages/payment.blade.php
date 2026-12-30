@extends('layouts.app')
@section('title', 'Payment | Mobile Accessories & Mobile Covers')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/payment/payment.css') }}">
  <style>
    .pay-loader {
      position: fixed;
      inset: 0;
      z-index: 999999;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
      background: rgba(0, 0, 0, .65);
      cursor: wait;
    }

    .pay-loader[hidden] {
      display: none;
    }

    .pl-box {
      background: #fff;
      border-radius: 12px;
      padding: 30px;
      max-width: 360px;
      width: 100%;
      text-align: center;
    }

    .pl-box strong {
      display: block;
      font-size: 18px;
      margin-bottom: 6px;
    }

    .pl-spin {
      display: block;
      width: 48px;
      height: 48px;
      margin: 0 auto 16px;
      border: 4px solid #ddd;
      border-top-color: #000;
      border-radius: 50%;
      animation: plSpin .8s linear infinite;
    }

    .pay-loader.is-error {
      cursor: default;
    }

    .is-error .pl-spin {
      display: none;
    }

    @keyframes plSpin {
      to {
        transform: rotate(360deg);
      }
    }
  </style>
@endpush

@section('content')
  @php
    $inr = fn($n) => '₹' . number_format($n, fmod(round($n, 2), 1) ? 2 : 0);
    $items = $cart->items->filter(fn($i) => $i->product);
  @endphp

  <section class="payment-secA">
    <div class="container">
      <!-- TOP : STEPPER -->
      <div class="pay-top">
        <ol class="pay-steps" aria-label="Checkout progress">
          <li class="step is-done">
            <a href="{{ route('cart') }}" class="step-link">
              <span class="step-icon"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
              <span class="step-label">Bag</span>
            </a>
          </li>
          <li class="step is-done">
            <a href="{{ route('checkout') }}" class="step-link">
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
        <a href="{{ route('checkout') }}" class="back-link">
          <i class="fa-solid fa-arrow-left-long" aria-hidden="true"></i>
          Back to address
        </a>
        <div class="heading">
          <span>Final Step</span>
          <h3>Secure <span>Payment</span></h3>
          <p>Choose how you would like to pay for your bulk order.</p>
        </div>
      </div>

      <!-- Payment failed: shown from script -->
      <div class="pay-alert" role="alert" hidden>
        <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
        <p>
          <strong>Payment failed.</strong> Your payment of {{ $inr($summary['total']) }} could not
          be completed. Please try again.
        </p>
        <a href="#pmTabs" class="alert-link">Try again</a>
      </div>

      <form class="pay-layout form" id="payForm" novalidate>
        <div class="pay-card">
          <!-- Row 1 : Deliver to -->
          <div class="pay-sec ship-to">
            <span class="ship-icon"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span>
            <p class="ship-text">
              <strong>Deliver to {{ $shipTo['name'] }}, {{ $shipTo['pincode'] }}</strong>
              <small>{{ collect([$shipTo['business'] ?? null, $shipTo['address_line_1'], $shipTo['address_line_2'] ?? null, $cityName])->filter()->implode(', ') }}
                · Tracked delivery</small>
            </p>
            <a href="{{ route('checkout') }}" class="ship-change">Change</a>
          </div>

          <!-- Row 2 : Payment method -->
          <div class="pay-sec pm">
            <h4 class="sec-label">Choose how to pay</h4>

            <input type="radio" name="payment" id="pmOnline" class="pm-radio" value="online" checked />
            @if ($codEnabled)
              <input type="radio" name="payment" id="pmCod" class="pm-radio" value="cod" />
            @endif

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

              @if ($codEnabled)
                <label for="pmCod" class="pm-tab">
                  <span class="pm-icon"><i class="fa-solid fa-indian-rupee-sign" aria-hidden="true"></i></span>
                  <span class="pm-text">
                    <strong>Cash on Delivery</strong>
                    <small>Pay when your order arrives</small>
                  </span>
                  <span class="radio-dot" aria-hidden="true"></span>
                  <span class="pm-badge">Pay at the door</span>
                </label>
              @endif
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
            @if ($codEnabled)
              <p class="pm-info pm-cod">
                <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                <span>Cash on Delivery availability is checked for your PIN code.
                  Please keep the exact amount ready for our delivery
                  partner.</span>
              </p>
            @endif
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
                @foreach ($items->take(3) as $item)
                  <li>
                    <img src="{{ $item->display_image }}" alt="{{ $item->product->name }}" width="44" height="44"
                      loading="lazy" />
                  </li>
                @endforeach
              </ul>
              <p class="mini-text">
                <strong>Order Summary</strong>
                <small>{{ $items->count() }} {{ Str::plural('item', $items->count()) }} · {{ $summary['count'] }}
                  units</small>
              </p>
              <a href="{{ route('cart') }}" class="mini-edit">Edit bag</a>
            </div>

            <dl class="rows">
              <div class="row">
                <dt>Total MRP</dt>
                <dd>{{ $inr($summary['total_mrp']) }}</dd>
              </div>
              @if ($summary['mrp_discount'] > 0)
                <div class="row is-green">
                  <dt>Wholesale Discount</dt>
                  <dd>−{{ $inr($summary['mrp_discount']) }}</dd>
                </div>
              @endif
              @foreach ($summary['addons'] as $label => $amount)
                <div class="row">
                  <dt>{{ $label }}</dt>
                  <dd>{{ $inr($amount) }}</dd>
                </div>
              @endforeach
              @if ($summary['coupon'] > 0)
                <div class="row is-green">
                  <dt>Coupon ({{ $summary['coupon_code'] }})</dt>
                  <dd>−{{ $inr($summary['coupon']) }}</dd>
                </div>
              @endif
              @if ($summary['tax'] > 0)
                <div class="row">
                  <dt>GST</dt>
                  <dd>{{ $inr($summary['tax']) }}</dd>
                </div>
              @endif
              <div class="row">
                <dt>Shipping Fee</dt>
                @if (!$summary['shipping_known'])
                  <dd>Calculated after login</dd>
                @elseif ($summary['shipping'] > 0)
                  <dd>{{ $inr($summary['shipping']) }}</dd>
                @else
                  <dd class="is-green">Free</dd>
                @endif
              </div>
              <div class="row row-total">
                <dt>Amount Payable</dt>
                <dd>{{ $inr($summary['total']) }}</dd>
              </div>
            </dl>

            <p class="save-chip">
              <i class="fa-solid fa-piggy-bank" aria-hidden="true"></i>
              @if ($summary['saved'] > 0) You are saving {{ $inr($summary['saved']) }} · @endif GST invoice on every order
            </p>

            <a href="#" class="btn btn-black place-btn pay-btn js-pay">
              <i class="fa-solid fa-lock" aria-hidden="true"></i> Pay
              {{ $inr($summary['total']) }} Securely
            </a>
            <button type="button" class="btn btn-black place-btn cod-btn js-pay">
              Place Order
              <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i>
            </button>
            <p class="terms-note">
              By continuing, you agree to our
              <a href="{{ route('page.show', 'terms-conditions') }}">Terms</a> and
              <a href="{{ route('page.show', 'privacy-policy') }}">Privacy Policy</a>.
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
          @foreach ($states as $state)
            <option value="{{ $state->name }}"></option>
          @endforeach
        </datalist>
      </form>

      <!-- MOBILE BAR -->
      <div class="pay-bar">
        <div class="bar-total">
          <span>Amount Payable</span>
          <strong>{{ $inr($summary['total']) }}</strong>
        </div>
        <a href="#" class="btn btn-black bar-pay js-pay">
          <i class="fa-solid fa-lock" aria-hidden="true"></i> Pay Securely
        </a>
        <button type="button" class="btn btn-black bar-cod js-pay">
          Place Order
          <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i>
        </button>
      </div>
    </div>
  </section>

  <div id="payLoader" class="pay-loader" role="alertdialog" aria-live="assertive" tabindex="-1" hidden>
    <div class="pl-box">
      <span class="pl-spin" aria-hidden="true"></span>
      <strong class="pl-title"></strong>
      <p class="pl-text"></p>
      <a href="{{ url('/') }}" class="pl-home" hidden>Go to home</a>
    </div>
  </div>
@endsection

@push('scripts')
  <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
  <script>
    $(window).on("load", function () {
      setInterval(function () { $("header").addClass("header-fixed"); }, 100);
    });

    $(function () {
      var loggedIn = @json((bool) $customer);
      var token = "{{ csrf_token() }}";
      var busy = false;

      var $loader = $("#payLoader").appendTo("body");

      function showLoader(title, text) {
        $loader.find(".pl-title").text(title);
        $loader.find(".pl-text").text(text);
        $loader.prop("hidden", false);
        $("body").children().not($loader).prop("inert", true); // blocks clicks and keyboard
        $loader.trigger("focus");
      }

      function hideLoader() {
        $loader.prop("hidden", true);
        $("body").children().not($loader).prop("inert", false);
      }

      function blockLeave(e) {
        e.preventDefault();
        e.returnValue = "";
      }

      // money may already be deducted, so don't let the customer pay again
      function confirmFailed(x) {
        window.removeEventListener("beforeunload", blockLeave);
        $loader.addClass("is-error");
        $loader.find(".pl-title").text("We couldn't confirm your order");
        $loader.find(".pl-text").text((x.responseJSON && x.responseJSON.message ||
          "If money was deducted, please contact support.") + " Please do not pay again.");
        $loader.find(".pl-home").prop("hidden", false);
      }

      function post(url, data) {
        data._token = token;
        return $.ajax({ url: url, method: "POST", data: data, headers: { Accept: "application/json" } });
      }

      function formData(form) {
        var data = {};
        form.serializeArray().forEach(function (f) { data[f.name] = f.value; });
        return data;
      }

      function error(x) {
        hideLoader();
        var r = x.responseJSON || x;
        var msg = r.errors ? Object.values(r.errors)[0][0] : (r.message || "Please try again.");
        showToast("Oops", msg, "error");
        busy = false;
      }

      function orderData() {
        var data = formData($("#payForm"));
        data.payment_method = $("#pmCod").is(":checked") ? "cod" : "razorpay";
        data.billing_same = $("#billSame").is(":checked") ? 1 : 0;
        data.expected_total = @json($summary['total']);
        return data;
      }

      function placeOrder() {
        if (busy) return;
        busy = true;

        var data = orderData();
        showLoader("Please wait", data.payment_method === "cod" ? "Placing your order..." : "Opening secure payment...");

        post("{{ route('checkout.place-order') }}", data).done(function (res) {
          if (!res.success) {
            error(res);
            if (res.changed) setTimeout(function () { location.reload(); }, 2000);
            return;
          }

          if (res.type === "cod") {
            location.replace(res.redirect_url); // loader stays until the page changes
            return;
          }

          hideLoader(); // the Razorpay popup must be clickable

          new Razorpay({
            key: res.key,
            amount: res.amount,
            currency: "INR",
            order_id: res.razorpay_order_id,
            prefill: { name: res.customer_name, email: res.customer_email, contact: res.customer_phone },
            handler: function (pay) {
              showLoader("Payment done", "Confirming your order. Please don't refresh or close this page.");
              window.addEventListener("beforeunload", blockLeave);

              pay.order_id = res.order_id;
              post("{{ route('checkout.razorpay.success') }}", pay)
                .done(function (r) {
                  window.removeEventListener("beforeunload", blockLeave);
                  location.replace(r.redirect_url);
                })
                .fail(confirmFailed);
            },
            modal: {
              ondismiss: function () {
                busy = false;
                $(".pay-alert").prop("hidden", false);
              }
            }
          }).open();
        }).fail(error);
      }
      var payClicked = false;

      function openLogin() {
        payClicked = true;
        $(".login-pop, .overlay").addClass("is-open");
        $("body").addClass("overflow-hidden");
      }

      // Google par jaane se pehle ka saved order (10 min tak valid)
      function takePending() {
        var p = JSON.parse(sessionStorage.getItem("pendingPay") || "null");
        sessionStorage.removeItem("pendingPay");
        return p && Date.now() - p.saved_at < 600000 ? p : null;
      }

      function restore(p) {
        $(p.payment_method === "cod" ? "#pmCod" : "#pmOnline").prop("checked", true);
        $("#billSame").prop("checked", p.billing_same == 1).trigger("change");
        $("#payForm input[type=text]").each(function () { $(this).val(p[this.name] || ""); });
      }

      $(".js-pay").on("click", function (e) {
        e.preventDefault();
        if (loggedIn) return placeOrder();
        openLogin();
      });

      $("#payForm").on("submit", function (e) { e.preventDefault(); });

      // auth-modal login / register ke baad isse call karta hai
      window.authSuccess = function (res) {
        loggedIn = true;
        token = res.csrf_token; // session changed on login
        $('meta[name="csrf-token"]').attr("content", token);
        $(".login-pop .close").trigger("click");

        var p = takePending();
        if (p) restore(p);
        else if (!payClicked) return location.reload(); // sirf login, order nahi
        placeOrder();
      };

      // Google leaves the page, so remember the order
      window.beforeGoogle = function () {
        if (!payClicked) return;
        var data = orderData();
        data.saved_at = Date.now();
        sessionStorage.setItem("pendingPay", JSON.stringify(data));
      };

      // existing Google user wapas aaya
      var pending = loggedIn ? takePending() : null;

      if (pending) {
        restore(pending);
        // send the total seen before leaving, so a changed amount is not charged silently
        if (Math.abs(pending.expected_total - @json($summary['total'])) > 0.01) {
          showToast("Total updated", "Please check the new total and pay again.", "error");
        } else {
          placeOrder();
        }
      }
    });
  </script>
@endpush