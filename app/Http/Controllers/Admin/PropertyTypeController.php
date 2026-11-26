<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PropertyType;
use Illuminate\Http\Request;

class PropertyTypeController extends Controller
{
    /**
     * List + Add/Edit form
     */
    public function index(Request $request)
    {
        $types = PropertyType::latest()->get();

        $editType = null;
        if ($request->has('edit')) {
            $editType = PropertyType::findOrFail($request->edit);
        }

        return view('admin.properties.property-types', compact('types', 'editType'));
    }

    /**
     * Store
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        PropertyType::create([
            'name'   => $request->name,
            'status' => $request->status ?? 1,
        ]);

        return redirect()->route('admin.property-types.index')
            ->with('success', 'Property type added successfully');
    }

    /**
     * Update
     */
    public function update(Request $request, $id)
    {
        $type = PropertyType::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $type->update([
            'name'   => $request->name,
            'status' => $request->status ?? 1,
        ]);

        return redirect()->route('admin.property-types.index')
            ->with('success', 'Property type updated successfully');
    }

    /**
     * Delete (optional)
     */
    public function destroy($id)
    {
        PropertyType::findOrFail($id)->delete();

        return redirect()->back()->with('success', 'Property type deleted');
    }
}
