<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\PropertyFeature;

class PropertyFeatureController extends Controller
{
    /**
     * Store feature & auto-attach to property
     */
    public function storeForProperty(Request $request, Property $property)
{
    $request->validate([
        'name'       => 'required|string|max:255',
        'icon_class' => 'nullable|string|max:255',
        'icon'       => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048', 
    ]);

    $data = $request->only('name', 'icon_class');

    if ($request->hasFile('icon')) {
        // Using your reference style: 'properties' folder in 'public' disk
        $data['icon_image'] = $request->file('icon')->store('properties', 'public');
    }

    $feature = PropertyFeature::create($data);
    $property->features()->attach($feature->id);

    return back()->with('success', 'Amenities 2 added successfully');
}

public function update(Request $request, PropertyFeature $feature)
{
    $request->validate([
        'name'       => 'required|string|max:255',
        'icon_class' => 'nullable|string|max:255',
        'icon'       => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048',
    ]);

    $data = $request->only('name', 'icon_class');

    if ($request->hasFile('icon')) {
        // Delete old icon if it exists to save space
        if ($feature->icon_image && \Storage::disk('public')->exists($feature->icon_image)) {
            \Storage::disk('public')->delete($feature->icon_image);
        }
        
        $data['icon_image'] = $request->file('icon')->store('properties', 'public');
    }

    $feature->update($data);

    return back()->with('success', 'Amenities 2 updated successfully');
}

    /**
     * Delete feature (detach from property)
     */
    public function destroy(Property $property, PropertyFeature $feature)
    {
        // Detach feature from property
        $property->features()->detach($feature->id);

        // Delete feature
        $feature->delete();

        return back()->with('success', 'Feature deleted successfully');
    }

    public function updateRelated(Request $request, $id)
{
    $property = Property::findOrFail($id);
    // sync() method purane links hata kar naye links save kar dega
    $property->relatedProperties()->sync($request->related_ids);

    return back()->with('success', 'Similar properties updated!')->with('active_tab', 'related');
}
}
