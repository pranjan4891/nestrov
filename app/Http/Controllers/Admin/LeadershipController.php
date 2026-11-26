<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Leadership;

class LeadershipController extends Controller
{
    public function edit()
    {
        $leadership = Leadership::first();
        return view('admin.leadership', compact('leadership'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'heading' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image1' => 'nullable|image|max:4096',
            'name1' => 'nullable|string|max:255',
            'designation1' => 'nullable|string|max:255',
            'image2' => 'nullable|image|max:4096',
            'name2' => 'nullable|string|max:255',
            'designation2' => 'nullable|string|max:255',
        ]);

        $leadership = Leadership::first();

        if (!$leadership) {
            $leadership = new Leadership();
        }

        $leadership->heading = $request->heading;
        $leadership->description = $request->description;
        $leadership->name1 = $request->name1;
        $leadership->designation1 = $request->designation1;
        $leadership->name2 = $request->name2;
        $leadership->designation2 = $request->designation2;

        // Handle images
        if ($request->hasFile('image1')) {
            $path1 = $request->file('image1')->store('leadership', 'public');
            $leadership->image1 =  $path1;
        }

        if ($request->hasFile('image2')) {
            $path2 = $request->file('image2')->store('leadership', 'public');
            $leadership->image2 = $path2;
        }

        $leadership->save();

        return redirect()->route('admin.leadership.edit')->with('success', 'Leadership section updated successfully!');
    }
}
