<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CareerSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CareerSectionController extends Controller
{
    public function index()
    {
        $career = CareerSection::first();
        return view('admin.career.index', compact('career'));
    }

    public function store(Request $request)
    {
        // Validation check (Aksar 302 redirect isi wajah se hota h)
        $request->validate([
            'banner_image' => 'nullable|image|max:2048',
            'hero_title' => 'required',
        ]);

        // ID 1 ko target karein (Create if not exist, else Update)
        $career = CareerSection::firstOrNew(['id' => 1]);

        $data = $request->except('banner_image');

        if ($request->hasFile('banner_image')) {
            // Old image delete karein agar exist karti hai
            if ($career->banner_image) { 
                Storage::disk('public')->delete($career->banner_image); 
            }
            // New image store karein 'careers' folder mein
            $data['banner_image'] = $request->file('banner_image')->store('careers', 'public');
        }

        $career->fill($data);
        $career->save();

        return back()->with('success', 'Career Section updated successfully!');
    }
}