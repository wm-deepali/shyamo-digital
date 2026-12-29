<?php

namespace Database\Seeders;

use App\Models\AboutSection;
use Illuminate\Database\Seeder;

class AboutSectionSeeder extends Seeder
{
    public function run(): void
    {
        $img = 'assets/images/home/';
        // rows: [icon, title, text]
        $rows = fn(array $r) => array_map(fn($x) => ['icon' => $x[0], 'title' => $x[1], 'text' => $x[2] ?? null], $r);
        $head = fn($e, $t, $h = null, $d = null) => ['eyebrow' => $e, 'title' => $t, 'highlight' => $h, 'description' => $d];
        $btn = fn($t, $u, $n = 1) => ["button_{$n}_text" => $t, "button_{$n}_url" => $u];

        $data = [
            'story' => $head('Our Story', 'A Simple Idea.', 'A Connected Everyday.') + $btn('Explore Our Collection', '/products') + [
                'image' => $img . 'comman3.png',
                'body' => "Goolie is built around a simple idea: the accessories we use every day should make our mobile experience more convenient, expressive and enjoyable.\n\nFrom everyday charging essentials to wireless audio and mobile covers, Goolie brings different mobile needs together in one place.\n\nWe aim to make discovering the right accessories easier while bringing together products that fit different devices, preferences and everyday routines.",
                'items' => $rows([['fa-bolt', 'Charging', 'Everyday essentials'], ['fa-headphones', 'Wireless Audio', 'Music and calls'], ['fa-mobile-screen-button', 'Mobile Covers', 'Fit and style']]),
            ],
            'company' => $head('The Company Behind the Brand', 'Powered by Shyamo Digital.', 'Created for Everyday Needs.', 'Goolie is the consumer-facing mobile accessories brand backed by Shyamo Digital. Together, the focus is on building a convenient online destination for discovering mobile accessories and covers.') + $btn('Discover Goolie', '/products') + [
                'items' => [
                    ['title' => 'Goolie', 'label' => 'Consumer Brand', 'image' => 'assets/images/logo2.png'],
                    ['title' => 'Shyamo Digital', 'label' => 'Parent Company', 'image' => 'assets/images/logo.png'],
                ],
            ],
            'purpose' => $head('Our Purpose', 'Making Everyday Mobile Life', 'More Convenient.', 'Our purpose is to bring useful mobile essentials and personal style together, helping people find accessories that suit their devices and daily needs.') + [
                'items' => $rows([['fa-bolt', 'Everyday Convenience', 'Accessories for the moments that keep you connected.'], ['fa-wand-magic-sparkles', 'Personal Expression', 'Covers and styles that complement your device.'], ['fa-magnifying-glass', 'Easy Discovery', 'A simpler way to explore mobile essentials.'], ['fa-mobile-screen-button', 'Right Fit', 'Accessories that suit your device and daily needs.']]),
            ],
            'offer' => $head('What We Offer', 'Everything Your Mobile Needs,', 'in One Place.', 'Explore a collection of mobile accessories and covers made for different everyday needs, devices and preferences.') + $btn('Explore Accessories', '/categories') + $btn('Explore Mobile Covers', '/categories', 2) + [
                'image' => $img . 'comman5.png',
                'items' => $rows([['fa-plug', 'Chargers & Adapters'], ['fa-headphones', 'Earbuds & Earphones'], ['fa-charging-station', 'Charging Cables'], ['fa-layer-group', 'Other available accessories'], ['fa-wand-magic-sparkles', 'Stylish Covers'], ['fa-mobile-screen-button', 'Transparent Cases'], ['fa-palette', 'Printed Covers'], ['fa-shield-halved', 'Protective Cases']]),
            ],
            'vision' => $head('Looking Ahead', 'Building a More Connected Everyday.', null, 'Our vision is to continue growing Goolie as a convenient destination for mobile accessories and covers, bringing together useful products, thoughtful discovery and a shopping experience that keeps getting better.') + $btn('Explore Goolie', '/products') + [
                'image' => $img . 'banner3.jpg',
                'items' => $rows([['fa-bag-shopping', 'One Convenient Destination', 'Mobile accessories and covers in one place.'], ['fa-magnifying-glass', 'Thoughtful Discovery', 'Finding the right product, made simpler.'], ['fa-arrow-trend-up', 'Always Getting Better', 'A shopping experience that keeps improving.']]),
            ],
            'mission' => $head('What Drives Us', 'Making Mobile Life Simple and Personal.', null, 'Our mission is to make discovering mobile accessories and covers simple, clear and enjoyable, with useful products that suit your devices, your style and your daily needs.') + $btn('Shop Accessories', '/products') + [
                'image' => $img . 'bg.jpg',
                'items' => $rows([['fa-bolt', 'Useful Everyday Products', 'Essentials for charging, listening and staying connected.'], ['fa-mobile-screen-button', 'The Right Fit', 'Accessories that suit your smartphone model.'], ['fa-wand-magic-sparkles', 'Personal Style', 'Covers and looks that complement your preferences.']]),
            ],
            'approach' => $head('Our Approach', 'Thoughtful Choices.', 'Better Shopping Experiences.', 'We believe finding the right mobile accessory should feel simple, clear and convenient.') + [
                'items' => $rows([['fa-mobile-screen-button', 'Device Compatibility', 'Helping customers explore products suited to their smartphone models.'], ['fa-magnifying-glass', 'Easy Product Discovery', 'Making it easier to browse accessories by category, brand and budget.'], ['fa-headset', 'Customer-Focused Experience', 'Keeping convenience and helpful information at the centre of shopping.'], ['fa-bag-shopping', 'Everyday Essentials', 'Bringing useful mobile products and personal style together.']]),
            ],
            'difference' => $head('The Goolie Difference', 'Why Make Goolie', 'Your Everyday Choice?', 'A shopping experience designed around the products you use, the devices you own and the convenience you expect.') + [
                'image' => $img . 'comman4.png',
                'items' => $rows([['fa-bolt', 'Accessories for Every Day', 'Explore essentials for charging, listening and staying connected.'], ['fa-wand-magic-sparkles', 'Style That Fits You', 'Find mobile covers that complement your preferences.'], ['fa-magnifying-glass', 'Shop with Clarity', 'Explore product information and compatibility before choosing.'], ['fa-bag-shopping', 'Convenient Shopping', 'Discover, compare and shop from one destination.']]),
            ],
            'steps' => $head('Shopping Made Simple', 'From Discovery to Delivery,', 'Made Easy.', "Finding the right mobile accessory shouldn't be complicated. Explore, choose and shop with a simple online experience.") + [
                'items' => array_map(fn($x, $i) => ['icon' => $x[0], 'label' => 'Step 0' . ($i + 1), 'title' => $x[1], 'text' => $x[2]], $s = [['fa-compass', 'Discover', 'Browse mobile accessories and covers that match your needs.'], ['fa-circle-check', 'Choose', 'Check product details, variants and smartphone compatibility.'], ['fa-cart-shopping', 'Order', 'Add your favourites to the cart and complete your purchase securely.'], ['fa-truck-fast', 'Receive', 'Track your order and receive your products at your doorstep.']], array_keys($s)),
            ],
            'founder' => $head('Meet the Founder', 'The Person Behind', 'Goolie.', 'Goolie started with a simple belief: everyday mobile accessories should be easy to find, easy to trust and a pleasure to use.') + [
                'body' => 'We want every customer to find the right accessory for their device without confusion, and to enjoy the experience of shopping with us.',
                'image' => $img . 'comman3.png',
                'button_1_text' => 'Founder Name',
                'button_2_text' => 'Shyamo Digital',
                'items' => $rows([['fa-bolt', 'Everyday Convenience'], ['fa-wand-magic-sparkles', 'Personal Style'], ['fa-headset', 'Customer First']]),
            ],
            'cta' => $head('Still Need Help?', 'We Would Love to', 'Hear from You', 'Our support team is here to help with your questions.') + $btn('Contact Our Team', '/contact#contact-form') + $btn('Explore Collection', '/products', 2),
        ];

        foreach (array_keys($data) as $i => $key) {
            AboutSection::updateOrCreate(['key' => $key], $data[$key] + ['sort_order' => $i, 'status' => 1]);
        }
    }
}