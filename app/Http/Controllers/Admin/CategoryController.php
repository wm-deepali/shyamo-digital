<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Imports\CategoryImport;
use App\Models\Category;
use App\Models\Group;
use App\Models\TaxClass;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Format;
use Intervention\Image\ImageManager;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\StreamedResponse;
use ZipArchive;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::with('parent', 'group')->withCount(['products', 'subCategoryProducts']);

        $groups = Group::orderBy('sort_order')->orderBy('name')->get();

        $parentCategories = Category::whereNull('parent_id')
            ->when($request->filled('group_id'), fn($q) => $q->where('group_id', $request->group_id))
            ->orderBy('name')
            ->get();

        if ($request->filled('group_id')) {
            $query->where('group_id', $request->group_id);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->type == 'category') {
            $query->whereNull('parent_id');
        } elseif ($request->type == 'subcategory') {
            $query->whereNotNull('parent_id');

            if ($request->filled('category_id')) {
                $query->where('parent_id', $request->category_id);
            }
        }

        $sortBy = $request->get('sort_by', 'id');
        $sortOrder = $request->get('sort_order') === 'asc' ? 'asc' : 'desc';

        if (in_array($sortBy, ['id', 'name', 'sort_order', 'status', 'is_popular'])) {
            $query->orderBy($sortBy, $sortOrder);
        }

        $categories = $query->paginate(10)->appends($request->all());

        return view('admin.categories.index', compact('categories', 'parentCategories', 'groups'));
    }

    public function create()
    {
        $parents = Category::whereNull('parent_id')->orderBy('name')->get();
        $groups = Group::where('status', 1)->orderBy('sort_order')->orderBy('name')->get();
        $taxClasses = $this->taxClassOptions();

        return view('admin.categories.create', compact('parents', 'groups', 'taxClasses'));
    }

    public function store(Request $request)
    {
        $this->validateCategory($request);

        $data = $this->payload($request);
        $data['added_by'] = 'admin';

        if ($request->hasFile('image')) {
            $data['image'] = $this->compressAndStore($request->file('image'), 'categories', 400, 80);
        }

        $category = Category::create($data);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Category Added Successfully',
                'category' => $category->only(['id', 'name', 'parent_id', 'group_id', 'shipping_type', 'tax_class_id']),
            ]);
        }

        return redirect()->route('admin.categories.index')->with('success', 'Category Added Successfully');
    }

    public function edit(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $parents = Category::whereNull('parent_id')->where('id', '!=', $id)->orderBy('name')->get();

        $groups = Group::where('status', 1)
            ->orWhere('id', $category->group_id)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $taxClasses = $this->taxClassOptions($category->tax_class_id);
        $redirect = $request->redirect;

        return view('admin.categories.edit', compact('category', 'parents', 'groups', 'taxClasses', 'redirect'));
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $this->validateCategory($request, $category);

        if ($request->filled('parent_id') && $category->children()->exists()) {
            return back()->withInput()->withErrors([
                'parent_id' => 'This category has sub categories, so it cannot be moved under another category.',
            ]);
        }

        $data = $this->payload($request);

        if ($request->hasFile('image')) {
            $this->deleteImage($category->image);
            $data['image'] = $this->compressAndStore($request->file('image'), 'categories', 400, 80);
        }

        $category->update($data);

        return redirect($request->redirect ?? route('admin.categories.index'))
            ->with('success', 'Category Updated Successfully');
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        if ($category->children()->exists() || $category->products()->exists() || $category->subCategoryProducts()->exists()) {
            return response()->json(['message' => 'This category still has sub categories or products.'], 422);
        }

        // soft delete, so the image is kept for restore
        $category->delete();

        return response()->json(['message' => 'Category Deleted Successfully']);
    }

    private function validateCategory(Request $request, ?Category $category = null): void
    {
        $request->merge(['slug' => Str::slug($request->slug ?: $request->name)]);

        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => ['required', 'max:255', Rule::unique('categories', 'slug')->ignore($category?->id)],
            'sub_title' => 'nullable|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:255',
            'size_chart' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'nullable|boolean',
            'is_popular' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'show_in_navbar' => 'nullable|boolean',
            'tax_class_id' => 'nullable|exists:tax_classes,id',
            'group_id' => 'nullable|exists:groups,id',
            'shipping_type' => ['required', Rule::in([Category::SHIPPING_WEIGHT, Category::SHIPPING_DIMENSION, Category::SHIPPING_PCS])],
            'image' => 'nullable|image|max:2048',
            'parent_id' => [
                'nullable',
                Rule::exists('categories', 'id')->whereNull('parent_id')->whereNull('deleted_at'),
                Rule::notIn($category ? [$category->id] : []),
            ],
        ]);
    }

    private function payload(Request $request): array
    {
        return [
            'name' => $request->name,
            'slug' => $request->slug,
            'sub_title' => $request->sub_title,
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'size_chart' => $this->cleanRichText($request->size_chart),
            'parent_id' => $request->parent_id ?: null,
            'group_id' => $request->group_id ?: null, // sub category: model copies parent's group
            'shipping_type' => $request->shipping_type,
            'tax_class_id' => $request->tax_class_id ?: null,
            'is_popular' => $request->is_popular ?? 0,
            'is_featured' => $request->is_featured ?? 0,
            'show_in_navbar' => $request->show_in_navbar ?? 0,
            'status' => $request->status ?? 1,
            'sort_order' => $request->sort_order ?? 0,
        ];
    }

    private function taxClassOptions(?int $currentId = null)
    {
        return TaxClass::where('status', 1)
            ->when($currentId, fn($q) => $q->orWhere('id', $currentId))
            ->orderBy('rate')
            ->get();
    }

    private function deleteImage(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    private function compressAndStore(UploadedFile $file, string $folder, int $maxWidth = 1200, int $quality = 80): string
    {
        $manager = ImageManager::usingDriver(Driver::class);
        $image = $manager->decode($file);

        if ($image->width() > $maxWidth) {
            $image->scale(width: $maxWidth);
        }

        $encoded = $image->encodeUsingFormat(Format::WEBP, quality: $quality);

        $path = trim($folder, '/') . '/' . Str::uuid() . '.webp';
        Storage::disk('public')->put($path, (string) $encoded);

        return $path;
    }

    private function cleanRichText(?string $html): ?string
    {
        $html = trim((string) $html);

        if ($html === '') {
            return null;
        }

        $text = trim(str_replace('&nbsp;', ' ', strip_tags($html)));

        if ($text === '' && !preg_match('/<(table|img)\b/i', $html)) {
            return null;
        }

        return $html;
    }

    public function import()
    {
        return view('admin.categories.import');
    }

    public function importStore(Request $request)
    {
        $request->validate(['file' => 'required|mimetypes:text/plain,text/csv,application/vnd.ms-excel']);

        try {
            Excel::import(new CategoryImport, $request->file('file'));

            return redirect()->route('admin.categories.index')->with('success', 'Categories imported successfully.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function uploadImagesZip(Request $request)
    {
        $request->validate(['zip_file' => 'required|mimes:zip']);

        $zip = new ZipArchive();

        if ($zip->open($request->file('zip_file')->getRealPath()) !== true) {
            return back()->with('error', 'Unable to extract ZIP file.');
        }

        // only image files are saved, so scripts inside a zip never reach public storage
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = $zip->getNameIndex($i);
            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                Storage::disk('public')->put('categories/' . basename($name), $zip->getFromIndex($i));
            }
        }

        $zip->close();

        return back()->with('success', 'Category images uploaded successfully.');
    }

    public function downloadParentCategoryReference()
    {
        $categories = Category::whereNull('parent_id')->orderBy('id')->get(['id', 'name']);

        return response()->streamDownload(function () use ($categories) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['id', 'category_name']);

            foreach ($categories as $category) {
                fputcsv($handle, [$category->id, $category->name]);
            }

            fclose($handle);
        }, 'parent_category_reference.csv', ['Content-Type' => 'text/csv']);
    }

    public function downloadSample()
    {
        $headers = ['name', 'sub_title', 'image_name', 'group', 'parent_category', 'shipping_type', 'meta_title', 'meta_description', 'is_popular', 'is_featured', 'status', 'sort_order'];
        $sample = ['Charging Cables', 'Everyday charging and connectivity.', 'cables.jpg', 'mobile-accessories', '', 'weight', 'Charging Cables', 'Charging cables', '1', '1', '1', '1'];

        return response()->streamDownload(function () use ($headers, $sample) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $headers);
            fputcsv($handle, $sample);
            fclose($handle);
        }, 'category_import_sample.csv', ['Content-Type' => 'text/csv']);
    }
}