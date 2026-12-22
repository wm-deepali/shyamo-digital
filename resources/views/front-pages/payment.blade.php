@extends('layouts.app')
@section('title', 'Payment | Orizaa in Style')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/payment/payment.css') }}">
@endpush

@php
  $items = $cart->items->filter(fn($i) => $i->product)->values();
  $summary = \App\Services\CartSummary::for($cart);
  $isGuest = !$customer;
  $total = '₹' . number_format($summary['total']);
@endphp

@section('content')

  <section class="payment-secA">
    <div class="container">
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
        <span class="secure-tag"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> 100% Secure Checkout</span>
      </div>

      <div class="pay-head">
        <h1>Payment</h1>
        <a href="{{ route('checkout') }}" class="back-link">
          <i class="fa-solid fa-arrow-left-long" aria-hidden="true"></i> Back to address
        </a>
      </div>

      <div class="pay-alert" role="alert" hidden>
        <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
        <p><strong>Payment failed.</strong> Please try again.</p>
        <a href="#pmTabs" class="alert-link">Try again</a>
      </div>

      <form class="pay-layout form" id="payForm" novalidate>
        <div class="pay-card">
          <!-- Row 1: Deliver to -->
          <div class="pay-sec ship-to">
            <span class="ship-icon"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span>
            <p class="ship-text">
              @if ($defaultAddress)
                <strong>Deliver to {{ $defaultAddress->name }}, {{ $defaultAddress->pincode }}</strong>
                <small>
                  <span id="shipAddr">{{ $defaultAddress->address_line_1 }}{{ $defaultAddress->address_line_2 ? ', ' . $defaultAddress->address_line_2 : '' }}{{ $defaultAddress->city ? ', ' . $defaultAddress->city->name : '' }}</span><span id="shipEta"></span>
                </small>
              @else
                <strong id="shipTitle">Deliver to</strong>
                <small><span id="shipAddr"></span><span id="shipEta"></span></small>
              @endif
            </p>
            <a href="{{ route('checkout') }}" class="ship-change">Change</a>
          </div>

          <!-- Row 2: Payment method -->
          <div class="pay-sec pm">
            <h2 class="sec-label">Choose how to pay</h2>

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
                You will pay on our secure page. We never store your card or bank details.
                <span class="pm-chips"><em>UPI</em><em>Visa</em><em>Mastercard</em><em>Net Banking</em></span>
              </span>
            </p>
            @if ($codEnabled)
              <p class="pm-info pm-cod">
                <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                <span>Cash on Delivery is available for PIN <span id="codPin">{{ $defaultAddress?->pincode }}</span>. Please keep the exact amount ready for our delivery partner.</span>
              </p>
            @endif
          </div>

          <!-- Row 3: Billing -->
          <div class="pay-sec bill">
            <label class="check">
              <input type="checkbox" id="billSame" name="billing_same" checked />
              <span>My billing address is the same as my delivery address</span>
            </label>

            <div class="bill-form">
              <div class="fields">
                <div class="form-group s-12">
                  <input type="text" id="bName" name="bill_name" placeholder=" " autocomplete="billing name" />
                  <label for="bName">Full name</label>
                </div>
                <div class="form-group s-5">
                  <input type="text" id="bHouse" name="bill_house" placeholder=" " autocomplete="billing address-line1" />
                  <label for="bHouse">House / Flat no.</label>
                </div>
                <div class="form-group s-7">
                  <input type="text" id="bStreet" name="bill_street" placeholder=" " autocomplete="billing address-line2" />
                  <label for="bStreet">Street / Area / Locality</label>
                </div>
                <div class="form-group s-4">
                  <input type="text" id="bPin" name="bill_pin" placeholder=" " inputmode="numeric" maxlength="6"
                    autocomplete="billing postal-code" />
                  <label for="bPin">PIN code</label>
                </div>
                <div class="form-group s-4">
                  <input type="text" id="bCity" name="bill_city" placeholder=" " list="cityListBill" autocomplete="off" />
                  <label for="bCity">City</label>
                  <datalist id="cityListBill"></datalist>
                </div>
                <div class="form-group s-4">
                  <input type="text" id="bState" name="bill_state" placeholder=" " list="stateList" autocomplete="off" />
                  <label for="bState">State</label>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Summary -->
        <aside class="pay-summary" aria-label="Order summary">
          <div class="box">
            <div class="mini-row">
              <ul class="mini-imgs">
                @foreach ($items->take(3) as $item)
                  <li>
                    <img src="{{ $item->display_image }}" alt="{{ $item->product->name }}" width="44" height="58" loading="lazy" />
                  </li>
                @endforeach
              </ul>
              <p class="mini-text">
                <strong>Order Summary</strong>
                <small>{{ $summary['count'] }} {{ Str::plural('item', $summary['count']) }}</small>
              </p>
              <a href="{{ route('cart') }}" class="mini-edit">Edit bag</a>
            </div>

            <dl class="rows">
              <div class="row">
                <dt>Total MRP</dt>
                <dd>₹{{ number_format($summary['total_mrp']) }}</dd>
              </div>
              @if ($summary['mrp_discount'] > 0)
                <div class="row is-green">
                  <dt>Discount on MRP</dt>
                  <dd>−₹{{ number_format($summary['mrp_discount']) }}</dd>
                </div>
              @endif
              @foreach ($summary['addons'] as $label => $amount)
                <div class="row">
                  <dt>{{ $label }}</dt>
                  <dd>+₹{{ number_format($amount) }}</dd>
                </div>
              @endforeach
              @if ($summary['coupon_code'] && $summary['coupon'] > 0)
                <div class="row is-green">
                  <dt>Coupon ({{ $summary['coupon_code'] }})</dt>
                  <dd>−₹{{ number_format($summary['coupon']) }}</dd>
                </div>
              @endif
              @if ($summary['tax'] > 0)
                <div class="row">
                  <dt>GST</dt>
                  <dd>+₹{{ number_format($summary['tax'], 2) }}</dd>
                </div>
              @endif
              <div class="row">
                <dt>Shipping Fee</dt>
                @if ($summary['shipping'] > 0)
                  <dd>+₹{{ number_format($summary['shipping']) }}</dd>
                @elseif (!$summary['shipping_known'])
                  <dd>Calculated after login</dd>
                @else
                  <dd class="is-green">Free</dd>
                @endif
              </div>
              <div class="row row-total">
                <dt>Amount Payable</dt>
                <dd>{{ $total }}</dd>
              </div>
            </dl>

            @if ($summary['saved'] > 0)
              <p class="save-chip">
                <i class="fa-solid fa-piggy-bank" aria-hidden="true"></i>
                You are saving ₹{{ number_format($summary['saved']) }}{{ $summary['tax_inclusive'] ? ' · Inclusive of all taxes' : '' }}
              </p>
            @endif

            <button type="button" class="btn btn-primary place-btn pay-btn js-pay">
              <i class="fa-solid fa-lock" aria-hidden="true"></i> {{ $isGuest ? 'Pay Securely' : 'Pay ' . $total . ' Securely' }}
            </button>
            <button type="button" class="btn btn-primary place-btn cod-btn js-pay">
              Place Order <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i>
            </button>
            <p class="terms-note">
              By continuing, you agree to our
              <a href="{{ url('/terms-conditions') }}">Terms</a> and
              <a href="{{ route('privacy.policy') }}">Privacy Policy</a>.
            </p>
          </div>

          <ul class="trust-list">
            <li><i class="fa-solid fa-arrow-right-arrow-left" aria-hidden="true"></i> 7-day returns</li>
            <li><i class="fa-solid fa-gem" aria-hidden="true"></i> Hand embroidered</li>
            <li><i class="fa-solid fa-truck-fast" aria-hidden="true"></i> Tracked delivery</li>
          </ul>
        </aside>

        <datalist id="stateList">
          @foreach ($states as $state)
            <option value="{{ $state->name }}" data-id="{{ $state->id }}"></option>
          @endforeach
        </datalist>
      </form>

      <div class="pay-bar">
        <div class="bar-total">
          <span>Amount Payable</span>
          <strong>{{ $total }}</strong>
        </div>
        <button type="button" class="btn btn-primary bar-pay js-pay">
          <i class="fa-solid fa-lock" aria-hidden="true"></i> Pay Securely
        </button>
        <button type="button" class="btn btn-primary bar-cod js-pay">
          Place Order <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i>
        </button>
      </div>
    </div>
  </section>

