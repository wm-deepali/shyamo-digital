<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HomeItemController extends Controller
{
    private const FILES = ['image', 'logo', 'video'];

    public function index(Request $request)
    {
        $section = $this->section($request->query('section'));
        $items = HomeItem::where('section', $section)->orderBy('sort_order')->orderBy('id')->get();

        return view('admin.home.items.index', compact('items', 'section'));
    }

    public function create(Request $request)
    {
        $section = $this->section($request->query('section'));

        return view('admin.home.items.form', ['item' => new HomeItem, 'section' => $section]);
    }

    public function store(Request $request)
    {
        $section = $this->section($request->input('section'));
        $data = $this->validated($request, new HomeItem(['section' => $section]));

        HomeItem::create($data + ['section' => $section]);

        return redirect()->route('admin.home.items.index', ['section' => $section])->with('success', 'Item added.');
    }

    public function edit(HomeItem $item)
    {
        return view('admin.home.items.form', ['item' => $item, 'section' => $item->section]);
    }

    public function update(Request $request, HomeItem $item)
    {
        $item->update($this->validated($request, $item));

        return redirect()->route('admin.home.items.index', ['section' => $item->section])->with('success', 'Item updated.');
    }

    public function toggle(HomeItem $item)
    {
        $item->update(['status' => !$item->status]);

        return back()->with('success', 'Status updated.');
    }

    public function destroy(HomeItem $item)
    {
        foreach (self::FILES as $field) {
            if ($item->$field) {
                Storage::disk('public')->delete($item->$field);
            }
        }

        $item->delete();

        return back()->with('success', 'Item deleted.');
    }

    private function section(?string $section): string
    {
        abort_unless(array_key_exists((string) $section, HomeItem::SECTIONS), 404);

        return $section;
    }

    private function validated(Request $request, HomeItem $item): array
    {
        // "Why Goolie" cards work without an image
        $needsImage = $item->image || in_array($item->section, ['why', 'point']) ? 'nullable' : 'required';
        $needsVideo = $item->section === 'reel' && !$item->video ? 'required' : 'nullable';

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'label' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:500',
            'image' => "$needsImage|image|mimes:jpg,jpeg,png,webp|max:4096",
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'video' => "$needsVideo|mimes:mp4,webm|max:20480",
            'button_text' => 'nullable|string|max:60',
            'button_url' => 'nullable|string|max:255',
            'coupon_code' => 'nullable|string|max:50',
            'badge' => 'nullable|string|max:50',
            'ends_at' => 'nullable|date',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['status'] = $request->boolean('status');

        foreach (self::FILES as $field) {
            unset($data[$field]);

            if ($request->hasFile($field)) {
                if ($item->$field) {
                    Storage::disk('public')->delete($item->$field);
                }
                $data[$field] = $request->file($field)->store('home-items', 'public');
            }
        }

        return $data;
    }
}