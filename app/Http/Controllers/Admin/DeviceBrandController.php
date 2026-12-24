<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeviceBrand;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Format;
use Intervention\Image\ImageManager;

class DeviceBrandController extends Controller
{
    public function index(Request $request)
    {
        $deviceBrands = DeviceBrand::withCount('models')
            ->when($request->filled('search'), fn($q) => $q->where('name', 'like', '%' . $request->search . '%'))
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->status))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.device-brands.index', compact('deviceBrands'));
    }

    public function create()
    {
        return view('admin.device-brands.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('logo')) {
            $data['logo'] = $this->compressAndStore($request->file('logo'));
        }

        DeviceBrand::create($data);

        return redirect()->route('admin.device-brands.index')->with('success', 'Device brand added successfully.');
    }

    public function edit(DeviceBrand $deviceBrand)
    {
        return view('admin.device-brands.edit', compact('deviceBrand'));
    }

    public function update(Request $request, DeviceBrand $deviceBrand)
    {
        $data = $this->validated($request, $deviceBrand);

        if ($request->hasFile('logo')) {
            $this->deleteFile($deviceBrand->logo);
            $data['logo'] = $this->compressAndStore($request->file('logo'));
        }

        $deviceBrand->update($data);

        return redirect()->route('admin.device-brands.index')->with('success', 'Device brand updated successfully.');
    }

    public function destroy(DeviceBrand $deviceBrand)
    {
        if ($deviceBrand->models()->exists()) {
            return back()->with('error', 'This brand still has models. Delete or move them first.');
        }

        $this->deleteFile($deviceBrand->logo);
        $deviceBrand->delete();

        return redirect()->route('admin.device-brands.index')->with('success', 'Device brand deleted successfully.');
    }

    private function validated(Request $request, ?DeviceBrand $deviceBrand = null): array
    {
        // validate the final slug, so typed and auto-generated slugs are both checked
        $request->merge(['slug' => Str::slug($request->slug ?: $request->name)]);

        $data = $request->validate([
            'name'       => 'required|string|max:255',
            'slug'       => ['required', 'max:255', Rule::unique('device_brands', 'slug')->ignore($deviceBrand?->id)],
            'sort_order' => 'nullable|integer|min:0',
            'status'     => 'required|boolean',
            'logo'       => 'nullable|image|max:2048',
            'show_in_navbar' => 'required|boolean',
        ]);

        unset($data['logo']);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }

    private function deleteFile(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    private function compressAndStore(UploadedFile $file, int $maxWidth = 400, int $quality = 85): string
    {
        $manager = ImageManager::usingDriver(Driver::class);
        $image = $manager->decode($file);

        if ($image->width() > $maxWidth) {
            $image->scale(width: $maxWidth);
        }

        $encoded = $image->encodeUsingFormat(Format::WEBP, quality: $quality);

        $path = 'device-brands/' . Str::uuid() . '.webp';
        Storage::disk('public')->put($path, (string) $encoded);

        return $path;
    }
}