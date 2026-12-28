<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Customer;
use App\Models\SmsTemplate;
use App\Models\Wishlist;
use App\Services\Email\EmailDispatcher;
use App\Services\Sms\SmsDispatcher;
use App\Services\Tracking\CartTracker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class CustomerAuthController extends Controller
{
    /* ═══════════════ PAGES (modal opens on the previous page) ═══════════════ */

    public function registerForm(Request $request)
    {
        return $this->openAuthModal($request, 'register');
    }

    public function loginForm(Request $request)
    {
        return $this->openAuthModal($request, 'login');
    }

    private function openAuthModal(Request $request, string $tab)
    {
        if (Auth::guard('customer')->check()) {
            return redirect()->route('user.dashboard.index');
        }

        $back = $this->safeUrl($request->input('redirect')) ?? route('home');
        session(['url.intended' => $back]);

        return redirect($back)->with('open_auth', $tab);
    }

    /* ═══════════════ MOBILE OTP ═══════════════ */

    public function sendOtp(Request $request)
    {
        $data = $request->validate(
            [
                'mobile' => ['required', 'regex:/^[6-9]\d{9}$/'],
                'purpose' => ['required', 'in:login,register'],
            ],
            ['mobile.regex' => 'Enter a valid 10 digit mobile number.']
        );

        $mobile = $data['mobile'];

        if ($data['purpose'] === 'register' && Customer::where('mobile', $mobile)->exists()) {
            return $this->fail('This mobile number is already registered. Please login.');
        }

        $template = SmsTemplate::where('event_key', 'otp')->first();

        if (!$template?->enabled) {
            return $this->fail('OTP is not available right now. Please login with email.');
        }

        $extras = $template->extra_settings ?? [];
        $length = (int) ($extras['otp_length'] ?? 6);
        $expiry = (int) ($extras['otp_expiry'] ?? 10);
        $maxSends = (int) ($extras['max_retries'] ?? 3);

        // Max OTP sends per mobile per hour
        Cache::add("otp_sends_{$mobile}", 0, now()->addHour());

        if (Cache::increment("otp_sends_{$mobile}") > $maxSends) {
            return $this->fail('Too many OTP requests. Please try again later.');
        }

        $otp = (string) random_int(10 ** ($length - 1), (10 ** $length) - 1);

        Cache::put("otp_{$mobile}", ['hash' => Hash::make($otp), 'attempts' => 0, 'expires' => now()->addMinutes($expiry)], now()->addMinutes($expiry));

        try {
            SmsDispatcher::send('otp', $mobile, [
                '{otp}' => $otp,
                '{otp_expiry}' => (string) $expiry,
                '{brand_name}' => config('app.name'),
                '{store_name}' => config('app.name'),
                '{website_url}' => url('/'),
            ]);
        } catch (\Throwable $e) {
            Log::error('OTP SMS failed: ' . $e->getMessage());

            return $this->fail('Could not send OTP. Please try again.');
        }

        return response()->json([
            'success' => true,
            'message' => "OTP sent to {$mobile}.",
            'length' => $length,
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $data = $request->validate([
            'mobile' => ['required', 'regex:/^[6-9]\d{9}$/'],
            'otp' => ['required', 'digits_between:4,8'],
        ]);

        $key = "otp_{$data['mobile']}";
        $record = Cache::get($key);

        if (!$record) {
            return $this->fail('OTP expired. Please request a new one.');
        }

        if (!Hash::check($data['otp'], $record['hash'])) {
            $record['attempts']++;

            $record['attempts'] >= 5
                ? Cache::forget($key)
                : Cache::put($key, $record, $record['expires']);

            return $this->fail('Invalid OTP.');
        }

        Cache::forget($key);
        session(['verified_mobile' => $data['mobile']]);

        $customer = Customer::where('mobile', $data['mobile'])->first();

        if (!$customer) {
            return response()->json(['success' => true, 'needs_register' => true]);
        }

        return $this->completeLogin($request, $customer, 'login', 'mobile_otp');
    }

    /* ═══════════════ EMAIL + PASSWORD ═══════════════ */

    // Used by the modal and checkout
    public function ajaxLogin(Request $request)
    {
        $data = $request->validate([
            'login_id' => ['required', 'string'],
            'password' => ['required'],
        ]);

        $login = trim($data['login_id']);
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'mobile';
        $customer = Customer::where($field, $login)->first();

        if (!$customer || !Hash::check($data['password'], (string) $customer->password)) {
            return $this->fail('Invalid email or password.');
        }

        return $this->completeLogin($request, $customer, 'login', 'email_password', $request->boolean('remember'));
    }

    // Page form login (route user.login.store)
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $guestSessionId = session()->getId();

        if (!Auth::guard('customer')->attempt($credentials, $request->boolean('remember'))) {
            return back()->withInput()->withErrors(['email' => 'Invalid email or password.']);
        }

        $this->afterLogin($request, Auth::guard('customer')->user(), $guestSessionId, 'login');

        return redirect()
            ->intended($this->afterAuthUrl())
            ->with('success', 'Login successful.')
            ->with('fire_login_event', true);
    }

    /* ═══════════════ REGISTER ═══════════════ */

    public function ajaxRegister(Request $request)
    {
        $google = $request->boolean('google') ? session('google_signup') : null;

        // Google signup: email comes from Google, not from the form
        if ($google) {
            $request->merge(['email' => $google['email']]);
        }

        $validated = $request->validate(
            [
                'name' => ['required', 'max:100', 'regex:/^[A-Za-z\s]+$/'],
                'email' => ['required', 'email', 'unique:customers,email'],
                'mobile' => ['required', 'regex:/^[6-9]\d{9}$/', 'unique:customers,mobile'],
                'alternate_mobile' => ['nullable', 'regex:/^[6-9]\d{9}$/', 'different:mobile'],
                'password' => $google ? ['nullable'] : ['required', 'min:8', 'confirmed'],
            ],
            [
                'name.regex' => 'Name should contain only letters.',
                'mobile.regex' => 'Enter a valid Indian mobile number.',
                'alternate_mobile.regex' => 'Enter a valid alternate mobile number.',
                'password.confirmed' => 'Password and confirm password do not match.',
            ]
        );

        if (session('verified_mobile') !== $validated['mobile']) {
            return response()->json([
                'success' => false,
                'otp_required' => true,
                'message' => 'Please verify your mobile number.',
            ], 422);
        }

        if ($google) {
            $validated['google_id'] = $google['google_id'];
            $validated['password'] = Str::random(32);
        }

        $customer = Customer::create($validated);

        session()->forget(['google_signup', 'verified_mobile']);

        try {
            EmailDispatcher::send('welcome', $customer->email, ['{customer_name}' => $customer->name]);
        } catch (\Throwable $e) {
            Log::warning('Welcome email failed: ' . $e->getMessage());
        }

        return $this->completeLogin($request, $customer, 'signup', $google ? 'google_oauth' : 'email_password');
    }

    /* ═══════════════ GOOGLE ═══════════════ */

    public function redirectToGoogle(Request $request)
    {
        session(['google_back' => $this->safeUrl(url()->previous()) ?? route('home')]);

        if ($url = $this->safeUrl($request->input('redirect'))) {
            session(['url.intended' => $url]);
        }

        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
        } catch (\Throwable $e) {
            Log::warning('Google login failed: ' . $e->getMessage());

            return redirect()->route('home')->with('open_auth', 'login');
        }

        $customer = Customer::where('google_id', $googleUser->id)->first()
            ?? Customer::where('email', $googleUser->email)->first();

        // Not registered: do not create the account yet, ask for the remaining details
        if (!$customer) {
            session([
                'google_signup' => [
                    'name' => $googleUser->name,
                    'email' => $googleUser->email,
                    'google_id' => $googleUser->id,
                ]
            ]);
            return redirect(session()->pull('google_back', route('home')))->with('open_auth', 'register');
        }

        if (!$customer->google_id) {
            $customer->forceFill(['google_id' => $googleUser->id])->save();
        }

        $guestSessionId = session()->getId();
        Auth::guard('customer')->login($customer);
        $this->afterLogin($request, $customer, $guestSessionId, 'login');

        session()->flash('fire_login_event', true);

        return redirect()->intended($this->afterAuthUrl());
    }

    public function logout(Request $request)
    {
        Auth::guard('customer')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    /* ═══════════════ HELPERS ═══════════════ */

    private function fail(string $message)
    {
        return response()->json(['success' => false, 'message' => $message], 422);
    }

    private function completeLogin(Request $request, Customer $customer, string $event, string $method, bool $remember = false)
    {
        // Capture BEFORE login(), because login() changes the session id
        $guestSessionId = session()->getId();

        Auth::guard('customer')->login($customer, $remember);
        session()->forget('google_signup');

        $cart = $this->afterLogin($request, $customer, $guestSessionId, $event);

        $isSignup = $event === 'signup';

        $tracking = ['ga4' => ['name' => $isSignup ? 'sign_up' : 'login', 'params' => ['method' => $method]]];

        if ($isSignup) {
            $tracking['meta'] = ['name' => 'CompleteRegistration', 'params' => ['status' => true]];
        }

        return response()->json([
            'success' => true,
            'message' => $isSignup ? 'Registration completed successfully.' : 'Login successful.',
            'csrf_token' => csrf_token(),
            'cart_subtotal' => (float) ($cart ? $cart->items()->sum('total') : 0),
            'tracking_events' => $tracking,
        ]);
    }

    private function afterLogin(Request $request, Customer $customer, string $guestSessionId, string $event): ?Cart
    {
        $this->mergeGuestCart($customer, $guestSessionId);
        $this->mergeGuestWishlist($customer, $guestSessionId);

        $request->session()->regenerate();

        $cart = Cart::where('customer_id', $customer->id)->first();

        CartTracker::linkToCustomer($customer->id, $cart?->id);
        CartTracker::track($event, $cart, [], 0, $customer->id);

        return $cart;
    }

    // Same-site URLs only, so ?redirect= can't be used as an open redirect
    private function safeUrl(?string $url): ?string
    {
        if (!$url)
            return null;
        if (str_starts_with($url, '/') && !str_starts_with($url, '//'))
            return url($url);
        $base = url('/');
        return ($url === $base || str_starts_with($url, $base . '/')) ? $url : null;
    }

    private function afterAuthUrl(): string
    {
        return \Illuminate\Support\Facades\Route::has('user.dashboard.index')
            ? route('user.dashboard.index')
            : route('home');
    }

    private function mergeGuestCart(Customer $customer, $guestSessionId)
    {
        $guestCart = Cart::with('items.addons')
            ->where('session_id', $guestSessionId)
            ->whereNull('customer_id')
            ->first();

        if (!$guestCart) {
            return;
        }

        $userCart = Cart::firstOrCreate(
            ['customer_id' => $customer->id],
            ['session_id' => $guestSessionId, 'total_amount' => 0]
        );

        if ($guestCart->id == $userCart->id) {
            return;
        }

        foreach ($guestCart->items as $item) {

            $existingItem = null;

            if ($item->addons->isEmpty()) {
                $existingItem = CartItem::where('cart_id', $userCart->id)
                    ->where('product_id', $item->product_id)
                    ->where('price_variant_id', $item->price_variant_id)
                    ->where('image_variant_id', $item->image_variant_id)
                    ->where('stock_variant_id', $item->stock_variant_id)
                    ->where('sku_variant_id', $item->sku_variant_id)
                    ->doesntHave('addons')
                    ->get()
                    ->first(fn($candidate) => $candidate->selected_attributes === $item->selected_attributes);
            }

            if ($existingItem) {
                $existingItem->quantity += $item->quantity;
                $existingItem->total = $existingItem->quantity * $existingItem->price;
                $existingItem->save();
                continue;
            }

            $newItem = CartItem::create([
                'cart_id' => $userCart->id,
                'product_id' => $item->product_id,
                'price_variant_id' => $item->price_variant_id,
                'image_variant_id' => $item->image_variant_id,
                'stock_variant_id' => $item->stock_variant_id,
                'sku_variant_id' => $item->sku_variant_id,
                'selected_attributes' => $item->selected_attributes,
                'quantity' => $item->quantity,
                'price' => $item->price,
                'total' => $item->total,
            ]);

            foreach ($item->addons as $addon) {
                $newItem->addons()->create([
                    'addon_id' => $addon->addon_id,
                    'detail' => $addon->detail,
                    'price' => $addon->price,
                ]);
            }
        }

        // Carry the guest coupon if the customer cart has none
        if (empty($userCart->coupon_code) && !empty($guestCart->coupon_code)) {
            $userCart->update([
                'coupon_id' => $guestCart->coupon_id,
                'coupon_code' => $guestCart->coupon_code,
                'discount' => $guestCart->discount,
            ]);
        }

        $userCart->update(['total_amount' => $userCart->items()->sum('total')]);

        $guestCart->items()->each(fn($item) => $item->addons()->delete());
        $guestCart->items()->delete();
        $guestCart->delete();

        $userCart->refresh();
        $userCart->recalculateTotals();
    }

    private function mergeGuestWishlist(Customer $customer, $guestSessionId)
    {
        $guestItems = Wishlist::where('session_id', $guestSessionId)->get();

        if ($guestItems->isEmpty()) {
            return;
        }

        foreach ($guestItems as $item) {
            $exists = Wishlist::where('customer_id', $customer->id)
                ->where('product_id', $item->product_id)
                ->exists();

            if (!$exists) {
                Wishlist::create([
                    'customer_id' => $customer->id,
                    'session_id' => null,
                    'product_id' => $item->product_id,
                    'expires_at' => $item->expires_at,
                ]);
            }
        }

        Wishlist::where('session_id', $guestSessionId)->delete();
    }
}