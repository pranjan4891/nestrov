<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ChooseUsItem;

class ChooseUsController extends Controller
{
    // List all items
    public function index()
    {
        $items = ChooseUsItem::all();
        return view('admin.chooseus', compact('items'));
    }

    // Show form for create/edit
    public function form($id = null)
{
    $items = ChooseUsItem::all();
    $editItem = $id ? ChooseUsItem::findOrFail($id) : null;

    return view('admin.chooseus', compact('items', 'editItem'));
}


    // Save new item
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
           'image' => 'nullable|mimes:jpeg,png,jpg,gif,bmp,svg,webp,avif|max:5120',
        ]);

        $data = $request->only('title', 'description');

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('chooseus', 'public');
            $data['image'] = $path;
        }

        ChooseUsItem::create($data);

        return redirect()->route('admin.chooseus.index')->with('success', 'Item added successfully!');
    }

    // Update existing item
    public function update(Request $request, $id)
    {
        $item = ChooseUsItem::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $data = $request->only('title', 'description');

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('chooseus', 'public');
            $data['image'] =  $path;
        }

        $item->update($data);

        return redirect()->route('admin.chooseus.index')->with('success', 'Item updated successfully!');
    }

    // Delete item
    public function destroy($id)
    {
        $item = ChooseUsItem::findOrFail($id);
        $item->delete();

        return redirect()->route('admin.chooseus.index')->with('success', 'Item deleted successfully!');
    }
}
