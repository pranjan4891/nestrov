<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogBanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BlogBannerController extends Controller
{
    // Admin View dikhane ke liye
    public function index()
    {
        
        $banner = BlogBanner::first() ?? new BlogBanner();
        return view('admin.blog_banner.index', compact('banner'));
    }

    // Data save ya update karne ke liye
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // Max 2MB
        ]);

        $banner = BlogBanner::firstOrNew(['id' => 1]);
        $banner->title = $request->title;


        if ($request->hasFile('image')) {

            if ($banner->image) { 
                Storage::disk('public')->delete($banner->image); 
            }
            $banner->image = $request->file('image')->store('banners', 'public');
        }

        $banner->save();

        return back()->with('success', 'Blog Banner updated successfully!');
    }
}
