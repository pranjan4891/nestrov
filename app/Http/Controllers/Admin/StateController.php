<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\State;
use App\Models\Country;
use Illuminate\Http\Request;

class StateController extends Controller
{
    public function index()
    {
        $states = State::with('country')->latest()->get();
        $countries = Country::where('is_active', 1)->get(); 
        
        return view('admin.states.index', compact('states', 'countries'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'country_id' => 'required|exists:countries,id',
            'name' => 'required|string|max:255',
        ]);

        State::create($request->all());

        return redirect()->route('admin.states.index')
                         ->with('success', 'State added successfully!');
    }

    public function edit(State $state)
    {
        $countries = Country::where('is_active', 1)->get();
        return view('admin.states.edit', compact('state', 'countries'));
    }

    public function update(Request $request, State $state)
    {
        $request->validate([
            'country_id' => 'required|exists:countries,id',
            'name' => 'required|string|max:255',
            'is_active' => 'required|boolean',
        ]);

        $state->update($request->all());

        return redirect()->route('admin.states.index')
                         ->with('success', 'State updated successfully!');
    }

    public function destroy(State $state)
    {
        $state->delete();
        return redirect()->route('admin.states.index')
                         ->with('success', 'State deleted successfully!');
    }
}
