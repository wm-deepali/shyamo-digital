<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

// Test data only. Safe to run again: demo rows are rebuilt, not duplicated.
class GoolieSeeder extends Seeder
{
    public function run(): void
    {
        $gst = $this->put('tax_classes', ['name' => 'GST 18%'], ['rate' => 18, 'status' => 1,
            'is_default' => DB::table('tax_classes')->where('is_default', 1)->exists() ? 0 : 1]);

        $group = $this->put('groups', ['slug' => 'mobile-accessories'], ['name' => 'Mobile Accessories', 'status' => 1, 'sort_order' => 1]);

        // device brand and models
        $brand = $this->put('device_brands', ['slug' => 'apple'], ['name' => 'Apple', 'status' => 1, 'sort_order' => 1]);
        $models = [];
        foreach (['iPhone 15', 'iPhone 16 Pro'] as $name) {
            $models[] = $this->put('device_models', ['slug' => Str::slug($name)], ['name' => $name, 'device_brand_id' => $brand, 'status' => 1]);
        }

        // categories: [name, image, shipping type, parent]
        $cat = [];
        foreach ([
            ['Chargers & Adapters', 'cat1.jpg', 'weight', null],
            ['Fast Chargers', 'cat1.jpg', 'weight', 'Chargers & Adapters'],
            ['Charging Cables', 'cat4.jpg', 'pcs', null],
            ['Wireless Earbuds', 'cat2.jpg', 'weight', null],
            ['Power Banks', 'cat3.jpg', 'weight', null],
            ['LED TV', 'cat1.jpg', 'dimension', null],
        ] as $i => [$name, $image, $shipping, $parent]) {
            $cat[$name] = $this->put('categories', ['slug' => Str::slug($name)], [
                'name' => $name, 'group_id' => $name === 'LED TV' ? null : $group,
                'parent_id' => $parent ? $cat[$parent] : null,
                'sub_title' => "Explore our range of {$name}.", 'image' => $this->image($image, 'categories'),
                'shipping_type' => $shipping, 'tax_class_id' => $gst, 'sort_order' => $i + 1, 'status' => 1,
                'show_in_navbar' => $name === 'LED TV' ? 1 : 0, 'is_popular' => 1, 'is_featured' => 0, 'added_by' => 'admin',
            ]);
        }

        // attributes: name => [type, values => hex]
        $attributes = [
            'Colour' => ['color_swatch', ['Black' => '#222222', 'White' => '#ffffff', 'Blue' => '#2f6fdd']],
            'Variant' => ['button', ['Charger Only' => null, 'Charger + Cable' => null]],
            'Cable Length' => ['button', ['1m' => null, '2m' => null]],
            'Wattage' => ['button', ['20W' => null]],
            'Port Type' => ['button', ['Type-C' => null]],
            'Usage' => ['button', ['Daily Use' => null, 'Travel' => null]],
        ];
        $attr = $val = [];
        foreach ($attributes as $name => [$type, $values]) {
            $attr[$name] = $this->put('attributes', ['name' => $name], ['slug' => Str::slug($name), 'type' => $type, 'has_values' => 1, 'status' => 1]);
            $order = 0;
            foreach ($values as $v => $hex) {
                $val[$v] = $this->put('attribute_values', ['attribute_id' => $attr[$name], 'value' => $v],
                    ['slug' => Str::slug($v), 'hex_code' => $hex, 'sort_order' => ++$order, 'status' => 1]);
            }
        }

        // category attributes
        DB::table('category_attributes')->whereIn('category_id', array_values($cat))->delete();

        $link = function (string $category, string $attribute, int $order, array $flags = []) use ($cat, $attr) {
            return $this->put('category_attributes', ['category_id' => $cat[$category], 'attribute_id' => $attr[$attribute]], array_merge([
                'is_selectable' => 0, 'used_for_variant' => 0, 'price_dependent' => 0, 'image_dependent' => 0,
                'stock_dependent' => 0, 'sku_dependent' => 0, 'show_in_filter' => 1, 'show_on_listing' => 0,
                'status' => 1, 'sort_order' => $order,
            ], $flags));
        };

        $link('Chargers & Adapters', 'Colour', 1, ['is_selectable' => 1, 'used_for_variant' => 1, 'image_dependent' => 1, 'stock_dependent' => 1, 'sku_dependent' => 1]);
        $variantLink = $link('Chargers & Adapters', 'Variant', 2, ['is_selectable' => 1, 'used_for_variant' => 1, 'price_dependent' => 1]);
        // Cable Length shows only when "Charger + Cable" is picked
        $link('Chargers & Adapters', 'Cable Length', 3, ['is_selectable' => 1, 'parent_category_attribute_id' => $variantLink,
            'show_when_value_ids' => json_encode([$val['Charger + Cable']])]);
        $link('Chargers & Adapters', 'Wattage', 4, ['show_on_listing' => 1]);
        $link('Chargers & Adapters', 'Port Type', 5, ['show_on_listing' => 1]);
        $link('Charging Cables', 'Colour', 1, ['is_selectable' => 1]);
        $link('Charging Cables', 'Usage', 2);
        $link('Wireless Earbuds', 'Usage', 1);
        $link('Power Banks', 'Usage', 1);

        $collection = $this->put('collections', ['name' => 'Best Deals'], ['slug' => 'best-deals', 'status' => 1, 'sort_order' => 1]);

        // one row per test case
        $products = [
            'DEMO-1' => ['name' => '20W Fast Charger Type-C', 'cat' => 'Chargers & Adapters', 'sub' => 'Fast Chargers',
                'mrp' => 799, 'price' => 499, 'moq' => 1, 'stock' => 50, 'images' => ['cat1.jpg', 'cat2.jpg', 'cat6.jpg'],
                'values' => ['Black', 'White', 'Blue', 'Charger Only', 'Charger + Cable', '1m', '2m', '20W', 'Type-C']],
            'DEMO-2' => ['name' => 'USB-C Braided Cable', 'cat' => 'Charging Cables', 'sub' => null,
                'mrp' => 499, 'price' => 249, 'moq' => 10, 'stock' => 500, 'images' => ['cat4.jpg'],
                'values' => ['Black', 'White', 'Daily Use'],
                'slabs' => [[10, 49, 249], [50, 99, 219], [100, null, 189]]],
            'DEMO-3' => ['name' => 'Bluetooth Wireless Earbuds', 'cat' => 'Wireless Earbuds', 'sub' => null,
                'mrp' => 1499, 'price' => 1499, 'moq' => 5, 'stock' => 40, 'images' => ['cat2.jpg'],
                'values' => ['Travel']],
            'DEMO-4' => ['name' => '10000mAh Power Bank', 'cat' => 'Power Banks', 'sub' => null,
                'mrp' => 1999, 'price' => 1299, 'moq' => 1, 'stock' => 0, 'images' => ['cat3.jpg'],
                'values' => ['Travel']],
            'DEMO-5' => ['name' => '43 inch Smart LED TV', 'cat' => 'LED TV', 'sub' => null,
                'mrp' => 27999, 'price' => 18999, 'moq' => 1, 'stock' => 8, 'images' => ['cat1.jpg'],
                'values' => []],
        ];

        // hide demo products from older runs
        if (Schema::hasColumn('products', 'deleted_at')) {
            DB::table('products')->where('sku', 'like', 'DEMO-%')->whereNotIn('sku', array_keys($products))->update(['deleted_at' => now()]);
        }

        $ids = [];
        foreach ($products as $sku => $p) {
            $full = $sku === 'DEMO-1'; // only this one has all content filled
            $shipping = DB::table('categories')->where('id', $cat[$p['sub'] ?: $p['cat']])->value('shipping_type');

            $id = $ids[$sku] = $this->put('products', ['sku' => $sku], [
                'name' => "Goolie {$p['name']}", 'slug' => Str::slug("Goolie {$p['name']}"),
                'category_id' => $cat[$p['cat']], 'subcategory_id' => $p['sub'] ? $cat[$p['sub']] : null, 'tax_class_id' => $gst,
                'short_description' => "Demo product: {$p['name']}.", 'description' => "<p>Demo description for {$p['name']}.</p>",
                'size_fit' => $full ? '<ul><li>1 x Charger</li><li>1 x User Manual</li></ul>' : null,
                'care_instructions' => $full ? '<p>6 months warranty.</p>' : null,
                'shipping_delivery' => $full ? '<ul><li>Dispatched in 2 days.</li></ul>' : null,
                'returns_exchange' => $full ? '<ul><li>7 day replacement.</li></ul>' : null,
                'compatibility_guide' => $full ? '<table><tr><th>Device</th><th>With 20W</th></tr><tr><td>Phones</td><td>Full speed</td></tr><tr><td>Laptops</td><td>Not suitable</td></tr></table>' : null,
                'delivery_time' => $full ? '2-4 days' : null,
                'price_type' => isset($p['slabs']) ? 'slab' : 'single', 'mrp' => $p['mrp'], 'price' => $p['price'],
                'discount_type' => 'amount', 'discount' => isset($p['slabs']) ? 0 : $p['mrp'] - $p['price'],
                'stock' => $p['stock'], 'min_qty' => $p['moq'],
                'weight' => $shipping === 'weight' ? 250 : null,
                'length' => $shipping === 'dimension' ? 100 : null,
                'width' => $shipping === 'dimension' ? 15 : null,
                'height' => $shipping === 'dimension' ? 65 : null,
                'status' => 1, 'deleted_at' => null,
            ]);

            $this->clear($id);

            foreach ($p['images'] as $i => $file) {
                if ($path = $this->image($file, 'products')) {
                    $this->put('product_images', ['product_id' => $id, 'image' => $path], ['thumb' => $path, 'is_default' => $i === 0 ? 1 : 0]);
                }
            }

            foreach ($p['slabs'] ?? [] as [$min, $max, $price]) {
                $this->put('product_price_slabs', ['product_id' => $id, 'min_qty' => $min], ['max_qty' => $max, 'price' => $price]);
            }

            foreach ($p['values'] as $v) {
                $attributeId = DB::table('attribute_values')->where('id', $val[$v])->value('attribute_id');
                $this->put('product_attribute_values', ['product_id' => $id, 'attribute_id' => $attributeId, 'attribute_value_id' => $val[$v]]);
            }
        }

        // DEMO-1 variants
        $main = $ids['DEMO-1'];

        // price by Variant
        foreach (['Charger Only' => [799, 499], 'Charger + Cable' => [1099, 699]] as $v => [$mrp, $price]) {
            $this->variant($main, 'price', $val[$v], ['mrp' => $mrp, 'price' => $price, 'discount_type' => 'amount', 'discount' => $mrp - $price]);
        }

        // by Colour: Black in stock, White sold out, Blue not offered
        foreach (['Black' => [50, 1, 'cat1.jpg'], 'White' => [0, 1, 'cat2.jpg'], 'Blue' => [20, 0, 'cat6.jpg']] as $v => [$stock, $available, $file]) {
            $this->variant($main, 'stock', $val[$v], ['stock' => $stock, 'is_available' => $available]);
            $this->variant($main, 'sku', $val[$v], ['sku' => 'DEMO-1-' . strtoupper($v), 'is_available' => $available]);

            $path = $this->image($file, 'product-variants');
            $imageVariant = $this->variant($main, 'image', $val[$v], ['image' => $path, 'is_available' => $available]);

            if ($path) {
                $this->put('product_variant_images', ['variant_id' => $imageVariant, 'image' => $path], ['thumb' => $path, 'is_default' => 1]);
            }
        }

        // addon, device compatibility, collection
        $this->put('product_addons', ['product_id' => $main, 'detail' => 'Gift Wrapping'], ['description' => 'Demo addon', 'price' => 49]);
        DB::table('device_brand_product')->updateOrInsert(['device_brand_id' => $brand, 'product_id' => $main]);
        foreach ($models as $model) {
            DB::table('device_model_product')->updateOrInsert(['device_model_id' => $model, 'product_id' => $main]);
        }
        DB::table('collection_product')->updateOrInsert(['collection_id' => $collection, 'product_id' => $main]);

        if (Schema::hasTable('pincodes')) {
            $this->put('pincodes', ['pincode' => '110001'], ['district' => 'New Delhi', 'is_serviceable' => 1, 'delivery_days' => 3, 'status' => 1]);
        }

        $this->reviews($main);

        Cache::forget(Category::NAV_CACHE_KEY);
        Cache::forget('nav.attributes');
        $this->command?->info('Goolie demo data added: 5 products.');
    }

