<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\State;
use App\Services\Tax;
use App\Models\Setting;
use App\Models\Courier;
use App\Models\SmtpSetting;
use Illuminate\Http\Request;
use App\Models\GoogleSetting;
use App\Models\PaymentSetting;
use App\Models\InvoiceSetting;
use App\Models\ShippingSetting;
use App\Models\SmsSetting;
use App\Services\Sms\SmsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminSettingController extends Controller
{
    // Show form
    public function index(Request $request)
    {
        $states = State::all();
        $general = Setting::first();
        $smtp = SmtpSetting::first();
        $payment = PaymentSetting::first();
        $couriers = Courier::latest()->get();
        $shipping = ShippingSetting::current();
        $google_setting = GoogleSetting::current();
        $invoice_setting = InvoiceSetting::first();
        $settings = SmsSetting::first();
        $activeTab = $request->tab ?? 'general';

        return view('admin.admin-settings.index', compact(
            'smtp',
            'payment',
            'general',
            'states',
            'couriers',
            'shipping',
            'activeTab',
            'settings',
            'google_setting',
            'invoice_setting',
        ));
    }

    public function invoiceSettingStore(Request $request)
    {
        $gst = $request->boolean('gst_enabled');

        // PAN is characters 3 to 12 of the GSTIN, so fill it if left blank
        if ($gst) {
            $gstin = strtoupper(trim((string) $request->company_gstin));
            $pan = strtoupper(trim((string) $request->company_pan)) ?: substr($gstin, 2, 10);

            $request->merge(['company_gstin' => $gstin, 'company_pan' => $pan]);
        }

        $rules = [
            // Company
            'company_name' => 'required|string|max:255',
            'company_logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'company_address' => 'required|string',
            'company_state' => 'required|exists:states,id',
            'company_city' => 'required|exists:cities,id',
            'company_pincode' => 'required|string|max:10',
            'company_phone' => 'nullable|string|max:20',
            'company_email' => 'nullable|email|max:255',
            // Invoice
            'invoice_prefix' => 'required|string|max:20',
            'invoice_serial' => ['required', 'regex:/^\d{1,9}$/', 'not_regex:/^0+$/'],
            'invoice_year_format' => 'nullable|in:none,slash,year',
            'invoice_separator' => 'nullable|string|max:5',
            'invoice_date_format' => 'nullable|in:d/m/Y,d M Y,m-d-Y',
            // Tax
            'tax_type' => 'nullable|in:inclusive,exclusive',
            // Footer
            'terms_conditions' => 'nullable|string',
        ];

        // GSTIN / PAN are required only when GST is enabled
        if ($gst) {
            $rules['company_gstin'] = ['required', 'string', 'size:15', 'regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z][1-9A-Z]Z[0-9A-Z]$/i'];
            $rules['company_pan'] = ['required', 'string', 'size:10', 'regex:/^[A-Z]{5}[0-9]{4}[A-Z]$/i'];
        }

        $validated = $request->validate($rules, [
            'invoice_serial.regex' => 'Serial number must contain digits only.',
            'invoice_serial.not_regex' => 'Serial number must be 1 or more.',
        ]);

        // 0001 is saved as 1; the zeros are added back when shown
        $validated['invoice_serial'] = (int) $validated['invoice_serial'];

        // GST switch (business_type is kept in sync for any older code that still reads it)
        $validated['gst_enabled'] = $gst;
        $validated['business_type'] = $gst ? 'registered' : 'unregistered';

        // Checkboxes
        $validated['show_gst_breakup'] = $gst && $request->has('show_gst_breakup');
        $validated['auto_generate_invoice'] = $request->has('auto_generate_invoice');
        $validated['email_invoice_customer'] = $request->has('email_invoice_customer');

        if (!$gst) {
            $validated['company_gstin'] = null;
            $validated['company_pan'] = null;
        }

        // Logo upload (replace the old file)
        $existing = InvoiceSetting::first();

        if ($request->hasFile('company_logo')) {
            if ($existing?->company_logo && Storage::disk('public')->exists($existing->company_logo)) {
                Storage::disk('public')->delete($existing->company_logo);
            }
            $validated['company_logo'] = $request->file('company_logo')->store('company', 'public');
        } else {
            unset($validated['company_logo']); // keep the current logo
        }

        InvoiceSetting::updateOrCreate(['id' => 1], $validated);
        Tax::flush();

        return redirect()
            ->route('admin.admin-setting.index', ['tab' => 'gst'])
            ->with('success', 'Invoice & GST settings updated successfully.');
    }

    public static function generateInvoiceNumber()
    {
        return DB::transaction(function () {
            $setting = InvoiceSetting::lockForUpdate()->first();

            if (!$setting) {
                return 'INV/0001';
            }

            $serial = $setting->invoice_serial;

            // Indian financial year starts in April
            $fy = now()->month >= 4 ? now()->year : now()->year - 1;

            $yearPart = match ($setting->invoice_year_format) {
                'slash' => $fy . '-' . substr($fy + 1, -2),
                'year' => now()->year,
                default => '',
            };

            $parts = [];
            if (!empty($setting->invoice_prefix)) {
                $parts[] = $setting->invoice_prefix;
            }
            if (!empty($yearPart)) {
                $parts[] = $yearPart;
            }
            $parts[] = str_pad($serial, 4, '0', STR_PAD_LEFT);

            $invoiceNumber = implode(
                $setting->invoice_separator ?: '/',
                $parts
            );

            // increment next invoice number
            $setting->increment('invoice_serial');

            return $invoiceNumber;
        });
    }

    public function getCities(Request $request)
    {
        return City::where('state_id', $request->state_id)
            ->orderBy('name')
            ->get(['id', 'name']);
    }

    public function smtpSettingStore(Request $request)
    {
        $validated = $request->validate([
            'smtp_host' => 'required|string|max:255',
            'smtp_port' => 'required|integer',
            'smtp_username' => 'required|string|max:255',
            'smtp_password' => 'required|string',
            'smtp_encryption' => 'required|in:tls,ssl,none',
            'from_name' => 'nullable|string|max:255',
            'from_email' => 'nullable|email|max:255',
            'reply_to_name' => 'nullable|string|max:255',
            'reply_to_email' => 'nullable|email|max:255',
        ]);

        $validated['order_confirmation']
            = $request->has('order_confirmation');
        $validated['order_shipped']
            = $request->has('order_shipped');
        $validated['order_delivered']
            = $request->has('order_delivered');
        $validated['password_reset']
            = $request->has('password_reset');
        $validated['new_order_alert']
            = $request->has('new_order_alert');
        $validated['low_stock_alert']
            = $request->has('low_stock_alert');

        SmtpSetting::updateOrCreate(
            ['id' => 1],
            $validated
        );

        return back()->with(
            'success',
            'SMTP settings saved successfully.'
        );
    }

    public function paymentSettingStore(Request $request)
    {
        $validated = $request->validate([
            'test_key_id' => 'nullable|string|max:255',
            'test_key_secret' => 'nullable|string',
            'live_key_id' => 'nullable|string|max:255',
            'live_key_secret' => 'nullable|string',
            'test_webhook_secret' => 'nullable|string|max:255',
            'live_webhook_secret' => 'nullable|string|max:255',
        ]);

        $validated['live_mode'] = $request->has('live_mode');

        PaymentSetting::updateOrCreate(
            ['id' => 1],
            $validated
        );

        return back()->with(
            'success',
            'Payment settings saved successfully.'
        );
    }

    public function generalSettingStore(Request $request)
    {
        $general = Setting::first();

        $validated = $request->validate([
            'site_name' => 'nullable|string|max:255',
            'brand_name' => 'nullable|string|max:255',
            'brand_logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'footer_copyright' => 'nullable|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'admin_email' => 'nullable|email|max:255',
            'support_email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'business_address' => 'nullable|string',
            'business_hours' => 'nullable|string|max:500',
            'google_map_url' => 'nullable|string|max:2000',
            'footer_description' => 'nullable|string',
            'facebook' => 'nullable|url|max:255',
            'instagram' => 'nullable|url|max:255',
            'twitter' => 'nullable|url|max:255',
            'linkedin' => 'nullable|url|max:255',
            'youtube' => 'nullable|url|max:255',
            'pinterest' => 'nullable|url|max:255',
            'currency' => 'nullable|string|max:10',
            'currency_symbol' => 'nullable|string|max:10',
            'timezone' => 'nullable|string|max:100',
            'header_logo' => 'nullable|image|mimes:jpg,jpeg,png,svg,webp|max:2048',
            'footer_logo' => 'nullable|image|mimes:jpg,jpeg,png,svg,webp|max:2048',
            'favicon' => 'nullable|image|mimes:jpg,jpeg,png,ico,webp|max:1024',
            'admin_login_logo' => 'nullable|image|mimes:jpg,jpeg,png,svg,webp|max:2048',
            'admin_dashboard_logo' => 'nullable|image|mimes:jpg,jpeg,png,svg,webp|max:2048',
        ]);

        if (
            !empty($validated['google_map_url'])
            && preg_match('/src=["\']([^"\']+)["\']/', $validated['google_map_url'], $m)
        ) {
            $validated['google_map_url'] = html_entity_decode($m[1]);
        }

        $validated['maintenance_mode'] = $request->has('maintenance_mode');
        $validated['product_reviews'] = $request->has('product_reviews');
        $validated['wishlist'] = $request->has('wishlist');
        $validated['stock_alerts'] = $request->has('stock_alerts');
        $validated['cod_enabled'] = $request->has('cod_enabled');

        // Header Logo
        if ($request->hasFile('header_logo')) {
            if ($general && $general->header_logo && Storage::disk('public')->exists($general->header_logo)) {
                Storage::disk('public')->delete($general->header_logo);
            }
            $validated['header_logo'] = $request->file('header_logo')->store('settings', 'public');
        }

        if ($request->hasFile('brand_logo')) {
            if ($general?->brand_logo) {
                Storage::disk('public')->delete($general->brand_logo);
            }
            $validated['brand_logo'] = $request->file('brand_logo')->store('settings', 'public');
        }

        // Footer Logo
        if ($request->hasFile('footer_logo')) {
            if ($general && $general->footer_logo && Storage::disk('public')->exists($general->footer_logo)) {
                Storage::disk('public')->delete($general->footer_logo);
            }
            $validated['footer_logo'] = $request->file('footer_logo')->store('settings', 'public');
        }

        // Favicon
        if ($request->hasFile('favicon')) {
            if ($general && $general->favicon && Storage::disk('public')->exists($general->favicon)) {
                Storage::disk('public')->delete($general->favicon);
            }
            $validated['favicon'] = $request->file('favicon')->store('settings', 'public');
        }

        // Admin Login Page Logo
        if ($request->hasFile('admin_login_logo')) {
            if ($general && $general->admin_login_logo && Storage::disk('public')->exists($general->admin_login_logo)) {
                Storage::disk('public')->delete($general->admin_login_logo);
            }
            $validated['admin_login_logo'] = $request->file('admin_login_logo')->store('settings', 'public');
        }

        // Admin Dashboard Logo
        if ($request->hasFile('admin_dashboard_logo')) {
            if ($general && $general->admin_dashboard_logo && Storage::disk('public')->exists($general->admin_dashboard_logo)) {
                Storage::disk('public')->delete($general->admin_dashboard_logo);
            }
            $validated['admin_dashboard_logo'] = $request->file('admin_dashboard_logo')->store('settings', 'public');
        }

        Setting::updateOrCreate(
            ['id' => 1],
            $validated
        );

        return back()->with(
            'success',
            'General settings updated successfully.'
        );
    }

    public function courierStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'website_url' => 'nullable|url|max:255',
        ]);

        $validated['is_active'] =
            $request->has('is_active');

        Courier::updateOrCreate(
            ['id' => $request->id],
            $validated
        );

        return redirect()
            ->route(
                'admin.admin-setting.index',
                ['tab' => 'couriers']
            )
            ->with(
                'success',
                'Courier saved successfully.'
            );
    }

    public function courierDelete(Courier $courier)
    {
        $courier->delete();

        return redirect()
            ->route(
                'admin.admin-setting.index',
                ['tab' => 'couriers']
            )
            ->with(
                'success',
                'Courier deleted successfully.'
            );
    }

    public function googleSettingStore(Request $request)
    {
        $request->validate([
            'gtm_container_id' => 'nullable|string|max:50',
            'ga4_measurement_id' => 'nullable|string|max:50',
            'gads_conversion_id' => 'nullable|string|max:50',
            'meta_pixel_id' => 'nullable|string|max:50',
            'gsc_verify_method' => 'nullable|in:meta,file,dns',
            'gads_currency' => 'nullable|string|max:5',
        ]);

        $checkboxFields = [
            'gtm_enabled',
            'gtm_all_pages',
            'gtm_datalayer_events',
            'ga4_enabled',
            'ga4_ev_view_item',
            'ga4_ev_add_to_cart',
            'ga4_ev_remove_from_cart',
            'ga4_ev_begin_checkout',
            'ga4_ev_add_payment',
            'ga4_ev_purchase',
            'ga4_ev_refund',
            'ga4_ev_search',
            'ga4_ev_login',
            'ga4_ev_sign_up',
            'gads_enabled',
            'gads_enhanced_conversions',
            'gads_send_order_value',
            'gsc_auto_sitemap',
            'meta_enabled',
            'meta_ev_page_view',
            'meta_ev_view_content',
            'meta_ev_add_to_cart',
            'meta_ev_add_to_wishlist',
            'meta_ev_initiate_checkout',
            'meta_ev_add_payment',
            'meta_ev_purchase',
            'meta_ev_lead',
            'meta_ev_complete_reg',
            'meta_ev_search',
            'meta_advanced_matching',
        ];

        $data = $request->except(['_token']);

        foreach ($checkboxFields as $field) {
            $data[$field] = $request->boolean($field);
        }

        GoogleSetting::updateOrCreate(['id' => 1], $data);

        return redirect()
            ->route('admin.admin-setting.index', ['tab' => 'tracking'])
            ->with('success', 'Tracking settings saved successfully.');
    }


    public function shippingSettingStore(Request $request)
    {
        $rules = [
            'shipping_type' => 'required|in:weight,dimension,pcs',
            'free_delivery_threshold' => 'nullable|numeric|min:0',
            'min_weight' => 'nullable|integer|min:0',
            'weight_step' => 'required|in:100,200,250,500,1000',
            'dim_divisor' => 'required|integer|min:1',
            'min_dim_weight' => 'nullable|integer|min:0',
            'dim_step' => 'required|in:100,200,250,500,1000',
            'min_pcs' => 'nullable|integer|min:1',
        ];

        $rates = [];

        foreach (['weight', 'dim', 'pcs'] as $type) {
            foreach (['local', 'state', 'inter'] as $zone) {
                $rates[] = "{$type}_{$zone}_charge";
                $rates[] = "{$type}_{$zone}_extra";
            }
        }

        foreach ($rates as $field) {
            $rules[$field] = 'nullable|numeric|min:0';
        }

        $validated = $request->validate($rules);

        // these columns are not nullable
        foreach ($rates as $field) {
            $validated[$field] = $validated[$field] ?? 0;
        }

        ShippingSetting::updateOrCreate(['id' => 1], $validated);

        return redirect()
            ->route('admin.admin-setting.index', ['tab' => 'shipping'])
            ->with('success', 'Shipping settings saved successfully.');
    }


    public function smsSettingStore(Request $request): RedirectResponse
    {

        $request->merge([
            'enabled' => $request->has('enabled'),
            'notify_otp' => $request->has('notify_otp'),
            'notify_order_confirmed' => $request->has('notify_order_confirmed'),
            'notify_payment_received' => $request->has('notify_payment_received'),
            'notify_order_shipped' => $request->has('notify_order_shipped'),
            'notify_order_delivered' => $request->has('notify_order_delivered'),
            'notify_order_cancelled' => $request->has('notify_order_cancelled'),
            'notify_coupon' => $request->has('notify_coupon'),
            'notify_abandoned_cart' => $request->has('notify_abandoned_cart'),
        ]);

        $data = $request->validate([
            // Provider
            'provider' => ['nullable', 'string', 'in:msg91,twilio,textlocal,kaleyra,vonage,aws_sns,fast2sms,sinch'],

            // MSG91
            'msg91_auth_key' => ['nullable', 'string'],
            'msg91_route' => ['nullable', 'integer', 'in:1,4'],
            'msg91_dlt_entity_id' => ['nullable', 'string', 'max:50'],

            // Twilio
            'twilio_account_sid' => ['nullable', 'string', 'max:50'],
            'twilio_auth_token' => ['nullable', 'string'],
            'twilio_from_number' => ['nullable', 'string', 'max:20'],

            // Textlocal
            'textlocal_api_key' => ['nullable', 'string'],
            'textlocal_username' => ['nullable', 'email'],

            // Kaleyra
            'kaleyra_sid' => ['nullable', 'string', 'max:50'],
            'kaleyra_api_key' => ['nullable', 'string'],
            'kaleyra_dlt_entity_id' => ['nullable', 'string', 'max:50'],
            'kaleyra_dlt_template_id' => ['nullable', 'string', 'max:50'],

            // Vonage
            'vonage_api_key' => ['nullable', 'string', 'max:20'],
            'vonage_api_secret' => ['nullable', 'string'],
            'vonage_from' => ['nullable', 'string', 'max:15'],

            // AWS SNS
            'aws_access_key_id' => ['nullable', 'string', 'max:50'],
            'aws_secret_access_key' => ['nullable', 'string'],
            'aws_region' => ['nullable', 'string', 'max:30'],
            'aws_sms_type' => ['nullable', 'string', 'in:Transactional,Promotional'],

            // Fast2SMS
            'fast2sms_api_key' => ['nullable', 'string'],
            'fast2sms_route' => ['nullable', 'string', 'in:dlt,v3'],
            'fast2sms_language' => ['nullable', 'string', 'in:english,unicode'],

            // Sinch
            'sinch_service_plan_id' => ['nullable', 'string', 'max:50'],
            'sinch_api_token' => ['nullable', 'string'],
            'sinch_from_number' => ['nullable', 'string', 'max:20'],

            // Global
            'sender_id' => ['nullable', 'string', 'max:11'],
            'default_country_code' => ['nullable', 'digits_between:1,4'],

            // Booleans — checkboxes are absent when unchecked, so we don't require them
            'enabled' => ['nullable', 'boolean'],
            'notify_otp' => ['nullable', 'boolean'],
            'notify_payment_received' => ['nullable', 'boolean'],
            'notify_order_shipped' => ['nullable', 'boolean'],
            'notify_order_delivered' => ['nullable', 'boolean'],
            'notify_order_cancelled' => ['nullable', 'boolean'],
            'notify_abandoned_cart' => ['nullable', 'boolean'],
            'notify_order_confirmed' => ['nullable', 'boolean'],
            'notify_coupon' => ['nullable', 'boolean'],
        ]);

        // Normalise boolean fields (checkboxes send "on" or are absent)
        $booleans = [
            'enabled',
            'notify_otp',
            'notify_order_confirmed',
            'notify_payment_received',
            'notify_order_shipped',
            'notify_order_delivered',
            'notify_order_cancelled',
            'notify_coupon',
            'notify_abandoned_cart',
        ];

        foreach ($booleans as $key) {
            $data[$key] = $request->boolean($key);
        }

        // Skip saving a secret field if it was left blank (preserve existing value)
        $secrets = [
            'msg91_auth_key',
            'twilio_auth_token',
            'textlocal_api_key',
            'kaleyra_api_key',
            'vonage_api_secret',
            'aws_secret_access_key',
            'fast2sms_api_key',
            'sinch_api_token',
        ];
        foreach ($secrets as $key) {
            if (empty($data[$key])) {
                unset($data[$key]);
            }
        }

        $settings = SmsSetting::getInstance();
        $settings->update($data);

        return redirect()
            ->route(
                'admin.admin-setting.index',
                ['tab' => 'sms']
            )
            ->with('success', 'SMS settings saved successfully.');
    }

    // ── Test SMS ─────────────────────────────────────────────────────────────

    public function smsSettingTest(Request $request)
    {
        $request->validate([
            'mobile' => ['required', 'string', 'max:20'],
        ]);

        try {
            $sms = SmsService::make();
            $mobile = $sms->normalise($request->mobile);
            $result = $sms->send($mobile, 'This is a test SMS from your store. If you received this, your SMS settings are working correctly.');

            if ($result['success']) {
                return response()->json(['success' => true, 'message' => 'Test SMS sent to ' . $mobile]);
            }

            return response()->json(['success' => false, 'message' => 'Failed to send SMS. Check your credentials and try again.'], 422);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

}