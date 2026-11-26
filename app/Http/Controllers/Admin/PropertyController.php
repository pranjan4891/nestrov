<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\PropertyType;
use Illuminate\Support\Str;
use App\Models\Amenity;
use App\Models\PropertyFeature;
use App\Models\Location;
use App\Models\Country; // Step 1: Added
use App\Models\State;   // Step 1: Added
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage; // Step 2: For Video Upload

class PropertyController extends Controller
{
    /**
     * Show property list
     */
    public function index(Request $request)
    {
        $properties = Property::with('type')->latest()->get();
        return view('admin.properties.index', compact('properties'));
    }

    /**
     * Show create property form
     */
    public function create()
    {
        $propertyTypes = PropertyType::where('status', 1)->get();
        $countries = Country::where('is_active', 1)->get(); // Step 1: Added Countries
        
        return view('admin.properties.create', compact('propertyTypes', 'countries'));
    }

    /**
     * Store new property
     */
    public function store(Request $request)
    {
        $request->validate([
            'property_type_id' => 'required|exists:property_types,id',
            'title'            => 'required|string|max:255|unique:properties,title',
            'price'            => 'nullable|numeric',
            'listing_status'   => 'required|in:for-sale,for-rent,sold,leased',
            'location_id'      => 'required|exists:locations,id',
            'year_built'       => 'nullable|digits:4|integer',
            'country_id'       => 'required|exists:countries,id',
            'state_id'         => 'required|exists:states,id',
        ], [
        'title.unique' => 'This property title already exists. Please use a different title.' 
        ]);

        $property = Property::create([
            'property_type_id' => $request->property_type_id,
            'title'            => $request->title,
            'slug'             => Str::slug($request->title),
            'description'      => $request->description,
            'price'            => $request->price,
            'villa_size'       => $request->villa_size,
            'property_size'    => $request->property_size,
            'garage_size'      => $request->garage_size,
            'bedrooms'         => $request->bedrooms,
            'bathrooms'        => $request->bathrooms,
            'year_built'       => $request->filled('year_built') ? Carbon::createFromFormat('Y', $request->year_built)->startOfYear() : null,
            'address'          => $request->address,
            'latitude'         => $request->latitude,
            'longitude'        => $request->longitude,
            'map_url'          => $request->map_url,
            'is_featured'      => $request->is_featured ?? 0,
            'is_active'        => $request->is_active ?? 1,
            'listing_status'   => $request->listing_status,
            'location_id'      => $request->location_id,
            'country_id'       => $request->country_id,
            'state_id'         => $request->state_id,
        ]);

        return redirect()->route('admin.properties.edit', $property->id)
                         ->with('success', 'Property added successfully. Now add images and features.')
                         ->with('active_tab', 'images');
    }

    /**
     * Show edit property form
     */
    public function edit($id)
    {
        $editProperty = Property::with('location')->findOrFail($id);
        $propertyTypes = PropertyType::where('status', 1)->get();
        
        $amenities = Amenity::orderBy('category')->orderBy('name')->get();
        $features = PropertyFeature::orderBy('name')->get();
        
        // Needed for similar properties tab
        $properties = Property::latest()->get(); 

        // Step 1: Location Dropdown Logic
        $countries = Country::where('is_active', 1)->get();
        $propertyCountryId = $editProperty->location ? $editProperty->location->country_id : null;
        $propertyStateId = $editProperty->location ? $editProperty->location->state_id : null;

        $states = $propertyCountryId ? State::where('country_id', $propertyCountryId)->where('is_active', 1)->get() : collect();
        $locations = $propertyStateId ? Location::where('state_id', $propertyStateId)->where('is_active', 1)->get() : collect();

        return view('admin.properties.edit', compact(
            'editProperty', 'propertyTypes', 'countries', 'states', 'locations', 'amenities', 'features', 'properties'
        ));
    }

    /**
     * Update existing property
     */
    public function update(Request $request, $id)
    {
        $property = Property::findOrFail($id);

        $request->validate([
            'property_type_id' => 'required|exists:property_types,id',
            'title'            => 'required|string|max:255|unique:properties,title,' . $id,
            'price'            => 'nullable|numeric',
            'location_id'      => 'required|exists:locations,id',
            'year_built'       => 'nullable|digits:4|integer',
             'country_id'       => 'required|exists:countries,id',
            'state_id'         => 'required|exists:states,id',
        ]);

        $property->update([
            'property_type_id' => $request->property_type_id,
            'title'            => $request->title,
            'slug'             => Str::slug($request->title),
            'description'      => $request->description,
            'price'            => $request->price,
            'villa_size'       => $request->villa_size,
            'property_size'    => $request->property_size,
            'garage_size'      => $request->garage_size,
            'bedrooms'         => $request->bedrooms,
            'bathrooms'        => $request->bathrooms,
            'year_built'       => $request->filled('year_built') ? Carbon::createFromFormat('Y', $request->year_built)->startOfYear() : null,
            'address'          => $request->address,
            'latitude'         => $request->latitude,
            'longitude'        => $request->longitude,
            'map_url'          => $request->map_url,
            'is_featured'      => $request->is_featured ?? 0,
            'is_active'        => $request->is_active ?? 1,
            'listing_status'   => $request->listing_status,
            'location_id'      => $request->location_id,
            'country_id'       => $request->country_id,
            'state_id'         => $request->state_id,
        ]);

        return redirect()->route('admin.properties.edit', $property->id)
                         ->with('success', 'Property updated successfully.')
                         ->with('active_tab', 'tab-property');
    }

    // Step 2: New Method to Handle Property Video/YouTube Save
    public function updateVideo(Request $request, $id)
    {
        $property = Property::findOrFail($id);

        $request->validate([
            'video_file' => 'nullable|mimes:mp4,mov,avi|max:20480', // 20MB Max
            'youtube_link' => 'nullable|url'
        ]);

        if ($request->hasFile('video_file')) {
            if ($property->video_file) {
                Storage::disk('public')->delete($property->video_file);
            }
            $property->video_file = $request->file('video_file')->store('property_videos', 'public');
        }

        if ($request->has('youtube_link')) {
            $property->youtube_link = $request->youtube_link;
        }

        $property->save();

        return back()->with('success', 'Property Video Options updated successfully!')->with('active_tab', 'images');
    }

    public function toggleActive($id)
    {
        $property = Property::findOrFail($id);
        $property->is_active = !$property->is_active;
        $property->save();
        return redirect()->back()->with('success', 'Visibility updated');
    }

    public function saveAmenities(Request $request, $id)
    {
        $property = Property::findOrFail($id);
        $property->amenities()->sync($request->amenities ?? []);
        return back()->with('success', 'Amenities updated successfully');
    }

    public function destroy($id)
    {
        Property::findOrFail($id)->delete();
        return redirect()->route('admin.properties.index')
                         ->with('success', 'Property deleted successfully');
    }

    public function show($slug)
    {
        $property = Property::with([
            'images', 'amenities', 'features', 'type'
        ])->where('slug', $slug)->firstOrFail();

        $featuredProperties = Property::with(['relatedProperties.images', 'relatedProperties.primaryImage'])
                                ->where('slug', $slug)
                                ->firstOrFail();

        return view('web.propertydetail', compact('property', 'featuredProperties'));
    }
}