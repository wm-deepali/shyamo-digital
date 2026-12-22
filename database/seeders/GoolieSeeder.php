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

// Test data only. Safe to run again: rows are matched, not duplicated.
class GoolieSeeder extends Seeder
{
    public function run(): void
    {
        $gst = $this->put('tax_classes', ['name' => 'GST 18%'], ['rate' => 18, 'status' => 1,
            'is_default' => DB::table('tax_classes')->where('is_default', 1)->exists() ? 0 : 1]);

        $group = $this->put('groups', ['slug' => 'mobile-accessories'], ['name' => 'Mobile Accessories', 'status' => 1, 'sort_order' => 1]);

        // device brands and models
        $devices = [
            'Apple' => ['iPhone 15', 'iPhone 16 Pro'],
            'Samsung' => ['Galaxy S24', 'Galaxy A55'],
            'OnePlus' => ['OnePlus 12', 'Nord 4'],
            'Redmi Xiaomi' => ['Redmi Note 13'],
            'vivo' => ['V30'],
            'OPPO' => ['Reno 12'],
            'Realme' => ['Realme 12 Pro'],
        ];
        $brandIds = $modelIds = [];
        $order = 0;

        foreach ($devices as $name => $models) {
            $brandIds[$name] = $this->put('device_brands', ['slug' => Str::slug($name)], ['name' => $name, 'status' => 1, 'sort_order' => ++$order]);

            foreach ($models as $model) {
                $modelIds[$name][] = $this->put('device_models', ['slug' => Str::slug($model)], ['name' => $model, 'device_brand_id' => $brandIds[$name], 'status' => 1]);
            }
        }

        // categories: [name, image, shipping type, sub categories]
        $categories = [
            ['Chargers & Adapters', 'cat1.jpg', 'weight', ['Fast Chargers', 'Wall Adapters']],
            ['Wireless Earbuds', 'cat2.jpg', 'weight', ['Bluetooth Earbuds', 'Neckbands']],
            ['Charging Cables', 'cat4.jpg', 'pcs', []],
            ['Power Banks', 'cat3.jpg', 'weight', []],
            ['Mobile Covers', 'cat6.jpg', 'pcs', []],
            ['LED TV', 'cat1.jpg', 'dimension', []],
        ];
        $cat = [];

        foreach ($categories as $i => [$name, $image, $shipping, $subs]) {
            $tv = $name === 'LED TV';
            $data = [
                'name' => $name, 'group_id' => $tv ? null : $group, 'parent_id' => null,
                'sub_title' => "Explore our range of {$name}.", 'image' => $this->image($image, 'categories'),
                'shipping_type' => $shipping, 'tax_class_id' => $gst, 'sort_order' => $i + 1, 'status' => 1,
                'show_in_navbar' => $tv ? 1 : 0, 'is_popular' => 1, 'is_featured' => 0, 'added_by' => 'admin',
            ];
            $cat[$name] = $this->put('categories', ['slug' => Str::slug($name)], $data);

            foreach ($subs as $sub) {
                $cat[$sub] = $this->put('categories', ['slug' => Str::slug($sub)], array_merge($data, ['name' => $sub, 'parent_id' => $cat[$name], 'show_in_navbar' => 0]));
            }
        }

        // attributes and values
        $attributes = [
            'Colour' => ['Black', 'White', 'Blue', 'Red'],
            'Wattage' => ['18W', '20W', '33W', '45W'],
            'Port Type' => ['Type-C', 'Lightning', 'USB-A', 'Dual Port'],
            'Usage' => ['Daily Use', 'Travel', 'Gaming', 'Office'],
        ];
        $attr = $value = [];

        foreach ($attributes as $name => $values) {
            $attr[$name] = $this->put('attributes', ['name' => $name], ['slug' => Str::slug($name), 'has_values' => 1, 'status' => 1]);

            foreach ($values as $v) {
                $value[$v] = $this->put('attribute_values', ['attribute_id' => $attr[$name], 'value' => $v], ['slug' => Str::slug($v), 'status' => 1]);
            }
        }

        // Colour creates stock variants in the admin product form
        foreach (['Chargers & Adapters', 'Wireless Earbuds', 'Charging Cables', 'Power Banks'] as $name) {
            $order = 0;

            foreach (array_keys($attributes) as $a) {
                $variant = $a === 'Colour' ? 1 : 0;
                $this->put('category_attributes', ['category_id' => $cat[$name], 'attribute_id' => $attr[$a]], [
                    'used_for_variant' => $variant, 'stock_dependent' => $variant, 'price_dependent' => 0,
                    'image_dependent' => 0, 'sku_dependent' => 0, 'status' => 1, 'sort_order' => ++$order,
                ]);
            }
        }

        $collections = [];

        foreach (['Best Deals', 'Combo Deals', 'Clearance Sale', 'Special Offers'] as $i => $name) {
            $collections[] = $this->put('collections', ['name' => $name], ['slug' => Str::slug($name), 'status' => 1, 'sort_order' => $i + 1]);
        }

        // [name, category, sub, price, mrp, image, attribute values, device brand]
        $products = [
            ['20W Fast Charger Type-C', 'Chargers & Adapters', 'Fast Chargers', 499, 799, 'cat1.jpg', ['20W', 'Type-C', 'Daily Use'], 'Apple'],
            ['33W GaN Wall Adapter', 'Chargers & Adapters', 'Wall Adapters', 899, 1499, 'cat2.jpg', ['33W', 'Dual Port', 'Travel'], 'Samsung'],
            ['45W Dual Port Charger', 'Chargers & Adapters', 'Fast Chargers', 1199, 1999, 'cat6.jpg', ['45W', 'Dual Port', 'Office'], 'OnePlus'],
            ['18W Quick Charge Adapter', 'Chargers & Adapters', 'Wall Adapters', 399, 699, 'cat3.jpg', ['18W', 'USB-A', 'Daily Use'], 'vivo'],
            ['Bluetooth Wireless Earbuds', 'Wireless Earbuds', 'Bluetooth Earbuds', 1499, 2999, 'cat2.jpg', ['Gaming', 'Type-C'], 'Apple'],
            ['Bass Neckband', 'Wireless Earbuds', 'Neckbands', 799, 1299, 'cat3.jpg', ['Travel', 'Type-C'], 'Realme'],
            ['USB-C Braided Cable 1m', 'Charging Cables', null, 249, 499, 'cat4.jpg', ['Type-C', 'Daily Use'], 'Samsung'],
            ['Lightning Cable 1m', 'Charging Cables', null, 299, 599, 'cat4.jpg', ['Lightning', 'Daily Use'], 'Apple'],
            ['10000mAh Power Bank', 'Power Banks', null, 1299, 1999, 'cat2.jpg', ['Travel', 'Dual Port'], 'OPPO'],
            ['Shockproof Back Cover', 'Mobile Covers', null, 299, 599, 'cat6.jpg', ['Daily Use'], 'Apple'],
            ['Transparent Back Cover', 'Mobile Covers', null, 199, 399, 'cat6.jpg', ['Daily Use'], 'Redmi Xiaomi'],
            ['43 inch Smart LED TV', 'LED TV', null, 18999, 27999, 'cat1.jpg', [], null],
        ];

        foreach ($products as $i => [$name, $category, $sub, $price, $mrp, $image, $values, $brand]) {
            $slab = in_array($i, [0, 6, 10]); // quantity range pricing
            $shipping = DB::table('categories')->where('id', $cat[$sub ?: $category])->value('shipping_type');

            $id = $this->put('products', ['slug' => Str::slug("Goolie {$name}")], [
                'name' => "Goolie {$name}", 'sku' => 'DEMO-' . ($i + 1),
                'category_id' => $cat[$category], 'subcategory_id' => $sub ? $cat[$sub] : null, 'tax_class_id' => $gst,
                'short_description' => "Demo product: {$name}.", 'description' => "<p>Demo description for {$name}.</p>",
                'price_type' => $slab ? 'slab' : 'single', 'mrp' => $mrp, 'price' => $price,
                'discount_type' => 'amount', 'discount' => $slab ? 0 : $mrp - $price,
                'stock' => $i === 3 ? 0 : 50, 'min_qty' => 1,
                'weight' => $shipping === 'weight' ? 250 : null,
                'length' => $shipping === 'dimension' ? 100 : null,
                'width' => $shipping === 'dimension' ? 15 : null,
                'height' => $shipping === 'dimension' ? 65 : null,
                'status' => 1,
            ]);

            if ($path = $this->image($image, 'products')) {
                $this->put('product_images', ['product_id' => $id, 'image' => $path], ['thumb' => $path, 'is_default' => 1]);
            }

            if ($slab) {
                foreach ([[1, 9, $price], [10, 49, round($price * 0.9)], [50, null, round($price * 0.8)]] as [$min, $max, $p]) {
                    $this->put('product_price_slabs', ['product_id' => $id, 'min_qty' => $min], ['max_qty' => $max, 'price' => $p]);
                }
            }

            if ($brand) {
                DB::table('device_brand_product')->updateOrInsert(['device_brand_id' => $brandIds[$brand], 'product_id' => $id]);
                DB::table('device_model_product')->updateOrInsert(['device_model_id' => $modelIds[$brand][0], 'product_id' => $id]);
            }

            foreach ($values as $v) {
                $attributeId = DB::table('attribute_values')->where('id', $value[$v])->value('attribute_id');
                $this->put('product_attribute_values', ['product_id' => $id, 'attribute_id' => $attributeId, 'attribute_value_id' => $value[$v]]);
            }

            DB::table('collection_product')->updateOrInsert(['collection_id' => $collections[$i % 4], 'product_id' => $id]);
        }

        Cache::forget(Category::NAV_CACHE_KEY);
        $this->command?->info('Goolie demo data added.');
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