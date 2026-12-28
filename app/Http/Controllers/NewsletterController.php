<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class NewsletterController extends Controller
{
    // POST /newsletter/subscribe (JSON) - the home page subscribe form
    public function subscribe(Request $request)
    {
        // honeypot: real visitors never fill this hidden field
        if ($request->filled('website')) {
            return response()->json(['status' => true, 'message' => 'Thank you for subscribing!']);
        }

        $data = $request->validate([
            'email' => 'required|email:rfc|max:150',
            'whatsapp_number' => ['nullable', 'regex:/^[6-9]\d{9}$/'],
            'whatsapp_opt_in' => $request->filled('whatsapp_number') ? 'accepted' : 'nullable',
        ], [
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'whatsapp_number.regex' => 'Please enter a valid 10 digit WhatsApp number.',
            'whatsapp_opt_in.accepted' => 'Please tick the WhatsApp consent box.',
        ]);

        $whatsapp = empty($data['whatsapp_number']) ? [] : [
            'whatsapp_number' => '91' . $data['whatsapp_number'],
            'whatsapp_opt_in' => true,
        ];

        $subscriber = NewsletterSubscriber::firstOrCreate(
            ['email' => Str::lower(trim($data['email']))],
            ['status' => 1, 'ip_address' => $request->ip()] + $whatsapp
        );

        $message = 'Thank you for subscribing!';

        if (!$subscriber->wasRecentlyCreated) {
            $message = $subscriber->status
                ? ($whatsapp ? 'Your WhatsApp number has been saved.' : "You're already subscribed with this email.")
                : 'Welcome back! You have been subscribed again.';

            // dobara subscribe karne par purana WhatsApp consent apne aap active na ho
            $reset = $subscriber->status ? [] : ['whatsapp_opt_in' => false];

            $subscriber->update(array_merge(['status' => 1], $reset, $whatsapp));
        }

        return response()->json(['status' => true, 'message' => $message]);


    }
}