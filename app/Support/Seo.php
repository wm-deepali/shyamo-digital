<?php

namespace App\Support;

use App\Models\SeoPage;
use App\Models\Setting;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

/** Builds $seoOverride: the admin's SEO row + record data + one JSON-LD @graph. */
class Seo
{
    public static function home(): SeoPage
    {
        return self::make([], [], [
            '@type' => 'WebSite',
            '@id' => url('/') . '#website',
            'url' => url('/'),
            'name' => self::siteName(),
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => url('products') . '?q={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ]);
    }

    // about, contact, categories, service centres
    public static function basic(string $name, string $type = 'WebPage'): SeoPage
    {
        return self::make([], [$name => url()->current()], self::page($type, $name));
    }

    public static function category($category, $sub, $products): SeoPage
    {
        $name = $sub->name ?? $category->name;
        $crumbs = [
            'All Categories' => route('categories'),
            $category->name => route('category.show', $category->slug),
        ];
        if ($sub) {
            $crumbs[$sub->name] = route('category.show', $category->slug) . '?sub=' . $sub->slug;
        }

        return self::make([
            'meta_title' => $category->meta_title ?: $category->name . ' | ' . self::siteName(),
            'meta_description' => $category->meta_description ?: $category->sub_title,
            'og_image' => $category->image_url,
        ], $crumbs, self::page('CollectionPage', $name) + ['mainEntity' => self::itemList($products)]);
    }

    public static function products($products): SeoPage
    {
        // search result pages should not be indexed
        $values = request()->filled('q') ? ['robots' => 'noindex, follow'] : [];

        return self::make($values, ['Shop All' => route('products')],
            self::page('CollectionPage', 'Shop All') + ['mainEntity' => self::itemList($products)]);
    }

    public static function product($product): SeoPage
    {
        $desc = self::text($product->meta_description ?: ($product->short_description ?: $product->description));
        $url = url('product/' . $product->slug);
        $inStock = $product->variants->isNotEmpty()
            ? $product->variants->sum('stock') > 0
            : $product->stock > 0;

        $schema = array_filter([
            '@type' => 'Product',
            'name' => $product->name,
            'sku' => $product->sku,
            'description' => $desc,
            'image' => self::abs($product->display_image),
            'category' => $product->category?->name,
            'offers' => [
                '@type' => 'Offer',
                'url' => $url,
                'priceCurrency' => 'INR',
                'price' => number_format((float) $product->price, 2, '.', ''),
                'availability' => 'https://schema.org/' . ($inStock ? 'InStock' : 'OutOfStock'),
                'itemCondition' => 'https://schema.org/NewCondition',
            ],
            'aggregateRating' => $product->approved_reviews_count ? [
                '@type' => 'AggregateRating',
                'ratingValue' => round((float) $product->avg_rating, 1),
                'reviewCount' => $product->approved_reviews_count,
            ] : null,
        ]);

        $crumbs = $product->category
            ? [$product->category->name => route('category.show', $product->category->slug)]
            : [];

        return self::make([
            'meta_title' => $product->meta_title ?: $product->name . ' | ' . self::siteName(),
            'meta_description' => $desc,
            'og_image' => self::abs($product->display_image),
            'og_type' => 'product',
        ], $crumbs + [$product->name => $url], $schema);
    }

    public static function cms($page): SeoPage
    {
        $title = $page->meta_title ?: ($page->title ?: $page->name);

        return self::make([
            'meta_title' => $title,
            'meta_description' => $page->meta_description,
        ], [$title => url()->current()], self::page('WebPage', $title));
    }

    public static function faqs($faqs): SeoPage
    {
        $questions = $faqs->flatten()->map(fn($f) => [
            '@type' => 'Question',
            'name' => $f->question,
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => trim(strip_tags((string) $f->answer))],
        ])->values()->all();

        return self::make([], ['FAQs' => route('faqs')],
            $questions ? ['@type' => 'FAQPage', 'mainEntity' => $questions] : null);
    }

    public static function blogs($blogs): SeoPage
    {
        $items = collect($blogs->items())->values()->map(fn($b, $i) => [
            '@type' => 'ListItem',
            'position' => $i + 1,
            'url' => route('blog.detail', $b->slug),
            'name' => $b->title,
        ])->all();

        return self::make([], ['Blog' => route('blogs')],
            self::page('CollectionPage', 'Blog') + ['mainEntity' => ['@type' => 'ItemList', 'itemListElement' => $items]]);
    }

    public static function blog($blog): SeoPage
    {
        $desc = self::text($blog->meta_description ?: $blog->short_description);
        $url = route('blog.detail', $blog->slug);

        return self::make([
            'meta_title' => $blog->meta_title ?: $blog->title,
            'meta_description' => $desc,
            'og_image' => self::abs($blog->image_url),
            'og_type' => 'article',
        ], ['Blog' => route('blogs'), $blog->title => $url], array_filter([
            '@type' => 'BlogPosting',
            'headline' => $blog->title,
            'description' => $desc,
            'image' => self::abs($blog->image_url),
            'datePublished' => $blog->display_date?->toIso8601String(),
            'dateModified' => $blog->updated_at?->toIso8601String(),
            'author' => ['@type' => $blog->author ? 'Person' : 'Organization', 'name' => $blog->author ?: self::siteName()],
            'publisher' => ['@id' => url('/') . '#organization'],
            'mainEntityOfPage' => $url,
        ]));
    }

    private static function make(array $values, array $crumbs = [], ?array $schema = null): SeoPage
    {
        $row = SeoPage::forKey((string) Route::currentRouteName());
        $seo = $row ? clone $row : new SeoPage();
        $custom = json_decode((string) $seo->schema_markup, true);

        // record values win over the route row, empty ones are ignored
        $seo->forceFill(array_filter($values));

        $graph = [self::organization()];
        if ($schema) {
            $graph[] = $schema;
        }

        if ($crumbs) {
            $crumbs = ['Home' => url('/')] + $crumbs;
            $graph[] = [
                '@type' => 'BreadcrumbList',
                'itemListElement' => collect($crumbs)->keys()->map(fn($name, $i) => [
                    '@type' => 'ListItem',
                    'position' => $i + 1,
                    'name' => $name,
                    'item' => $crumbs[$name],
                ])->all(),
            ];
        }

        if ($custom) {
            $graph[] = $custom; // schema typed by the admin
        }

        $seo->schema_markup = json_encode(['@context' => 'https://schema.org', '@graph' => $graph]);

        return $seo;
    }

    private static function organization(): array
    {
        $s = Setting::current();

        return array_filter([
            '@type' => 'Organization',
            '@id' => url('/') . '#organization',
            'name' => self::siteName(),
            'url' => url('/'),
            'logo' => $s->brand_logo_url,
            'email' => $s->support_email,
            'telephone' => $s->phone,
            'sameAs' => array_values(array_filter([$s->instagram, $s->facebook, $s->twitter, $s->youtube, $s->linkedin, $s->pinterest])),
        ]);
    }

    private static function page(string $type, string $name): array
    {
        return ['@type' => $type, 'name' => $name, 'url' => url()->current()];
    }

    private static function itemList($products): array
    {
        return [
            '@type' => 'ItemList',
            'itemListElement' => collect($products->items())->values()->map(fn($p, $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'url' => url('product/' . $p->slug),
                'name' => $p->name,
            ])->all(),
        ];
    }

    private static function siteName(): string
    {
        return Setting::current()->brand_name ?: 'Goolie';
    }

    private static function text(?string $html): ?string
    {
        $text = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags((string) $html))));

        return $text ? Str::limit($text, 157) : null;
    }

    private static function abs(?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        return Str::startsWith($path, ['http://', 'https://']) ? $path : url($path);
    }
}