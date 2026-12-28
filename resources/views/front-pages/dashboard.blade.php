@extends('layouts.app')
@section('title', 'Dashboard | Mobile Accessories & Mobile Covers')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/sass/dashboard/dashboard.css') }}">
  <style>
  .model.return-pop {
    top: 50%; left: 50%; right: auto; bottom: auto;
    width: calc(100% - 30px); max-width: 520px;
    height: auto; max-height: 90vh; overflow-y: auto;
    border-radius: 20px;
    opacity: 0; visibility: hidden; pointer-events: none;
    transform: translate(-50%, -46%);
    transition: opacity .4s ease, transform .4s ease, visibility .4s ease;
  }
  .model.return-pop.is-open {
    opacity: 1; visibility: visible; pointer-events: auto;
    transform: translate(-50%, -50%);
  }
  .return-pop .model-body { padding: 28px 24px; }
</style>
@endpush

@section('content')
  @php
    $inr = fn($n) => '₹' . number_format($n, fmod(round($n, 2), 1) ? 2 : 0);
    $status = fn($o) => $statusMeta[$o->status] ?? [ucfirst($o->status), 'processing'];
    $initial = strtoupper(mb_substr($customer->name ?: 'U', 0, 1));
    $avatar = $customer->avatar
      ? (str_starts_with($customer->avatar, 'http') ? $customer->avatar : asset('storage/' . $customer->avatar))
      : null;
    $mobile = $customer->mobile ? '+91 ' . $customer->mobile : '';
    $dob = $customer->dob ? \Carbon\Carbon::parse($customer->dob)->format('d M Y') : '';
    $payLabel = fn($o) => $o->payment_status === 'paid' ? 'Paid Online'
      : ($o->payment_method === 'cod' ? 'Cash on Delivery' : 'Payment ' . ucfirst($o->payment_status));
    $title = function ($o) {
      $more = $o->items->count() - 1;
      return ($o->items->first()->product_name ?? 'Order')
        . ($more > 0 ? " + {$more} more " . Str::plural('item', $more) : '');
    };
    $progress = ['new' => 0, 'pending' => 0, 'processing' => 1, 'shipped' => 2, 'ndr' => 2, 'delivered' => 3];
    $brand = ($general->brand_name ?? null) ?: 'Goolie';
  @endphp

  <section class="dash-secA">
    <div class="container">
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        <span class="current">My Account</span>
      </nav>

      <div class="dash-layout">
        <div class="user-card">
          <span class="avatar">
            @if ($avatar)<img src="{{ $avatar }}" alt="" style="width:100%;height:100%;object-fit:cover;border-radius:inherit">@else{{ $initial }}@endif
          </span>
          <div class="meta">
            <h4>{{ $customer->name }}</h4>
            <p>{{ $customer->email }}</p>
          </div>
        </div>

        <ul class="tab-nav">
          <li data-tab="1" class="active"><i class="fa-solid fa-table-columns" aria-hidden="true"></i> Dashboard</li>
          <li data-tab="2"><i class="fa-solid fa-truck-fast" aria-hidden="true"></i> Track Order</li>
          <li data-tab="3"><i class="fa-solid fa-box-open" aria-hidden="true"></i> My Orders <span class="count">{{ $stats['total'] }}</span></li>
          <li data-tab="4"><i class="fa-regular fa-heart" aria-hidden="true"></i> My Wishlist <span class="count">{{ $wishlist->count() }}</span></li>
          <li data-tab="5"><i class="fa-regular fa-user" aria-hidden="true"></i> My Profile</li>
        </ul>

        <div class="tab-nav-content">
          <!-- ========== TAB 1: DASHBOARD ========== -->
          <div class="tabs active" data-tab="1">
            <div class="welcome">
              <div class="welcome-text">
                <small class="welcome-tag">{{ $brand }} Member since {{ $customer->created_at->format('M Y') }}</small>
                <h3>Welcome back, {{ Str::before($customer->name, ' ') }}!</h3>
                <p>Track your orders, save your favourite products and update your details in one place.</p>
              </div>
              <a href="{{ route('products') }}" class="btn btn-white">Continue Shopping <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i></a>
            </div>

            <div class="stat-grid">
              @foreach ([['fa-box-open', $stats['total'], 'Total Orders'], ['fa-truck-fast', $stats['active'], 'On the Way'], ['fa-circle-check', $stats['delivered'], 'Delivered'], ['fa-rotate-left', $stats['closed'], 'Cancelled / Returned']] as [$icon, $value, $label])
                <div class="stat-card">
                  <span class="stat-icon"><i class="fa-solid {{ $icon }}" aria-hidden="true"></i></span>
                  <div><strong>{{ $value }}</strong><span>{{ $label }}</span></div>
                </div>
              @endforeach
            </div>

            <div class="dash-panel">
              <div class="panel-head">
                <h3><i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i> Recent Orders</h3>
                <a href="javascript:void(0);" class="panel-link go-tab" data-go="3">View all orders <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i></a>
              </div>

              @if ($recentOrders->isNotEmpty())
                <div class="recent-list">
                  @foreach ($recentOrders as $order)
                    <div class="recent-item">
                      <span class="thumb"><img src="{{ $order->items->first()?->display_image }}" alt="" loading="lazy" /></span>
                      <div class="info">
                        <h4>{{ $title($order) }}</h4>
                        <p>Order #{{ $order->order_number }} · {{ $order->created_at->format('d M Y') }}</p>
                      </div>
                      <strong class="amount">{{ $inr($order->grand_total) }}</strong>
                      <span class="status {{ $status($order)[1] }}">{{ $status($order)[0] }}</span>
                      <a href="{{ route('user.dashboard.index', ['track' => $order->order_number]) }}#tab-2" class="btn btn-outline-black btn-sm">Track</a>
                    </div>
                  @endforeach
                </div>
              @else
                <div class="empty-state">
                  <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
                  <h4>No orders yet</h4>
                  <p>When you place an order it will show up here.</p>
                  <a href="{{ route('products') }}" class="btn btn-black">Start Shopping</a>
                </div>
              @endif
            </div>

            @if ($recommended->isNotEmpty())
              <div class="dash-panel">
                <div class="panel-head">
                  <h3><i class="fa-solid fa-bolt" aria-hidden="true"></i> Recommended for You</h3>
                  <a href="{{ route('products') }}" class="panel-link">Shop all <i class="fa-solid fa-arrow-right-long" aria-hidden="true"></i></a>
                </div>
                <div class="swiper-wrap">
                  <div class="swiper commanSlider" data-mob="1.2" data-sm="2.2" data-lg="2.5" data-xl="3">
                    <div class="swiper-wrapper">
                      @foreach ($recommended as $product)
                        <div class="swiper-slide">
                          @include('partials.product-card', ['product' => $product])
                        </div>
                      @endforeach
                    </div>
                  </div>
                  <div class="swiper-group">
                    <button type="button" class="btn-prev" aria-label="Previous"><i class="fa-solid fa-chevron-left"></i></button>
                    <button type="button" class="btn-next" aria-label="Next"><i class="fa-solid fa-chevron-right"></i></button>
                  </div>
                </div>
              </div>
            @endif
          </div>

          <!-- ========== TAB 2: TRACK ORDER ========== -->
          <div class="tabs" data-tab="2">
            <div class="dash-panel">
              <div class="panel-head">
                <h3><i class="fa-solid fa-magnifying-glass-location" aria-hidden="true"></i> Track Your Order</h3>
              </div>
              <form class="form track-form" action="{{ route('user.dashboard.index') }}#tab-2" method="get">
                <div class="form-group">
                  <input type="text" id="tr-id" name="track" value="{{ request('track') }}" placeholder=" " required />
                  <label for="tr-id">Order ID</label>
                  <span class="error">{{ $trackError }}</span>
                </div>
                <div class="form-group">
                  <input type="tel" id="tr-phone" name="phone" value="{{ request('phone') }}" placeholder=" " />
                  <label for="tr-phone">Mobile number</label>
                  <span class="error"></span>
                </div>
                <button type="submit" class="btn btn-black">Track Order</button>
              </form>
              @if ($trackError)<p role="alert">{{ $trackError }}</p>@endif
            </div>

            @if ($trackOrder)
              @php
                $step = $progress[$trackOrder->status] ?? null;
                $units = $trackOrder->items->sum('quantity');
              @endphp
              <div class="dash-panel shipment">
                <div class="ship-top">
                  <div>
                    <h4>Order #{{ $trackOrder->order_number }}</h4>
                    <p>Placed on {{ $trackOrder->created_at->format('d M Y') }} · {{ $units }} {{ Str::plural('unit', $units) }} · {{ $inr($trackOrder->grand_total) }}</p>
                  </div>
                  <span class="status {{ $status($trackOrder)[1] }}">{{ $status($trackOrder)[0] }}</span>
                </div>

                <div class="ship-meta">
                  <div><small>Last Update</small><strong>{{ ($trackOrder->statusHistory->first()?->created_at ?? $trackOrder->updated_at)->format('d M Y') }}</strong></div>
                  <div><small>Courier Partner</small><strong>{{ $trackOrder->courier->name ?? 'Not assigned yet' }}</strong></div>
                  <div><small>Tracking ID (AWB)</small><strong>{{ $trackOrder->tracking_number ?: '—' }}</strong></div>
                  <div><small>Payment</small><strong>{{ $payLabel($trackOrder) }}</strong></div>
                </div>

                @if ($step !== null)
                  <ul class="track-steps">
                    @foreach ([['fa-receipt', 'Order Placed'], ['fa-box', 'Processing'], ['fa-truck-fast', 'Shipped'], ['fa-house', 'Delivered']] as $i => [$icon, $label])
                      <li class="{{ $i < $step || $trackOrder->status === 'delivered' ? 'done' : ($i === $step ? 'current' : '') }}">
                        <span class="dot"><i class="fa-solid {{ $icon }}" aria-hidden="true"></i></span>
                        <h5>{{ $label }}</h5>
                      </li>
                    @endforeach
                  </ul>
                @endif

                <div class="ship-log">
                  <h5 class="od-title">Delivery Updates</h5>
                  <ul class="timeline">
                    @foreach ($trackOrder->statusHistory as $log)
                      <li class="{{ $loop->first ? 'current' : 'done' }}">
                        <span class="dot">@unless ($loop->first)<i class="fa-solid fa-check" aria-hidden="true"></i>@endunless</span>
                        <h5>{{ $statusMeta[$log->status][0] ?? Str::headline($log->status) }}</h5>
                        @if ($log->remarks)<p>{{ $log->remarks }}</p>@endif
                        <span class="time">{{ $log->created_at->format('d M Y, h:i A') }}</span>
                      </li>
                    @endforeach
                  </ul>
                </div>
              </div>
            @endif
          </div>

          <!-- ========== TAB 3: MY ORDERS ========== -->
          <div class="tabs" data-tab="3">
            <div class="dash-panel">
              <div class="panel-head">
                <h3><i class="fa-solid fa-box-open" aria-hidden="true"></i> My Orders</h3>
              </div>

              <form class="form orders-bar" novalidate>
                <div class="form-group has-icon search-icon">
                  <input type="text" id="od-search" placeholder=" " />
                  <label for="od-search">Search by order ID or product</label>
                </div>
              </form>

              @forelse ($orders as $order)
                @php
                  $cancelled = $order->status === 'cancelled';
                  $itemsTotal = $order->items->sum('total');
                @endphp
                <div class="order-card">
                  <div class="order-head">
                    <div class="oh-id"><strong>#{{ $order->order_number }}</strong><span>Placed on {{ $order->created_at->format('d M Y') }}</span></div>
                    <div class="oh-total"><small>Total</small><b>{{ $inr($order->grand_total) }}</b></div>
                    <div class="oh-status"><span class="status {{ $status($order)[1] }}">{{ $status($order)[0] }}</span></div>
                    <button type="button" class="order-toggle" aria-label="Show order details"><i class="fa-solid fa-chevron-down" aria-hidden="true"></i></button>
                  </div>

                  <div class="order-detail">
                    <div class="od-grid">
                      <div>
                        <h5 class="od-title">Items in this order</h5>
                        <div class="od-items">
                          @foreach ($order->items as $item)
                            <div class="od-item">
                              <span class="thumb"><img src="{{ $item->display_image }}" alt="" loading="lazy" /></span>
                              <div class="od-name">
                                <h4>{{ $item->product_name }}</h4>
                                <p>{{ collect($item->selected_attributes)->pluck('value')->merge($item->addons->pluck('detail'))->push('Qty ' . $item->quantity)->implode(' · ') }}</p>
                              </div>
                              <strong>{{ $inr($item->total) }}</strong>
                            </div>
                          @endforeach
                        </div>

                        @if ($cancelled && in_array($order->payment_status, ['paid', 'refunded']))
                          <h5 class="od-title">Refund details</h5>
                          <div class="od-summary">
                            <p><span>Refund amount</span><span>{{ $inr($order->grand_total) }}</span></p>
                                                       @php
                              $txnRow = $order->refundTransactions->where('status', 'completed')->sortByDesc('id')->first();
                            @endphp
                            @if ($txnRow)
                              <p><span>Refund to</span><span>{{ ['upi' => 'UPI', 'neft_rtgs_imps' => 'Bank Transfer', 'payment_gateway' => 'Payment Gateway'][$txnRow->refund_method] ?? Str::headline($txnRow->refund_method) }}</span></p>
                              <p><span>Reference</span><span>{{ $txnRow->utr_id }}</span></p>
                            @endif
                            <p class="total"><span>Status</span><span class="green">{{ $order->payment_status === 'refunded' ? 'Refunded' : 'Refund pending' }}</span></p>
                          </div>
                        @else
                          <h5 class="od-title">Price details</h5>
                          <div class="od-summary">
                            <p><span>Subtotal</span><span>{{ $inr($itemsTotal) }}</span></p>
                            @if ($order->discount > 0)
                              <p><span>Coupon ({{ $order->coupon_code }})</span><span class="green">− {{ $inr($order->discount) }}</span></p>
                            @endif
                            @if ($order->tax_amount > 0 && !$order->tax_inclusive)
                              <p><span>GST</span><span>{{ $inr($order->tax_amount) }}</span></p>
                            @endif
                            <p><span>Shipping</span>
                              @if ($order->shipping_charge > 0)<span>{{ $inr($order->shipping_charge) }}</span>@else<span class="green">Free</span>@endif
                            </p>
                            <p class="total"><span>{{ $order->payment_status === 'paid' ? 'Total paid' : 'Total' }}</span><span>{{ $inr($order->grand_total) }}</span></p>
                          </div>
                        @endif
                      </div>

                      <div>
                        <h5 class="od-title">Order progress</h5>
                        <ul class="timeline">
                          @foreach ($order->statusHistory->reverse() as $log)
                            @php $isCancel = in_array($log->status, ['cancelled', 'rto']); @endphp
                            <li class="{{ $isCancel ? 'cancel' : 'done' }}">
                              <span class="dot"><i class="fa-solid {{ $isCancel ? 'fa-xmark' : 'fa-check' }}" aria-hidden="true"></i></span>
                              <h5>{{ $statusMeta[$log->status][0] ?? Str::headline($log->status) }}</h5>
                              @if ($log->remarks)<p>{{ $log->remarks }}</p>@endif
                              <span class="time">{{ $log->created_at->format('d M, h:i A') }}</span>
                            </li>
                          @endforeach
                        </ul>
                      </div>
                    </div>

                    <div class="od-info">
                      <div class="od-box">
                        <h5 class="od-title">Delivery address</h5>
                        <p>
                          <b>{{ $order->customer_name }}</b><br />
                          {{ collect([$order->address_line_1, $order->address_line_2])->filter()->implode(', ') }}<br />
                          {{ $order->city->name ?? '' }}, {{ $order->state->name ?? '' }} - {{ $order->pincode }}<br />
                          Mobile: +91 {{ $order->customer_phone }}
                        </p>
                      </div>
                      <div class="od-box">
                        <h5 class="od-title">Payment</h5>
                        <p>
                          <b>{{ $payLabel($order) }}</b><br />
                          @if ($txn = $order->transaction_id ?: $order->razorpay_payment_id)Transaction ID: {{ $txn }}<br />@endif
                          Amount: {{ $inr($order->grand_total) }}
                        </p>
                      </div>
                      <div class="od-box">
                        <h5 class="od-title">Shipment</h5>
                        <p>
                          <b>{{ $order->courier->name ?? 'Not assigned yet' }}</b>
                          @if ($order->tracking_number)<br />AWB: {{ $order->tracking_number }}@endif
                        </p>
                      </div>
                    </div>

                    <div class="od-actions">
                      @if (in_array($order->status, ['new', 'pending', 'processing', 'shipped', 'ndr']))
                        <a href="{{ route('user.dashboard.index', ['track' => $order->order_number]) }}#tab-2" class="btn btn-black btn-sm"><i class="fa-solid fa-truck-fast" aria-hidden="true"></i> Track Order</a>
                      @endif
                      @if ($product = $order->items->first()?->product)
                        @if ($order->status === 'delivered')
                          <a href="{{ route('product.show', $product->slug) }}" class="btn btn-black btn-sm"><i class="fa-solid fa-star" aria-hidden="true"></i> Write a Review</a>
                        @endif
                        @if (in_array($order->status, ['delivered', 'cancelled']))
                          <a href="{{ route('product.show', $product->slug) }}" class="btn btn-outline-black btn-sm"><i class="fa-solid fa-rotate-right" aria-hidden="true"></i> Buy Again</a>
                        @endif
                      @endif
                      @if ($order->invoice)
                        <a href="{{ route('account.orders.invoice', $order) }}" class="btn btn-outline-black btn-sm"><i class="fa-solid fa-file-invoice" aria-hidden="true"></i> Download Invoice</a>
                      @endif
                      @foreach ($order->items as $item)
                        @php $ret = $item->returns->first(); @endphp
                        @if ($ret)
                                                    @php
                            $retClass = ['pending' => 'processing', 'approved' => 'shipped', 'completed' => 'delivered', 'rejected' => 'cancelled'][$ret->status] ?? 'processing';
                            $refund = $ret->refundTransaction;
                          @endphp
                          <span class="status {{ $retClass }}">
                            {{ $ret->type === 'exchange' ? 'Replacement' : 'Return' }} {{ $ret->status }}:
                            {{ Str::limit($item->product_name, 25) }}
                            @if ($ret->status === 'completed' && $refund?->status === 'completed')
                              · Refunded {{ $inr($refund->amount) }} (UTR: {{ $refund->utr_id }})
                            @endif
                          </span>
                        @elseif ($order->canReturn())
                          <button type="button" class="btn btn-outline-black btn-sm js-return" data-model=".return-pop"
                            data-url="{{ route('account.returns.store', $item) }}" data-name="{{ $item->product_name }}">
                            <i class="fa-solid fa-rotate-left"></i> Return / Replace{{ $order->items->count() > 1 ? ': ' . Str::limit($item->product_name, 20) : '' }}
                          </button>
                        @endif
                      @endforeach
                      <a href="{{ route('contact') }}" class="btn btn-outline-black btn-sm"><i class="fa-solid fa-headset" aria-hidden="true"></i> Need Help?</a>
                    </div>
                  </div>
                </div>
              @empty
                <div class="empty-state">
                  <i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>
                  <h4>No orders yet</h4>
                  <p>When you place an order it will show up here.</p>
                  <a href="{{ route('products') }}" class="btn btn-black">Start Shopping</a>
                </div>
              @endforelse

              @if ($orders->hasPages())
                <div class="od-actions">
                  @if (!$orders->onFirstPage())<a href="{{ $orders->previousPageUrl() }}#tab-3" class="btn btn-outline-black btn-sm">Previous</a>@endif
                  @if ($orders->hasMorePages())<a href="{{ $orders->nextPageUrl() }}#tab-3" class="btn btn-outline-black btn-sm">Next</a>@endif
                </div>
              @endif
            </div>
          </div>

          <!-- ========== TAB 4: WISHLIST ========== -->
          <div class="tabs" data-tab="4">
            <div class="dash-panel">
              <div class="panel-head">
                <h3><i class="fa-regular fa-heart" aria-hidden="true"></i> My Wishlist
                  <span class="muted wish-count">({{ $wishlist->count() }} {{ Str::plural('item', $wishlist->count()) }})</span>
                </h3>
              </div>

              <div class="wish-grid" @if ($wishlist->isEmpty()) style="display:none" @endif>
                @foreach ($wishlist as $row)
                  @php
                    $p = $row->product;
                    $url = route('product.show', $p->slug);
                    $inStock = $p->stock > 0 || $p->variants->where('type', 'stock')->where('stock', '>', 0)->isNotEmpty();
                  @endphp
                  <article class="wish-card {{ $inStock ? '' : 'out' }}">
                    <button type="button" class="wish-remove" data-id="{{ $p->id }}" aria-label="Remove from wishlist"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
                    <a href="{{ $url }}" class="wish-image">
                      <img src="{{ $p->display_image }}" alt="{{ $p->name }}" loading="lazy" />
                      @if ($p->discount_percent)<span class="badge">-{{ $p->discount_percent }}%</span>@endif
                    </a>
                    <div class="wish-info">
                      <span class="cat">{{ $p->subcategory->name ?? $p->category->name ?? '' }}</span>
                      <h4><a href="{{ $url }}">{{ $p->name }}</a></h4>
                      <div class="wish-price">
                        <strong>{{ $inr($p->price) }}</strong>
                        @if ($p->mrp > $p->price)<del>{{ $inr($p->mrp) }}</del><span class="save">Save {{ $inr($p->mrp - $p->price) }}</span>@endif
                      </div>
                      <span class="stock {{ $inStock ? 'in' : '' }}"><i class="fa-solid {{ $inStock ? 'fa-circle-check' : 'fa-circle-xmark' }}" aria-hidden="true"></i> {{ $inStock ? 'In Stock' : 'Out of Stock' }}</span>
                      <div class="wish-cta">
                        @if ($inStock)
                          <button type="button" class="btn btn-black btn-sm js-wish-cart" data-id="{{ $p->id }}"><i class="fa-solid fa-bag-shopping" aria-hidden="true"></i> Add to Cart</button>
                        @else
                          <button type="button" class="btn btn-black btn-sm" disabled><i class="fa-regular fa-bell" aria-hidden="true"></i> Notify Me</button>
                        @endif
                        <a href="{{ $url }}" class="btn btn-outline-black btn-sm">View</a>
                      </div>
                    </div>
                  </article>
                @endforeach
              </div>

              <div class="empty-state wish-empty" @if ($wishlist->isEmpty()) style="display:block" @endif>
                <i class="fa-regular fa-heart" aria-hidden="true"></i>
                <h4>Your wishlist is empty</h4>
                <p>Save the products you love and find them here.</p>
                <a href="{{ route('products') }}" class="btn btn-black">Explore Collection</a>
              </div>
            </div>
          </div>

          <!-- ========== TAB 5: MY PROFILE ========== -->
          <div class="tabs" data-tab="5">
            <div class="dash-panel">
              <div class="panel-head">
                <h3><i class="fa-regular fa-user" aria-hidden="true"></i> Personal Details</h3>
                <button type="button" class="btn btn-outline-black btn-sm edit-toggle">
                  <span class="t-edit"><i class="fa-solid fa-pen" aria-hidden="true"></i> Edit</span>
                  <span class="t-close"><i class="fa-solid fa-xmark" aria-hidden="true"></i> Close</span>
                </button>
              </div>

              <div class="view-box">
                <div class="profile-head">
                  <span class="avatar lg">
                    @if ($avatar)<img src="{{ $avatar }}" alt="" style="width:100%;height:100%;object-fit:cover;border-radius:inherit">@else{{ $initial }}@endif
                  </span>
                  <div>
                    <h4>{{ $customer->name }}</h4>
                    <p>{{ $brand }} member since {{ $customer->created_at->format('M Y') }}</p>
                  </div>
                </div>
                <div class="detail-list">
                  <div><small>Full Name</small><p>{{ $customer->name }}</p></div>
                  <div><small>Email</small><p>{{ $customer->email }}</p></div>
                  <div><small>Mobile</small><p>{{ $mobile ?: '—' }}</p></div>
                  <div><small>Date of Birth</small><p>{{ $dob ?: '—' }}</p></div>
                </div>
              </div>

              <div class="edit-box">
                <form class="form profile-form" action="{{ route('account.profile.update') }}" method="post" enctype="multipart/form-data" novalidate>
                  @csrf
                  <div class="avatar-upload">
                    <span class="avatar lg">
                      @if ($avatar)<img src="{{ $avatar }}" alt="" style="width:100%;height:100%;object-fit:cover;border-radius:inherit">@else{{ $initial }}@endif
                    </span>
                    <div>
                      <label class="btn btn-outline-black btn-sm" for="pf-photo"><i class="fa-solid fa-camera" aria-hidden="true"></i> Change Photo</label>
                      <input type="file" id="pf-photo" name="avatar" accept="image/*" hidden />
                      <p>JPG or PNG, max 2 MB.</p>
                    </div>
                  </div>

                  <div class="form-grid">
                    <div class="form-group"><input type="text" id="pf-name" name="name" value="{{ $customer->name }}" placeholder=" " required /><label for="pf-name">Full Name</label><span class="error"></span></div>
                    <div class="form-group"><input type="email" id="pf-email" value="{{ $customer->email }}" placeholder=" " readonly /><label for="pf-email">Email</label><span class="error"></span></div>
                    <div class="form-group"><input type="tel" id="pf-mobile" name="mobile" value="{{ $mobile }}" placeholder=" " required /><label for="pf-mobile">Mobile Number</label><span class="error"></span></div>
                    <div class="form-group has-icon calender-icon"><input type="text" id="pf-dob" name="dob" value="{{ $dob }}" placeholder=" " /><label for="pf-dob">Date of Birth</label><span class="error"></span></div>
                  </div>

                  <div class="form-actions">
                    <button type="submit" class="btn btn-black">Save Changes</button>
                    <button type="button" class="btn btn-outline-black edit-cancel">Cancel</button>
                  </div>
                </form>
              </div>
            </div>

            <div class="dash-panel">
              <div class="panel-head">
                <h3><i class="fa-solid fa-location-dot" aria-hidden="true"></i> Saved Addresses</h3>
                <button type="button" class="btn btn-outline-black btn-sm addr-open"><i class="fa-solid fa-plus" aria-hidden="true"></i> Add New</button>
              </div>

              <div class="addr-list">
                @foreach ($addresses as $a)
                  <div class="addr-card">
                    <span class="addr-type {{ $a->is_default ? 'default' : '' }}">{{ $a->address_type === 'office' ? 'Work' : ucfirst($a->address_type) }}{{ $a->is_default ? ' · Default' : '' }}</span>
                    <h5>{{ $a->name }}</h5>
                    <p>
                      {{ collect([$a->address_line_1, $a->address_line_2])->filter()->implode(', ') }}<br />
                      {{ $a->city->name ?? '' }}, {{ $a->state->name ?? '' }} - {{ $a->pincode }}<br />
                      Mobile: +91 {{ $a->phone }}
                    </p>
                    <div class="addr-actions">
                      <a href="javascript:void(0);" class="addr-open" data-address="{{ json_encode([
                        'id' => $a->id, 'name' => $a->name, 'phone' => $a->phone, 'pincode' => $a->pincode,
                        'address_line_1' => $a->address_line_1, 'address_line_2' => $a->address_line_2,
                        'state' => $a->state->name ?? '', 'city' => $a->city->name ?? '',
                        'address_type' => $a->address_type, 'is_default' => (bool) $a->is_default,
                      ]) }}"><i class="fa-solid fa-pen" aria-hidden="true"></i> Edit</a>
                      <a href="javascript:void(0);" class="remove js-addr-remove" data-id="{{ $a->id }}"><i class="fa-regular fa-trash-can" aria-hidden="true"></i> Remove</a>
                    </div>
                  </div>
                @endforeach
              </div>

              <div class="addr-form">
                <h5 class="od-title">Address details</h5>
                <form class="form address-form" novalidate>
                  <div class="form-grid">
                    <div class="form-group"><input type="text" id="ad-name" name="name" placeholder=" " /><label for="ad-name">Full Name</label><span class="error"></span></div>
                    <div class="form-group"><input type="tel" id="ad-mobile" name="phone" placeholder=" " inputmode="numeric" maxlength="10" /><label for="ad-mobile">Mobile Number</label><span class="error"></span></div>
                    <div class="form-group"><input type="text" id="ad-pin" name="pincode" placeholder=" " inputmode="numeric" maxlength="6" /><label for="ad-pin">Pincode</label><span class="error"></span></div>
                    <div class="form-group"><input type="text" id="ad-state" placeholder=" " list="ad-states" autocomplete="off" /><label for="ad-state">State</label><span class="error"></span></div>
                    <div class="form-group"><input type="text" id="ad-city" placeholder=" " list="ad-cities" autocomplete="off" /><label for="ad-city">City</label><span class="error"></span></div>
                    <div class="form-group"><input type="text" id="ad-landmark" name="address_line_2" placeholder=" " /><label for="ad-landmark">Landmark (optional)</label><span class="error"></span></div>
                    <div class="form-group full"><input type="text" id="ad-line" name="address_line_1" placeholder=" " /><label for="ad-line">House no., building, street, area</label><span class="error"></span></div>
                  </div>
                  <datalist id="ad-states">
                    @foreach ($states as $state)<option value="{{ $state->name }}" data-id="{{ $state->id }}"></option>@endforeach
                  </datalist>
                  <datalist id="ad-cities"></datalist>

                  <div class="addr-extra">
                    <div class="type-pills">
                      <label class="pill"><input type="radio" name="address_type" value="home" checked /><span>Home</span></label>
                      <label class="pill"><input type="radio" name="address_type" value="office" /><span>Work</span></label>
                      <label class="pill"><input type="radio" name="address_type" value="other" /><span>Other</span></label>
                    </div>
                    <label class="check"><input type="checkbox" name="is_default" value="1" /><span>Make this my default address</span></label>
                  </div>

                  <div class="form-actions">
                    <button type="submit" class="btn btn-black">Save Address</button>
                    <button type="button" class="btn btn-outline-black addr-cancel">Cancel</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>

        <a href="javascript:void(0)" class="btn btn-outline-black logout-btn" onclick="document.getElementById('dashLogout').submit()">
          <i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i> Sign Out
        </a>
        <form id="dashLogout" action="{{ route('user.logout') }}" method="post" hidden>@csrf</form>
      </div>
    </div>
  </section>

    @include('partials.return-modal')
    
