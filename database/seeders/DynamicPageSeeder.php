<?php

namespace Database\Seeders;

use App\Models\DynamicPage;
use Illuminate\Database\Seeder;

class DynamicPageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            'privacy-policy' => 'Privacy Policy',
            'terms-conditions' => 'Terms & Conditions',
            'shipping-policy' => 'Shipping Policy',
            'refund-cancellation-policy' => 'Return & Refund Policy',
            'returns-exchange' => 'Returns & Exchange',
        ];

        foreach ($pages as $slug => $heading) {
            // jo page pehle se hai, wo change nahi hoga
            DynamicPage::firstOrCreate(
                ['slug' => $slug],
                ['heading' => $heading, 'content' => '<p>Content coming soon.</p>', 'status' => true]
            );
        }
    }
}