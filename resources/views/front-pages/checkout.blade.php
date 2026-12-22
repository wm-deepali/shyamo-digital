@extends('layouts.app')
@section('title', 'Checkout | Orizaa in Style')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/checkout/checkout.css') }}">
@endpush

@php
  $items = $cart->items->filter(fn($i) => $i->product)->values();
  $isGuest = !$customer;
  $selectedId = $defaultAddress?->id ?? $addresses->first()?->id;
  $prefillEmail = $customer?->email ?? $defaultAddress?->email ?? '';
  $prefillPhone = $customer?->mobile ?? $defaultAddress?->phone ?? '';
  $types = [
    'home' => ['Home', 'fa-house'],
    'office' => ['Work', 'fa-briefcase'],
    'other' => ['Other', 'fa-location-dot'],
  ];
@endphp

@section('content')

  <section class="checkout-secA">
    <div class="container">
      <div class="co-top">
        <ol class="co-steps" aria-label="Checkout progress">
          <li class="step is-done">
            <a href="{{ route('cart') }}" class="step-link">
              <span class="step-icon"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
              <span class="step-label">Bag</span>
            </a>
          </li>
          <li class="step is-active" aria-current="step">
            <span class="step-icon"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span>
            <span class="step-label">Address</span>
          </li>
          <li class="step">
            <span class="step-icon"><i class="fa-solid fa-credit-card" aria-hidden="true"></i></span>
            <span class="step-label">Payment</span>
          </li>
        </ol>
        <span class="secure-tag"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> 100% Secure Checkout</span>
      </div>

      <div class="co-head">
        <span class="eyebrow">Almost There</span>
        <h1>Delivery Details</h1>
        <a href="{{ route('cart') }}" class="back-link">
          <i class="fa-solid fa-arrow-left-long" aria-hidden="true"></i> Back to bag
        </a>
      </div>

      <form class="co-layout form" action="{{ route('payment') }}" method="get" novalidate>
        <div class="co-main">

          <!-- 1. Your details -->
          <section class="co-block">
            <div class="co-row">
              <h2 class="co-title"><span class="num">1</span> Your details</h2>
              @if ($isGuest)
                <p class="co-aside">
                  Already a member?
                  <a href="{{ route('user.login', ['redirect' => route('checkout')]) }}">Sign in</a>
                </p>
              @endif
            </div>
            <div class="fields">
              <div class="form-group s-6">
                <input type="email" id="cEmail" name="email" value="{{ $prefillEmail }}" placeholder=" " autocomplete="email" />
                <label for="cEmail">Email address</label>
              </div>
              <div class="form-group has-prefix s-6">
                <span class="prefix">+91</span>
                <input type="tel" id="cPhone" name="phone" value="{{ $prefillPhone }}" placeholder=" " inputmode="numeric"
                  maxlength="10" autocomplete="tel-national" />
                <label for="cPhone">Mobile number</label>
              </div>
            </div>
            <label class="check">
              <input type="checkbox" name="updates" checked />
              <span>Send my order updates on WhatsApp and email</span>
            </label>
          </section>

          <!-- 2. Address -->
          <section class="co-block">
            <div class="co-row">
              <h2 class="co-title"><span class="num">2</span> Where should we send it?</h2>
              @if ($addresses->isNotEmpty())
                <p class="co-aside">{{ $addresses->count() }} saved {{ Str::plural('address', $addresses->count()) }}</p>
              @endif
            </div>

            <div class="addr-list" role="radiogroup" aria-label="Choose a delivery address">

              @foreach ($addresses as $a)
                @php
                  $type = array_key_exists($a->address_type, $types) ? $a->address_type : 'home';
                  [$typeLabel, $typeIcon] = $types[$type];
                @endphp
                <div class="addr-card">
                  <input type="radio" name="address" id="addr{{ $a->id }}" class="addr-radio" value="{{ $a->id }}"
                    data-pin="{{ $a->pincode }}" @checked($selectedId === $a->id) />
                  <label for="addr{{ $a->id }}" class="addr-body">
                    <span class="addr-ico" aria-hidden="true"><i class="fa-solid {{ $typeIcon }}"></i></span>
                    <span class="addr-info">
                      <span class="addr-top">
                        <strong>{{ $a->name }}</strong>
                        <span class="tag">{{ $typeLabel }}</span>
                        @if ($a->is_default)
                          <span class="tag tag-default">Default</span>
                        @endif
                      </span>
                      <span class="addr-line">{{ $a->address_line_1 }}{{ $a->address_line_2 ? ', ' . $a->address_line_2 : '' }}</span>
                      <span class="addr-line">{{ $a->city?->name }}{{ $a->city && $a->state ? ', ' : '' }}{{ $a->state?->name }} - {{ $a->pincode }}</span>
                      <span class="addr-phone"><i class="fa-solid fa-phone" aria-hidden="true"></i> +91 {{ $a->phone }}</span>
                    </span>
                    <span class="radio-dot" aria-hidden="true"></span>
                  </label>

                  <input type="checkbox" id="edit{{ $a->id }}" class="edit-toggle" />
                  <label for="edit{{ $a->id }}" class="addr-edit"><i class="fa-solid fa-pen" aria-hidden="true"></i> Edit address</label>

                  <div class="addr-form" data-city-list="cl-{{ $a->id }}" data-email="{{ $a->email }}">
                    <h3>Edit address</h3>
                    <div class="fields">
                      <div class="form-group s-6">
                        <input type="text" id="a{{ $a->id }}Name" data-f="name" value="{{ $a->name }}" placeholder=" " autocomplete="name" />
                        <label for="a{{ $a->id }}Name">Full name</label>
                      </div>
                      <div class="form-group has-prefix s-6">
                        <span class="prefix">+91</span>
                        <input type="tel" id="a{{ $a->id }}Phone" data-f="phone" value="{{ $a->phone }}" placeholder=" "
                          inputmode="numeric" maxlength="10" autocomplete="tel-national" />
                        <label for="a{{ $a->id }}Phone">Phone number</label>
                      </div>
                      <div class="form-group s-4">
                        <input type="text" id="a{{ $a->id }}Pin" data-f="pin" value="{{ $a->pincode }}" placeholder=" "
                          inputmode="numeric" maxlength="6" autocomplete="postal-code" />
                        <label for="a{{ $a->id }}Pin">PIN code</label>
                      </div>
                      <div class="form-group s-4">
                        <input type="text" id="a{{ $a->id }}City" data-f="city" value="{{ $a->city?->name }}" placeholder=" "
                          list="cl-{{ $a->id }}" autocomplete="off" />
                        <label for="a{{ $a->id }}City">City</label>
                        <datalist id="cl-{{ $a->id }}"></datalist>
                      </div>
                      <div class="form-group s-4">
                        <input type="text" id="a{{ $a->id }}State" data-f="state" value="{{ $a->state?->name }}" placeholder=" "
                          list="stateList" autocomplete="off" />
                        <label for="a{{ $a->id }}State">State</label>
                      </div>
                      <div class="form-group s-5">
                        <input type="text" id="a{{ $a->id }}House" data-f="house" value="{{ $a->address_line_1 }}" placeholder=" "
                          autocomplete="address-line1" />
                        <label for="a{{ $a->id }}House">House / Flat no.</label>
                      </div>
                      <div class="form-group s-7">
                        <input type="text" id="a{{ $a->id }}Street" data-f="street" value="{{ $a->address_line_2 }}" placeholder=" "
                          autocomplete="address-line2" />
                        <label for="a{{ $a->id }}Street">Street / Area / Locality</label>
                      </div>
                      <div class="form-group s-12">
                        <input type="text" id="a{{ $a->id }}Landmark" data-f="landmark" placeholder=" " />
                        <label for="a{{ $a->id }}Landmark">Landmark (optional)</label>
                      </div>
                    </div>

                    <fieldset class="type-group">
                      <legend>Address type</legend>
                      <div class="type-options">
                        @foreach ($types as $tKey => [$tLabel, $tIcon])
                          <label class="type-chip">
                            <input type="radio" name="a{{ $a->id }}_type" data-f="type" value="{{ $tKey }}" @checked($type === $tKey) />
                            <span><i class="fa-solid {{ $tIcon }}" aria-hidden="true"></i> {{ $tLabel }}</span>
                          </label>
                        @endforeach
                      </div>
                    </fieldset>

                    <label class="check">
                      <input type="checkbox" data-f="default" @checked($a->is_default) />
                      <span>Keep this as my default address</span>
                    </label>

                    <div class="form-actions">
                      <button type="button" class="btn btn-primary js-save-edit" data-id="{{ $a->id }}">Save address</button>
                      <label for="edit{{ $a->id }}" class="btn btn-outline-primary">Cancel</label>
                    </div>
                  </div>
                </div>
              @endforeach

              <!-- Add new -->
              <div class="addr-card addr-new">
                <input type="radio" name="address" id="addrNew" class="addr-radio" value="new" @checked(!$selectedId) />
                <label for="addrNew" class="addr-body">
                  <span class="addr-ico" aria-hidden="true"><i class="fa-solid fa-plus"></i></span>
                  <span class="addr-info">
                    <span class="addr-top">
                      <strong>{{ $addresses->isEmpty() ? 'Add your delivery address' : 'Deliver to a new address' }}</strong>
                    </span>
                    <span class="addr-line">Add a different name, phone number or location for this order.</span>
                  </span>
                  <span class="radio-dot" aria-hidden="true"></span>
                </label>

                <div class="addr-form" data-city-list="cl-new">
                  <div class="fields">
                    <div class="form-group s-6">
                      <input type="text" id="nName" data-f="name" placeholder=" " autocomplete="name" />
                      <label for="nName">Full name</label>
                    </div>
                    <div class="form-group has-prefix s-6">
                      <span class="prefix">+91</span>
                      <input type="tel" id="nPhone" data-f="phone" placeholder=" " inputmode="numeric" maxlength="10"
                        autocomplete="tel-national" />
                      <label for="nPhone">Phone number</label>
                    </div>
                    <div class="form-group s-4">
                      <input type="text" id="nPin" data-f="pin" placeholder=" " inputmode="numeric" maxlength="6"
                        autocomplete="postal-code" />
                      <label for="nPin">PIN code</label>
                    </div>
                    <div class="form-group s-4">
                      <input type="text" id="nCity" data-f="city" placeholder=" " list="cl-new" autocomplete="off" />
                      <label for="nCity">City</label>
                      <datalist id="cl-new"></datalist>
                    </div>
                    <div class="form-group s-4">
                      <input type="text" id="nState" data-f="state" placeholder=" " list="stateList" autocomplete="off" />
                      <label for="nState">State</label>
                    </div>
                    <div class="form-group s-5">
                      <input type="text" id="nHouse" data-f="house" placeholder=" " autocomplete="address-line1" />
                      <label for="nHouse">House / Flat no.</label>
                    </div>
                    <div class="form-group s-7">
                      <input type="text" id="nStreet" data-f="street" placeholder=" " autocomplete="address-line2" />
                      <label for="nStreet">Street / Area / Locality</label>
                    </div>
                    <div class="form-group s-12">
                      <input type="text" id="nLandmark" data-f="landmark" placeholder=" " />
                      <label for="nLandmark">Landmark (optional)</label>
                    </div>
                  </div>

                  <fieldset class="type-group">
                    <legend>Address type</legend>
                    <div class="type-options">
                      @foreach ($types as $tKey => [$tLabel, $tIcon])
                        <label class="type-chip">
                          <input type="radio" name="new_type" data-f="type" value="{{ $tKey }}" @checked($tKey === 'home') />
                          <span><i class="fa-solid {{ $tIcon }}" aria-hidden="true"></i> {{ $tLabel }}</span>
                        </label>
                      @endforeach
                    </div>
                  </fieldset>

                  <div class="form-actions">
                    <button type="button" class="btn btn-primary js-save-new">
                      {{ $isGuest ? 'Deliver here' : 'Save & deliver here' }}
                    </button>
                    @if ($addresses->isNotEmpty())
                      <label for="addr{{ $selectedId }}" class="btn btn-outline-primary">Cancel</label>
                    @endif
                  </div>
                </div>
              </div>
            </div>
          </section>

          <!-- 3. Delivery method -->
          <section class="co-block">
            <div class="co-row">
              <h2 class="co-title"><span class="num">3</span> How soon do you need it?</h2>
              <p class="co-aside">Tailored pieces ship in 7–9 days</p>
            </div>

            <div class="method-list" role="radiogroup" aria-label="Delivery method">
              <label class="method">
                <input type="radio" name="delivery" value="standard" checked />
                <span class="method-body">
                  <span class="method-date" id="etaTile" aria-hidden="true" style="display:none">
                    <small></small>
                    <b></b>
                    <em></em>
                  </span>
                  <span class="method-text">
                    <strong>Standard Delivery</strong>
                    <small id="etaText">Tracked delivery</small>
                    @if ($summary['shipping'] > 0)
                      <span class="method-price">₹{{ number_format($summary['shipping']) }}</span>
                    @elseif ($summary['shipping_known'])
                      <span class="method-price is-free">Free</span>
                    @endif
                  </span>
                  <span class="radio-dot" aria-hidden="true"></span>
                </span>
              </label>
            </div>
          </section>
        </div>

        <!-- Summary -->
        <aside class="co-summary" aria-label="Order summary">
          <div class="sum-head">
            <h4>Order Summary</h4>
            <a href="{{ route('cart') }}">Edit bag</a>
          </div>

          <div class="box price-box">
            <div class="box-head">
              <h5>In your bag <span>({{ $summary['count'] }} {{ Str::plural('item', $summary['count']) }})</span></h5>
            </div>

            <ul class="mini-list">
              @foreach ($items as $item)
                @php
                  $meta = collect($item->selected_attributes ?? [])->pluck('value')->filter()->implode(' · ');
                @endphp
                <li>
                  <span class="mini-img">
                    <img src="{{ $item->display_image }}" alt="{{ $item->product->name }}" width="56" height="75" loading="lazy" />
                    <b>{{ $item->quantity }}</b>
                  </span>
                  <span class="mini-text">
                    <strong>{{ $item->product->name }}</strong>
                    @if ($meta)
                      <small>{{ $meta }}</small>
                    @endif
                  </span>
                  <span class="mini-price">₹{{ number_format($item->total) }}</span>
                </li>
              @endforeach
            </ul>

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
                  <dd>Calculated after address</dd>
                @else
                  <dd class="is-green">Free</dd>
                @endif
              </div>
              <div class="row row-total">
                <dt>Total Amount<small>{{ $summary['tax_inclusive'] ? 'Inclusive of all taxes' : 'Final amount payable' }}</small></dt>
                <dd>₹{{ number_format($summary['total']) }}</dd>
              </div>
            </dl>

            @if ($summary['saved'] > 0)
              <p class="save-chip">
                <i class="fa-solid fa-piggy-bank" aria-hidden="true"></i>
                You are saving ₹{{ number_format($summary['saved']) }} on this order
              </p>
            @endif

            <button type="button" class="btn btn-primary place-btn js-continue">
              Continue to Payment <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i>
            </button>
            <p class="terms-note">
              By continuing, you agree to our <a href="{{ url('/terms-conditions') }}">Terms</a> and
              <a href="{{ route('privacy.policy') }}">Privacy Policy</a>.
            </p>
          </div>

          <a href="https://wa.me/919911645425" target="_blank" rel="noopener" class="co-help">
            <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
            <span>Need help? <b>Chat with our stylists</b></span>
            <i class="fa-solid fa-arrow-right-long go" aria-hidden="true"></i>
          </a>
        </aside>

        <datalist id="stateList">
          @foreach ($states as $state)
            <option value="{{ $state->name }}" data-id="{{ $state->id }}"></option>
          @endforeach
        </datalist>
      </form>

      <div class="co-bar">
        <div class="bar-total">
          <span>Total</span>
          <strong>₹{{ number_format($summary['total']) }}</strong>
        </div>
        <button type="button" class="btn btn-primary js-continue">
          Continue to Payment <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i>
        </button>
      </div>
    </div>
  </section>

