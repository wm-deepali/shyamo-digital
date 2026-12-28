<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\CategoryAttribute;
use App\Models\Collection;
use App\Models\DeviceBrand;
use App\Models\Product;
use App\Models\ProductAddon;
use App\Models\ProductAttributeValue;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\ProductVariantImage;
use App\Models\ProductVariantValue;
use App\Models\ProductVideo;
use App\Models\TaxClass;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Format;
use Intervention\Image\ImageManager;

class ProductController extends Controller
{
    protected const VARIANT_TYPES = ['price', 'image', 'stock', 'sku'];

    public function index(Request $request)
    {
        $categories = Category::whereNull('parent_id')->orderBy('name')->get();
        $subCategories = $request->filled('category_id')
            ? Category::where('parent_id', $request->category_id)->orderBy('name')->get()
            : collect();

        $sortBy = $request->get('sort_by', 'id');
        $sortBy = in_array($sortBy, ['id', 'name', 'price', 'status', 'category']) ? $sortBy : 'id';
        $sortOrder = $request->get('sort_order') === 'asc' ? 'asc' : 'desc';

        $categoryName = fn($column) => Category::select('name')->whereColumn('categories.id', "products.$column");

        $query = Product::with(['images', 'category', 'subcategory'])
            ->when($request->filled('search'), fn($q) => $q->where('name', 'like', '%' . $request->search . '%'))
            ->when($request->filled('category_id'), fn($q) => $q->where('category_id', $request->category_id))
            ->when($request->filled('subcategory_id'), fn($q) => $q->where('subcategory_id', $request->subcategory_id));

        if ($sortBy === 'category') {
            $query->orderBy($categoryName('category_id'), $sortOrder)
                ->orderBy($categoryName('subcategory_id'), $sortOrder)
                ->orderBy('name');
        } else {
            $query->orderBy($sortBy, $sortOrder);
        }

        $products = $query->orderByDesc('id')->paginate(10)->withQueryString();

        return view('admin.products.index', compact('products', 'categories', 'subCategories'));
    }

    public function create()
    {
        return view('admin.products.create', $this->formData());
    }

    public function subcategories(Category $category)
    {
        return response()->json(
            Category::where('parent_id', $category->id)->where('status', 1)->orderBy('name')->get(['id', 'name'])
        );
    }

    // parent attributes plus the selected sub category's; the sub category wins on duplicates
    public function categoryAttributes(Request $request, Category $category)
    {
        $subId = Category::where('id', $request->query('sub'))->where('parent_id', $category->id)->value('id');

        return response()->json($this->attributesFor($category->id, $subId));
    }

    public function store(Request $request)
    {
        $this->validateProduct($request);

        try {
            DB::transaction(function () use ($request) {
                $data = $this->payload($request);
                $data['slug'] = $this->uniqueSlug($request->slug ?: $request->name);

                $product = Product::create($data);

                foreach ($request->file('images', []) as $index => $image) {
                    $this->storeImage($product, $image, $request->default_image == $index);
                }

                $this->saveRelations($request, $product);
            });
        } catch (\Exception $e) {
            report($e);

            return back()->withInput()->with('error', 'Product could not be saved. Please try again.')
                ->withErrors(['save' => 'Product could not be saved. Please try again.']);
        }

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        $product->load([
            'images',
            'videos',
            'addons',
            'attributeValues',
            'variants.values.attributeValue',
            'variants.images',
            'collections',
            'priceSlabs',
            'deviceBrands',
            'deviceModels'
        ]);

        $subcategories = Category::where('parent_id', $product->category_id)->where('status', 1)->orderBy('name')->get();
        $attributes = $this->attributesFor($product->category_id, $product->subcategory_id);
        $selectedAttributeValues = $product->attributeValues->pluck('attribute_value_id')->toArray();

        $existingVariantsByType = [];

        foreach (self::VARIANT_TYPES as $type) {
            $existingVariantsByType[$type] = $product->variants->where('type', $type)->map(fn($v) => [
                'id' => $v->id,
                'sku' => $v->sku,
                'mrp' => $v->mrp,
                'discount_type' => $v->discount_type,
                'discount' => $v->discount,
                'price' => $v->price,
                'stock' => $v->stock,
                'image' => $v->image,
                'is_available' => (bool) $v->is_available,
                'images' => $v->images->map(fn($i) => $i->only(['id', 'image', 'thumb', 'is_default']))->values(),
                'variant_name' => $v->values->map(fn($x) => $x->attributeValue->value)->implode(' / '),
                'attribute_value_ids' => $v->values->pluck('attribute_value_id')->toArray(),
            ])->values();
        }

        return view('admin.products.edit', $this->formData($product->tax_class_id) + compact(
            'product',
            'subcategories',
            'attributes',
            'selectedAttributeValues',
            'existingVariantsByType'
        ));
    }

