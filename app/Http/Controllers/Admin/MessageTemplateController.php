<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmailTemplate;
use App\Models\SmsSetting;
use App\Models\SmsTemplate;
use App\Models\SmtpSetting;
use App\Services\Email\EmailDispatcher;
use App\Services\Sms\SmsDispatcher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MessageTemplateController extends Controller
{
    /**
     * Message templates page (Email + SMS tabs).
     */
    public function index()
    {
        $emailTemplates = EmailTemplate::whereIn('event_key', EmailTemplate::$eventKeys)
            ->get()
            ->keyBy('event_key');

        $meta = SmsTemplate::eventMeta();

        $templates = SmsTemplate::whereIn('event_key', SmsTemplate::$eventKeys)
            ->get()
            ->keyBy('event_key');

        // Seed missing SMS event rows with defaults
        foreach (SmsTemplate::$eventKeys as $key) {
            if (isset($templates[$key])) {
                continue;
            }

            $templates[$key] = SmsTemplate::create([
                'event_key' => $key,
                'enabled' => false,
                'template_type' => $meta[$key]['default_type'],
                'body' => $meta[$key]['default_body'],
                'extra_settings' => match ($key) {
                    'otp' => ['otp_length' => 6, 'otp_expiry' => 10, 'max_retries' => 3],
                    'abandoned-cart' => ['delay' => '1h'],
                    default => null,
                },
            ]);
        }

        return view('admin.admin-settings.templates', [
            'emailMeta' => EmailTemplate::eventMeta(),
            'emailTemplates' => $emailTemplates,
            'smtpSettings' => SmtpSetting::getInstance(),
            'meta' => $meta,
            'templates' => $templates,
            'smsSettings' => SmsSetting::first(),
        ]);
    }

    /* ═══════════════ EMAIL ═══════════════ */

    /**
     * POST /admin/settings/email-templates/{eventKey}
     */
    public function saveEmail(Request $request, string $eventKey): JsonResponse
    {
        if (!in_array($eventKey, EmailTemplate::$eventKeys)) {
            return response()->json(['success' => false, 'message' => 'Invalid event key.'], 422);
        }

        $validated = $request->validate([
            'enabled' => 'nullable|boolean',
            'from_name' => 'nullable|string|max:100',
            'from_email' => 'nullable|email|max:150',
            'reply_to_name' => 'nullable|string|max:100',
            'reply_to_email' => 'nullable|email|max:150',
            'cc' => 'nullable|email|max:150',
            'subject' => 'nullable|string|max:255',
            'preview_text' => 'nullable|string|max:255',
            'body' => 'nullable|string',
            'expiry_minutes' => 'nullable|integer|min:1|max:1440',
            'admin_email' => 'nullable|email|max:150',
            'stock_threshold' => 'nullable|integer|min:1',
        ]);

        $extras = [];
        if ($eventKey === 'password-reset' && isset($validated['expiry_minutes'])) {
            $extras['expiry_minutes'] = $validated['expiry_minutes'];
        }
        if (in_array($eventKey, ['new-order-alert', 'low-stock-alert'])) {
            if (isset($validated['admin_email'])) {
                $extras['admin_email'] = $validated['admin_email'];
            }
            if (isset($validated['stock_threshold'])) {
                $extras['stock_threshold'] = $validated['stock_threshold'];
            }
        }

        $template = EmailTemplate::firstOrNew(['event_key' => $eventKey]);
        $template->fill([
            'enabled' => (bool) ($validated['enabled'] ?? false),
            'from_name' => $validated['from_name'] ?? null,
            'from_email' => $validated['from_email'] ?? null,
            'reply_to_name' => $validated['reply_to_name'] ?? null,
            'reply_to_email' => $validated['reply_to_email'] ?? null,
            'cc' => $validated['cc'] ?? null,
            'subject' => $validated['subject'] ?? null,
            'preview_text' => $validated['preview_text'] ?? null,
            'body' => $validated['body'] ?? null,
            'extra_settings' => $extras ?: null,
        ]);
        $template->save();

        return response()->json(['success' => true, 'message' => "'{$eventKey}' email template saved."]);
    }

    /**
     * POST /admin/settings/email-templates/test
     */
    public function sendEmailTest(Request $request): JsonResponse
    {
        $request->validate([
            'event_key' => 'required|string',
            'email' => 'required|email',
        ]);

        $email = $request->input('email');

        $result = EmailDispatcher::sendTest(
            $request->input('event_key'),
            $email,
            $this->emailSamples($email),
            'Test Recipient'
        );

        return response()->json([
            'success' => $result['success'],
            'message' => $result['success'] ? "Test email sent to {$email}" : $result['response'],
        ]);
    }

    /* ═══════════════ SMS ═══════════════ */

    /**
     * POST /admin/settings/templates/{eventKey}
     */
    public function saveSms(Request $request, string $eventKey): JsonResponse
    {
        if (!in_array($eventKey, SmsTemplate::$eventKeys)) {
            return response()->json(['success' => false, 'message' => 'Unknown event key.'], 422);
        }

        $rules = [
            'enabled' => 'boolean',
            'dlt_template_id' => 'nullable|string|max:50',
            'template_type' => 'required|in:transactional,promotional,service-implicit,service-explicit',
            'body' => 'required|string|max:1600',
        ];

        if ($eventKey === 'otp') {
            $rules['otp_length'] = 'required|integer|in:4,6,8';
            $rules['otp_expiry'] = 'required|integer|min:1|max:60';
            $rules['max_retries'] = 'required|integer|min:1|max:10';
        }

        if ($eventKey === 'abandoned-cart') {
            $rules['cart_delay'] = 'required|in:30min,1h,2h,6h,24h';
        }

        $request->validate($rules);

        SmsTemplate::updateOrCreate(
            ['event_key' => $eventKey],
            [
                'enabled' => $request->boolean('enabled'),
                'dlt_template_id' => $request->dlt_template_id,
                'template_type' => $request->template_type,
                'body' => $request->body,
                'extra_settings' => match ($eventKey) {
                    'otp' => [
                        'otp_length' => (int) $request->otp_length,
                        'otp_expiry' => (int) $request->otp_expiry,
                        'max_retries' => (int) $request->max_retries,
                    ],
                    'abandoned-cart' => ['delay' => $request->cart_delay],
                    default => null,
                },
            ]
        );

        return response()->json(['success' => true, 'message' => 'Template saved successfully.']);
    }

    /**
     * POST /admin/settings/templates/test
     */
    public function sendSmsTest(Request $request): JsonResponse
    {
        $request->validate([
            'event_key' => 'required|string',
            'mobile' => 'required|string',
        ]);

        $result = SmsDispatcher::sendTest($request->event_key, $request->mobile, $this->smsSamples());

        if ($result['success']) {
            return response()->json(['success' => true, 'message' => "Test SMS sent to {$request->mobile}."]);
        }

        return response()->json([
            'success' => false,
            'message' => is_string($result['response'])
                ? $result['response']
                : 'Failed to send. Check provider credentials.',
        ], 422);
    }

    /* ═══════════════ SAMPLE DATA ═══════════════ */

    private function emailSamples(string $email): array
    {
        $appUrl = url('/');

        return [
            '{customer_name}' => 'Rahul Sharma',
            '{email}' => $email,
            '{store_name}' => 'Shyamo Digital',
            '{brand_name}' => 'Shyamo Digital',
            '{logo_url}' => $appUrl . '/assets/images/logo.png',
            '{tagline}' => 'Handcrafted, with heart.',
            '{shop_url}' => $appUrl,
            '{login_url}' => $appUrl . '/user/login',
            '{support_email}' => 'support@shyamo.com',
            '{support_number}' => '+91 0000000000',
            '{order_number}' => 'ORD-1089',
            '{order_date}' => '24 Jun 2026',
            '{shipped_date}' => '26 Jun 2026',
            '{delivered_date}' => '28 Jun 2026',
            '{grand_total}' => '₹3,450',
            '{item_count}' => '3',
            '{payment_method}' => 'UPI',
            '{payment_status}' => 'Paid',
            '{payment_amount}' => '₹3,450',
            '{transaction_id}' => 'TXN8472910',
            '{courier_name}' => 'Delhivery',
            '{tracking_number}' => 'DEL123456789',
            '{tracking_url}' => $appUrl . '/track/1089',
            '{expected_delivery}' => '28 Jun 2026',
            '{cancel_reason}' => 'Out of stock',
            '{refund_amount}' => '₹3,450',
            '{refund_days}' => '5-7',

            '{order_items}' => '
    <div style="display:table;width:100%;border-bottom:1px solid #e6eae9;padding:14px 0;">
        <div style="display:table-cell;width:60px;vertical-align:middle;padding-right:14px;">
            <span style="display:block;width:56px;height:56px;background:#e8efee;border-radius:4px;border:1px solid #d0d8d7;"></span>
        </div>
        <div style="display:table-cell;vertical-align:middle;">
            <div style="font-size:13px;font-weight:600;color:#1a1a1a;margin-bottom:3px;">Sample Product</div>
            <div style="font-size:11px;color:#7a9e9c;">Qty: 1</div>
        </div>
        <div style="display:table-cell;vertical-align:middle;text-align:right;font-size:14px;font-weight:700;color:#1F5552;white-space:nowrap;">
            ₹ 3,450.00
        </div>
    </div>
',

            '{order_summary}' => '
    <div style="margin-top:16px;">
        <div style="display:table;width:100%;padding:5px 0;">
            <span style="display:table-cell;font-size:13px;color:#666;">Subtotal</span>
            <span style="display:table-cell;text-align:right;font-size:13px;color:#333;">₹ 3,450.00</span>
        </div>
        <hr style="border:none;border-top:1px solid #d4dbd9;margin:10px 0;">
        <div style="display:table;width:100%;padding:5px 0;">
            <span style="display:table-cell;font-size:15px;font-weight:600;color:#1a1a1a;">Grand Total</span>
            <span style="display:table-cell;text-align:right;font-size:16px;font-weight:700;color:#1F5552;">₹ 3,450.00</span>
        </div>
    </div>
',

            '{shipping_address}' => '<div><strong>Rahul Sharma</strong><br>221B Baker Street<br>Lucknow, Uttar Pradesh - 226001<br>📞 +91-9876543210</div>',
            '{order_url}' => $appUrl . '/user/orders/1089',
            '{review_url}' => $appUrl . '/user/orders/1089',
            '{return_url}' => $appUrl . '/user/orders/1089',
            '{invoice_url}' => $appUrl . '/user/orders/1089/invoice',
            '{coupon_code}' => 'SAVE20',
            '{discount_value}' => '₹200',
            '{expiry_date}' => '30 Jun 2026',
            '{store_url}' => $appUrl,
            '{otp}' => '847291',
            '{otp_expiry}' => '10',
            '{admin_order_url}' => $appUrl . '/admin/orders/1089',
            '{report_date}' => 'Tuesday, 30 June 2026 — 4:30 PM',
            '{total_count}' => '5',
            '{critical_count}' => '2',
            '{low_count}' => '3',
            '{critical_threshold}' => '2',
            '{low_threshold}' => '5',
            '{critical_products}' => '<div style="font-size:12px;font-weight:700;color:#b22222;margin:20px 0 10px">🔴 Out of Stock (≤ 2 units)</div><div>Sample critical product row</div>',
            '{low_products}' => '<div style="font-size:12px;font-weight:700;color:#916a00;margin:20px 0 10px">🟡 Low Stock (≤ 5 units)</div><div>Sample low stock product row</div>',
            '{admin_stock_url}' => $appUrl . '/admin/stock-alerts',
        ];
    }

    private function smsSamples(): array
    {
        return [
            '{otp}' => '847291',
            '{otp_expiry}' => '10',
            '{customer_name}' => 'Test Customer',
            '{store_name}' => config('app.name'),
            '{brand_name}' => config('app.name'),
            '{order_id}' => 'ORD-TEST-001',
            '{order_amount}' => '1,000',
            '{order_date}' => now()->format('d M Y'),
            '{payment_method}' => 'UPI',
            '{expected_delivery}' => now()->addDays(3)->format('d M Y'),
            '{tracking_url}' => url('/track/test'),
            '{courier_name}' => 'Delhivery',
            '{awb_number}' => 'DEL123456789',
            '{review_url}' => url('/review/test'),
            '{cancel_reason}' => 'Customer request',
            '{refund_amount}' => '1,000',
            '{refund_days}' => '5',
            '{refund_method}' => 'original payment method',
            '{payment_amount}' => '1,000',
            '{transaction_id}' => 'TXN12345',
            '{retry_url}' => url('/retry/test'),
            '{support_number}' => '+91-9999999999',
            '{return_id}' => 'RTN-001',
            '{pickup_date}' => now()->addDay()->format('d M Y'),
            '{coupon_code}' => 'TEST20',
            '{discount_value}' => '200',
            '{expiry_date}' => now()->addDays(7)->format('d M Y'),
            '{store_url}' => url('/'),
            '{shop_url}' => route('products'),
            '{item_count}' => '3',
            '{cart_url}' => route('cart'),
            '{discount}' => '10',
            '{website_url}' => url('/'),
        ];
    }
}