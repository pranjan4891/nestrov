<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TeamSection;
use App\Models\TeamMember;
use Illuminate\Support\Facades\Storage;

class TeamController extends Controller
{
    public function index($id = null)
    {
        $section = TeamSection::first(); // Only one section
        $members = TeamMember::all();
        $editMember = null;

        if ($id) {
            $editMember = TeamMember::findOrFail($id);
        }

        return view('admin.team', compact('section', 'members', 'editMember'));
    }

    public function saveSection(Request $request)
    {
        $section = TeamSection::first() ?? new TeamSection();
        $section->title = $request->title;
        $section->description = $request->description;
        $section->save();

        return redirect()->back()->with('success', 'Section updated successfully.');
    }

    public function saveMember(Request $request, $id = null)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:2048',
        ]);

        $path = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('team', 'public');
        }

        $section = TeamSection::first();

        if ($id) {
            // ✅ Update existing member
            $member = TeamMember::findOrFail($id);
            $member->name = $request->name;
            $member->designation = $request->designation;

            if ($path) {
                // Delete old image if exists
                if ($member->image) {
                    Storage::disk('public')->delete($member->image);
                }
                $member->image = $path;
            }

            $member->save();

            // ✅ Redirect to index without id → clears form
            return redirect()->route('admin.team.index')->with('success', 'Team member updated successfully.');
        } else {
            // ✅ Create new member
            TeamMember::create([
                'team_section_id' => $section->id ?? 1,
                'name' => $request->name,
                'designation' => $request->designation,
                'image' => $path,
            ]);

            // ✅ Redirect back (form clears because no editMember)
            return redirect()->route('admin.team.index')->with('success', 'Team member added successfully.');
        }
    }

    public function deleteMember($id)
    {
        $member = TeamMember::findOrFail($id);

        if ($member->image) {
            // ✅ Correct delete path
            Storage::disk('public')->delete($member->image);
        }

        $member->delete();

        return redirect()->route('admin.team.index')->with('success', 'Member deleted successfully.');
    }
}
