@extends('layouts.app')
@section('title', 'Thank You for Your Order | Orizaa in Style')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/other/other.css') }}">
@endpush

@php
  $isCod = $order->payment_method === 'cod';
  $isPaid = $order->payment_status === 'paid';

  $paymentLabel = $isCod ? 'Cash on Delivery' : ($isPaid ? 'Paid Online' : 'Payment Pending');
  $totalLabel = ($isCod || !$isPaid) ? 'Total Payable' : 'Total Paid';

  $gstOn = (float) $order->tax_amount > 0;
  $gstInclusive = $gstOn && $order->tax_inclusive;
@endphp

@section('content')

  <section class="comman-banner order-success">
    <div class="container">
      <div class="success-card">
        <div class="success-icon">
          <svg viewBox="0 0 52 52" aria-hidden="true">
            <circle class="ring" cx="26" cy="26" r="24" fill="none" />
            <path class="tick" fill="none" d="M15 27l7.5 7.5L37 19" />
          </svg>
          <i class="dot d1"></i><i class="dot d2"></i><i class="dot d3"></i>
          <i class="dot d4"></i><i class="dot d5"></i><i class="dot d6"></i>
        </div>

        <span class="status">Order Confirmed</span>
        <h1>Thank You for Choosing Orizaa</h1>
        <p class="msg">
          Your order has been placed successfully. We have sent the
          confirmation to your email, and your Chikankari pieces will be
          packed with care.
        </p>

        <ul class="order-meta">
          <li><span>Order ID</span><strong>#{{ $order->order_number }}</strong></li>
          <li><span>Date</span><strong>{{ $order->created_at->format('d M Y') }}</strong></li>
          <li><span>Payment</span><strong>{{ $paymentLabel }}</strong></li>
          <li id="etaMeta" style="display:none"><span>Delivery by</span><strong id="etaDate"></strong></li>
        </ul>

        <div class="order-summary">
          <ul class="order-items">
            @foreach ($order->items as $item)
              @php
                $parts = collect($item->selected_attributes ?? [])->pluck('value')->filter()->values()->all();
                foreach ($item->addons as $addon) {
                  if ($addon->detail) {
                    $parts[] = $addon->detail;
                  }
                }
                $parts[] = 'Qty ' . $item->quantity;
                $img = $item->display_image ?: asset('assets/images/logo2.png');
                $name = $item->product_name ?: ($item->product->name ?? 'Product');
              @endphp
              <li>
                <img class="thumb" src="{{ $img }}" alt="{{ $name }}" width="52" height="69" loading="lazy" />
                <div class="info">
                  <h4>{{ $name }}</h4>
                  <p>{{ implode(' · ', $parts) }}</p>
                </div>
                <span class="price">₹{{ number_format($item->total) }}</span>
              </li>
            @endforeach
          </ul>

          <ul class="order-totals">
            <li>
              <span>Subtotal</span>
              <strong>₹{{ number_format($order->subtotal) }}</strong>
            </li>
            @if ((float) $order->discount > 0)
              <li>
                <span>Coupon{{ $order->coupon_code ? ' (' . $order->coupon_code . ')' : '' }}</span>
                <strong class="is-green">−₹{{ number_format($order->discount) }}</strong>
              </li>
            @endif
            @if ($gstOn)
              <li>
                <span>GST{{ $gstInclusive ? ' (included)' : '' }}</span>
                <strong>{{ $gstInclusive ? '' : '+' }}₹{{ number_format($order->tax_amount, 2) }}</strong>
              </li>
            @endif
            @if ((float) $order->shipping_charge > 0)
              <li>
                <span>Shipping</span>
                <strong>+₹{{ number_format($order->shipping_charge) }}</strong>
              </li>
            @endif
            <li class="grand">
              <span>{{ $totalLabel }}</span>
              <strong>₹{{ number_format($order->grand_total) }}</strong>
            </li>
          </ul>
        </div>

        <div class="btn-grp">
          <a href="{{ route('user.dashboard.index') }}" id="trackBtn" class="btn btn-primary">
            <i class="fa-solid fa-box" aria-hidden="true"></i> Track My
            Order
          </a>
          <a href="{{ route('products') }}" id="shopBtn" class="btn btn-outline-primary">
            <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
            Continue Shopping
          </a>
        </div>
      </div>
    </div>
  </section>

@endsection

@push('scripts')
  @if (!empty($purchaseScript))
    {!! $purchaseScript !!}
  @endif

  <script>
    $(function () {
      var pin = @json($order->pincode);
      if (!/^\d{6}$/.test(pin || "")) return;

      $.getJSON("{{ route('pincode.check') }}", { pincode: pin }).done(function (r) {
        if (r.status && r.eta_date) {
          $("#etaDate").text(r.eta_date);
          $("#etaMeta").show();
        }
      });
    });
  </script>
@endpush