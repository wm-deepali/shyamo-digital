<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageHero extends Model
{
    protected $fillable = [
        'page_key', 'eyebrow', 'title', 'description', 'image', 'tag',
        'primary_btn_text', 'primary_btn_link', 'secondary_btn_text', 'secondary_btn_link',
    ];

    private const ALL = [
        'eyebrow', 'title', 'description', 'image', 'tag',
        'primary_btn_text', 'primary_btn_link', 'secondary_btn_text', 'secondary_btn_link',
    ];

    /** Which fields each page's hero uses (drives the admin form). Keys: a-z and _ only (route rule). */
    public const PAGES = [
        'about' => ['label' => 'About Us', 'fields' => self::ALL],
        'categories' => ['label' => 'All Categories', 'fields' => self::ALL],
        'products' => ['label' => 'Shop All', 'fields' => self::ALL],
        'blogs' => ['label' => 'Blog', 'fields' => self::ALL],
        'contact' => ['label' => 'Contact Us', 'fields' => self::ALL],
        'faqs' => ['label' => 'FAQs', 'fields' => self::ALL],
        'service_centres' => ['label' => 'Service Centre', 'fields' => self::ALL],
    ];

    /** Shown until the admin saves a row for that page. A new line in title = coloured second line. */
    public const DEFAULTS = [
        'about' => [
            'eyebrow' => 'Get to Know Goolie',
            'title' => "More Than Accessories.\nA Better Everyday Mobile Experience.",
            'description' => "At Goolie, we bring together mobile accessories and stylish phone covers designed to complement your everyday life. From staying connected to expressing your personal style, we're here to make your mobile experience better.",
            'tag' => 'Made for Everyday',
            'primary_btn_text' => 'Explore Our Collection', 'primary_btn_link' => '/products',
            'secondary_btn_text' => 'Get to Know Us', 'secondary_btn_link' => '#about-story',
        ],
        'categories' => [
            'eyebrow' => 'Explore Goolie',
            'title' => "Find Everything\nYour Phone Needs.",
            'description' => "From everyday charging essentials to stylish mobile covers, explore all our collections in one place and find exactly what you're looking for.",
            'primary_btn_text' => 'Shop Accessories', 'primary_btn_link' => '/products',
        ],
        'products' => [
            'eyebrow' => 'Shop All Products',
            'title' => "Everything Your Phone\nNeeds.",
            'description' => 'Chargers, earbuds, cables, power banks and covers, all in one place. Filter by phone model, budget and usage to find your match.',
            'tag' => 'by Shyamo Digital',
            'primary_btn_text' => 'Shop All Products', 'primary_btn_link' => '#listingMain',
            'secondary_btn_text' => 'Find Your Device', 'secondary_btn_link' => '#listingCollect',
        ],
        'blogs' => [
            'eyebrow' => 'The Goolie Journal',
            'title' => "Smart Reads for\nSmarter Everyday Tech.",
            'description' => 'Buying guides, care tips and style ideas for chargers, earbuds, cables, power banks and phone covers, written to help you choose with confidence.',
            'tag' => 'Fresh Reads Weekly',
            'primary_btn_text' => 'Read Latest Stories', 'primary_btn_link' => '#blog-latest',
            'secondary_btn_text' => 'Shop Accessories', 'secondary_btn_link' => '/products',
        ],
        'contact' => [
            'eyebrow' => "We're Here to Help",
            'title' => "Let's Talk.\nWe're Just a Message Away.",
            'description' => "Have a question about a product, need help with your order or looking for the right accessory for your device? We're here to make things easier.",
            'tag' => 'Here to Help',
            'primary_btn_text' => 'Get in Touch', 'primary_btn_link' => '#contact-form',
        ],
        'faqs' => [
            'eyebrow' => 'Help & Information',
            'title' => "Frequently Asked\nQuestions",
            'description' => 'Quick answers about mobile accessories, compatibility, orders, delivery and returns, all in one place.',
            'tag' => 'Here to Help',
            'primary_btn_text' => 'Contact Our Team', 'primary_btn_link' => '/contact#contact-form',
            'secondary_btn_text' => 'Explore Collection', 'secondary_btn_link' => '/products',
        ],
        'service_centres' => [
            'eyebrow' => 'Support Near You',
            'title' => "Find a Service Centre.\nHelp is Close By.",
            'description' => 'Search by PIN code, city or centre name to find the location nearest to you.',
            'tag' => 'Service Centre',
            'primary_btn_text' => 'Find a Centre', 'primary_btn_link' => '#centres',
        ],
    ];

    /** Saved row, or an unsaved one holding the defaults. */
    public static function forPage(string $key): self
    {
        return static::where('page_key', $key)->first()
            ?? new static(['page_key' => $key] + (static::DEFAULTS[$key] ?? ['title' => '']));
    }

    public function getImageUrlAttribute(): string
    {
        return $this->image
            ? asset('storage/' . $this->image)
            : asset('assets/images/home/banner-hero.png');
    }

    // [first line, remaining lines]
    public function getTitleLinesAttribute(): array
    {
        $lines = preg_split('/\R/', trim((string) $this->title));

        return [array_shift($lines), implode(' ', $lines)];
    }
}