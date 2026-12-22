@extends('layouts.app')
@section('title', 'Dashboard | Orizaa in Style')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/dashboard/dashboard.css') }}">
  <style>
    /* select fields inside .form-group (floating label sits above, always) */
    .dash-secA .form-group select { width: 100%; height: 100%; min-height: 52px; padding: 18px 14px 6px; border: 1px solid #ddd; border-radius: 6px; background: #fff; font: inherit; }
    .dash-secA .form-group.has-select label { top: 6px; transform: none; font-size: 11px; pointer-events: none; }
    .dash-secA .form-group .error:not(:empty) { display: block; color: #c62828; font-size: 12px; margin-top: 4px; }
    .dash-secA .track-error { color: #c62828; margin-top: 12px; }
    .dash-secA .addr-empty { padding: 20px 0; color: #777; }
  </style>
@endpush

@php
  $avatarUrl = $customer->avatar
    ? (str_starts_with($customer->avatar, 'http') ? $customer->avatar : asset('storage/' . $customer->avatar))
    : null;
  $initial = Str::upper(Str::substr($customer->name ?: 'U', 0, 1));
  $firstName = Str::of($customer->name)->trim()->before(' ');
  $placeholder = asset('assets/images/logo2.png');
  $activeStatuses = ['new', 'pending', 'processing', 'shipped', 'ndr'];

  $payLabel = fn($o) => $o->payment_method === 'cod'
    ? 'Cash on Delivery'
    : ($o->payment_status === 'paid' ? 'Paid Online' : 'Payment Pending');

  $itemName = fn($i) => $i->product_name ?: ($i->product->name ?? 'Product');
  $itemImg = fn($i) => $i->display_image ?: $placeholder;
  $itemMeta = fn($i) => collect($i->selected_attributes ?? [])->pluck('value')->filter()->push('Qty ' . $i->quantity)->implode(' · ');
  $trackUrl = fn($o) => route('user.dashboard.index', ['track' => $o->order_number]) . '#tab-2';

  // Track Order steps: [label, icon, statuses that mark the step]
  $stepDefs = [
    ['Order Placed', 'fa-receipt', ['new', 'pending']],
    ['Processing', 'fa-box', ['processing']],
    ['Shipped', 'fa-truck-fast', ['shipped']],
    ['Delivered', 'fa-house', ['delivered']],
  ];
  $stepRank = ['new' => 0, 'pending' => 0, 'processing' => 1, 'shipped' => 2, 'ndr' => 2, 'delivered' => 3];
  $typeLabels = ['home' => 'Home', 'office' => 'Work', 'other' => 'Other'];
@endphp

@section('content')

  <section class="dash-secA">
    <div class="container">
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        <span class="current">My Account</span>
      </nav>

      <div class="dash-layout">
        <!-- ===== User card ===== -->
        <div class="user-card">
          @if ($avatarUrl)
            <span class="avatar"><img src="{{ $avatarUrl }}" alt="{{ $customer->name }}" /></span>
          @else
            <span class="avatar">{{ $initial }}</span>
          @endif
          <div class="meta">
            <h4>{{ $customer->name }}</h4>
            <p>{{ $customer->email }}</p>
          </div>
        </div>

        <!-- ===== Tab nav ===== -->
        <ul class="tab-nav">
          <li data-tab="1" class="active">
            <i class="fa-solid fa-table-columns" aria-hidden="true"></i>
            Dashboard
          </li>
          <li data-tab="2">
            <i class="fa-solid fa-truck-fast" aria-hidden="true"></i>
            Track Order
          </li>
          <li data-tab="3">
            <i class="fa-solid fa-box-open" aria-hidden="true"></i>
            My Orders
            @if ($orders->total() > 0)
              <span class="count">{{ $orders->total() }}</span>
            @endif
          </li>
          <li data-tab="4">
            <i class="fa-regular fa-heart" aria-hidden="true"></i>
            My Wishlist
            <span class="count">{{ $wishlist->count() }}</span>
          </li>
          <li data-tab="5">
            <i class="fa-regular fa-user" aria-hidden="true"></i>
            My Profile
          </li>
        </ul>

        <!-- ===== Tab content ===== -->
        <div class="tab-nav-content">

          <!-- ========== TAB 1: DASHBOARD ========== -->
          <div class="tabs active" data-tab="1">
            <div class="welcome">
              <div class="welcome-text">
                <small class="welcome-tag">Orizaa Member since {{ $customer->created_at->format('M Y') }}</small>
                <h2>Welcome back, {{ $firstName }}!</h2>
                <p>
                  Track your orders, keep your favourite Chikankari styles
                  close and update your details in one place.
                </p>
              </div>
              <a href="{{ route('products') }}" class="btn btn-primary">
                Continue Shopping
                <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i>
              </a>
            </div>

            <div class="stat-grid">
              <div class="stat-card">
                <span class="stat-icon"><i class="fa-solid fa-box-open" aria-hidden="true"></i></span>
                <div><strong>{{ $stats['total'] }}</strong><span>Total Orders</span></div>
              </div>
              <div class="stat-card">
                <span class="stat-icon"><i class="fa-solid fa-truck-fast" aria-hidden="true"></i></span>
                <div><strong>{{ $stats['active'] }}</strong><span>In Progress</span></div>
              </div>
              <div class="stat-card">
                <span class="stat-icon"><i class="fa-solid fa-circle-check" aria-hidden="true"></i></span>
                <div><strong>{{ $stats['delivered'] }}</strong><span>Delivered</span></div>
              </div>
              <div class="stat-card">
                <span class="stat-icon"><i class="fa-solid fa-rotate-left" aria-hidden="true"></i></span>
                <div><strong>{{ $stats['closed'] }}</strong><span>Cancelled / Returned</span></div>
              </div>
            </div>

            <div class="dash-panel">
              <div class="panel-head">
                <h3>
                  <i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i>
                  Recent Orders
                </h3>
                @if ($recentOrders->isNotEmpty())
                  <a href="javascript:void(0);" class="panel-link go-tab" data-go="3">
                    View all orders
                    <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i>
                  </a>
                @endif
              </div>

              @if ($recentOrders->isEmpty())
                <div class="empty-state">
                  <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
                  <h4>No orders yet</h4>
                  <p>When you place an order it will show up here.</p>
                  <a href="{{ route('products') }}" class="btn btn-primary">Start Shopping</a>
                </div>
              @else
                <div class="recent-list">
                  @foreach ($recentOrders as $o)
                    @php
                      $first = $o->items->first();
                      $more = $o->items->count() - 1;
                      [$sLabel, $sClass] = $statusMeta[$o->status] ?? [Str::headline($o->status), 'processing'];
                    @endphp
                    <div class="recent-item">
                      <span class="thumb">
                        <img src="{{ $first ? $itemImg($first) : $placeholder }}" alt="" loading="lazy" />
                      </span>
                      <div class="info">
                        <h4>
                          {{ $first ? $itemName($first) : 'Order' }}{{ $more > 0 ? ' + ' . $more . ' more ' . Str::plural('item', $more) : '' }}
                        </h4>
                        <p>Order #{{ $o->order_number }} · {{ $o->created_at->format('d M Y') }}</p>
                      </div>
                      <strong class="amount">₹{{ number_format($o->grand_total) }}</strong>
                      <span class="status {{ $sClass }}">{{ $sLabel }}</span>
                      @if (in_array($o->status, $activeStatuses))
                        <a href="{{ $trackUrl($o) }}" class="btn btn-outline-primary btn-sm">Track</a>
                      @else
                        <a href="javascript:void(0);" class="btn btn-outline-primary btn-sm go-tab" data-go="3">View</a>
                      @endif
                    </div>
                  @endforeach
                </div>
              @endif
            </div>
          </div>

          <!-- ========== TAB 2: TRACK ORDER ========== -->
          <div class="tabs" data-tab="2">
            <div class="dash-panel">
              <div class="panel-head">
                <h3>
                  <i class="fa-solid fa-magnifying-glass-location" aria-hidden="true"></i>
                  Track Your Order
                </h3>
              </div>

              <form class="form track-form" action="{{ route('user.dashboard.index') }}" method="get">
                <div class="form-group">
                  <input type="text" id="tr-id" name="track" value="{{ request('track') }}" placeholder=" " required />
                  <label for="tr-id">Order ID</label>
                  <span class="error"></span>
                </div>
                <div class="form-group">
                  <input type="tel" id="tr-phone" name="phone" value="{{ request('phone') }}" placeholder=" " />
                  <label for="tr-phone">Mobile number (optional)</label>
                  <span class="error"></span>
                </div>
                <button type="submit" class="btn btn-primary">
                  Track Order
                </button>
              </form>

              @if ($trackError)
                <p class="track-error"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i> {{ $trackError }}</p>
              @endif
            </div>

            @if ($trackOrder)
              @php
                $t = $trackOrder;
                $tHist = $t->statusHistory->sortBy('created_at')->values();
                $tBad = in_array($t->status, ['cancelled', 'rto']);
                $tFinal = $tBad || $t->status === 'delivered';
                $tRank = $tBad
                  ? max(array_merge([0], $tHist->map(fn($h) => $stepRank[$h->status] ?? 0)->all()))
                  : ($stepRank[$t->status] ?? 0);
                [$tLabel, $tClass] = $statusMeta[$t->status] ?? [Str::headline($t->status), 'processing'];
                $tAwb = $t->awb_number ?? $t->tracking_number ?? null;
                $tQty = $t->items->sum('quantity');
              @endphp
              <div class="dash-panel shipment">
                <div class="ship-top">
                  <div>
                    <h4>Order #{{ $t->order_number }}</h4>
                    <p>Placed on {{ $t->created_at->format('d M Y') }} · {{ $tQty }} {{ Str::plural('item', $tQty) }} · ₹{{ number_format($t->grand_total) }}</p>
                  </div>
                  <span class="status {{ $tClass }}">{{ $tLabel }}</span>
                </div>

                <div class="ship-meta">
                  <div>
                    <small>Courier Partner</small><strong>{{ $t->courier->name ?? 'Not assigned yet' }}</strong>
                  </div>
                  <div>
                    <small>Tracking ID (AWB)</small><strong>{{ $tAwb ?: '—' }}</strong>
                  </div>
                  <div>
                    <small>Payment</small><strong>{{ $payLabel($t) }}</strong>
                  </div>
                  <div>
                    <small>Delivering to</small><strong>{{ $t->city?->name }}{{ $t->city && $t->state ? ', ' : '' }}{{ $t->state?->name }}</strong>
                  </div>
                </div>

                <ul class="track-steps">
                  @foreach ($stepDefs as $i => [$stLabel, $stIcon, $stStatuses])
                    @php
                      $stState = $tBad
                        ? ($i <= $tRank ? 'done' : '')
                        : (($i < $tRank || $t->status === 'delivered') ? 'done' : ($i === $tRank ? 'current' : ''));
                      $stTime = $tHist->first(fn($h) => in_array($h->status, $stStatuses))?->created_at
                        ?? ($i === 0 ? $t->created_at : null);
                    @endphp
                    <li class="{{ $stState }}">
                      <span class="dot"><i class="fa-solid {{ $stIcon }}" aria-hidden="true"></i></span>
                      <h5>{{ $stLabel }}</h5>
                      @if ($stTime && $stState)
                        <span class="time">{{ $stTime->format('d M, h:i A') }}</span>
                      @endif
                    </li>
                  @endforeach
                  @if ($tBad)
                    <li class="cancel">
                      <span class="dot"><i class="fa-solid fa-xmark" aria-hidden="true"></i></span>
                      <h5>{{ $tLabel }}</h5>
                      @if ($tHist->last())
                        <span class="time">{{ $tHist->last()->created_at->format('d M, h:i A') }}</span>
                      @endif
                    </li>
                  @endif
                </ul>

                @if ($tHist->isNotEmpty())
                  <div class="ship-log">
                    <h5 class="od-title">Delivery Updates</h5>
                    <ul class="timeline">
                      @foreach ($tHist->reverse()->values() as $h)
                        @php
                          $hMeta = $statusMeta[$h->status] ?? [Str::headline($h->status), 'processing'];
                          $isBad = in_array($h->status, ['cancelled', 'ndr', 'rto']);
                          $isCurrent = $loop->first && !$tFinal && !$isBad;
                          $liClass = $isBad ? 'cancel' : ($isCurrent ? 'current' : 'done');
                        @endphp
                        <li class="{{ $liClass }}">
                          <span class="dot">
                            @if ($isBad)
                              <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                            @elseif (!$isCurrent)
                              <i class="fa-solid fa-check" aria-hidden="true"></i>
                            @endif
                          </span>
                          <h5>{{ $hMeta[0] }}</h5>
                          @if ($h->remarks)
                            <p>{{ $h->remarks }}</p>
                          @endif
                          <span class="time">{{ $h->created_at->format('d M Y, h:i A') }}</span>
                        </li>
                      @endforeach
                    </ul>
                  </div>
                @endif
              </div>
            @elseif (!$trackError)
              <div class="dash-panel">
                <div class="empty-state">
                  <i class="fa-solid fa-truck-fast" aria-hidden="true"></i>
                  <h4>No orders to track yet</h4>
                  <p>Once you place an order, you can follow it here.</p>
                  <a href="{{ route('products') }}" class="btn btn-primary">Start Shopping</a>
                </div>
              </div>
            @endif
          </div>

          <!-- ========== TAB 3: MY ORDERS ========== -->
          <div class="tabs" data-tab="3">
            <div class="dash-panel">
              <div class="panel-head">
                <h3>
                  <i class="fa-solid fa-box-open" aria-hidden="true"></i>
                  My Orders
                </h3>
              </div>

              @if ($orders->isEmpty())
                <div class="empty-state">
                  <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
                  <h4>No orders yet</h4>
                  <p>When you place an order it will show up here.</p>
                  <a href="{{ route('products') }}" class="btn btn-primary">Start Shopping</a>
                </div>
              @else
                <form class="form orders-bar" action="#" method="get">
                  <div class="form-group has-icon search-icon">
                    <input type="text" id="od-search" name="q" placeholder=" " />
                    <label for="od-search">Search by order ID or product</label>
                  </div>
                </form>

                @foreach ($orders as $o)
                  @php
                    [$sLabel, $sClass] = $statusMeta[$o->status] ?? [Str::headline($o->status), 'processing'];
                    $isActive = in_array($o->status, $activeStatuses);
                    $isFinal = in_array($o->status, ['delivered', 'cancelled', 'rto']);
                    $history = $o->statusHistory->sortBy('created_at')->values();
                    $gstIncl = $o->tax_inclusive;
                    $totalLabel = $o->status === 'cancelled' ? 'Order total' : (($o->payment_method === 'cod' || $o->payment_status !== 'paid') ? 'Total payable' : 'Total paid');
                    $awb = $o->awb_number ?? $o->tracking_number ?? null;
                  @endphp
                  <div class="order-card">
                    <div class="order-head">
                      <div class="oh-id">
                        <strong>#{{ $o->order_number }}</strong>
                        <span>Placed on {{ $o->created_at->format('d M Y') }}</span>
                      </div>
                      <div class="oh-total">
                        <small>Total</small><b>₹{{ number_format($o->grand_total) }}</b>
                      </div>
                      <div class="oh-status">
                        <span class="status {{ $sClass }}">{{ $sLabel }}</span>
                      </div>
                      <button type="button" class="order-toggle" aria-label="Show order details">
                        <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
                      </button>
                    </div>

                    <div class="order-detail">
                      <div class="od-grid">
                        <div>
                          <h5 class="od-title">Items in this order</h5>
                          <div class="od-items">
                            @foreach ($o->items as $item)
                              <div class="od-item">
                                <span class="thumb"><img src="{{ $itemImg($item) }}" alt="" loading="lazy" /></span>
                                <div class="od-name">
                                  <h4>{{ $itemName($item) }}</h4>
                                  <p>{{ $itemMeta($item) }}</p>
                                </div>
                                <strong>₹{{ number_format($item->total) }}</strong>
                              </div>
                            @endforeach
                          </div>

                          <h5 class="od-title">Price details</h5>
                          <div class="od-summary">
                            <p><span>Subtotal</span><span>₹{{ number_format($o->subtotal) }}</span></p>
                            @if ((float) $o->discount > 0)
                              <p>
                                <span>Coupon{{ $o->coupon_code ? ' (' . $o->coupon_code . ')' : '' }}</span>
                                <span class="green">− ₹{{ number_format($o->discount) }}</span>
                              </p>
                            @endif
                            @if ((float) $o->tax_amount > 0)
                              <p>
                                <span>GST{{ $gstIncl ? ' (included)' : '' }}</span>
                                <span>{{ $gstIncl ? '' : '+ ' }}₹{{ number_format($o->tax_amount, 2) }}</span>
                              </p>
                            @endif
                            <p>
                              <span>Shipping</span>
                              @if ((float) $o->shipping_charge > 0)
                                <span>+ ₹{{ number_format($o->shipping_charge) }}</span>
                              @else
                                <span class="green">Free</span>
                              @endif
                            </p>
                            <p class="total">
                              <span>{{ $totalLabel }}</span><span>₹{{ number_format($o->grand_total) }}</span>
                            </p>
                          </div>
                        </div>

                        <div>
                          <h5 class="od-title">Order progress</h5>
                          <ul class="timeline">
                            @foreach ($history as $h)
                              @php
                                $hMeta = $statusMeta[$h->status] ?? [Str::headline($h->status), 'processing'];
                                $isBad = in_array($h->status, ['cancelled', 'ndr', 'rto']);
                                $isCurrent = $loop->last && !$isFinal && !$isBad;
                                $liClass = $isBad ? 'cancel' : ($isCurrent ? 'current' : 'done');
                              @endphp
                              <li class="{{ $liClass }}">
                                <span class="dot">
                                  @if ($isBad)
                                    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                                  @elseif (!$isCurrent)
                                    <i class="fa-solid fa-check" aria-hidden="true"></i>
                                  @endif
                                </span>
                                <h5>{{ $hMeta[0] }}</h5>
                                @if ($h->remarks)
                                  <p>{{ $h->remarks }}</p>
                                @endif
                                <span class="time">{{ $h->created_at->format('d M, h:i A') }}</span>
                              </li>
                            @endforeach
                          </ul>
                        </div>
                      </div>

                      <div class="od-info">
                        <div class="od-box">
                          <h5 class="od-title">Delivery address</h5>
                          <p>
                            <b>{{ $o->customer_name }}</b><br />
                            {{ $o->address_line_1 }}{{ $o->address_line_2 ? ', ' . $o->address_line_2 : '' }}<br />
                            {{ $o->city?->name }}{{ $o->city && $o->state ? ', ' : '' }}{{ $o->state?->name }} -
                            {{ $o->pincode }}<br />
                            Mobile: +91 {{ $o->customer_phone }}
                          </p>
                        </div>
                        <div class="od-box">
                          <h5 class="od-title">Payment</h5>
                          <p>
                            <b>{{ $payLabel($o) }}</b>
                            @if ($o->razorpay_payment_id)
                              <br />Transaction ID: {{ $o->razorpay_payment_id }}
                            @endif
                            <br />Amount: ₹{{ number_format($o->grand_total) }}
                          </p>
                        </div>
                        <div class="od-box">
                          <h5 class="od-title">Shipment</h5>
                          <p>
                            @if ($o->courier)
                              <b>{{ $o->courier->name }}</b>
                              @if ($awb)
                                <br />AWB: {{ $awb }}
                              @endif
                            @else
                              <b>Not shipped yet</b><br />Tracking details will appear here once dispatched.
                            @endif
                          </p>
                        </div>
                      </div>

                      <div class="od-actions">
                        @if ($isActive)
                          <a href="{{ $trackUrl($o) }}" class="btn btn-primary btn-sm">
                            <i class="fa-solid fa-truck-fast" aria-hidden="true"></i> Track Order
                          </a>
                        @endif
                        @if ($o->invoice)
                          <a href="{{ route('account.orders.invoice', $o) }}" class="btn btn-outline-primary btn-sm">
                            <i class="fa-solid fa-file-invoice" aria-hidden="true"></i> Download Invoice
                          </a>
                        @endif
                        <a href="{{ route('contact') }}" class="btn btn-outline-primary btn-sm">
                          <i class="fa-solid fa-headset" aria-hidden="true"></i> Need Help?
                        </a>
                      </div>
                    </div>
                  </div>
                @endforeach

                @if ($orders->hasPages())
                  <div class="od-actions" style="justify-content:center;margin-top:20px">
                    @if (!$orders->onFirstPage())
                      <a href="{{ $orders->previousPageUrl() }}#tab-3" class="btn btn-outline-primary btn-sm">
                        <i class="fa-solid fa-arrow-left-long" aria-hidden="true"></i> Newer
                      </a>
                    @endif
                    <span class="muted" style="align-self:center">Page {{ $orders->currentPage() }} of
                      {{ $orders->lastPage() }}</span>
                    @if ($orders->hasMorePages())
                      <a href="{{ $orders->nextPageUrl() }}#tab-3" class="btn btn-outline-primary btn-sm">
                        Older <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i>
                      </a>
                    @endif
                  </div>
                @endif
              @endif
            </div>
          </div>

          <!-- ========== TAB 4: WISHLIST ========== -->
          <div class="tabs" data-tab="4">
            <div class="dash-panel">
              <div class="panel-head">
                <h3>
                  <i class="fa-regular fa-heart" aria-hidden="true"></i>
                  My Wishlist
                  <span class="muted wish-count">({{ $wishlist->count() }} {{ Str::plural('item', $wishlist->count()) }})</span>
                </h3>
              </div>

              @if ($wishlist->isNotEmpty())
                <div class="wish-grid">
                  @foreach ($wishlist as $w)
                    @php
                      $p = $w->product;
                      $pUrl = route('product.show', $p->slug ?: $p->id);
                      $pPct = $p->discount_percent;
                      $pIn = $p->stock > 0;
                      $pOpts = $p->variants->where('status', true)->isNotEmpty();
                      $pCat = $p->subcategory?->name ?? $p->category?->name;
                    @endphp
                    <article class="wish-card {{ $pIn ? '' : 'out' }}" data-product="{{ $p->id }}">
                      <button type="button" class="wish-remove" aria-label="Remove from wishlist">
                        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                      </button>
                      <a href="{{ $pUrl }}" class="wish-image">
                        <img src="{{ $p->display_image }}" alt="{{ $p->name }}" loading="lazy" />
                        @if ($pPct > 0)
                          <span class="badge">-{{ $pPct }}%</span>
                        @endif
                      </a>
                      <div class="wish-info">
                        @if ($pCat)
                          <span class="cat">{{ $pCat }}</span>
                        @endif
                        <h4><a href="{{ $pUrl }}">{{ $p->name }}</a></h4>
                        <div class="wish-price">
                          <strong>₹{{ number_format($p->price) }}</strong>
                          @if ($pPct > 0)
                            <del>₹{{ number_format($p->mrp) }}</del><span class="save">Save ₹{{ number_format($p->mrp - $p->price) }}</span>
                          @endif
                        </div>
                        @if ($pIn)
                          <span class="stock in"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> In Stock</span>
                        @else
                          <span class="stock"><i class="fa-solid fa-circle-xmark" aria-hidden="true"></i> Out of Stock</span>
                        @endif
                        <div class="wish-cta">
                          @if (!$pIn)
                            <button type="button" class="btn btn-primary btn-sm" disabled>
                              <i class="fa-regular fa-bell" aria-hidden="true"></i> Notify Me
                            </button>
                          @elseif ($pOpts)
                            <a href="{{ $pUrl }}" class="btn btn-primary btn-sm">
                              <i class="fa-solid fa-sliders" aria-hidden="true"></i> Select Options
                            </a>
                          @else
                            <button type="button" class="btn btn-primary btn-sm wish-add" data-id="{{ $p->id }}"
                              data-qty="{{ max(1, (int) $p->min_qty) }}">
                              <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i> Add to Bag
                            </button>
                          @endif
                          <a href="{{ $pUrl }}" class="btn btn-outline-primary btn-sm">View</a>
                        </div>
                      </div>
                    </article>
                  @endforeach
                </div>
              @endif

              <!-- Empty state: server shows it when empty, JS shows it after the last item is removed -->
              <div class="empty-state wish-empty" @if ($wishlist->isEmpty()) style="display:block" @endif>
                <i class="fa-regular fa-heart" aria-hidden="true"></i>
                <h4>Your wishlist is empty</h4>
                <p>
                  Save the Chikankari styles you love and find them here.
                </p>
                <a href="{{ route('products') }}" class="btn btn-primary">Explore Collection</a>
              </div>
            </div>
          </div>

          <!-- ========== TAB 5: MY PROFILE ========== -->
          <div class="tabs" data-tab="5">
            <!-- Personal details -->
            <div class="dash-panel">
              <div class="panel-head">
                <h3>
                  <i class="fa-regular fa-user" aria-hidden="true"></i>
                  Personal Details
                </h3>
                <button type="button" class="btn btn-outline-primary btn-sm edit-toggle">
                  <span class="t-edit"><i class="fa-solid fa-pen" aria-hidden="true"></i>
                    Edit</span>
                  <span class="t-close"><i class="fa-solid fa-xmark" aria-hidden="true"></i>
                    Close</span>
                </button>
              </div>

              <!-- view mode -->
              <div class="view-box">
                <div class="profile-head">
                  @if ($avatarUrl)
                    <span class="avatar lg"><img src="{{ $avatarUrl }}" alt="{{ $customer->name }}" /></span>
                  @else
                    <span class="avatar lg">{{ $initial }}</span>
                  @endif
                  <div>
                    <h4>{{ $customer->name }}</h4>
                    <p>Orizaa member since {{ $customer->created_at->format('M Y') }}</p>
                  </div>
                </div>
                <div class="detail-list">
                  <div>
                    <small>Full Name</small>
                    <p>{{ $customer->name }}</p>
                  </div>
                  <div>
                    <small>Email</small>
                    <p>{{ $customer->email }}</p>
                  </div>
                  <div>
                    <small>Mobile</small>
                    <p>{{ $customer->mobile ? '+91 ' . $customer->mobile : '—' }}</p>
                  </div>
                  <div>
                    <small>Date of Birth</small>
                    <p>{{ $customer->dob ? \Carbon\Carbon::parse($customer->dob)->format('d M Y') : '—' }}</p>
                  </div>
                </div>
              </div>

              <!-- edit mode -->
              <div class="edit-box">
                <form class="form profile-form" action="{{ route('account.profile.update') }}" method="post"
                  enctype="multipart/form-data" novalidate>
                  @csrf
                  <div class="avatar-upload">
                    @if ($avatarUrl)
                      <span class="avatar lg"><img src="{{ $avatarUrl }}" alt="" id="pf-preview" /></span>
                    @else
                      <span class="avatar lg" id="pf-preview-wrap">{{ $initial }}</span>
                    @endif
                    <div>
                      <label class="btn btn-outline-primary btn-sm" for="pf-photo"><i class="fa-solid fa-camera"
                          aria-hidden="true"></i>
                        Change Photo</label>
                      <input type="file" id="pf-photo" name="avatar" accept="image/*" hidden />
                      <p>JPG or PNG, max 2 MB.</p>
                      <span class="error" data-for="avatar"></span>
                    </div>
                  </div>

                  <div class="form-grid">
                    <div class="form-group">
                      <input type="text" id="pf-name" name="name" value="{{ $customer->name }}" placeholder=" "
                        required />
                      <label for="pf-name">Full Name</label>
                      <span class="error"></span>
                    </div>
                    <div class="form-group">
                      <input type="email" id="pf-email" value="{{ $customer->email }}" placeholder=" " readonly />
                      <label for="pf-email">Email</label>
                      <span class="error"></span>
                    </div>
                    <div class="form-group">
                      <input type="tel" id="pf-mobile" name="mobile" value="{{ $customer->mobile }}" placeholder=" "
                        inputmode="numeric" required />
                      <label for="pf-mobile">Mobile Number</label>
                      <span class="error"></span>
                    </div>
                    <div class="form-group has-icon calender-icon">
                      <input type="text" id="pf-dob" name="dob"
                        value="{{ $customer->dob ? \Carbon\Carbon::parse($customer->dob)->format('d M Y') : '' }}"
                        placeholder=" " autocomplete="off" />
                      <label for="pf-dob">Date of Birth</label>
                      <span class="error"></span>
                    </div>
                  </div>

                  <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                      Save Changes
                    </button>
                    <button type="button" class="btn btn-outline-primary edit-cancel">
                      Cancel
                    </button>
                  </div>
                </form>
              </div>
            </div>

            <!-- Saved addresses -->
            <div class="dash-panel">
              <div class="panel-head">
                <h3>
                  <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                  Saved Addresses
                </h3>
                <button type="button" class="btn btn-outline-primary btn-sm addr-add">
                  <i class="fa-solid fa-plus" aria-hidden="true"></i> Add
                  New
                </button>
              </div>

              <div class="addr-list">
                @forelse ($addresses as $a)
                  @php
                    $aPayload = [
                      'id' => $a->id,
                      'name' => $a->name,
                      'phone' => $a->phone,
                      'address_line_1' => $a->address_line_1,
                      'address_line_2' => $a->address_line_2,
                      'state_id' => $a->state_id,
                      'city_id' => $a->city_id,
                      'pincode' => $a->pincode,
                      'address_type' => $a->address_type ?: 'home',
                      'is_default' => (bool) $a->is_default,
                    ];
                  @endphp
                  <div class="addr-card" data-address="{{ json_encode($aPayload) }}">
                    <span class="addr-type {{ $a->is_default ? 'default' : '' }}">
                      {{ $typeLabels[$a->address_type] ?? 'Home' }}{{ $a->is_default ? ' · Default' : '' }}
                    </span>
                    <h5>{{ $a->name }}</h5>
                    <p>
                      {{ $a->address_line_1 }}{{ $a->address_line_2 ? ', ' . $a->address_line_2 : '' }}<br />{{ $a->city?->name }}{{ $a->city && $a->state ? ', ' : '' }}{{ $a->state?->name }}
                      - {{ $a->pincode }}<br />Mobile: +91 {{ $a->phone }}
                    </p>
                    <div class="addr-actions">
                      <a href="javascript:void(0);" class="addr-edit"><i class="fa-solid fa-pen" aria-hidden="true"></i>
                        Edit</a>
                      @unless ($a->is_default)
                        <a href="javascript:void(0);" class="addr-default"><i class="fa-regular fa-star"
                            aria-hidden="true"></i> Make default</a>
                      @endunless
                      <a href="javascript:void(0);" class="remove addr-remove"><i class="fa-regular fa-trash-can"
                          aria-hidden="true"></i>
                        Remove</a>
                    </div>
                  </div>
                @empty
                  <p class="addr-empty">You have not saved any address yet.</p>
                @endforelse
              </div>

              <!-- add / edit address form -->
              <div class="addr-form">
                <h5 class="od-title" id="addr-title">Address details</h5>
                <form class="form address-form" action="{{ route('account.address.store') }}" method="post" novalidate>
                  @csrf
                  <div class="form-grid">
                    <div class="form-group">
                      <input type="text" id="ad-name" name="name" placeholder=" " required />
                      <label for="ad-name">Full Name</label>
                      <span class="error"></span>
                    </div>
                    <div class="form-group">
                      <input type="tel" id="ad-mobile" name="phone" placeholder=" " inputmode="numeric" maxlength="10"
                        required />
                      <label for="ad-mobile">Mobile Number</label>
                      <span class="error"></span>
                    </div>
                    <div class="form-group">
                      <input type="text" id="ad-pin" name="pincode" placeholder=" " inputmode="numeric" maxlength="6"
                        required />
                      <label for="ad-pin">Pincode</label>
                      <span class="error"></span>
                    </div>
                    <div class="form-group has-select">
                      <select id="ad-state" name="state_id" required>
                        <option value="">Select state</option>
                        @foreach ($states as $s)
                          <option value="{{ $s->id }}">{{ $s->name }}</option>
                        @endforeach
                      </select>
                      <label for="ad-state">State</label>
                      <span class="error"></span>
                    </div>
                    <div class="form-group has-select">
                      <select id="ad-city" name="city_id" required disabled>
                        <option value="">Select city</option>
                      </select>
                      <label for="ad-city">City</label>
                      <span class="error"></span>
                    </div>
                    <div class="form-group">
                      <input type="text" id="ad-line1" name="address_line_1" placeholder=" " required />
                      <label for="ad-line1">House / flat no., building</label>
                      <span class="error"></span>
                    </div>
                    <div class="form-group full">
                      <input type="text" id="ad-line2" name="address_line_2" placeholder=" " />
                      <label for="ad-line2">Street, area, landmark (optional)</label>
                      <span class="error"></span>
                    </div>
                  </div>

                  <div class="addr-extra">
                    <div class="type-pills">
                      <label class="pill"><input type="radio" name="address_type" value="home" checked />
                        <span>Home</span></label>
                      <label class="pill"><input type="radio" name="address_type" value="office" />
                        <span>Work</span></label>
                      <label class="pill"><input type="radio" name="address_type" value="other" />
                        <span>Other</span></label>
                    </div>
                    <label class="check"><input type="checkbox" name="is_default" value="1" />
                      <span>Make this my default address</span></label>
                  </div>

                  <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                      Save Address
                    </button>
                    <button type="button" class="btn btn-outline-primary addr-cancel">
                      Cancel
                    </button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>

        <!-- ===== Sign out ===== -->
        <a href="javascript:void(0)" class="btn btn-outline-primary logout-btn"
          onclick="document.getElementById('dashLogout').submit()">
          <i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i>
          Sign Out
        </a>
        <form id="dashLogout" action="{{ route('user.logout') }}" method="post" hidden>@csrf</form>
      </div>
    </div>
  </section>

@endsection

@push('scripts')
  <script>
    $(function () {
      var $dash = $(".dash-secA");
      var $nav = $dash.find(".tab-nav");
      var $content = $dash.find(".tab-nav-content");

      var csrf = $('meta[name="csrf-token"]').attr("content");
      var headers = { "X-CSRF-TOKEN": csrf, "Accept": "application/json" };
      var URL = {
        wishRemove: "{{ route('account.wishlist.remove', '__ID__') }}",
        cartAdd: "{{ route('cart.add') }}",
        addrStore: "{{ route('account.address.store') }}",
        addrUpdate: "{{ route('account.address.update', '__ID__') }}",
        addrDelete: "{{ route('account.address.delete', '__ID__') }}",
        cities: "{{ route('state.cities', '__ID__') }}"
      };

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
      var showErrors = function ($form, xhr) {
        $form.find(".error").text("");
        var errs = (xhr.responseJSON && xhr.responseJSON.errors) || null;
        if (!errs) return notify("error", "Error", failMessage(xhr));
        $.each(errs, function (field, msgs) {
          var $f = $form.find('[name="' + field + '"]');
          var $err = $f.closest(".form-group").find(".error");
          if (!$err.length) $err = $form.find('.error[data-for="' + field + '"]');
          $err.text(msgs[0]);
        });
        notify("error", "Please check the form", failMessage(xhr));
      };
      var reloadTab = function (n) {
        setTimeout(function () {
          window.location.hash = "#tab-" + n;
          window.location.reload();
        }, 600);
      };

      // ===== Tab activate (common JS par depend nahi) =====
      function activateTab(n) {
        var $li = $nav.children('li[data-tab="' + n + '"]');
        var $target = $content.children('.tabs[data-tab="' + n + '"]');
        if (!$li.length || !$target.length) return false;

        $li.addClass("active").siblings().removeClass("active");
        $target.addClass("active").siblings(".tabs").removeClass("active");

        // tab-nav mobile par scroll hota hai, active tab dikhao
        var el = $li.get(0);
        if (el && el.scrollIntoView && $nav.css("overflow-x") === "auto") {
          $nav.scrollLeft(el.offsetLeft - 20);
        }
        return true;
      }

      function scrollToDash() {
        $("html, body").animate({ scrollTop: $dash.offset().top - 150 }, 300);
      }

      // ===== Hash se tab kholna (dashboard.html#tab-1 ... #tab-5) =====
      function openTabFromHash(scroll) {
        var h = window.location.hash.match(/^#tab-(\d+)$/);
        if (!h) return;
        if (activateTab(h[1]) && scroll) scrollToDash();
      }

      @if (request()->filled('track'))
        if (!window.location.hash) window.location.hash = "#tab-2";
      @endif
      // page load pe (alag-alag timing ke liye 3 baar, safe hai)
      openTabFromHash(false);
      $(window).on("load", function () {
        openTabFromHash(true);
      });
      setTimeout(function () {
        openTabFromHash(false);
      }, 300);

      // hash badle (dashboard par hi header/footer link click ho)
      $(window).on("hashchange", function () {
        openTabFromHash(true);
      });

      // same page ke #tab-N links par bhi tab badle
      $(document).on("click", 'a[href*="#tab-"]', function () {
        var m = this.getAttribute("href").match(/#tab-(\d+)$/);
        if (!m || this.pathname !== window.location.pathname) return;
        activateTab(m[1]);
        scrollToDash();
      });

      // tab click par URL hash update (refresh par wahi tab khule)
      $nav.children("li").on("click", function () {
        try {
          history.replaceState(null, "", "#tab-" + $(this).data("tab"));
        } catch (e) { }
      });

      // ===== "View all / Track" links =====
      $(".go-tab").on("click", function () {
        var n = $(this).data("go");
        $nav.children('li[data-tab="' + n + '"]').trigger("click");
        activateTab(n);
        scrollToDash();
      });

      // ===== Order detail: slide up / down (ek time pe ek open) =====
      $(".order-head").on("click", function () {
        var $card = $(this).closest(".order-card");
        $card
          .siblings(".order-card.open")
          .removeClass("open")
          .find(".order-detail")
          .slideUp(300);
        $card.toggleClass("open").find(".order-detail").slideToggle(300);
      });

      // ===== Orders search =====
      $(".orders-bar").on("submit", function (e) {
        e.preventDefault();
      });
      $("#od-search").on("input", function () {
        var q = $.trim($(this).val()).toLowerCase();
        $dash.find(".order-card").each(function () {
          $(this).toggle($(this).text().toLowerCase().indexOf(q) > -1);
        });
      });

      // ===== Wishlist: remove =====
      $(document).on("click", ".wish-remove", function () {
        var $card = $(this).closest(".wish-card");
        var pid = $card.data("product");
        $.ajax({ url: URL.wishRemove.replace("__ID__", pid), type: "DELETE", dataType: "json", headers: headers })
          .done(function () {
            $card.fadeOut(250, function () {
              $card.remove();
              var n = $(".wish-grid .wish-card").length;
              $(".wish-count").text("(" + n + " " + (n === 1 ? "item" : "items") + ")");
              $nav.children('li[data-tab="4"]').find(".count").text(n);
              if (!n) {
                $(".wish-grid").hide();
                $(".wish-empty").show();
              }
            });
          })
          .fail(function (xhr) { notify("error", "Wishlist", failMessage(xhr)); });
      });

      // ===== Wishlist: add to bag =====
      $(document).on("click", ".wish-add", function () {
        var $btn = $(this);
        if ($btn.data("busy")) return;
        $btn.data("busy", true).prop("disabled", true);
        $.ajax({
          url: URL.cartAdd, type: "POST", dataType: "json", headers: headers,
          data: { product_id: $btn.data("id"), quantity: $btn.data("qty") || 1 }
        })
          .done(function (r) {
            if (r.status === false || r.success === false) return notify("error", "Bag", r.message || "Could not add to bag.");
            if (window.applyCart) window.applyCart(r);
            notify("success", "Added to Bag", r.message || "Item added to your bag.");
          })
          .fail(function (xhr) { notify("error", "Bag", failMessage(xhr)); })
          .always(function () { $btn.data("busy", false).prop("disabled", false); });
      });

      // ===== Profile: view <-> edit =====
      $(".edit-toggle").on("click", function () {
        var $p = $(this).closest(".dash-panel");
        $(this).toggleClass("is-open");
        $p.find(".view-box").slideToggle(250);
        $p.find(".edit-box").slideToggle(250);
      });
      $(".edit-cancel").on("click", function () {
        $(this).closest(".dash-panel").find(".edit-toggle").trigger("click");
      });

      // date picker (only if flatpickr is loaded by main.js)
      if (window.flatpickr) {
        window.flatpickr("#pf-dob", { dateFormat: "d M Y", maxDate: "today", allowInput: true });
      }

      // mobile: digits only
      $("#pf-mobile, #ad-mobile, #ad-pin").on("input", function () {
        this.value = this.value.replace(/\D/g, "");
      });

      // photo preview + size check
      $("#pf-photo").on("change", function () {
        var f = this.files && this.files[0];
        if (!f) return;
        if (f.size > 2 * 1024 * 1024) {
          this.value = "";
          return notify("error", "Photo", "Photo must be 2 MB or smaller.");
        }
        var reader = new FileReader();
        reader.onload = function (e) {
          $(".avatar-upload .avatar").html('<img src="' + e.target.result + '" alt="" />');
        };
        reader.readAsDataURL(f);
      });

      // ===== Profile: save =====
      $(".profile-form").on("submit", function (e) {
        e.preventDefault();
        var $form = $(this), $btn = $form.find('button[type="submit"]');
        if ($form.data("busy")) return;
        $form.data("busy", true);
        $btn.prop("disabled", true);
        $form.find(".error").text("");

        $.ajax({
          url: $form.attr("action"), type: "POST", dataType: "json", headers: headers,
          data: new FormData(this), processData: false, contentType: false
        })
          .done(function (r) {
            notify("success", "Profile", r.message || "Profile updated.");
            reloadTab(5);
          })
          .fail(function (xhr) { showErrors($form, xhr); })
          .always(function () { $form.data("busy", false); $btn.prop("disabled", false); });
      });

      // ===== Addresses =====
      var $addrForm = $(".address-form");

      function loadCities(stateId, selected) {
        var $c = $("#ad-city");
        if (!stateId) {
          $c.html('<option value="">Select city</option>').prop("disabled", true);
          return $.Deferred().resolve().promise();
        }
        $c.html('<option value="">Loading...</option>').prop("disabled", true);
        return $.getJSON(URL.cities.replace("__ID__", stateId))
          .done(function (r) {
            var list = Array.isArray(r) ? r : (r.cities || r.data || []);
            var html = '<option value="">Select city</option>';
            $.each(list, function (_, c) {
              html += '<option value="' + c.id + '">' + $("<div>").text(c.name).html() + "</option>";
            });
            $c.html(html).prop("disabled", false);
            if (selected) $c.val(String(selected));
          })
          .fail(function () {
            $c.html('<option value="">Select city</option>').prop("disabled", true);
            notify("error", "Address", "Could not load cities. Please try again.");
          });
      }

      $("#ad-state").on("change", function () {
        loadCities($(this).val());
      });

      function openAddrForm(a) {
        $addrForm.data("id", a ? a.id : null);
        $addrForm[0].reset();
        $addrForm.find(".error").text("");
        $("#addr-title").text(a ? "Edit address" : "Add new address");
        $addrForm.find('[name="is_default"]').prop("disabled", false);

        if (a) {
          $addrForm.find('[name="name"]').val(a.name);
          $addrForm.find('[name="phone"]').val(a.phone);
          $addrForm.find('[name="pincode"]').val(a.pincode);
          $addrForm.find('[name="address_line_1"]').val(a.address_line_1);
          $addrForm.find('[name="address_line_2"]').val(a.address_line_2 || "");
          $addrForm.find('[name="state_id"]').val(String(a.state_id));
          $addrForm.find('[name="address_type"][value="' + a.address_type + '"]').prop("checked", true);
          $addrForm.find('[name="is_default"]').prop("checked", !!a.is_default).prop("disabled", !!a.is_default);
          loadCities(a.state_id, a.city_id);
        } else {
          loadCities(null);
        }
        $(".addr-form").slideDown(250, function () {
          $("html, body").animate({ scrollTop: $(".addr-form").offset().top - 160 }, 250);
        });
      }

      $(".addr-add").on("click", function () { openAddrForm(null); });
      $(document).on("click", ".addr-edit", function () {
        openAddrForm($(this).closest(".addr-card").data("address"));
      });
      $(".addr-cancel").on("click", function () {
        $(".addr-form").slideUp(250);
      });

      // save (create / update)
      $addrForm.on("submit", function (e) {
        e.preventDefault();
        var $form = $(this), $btn = $form.find('button[type="submit"]');
        if ($form.data("busy")) return;

        var id = $form.data("id");
        var data = $form.serialize();
        if (id) data += "&_method=PUT";

        $form.data("busy", true);
        $btn.prop("disabled", true);
        $form.find(".error").text("");

        $.ajax({
          url: id ? URL.addrUpdate.replace("__ID__", id) : URL.addrStore,
          type: "POST", dataType: "json", headers: headers, data: data
        })
          .done(function () {
            notify("success", "Address", id ? "Address updated." : "Address saved.");
            reloadTab(5);
          })
          .fail(function (xhr) { showErrors($form, xhr); })
          .always(function () { $form.data("busy", false); $btn.prop("disabled", false); });
      });

      // make default (re-sends the saved address with is_default)
      $(document).on("click", ".addr-default", function () {
        var a = $(this).closest(".addr-card").data("address");
        $.ajax({
          url: URL.addrUpdate.replace("__ID__", a.id), type: "POST", dataType: "json", headers: headers,
          data: {
            _method: "PUT", name: a.name, phone: a.phone, address_line_1: a.address_line_1,
            address_line_2: a.address_line_2 || "", state_id: a.state_id, city_id: a.city_id,
            pincode: a.pincode, address_type: a.address_type, is_default: 1
          }
        })
          .done(function () { notify("success", "Address", "Default address updated."); reloadTab(5); })
          .fail(function (xhr) { notify("error", "Address", failMessage(xhr)); });
      });

      // remove
      $(document).on("click", ".addr-remove", function () {
        var a = $(this).closest(".addr-card").data("address");
        if (!window.confirm("Remove this address?")) return;
        $.ajax({ url: URL.addrDelete.replace("__ID__", a.id), type: "DELETE", dataType: "json", headers: headers })
          .done(function () { notify("success", "Address", "Address removed."); reloadTab(5); })
          .fail(function (xhr) { notify("error", "Address", failMessage(xhr)); });
      });
    });
  </script>
@endpush