@endsection

@push('scripts')
  <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
  <script>
    $(function () {
      var headers = { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"), "Accept": "application/json" };
      var U = {
        place: "{{ route('checkout.place-order') }}",
        rzpSuccess: "{{ route('checkout.razorpay.success') }}",
        login: "{{ route('checkout.ajax-login') }}",
        register: "{{ route('checkout.ajax-register') }}",
        cities: "{{ route('state.cities', '__ID__') }}",
        pin: "{{ route('pincode.check') }}",
        checkout: "{{ route('checkout') }}"
      };
      var GUEST_KEY = "guestAddress";
      var IS_GUEST = @json($isGuest);
      var ADDRESS_ID = @json($defaultAddress?->id);
      var PIN = @json($defaultAddress?->pincode);
      var busy = false;
      var awaitingAuth = false;
      var pendingPayload = null;
      var guest = null;

      var notify = function (type, title, text) {
        if (typeof window.showToast === "function") window.showToast(title, text || "", type);
        else window.alert((title ? title + ": " : "") + (text || ""));
      };
      var failMessage = function (xhr) {
        var j = xhr.responseJSON || {};
        if (j.errors) return j.errors[Object.keys(j.errors)[0]][0];
        if (j.message) return j.message;
        if (xhr.status === 419) return "Your session expired. Please refresh the page.";
        if (xhr.status === 429) return "Too many attempts. Please try again in a minute.";
        return "Something went wrong. Please try again.";
      };
      var resolved = function (v) { return $.Deferred().resolve(v).promise(); };

      /* ---------- guest address (saved on the checkout page) ---------- */
      var readGuest = function () {
        try { return JSON.parse(sessionStorage.getItem(GUEST_KEY) || "null"); } catch (e) { return null; }
      };

      if (IS_GUEST) {
        guest = readGuest();
        if (!guest) { window.location.href = U.checkout; return; }
        PIN = guest.pincode;
        $("#shipTitle").text("Deliver to " + guest.name + ", " + guest.pincode);
        $("#shipAddr").text([guest.address_line_1, guest.address_line_2, guest.city_name].filter(Boolean).join(", "));
        $("#codPin").text(guest.pincode);
      } else {
        try { sessionStorage.removeItem(GUEST_KEY); } catch (e) { }
      }

      /* ---------- delivery estimate ---------- */
      if (/^\d{6}$/.test(PIN || "")) {
        $.getJSON(U.pin, { pincode: PIN }).done(function (r) {
          if (r.status && r.eta_date) $("#shipEta").text(" · Arrives by " + r.eta_date);
        });
      }

      /* ---------- billing: state / city lookup ---------- */
      var cityCache = {};
      var stateIdOf = function (name) {
        var n = $.trim(name).toLowerCase(), id = null;
        $("#stateList option").each(function () {
          if (this.value.toLowerCase() === n) { id = $(this).data("id"); return false; }
        });
        return id;
      };
      var loadBillCities = function () {
        var sid = stateIdOf($("#bState").val());
        var $dl = $("#cityListBill").empty();
        if (!sid) return resolved([]);
        if (!cityCache[sid]) {
          cityCache[sid] = $.getJSON(U.cities.replace("__ID__", sid)).fail(function () { delete cityCache[sid]; });
        }
        return cityCache[sid].then(function (list) {
          $dl.empty();
          $.each(list, function (_, c) { $("<option>").attr("value", c.name).attr("data-id", c.id).appendTo($dl); });
          return list;
        });
      };
      var billCityId = function () {
        var n = $.trim($("#bCity").val()).toLowerCase(), id = null;
        $("#cityListBill option").each(function () {
          if (this.value.toLowerCase() === n) { id = $(this).data("id"); return false; }
        });
        return id;
      };

      $("#bState").on("input change", function () { $("#bCity").val(""); loadBillCities(); });
      $("#bCity").on("focus", function () { if (!$("#cityListBill option").length) loadBillCities(); });
      $("#bPin").on("input", function () { this.value = this.value.replace(/\D/g, "").slice(0, 6); });

      /* ---------- collect + validate (payment method + billing) ---------- */
      var collect = function () {
        var dfd = $.Deferred();
        var d = {
          payment_method: $("input[name=payment]:checked").val() === "cod" ? "cod" : "razorpay",
          billing_same: $("#billSame").is(":checked") ? 1 : 0
        };
        if (d.billing_same) return dfd.resolve(d).promise();

        var name = $.trim($("#bName").val()), house = $.trim($("#bHouse").val()), pin = $.trim($("#bPin").val());
        var err = null;
        if (!name) err = "Please enter the billing name.";
        else if (!house) err = "Please enter the billing house / flat number.";
        else if (!/^\d{6}$/.test(pin)) err = "Enter a valid 6 digit billing pincode.";
        else if (!stateIdOf($("#bState").val())) err = "Please select the billing state from the list.";
        if (err) return dfd.reject(err).promise();

        loadBillCities().then(function () {
          var cid = billCityId();
          if (!cid) return dfd.reject("Please select the billing city from the list.");
          d.bill_name = name;
          d.bill_address_line_1 = house;
          d.bill_address_line_2 = $.trim($("#bStreet").val());
          d.bill_state_id = stateIdOf($("#bState").val());
          d.bill_city_id = cid;
          d.bill_pincode = pin;
          dfd.resolve(d);
        }, function () { dfd.reject("Could not load cities. Please try again."); });

        return dfd.promise();
      };

      /* ---------- UI helpers ---------- */
      var setBusy = function (on) {
        busy = on;
        $(".js-pay").prop("disabled", on).toggleClass("is-loading", on);
      };

      var showFail = function (msg) {
        var $a = $(".pay-alert");
        $a.find("p").empty()
          .append($("<strong>").text("Payment failed. "))
          .append(document.createTextNode(msg || "Please try again."));
        $a.removeAttr("hidden");
        $("html, body").animate({ scrollTop: $a.offset().top - 120 }, 300);
      };

      var refreshToken = function (token) {
        if (!token) return;
        headers["X-CSRF-TOKEN"] = token;
        $('meta[name="csrf-token"]').attr("content", token);
        if (window.SHOP) window.SHOP.csrf = token;
      };

      var openLogin = function () {
        if (guest) {
          $("#popLoginId").val(guest.email || "");
          $("#popRegName").val(guest.name || "");
          $("#popRegEmail").val(guest.email || "");
          $("#popRegMobile").val(guest.phone || "");
        }
        $('[data-model=".login-pop"]').first().trigger("click");
      };

      /* ---------- place order ---------- */
      var place = function (payload) {
        var d = $.extend({}, payload);
        if (ADDRESS_ID) {
          d.address_id = ADDRESS_ID;
        } else if (guest) {
          $.each(["name", "email", "phone", "address_line_1", "address_line_2", "state_id", "city_id", "pincode", "address_type"],
            function (_, k) { if (guest[k] !== undefined && guest[k] !== null) d[k] = guest[k]; });
        }

        setBusy(true);
        $(".pay-alert").attr("hidden", true);

        $.ajax({ url: U.place, type: "POST", dataType: "json", headers: headers, data: d })
          .done(function (r) {
            if (!r.success) { setBusy(false); return notify("error", "Order", r.message || "Unable to place order."); }
            if (r.type === "cod") {
              try { sessionStorage.removeItem(GUEST_KEY); } catch (e) { }
              window.location.href = r.redirect_url;
              return;
            }
            openRazorpay(r);
          })
          .fail(function (xhr) {
            setBusy(false);
            if (xhr.status === 401) { // session expired: ask to log in again, then retry
              IS_GUEST = true; ADDRESS_ID = null;
              pendingPayload = payload; awaitingAuth = true;
              return openLogin();
            }
            notify("error", "Order", failMessage(xhr));
          });
      };

      var openRazorpay = function (r) {
        if (typeof window.Razorpay !== "function") {
          setBusy(false);
          return showFail("Payment gateway could not be loaded. Please refresh the page.");
        }

        var rzp = new window.Razorpay({
          key: r.key,
          amount: r.amount,
          currency: "INR",
          name: "Orizaa in Style",
          order_id: r.razorpay_order_id,
          prefill: { name: r.customer_name, email: r.customer_email, contact: r.customer_phone },
          handler: function (res) {
            $.ajax({
              url: U.rzpSuccess, type: "POST", dataType: "json", headers: headers,
              data: {
                order_id: r.order_id,
                razorpay_payment_id: res.razorpay_payment_id,
                razorpay_order_id: res.razorpay_order_id,
                razorpay_signature: res.razorpay_signature
              }
            })
              .done(function (x) {
                if (x.success) {
                  try { sessionStorage.removeItem(GUEST_KEY); } catch (e) { }
                  window.location.href = x.redirect_url;
                } else { setBusy(false); showFail(x.message); }
              })
              .fail(function (xhr) { setBusy(false); showFail(failMessage(xhr)); });
          },
          modal: { ondismiss: function () { setBusy(false); } }
        });

        rzp.on("payment.failed", function (res) {
          setBusy(false);
          showFail(res && res.error && res.error.description);
        });
        rzp.open();
      };

      /* ---------- Pay / Place Order click ---------- */
      $(document).on("click", ".js-pay", function () {
        if (busy) return;
        collect().done(function (payload) {
          if (IS_GUEST) {
            // login popup first; the order goes through automatically right after
            pendingPayload = payload;
            awaitingAuth = true;
            return openLogin();
          }
          place(payload);
        }).fail(function (msg) { notify("error", "Payment", msg); });
      });

      $("#payForm").on("submit", function (e) { e.preventDefault(); });

      /* ---------- login popup: sign in / sign up, then place the order ---------- */
      $(document).on("click", ".overlay, .login-pop .close", function () {
        if (!busy) awaitingAuth = false;
      });

      var afterAuth = function (r) {
        refreshToken(r.csrf_token);
        IS_GUEST = false;
        awaitingAuth = false;
        busy = false;
        $(".login-pop .close").first().trigger("click");
        place(pendingPayload || { payment_method: "razorpay", billing_same: 1 });
      };

      var authSubmit = function ($form) {
        if (busy) return;
        var isReg = $form.closest(".tabs").data("tab") === "pop-register";
        var url, data;

        if (isReg) {
          data = {
            name: $.trim($form.find('[name="full_name"]').val()),
            email: $.trim($form.find('[name="email"]').val()),
            mobile: $.trim($form.find('[name="mobile"]').val()),
            alternate_mobile: $.trim($form.find('[name="alternate_mobile"]').val()),
            password: $form.find('[name="password"]').val(),
            password_confirmation: $form.find('[name="password_confirmation"]').val()
          };
          if (!data.name || !data.email || !data.mobile) return notify("error", "Create account", "Please fill in your name, email and mobile number.");
          if (data.password.length < 8) return notify("error", "Create account", "Password must be at least 8 characters.");
          if (data.password !== data.password_confirmation) return notify("error", "Create account", "Password and confirm password do not match.");
          if (!data.alternate_mobile) delete data.alternate_mobile;
          url = U.register;
        } else {
          data = { login_id: $.trim($form.find('[name="login_id"]').val()), password: $form.find('[name="password"]').val() };
          if (!data.login_id || !data.password) return notify("error", "Login", "Please enter your email / mobile and password.");
          url = U.login;
        }

        busy = true;
        $form.find(".pop-submit").prop("disabled", true);
        $.ajax({ url: url, type: "POST", dataType: "json", headers: headers, data: data })
          .done(function (r) {
            if (!r.success) { busy = false; return notify("error", isReg ? "Create account" : "Login", r.message); }
            afterAuth(r);
          })
          .fail(function (xhr) { busy = false; notify("error", isReg ? "Create account" : "Login", failMessage(xhr)); })
          .always(function () { $form.find(".pop-submit").prop("disabled", false); });
      };

      // capture phase: runs before any other submit handler on the popup forms,
      // but only while a payment is waiting for the customer to log in
      document.addEventListener("submit", function (e) {
        if (!awaitingAuth || !$(e.target).closest(".login-pop").length) return;
        e.preventDefault();
        e.stopImmediatePropagation();
        authSubmit($(e.target));
      }, true);
    });
  </script>
@endpush