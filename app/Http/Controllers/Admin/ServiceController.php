<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use File;
use Str;

class ServiceController extends Controller
{
    public function index() {
        $services = Service::latest()->get();
        return view('admin.service.index', compact('services'));
    }

    public function create() {
        return view('admin.service.create');
    }

   public function store(Request $request)
{
    $request->validate([
        'title' => 'required',
        'subtitle' => 'nullable',
        'description' => 'required',
        'image' => 'nullable|image|mimes:jpg,png,jpeg,webp',
        'icon' => 'nullable|image|mimes:jpg,png,jpeg,webp',
    ]);

    $data = $request->all();

    // Image 1 Save Logic
    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('services', 'public');
    }

    // Image 2 (Icon) Save Logic
    if ($request->hasFile('icon')) {
        $data['icon'] = $request->file('icon')->store('services', 'public');
    }

    $data['popup_id'] = 'popup-' . Str::slug($request->title);
    Service::create($data);

    return redirect()->route('admin.services.index')->with('success', 'Service Created!');
}
    public function edit($id) {
        $service = Service::findOrFail($id);
        return view('admin.service.edit', compact('service'));
    }

    public function update(Request $request, $id)
{
    $service = Service::findOrFail($id);
    $data = $request->all();

    // Image 1 Update
    if ($request->hasFile('image')) {
        if ($service->image) { Storage::disk('public')->delete($service->image); }
        $data['image'] = $request->file('image')->store('services', 'public');
    }

    // Image 2 (Icon) Update
    if ($request->hasFile('icon')) {
        if ($service->icon) { Storage::disk('public')->delete($service->icon); }
        $data['icon'] = $request->file('icon')->store('services', 'public');
    }

    $service->update($data);
    return redirect()->route('admin.services.index')->with('success', 'Service Updated!');
}

    public function toggleStatus($id) {
        $service = Service::findOrFail($id);
        $service->status = !$service->status;
        $service->save();
        return response()->json(['success' => true]);
    }

    public function destroy($id) {
        Service::findOrFail($id)->delete();
        return back()->with('success', 'Moved to Trash!');
    }
}