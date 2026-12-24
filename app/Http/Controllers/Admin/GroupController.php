<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class GroupController extends Controller
{
    public function index()
    {
        $groups = Group::withCount('categories')->orderBy('sort_order')->orderBy('name')->paginate(10);

        return view('admin.groups.index', compact('groups'));
    }

    public function create()
    {
        return view('admin.groups.create');
    }

    public function store(Request $request)
    {
        Group::create($this->validated($request));

        return redirect()->route('admin.groups.index')->with('success', 'Group added successfully.');
    }

    public function edit(Group $group)
    {
        return view('admin.groups.edit', compact('group'));
    }

    public function update(Request $request, Group $group)
    {
        $group->update($this->validated($request, $group));

        return redirect()->route('admin.groups.index')->with('success', 'Group updated successfully.');
    }

    public function destroy(Group $group)
    {
        if ($group->categories()->exists()) {
            return back()->with('error', 'This group still has categories. Move them first.');
        }

        $group->delete();

        return redirect()->route('admin.groups.index')->with('success', 'Group deleted successfully.');
    }

    private function validated(Request $request, ?Group $group = null): array
    {
        $request->merge(['slug' => Str::slug($request->slug ?: $request->name)]);

        $data = $request->validate([
            'name'       => 'required|string|max:255',
            'slug'       => ['required', 'max:255', Rule::unique('groups', 'slug')->ignore($group?->id)],
            'sort_order' => 'nullable|integer|min:0',
            'status'     => 'required|boolean',
            'show_in_navbar' => 'required|boolean',
        ]);

        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}
