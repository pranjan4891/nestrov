<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Milestone;

class MilestoneController extends Controller
{
    public function form()
    {
        $milestone = Milestone::first();
        return view('admin.milestones', compact('milestone'));
    }

    public function save(Request $request)
    {
        $data = $request->only(
            'title', 'description',
            'text1', 'number1',
            'text2', 'number2',
            'text3', 'number3',
            'text4', 'number4'
        );

        $milestone = Milestone::first();
        if ($milestone) {
            $milestone->update($data);
        } else {
            Milestone::create($data);
        }

        return redirect()->back()->with('success', 'Milestones updated successfully!');
    }
}
