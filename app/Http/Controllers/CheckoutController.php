<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\City;
use App\Models\Order;
use Razorpay\Api\Api;
use App\Models\State;
use App\Models\Setting;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use App\Models\PaymentSetting;
use App\Models\CustomerAddress;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use App\Services\StockAlertService;
use App\Services\Sms\SmsDispatcher;
use Illuminate\Support\Facades\Log;
use App\Services\Tracking\CartTracker;
use App\Traits\FinalizesOrderPayment;

class CheckoutController extends Controller
{
    use FinalizesOrderPayment;

    public function __construct(protected StockAlertService $alertService)
    {
    }

    public function checkout()
    {
        $customer = auth('customer')->user(); // null for guests

        $cart = $this->currentCart();

        if (!$cart || !$cart->items()->exists()) {
            return redirect()->route('cart')->with('error', 'Your cart is empty.');
        }

        // Totals use the current default address (GST + shipping zone)
        $cart->recalculateTotals();
        $cart->refresh();

        // Load relations AFTER refresh(), because refresh() drops loaded relations
        $this->loadCartRelations($cart);

        CartTracker::track('checkout_viewed', $cart, [], 30); // no duplicate on refresh

        $addresses = $customer
            ? $customer->addresses()->with(['state', 'city'])->orderByDesc('is_default')->get()
            : collect();

        $defaultAddress = $addresses->firstWhere('is_default', true);

        $states = State::orderBy('name')->get();

        $beginCheckoutScript = \App\Services\Tracking\PixelTracker::beginCheckoutScript($cart);

        $summary = \App\Services\CartSummary::for($cart);

        $codEnabled = (bool) optional(Setting::first())->cod_enabled;

        $details = session('checkout_details', []);

        return view(
            'front-pages.checkout',
            compact('cart', 'customer', 'addresses', 'defaultAddress', 'states', 'beginCheckoutScript', 'summary', 'codEnabled', 'details')
        );
    }

    public function cities(State $state)
    {
        return response()->json(
            City::where('state_id', $state->id)->orderBy('name')->get(['id', 'name'])
        );
    }

