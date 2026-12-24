<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\OfferModal;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedSettings();
        $this->seedAnnouncements();
        $this->seedOfferModal();
    }

    private function seedSettings(): void
    {
        // One settings row only: updates it if it already exists, creates it otherwise
        $setting = Setting::first() ?? new Setting();

        $setting->fill([
            'site_name'          => 'Shyamo Digital',
            'tagline'            => 'Smart Mobile Accessories & Mobile Covers',

            // logos / favicon: leave empty to use the default images in the layout
            // 'header_logo'     => null,
            // 'footer_logo'     => null,
            // 'favicon'         => null,

            // add the client's real number and links (null clears the old Shyamo Digital ones)
            'whatsapp'           => null,
            'instagram'          => null,
            'facebook'           => null,
            'youtube'            => null,

            'footer_description' => 'Smart mobile accessories and stylish phone covers designed to keep your everyday connected, protected and looking great.',
            'footer_copyright'   => '© ' . date('Y') . ' Goolie. All Rights Reserved.',

            'currency'           => 'INR',
            'currency_symbol'    => '₹',
            'timezone'           => 'Asia/Kolkata',

            'maintenance_mode'   => false,
            'product_reviews'    => true,
            'wishlist'           => true,
            'stock_alerts'       => true,
            'cod_enabled'        => true,
        ])->save(); // saved() event clears the 'site.settings' cache
    }

    private function seedAnnouncements(): void
    {
        // remove the old Shyamo Digital announcements
        Announcement::whereIn('title', [
            'Clearance Sale - Flat 70% Off on selected collection',
            'A Touch of Lucknowi Elegance — Handcrafted Chikankari',
        ])->get()->each->delete();

        $titles = [
            'Free Shipping on Orders Above ₹499',
            'Easy Returns & Secure Payments',
            'Exclusive Deals on Mobile Accessories',
        ];

        // skips titles that already exist, so re-running is safe
        foreach ($titles as $title) {
            Announcement::firstOrCreate(['title' => $title], ['link' => null, 'status' => 1]);
        }
    }

    private function seedOfferModal(): void
    {
        // Single-row table: update the existing row or create it
        $modal = OfferModal::first() ?? new OfferModal();

        $modal->fill([
            'sub_title'       => 'A Little Welcome from Goolie',
            'title'           => 'Power Up Your First Order',
            'short_content'   => 'Get a special welcome offer on chargers, earbuds, cables, power banks and mobile covers.',
            'coupon_text'     => 'Extra 10% Off',
            'coupon_sub_text' => 'on orders above ₹999',
            'coupon_code'     => 'GOOLIE10',
            'terms'           => [
                'Valid on all accessories',
                'Free shipping above ₹499',
                'Limited time offer',
            ],
            // 'image'        => null, // empty = layout falls back to the default offer image
            'button_text'     => 'Shop Now',
            'button_link'     => '/products',
            'is_active'       => true,
        ])->save();
    }
}