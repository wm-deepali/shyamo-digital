@extends('layouts.app')
@section('title', 'Checkout')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/checkout/checkout.css') }}">
@endpush

@section('content')
  @php
    $inr = fn($n) => '₹' . number_format($n, fmod(round($n, 2), 1) ? 2 : 0);
    $items = $cart->items->filter(fn($i) => $i->product);
    $contact = [
      'name' => $details['name'] ?? $customer->name ?? '',
      'email' => $details['email'] ?? $customer->email ?? '',
      'phone' => $details['phone'] ?? $defaultAddress->phone ?? '',
    ];
    $useNew = $addresses->isEmpty();
  @endphp

  <section class="checkout-secA">
    <div class="container">
      <div class="co-top">
        <ol class="co-steps" aria-label="Checkout progress">
          <li class="step is-done"><a href="{{ route('cart') }}" class="step-link"><span class="step-icon"><i
                  class="fa-solid fa-check" aria-hidden="true"></i></span><span class="step-label">Bag</span></a></li>
          <li class="step is-active" aria-current="step"><span class="step-icon"><i class="fa-solid fa-location-dot"
                aria-hidden="true"></i></span><span class="step-label">Address</span></li>
          <li class="step"><span class="step-icon"><i class="fa-solid fa-credit-card" aria-hidden="true"></i></span><span
              class="step-label">Payment</span></li>
        </ol>
        <span class="secure-tag"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i> Secure Payments</span>
      </div>

      <div class="co-head">
        <a href="{{ route('cart') }}" class="back-link"><i class="fa-solid fa-arrow-left-long" aria-hidden="true"></i>
          Back to bag</a>
        <div class="heading">
          <span>Almost There</span>
          <h3>Delivery <span>Details</span></h3>
          <p>Tell us where to send your bulk order. A GST invoice comes with every order.</p>
        </div>
      </div>

      <form class="co-layout form" id="checkoutForm" novalidate>
        <div class="co-main">
          <section class="co-block">
            <div class="co-row">
              <h4 class="co-title"><span class="num">1</span> Your details</h4>
              @unless ($customer)
              <p class="co-aside">Already a member? <a href="{{ route('user.login') }}">Sign in</a></p>@endunless
            </div>

            <div class="fields">
              <div class="form-group s-6"><input type="text" id="cBusiness" name="business"
                  value="{{ $details['business'] ?? '' }}" placeholder=" " /><label for="cBusiness">Shop / Business
                  name</label></div>
              <div class="form-group s-6"><input type="text" id="cName" value="{{ $contact['name'] }}"
                  placeholder=" " /><label for="cName">Contact person</label></div>
              <div class="form-group s-6"><input type="email" id="cEmail" value="{{ $contact['email'] }}"
                  placeholder=" " /><label for="cEmail">Email address</label></div>
              <div class="form-group has-prefix s-6"><span class="prefix">+91</span><input type="tel" id="cPhone"
                  value="{{ $contact['phone'] }}" placeholder=" " inputmode="numeric" maxlength="10" /><label
                  for="cPhone">Mobile number</label></div>
            </div>

            <label class="check"><input type="checkbox" id="gstToggle" @checked(!empty($details['gstin'])) /><span>I need
                a GST invoice for this order</span></label>
            <div class="fields gst-fields">
              <div class="form-group s-6"><input type="text" id="cGst" value="{{ $details['gstin'] ?? '' }}"
                  placeholder=" " maxlength="15" /><label for="cGst">GSTIN</label></div>
            </div>
          </section>

          <section class="co-block">
            <div class="co-row">
              <h4 class="co-title"><span class="num">2</span> Where should we send it?</h4>
              @if ($addresses->isNotEmpty())
                <p class="co-aside">{{ $addresses->count() }} saved {{ Str::plural('address', $addresses->count()) }}</p>
              @endif
            </div>

            <div class="addr-list" role="radiogroup" aria-label="Choose a delivery address">
              @foreach ($addresses as $address)
                <div class="addr-card" data-id="{{ $address->id }}">
                  <input type="radio" name="address" id="addr{{ $address->id }}" class="addr-radio"
                    value="{{ $address->id }}" @checked($address->id === ($defaultAddress->id ?? $addresses->first()->id)) />
                  <label for="addr{{ $address->id }}" class="addr-body">
                    <span class="addr-ico" aria-hidden="true"><i
                        class="fa-solid {{ ['warehouse' => 'fa-warehouse', 'other' => 'fa-location-dot'][$address->address_type] ?? 'fa-store' }}"></i></span>
                    <span class="addr-info">
                      <span class="addr-top"><strong>{{ $address->name }}</strong><span
                          class="tag">{{ ucfirst($address->address_type) }}</span>@if ($address->is_default)<span
                          class="tag tag-default">Default</span>@endif</span>
                      <span
                        class="addr-line">{{ collect([$address->address_line_1, $address->address_line_2])->filter()->implode(', ') }}</span>
                      <span class="addr-line">{{ $address->city->name ?? '' }}, {{ $address->state->name ?? '' }} -
                        {{ $address->pincode }}</span>
                      <span class="addr-phone"><i class="fa-solid fa-phone" aria-hidden="true"></i> +91
                        {{ $address->phone }}</span>
                    </span>
                    <span class="radio-dot" aria-hidden="true"></span>
                  </label>

                  <input type="checkbox" id="edit{{ $address->id }}" class="edit-toggle" />
                  <label for="edit{{ $address->id }}" class="addr-edit"><i class="fa-solid fa-pen" aria-hidden="true"></i>
                    Edit address</label>

                  <div class="addr-form">
                    <h4>Edit address</h4>
                    @include('partials.address-fields', ['key' => 'a' . $address->id, 'a' => $address->toArray()])
                    <label class="check"><input type="checkbox" class="js-default"
                        @checked($address->is_default) /><span>Keep this as my default address</span></label>
                    <div class="form-actions">
                      <button type="button" class="btn btn-black js-save">Save address</button>
                      <label for="edit{{ $address->id }}" class="btn btn-outline-black">Cancel</label>
                    </div>
                  </div>
                </div>
              @endforeach

              <div class="addr-card addr-new">
                <input type="radio" name="address" id="addrNew" class="addr-radio" value="new" @checked($useNew) />
                <label for="addrNew" class="addr-body">
                  <span class="addr-ico" aria-hidden="true"><i class="fa-solid fa-plus"></i></span>
                  <span class="addr-info">
                    <span class="addr-top"><strong>Deliver to a new address</strong></span>
                    <span class="addr-line">Add a different shop, warehouse or contact for this order.</span>
                  </span>
                  <span class="radio-dot" aria-hidden="true"></span>
                </label>
                <div class="addr-form">
                  @include('partials.address-fields', ['key' => 'new', 'a' => $customer ? [] : $details])
                  <div class="form-actions">
                    <button type="button" class="btn btn-black js-continue">Save &amp; deliver here</button>
                    @if ($addresses->isNotEmpty())<label for="addr{{ $addresses->first()->id }}"
                    class="btn btn-outline-black">Cancel</label>@endif
                  </div>
                </div>
              </div>
            </div>
          </section>

          <section class="co-block">
            <div class="co-row">
              <h4 class="co-title"><span class="num">3</span> How should we ship it?</h4>
              <p class="co-aside">Timeline is confirmed after your pincode check</p>
            </div>
            <div class="method-list" role="radiogroup" aria-label="Choose a delivery method">
              <label class="method">
                <input type="radio" name="delivery" value="standard" checked />
                <span class="method-body">
                  <span class="method-ico" aria-hidden="true"><i class="fa-solid fa-truck-fast"></i></span>
                  <span class="method-text">
                    <strong>Standard Delivery</strong>
                    <small>Packed in cartons · Tracked</small>
                    <span
                      class="method-price {{ $summary['shipping_known'] && !$summary['shipping'] ? 'is-free' : '' }}">{{ !$summary['shipping_known'] ? 'Calculated after address' : ($summary['shipping'] > 0 ? $inr($summary['shipping']) : 'Free') }}</span>
                  </span>
                  <span class="radio-dot" aria-hidden="true"></span>
                </span>
              </label>
            </div>
            <ul class="co-trust">
              <li><i class="fa-solid fa-file-invoice" aria-hidden="true"></i> GST invoice with every order</li>
              <li><i class="fa-solid fa-box-open" aria-hidden="true"></i> Retail-ready cartons</li>
              <li><i class="fa-solid fa-location-dot" aria-hidden="true"></i> Shipped across India</li>
            </ul>
          </section>
        </div>

        <aside class="co-summary" aria-label="Order summary">
          <div class="sum-head">
            <h4>Order Summary</h4><a href="{{ route('cart') }}">Edit bag</a>
          </div>

          <div class="box price-box">
            <div class="box-head">
              <h5>In your bag <span>({{ $items->count() }} {{ Str::plural('item', $items->count()) }} ·
                  {{ $summary['count'] }} units)</span></h5>
            </div>

            <ul class="mini-list">
              @foreach ($items as $item)
                <li>
                  <span class="mini-img"><img src="{{ $item->display_image }}" alt="" width="56" height="56"
                      loading="lazy" /><b>{{ $item->quantity }}</b></span>
                  <span class="mini-text">
                    <strong>{{ $item->product->name }}</strong>
                    <small>{{ collect($item->selected_attributes)->pluck('value')->push($inr($item->price) . ' / unit')->implode(' · ') }}</small>
                  </span>
                  <span class="mini-price">{{ $inr($item->total) }}</span>
                </li>
              @endforeach
            </ul>

            @if ($summary['coupon'] > 0)
              <div class="coupon-applied">
                <span class="applied-icon"><i class="fa-solid fa-check" aria-hidden="true"></i></span>
                <div class="applied-text"><strong>{{ $summary['coupon_code'] }} applied</strong><span>You saved
                    {{ $inr($summary['coupon']) }} with this coupon</span></div>
              </div>
            @endif

            <dl class="rows">
              <div class="row">
                <dt>Total MRP</dt>
                <dd>{{ $inr($summary['total_mrp']) }}</dd>
              </div>
              @if ($summary['mrp_discount'] > 0)
                <div class="row is-green">
                  <dt>Wholesale Discount</dt>
                  <dd>−{{ $inr($summary['mrp_discount']) }}</dd>
              </div>@endif
              @foreach ($summary['addons'] as $label => $amount)
                <div class="row">
                  <dt>{{ $label }}</dt>
                  <dd>{{ $inr($amount) }}</dd>
              </div>@endforeach
              @if ($summary['coupon'] > 0)
                <div class="row is-green">
                  <dt>Coupon ({{ $summary['coupon_code'] }})</dt>
                  <dd>−{{ $inr($summary['coupon']) }}</dd>
              </div>@endif
              @if ($summary['tax'] > 0)
                <div class="row">
                  <dt>GST</dt>
                  <dd>{{ $inr($summary['tax']) }}</dd>
              </div>@endif
              <div class="row">
                <dt>Shipping Fee</dt>
                <dd>
                  {{ !$summary['shipping_known'] ? 'Calculated after address' : ($summary['shipping'] > 0 ? $inr($summary['shipping']) : 'Free') }}
                </dd>
              </div>
              <div class="row row-total">
                <dt>Total Amount<small>{{ $summary['count'] }} units · GST invoice on every order</small></dt>
                <dd>{{ $inr($summary['total']) }}</dd>
              </div>
            </dl>

            @if ($summary['saved'] > 0)
              <p class="save-chip"><i class="fa-solid fa-piggy-bank" aria-hidden="true"></i> You are saving
                {{ $inr($summary['saved']) }} on this order
            </p>@endif

            <button type="button" class="btn btn-black place-btn js-continue">Continue to Payment <i
                class="fa-solid fa-arrow-right-long" aria-hidden="true"></i></button>
            <p class="terms-note">By continuing, you agree to our <a
                href="{{ route('page.show', 'terms-conditions') }}">Terms</a> and <a
                href="{{ route('page.show', 'privacy-policy') }}">Privacy Policy</a>.</p>
            <ul class="pay-methods" aria-label="Accepted payment methods">
              <li title="Visa"><i class="fa-brands fa-cc-visa" aria-hidden="true"></i></li>
              <li title="Mastercard"><i class="fa-brands fa-cc-mastercard" aria-hidden="true"></i></li>
              <li title="UPI"><i class="fa-solid fa-mobile-screen-button" aria-hidden="true"></i></li>
              <li title="Net Banking"><i class="fa-solid fa-building-columns" aria-hidden="true"></i></li>
            </ul>
          </div>

          @if ($general->whatsapp_url)
            <a href="{{ $general->whatsapp_url }}" target="_blank" rel="noopener" class="co-help"><i
                class="fa-brands fa-whatsapp" aria-hidden="true"></i><span>Need a bigger quantity? <b>Talk to our
                  team</b></span><i class="fa-solid fa-arrow-right-long go" aria-hidden="true"></i></a>
          @endif
        </aside>
      </form>

      <div class="co-bar">
        <div class="bar-total"><span>Total</span><strong>{{ $inr($summary['total']) }}</strong></div>
        <button type="button" class="btn btn-black js-continue">Continue to Payment <i
            class="fa-solid fa-arrow-right-long" aria-hidden="true"></i></button>
      </div>
    </div>
  </section>