@endsection

@push('scripts')
  <script>
    $(function () {
      var csrf = $('meta[name="csrf-token"]').attr("content");
      var headers = { "X-CSRF-TOKEN": csrf, "Accept": "application/json" };
      var U = {
        store: "{{ route('address.store') }}",
        update: "{{ url('/address') }}/",
        makeDefault: "{{ route('checkout.change-default-address') }}",
        cities: "{{ route('state.cities', '__ID__') }}",
        pin: "{{ route('pincode.check') }}",
        payment: "{{ route('payment') }}"
      };
      var GUEST_KEY = "guestAddress";
      var IS_GUEST = @json($isGuest);
      var DEFAULT_ID = @json($defaultAddress?->id);
      var busy = false;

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
      var go = function () { window.location.href = U.payment; };
      var F = function ($f, key) { return $f.find('[data-f="' + key + '"]'); };
      var resolved = function (v) { return $.Deferred().resolve(v).promise(); };

      /* ---------- digits only ---------- */
      $(document).on("input", '#cPhone, [data-f="phone"], [data-f="pin"]', function () {
        this.value = this.value.replace(/\D/g, "").slice(0, this.getAttribute("data-f") === "pin" ? 6 : 10);
      });

      /* ---------- state / city lookup ---------- */
      var cityCache = {};
      var loadCities = function (stateId) {
        if (!stateId) return resolved([]);
        if (!cityCache[stateId]) {
          cityCache[stateId] = $.getJSON(U.cities.replace("__ID__", stateId)).fail(function () { delete cityCache[stateId]; });
        }
        return cityCache[stateId];
      };

      var stateIdOf = function (name) {
        var n = $.trim(name).toLowerCase(), id = null;
        $("#stateList option").each(function () {
          if (this.value.toLowerCase() === n) { id = $(this).data("id"); return false; }
        });
        return id;
      };

      var fillCities = function ($f) {
        var $dl = $("#" + $f.data("city-list")).empty();
        var sid = stateIdOf(F($f, "state").val());
        $f.data("sid", sid || null);
        if (!sid) return resolved();
        return loadCities(sid).then(function (list) {
          $dl.empty();
          $.each(list, function (_, c) { $("<option>").attr("value", c.name).attr("data-id", c.id).appendTo($dl); });
        });
      };

      var cityIdOf = function ($f, name) {
        var n = $.trim(name).toLowerCase(), id = null;
        $("#" + $f.data("city-list") + " option").each(function () {
          if (this.value.toLowerCase() === n) { id = $(this).data("id"); return false; }
        });
        return id;
      };

      $(document).on("input change", '.addr-form [data-f="state"]', function () {
        var $f = $(this).closest(".addr-form");
        var sid = stateIdOf(this.value);
        if (sid !== $f.data("sid")) F($f, "city").val("");
        fillCities($f);
      });

      $(document).on("focus", '.addr-form [data-f="city"]', function () {
        var $f = $(this).closest(".addr-form");
        if (!$("#" + $f.data("city-list") + " option").length) fillCities($f);
      });

      /* ---------- delivery estimate (pincode check) ---------- */
      var showEta = function (r) {
        var text = "Tracked delivery";
        var $tile = $("#etaTile").hide();
        if (r && r.status) {
          if (r.eta_date) {
            text += " · Estimated by " + r.eta_date;
            var d = new Date(r.eta_date);
            if (!isNaN(d.getTime())) {
              $tile.find("small").text(d.toLocaleDateString("en-IN", { weekday: "short" }));
              $tile.find("b").text(d.getDate());
              $tile.find("em").text(d.toLocaleDateString("en-IN", { month: "short" }));
              $tile.show();
            }
          } else if (r.eta) {
            text += " · " + r.eta;
          }
        }
        $("#etaText").text(text);
      };

      var checkEta = function (pin) {
        if (!/^\d{6}$/.test(pin || "")) return showEta(null);
        $.getJSON(U.pin, { pincode: pin }).done(showEta).fail(function () { showEta(null); });
      };

      var selectedPin = function () {
        var $r = $("input[name=address]:checked");
        return $r.val() === "new" ? $("#nPin").val() : $r.data("pin");
      };

      $(document).on("change", "input[name=address]", function () { checkEta(selectedPin()); });
      checkEta(selectedPin());

      // pincode -> best-effort fill of state / city in an address form
      $(document).on("input", '.addr-form [data-f="pin"]', function () {
        var $f = $(this).closest(".addr-form"), pin = this.value;
        if (!/^\d{6}$/.test(pin)) return;
        if ($f.closest(".addr-new").length) checkEta(pin);
        $.getJSON(U.pin, { pincode: pin }).done(function (r) {
          if (!r.status) return;
          if (r.state && !$.trim(F($f, "state").val()) && stateIdOf(r.state)) {
            F($f, "state").val(r.state);
          }
          fillCities($f).then(function () {
            if (r.district && !$.trim(F($f, "city").val()) && cityIdOf($f, r.district)) {
              F($f, "city").val(r.district);
            }
          });
        });
      });

      /* ---------- read + validate an address form ---------- */
      var buildPayload = function ($f) {
        var dfd = $.Deferred();
        var street = $.trim(F($f, "street").val()), lm = $.trim(F($f, "landmark").val());
        var d = {
          name: $.trim(F($f, "name").val()),
          phone: $.trim(F($f, "phone").val()) || $.trim($("#cPhone").val()),
          pincode: $.trim(F($f, "pin").val()),
          state: $.trim(F($f, "state").val()),
          city: $.trim(F($f, "city").val()),
          house: $.trim(F($f, "house").val()),
          line2: [street, lm].filter(Boolean).join(", ").slice(0, 255),
          type: $f.find('[data-f="type"]:checked').val() || "home",
          email: $.trim($f.data("email") || $("#cEmail").val())
        };

        var err = null;
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(d.email)) err = "Please enter a valid email in the Contact section.";
        else if (!d.name) err = "Please enter your full name.";
        else if (!/^[6-9]\d{9}$/.test(d.phone)) err = "Enter a valid 10 digit mobile number.";
        else if (!/^\d{6}$/.test(d.pincode)) err = "Enter a valid 6 digit pincode.";
        else if (!d.house) err = "Please enter your house / flat number.";
        else if (!stateIdOf(d.state)) err = "Please select a state from the list.";
        if (err) return dfd.reject(err).promise();

        fillCities($f).then(function () {
          var cid = cityIdOf($f, d.city);
          if (!cid) return dfd.reject("Please select a city from the list.");
          dfd.resolve({
            name: d.name,
            email: d.email,
            phone: d.phone,
            address_line_1: d.house,
            address_line_2: d.line2,
            state_id: stateIdOf(d.state),
            city_id: cid,
            pincode: d.pincode,
            address_type: d.type
          });
        }, function () { dfd.reject("Could not load cities. Please try again."); });

        return dfd.promise();
      };

      /* ---------- guest: keep the address in this tab until login on the payment page ---------- */
      var guestStore = {
        get: function () {
          try { return JSON.parse(sessionStorage.getItem(GUEST_KEY) || "null"); } catch (e) { return null; }
        },
        set: function (v) { try { sessionStorage.setItem(GUEST_KEY, JSON.stringify(v)); } catch (e) { } },
        clear: function () { try { sessionStorage.removeItem(GUEST_KEY); } catch (e) { } }
      };

      if (!IS_GUEST) {
        guestStore.clear();
      } else {
        var saved = guestStore.get();
        if (saved) {
          var $nf = $(".addr-new .addr-form");
          if (!$.trim($("#cEmail").val())) $("#cEmail").val(saved.email || "");
          if (!$.trim($("#cPhone").val())) $("#cPhone").val(saved.phone || "");
          F($nf, "name").val(saved.name || "");
          F($nf, "phone").val(saved.phone || "");
          F($nf, "pin").val(saved.pincode || "");
          F($nf, "house").val(saved.address_line_1 || "");
          F($nf, "street").val(saved.address_line_2 || "");
          F($nf, "state").val(saved.state_name || "");
          $nf.find('[data-f="type"][value="' + (saved.address_type || "home") + '"]').prop("checked", true);
          fillCities($nf).then(function () { F($nf, "city").val(saved.city_name || ""); });
          checkEta(saved.pincode);
        }
      }

      /* ---------- actions ---------- */
      var saveNew = function (payload) {
        busy = true;
        $.ajax({ url: U.store, type: "POST", dataType: "json", headers: headers, data: payload })
          .done(function (r) { if (r.success) go(); else notify("error", "Address", r.message); })
          .fail(function (xhr) { notify("error", "Address", failMessage(xhr)); })
          .always(function () { busy = false; });
      };

      var newAddressFlow = function () {
        var $nf = $(".addr-new .addr-form");
        buildPayload($nf).done(function (p) {
          if (!IS_GUEST) return saveNew(p);

          // guest: no account yet, so only remember it; login is asked on the payment page
          p.state_name = $.trim(F($nf, "state").val());
          p.city_name = $.trim(F($nf, "city").val());
          guestStore.set(p);
          go();
        }).fail(function (msg) { notify("error", "Checkout", msg); });
      };

      $(document).on("click", ".js-save-new", function () { if (!busy) newAddressFlow(); });

      $(document).on("click", ".js-continue", function () {
        if (busy) return;
        var val = $("input[name=address]:checked").val();

        if (!val || val === "new") return newAddressFlow();

        if (parseInt(val, 10) === DEFAULT_ID) return go();

        busy = true;
        $.ajax({ url: U.makeDefault, type: "POST", dataType: "json", headers: headers, data: { address_id: val } })
          .done(function (r) { if (r.success) go(); else notify("error", "Address", r.message); })
          .fail(function (xhr) { notify("error", "Address", failMessage(xhr)); })
          .always(function () { busy = false; });
      });

      $(document).on("click", ".js-save-edit", function () {
        if (busy) return;
        var $f = $(this).closest(".addr-form"), id = $(this).data("id");
        buildPayload($f).done(function (p) {
          p._method = "PUT";
          p.is_default = F($f, "default").is(":checked") ? 1 : 0;
          busy = true;
          $.ajax({ url: U.update + id, type: "POST", dataType: "json", headers: headers, data: p })
            .done(function (r) {
              if (!r.success) return notify("error", "Address", r.message);
              notify("success", "Address", "Address updated.");
              setTimeout(function () { window.location.reload(); }, 500);
            })
            .fail(function (xhr) { notify("error", "Address", failMessage(xhr)); })
            .always(function () { busy = false; });
        }).fail(function (msg) { notify("error", "Checkout", msg); });
      });

      $(".co-layout").on("submit", function (e) { e.preventDefault(); });
    });
  </script>
@endpush