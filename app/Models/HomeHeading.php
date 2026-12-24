<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeHeading extends Model
{
    // defaults are shown until the admin saves his own text
    public const DEFAULTS = [
        'category' => ['name' => 'Shop by Category', 'label' => 'Explore', 'title' => 'Shop by', 'highlight' => 'Category', 'text' => 'Find the right accessories and styles for your everyday mobile needs.'],
        'device' => ['name' => 'Find by Device', 'label' => 'Perfect Fit', 'title' => 'Find Accessories for', 'highlight' => 'Your Device', 'text' => 'Choose your smartphone brand to discover compatible covers and accessories.'],
        'best' => ['name' => 'Best Sellers', 'label' => 'Best Sellers', 'title' => 'Customer', 'highlight' => 'Favourites', 'text' => 'Explore the accessories and essentials customers love the most.'],
        'brands' => ['name' => 'Our Brands', 'label' => 'Our Brands', 'title' => 'Explore Our', 'highlight' => 'Brands', 'text' => 'Discover products from the brands available in our collection.'],
        'new' => ['name' => 'New Arrivals', 'label' => 'New Arrivals', 'title' => 'Fresh Finds,', 'highlight' => 'Just Arrived', 'text' => 'Be the first to explore our latest mobile accessories and styles.'],
        'budget' => ['name' => 'Shop by Budget', 'label' => 'Shop by Budget', 'title' => 'Great Accessories.', 'highlight' => 'Every Budget.', 'text' => 'Find your everyday essentials at a price that works for you.'],
        'group' => ['name' => 'Group Collection', 'label' => 'Featured Collection', 'title' => 'Explore', 'highlight' => '', 'text' => 'Find the styles and essentials that suit your everyday.'],
        'deals' => ['name' => 'Deals & Offers', 'label' => 'Deals & Offers', 'title' => 'Deals Worth', 'highlight' => 'Plugging Into.', 'text' => 'Discover special prices on selected mobile accessories and everyday essentials.'],
        'why' => ['name' => 'Why Goolie', 'label' => 'Why Goolie', 'title' => 'Why Make Goolie', 'highlight' => 'Your Everyday Choice?', 'text' => 'Because the little things that connect your day deserve attention too.'],
        'why_chip' => ['name' => 'Why Goolie - Image Tag', 'label' => '', 'title' => 'Made for Everyday', 'highlight' => '', 'text' => ''],
        'recent' => ['name' => 'Recently Viewed', 'label' => 'Recently Viewed', 'title' => 'Pick Up Where', 'highlight' => 'You Left Off', 'text' => 'Take another look at products you\'ve recently explored.'],
        'lifestyle' => ['name' => 'Lifestyle', 'label' => 'Lifestyle', 'title' => 'Made for Your', 'highlight' => 'Everyday Moments.', 'text' => 'From staying connected to adding a personal touch to your phone, discover accessories that fit naturally into your routine.'],
        'reviews' => ['name' => 'Reviews', 'label' => 'Reviews', 'title' => 'Loved by', 'highlight' => 'Our Customers', 'text' => 'Real experiences from people who shop with us.'],
        'reels' => ['name' => 'Reels', 'label' => 'Goolie Reels', 'title' => 'Watch. Explore.', 'highlight' => 'Get Inspired.', 'text' => 'Discover the latest trends, products and everyday tech inspiration through Goolie Reels.'],
        'faq' => ['name' => 'FAQ', 'label' => 'FAQ', 'title' => 'Got Questions?', 'highlight' => 'We\'ve Got Answers.', 'text' => 'Quick answers to the things customers ask us the most.'],
    ];

    protected $fillable = ['key', 'label', 'title', 'highlight', 'text'];

    // every heading by key: saved row over the default
    public static function allForHome(): array
    {
        $saved = static::all()->keyBy('key');

        return collect(self::DEFAULTS)->map(fn($default, $key) => $saved->has($key)
            ? array_merge($default, $saved[$key]->only('label', 'title', 'highlight', 'text'))
            : $default)->all();
    }
}