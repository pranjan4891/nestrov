<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\Country; // Add this
use App\Models\State;   // Add this
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function index()
    {
        
        $locations = Location::with(['country', 'state'])->latest()->get();
        $trashed = Location::onlyTrashed()->get(); 
        
      
        $countries = Country::where('is_active', 1)->get();
        
        return view('admin.locations.index', compact('locations', 'trashed', 'countries'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'country_id' => 'required|exists:countries,id',
            'state_id' => 'required|exists:states,id',
            'name' => 'required|max:255', 
        ]);

        Location::create($request->all());

        return back()->with('success', 'Location created successfully!');
    }

   
    public function getStates(Request $request)
    {
        $states = State::where('country_id', $request->country_id)->where('is_active', 1)->get();
        return response()->json($states);
    }

    public function destroy(Location $location)
    {
        $location->delete(); 
        return back()->with('success', 'Location moved to trash!');
    }


  
    public function edit(Location $location)
    {
        $countries = Country::where('is_active', 1)->get();
       
        $states = State::where('country_id', $location->country_id)->where('is_active', 1)->get();
        
        return view('admin.locations.edit', compact('location', 'countries', 'states'));
    }


    public function update(Request $request, Location $location)
    {
        $request->validate([
            'country_id' => 'required|exists:countries,id',
            'state_id' => 'required|exists:states,id',
            'name' => 'required|max:255',
            'is_active' => 'required|boolean',
        ]);

        $location->update($request->all());

        return redirect()->route('locations.index')
                         ->with('success', 'Location updated successfully!');
    }



    public function restore($id)
    {
        $location = Location::withTrashed()->findOrFail($id);
        $location->restore();
        return back()->with('success', 'Location restored!');
    }

    public function forceDelete($id)
    {
        $location = Location::withTrashed()->findOrFail($id);
        $location->forceDelete();
        return back()->with('success', 'Location permanently deleted!');
    }

    public function getLocations(Request $request)
    {
        $locations = Location::where('state_id', $request->state_id)->where('is_active', 1)->get();
        return response()->json($locations);
    }
}
