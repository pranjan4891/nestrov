<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Amenity;
use App\Models\Property;
use Illuminate\Support\Facades\Storage;

class AmenityController extends Controller
{
    /**
     * Store amenity and auto-attach to property
     */
    public function storeForProperty(Request $request, Property $property)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'category'     => 'required|in:interior,exterior',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
           
            'video_file'   => 'nullable|mimes:mp4,mov,avi|max:20480', // 20MB Max
            'youtube_link' => 'nullable|url'
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('amenities/images', 'public');
        }

        
        $videoPath = null;
        if ($request->hasFile('video_file')) {
            $videoPath = $request->file('video_file')->store('amenities/videos', 'public');
        }

        $amenity = Amenity::create([
            'name'         => $request->name,
            'category'     => $request->category,
            'image_path'   => $imagePath,

            'video_file'   => $videoPath,
            'youtube_link' => $request->youtube_link,
        ]);

        // Attach amenity to current property
        $property->amenities()->attach($amenity->id);

        return back()->with('success', 'Amenity added successfully')
                     ->with('active_tab', 'amenities'); 
    }

    /**
     * Update amenity
     */
    public function update(Request $request, Amenity $amenity)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'category'     => 'required|in:interior,exterior',
            'image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4048',
            'video_file'   => 'nullable|mimes:mp4,mov,avi|max:20480',
            'youtube_link' => 'nullable|url'
        ]);

        // Image Update Logic
        if ($request->hasFile('image')) {
            if ($amenity->image_path) {
                Storage::disk('public')->delete($amenity->image_path);
            }
            $amenity->image_path = $request->file('image')->store('amenities/images', 'public');
        }

        // Naya feature: Video Update Logic
        if ($request->hasFile('video_file')) {
            if ($amenity->video_file) {
                Storage::disk('public')->delete($amenity->video_file);
            }
            $amenity->video_file = $request->file('video_file')->store('amenities/videos', 'public');
        }

        $amenity->update([
            'name'         => $request->name,
            'category'     => $request->category,
            'youtube_link' => $request->youtube_link,
        ]);

        return back()->with('success', 'Amenity updated successfully')
                     ->with('active_tab', 'amenities');
    }

    /**
     * Delete amenity (detach + remove image and video)
     */
    public function destroy(Property $property, Amenity $amenity)
    {
        // Detach from property
        $property->amenities()->detach($amenity->id);

        // Delete image
        if ($amenity->image_path) {
            Storage::disk('public')->delete($amenity->image_path);
        }

        
        if ($amenity->video_file) {
            Storage::disk('public')->delete($amenity->video_file);
        }

        // Delete amenity
        $amenity->delete();

        return back()->with('success', 'Amenity deleted successfully')
                     ->with('active_tab', 'amenities');
    }
}