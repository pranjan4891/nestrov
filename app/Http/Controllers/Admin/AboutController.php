<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\About;

class AboutController extends Controller
{
    public function edit()
    {
        // Always fetch the first record (or create a new one if none exists)
        $about = About::first();

        return view('admin.about', compact('about'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'para1' => 'nullable|string',
            'para2' => 'nullable|string',
            'para3' => 'nullable|string',
        ]);

        $about = About::first();

        if (!$about) {
            $about = new About();
        }

        $about->title = $request->title;
        $about->para1 = $request->para1;
        $about->para2 = $request->para2;
        $about->para3 = $request->para3;

        $about->save();

        return redirect()->route('admin.about.edit')->with('success', 'About section updated successfully!');
    }
}
