<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    /**
     * Display a listing of the countries.
     */
    public function index()
    {
       
        $countries = Country::latest()->get();
        return view('admin.countries.index', compact('countries'));
    }

    /**
     * Store a newly created country in storage.
     */
    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'name' => 'required|string|max:255|unique:countries,name',
            'currency_code' => 'required|string',
            'currency_symbol' => 'required|string',
        ]);

        
        Country::create($request->all());

        return redirect()->route('admin.countries.index')
                         ->with('success', 'Country added successfully!');
    }

    /**
     * Show the form for editing the specified country.
     */
    public function edit(Country $country)
    {
        return view('admin.countries.edit', compact('country'));
    }

    /**
     * Update the specified country in storage.
     */
    public function update(Request $request, Country $country)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:countries,name,' . $country->id,
            'currency_code' => 'required|string',
            'currency_symbol' => 'required|string',
            'is_active' => 'required|boolean',
        ]);

    
        $country->update($request->all());

        return redirect()->route('admin.countries.index')
                         ->with('success', 'Country updated successfully!');
    }

    /**
     * Remove the specified country from storage.
     */
    public function destroy(Country $country)
    {
       
        $country->delete();

        return redirect()->route('admin.countries.index')
                         ->with('success', 'Country deleted successfully!');
    }
}