    public function update(Request $request, Product $product)
    {
        $this->validateProduct($request);

        try {
            DB::transaction(function () use ($request, $product) {
                $data = $this->payload($request);
                $source = $request->slug ?: $request->name;
                $data['slug'] = Str::slug($source) === $product->slug ? $product->slug : $this->uniqueSlug($source, $product->id);

                $product->update($data);

                // images: deletes are limited to this product's own rows
                foreach ($product->images()->whereIn('id', $request->input('delete_images', []))->get() as $img) {
                    Storage::disk('public')->delete(array_filter([$img->image, $img->thumb]));
                    $img->delete();
                }

                $default = (string) $request->default_type;

                if ($default !== '') {
                    $product->images()->update(['is_default' => 0]);

                    if (str_starts_with($default, 'old_')) {
                        $product->images()->where('id', substr($default, 4))->update(['is_default' => 1]);
                    }
                }

                foreach ($request->file('images', []) as $index => $image) {
                    $this->storeImage($product, $image, $default === 'new_' . $index);
                }

                foreach ($product->videos()->whereIn('id', $request->input('delete_videos', []))->get() as $video) {
                    Storage::disk('public')->delete($video->video);
                    $video->delete();
                }

                $variantImages = ProductVariantImage::whereIn('id', $request->input('delete_variant_images', []))
                    ->whereIn('variant_id', $product->variants()->pluck('id'))
                    ->get();

                foreach ($variantImages as $img) {
                    Storage::disk('public')->delete(array_filter([$img->image, $img->thumb]));
                    $img->delete();
                }

                $this->saveRelations($request, $product);
            });
        } catch (\Exception $e) {
            report($e);

            return back()->withInput()->withErrors(['save' => 'Product could not be updated. Please try again.']);
        }

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy($id)
    {
        Product::findOrFail($id)->delete(); // soft delete, files are kept

        return response()->json(['message' => 'Product Deleted Successfully']);
    }

    private function formData(?int $taxId = null): array
    {
        return [
            'categories' => Category::whereNull('parent_id')->where('status', 1)->orderBy('name')->get(),
            'collections' => Collection::where('status', 1)->orderBy('sort_order')->get(),
            'taxClasses' => TaxClass::where('status', 1)->orWhere('id', $taxId)->orderBy('rate')->get(),
            'deviceBrands' => DeviceBrand::where('status', 1)->with(['models' => fn($q) => $q->where('status', 1)->orderBy('name')])->orderBy('name')->get(),
            'shippingTypes' => Category::pluck('shipping_type', 'id'),
            'gstMap' => Category::pluck('tax_class_id', 'id'),
        ];
    }

    private function attributesFor($categoryId, $subId = null)
    {
        return CategoryAttribute::with('attribute.values')
            ->whereIn('category_id', array_filter([$categoryId, $subId]))
            ->where('status', 1)
            ->orderBy('sort_order')
            ->get()
            ->sortBy(fn($a) => $a->category_id == $subId ? 0 : 1)
            ->unique('attribute_id')
            ->sortBy('sort_order')
            ->values();
    }

    private function validateProduct(Request $request): void
    {
        $category = Category::find($request->subcategory_id ?: $request->category_id);
        $shipping = $category?->shipping_type;
        $slab = $request->price_type === 'slab';

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'subcategory_id' => ['nullable', Rule::exists('categories', 'id')->where('parent_id', $request->category_id)],
            'name' => 'required|string|max:255',
            'price_type' => 'required|in:single,slab',
            'mrp' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'discount_type' => 'nullable|in:amount,percentage',
            'price' => 'nullable|numeric|min:0',
            'slabs' => [$slab ? 'required' : 'nullable', 'array'],
            'slabs.*.min_qty' => [$slab ? 'required' : 'nullable', 'integer', 'min:1'],
            'slabs.*.max_qty' => 'nullable|integer|min:1',
            'slabs.*.price' => [$slab ? 'required' : 'nullable', 'numeric', 'min:0'],
            'weight' => [$shipping === 'weight' ? 'required' : 'nullable', 'integer', 'min:1'],
            'length' => [$shipping === 'dimension' ? 'required' : 'nullable', 'numeric', 'gt:0'],
            'width' => [$shipping === 'dimension' ? 'required' : 'nullable', 'numeric', 'gt:0'],
            'height' => [$shipping === 'dimension' ? 'required' : 'nullable', 'numeric', 'gt:0'],
            'device_brands.*' => 'exists:device_brands,id',
            'device_models.*' => 'exists:device_models,id',
            'stock' => 'nullable|integer|min:0',
            'min_qty' => 'nullable|integer|min:1',
            'sku' => 'nullable|string|max:255',
            'images.*' => 'nullable|image|max:2048',
            'videos.*' => 'nullable|mimes:mp4,webm,mov,avi|max:20480',
            'addons.*.detail' => 'nullable|string|max:255',
            'addons.*.description' => 'nullable|string|max:1000',
            'addons.*.price' => 'nullable|numeric|min:0',
            'variants_image.*.images.*' => 'nullable|image|max:2048',
            'tax_class_id' => 'nullable|exists:tax_classes,id',
        ]);

