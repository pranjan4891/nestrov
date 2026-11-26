<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PropertyImage;
use Illuminate\Support\Facades\Storage;


class PropertyImageController extends Controller
{
   public function store(Request $request)
{
    $request->validate([
        'property_id' => 'required|exists:properties,id',
       'images.*'    => 'required|mimes:jpg,jpeg,png,webp,avif,bmp,gif,svg|max:5024',
    ]);

    // Check if property already has a featured image
    $hasFeatured = \App\Models\PropertyImage::where('property_id', $request->property_id)
                    ->where('is_featured', 1)
                    ->exists();

    foreach ($request->file('images') as $key => $image) {
        // Store in: storage/app/public/properties
        $path = $image->store('properties', 'public');

        // Set first image as featured if no featured exists yet
        $isFeatured = (!$hasFeatured && $key === 0) ? 1 : 0;

        PropertyImage::create([
            'property_id' => $request->property_id,
            'image_path'  => $path,
            'is_featured' => $isFeatured,
        ]);
    }

    return back()->with('success', 'Images uploaded successfully');
}


    public function setPrimary($id)
    {
        $image = PropertyImage::findOrFail($id);

        // Remove primary from other images of same property
        PropertyImage::where('property_id', $image->property_id)
            ->update(['is_featured' => 0]);

        // Set selected image as primary
        $image->update(['is_featured' => 1]);

        return back()->with('success', 'Primary image updated');
    }

    

public function destroy($id)
{
    $image = PropertyImage::findOrFail($id);

    Storage::disk('public')->delete($image->image_path);

    $image->delete();

    return back()->with('success', 'Image deleted');
}

}
