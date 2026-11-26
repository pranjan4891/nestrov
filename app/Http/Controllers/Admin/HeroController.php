<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Hero;
use Illuminate\Support\Facades\Storage;

class HeroController extends Controller
{
    public function index() {
        $heroes = Hero::latest()->get();
        return view('admin.hero.index', compact('heroes'));
    }

    public function create() {
        return view('admin.hero.form');
    }

    public function edit($id) {
        $hero = Hero::findOrFail($id);
        return view('admin.hero.form', compact('hero'));
    }

    public function store(Request $request) {
        return $this->saveHero($request);
    }

    public function update(Request $request, $id) {
        return $this->saveHero($request, $id);
    }

    protected function saveHero(Request $request, $id = null) {
        $data = $request->validate([
            'title' => 'required',
            'description' => 'nullable',
            'background_image' => $id ? 'nullable|image' : 'required|image',
        ]);

        $hero = $id ? Hero::findOrFail($id) : new Hero();
        $hero->title = $request->title;
        $hero->description = $request->description;

        if ($request->hasFile('background_image')) {
            // Delete old image if updating
            if ($hero->background_image) {
                Storage::disk('public')->delete($hero->background_image);
            }
            $hero->background_image = $request->file('background_image')->store('heroes', 'public');
        }

        $hero->save();
        return redirect()->route('hero.form')->with('success', 'Hero saved successfully!');
    }

    public function destroy($id) {
        $hero = Hero::findOrFail($id);
        if ($hero->background_image) {
            Storage::disk('public')->delete($hero->background_image);
        }
        $hero->delete();
        return back()->with('success', 'Hero deleted successfully!');
    }

    public function toggleStatus($id) {
        $hero = Hero::findOrFail($id);
        $hero->status = !$hero->status;
        $hero->save();
        return back()->with('success', 'Status updated!');
    }
}