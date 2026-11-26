<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PropertyBanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PropertyBannerController extends Controller
{
    public function index() {
        $banner = PropertyBanner::first();
        return view('admin.property_banner.index', compact('banner'));
    }

    public function store(Request $request) {
        $request->validate([
            'banner_image' => 'nullable|image|max:2048',
            'banner_title' => 'required'
        ]);

        $banner = PropertyBanner::firstOrNew(['id' => 1]);
        $banner->banner_title = $request->banner_title;

        if ($request->hasFile('banner_image')) {
            if ($banner->banner_image) { 
                Storage::disk('public')->delete($banner->banner_image); 
            }
            $banner->banner_image = $request->file('banner_image')->store('banners', 'public');
        }

        $banner->save();
        return back()->with('success', 'Property Banner Updated!');
    }
}