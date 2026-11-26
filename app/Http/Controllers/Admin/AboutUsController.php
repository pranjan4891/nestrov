<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AboutUs;

class AboutUsController extends Controller
{
    // Show form for add/edit
    public function form()
    {
        $about = AboutUs::first();
        return view('admin.aboutus', compact('about'));
    }

    // Save or update
    public function save(Request $request)
    {
        $about = AboutUs::first();

        $data = $request->only('title', 'description');

        if ($request->hasFile('background_image')) {
            $path = $request->file('background_image')->store('aboutus', 'public');
            $data['background_image'] =  $path;
        }

        if ($about) {
            $about->update($data);
        } else {
            AboutUs::create($data);
        }

        return redirect()->back()->with('success', 'About Us section updated successfully!');
    }
}
