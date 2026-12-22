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
            'site_name'          => 'Orizaa in Style',
            'tagline'            => 'Handcrafted Lucknowi Chikankari',

            // logos / favicon: leave empty to use the default images in the layout
            // 'header_logo'     => null,
            // 'footer_logo'     => null,
            // 'favicon'         => null,

            'whatsapp'           => '919911645425',

            'footer_description' => 'Orizaa in Style brings you hand-embroidered Lucknowi Chikankari unstitched suits and premium collections, inspired by the timeless art of Lucknow and ready to be tailored your way.',
            'footer_copyright'   => '© ' . date('Y') . ' Orizaa in Style',

            'instagram'          => 'https://www.instagram.com/orizaa.style/',
            'facebook'           => 'https://www.facebook.com/orizaastyle/',
            'youtube'            => 'https://www.youtube.com/@OrizaaStyle',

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
        $titles = [
            'Clearance Sale - Flat 70% Off on selected collection',
            'A Touch of Lucknowi Elegance — Handcrafted Chikankari',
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
            'sub_title'       => 'A Little Privilege from Orizaa',
            'title'           => 'A Beautiful Beginning',
            'short_content'   => 'Discover your first Orizaa piece with a special welcome offer on hand-embroidered Chikankari unstitched suits and sets.',
            'coupon_text'     => 'Extra 10% Off',
            'coupon_sub_text' => 'on your first order',
            'coupon_code'     => 'ORIAZA10',
            'terms'           => [
                'Valid on all collections',
                'Free shipping above ₹2,999',
                'Limited time offer',
            ],
            // 'image'        => null, // empty = layout falls back to assets/images/new/offer.png
            'button_text'     => 'Shop Now',
            'button_link'     => '/products',
            'is_active'       => true,
        ])->save();
    }
}