    private function reviews(int $productId): void
    {
        if (!Schema::hasTable('customers') || !($customerId = DB::table('customers')->value('id'))) {
            $this->command?->warn('No customer found, reviews skipped.');
            return;
        }

        foreach ([[5, 'Charges fast and stays cool', 1], [4, 'Good for the price', 1], [3, 'Average cable quality', 0], [2, 'Box was damaged', 0]] as [$rating, $title, $verified]) {
            $id = $this->put('product_reviews', ['product_id' => $productId, 'title' => $title], [
                'customer_id' => $customerId, 'rating' => $rating, 'review' => 'Demo review text.',
                'verified_purchase' => $verified, 'featured' => $rating === 5 ? 1 : 0, 'status' => 'approved',
            ]);

            if ($rating === 5 && Schema::hasTable('product_review_images') && ($path = $this->image('cat1.jpg', 'reviews'))) {
                $this->put('product_review_images', ['product_review_id' => $id, 'image' => $path]);
            }
        }
    }

    // remove a demo product's child rows before adding them again
    private function clear(int $productId): void
    {
        $variants = DB::table('product_variants')->where('product_id', $productId)->pluck('id');
        DB::table('product_variant_values')->whereIn('variant_id', $variants)->delete();
        DB::table('product_variant_images')->whereIn('variant_id', $variants)->delete();

        foreach (['product_variants', 'product_images', 'product_price_slabs', 'product_attribute_values', 'product_addons'] as $table) {
            DB::table($table)->where('product_id', $productId)->delete();
        }
    }

