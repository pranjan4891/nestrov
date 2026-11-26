<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Partner;

class PartnerController extends Controller
{
    // Display admin page
    public function index()
    {
        $partners = Partner::all(); // show all partners
        return view('admin.partners', compact('partners'));
    }

    // Add new partner
    public function save(Request $request)
    {
        $request->validate([
            'logo' => 'required|image|max:4096',
            'alt_text' => 'nullable|string|max:255',
        ]);

        $data = [
            'alt_text' => $request->alt_text,
            'is_active' => 1, // default active
        ];

        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('partners', 'public');
            $data['logo'] = $path;
        }

        Partner::create($data); // create a new partner each time

        return redirect()->back()->with('success', 'Partner added successfully!');
    }

    // Delete a partner
    public function destroy($id)
    {
        $partner = Partner::findOrFail($id);
        $partner->delete();

        return redirect()->back()->with('success', 'Partner deleted successfully!');
    }

    // Toggle is_active
    public function toggleActive($id)
    {
        $partner = Partner::findOrFail($id);
        $partner->is_active = !$partner->is_active;
        $partner->save();

        return redirect()->back()->with('success', 'Partner status updated!');
    }
}
