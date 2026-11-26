<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutPageController extends Controller
{
    public function index() {
        $about = AboutPage::first();
        return view('admin.about.index', compact('about'));
    }

    public function store(Request $request) {
        $about = AboutPage::firstOrNew(['id' => 1]);
        
        $about->banner_title = $request->banner_title;

        // Handle Banner Image Deletion
        if ($request->has('remove_banner_image')) {
            if ($about->banner_image) { Storage::disk('public')->delete($about->banner_image); }
            $about->banner_image = null;
        } 
        // Handle Banner Image Upload (Only if not removing, or if a new one is explicitly provided)
        elseif ($request->hasFile('banner_image')) {
            if ($about->banner_image) { Storage::disk('public')->delete($about->banner_image); }
            $about->banner_image = $request->file('banner_image')->store('about', 'public');
        }

        // Handle Team Image Deletion
        if ($request->has('remove_team_image')) {
            if ($about->team_image) { Storage::disk('public')->delete($about->team_image); }
            $about->team_image = null;
        } 
        // Handle Team Image Upload
        elseif ($request->hasFile('team_image')) {
            if ($about->team_image) { Storage::disk('public')->delete($about->team_image); }
            $about->team_image = $request->file('team_image')->store('about', 'public');
        }

        $about->save();
        return back()->with('success', 'About Page Updated Successfully!');
    }
}