<?php

namespace Database\Seeders;

use App\Models\Collection;
use App\Models\HomeBanner;
use App\Models\Faq;
use App\Models\HomeHeading;
use App\Models\HomeItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class HomePageSeeder extends Seeder
{
    public function run(): void
    {
        $this->headings();
        $this->banner();
        $this->items();
        $this->faqs();

        // products of this collection show under "Deals & Offers"
        Collection::firstOrCreate(
            ['slug' => 'hot-deals'],
            ['name' => 'Hot Deals', 'code' => 'HOT-DEALS', 'status' => 1, 'sort_order' => 0, 'show_in_navbar' => false]
        );
    }

    private function headings(): void
    {
        foreach (HomeHeading::DEFAULTS as $key => $row) {
            HomeHeading::firstOrCreate(['key' => $key], Arr::except($row, 'name'));
        }
    }

    private function banner(): void
    {
        // skip if a banner is already added from admin
        if (HomeBanner::query()->exists()) {
            return;
        }

        (new HomeBanner)->forceFill([
            'eyebrow' => 'Mobile Accessories & Covers',
            'title' => "Power Your Everyday.\nStyle Your Device.",
            'description' => 'Discover smart mobile accessories and stylish phone covers designed to keep your everyday connected, protected and looking great.',
            'button_1_text' => 'Shop Accessories',
            'button_1_url' => '/products',
            'button_2_text' => 'Explore Mobile Covers',
            'button_2_url' => '/categories',
            'image' => $this->copyAsset('assets/images/home/banner-hero.png'),
            'status' => 1,
            'sort_order' => 1,
        ])->save();
    }

    private function items(): void
    {
        $img = 'assets/images/home/';
        $video = 'assets/video/';

        $sections = [
            'point' => [
                ['title' => 'Free Shipping above ₹{amount}'],
                ['title' => 'Secure Payments'],
                ['title' => 'Easy Returns'],
            ],

            'brand' => [
                [
                    'label' => 'Our Brand',
                    'title' => 'Power Your Everyday',
                    'description' => 'Smart mobile accessories and stylish phone covers designed for your everyday.',
                    'image' => $img . 'banner3.jpg',
                    'logo' => 'assets/images/logo.png',
                    'button_text' => 'Shop Goolie',
                    'button_url' => '/products',
                ],
                [
                    'label' => 'Our Company',
                    'title' => 'The Company Behind Goolie',
                    'description' => 'Shyamo Digital brings you reliable everyday mobile essentials you can trust.',
                    'image' => $img . 'comman1.png',
                    'logo' => 'assets/images/logo2.png',
                    'button_text' => 'View All Products',
                    'button_url' => '/products',
                ],
            ],

            // hidden until the offer is confirmed, then make it Active in admin
            'deal' => [
                [
                    'label' => 'Limited Time Deals',
                    'title' => 'Up to | 50% OFF',
                    'description' => 'Special prices on chargers, earbuds, cables, power banks and covers. Grab them before the offer ends.',
                    'image' => $img . 'banner-hero.png',
                    'button_text' => 'Shop All Deals',
                    'button_url' => '/products?collection[]=hot-deals',
                    'badge' => '₹1,500',
                    'ends_at' => '2026-12-31 23:59:59',
                    'status' => false,
                ],
            ],

            'why' => [
                [
                    'title' => 'Everyday Essentials',
                    'description' => 'Accessories for your daily mobile needs.',
                    'badge' => 'fa-solid fa-mobile-screen-button',
                    'image' => $img . 'why.png',
                ],
                [
                    'title' => 'Style Meets Function',
                    'description' => 'Products that complement your devices.',
                    'badge' => 'fa-solid fa-wand-magic-sparkles',
                ],
                [
                    'title' => 'Convenient Shopping',
                    'description' => 'Find what you need with ease.',
                    'badge' => 'fa-solid fa-bag-shopping',
                ],
                [
                    'title' => 'Customer-First Experience',
                    'description' => 'Support throughout your shopping journey.',
                    'badge' => 'fa-solid fa-headset',
                ],
            ],

            'lifestyle' => [
                [
                    'label' => 'Wireless Listening',
                    'title' => 'Music, Calls & Everything In Between',
                    'description' => 'Stay connected wherever your day takes you.',
                    'image' => $img . 'comman1.png',
                    'button_url' => '/products',
                ],
                [
                    'label' => 'Charging Your Device',
                    'title' => 'Stay Powered Through Your Day',
                    'description' => 'Chargers, cables and power banks for every routine.',
                    'image' => $img . 'comman2.png',
                    'button_url' => '/products',
                ],
                [
                    'label' => 'Protect & Style',
                    'title' => 'Add a Personal Touch to Your Phone',
                    'description' => 'Covers that fit your device and your style.',
                    'image' => $img . 'comman4.png',
                    'button_url' => '/products',
                ],
            ],

            'reel' => [
                ['title' => 'Fast Charger Demo', 'description' => 'See it in action', 'image' => $img . 'cat1.jpg', 'video' => $video . 'reel1.mp4'],
                ['title' => 'Earbuds Unboxing', 'description' => 'Sound that moves with you', 'image' => $img . 'cat6.jpg', 'video' => $video . 'reel2.mp4'],
                ['title' => 'Cover Drop Test', 'description' => 'Protection you can see', 'image' => $img . 'cat3.jpg', 'video' => $video . 'reel3.mp4'],
                ['title' => 'Everyday Carry', 'description' => 'Cables, power banks & more', 'image' => $img . 'cat4.jpg', 'video' => $video . 'reel4.mp4'],
            ],
        ];

        foreach ($sections as $section => $rows) {
            foreach ($rows as $index => $row) {
                $item = HomeItem::firstOrNew(['section' => $section, 'title' => $row['title']]);

                // never overwrite what the admin has already saved
                if ($item->exists) {
                    continue;
                }

                foreach (['image', 'logo', 'video'] as $field) {
                    if (isset($row[$field])) {
                        $row[$field] = $this->copyAsset($row[$field]);
                    }
                }

                $item->fill($row + ['sort_order' => $index + 1, 'status' => true])->save();
            }
        }
    }

    private function faqs(): void
    {
        $faqs = [
            'How can I find a cover compatible with my phone?' => 'Use the Find Accessories for Your Device section on the homepage. Choose your phone brand and model, and you will see covers made for your exact device.',
            'How do I know if a charger is compatible with my device?' => "Check your phone's charging port type and its supported charging speed. Pick a charger that matches the port and offers the same or higher wattage.",
            'How can I track my order?' => 'Once your order is shipped, you will receive tracking details. You can also check the status anytime from the My Orders section of your account.',
            'How can I contact customer support?' => 'You can reach our support team through the Contact page.',
        ];

        $order = 1;

        foreach ($faqs as $question => $answer) {
            $faq = Faq::where('question', $question)->first();

            if (!$faq) {
                (new Faq)->forceFill([
                    'question' => $question,
                    'answer' => $answer,
                    'status' => 1,
                    'show_home' => 1,
                    'sort_order' => $order,
                ])->save();
            }

            $order++;
        }
    }

    // public/assets file -> storage/app/public/home-items (same place as admin uploads)
    private function copyAsset(string $path): ?string
    {
        $source = public_path($path);

        if (!File::exists($source)) {
            $this->command?->warn("Missing file: public/{$path}");

            return null;
        }

        // separate copy per row: deleting one item must not remove another item's file
        $target = 'home-items/' . uniqid() . '-' . basename($path);

        Storage::disk('public')->put($target, File::get($source));

        return $target;
    }
}