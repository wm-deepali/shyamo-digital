<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeHeading;
use Illuminate\Http\Request;

class HomeHeadingController extends Controller
{
    public function edit()
    {
        return view('admin.home.headings', ['headings' => HomeHeading::allForHome()]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'headings' => 'required|array',
            'headings.*.label' => 'nullable|string|max:255',
            'headings.*.title' => 'nullable|string|max:255',
            'headings.*.highlight' => 'nullable|string|max:255',
            'headings.*.text' => 'nullable|string|max:500',
        ]);

        foreach (array_intersect_key($data['headings'], HomeHeading::DEFAULTS) as $key => $row) {
            HomeHeading::updateOrCreate(['key' => $key], $row);
        }

        return back()->with('success', 'Headings updated.');
    }
}