        if (!$slab) {
            return;
        }

        $previousMax = 0;

        foreach (collect($request->slabs)->sortBy('min_qty')->values() as $row) {
            $max = $row['max_qty'] ?? null;

            // previousMax is null after an open-ended range, so nothing may follow it
            if ($previousMax === null || $row['min_qty'] <= $previousMax || ($max && $max < $row['min_qty'])) {
                throw ValidationException::withMessages(['slabs' => 'Quantity ranges must not overlap, and only the last range can have an empty Max.']);
            }

            $previousMax = $max ? (int) $max : null;
        }
    }

    private function payload(Request $request): array
    {
        $data = $request->only([
            'category_id',
            'subcategory_id',
            'tax_class_id',
            'name',
            'short_description',
            'description',
            'size_fit',
            // 'care_instructions',
            'shipping_delivery',
            'returns_exchange',
            'sku',
            'delivery_time',
            'meta_title',
            'meta_description',
            'price_type',
            'weight',
            'length',
            'width',
            'height',
            'compatibility_guide',
        ]);

        $data['subcategory_id'] = $request->subcategory_id ?: null;
        $data['mrp'] = $request->mrp ?: 0;
        $data['discount_type'] = $request->discount_type ?: 'amount';
        $data['discount'] = $request->discount ?: 0;
        $data['price'] = $request->price ?: ($request->mrp ?: 0);
        $data['stock'] = $request->stock ?: 0;
        $data['min_qty'] = $request->min_qty ?: 1;
        $data['status'] = $request->status ?? 1;

        // range pricing: listing shows the first range's price
        if ($request->price_type === 'slab') {
            $first = collect($request->slabs)->sortBy('min_qty')->first();
            $data['price'] = $first['price'];
            $data['discount'] = 0;
            $data['min_qty'] = max((int) $data['min_qty'], (int) $first['min_qty']);
        }

        return $data;
    }

    // everything shared by store and update
    private function saveRelations(Request $request, Product $product): void
    {
        $product->priceSlabs()->whereNull('variant_id')->delete();

        if ($request->price_type === 'slab') {
            foreach ($request->slabs as $row) {
                $product->priceSlabs()->create([
                    'min_qty' => $row['min_qty'],
                    'max_qty' => $row['max_qty'] ?: null,
                    'price' => $row['price'],
                ]);
            }
        }

        $product->deviceBrands()->sync($request->input('device_brands', []));
        $product->deviceModels()->sync($request->input('device_models', []));
        $product->collections()->sync($request->input('collections', []));

        foreach ($request->file('videos', []) as $video) {
            ProductVideo::create(['product_id' => $product->id, 'video' => $video->store('product-videos', 'public')]);
        }

        $product->addons()->delete();

        foreach ($request->input('addons', []) as $addon) {
            if (!empty($addon['detail'])) {
                ProductAddon::create([
                    'product_id' => $product->id,
                    'detail' => $addon['detail'],
                    'description' => $addon['description'] ?? null,
                    'price' => $addon['price'] ?: 0,
                ]);
            }
        }

        $keep = [];

        foreach ($request->input('attribute_values', []) as $attributeId => $values) {
            foreach ($values as $valueId) {
                $keep[] = ProductAttributeValue::firstOrCreate([
                    'product_id' => $product->id,
                    'attribute_id' => $attributeId,
                    'attribute_value_id' => $valueId,
                ])->id;
            }
        }

        ProductAttributeValue::where('product_id', $product->id)->whereNotIn('id', $keep)->delete();

        foreach (self::VARIANT_TYPES as $type) {
            $this->syncVariants($request, $product, $type);
        }
    }

    private function syncVariants(Request $request, Product $product, string $type): void
    {
        $keep = [];

        foreach ($request->input('variants_' . $type, []) as $index => $data) {
            $variant = !empty($data['id'])
                ? ProductVariant::where('product_id', $product->id)->where('type', $type)->find($data['id'])
                : new ProductVariant();

            if (!$variant) {
                continue;
            }

            $variant->product_id = $product->id;
            $variant->type = $type;
            $variant->is_available = !isset($data['excluded']);

            $variant->fill(match ($type) {
                ProductVariant::TYPE_PRICE => [
                    'mrp' => $data['mrp'] ?: 0,
                    'discount_type' => $data['discount_type'] ?? 'amount',
                    'discount' => $data['discount'] ?: 0,
                    'price' => $data['price'] ?: 0,
                ],
                ProductVariant::TYPE_STOCK => ['stock' => $data['stock'] ?: 0],
                ProductVariant::TYPE_SKU => ['sku' => $data['sku'] ?? null],
                default => [],
            });

            $variant->save();
            $keep[] = $variant->id;

            ProductVariantValue::where('variant_id', $variant->id)->delete();

            foreach ($data['values'] ?? [] as $valueId) {
                ProductVariantValue::create(['variant_id' => $variant->id, 'attribute_value_id' => $valueId]);
            }

            if ($type === ProductVariant::TYPE_IMAGE) {
                $this->storeVariantImages($request, $variant, $index);
            }
        }

        $removed = ProductVariant::where('product_id', $product->id)->where('type', $type)->whereNotIn('id', $keep)->get();

        foreach ($removed as $variant) {
            foreach ($variant->images as $img) {
                Storage::disk('public')->delete(array_filter([$img->image, $img->thumb]));
                $img->delete();
            }

            ProductVariantValue::where('variant_id', $variant->id)->delete();
            $variant->delete();
        }
    }

    private function storeImage(Product $product, UploadedFile $file, bool $isDefault): void
    {
        $paths = $this->compressAndStore($file, 'products');

        ProductImage::create([
            'product_id' => $product->id,
            'image' => $paths['full'],
            'thumb' => $paths['thumb'],
            'is_default' => $isDefault ? 1 : 0,
        ]);
    }

    private function storeVariantImages(Request $request, ProductVariant $variant, int $index): void
    {
        $hasExisting = $variant->images()->exists();

        foreach ($request->file("variants_image.$index.images", []) as $i => $file) {
            $paths = $this->compressAndStore($file, 'product-variants');

            ProductVariantImage::create([
                'variant_id' => $variant->id,
                'image' => $paths['full'],
                'thumb' => $paths['thumb'],
                'is_default' => (!$hasExisting && $i === 0) ? 1 : 0,
            ]);
        }

        $default = $variant->images()->where('is_default', 1)->first() ?? $variant->images()->first();
        $variant->image = $default?->image;
        $variant->save();
    }

    private function compressAndStore(UploadedFile $file, string $folder): array
    {
        $manager = ImageManager::usingDriver(Driver::class);
        $uuid = Str::uuid();
        $paths = [];

        foreach (['full' => [1200, ''], 'thumb' => [400, '_thumb']] as $key => [$width, $suffix]) {
            $image = $manager->decode($file);

            if ($image->width() > $width) {
                $image->scale(width: $width);
            }

            $paths[$key] = "{$folder}/{$uuid}{$suffix}.webp";
            Storage::disk('public')->put($paths[$key], (string) $image->encodeUsingFormat(Format::WEBP, quality: 80));
        }

        return $paths;
    }

    private function uniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = $slug = Str::slug($source);
        $count = 1;

        while (Product::withTrashed()->where('slug', $slug)->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $count++;
        }

        return $slug;
    }

    public function quickBrand(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:255']);
        $brand = DeviceBrand::firstOrNew(['name' => trim($data['name'])]);

        return $this->saveQuickDevice($brand);
    }

    public function quickModel(Request $request, DeviceBrand $brand)
    {
        $data = $request->validate(['name' => 'required|string|max:255']);
        $model = $brand->models()->firstOrNew(['name' => trim($data['name'])]);

        return $this->saveQuickDevice($model);
    }

    private function saveQuickDevice($item)
    {
        if (!$item->slug) {
            $base = $slug = Str::slug($item->name) ?: Str::lower(Str::random(8));
            $count = 1;

            while ($item->newQueryWithoutScopes()->where('slug', $slug)->exists()) {
                $slug = $base . '-' . $count++;
            }

            $item->slug = $slug; // direct assign, $fillable ki zaroorat nahi
        }

        $item->status = 1;
        $item->save();

        return response()->json($item->only('id', 'name'));
    }

}