    private function variant(int $productId, string $type, int $valueId, array $data): int
    {
        $columns = array_flip(Schema::getColumnListing('product_variants'));
        $row = array_merge(['is_available' => 1], $data, [
            'product_id' => $productId, 'type' => $type, 'created_at' => now(), 'updated_at' => now(),
        ]);

        $id = DB::table('product_variants')->insertGetId(array_intersect_key($row, $columns));
        DB::table('product_variant_values')->insert(['variant_id' => $id, 'attribute_value_id' => $valueId]);

        return $id;
    }

    // insert or update, using only the columns your table really has
    private function put(string $table, array $match, array $data = []): int
    {
        $columns = array_flip(Schema::getColumnListing($table));
        $data = array_intersect_key($data, $columns);
        $row = DB::table($table)->where($match)->first();

        if ($row) {
            if ($data) {
                DB::table($table)->where('id', $row->id)->update($data);
            }

            return $row->id;
        }

        $time = array_intersect_key(['created_at' => now(), 'updated_at' => now()], $columns);

        return DB::table($table)->insertGetId($match + $data + $time);
    }

    // copies a theme image into storage so it shows like an upload
    private function image(string $file, string $folder): ?string
    {
        $source = public_path('assets/images/home/' . $file);

        if (!File::exists($source)) {
            return null;
        }

        $path = "{$folder}/demo-{$file}";
        Storage::disk('public')->put($path, File::get($source));

        return $path;
    }
}