@endsection

@push('scripts')

  <script>
    $(window).on("load", function () {
      setInterval(function () { $("header").addClass("header-fixed"); }, 100);
    });

    $(function () {
      var loggedIn = @json((bool) $customer);
      var token = "{{ csrf_token() }}";

      function send(url, data, then) {
        data._token = token;
        $.ajax({ url: url, method: "POST", data: data, headers: { Accept: "application/json" } })
          .done(then)
          .fail(function (x) {
            var errors = x.responseJSON && x.responseJSON.errors;
            showToast("Check your details", errors ? Object.values(errors)[0][0] : "Please try again.", "error");
          });
      }

      function collect(card) {
        var data = {};
        card.find("[data-field]").each(function () { data[$(this).data("field")] = $.trim($(this).val()); });
        data.address_type = card.find(".type-chip input:checked").val();
        data.address_line_2 = [data.address_line_2, data.landmark].filter(Boolean).join(", ");
        delete data.landmark;
        data.name = data.name || $.trim($("#cName").val());
        data.phone = data.phone || $.trim($("#cPhone").val());
        data.email = $.trim($("#cEmail").val());
        return data;
      }

      function loadCities(state) {
        var city = state.closest(".fields").find(".js-city");
        if (!state.val()) return;
        $.get("{{ url('states') }}/" + state.val() + "/cities", function (list) {
          city.html('<option value="">Select city</option>');
          $.each(list, function (i, c) { city.append(new Option(c.name, c.id)); });
          city.val(city.data("selected"));
          if ($.fn.niceSelect) city.niceSelect("update");
        });
      }

      $(".js-state").on("change", function () { loadCities($(this)); }).each(function () { loadCities($(this)); });

      $("#gstToggle").on("change", function () { $(".gst-fields").toggle(this.checked); }).trigger("change");

      $(".addr-radio[value!='new']").on("change", function () {
        send("{{ route('checkout.change-default-address') }}", { address_id: this.value }, function () { location.reload(); });
      });

      $(".js-save").on("click", function () {
        var card = $(this).closest(".addr-card");
        var data = collect(card);
        data._method = "PUT";
        data.is_default = card.find(".js-default").is(":checked") ? 1 : 0;
        send("{{ url('address') }}/" + card.data("id"), data, function () { location.reload(); });
      });

      $("#checkoutForm").on("submit", function (e) { e.preventDefault(); });

      $(".js-continue").on("click", function () {
        var next = function () { window.location = "{{ route('payment') }}"; };
        var isNew = $("#addrNew").is(":checked");

        if (loggedIn && !isNew) return next();

        var data = collect($(".addr-new"));
        data.business = $("#cBusiness").val();
        data.gstin = $("#gstToggle").is(":checked") ? $("#cGst").val() : "";
        send("{{ route('address.store') }}", data, next);
      });
    });
  </script>

  @if (!empty($beginCheckoutScript))
    <script>{!! $beginCheckoutScript !!}</script>
  @endif

@endpush