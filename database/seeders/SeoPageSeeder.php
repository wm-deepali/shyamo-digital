<?php

namespace Database\Seeders;

use App\Models\SeoPage;
use Illuminate\Database\Seeder;

class SeoPageSeeder extends Seeder
{
    public function run(): void
    {
        // route name => [page name, group, path, meta title, meta description, index?, priority, changefreq]
        // Detail routes (category.show, product.show, blog.detail, page.show) are left out on purpose:
        // a route-level row would override every record's own title.
        $pages = [
            'home' => ['Home', 'Main', '/', 'Goolie | Mobile Accessories & Mobile Covers Online', 'Shop chargers, earbuds, cables, power banks and mobile covers online at Goolie. Find accessories that suit your phone and budget.', true, 1.0, 'daily'],
            'categories' => ['All Categories', 'Shop', '/categories', 'All Categories | Goolie', 'Explore every Goolie category, from charging essentials to stylish mobile covers, and find what your phone needs.', true, 0.9, 'weekly'],
            'products' => ['Shop All', 'Shop', '/products', 'Shop All Mobile Accessories | Goolie', 'Browse chargers, earbuds, cables, power banks and covers. Filter by phone model, budget and usage.', true, 0.9, 'daily'],
            'about' => ['About Us', 'Company', '/about', 'About Goolie | A Brand by Shyamo Digital', 'Get to know Goolie, the mobile accessories and covers brand backed by Shyamo Digital.', true, 0.6, 'monthly'],
            'contact' => ['Contact Us', 'Support', '/contact', 'Contact Us | Goolie', 'Have a question about a product or an order? Get in touch with the Goolie support team.', true, 0.6, 'monthly'],
            'faqs' => ['FAQs', 'Support', '/faqs', 'Frequently Asked Questions | Goolie', 'Quick answers about compatibility, orders, payments, delivery and returns at Goolie.', true, 0.5, 'monthly'],
            'service-centres' => ['Service Centre', 'Support', '/service-centres', 'Find a Service Centre | Goolie', 'Search Goolie service centres by PIN code, city or state and get directions.', true, 0.5, 'monthly'],
            'blogs' => ['Blog', 'Content', '/blogs', 'Blog | Buying Guides & Tips | Goolie', 'Buying guides, care tips and style ideas for chargers, earbuds, cables and phone covers.', true, 0.7, 'weekly'],

            // private pages: not indexed, not in sitemap
            'cart' => ['Cart', 'Account', '/cart', 'Your Cart | Goolie', null, false, 0.1, 'never'],
            'checkout' => ['Checkout', 'Account', '/checkout', 'Checkout | Goolie', null, false, 0.1, 'never'],
            'payment' => ['Payment', 'Account', '/payment', 'Payment | Goolie', null, false, 0.1, 'never'],
            'user.login' => ['Login', 'Account', '/user/login', 'Login | Goolie', null, false, 0.1, 'never'],
            'user.register' => ['Register', 'Account', '/user/register', 'Create Account | Goolie', null, false, 0.1, 'never'],
            'user.dashboard.index' => ['My Account', 'Account', '/user/dashboard', 'My Account | Goolie', null, false, 0.1, 'never'],
            'order.success' => ['Order Success', 'Account', '/order-success', 'Order Placed | Goolie', null, false, 0.1, 'never'],
        ];

        foreach ($pages as $key => [$name, $group, $path, $title, $desc, $index, $priority, $freq]) {
            // firstOrCreate: running again never overwrites admin edits
            SeoPage::firstOrCreate(['page_key' => $key], [
                'page_name' => $name,
                'page_group' => $group,
                'slug' => $path,
                'meta_title' => $title,
                'meta_description' => $desc,
                'robots' => $index ? 'index, follow' : 'noindex, nofollow',
                'og_type' => 'website',
                'twitter_card' => 'summary_large_image',
                'in_sitemap' => $index,
                'sitemap_priority' => $priority,
                'sitemap_changefreq' => $freq,
                'is_active' => true,
            ]);
        }
    }
}