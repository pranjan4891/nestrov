<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Culture;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use File;

class CultureController extends Controller
{
    public function index() {
        $cultures = Culture::latest()->get();
        return view('admin.culture.index', compact('cultures'));
    }

    public function create() {
        return view('admin.culture.create');
    }

    public function store(Request $request)
{
   
    $request->validate([
        'title' => 'nullable|string|max:255',
        'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:10240',
    ]);

    $data = $request->all();

  
    if ($request->hasFile('image')) {
      
        $data['image'] = $request->file('image')->store('cultures', 'public');
    }

    // 3. Database mein save karein
    Culture::create($data);

    return redirect()->route('admin.culture.index')->with('success', 'Culture Image Uploaded!');
}


    public function destroy($id) {
        $data = Culture::findOrFail($id);
        if(File::exists(public_path($data->image))) {
            File::delete(public_path($data->image));
        }
        $data->delete();
        return back()->with('success', 'Image deleted!');
    }
}