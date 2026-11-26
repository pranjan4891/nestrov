<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Trending;
use App\Models\Property;
use Illuminate\Http\Request;

class TrendingController extends Controller
{
    /**
     * Display the form for the single trending record.
     */
    public function index()
    {
        // Hamesha pehla aur akela record fetch karega
        $trending = Trending::first(); 
        $properties = Property::latest()->get();
        
        return view('admin.trending.index', compact('trending', 'properties'));
    }

    /**
     * Store or Update the single trending record.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required',
            'property_id' => 'required|exists:properties,id'
        ]);

        // updateOrCreate ensures only ONE record exists with ID 1
        Trending::updateOrCreate(
            ['id' => 1], 
            [
                'title'       => $request->title,
                'description' => $request->description,
                'property_id' => $request->property_id,
            ]
        );

        return redirect()->route('admin.trending.index')
                         ->with('success', 'Trending section saved successfully!');
    }

    /**
     * Reset functionality (Optional: If you want to clear the section)
     */
    public function destroy($id)
    {
        $trending = Trending::findOrFail($id);
        $trending->delete();
        return redirect()->back()->with('success', 'Trending section reset successfully!');
    }
}