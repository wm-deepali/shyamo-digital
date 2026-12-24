<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeviceBrand;
use App\Models\DeviceModel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class DeviceModelController extends Controller
{
    public function index(Request $request)
    {
        $deviceModels = DeviceModel::with('brand')
            ->when($request->filled('search'), fn($q) => $q->where('name', 'like', '%' . $request->search . '%'))
            ->when($request->filled('device_brand_id'), fn($q) => $q->where('device_brand_id', $request->device_brand_id))
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->status))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $deviceBrands = DeviceBrand::orderBy('name')->get();

        return view('admin.device-models.index', compact('deviceModels', 'deviceBrands'));
    }

    public function create()
    {
        $deviceBrands = DeviceBrand::orderBy('name')->get();

        return view('admin.device-models.create', compact('deviceBrands'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('device-models', 'public');
        }

        DeviceModel::create($data);

        return redirect()->route('admin.device-models.index')->with('success', 'Device model added successfully.');
    }

    public function update(Request $request, DeviceModel $deviceModel)
    {
        $data = $this->validated($request, $deviceModel);

        if ($request->hasFile('image')) {
            if ($deviceModel->image) {
                Storage::disk('public')->delete($deviceModel->image);
            }
            $data['image'] = $request->file('image')->store('device-models', 'public');
        }

        $deviceModel->update($data);

        return redirect()->route('admin.device-models.index')->with('success', 'Device model updated successfully.');
    }

    public function destroy(DeviceModel $deviceModel)
    {
        $image = $deviceModel->image;
        $deviceModel->delete();

        if ($image) {
            Storage::disk('public')->delete($image);
        }

        return redirect()->route('admin.device-models.index')->with('success', 'Device model deleted successfully.');
    }

    public function edit(DeviceModel $deviceModel)
    {
        $deviceBrands = DeviceBrand::orderBy('name')->get();

        return view('admin.device-models.edit', compact('deviceModel', 'deviceBrands'));
    }

    private function validated(Request $request, ?DeviceModel $deviceModel = null): array
    {
        $request->merge(['slug' => Str::slug($request->slug ?: $request->name)]);

        return $request->validate([
            'device_brand_id' => 'required|exists:device_brands,id',
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('device_models', 'name')
                    ->where('device_brand_id', $request->device_brand_id)->ignore($deviceModel?->id)
            ],
            'slug' => ['required', 'max:255', Rule::unique('device_models', 'slug')->ignore($deviceModel?->id)],
            'status' => 'required|boolean',
            'series' => 'nullable|string|max:60',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
    }
}