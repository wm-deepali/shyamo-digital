<?php

namespace Database\Seeders;

use App\Models\{Attribute, Category, CategoryAttribute, Collection, Coupon, GiftingOccasion, Product, ProductAddon, ProductAttributeValue, ProductImage, ProductReview, ProductReviewImage, ProductVariant, ProductVariantImage, ProductVariantValue, ShippingSetting};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\{Cache, DB, File, Schema};
use Illuminate\Support\Str;

/**
 * Six test products, each built to exercise a different case of the product detail page.
 *
 *  TEST-1  Everything: colour x size stock variants (one sold out, one missing), size price
 *          variants, colour image variants, SKU variants, add-ons, 8 reviews with photos,
 *          every text section, plain-text size chart on the sub category
 *  TEST-2  Simple product, no discount, no variants, HTML size chart from the parent category
 *  TEST-3  Out of stock
 *  TEST-4  Low stock (3 left) with min order qty 2, two add-ons
 *  TEST-5  Stock variants by size (L sold out, XL missing = "Unavailable"), 40% off
 *  TEST-6  Bare product: no options, no texts, no reviews, no size chart (sections hide)
 */
class ProductListingSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            $this->command->error('Test data only. Not running on production.');
            return;
        }

        $this->purge();

        // ---------------------------------------------------------------- categories
        $htmlChart = '<table><thead><tr><th>Size</th><th>Bust (in)</th><th>Waist (in)</th><th>Length (in)</th></tr></thead><tbody>'
            . '<tr><td>S</td><td>36</td><td>30</td><td>44</td></tr>'
            . '<tr><td>M</td><td>38</td><td>32</td><td>44</td></tr>'
            . '<tr><td>L</td><td>40</td><td>34</td><td>45</td></tr>'
            . '<tr><td>XL</td><td>42</td><td>36</td><td>45</td></tr></tbody></table>'
            . '<p>All measurements are body measurements in inches.</p>';

        $textChart = "Size S: Bust 36, Waist 30, Length 46\nSize M: Bust 38, Waist 32, Length 46\nSize L: Bust 40, Waist 34, Length 47\nSize XL: Bust 42, Waist 36, Length 47\n\nAnarkali sets are cut with extra flare, so choose your usual size.";

        $charts = ['test-chikankari-suits' => $htmlChart, 'test-anarkali' => $textChart];

        $cat = [];
        $tree = [
            'Chikankari Suits' => ['Anarkali', 'Straight Suit'],
            'Premium Suits' => ['Organza', 'Silk'],
            'Casual Wear' => ['Cotton Daily', 'Office Wear'],
        ];
        foreach ($tree as $parent => $subs) {
            $slug = 'test-' . Str::slug($parent);
            $pid = $this->put(
                (new Category)->getTable(),
                ['slug' => $slug],
                ['name' => $parent, 'parent_id' => null, 'status' => 1, 'sort_order' => 1]
                + (isset($charts[$slug]) ? ['size_chart' => $charts[$slug]] : [])
            );
            $cat[$parent] = ['id' => $pid, 'subs' => []];
            foreach ($subs as $i => $sub) {
                $slug = 'test-' . Str::slug($sub);
                $cat[$parent]['subs'][$sub] = $this->put(
                    (new Category)->getTable(),
                    ['slug' => $slug],
                    ['name' => $sub, 'parent_id' => $pid, 'status' => 1, 'sort_order' => $i + 1]
                    + (isset($charts[$slug]) ? ['size_chart' => $charts[$slug]] : [])
                );
            }
        }

        // ---------------------------------------------------------------- collections, occasions, brand
        $collections = [];
        foreach (['New Arrivals', 'Best Sellers', 'Festive Collection', 'Limited Edit'] as $i => $name) {
            $collections[] = $this->put(
                (new Collection)->getTable(),
                ['slug' => 'test-' . Str::slug($name)],
                ['name' => $name, 'status' => 1, 'sort_order' => $i + 1]
            );
        }

        $occasions = [];
        foreach (['Wedding', 'Festive', 'Party', 'Everyday'] as $name) {
            $occasions[] = $this->put(
                (new GiftingOccasion)->getTable(),
                ['slug' => 'test-' . Str::slug($name)],
                ['title' => $name, 'status' => 1]
            );
        }

        $brandId = null;
        if (class_exists(\App\Models\Brand::class)) {
            $brandId = $this->put(
                (new \App\Models\Brand)->getTable(),
                ['slug' => 'test-orizaa'],
                ['name' => 'Orizaa', 'status' => 1]
            );
        }

        // ---------------------------------------------------------------- attributes
        $valueTable = (new Attribute)->values()->getRelated()->getTable();
        $hex = ['Ivory' => '#f3ecd9', 'Pink' => '#f1c4cc', 'Mint' => '#bfe0cf', 'Wine' => '#5e1a33', 'Black' => '#222222'];
        $defs = [
            'Color' => array_keys($hex),
            'Size' => ['S', 'M', 'L', 'XL'],
            'Sleeve' => ['Sleeveless', 'Three-Quarter', 'Full'],
            'Fabric' => ['Cotton', 'Georgette', 'Silk'],
        ];
        $selectable = ['Color' => 1, 'Size' => 1, 'Sleeve' => 0, 'Fabric' => 0];

        $attr = [];  // name => id
        $val = [];   // name => [value => id]
        foreach ($defs as $name => $values) {
            $attr[$name] = $this->put((new Attribute)->getTable(), ['name' => $name], ['slug' => Str::slug($name), 'status' => 1]);
            foreach ($values as $v) {
                $val[$name][$v] = $this->put(
                    $valueTable,
                    ['attribute_id' => $attr[$name], 'value' => $v, 'name' => $v],
                    ['slug' => Str::slug($v), 'hex_code' => $hex[$v] ?? null, 'status' => 1]
                );
            }
        }

        // Attributes are mapped to parent categories only; sub categories inherit them
        $parentCategoryIds = collect($cat)->pluck('id');
        $subCategoryIds = collect($cat)->flatMap(fn($c) => array_values($c['subs']));

        // Clean up mappings left on sub categories by earlier runs
        $mapTable = (new CategoryAttribute)->getTable();
        if ($subCategoryIds->isNotEmpty() && Schema::hasTable($mapTable)) {
            DB::table($mapTable)->whereIn('category_id', $subCategoryIds)->delete();
        }

        foreach ($parentCategoryIds as $categoryId) {
            $order = 0;
            foreach ($attr as $name => $aid) {
                $this->put(
                    $mapTable,
                    ['category_id' => $categoryId, 'attribute_id' => $aid],
                    ['show_in_filter' => 1, 'status' => 1, 'sort_order' => ++$order, 'is_selectable' => $selectable[$name]]
                );
            }
        }

        // ---------------------------------------------------------------- coupons, shipping
        $this->coupons();
        $this->shipping();

        // ---------------------------------------------------------------- products
        File::ensureDirectoryExists(storage_path('app/public/test-products'));
        $pool = array_values(File::glob(public_path('assets/images/new/{best-img,arrival,new}*.png'), GLOB_BRACE));
        $customers = Schema::hasTable('customers') ? DB::table('customers')->limit(6)->pluck('id')->all() : [];

        $fullHtml = [
            'description' => '<p>Hand-embroidered Lucknowi chikankari on soft mul cotton, worked by master artisans using tepchi, bakhiya and jaali stitches.</p><p>Supplied as an unstitched 3-piece set so it can be tailored exactly to you.</p><ul><li>Kurta fabric: 2.5 m embroidered mul cotton</li><li>Bottom: 2.5 m cotton</li><li>Dupatta: 2.3 m embroidered chiffon</li></ul>',
            'size_fit' => "<ul><li>Unstitched: tailored to your measurements</li><li>Kurta length up to 46 inches</li><li>Generous 3 metres of flare in the Anarkali panel</li></ul>",
            'care_instructions' => "<p>Dry clean only for the first wash.</p><ul><li>Hand wash cold with mild detergent afterwards</li><li>Do not wring or bleach</li><li>Dry in shade</li><li>Iron on low heat from the reverse side</li></ul>",
            'shipping_delivery' => "<ul><li>Dispatched within 2 business days</li><li>Delivery in 4 to 7 business days across India</li><li>Tracking link sent by SMS and email</li></ul>",
            'returns_exchange' => "<ul><li>7-day return and exchange on unworn, uncut fabric</li><li>Tailored or altered pieces cannot be returned</li><li>Refund to the original payment method in 5 to 7 days</li></ul>",
        ];
        $plainText = [
            'description' => 'A simple straight suit set in soft cotton with delicate chikankari work on the yoke and sleeves.',
            'size_fit' => "Unstitched set\nKurta length up to 44 inches\nBottom and dupatta included",
            'care_instructions' => "Gentle hand wash\nDry in shade\nIron on low heat",
            'shipping_delivery' => "Dispatched in 2 business days\nDelivery in 4 to 7 days",
            'returns_exchange' => "7-day return and exchange\nUnworn and uncut only",
        ];

        $specs = [
            1 => [
                'name' => 'Mul Cotton Chikankari Anarkali Suit',
                'cat' => 'Chikankari Suits',
                'sub' => 'Anarkali',
                'mrp' => 8999,
                'price' => 6499,
                'stock' => 0,
                'min_qty' => 1,
                'options' => ['Color' => ['Ivory', 'Pink', 'Wine'], 'Size' => ['S', 'M', 'L', 'XL']],
                'facts' => ['Sleeve' => ['Full'], 'Fabric' => ['Cotton']],
                'variants' => 'full',
                'texts' => $fullHtml,
                'collections' => [0, 1],
                'images' => 4,
                'addons' => [['Stitching service', 'Tailored to your measurements in 7 days', 799], ['Fall and pico', 'Finished edges on the dupatta', 299]],
                'reviews' => [
                    [5, 'Beautiful embroidery', 'The chikankari work is far finer than I expected. The fabric is soft and the colour matches the photos.', 2, 3, 1],
                    [5, 'Worth every rupee', 'My tailor said it was some of the best hand work he had seen. Delivered earlier than promised.', 3, 8, 0],
                    [4, 'Lovely but slightly sheer', 'Gorgeous piece. Wear it with a good lining. Dupatta is the star.', 0, 14, 0],
                    [5, 'Perfect for Eid', 'Got so many compliments. Packaging was careful too.', 1, 21, 0],
                    [3, 'Colour a shade lighter', 'Quality is good, but the pink was a bit lighter than shown on screen.', 2, 30, 0],
                    [5, 'Second purchase', 'Ordered the ivory last year and came back for the wine.', 0, 40, 0],
                    [4, 'Good value', 'Nice fabric and neat finishing. Took 5 days to arrive.', 0, 55, 0],
                    [5, 'Stunning', 'Exactly what I wanted for the wedding season.', 0, 70, 0],
                ],
            ],
            2 => [
                'name' => 'Cotton Chikankari Straight Suit',
                'cat' => 'Chikankari Suits',
                'sub' => 'Straight Suit',
                'mrp' => 4999,
                'price' => 4999,
                'stock' => 12,
                'min_qty' => 1,
                'options' => ['Color' => ['Ivory', 'Mint'], 'Size' => ['M', 'L']],
                'facts' => ['Sleeve' => ['Three-Quarter'], 'Fabric' => ['Cotton']],
                'variants' => null,
                'texts' => $plainText,
                'collections' => [2],
                'images' => 3,
                'addons' => [['Stitching service', 'Tailored to your measurements in 7 days', 799]],
                'reviews' => [
                    [4, 'Light and comfortable', 'Perfect for daily wear in summer.', 0, 6, 0],
                    [5, 'Great fit', 'Tailored it as a straight kurta and it turned out lovely.', 1, 25, 0],
                ],
            ],
            3 => [
                'name' => 'Georgette Chikankari Suit Black',
                'cat' => 'Chikankari Suits',
                'sub' => 'Straight Suit',
                'mrp' => 5500,
                'price' => 4400,
                'stock' => 0,
                'min_qty' => 1,
                'options' => ['Color' => ['Black'], 'Size' => ['M']],
                'facts' => ['Sleeve' => ['Full'], 'Fabric' => ['Georgette']],
                'variants' => null,
                'texts' => $plainText,
                'collections' => [3],
                'images' => 2,
                'addons' => [],
                'reviews' => [],
            ],
            4 => [
                'name' => 'Organza Chikankari Party Set',
                'cat' => 'Premium Suits',
                'sub' => 'Organza',
                'mrp' => 12999,
                'price' => 9099,
                'stock' => 3,
                'min_qty' => 2,
                'options' => ['Color' => ['Pink', 'Wine'], 'Size' => ['S', 'M', 'L']],
                'facts' => ['Sleeve' => ['Sleeveless'], 'Fabric' => ['Georgette']],
                'variants' => null,
                'texts' => $fullHtml,
                'collections' => [1, 2],
                'images' => 3,
                'addons' => [['Stitching service', 'Tailored to your measurements in 7 days', 999], ['Blouse padding', 'Padded and lined blouse', 349]],
                'reviews' => [
                    [5, 'Party ready', 'Fell beautifully and the sequin work catches the light.', 1, 10, 0],
                    [4, 'Elegant', 'Needs a careful hand while stitching but worth it.', 0, 33, 0],
                    [4, 'Very pretty', 'Colour is rich and the dupatta is lovely.', 0, 60, 0],
                ],
            ],
            5 => [
                'name' => 'Pure Silk Chikankari Suit Wine',
                'cat' => 'Premium Suits',
                'sub' => 'Silk',
                'mrp' => 15999,
                'price' => 9599,
                'stock' => 0,
                'min_qty' => 1,
                'options' => ['Color' => ['Wine'], 'Size' => ['S', 'M', 'L', 'XL']],
                'facts' => ['Sleeve' => ['Full'], 'Fabric' => ['Silk']],
                'variants' => 'stock_by_size',
                'texts' => $fullHtml,
                'collections' => [0, 3],
                'images' => 3,
                'addons' => [['Stitching service', 'Tailored to your measurements in 7 days', 1199]],
                'reviews' => [
                    [5, 'Rich and regal', 'The silk has a lovely drape.', 0, 12, 0],
                    [4, 'Beautiful', 'Slightly heavy but gorgeous.', 0, 45, 0],
                ],
            ],
            6 => [
                'name' => 'Everyday Cotton Kurta Set',
                'cat' => 'Casual Wear',
                'sub' => 'Cotton Daily',
                'mrp' => 1999,
                'price' => 1999,
                'stock' => 25,
                'min_qty' => 1,
                'options' => [],
                'facts' => ['Sleeve' => ['Three-Quarter'], 'Fabric' => ['Cotton']],
                'variants' => null,
                'texts' => [],
                'collections' => [],
                'images' => 1,
                'addons' => [],
                'reviews' => [],
            ],
        ];

        $productTable = (new Product)->getTable();

        foreach ($specs as $n => $s) {
            $categoryId = $cat[$s['cat']]['id'];
            $subId = $cat[$s['cat']]['subs'][$s['sub']];

            // Product-level stock = sum of stock variants when the product has them
            $variants = $this->variantPlan($n, $s, $val);
            $stock = $variants
                ? collect($variants)->where('type', 'stock')->sum('stock')
                : $s['stock'];

            $texts = $s['texts'] + ['description' => null, 'size_fit' => null, 'care_instructions' => null, 'shipping_delivery' => null, 'returns_exchange' => null];

            $id = $this->put($productTable, ['sku' => "TEST-$n"], [
                'name' => $s['name'],
                'slug' => 'test-' . Str::slug($s['name']),
                'category_id' => $categoryId,
                'subcategory_id' => $subId,
                'brand_id' => $brandId,
                'short_description' => 'Hand-embroidered Lucknowi chikankari, supplied unstitched so it can be tailored your way.',
                'mrp' => $s['mrp'],
                'price' => $s['price'],
                'stock' => $stock,
                'min_qty' => $s['min_qty'],
                'meta_title' => $s['name'] . ' | Orizaa in Style',
                'meta_description' => 'Shop the ' . $s['name'] . ': hand-embroidered Lucknowi chikankari, unstitched and made to be tailored your way.',
                'status' => 1,
            ] + $texts);

            DB::table($productTable)->where('id', $id)->update(['created_at' => now()->subDays($n * 9)]);

            // Gallery
            for ($k = 0; $k < $s['images']; $k++) {
                if ($path = $this->img($pool, $n * 3 + $k)) {
                    $this->put(
                        (new ProductImage)->getTable(),
                        ['product_id' => $id, 'image' => $path],
                        ['thumb' => $path, 'is_default' => $k === 0 ? 1 : 0]
                    );
                }
            }

            foreach ($s['collections'] as $c) {
                $this->put('collection_product', ['collection_id' => $collections[$c], 'product_id' => $id]);
            }
            $this->put('occasion_product', ['occasion_id' => $occasions[$n % 4], 'product_id' => $id]);

            // Attribute values saved on the product (options with many values, facts with one)
            foreach ($s['options'] + $s['facts'] as $name => $list) {
                foreach ($list as $v) {
                    $this->put(
                        (new ProductAttributeValue)->getTable(),
                        ['product_id' => $id, 'attribute_id' => $attr[$name], 'attribute_value_id' => $val[$name][$v]]
                    );
                }
            }

            // Variants
            foreach ($variants as $i => $row) {
                $variantId = $this->put(
                    (new ProductVariant)->getTable(),
                    ['product_id' => $id, 'type' => $row['type'], 'sku' => $row['sku']],
                    [
                        'mrp' => $row['mrp'] ?? $s['mrp'],
                        'price' => $row['price'] ?? $s['price'],
                        'discount_type' => 'percentage',
                        'discount' => 0,
                        'stock' => $row['stock'] ?? 0,
                        'status' => 1,
                        'is_available' => 1,
                    ]
                );

                foreach ($row['values'] as $valueId) {
                    $this->put((new ProductVariantValue)->getTable(), ['variant_id' => $variantId, 'attribute_value_id' => $valueId]);
                }

                if ($row['type'] === 'image') {
                    $first = null;
                    foreach ([0, 1] as $k) {
                        if ($path = $this->img($pool, $n * 3 + $i * 2 + $k + 1)) {
                            $first ??= $path;
                            $this->put(
                                (new ProductVariantImage)->getTable(),
                                ['variant_id' => $variantId, 'image' => $path],
                                ['thumb' => $path, 'is_default' => $k === 0 ? 1 : 0]
                            );
                        }
                    }
                    if ($first) {
                        DB::table((new ProductVariant)->getTable())->where('id', $variantId)->update(['image' => $first]);
                    }
                }
            }

            // Add-ons
            foreach ($s['addons'] as [$detail, $description, $price]) {
                $this->put(
                    (new ProductAddon)->getTable(),
                    ['product_id' => $id, 'detail' => $detail],
                    ['description' => $description, 'price' => $price, 'status' => 1]
                );
            }

            // Reviews (+ photos)
            if ($customers) {
                $this->reviews($id, $s['reviews'], $customers, $pool, $n);
            }
        }

        if (!$customers) {
            $this->command->warn('No customer found, so no reviews were added. Register one and run again.');
        }

        Cache::forget('menu.collections');
        Cache::forget('menu.occasions');

        $this->command->info('Orizaa product detail test data added (6 products, TEST-1 to TEST-6).');
        $this->command->line('Open /product/test-mul-cotton-chikankari-anarkali-suit for the full one.');
    }

    // ------------------------------------------------------------------ variants

    /** Rows to create for a product. Each: type, sku, values (attribute_value ids), price/mrp/stock. */
    private function variantPlan(int $n, array $s, array $val): array
    {
        if (!$s['variants']) {
            return [];
        }

        $color = fn($c) => $val['Color'][$c];
        $size = fn($z) => $val['Size'][$z];
        $rows = [];

        if ($s['variants'] === 'full') {
            $colors = $s['options']['Color'];
            $sizes = $s['options']['Size'];
            $sold = ['Pink-XL', 'Wine-S'];   // exist but stock 0
            $missing = ['Wine-XL'];          // no stock variant at all: "Unavailable"

            foreach ($colors as $c) {
                foreach ($sizes as $z) {
                    if (in_array("$c-$z", $missing, true)) {
                        continue;
                    }
                    $code = strtoupper(substr($c, 0, 3)) . "-$z";
                    $rows[] = [
                        'type' => 'stock',
                        'sku' => "TEST1-$code-STK",
                        'values' => [$color($c), $size($z)],
                        'stock' => in_array("$c-$z", $sold, true) ? 0 : 8
                    ];
                    $rows[] = ['type' => 'sku', 'sku' => "ORZ-ANR-$code", 'values' => [$color($c), $size($z)]];
                }
            }

            // Bigger sizes cost more
            foreach (['S' => 0, 'M' => 0, 'L' => 300, 'XL' => 600] as $z => $extra) {
                $rows[] = [
                    'type' => 'price',
                    'sku' => "TEST1-$z-PRC",
                    'values' => [$size($z)],
                    'mrp' => $s['mrp'] + $extra,
                    'price' => $s['price'] + $extra
                ];
            }

            foreach ($colors as $c) {
                $rows[] = ['type' => 'image', 'sku' => 'TEST1-' . strtoupper(substr($c, 0, 3)) . '-IMG', 'values' => [$color($c)]];
            }
        }

        if ($s['variants'] === 'stock_by_size') {
            // S and M in stock, L sold out, XL has no variant ("Unavailable")
            foreach (['S' => 5, 'M' => 4, 'L' => 0] as $z => $stock) {
                $rows[] = ['type' => 'stock', 'sku' => "TEST5-$z-STK", 'values' => [$color('Wine'), $size($z)], 'stock' => $stock];
            }
        }

        return $rows;
    }

    // ------------------------------------------------------------------ reviews

    private function reviews(int $productId, array $list, array $customers, array $pool, int $n): void
    {
        $table = (new ProductReview)->getTable();

        try {
            foreach ($list as $i => [$rating, $title, $text, $photos, $daysAgo, $featured]) {
                $reviewId = $this->put(
                    $table,
                    ['product_id' => $productId, 'customer_id' => $customers[$i % count($customers)], 'title' => $title],
                    [
                        'rating' => $rating,
                        'review' => $text,
                        'verified_purchase' => 1,
                        'featured' => $featured,
                        'status' => 'approved',
                    ]
                );

                DB::table($table)->where('id', $reviewId)->update(['created_at' => now()->subDays($daysAgo)]);

                for ($k = 0; $k < $photos; $k++) {
                    if ($path = $this->img($pool, $n * 5 + $i * 3 + $k)) {
                        $this->put(
                            (new ProductReviewImage)->getTable(),
                            ['product_review_id' => $reviewId, 'image' => $path]
                        );
                    }
                }
            }
        } catch (\Throwable $e) {
            $this->command->warn("Some reviews were skipped for product $productId: " . Str::limit($e->getMessage(), 120));
        }
    }

    // ------------------------------------------------------------------ coupons / shipping

    private function coupons(): void
    {
        $table = (new Coupon)->getTable();

        $rows = [
            // live
            ['TESTSAVE10', 'percentage', 10, 1999, 500, now()->subDay(), now()->addMonths(2), 1],
            ['TESTFLAT300', 'fixed', 300, 2999, null, now()->subDay(), now()->addMonth(), 1],
            ['TESTEXPIRED', 'percentage', 50, 0, null, now()->subMonth(), now()->subDay(), 1],
            ['TESTSOON', 'percentage', 40, 0, null, now()->addWeek(), now()->addMonth(), 1],
        ];

        foreach ($rows as [$code, $type, $value, $min, $max, $start, $end, $status]) {
            $this->put($table, ['code' => $code], [
                'title' => $code,
                'description' => 'Test coupon',
                'discount_type' => $type,
                'discount_value' => $value,
                'minimum_order_amount' => $min,
                'maximum_discount' => $max,
                'start_date' => $start,
                'end_date' => $end,
                'status' => $status,
            ]);
        }
    }

    private function shipping(): void
    {
        $table = (new ShippingSetting)->getTable();

        if (!Schema::hasTable($table) || !Schema::hasColumn($table, 'free_delivery_threshold')) {
            return;
        }

        try {
            $row = DB::table($table)->first();
            $row
                ? DB::table($table)->where('id', $row->id)->update(['free_delivery_threshold' => 2999])
                : DB::table($table)->insert(['free_delivery_threshold' => 2999, 'created_at' => now(), 'updated_at' => now()]);
        } catch (\Throwable $e) {
            $this->command->warn('Shipping setting not changed: ' . Str::limit($e->getMessage(), 120));
        }
    }

    // ------------------------------------------------------------------ helpers

    /** Remove everything a previous run of this seeder created (products with sku TEST-%) */
    private function purge(): void
    {
        $products = (new Product)->getTable();
        $ids = DB::table($products)->where('sku', 'like', 'TEST-%')->pluck('id')->all();

        if (!$ids) {
            return;
        }

        $variantTable = (new ProductVariant)->getTable();
        $reviewTable = (new ProductReview)->getTable();

        $variantIds = Schema::hasTable($variantTable) ? DB::table($variantTable)->whereIn('product_id', $ids)->pluck('id')->all() : [];
        $reviewIds = Schema::hasTable($reviewTable) ? DB::table($reviewTable)->whereIn('product_id', $ids)->pluck('id')->all() : [];

        $this->del((new ProductVariantValue)->getTable(), 'variant_id', $variantIds);
        $this->del((new ProductVariantImage)->getTable(), 'variant_id', $variantIds);
        $this->del($variantTable, 'product_id', $ids);
        $this->del((new ProductReviewImage)->getTable(), 'product_review_id', $reviewIds);
        $this->del($reviewTable, 'product_id', $ids);
        $this->del((new ProductAddon)->getTable(), 'product_id', $ids);
        $this->del((new ProductImage)->getTable(), 'product_id', $ids);
        $this->del((new ProductAttributeValue)->getTable(), 'product_id', $ids);
        $this->del('collection_product', 'product_id', $ids);
        $this->del('occasion_product', 'product_id', $ids);
        $this->del($products, 'id', $ids);
    }

    private function del(string $table, string $column, array $ids): void
    {
        if ($ids && Schema::hasTable($table) && Schema::hasColumn($table, $column)) {
            DB::table($table)->whereIn($column, $ids)->delete();
        }
    }

    /** Copy a sample image into storage/app/public/test-products and return its path */
    private function img(array $pool, int $n): ?string
    {
        if (!$pool) {
            return null;
        }

        $source = $pool[$n % count($pool)];
        $path = 'test-products/' . basename($source);
        File::copy($source, storage_path("app/public/$path"));

        return $path;
    }

    // Insert or update, using only the columns your table really has
    private function put(string $table, array $keys, array $data = []): int
    {
        $columns = array_flip(Schema::getColumnListing($table));
        $keys = array_intersect_key($keys, $columns);

        if (!$keys) {
            throw new \RuntimeException("No matching key columns in $table");
        }

        $row = array_intersect_key($keys + $data + ['created_at' => now(), 'updated_at' => now()], $columns);
        DB::table($table)->updateOrInsert($keys, $row);

        return isset($columns['id']) ? (int) DB::table($table)->where($keys)->value('id') : 0;
    }
}