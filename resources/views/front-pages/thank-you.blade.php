@extends('layouts.app')
@section('title', 'Thank You for Your Order | Mobile Accessories & Mobile Covers')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/other/other.css') }}">
@endpush

@section('content')
  @php
    $inr = fn($n) => '₹' . number_format($n, fmod(round($n, 2), 1) ? 2 : 0);

    $units = $order->items->sum('quantity');

    $totalMrp = $order->items->sum(function ($i) {
      $mrp = (float) ($i->priceVariant->mrp ?? $i->product->mrp ?? 0);
      return (max($mrp, (float) $i->price) + $i->addons->sum('price')) * $i->quantity;
    });

    $discounts = max(0, $totalMrp - $order->items->sum('total')) + (float) $order->discount;

    $isCod = $order->payment_method === 'cod';
    $isPaid = $order->payment_status === 'paid';
    $payLabel = $isPaid ? 'Paid Online' : ($isCod ? 'Cash on Delivery' : 'Payment Pending');
  @endphp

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
              Your order details will be sent to {{ $order->customer_email }}. We will pack your
              order in retail-ready cartons and ship it with tracking.
            </p>
          </div>

          <ul class="order-meta">
            <li><span>Order ID</span><strong>#{{ $order->order_number }}</strong></li>
            <li><span>Date</span><strong>{{ $order->created_at->format('d M Y') }}</strong></li>
            <li><span>Payment</span><strong>{{ $payLabel }}</strong></li>
            <li><span>Units</span><strong>{{ $units }} {{ Str::plural('Unit', $units) }}</strong></li>
          </ul>

          <div class="btn-grp">
            <a href="{{ route('user.dashboard.index') }}" id="trackBtn" class="btn btn-black">
              <i class="fa-solid fa-box" aria-hidden="true"></i> Track Order
            </a>
            <a href="{{ route('products') }}" id="shopBtn" class="btn btn-outline-black">
              <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i> Continue Shopping
            </a>
          </div>
        </div>

        <!-- RIGHT -->
        <div class="order-summary">
          <ul class="order-items">
            @foreach ($order->items as $item)
              <li>
                <img class="thumb" src="{{ $item->display_image }}" alt="{{ $item->product_name }}" width="48" height="48"
                  loading="lazy" />
                <div class="info">
                  <h4>{{ $item->product_name }}</h4>
                  <p>{{ $item->quantity }} {{ Str::plural('unit', $item->quantity) }} ×
                    {{ $inr($item->price + $item->addons->sum('price')) }}</p>
                </div>
                <span class="price">{{ $inr($item->total) }}</span>
              </li>
            @endforeach
          </ul>

          <ul class="order-totals">
            <li><span>Total MRP</span><strong>{{ $inr($totalMrp) }}</strong></li>
            @if ($discounts > 0)
              <li><span>Discounts{{ $order->coupon_code ? ' (incl. ' . $order->coupon_code . ')' : '' }}</span><strong
                  class="is-green">−{{ $inr($discounts) }}</strong></li>
            @endif
            @if ($order->tax_amount > 0 && !$order->tax_inclusive)
              <li><span>GST</span><strong>{{ $inr($order->tax_amount) }}</strong></li>
            @endif
            <li>
              <span>Shipping</span>
              @if ($order->shipping_charge > 0)
                <strong>{{ $inr($order->shipping_charge) }}</strong>
              @else
                <strong class="is-green">Free</strong>
              @endif
            </li>
            <li class="grand">
              <span>{{ $isPaid ? 'Total Paid' : 'Total Payable' }}</span><strong>{{ $inr($order->grand_total) }}</strong>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </section>
@endsection

@push('scripts')
  <script>
    $(window).on("load", function () {
      setInterval(function () { $("header").addClass("header-fixed"); }, 100);
    });
  </script>

  @if (!empty($purchaseScript))
    <script>
      {!! $purchaseScript !!}
    </script>
  @endif

@endpush