    private function addressRules(Request $request): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => ['required', 'regex:/^[6-9]\d{9}$/'],
            'address_line_1' => 'required|string|max:255',
            'address_line_2' => 'nullable|string|max:255',
            'state_id' => 'required|exists:states,id',
            'city_id' => ['required', Rule::exists('cities', 'id')->where('state_id', $request->state_id)],
            'pincode' => ['required', 'regex:/^\d{6}$/'],
            'address_type' => 'nullable|in:shop,warehouse,other',
        ];
    }

    private function addressMessages(): array
    {
        return [
            'email.required' => 'Please enter your email in the Contact section.',
            'email.email' => 'Please enter a valid email in the Contact section.',
            'phone.regex' => 'Enter a valid 10 digit mobile number.',
            'pincode.regex' => 'Enter a valid 6 digit pincode.',
            'state_id.required' => 'Please select a state.',
            'city_id.required' => 'Please select a city.',
            'city_id.exists' => 'Please select a city from the chosen state.',
            'address_line_1.required' => 'Please enter your house / flat number.',
        ];
    }

    private function currentCart(): ?Cart
    {
        return auth('customer')->check()
            ? Cart::where('customer_id', auth('customer')->id())->first()
            : Cart::where('session_id', session()->getId())->whereNull('customer_id')->first();
    }

    private function loadCartRelations(Cart $cart): void
    {
        $cart->load([
            'items.product.images',
            'items.product.category',
            'items.priceVariant',
            'items.stockVariant',
            'items.imageVariant.images',
            'items.addons',
        ]);
    }

    // Saves the address a guest typed at checkout, once they have an account
    private function saveGuestAddress($customer): ?CustomerAddress
    {
        $details = session()->pull('checkout_details');

        if (!$details) {
            return null;
        }

        CustomerAddress::where('customer_id', $customer->id)->update(['is_default' => 0]);

        return CustomerAddress::create(
            collect($details)->only(['name', 'email', 'phone', 'address_line_1', 'address_line_2', 'state_id', 'city_id', 'pincode', 'address_type'])->all()
            + ['customer_id' => $customer->id, 'country' => 'India', 'is_default' => 1]
        );
    }

    public function storeAddress(Request $request)
    {
        $customer = auth('customer')->user(); // null for guests

        $v = $request->validate($this->addressRules($request) + [
            'business' => 'nullable|string|max:255',
            'gstin' => 'nullable|string|size:15',
        ], $this->addressMessages());

        // Guest: keep in session, saved to the account after login
        if (!$customer) {
            session(['checkout_details' => $v]);

            return response()->json(['success' => true]);
        }

        DB::transaction(function () use ($customer, $v) {
            // a new address becomes the default, because GST and shipping use the default address
            CustomerAddress::where('customer_id', $customer->id)->update(['is_default' => 0]);

            CustomerAddress::create([
                'customer_id' => $customer->id,
                'name' => $v['name'],
                'email' => $v['email'],
                'phone' => $v['phone'],
                'address_line_1' => $v['address_line_1'],
                'address_line_2' => $v['address_line_2'] ?? null,
                'country' => 'India',
                'state_id' => $v['state_id'],
                'city_id' => $v['city_id'],
                'pincode' => $v['pincode'],
                'address_type' => $v['address_type'] ?? 'shop',
                'is_default' => 1,
            ]);
        });

        Cart::where('customer_id', $customer->id)->first()?->recalculateTotals();

        return response()->json(['success' => true]);
    }

    public function updateAddress(Request $request, $id)
    {
        $customer = auth('customer')->user();

        $address = CustomerAddress::where('customer_id', $customer->id)->findOrFail($id);

        $v = $request->validate($this->addressRules($request), $this->addressMessages());

        DB::transaction(function () use ($customer, $address, $v, $request) {
            $address->update([
                'name' => $v['name'],
                'email' => $v['email'],
                'phone' => $v['phone'],
                'address_line_1' => $v['address_line_1'],
                'address_line_2' => $v['address_line_2'] ?? null,
                'state_id' => $v['state_id'],
                'city_id' => $v['city_id'],
                'pincode' => $v['pincode'],
                'address_type' => $v['address_type'] ?? 'shop',
            ]);

            if ($request->boolean('is_default')) {
                CustomerAddress::where('customer_id', $customer->id)->update(['is_default' => 0]);
                $address->update(['is_default' => 1]);
            }
        });

        Cart::where('customer_id', $customer->id)->first()?->recalculateTotals();

        return response()->json(['success' => true]);
    }

    public function changeDefaultAddress(Request $request)
    {
        $request->validate([
            'address_id' => 'required|integer',
        ]);

        $customer = auth('customer')->user();

        // Pehle ownership check, tabhi baaki addresses reset honge
        $address = CustomerAddress::where('customer_id', $customer->id)
            ->findOrFail($request->address_id);

        DB::transaction(function () use ($customer, $address) {
            CustomerAddress::where('customer_id', $customer->id)
                ->update(['is_default' => 0]);

            $address->update(['is_default' => 1]);
        });

        Cart::where('customer_id', $customer->id)->first()?->recalculateTotals();

        return response()->json(['success' => true]);
    }

    public function payment()
    {
        $customer = auth('customer')->user();

        $cart = $this->currentCart();

        if (!$cart || !$cart->items()->exists()) {
            return redirect()->route('cart')->with('error', 'Your cart is empty.');
        }

        // guest filled checkout, then logged in: save that address to the account
        if ($customer) {
            $this->saveGuestAddress($customer);
        }

        $cart->recalculateTotals();
        $cart->refresh();
        $this->loadCartRelations($cart);

        if ($customer) {
            $address = $customer->addresses()->with('city')->where('is_default', 1)->first();
            $shipTo = $address?->toArray();
            $cityName = $address?->city?->name;
        } else {
            $shipTo = session('checkout_details');
            $cityName = $shipTo ? City::find($shipTo['city_id'])?->name : null;
        }

        if (!$shipTo) {
            return redirect()->route('checkout');
        }

        $states = State::orderBy('name')->get();
        $codEnabled = (bool) optional(Setting::first())->cod_enabled;
        $summary = \App\Services\CartSummary::for($cart);

        return view(
            'front-pages.payment',
            compact('cart', 'customer', 'shipTo', 'cityName', 'states', 'codEnabled', 'summary')
        );
    }

    public function placeOrder(Request $request)
    {
        $customer = auth('customer')->user();

        $request->validate([
            'payment_method' => 'required|in:cod,razorpay',
        ]);

        // COD sirf tab jab admin ne enable kiya ho (blade check bypass ho sakta hai)
        if ($request->payment_method === 'cod' && !optional(Setting::first())->cod_enabled) {
            return response()->json([
                'success' => false,
                'message' => 'Cash on Delivery is not available.',
            ]);
        }

        $billingSame = $request->boolean('billing_same', true);

        if (!$billingSame) {
            // the page has text inputs for state and city, so convert them to ids
            $state = State::where('name', trim((string) $request->bill_state))->first();
            $city = $state
                ? City::where('state_id', $state->id)->where('name', trim((string) $request->bill_city))->first()
                : null;

            $request->merge([
                'bill_name' => $request->bill_business,
                'bill_address_line_1' => $request->bill_house,
                'bill_address_line_2' => $request->bill_street,
                'bill_state_id' => $state?->id,
                'bill_city_id' => $city?->id,
                'bill_pincode' => $request->bill_pin,
            ]);

            $request->validate([
                'bill_name' => 'required|string|max:255',
                'bill_address_line_1' => 'required|string|max:255',
                'bill_address_line_2' => 'nullable|string|max:255',
                'bill_state_id' => 'required',
                'bill_city_id' => 'required',
                'bill_pincode' => ['required', 'regex:/^\d{6}$/'],
            ], [
                'bill_name.required' => 'Please enter the billing shop / business name.',
                'bill_address_line_1.required' => 'Please enter the billing building no.',
                'bill_state_id.required' => 'Please enter a valid billing state.',
                'bill_city_id.required' => 'Please enter a valid billing city.',
                'bill_pincode.regex' => 'Enter a valid 6 digit billing pincode.',
            ]);
        }

        $address = $this->saveGuestAddress($customer)
            ?? CustomerAddress::where('customer_id', $customer->id)->where('is_default', 1)->first();

        if (!$address) {
            return response()->json([
                'success' => false,
                'message' => 'Please add a delivery address.',
            ]);
        }

        $billing = $billingSame
            ? [
                'billing_name' => $address->name,
                'billing_address_line_1' => $address->address_line_1,
                'billing_address_line_2' => $address->address_line_2,
                'billing_state_id' => $address->state_id,
                'billing_city_id' => $address->city_id,
                'billing_pincode' => $address->pincode,
            ]
            : [
                'billing_name' => $request->bill_name,
                'billing_address_line_1' => $request->bill_address_line_1,
                'billing_address_line_2' => $request->bill_address_line_2,
                'billing_state_id' => $request->bill_state_id,
                'billing_city_id' => $request->bill_city_id,
                'billing_pincode' => $request->bill_pincode,
            ];

        /* Hamesha latest address ke hisaab se GST recalc */
        Cart::where('customer_id', $customer->id)->first()?->recalculateTotals();

        $cart = Cart::with(['items.product', 'items.addons'])
            ->where('customer_id', $customer->id)
            ->first();

        if (!$cart || $cart->items->count() == 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cart is empty.'
            ]);
        }

        // never charge an amount the customer has not seen
        if (abs(\App\Services\CartSummary::for($cart)['total'] - (float) $request->expected_total) > 0.01) {
            return response()->json([
                'success' => false,
                'changed' => true,
                'message' => 'Your total has been updated. Please check it and pay again.',
            ]);
        }

        DB::beginTransaction();

        try {

            $order = Order::create([
                'customer_id' => $customer->id,
                'address_id' => $address->id,

                'order_number' => 'ORD-' . strtoupper(uniqid()),

                'customer_name' => $address->name,
                'customer_email' => $address->email,
                'customer_phone' => $address->phone,

                'address_line_1' => $address->address_line_1,
                'address_line_2' => $address->address_line_2,

                'state_id' => $address->state_id,
                'city_id' => $address->city_id,
                'pincode' => $address->pincode,

                'coupon_code' => $cart->coupon_code,

                'subtotal' => $cart->subtotal,
                'discount' => $cart->discount,
                'tax_amount' => $cart->tax_amount,
                'grand_total' => $cart->grand_total,

                'shipping_charge' => $cart->shipping_charge,
                ...$billing,

                'gst_type' => $cart->gst_type,
                'tax_inclusive' => \App\Services\Tax::enabled() ? \App\Services\Tax::inclusive() : null,

                'cgst_rate' => $cart->cgst_rate,
                'sgst_rate' => $cart->sgst_rate,
                'igst_rate' => $cart->igst_rate,

                'cgst_amount' => $cart->cgst_amount,
                'sgst_amount' => $cart->sgst_amount,
                'igst_amount' => $cart->igst_amount,

                'payment_method' => $request->payment_method,
                'payment_status' => 'pending',
                'status' => 'pending',
            ]);

            $order->statusHistory()->create([
                'status' => 'pending',
                'remarks' => 'Order placed successfully',
            ]);

            \App\Models\Notification::create([
                'customer_id' => $customer->id,
                'title' => 'Order Placed',
                'message' => 'Your order ' . $order->order_number . ' has been placed successfully.',
                'icon' => 'fa-cart-shopping',
                'color' => 'order-icon',
                'data' => [
                    'order_id' => $order->id,
                    'order_number' => $order->order_number,
                    'status' => 'pending',
                ],
            ]);

            foreach ($cart->items as $item) {

                $orderItem = OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,

                    'price_variant_id' => $item->price_variant_id,
                    'image_variant_id' => $item->image_variant_id,
                    'stock_variant_id' => $item->stock_variant_id,
                    'sku_variant_id' => $item->sku_variant_id,

                    'selected_attributes' => $item->selected_attributes,

                    'product_name' => $item->product->name ?? 'Product',
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'total' => $item->total,
                    'tax_rate' => (float) ($item->tax_rate ?? 0),
                ]);

                foreach ($item->addons as $addon) {
                    $orderItem->addons()->create([
                        'addon_id' => $addon->addon_id,
                        'detail' => $addon->detail,
                        'price' => $addon->price,
                    ]);
                }
            }

            /* COD Order */
            if ($request->payment_method == 'cod') {

                app(\App\Services\InvoiceService::class)->createIfAuto($order);

                $cart->items()->delete();
                $cart->delete();

                $this->deductOrderStock($order);

                DB::commit();

                CartTracker::track('order_placed', $cart, [
                    'order_number' => $order->order_number,
                    'method' => 'cod',
                    'amount' => (float) $order->grand_total,
                ]);

                \App\Jobs\SendMetaCapiPurchase::dispatchAfterResponse(
                    $order->id,
                    $request->ip(),
                    $request->userAgent(),
                    $request->cookie('_fbp'),
                    $request->cookie('_fbc'),
                );

                $this->sendOrderSms($order);

                try {
                    $this->sendOrderEmails($order);
                } catch (\Throwable $e) {
                    Log::warning("Order emails failed for order {$order->id}: " . $e->getMessage());
                }

                return response()->json([
                    'success' => true,
                    'type' => 'cod',
                    'message' => 'Order placed successfully.',
                    'redirect_url' => route('order.success', $order->id)
                ]);
            }

            /* Razorpay Order */
            $paymentSetting = PaymentSetting::first();

            $keyId = $paymentSetting->live_mode
                ? $paymentSetting->live_key_id
                : $paymentSetting->test_key_id;

            $keySecret = $paymentSetting->live_mode
                ? $paymentSetting->live_key_secret
                : $paymentSetting->test_key_secret;

            $api = new Api($keyId, $keySecret);

            $razorpayOrder = $api->order->create([
                'receipt' => $order->order_number,
                'amount' => round($order->grand_total * 100),
                'currency' => 'INR',
                'payment_capture' => 1
            ]);

            $order->update([
                'razorpay_order_id' => $razorpayOrder['id']
            ]);

            DB::commit();

            CartTracker::track('payment_started', $cart, [
                'order_number' => $order->order_number,
                'method' => 'razorpay',
                'amount' => (float) $order->grand_total,
            ]);

            return response()->json([
                'success' => true,
                'type' => 'razorpay',
                'order_id' => $order->id,
                'razorpay_order_id' => $razorpayOrder['id'],
                'amount' => round($order->grand_total * 100),
                'key' => $keyId,
                'customer_name' => $order->customer_name,
                'customer_email' => $order->customer_email,
                'customer_phone' => $order->customer_phone,
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            Log::error('placeOrder failed: ' . $e->getMessage(), [
                'customer_id' => $customer->id,
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to place order right now. Please try again.'
            ]);
        }
    }

    public function razorpaySuccess(Request $request)
    {
        $request->validate([
            'order_id' => 'required|integer',
            'razorpay_payment_id' => 'required',
            'razorpay_order_id' => 'required',
            'razorpay_signature' => 'required',
        ]);

        try {
            // Sirf is customer ka order
            $order = Order::where('customer_id', auth('customer')->id())
                ->findOrFail($request->order_id);

            // Payment isi order ka hona chahiye
            if ($order->razorpay_order_id !== $request->razorpay_order_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid payment details.'
                ], 422);
            }

            /* Verify Signature */
            $paymentSetting = PaymentSetting::first();

            $keyId = $paymentSetting->live_mode
                ? $paymentSetting->live_key_id
                : $paymentSetting->test_key_id;

            $keySecret = $paymentSetting->live_mode
                ? $paymentSetting->live_key_secret
                : $paymentSetting->test_key_secret;

            $api = new Api($keyId, $keySecret);

            $api->utility->verifyPaymentSignature([
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature,
            ]);

            // Row lock + already-paid check inside (webhook may have won the race)
            $this->finalizeRazorpayPayment(
                $order->id,
                $request->razorpay_payment_id,
                $request->razorpay_signature,
                'Customer Callback',
                $order->customer_id,
                $request
            );

            return response()->json([
                'success' => true,
                'redirect_url' => route('order.success', $order->id),
            ]);

        } catch (\Razorpay\Api\Errors\SignatureVerificationError $e) {

            Log::warning('Razorpay signature failed: ' . $e->getMessage(), [
                'order_id' => $request->order_id,
            ]);

            if ($order->payment_status !== 'paid') {
                $this->sendPaymentFailedSms($order);
            }

            return response()->json([
                'success' => false,
                'message' => 'Payment verification failed.'
            ], 422);

        } catch (\Exception $e) {

            Log::error('razorpaySuccess failed: ' . $e->getMessage(), [
                'order_id' => $request->order_id,
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to confirm payment. If money was deducted, please contact support.'
            ], 422);
        }
    }

    public function orderSuccess($id)
    {
        $order = Order::with([
            'items.product.images',
            'items.priceVariant',
            'items.imageVariant.images',
            'items.addons',
            'state',
            'city',
        ])
            ->where('customer_id', auth('customer')->id())
            ->findOrFail($id);

        // Refresh par Purchase event dobara fire na ho
        $purchaseScript = null;
        $sessionKey = 'purchase_tracked_' . $order->id;

        if (!session()->has($sessionKey)) {
            $purchaseScript = \App\Services\Tracking\PixelTracker::purchaseScript($order);
            session()->put($sessionKey, true);
        }

        return view('front-pages.thank-you', compact('order', 'purchaseScript'));
    }

    public function trackStep(Request $request)
    {
        $request->validate(['step' => 'required|in:login_prompt']);

        CartTracker::track($request->step, $this->currentCart(), [], 30);

        return response()->json(['success' => true]);
    }

}
