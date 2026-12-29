<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class AboutSection extends Model
{
    public const CACHE_KEY = 'about.sections';

    /*
    | Admin + page config, in display order.
    |
    |  label   : name in the admin
    |  where   : short note shown in the admin list
    |  fields  : columns of this table the section uses
    |  labels  : optional field label overrides
    |  items   : repeated rows saved in the `items` JSON column
    |            label / max / primary (a row with this field empty is skipped) / fields / labels
    */
    public const SECTIONS = [
        'story' => [
            'label' => 'Our Story',
            'where' => 'Our Story section',
            'fields' => ['eyebrow', 'title', 'highlight', 'body', 'image', 'button_1_text', 'button_1_url'],
            'labels' => ['body' => 'Story Text (first paragraph is the lead)'],
            'items' => ['label' => 'Pillars', 'max' => 3, 'primary' => 'title', 'fields' => ['icon', 'title', 'text']],
        ],
        'company' => [
            'label' => 'Company & Brand',
            'where' => 'Company & Brand section',
            'fields' => ['eyebrow', 'title', 'highlight', 'description', 'button_1_text', 'button_1_url'],
            'items' => ['label' => 'Logo Cards (brand first)', 'max' => 2, 'primary' => 'title', 'fields' => ['image', 'title', 'label']],
        ],
        'purpose' => [
            'label' => 'Our Purpose',
            'where' => 'Our Purpose section',
            'fields' => ['eyebrow', 'title', 'highlight', 'description'],
            'items' => ['label' => 'Cards', 'max' => 8, 'primary' => 'title', 'fields' => ['icon', 'title', 'text']],
        ],
        'offer' => [
            'label' => 'What We Offer',
            'where' => 'What We Offer section',
            'fields' => ['eyebrow', 'title', 'highlight', 'description', 'image', 'button_1_text', 'button_1_url', 'button_2_text', 'button_2_url'],
            'items' => ['label' => 'Categories', 'max' => 12, 'primary' => 'title', 'fields' => ['icon', 'title']],
        ],
        'vision' => [
            'label' => 'Our Vision',
            'where' => 'Our Vision section',
            'fields' => ['eyebrow', 'title', 'description', 'image', 'button_1_text', 'button_1_url'],
            'items' => ['label' => 'Points', 'max' => 3, 'primary' => 'title', 'fields' => ['icon', 'title', 'text']],
        ],
        'mission' => [
            'label' => 'Our Mission',
            'where' => 'Our Mission section',
            'fields' => ['eyebrow', 'title', 'description', 'image', 'button_1_text', 'button_1_url'],
            'items' => ['label' => 'Points', 'max' => 3, 'primary' => 'title', 'fields' => ['icon', 'title', 'text']],
        ],
        'approach' => [
            'label' => 'Our Approach',
            'where' => 'Our Approach section',
            'fields' => ['eyebrow', 'title', 'highlight', 'description'],
            'items' => ['label' => 'Cards', 'max' => 8, 'primary' => 'title', 'fields' => ['icon', 'title', 'text']],
        ],
        'difference' => [
            'label' => 'The Goolie Difference',
            'where' => 'The Goolie Difference section',
            'fields' => ['eyebrow', 'title', 'highlight', 'description', 'image'],
            'items' => ['label' => 'Points', 'max' => 4, 'primary' => 'title', 'fields' => ['icon', 'title', 'text']],
        ],
        'steps' => [
            'label' => 'Shopping Steps',
            'where' => 'Shopping Steps section',
            'fields' => ['eyebrow', 'title', 'highlight', 'description'],
            'items' => ['label' => 'Steps', 'max' => 4, 'primary' => 'title', 'fields' => ['icon', 'label', 'title', 'text']],
        ],
        'founder' => [
            'label' => 'Meet the Founder',
            'where' => 'Meet the Founder section',
            'fields' => ['eyebrow', 'title', 'highlight', 'description', 'body', 'image', 'button_1_text', 'button_2_text'],
            'labels' => ['body' => 'Founder Quote', 'button_1_text' => 'Founder Name', 'button_2_text' => 'Company / Designation'],
            'items' => ['label' => 'Values', 'max' => 3, 'primary' => 'title', 'fields' => ['icon', 'title']],
        ],
        'cta' => [
            'label' => 'Call To Action',
            'where' => 'Call To Action section',
            'fields' => ['eyebrow', 'title', 'highlight', 'description', 'button_1_text', 'button_1_url', 'button_2_text', 'button_2_url'],
            'labels' => ['highlight' => 'Second Line of Title'],
        ],
    ];

    protected $fillable = [
        'key',
        'eyebrow',
        'title',
        'highlight',
        'description',
        'body',
        'image',
        'image2',
        'button_1_text',
        'button_1_url',
        'button_2_text',
        'button_2_url',
        'items',
        'sort_order',
        'status',
    ];

    protected $casts = [
        'items' => 'array',
        'status' => 'boolean',
    ];

    protected static function booted()
    {
        static::saved(fn() => Cache::forget(self::CACHE_KEY));
        static::deleted(fn() => Cache::forget(self::CACHE_KEY));
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /*
    |--------------------------------------------------------------------------
    | active sections keyed by `key`, cached for 1 hour
    | usage: $about = AboutSection::keyed();  $about->get('story')
    |--------------------------------------------------------------------------
    */

    public static function keyed()
    {
        return Cache::remember(self::CACHE_KEY, 3600, function () {
            return static::active()->ordered()->get()->keyBy('key');
        });
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS / ACCESSORS
    |--------------------------------------------------------------------------
    */

    // stored path -> public url
    //   uploaded file  "about/x.webp"            -> storage/about/x.webp
    //   bundled image  "assets/images/home/x.jpg" -> public/assets/images/home/x.jpg
    //   full url       "https://..."              -> as is
    public static function fileUrl(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        $path = ltrim($path, '/');

        return Str::startsWith($path, 'assets/') ? asset($path) : asset('storage/' . $path);
    }

    public function getImageUrlAttribute(): ?string
    {
        return self::fileUrl($this->image);
    }

    public function getImage2UrlAttribute(): ?string
    {
        return self::fileUrl($this->image2);
    }

    // `body` split into paragraphs (blank line = new paragraph)
    public function getParagraphsAttribute(): array
    {
        return collect(preg_split('/\R{2,}/', trim((string) $this->body)))
            ->map(fn($p) => trim($p))->filter()->values()->all();
    }

    // `items` as a collection of rows, each with its image resolved to `image_url`
    public function getRowsAttribute()
    {
        return collect($this->items ?? [])->map(function ($row) {
            $row['image_url'] = self::fileUrl($row['image'] ?? null);
            return $row;
        });
    }
}