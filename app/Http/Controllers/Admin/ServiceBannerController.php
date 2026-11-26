<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ServiceBanner;
use Illuminate\Support\Facades\Storage;

class ServiceBannerController extends Controller
{
    // Load the Create/Update View
    public function index()
    {
        // Get the first banner (since we only need one for the page)
        $banner = ServiceBanner::first(); 
        
        // Return the blade file you created earlier
        return view('admin.manage_banner', compact('banner'));
    }

    // Store a new banner
    public function store(Request $request)
    {
        $request->validate([
            'banner_title' => 'required|string|max:255',
            'banner_image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $banner = new ServiceBanner();
        $banner->banner_title = $request->banner_title;

        if ($request->hasFile('banner_image')) {
            $imagePath = $request->file('banner_image')->store('banners', 'public');
            $banner->banner_image = $imagePath;
        }

        $banner->save();

        return redirect()->back()->with('success', 'Banner created successfully!');
    }

    // Update an existing banner
    public function update(Request $request, $id)
    {
        $banner = ServiceBanner::findOrFail($id);

        $request->validate([
            'banner_title' => 'required|string|max:255',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $banner->banner_title = $request->banner_title;

        if ($request->hasFile('banner_image')) {
            // Delete old image if it exists
            if ($banner->banner_image && Storage::disk('public')->exists($banner->banner_image)) {
                Storage::disk('public')->delete($banner->banner_image);
            }

            // Upload new image
            $imagePath = $request->file('banner_image')->store('banners', 'public');
            $banner->banner_image = $imagePath;
        }

        $banner->save();

        return redirect()->back()->with('success', 'Banner updated successfully!');
    }

    // Delete the banner
    public function destroy($id)
    {
        $banner = ServiceBanner::findOrFail($id);

        // Delete image from storage
        if ($banner->banner_image && Storage::disk('public')->exists($banner->banner_image)) {
            Storage::disk('public')->delete($banner->banner_image);
        }

        $banner->delete();

        return redirect()->back()->with('success', 'Banner deleted successfully!');
    }
}