@endsection

@push('scripts')
  <script>
    $(window).on("load", function () {
      setInterval(function () { $("header").addClass("header-fixed"); }, 100);
    });

    $(function () {
      var $dash = $(".dash-secA");
      var $nav = $dash.find(".tab-nav");
      var $content = $dash.find(".tab-nav-content");
      var token = "{{ csrf_token() }}";
      var addressUrl = "{{ url('profile/address') }}";

      // ===== Tabs =====
      function activateTab(n) {
        var $li = $nav.children('li[data-tab="' + n + '"]');
        var $target = $content.children('.tabs[data-tab="' + n + '"]');
        if (!$li.length || !$target.length) return false;
        $li.addClass("active").siblings().removeClass("active");
        $target.addClass("active").siblings(".tabs").removeClass("active");
        if ($nav.css("overflow-x") === "auto") $nav.scrollLeft($li.get(0).offsetLeft - 20);
        return true;
      }

      function scrollToDash() {
        $("html, body").animate({ scrollTop: $dash.offset().top - 150 }, 300);
      }

      function openTabFromHash(scroll) {
        var h = window.location.hash.match(/^#tab-(\d+)$/);
        if (h && activateTab(h[1]) && scroll) scrollToDash();
      }

      openTabFromHash(false);
      $(window).on("load", function () { openTabFromHash(true); });
      $(window).on("hashchange", function () { openTabFromHash(true); });

      $nav.children("li").on("click", function () {
        activateTab($(this).data("tab"));
        history.replaceState(null, "", "#tab-" + $(this).data("tab"));
      });

      $(".go-tab").on("click", function () {
        $nav.children('li[data-tab="' + $(this).data("go") + '"]').trigger("click");
        scrollToDash();
      });

      // ===== Orders =====
      $(".order-head").on("click", function () {
        var $card = $(this).closest(".order-card");
        $card.siblings(".order-card.open").removeClass("open").find(".order-detail").slideUp(300);
        $card.toggleClass("open").find(".order-detail").slideToggle(300);
      });

      $(".orders-bar").on("submit", function (e) { e.preventDefault(); });
      $("#od-search").on("input", function () {
        var q = $.trim($(this).val()).toLowerCase();
        $dash.find(".order-card").each(function () {
          $(this).toggle($(this).text().toLowerCase().indexOf(q) > -1);
        });
      });

      // ===== AJAX helpers =====
      function error(x) {
        var r = x.responseJSON || {};
        showToast("Oops", r.errors ? Object.values(r.errors)[0][0] : (r.message || "Please try again."), "error");
      }

      function request(url, data) {
        data._token = token;
        return $.ajax({ url: url, method: "POST", data: data, headers: { Accept: "application/json" } }).fail(error);
      }

      // ===== Wishlist =====
      $(".wish-remove").on("click", function () {
        var $card = $(this).closest(".wish-card");
        request("{{ url('wishlist') }}/" + $(this).data("id"), { _method: "DELETE" }).done(function (res) {
          $card.fadeOut(250, function () {
            $card.remove();
            $(".wish-count").text("(" + res.count + (res.count === 1 ? " item)" : " items)"));
            $nav.children('li[data-tab="4"]').find(".count").text(res.count);
            if (!res.count) {
              $(".wish-grid").hide();
              $(".wish-empty").show();
            }
          });
        });
      });

      $(".js-wish-cart").on("click", function () {
        request("{{ route('cart.add') }}", { product_id: $(this).data("id") }).done(function (res) {
          $(".js-cart-count").text(res.cart_count);
          showToast("Added to Cart", res.message, "success");
          setTimeout(function () { location.reload(); }, 1200); // refresh mini cart
        });
      });

      // ===== Profile =====
      $(".edit-toggle").on("click", function () {
        var $p = $(this).closest(".dash-panel");
        $(this).toggleClass("is-open");
        $p.find(".view-box, .edit-box").slideToggle(250);
      });
      $(".edit-cancel").on("click", function () {
        $(this).closest(".dash-panel").find(".edit-toggle").trigger("click");
      });

      $(".profile-form").on("submit", function (e) {
        e.preventDefault();
        $.ajax({
          url: this.action, method: "POST", data: new FormData(this),
          processData: false, contentType: false, headers: { Accept: "application/json" }
        }).done(function () {
          location.hash = "tab-5";
          location.reload();
        }).fail(error);
      });

      // ===== Addresses =====
      var editId = null, editType = null, cities = [];

      function findState() {
        var name = $.trim($("#ad-state").val()).toLowerCase();
        return $("#ad-states option").filter(function () { return this.value.toLowerCase() === name; }).data("id");
      }

      function loadCities() {
        var id = findState();
        cities = [];
        $("#ad-cities").empty();
        if (!id) return;
        $.get("{{ url('states') }}/" + id + "/cities", function (list) {
          cities = list;
          $.each(list, function (i, c) { $("#ad-cities").append($("<option>").val(c.name)); });
        });
      }

      $("#ad-state").on("change", function () {
        $("#ad-city").val("");
        loadCities();
      });

      $(".addr-open").on("click", function () {
        var a = $(this).data("address");
        var $form = $(".address-form");
        $form[0].reset();
        editId = a ? a.id : null;
        editType = a ? a.address_type : null;

        if (a) {
          $.each(["name", "phone", "pincode", "address_line_1", "address_line_2"], function (i, key) {
            $form.find('[name="' + key + '"]').val(a[key]);
          });
          $("#ad-state").val(a.state);
          $("#ad-city").val(a.city);
          $form.find('[name="address_type"]').prop("checked", false)
            .filter('[value="' + a.address_type + '"]').prop("checked", true);
          $form.find('[name="is_default"]').prop("checked", a.is_default);
        }

        loadCities();
        $(".addr-form").slideDown(250);
      });

      $(".addr-cancel").on("click", function () { $(".addr-form").slideUp(250); });

      $(".address-form").on("submit", function (e) {
        e.preventDefault();
        var data = {};
        $(this).serializeArray().forEach(function (f) { data[f.name] = f.value; });
        var cityName = $.trim($("#ad-city").val()).toLowerCase();
        var city = cities.filter(function (c) { return c.name.toLowerCase() === cityName; })[0];
        data.state_id = findState() || "";
        data.city_id = city ? city.id : "";
        data.address_type = data.address_type || editType || "home";
        if (editId) data._method = "PUT";

        request(editId ? addressUrl + "/" + editId : addressUrl, data).done(function () {
          location.hash = "tab-5";
          location.reload();
        });
      });

      $(".js-addr-remove").on("click", function () {
        if (!confirm("Remove this address?")) return;
        request(addressUrl + "/" + $(this).data("id"), { _method: "DELETE" }).done(function () {
          location.hash = "tab-5";
          location.reload();
        });
      });
    });
  </script>
@endpush