<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobOpening;
use Illuminate\Http\Request;

class JobOpeningController extends Controller
{
    public function index() {
        $jobs = JobOpening::latest()->get();
        return view('admin.jobs.index', compact('jobs'));
    }

    public function create() {
        return view('admin.jobs.create');
    }

    public function store(Request $request) {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'job_type' => 'required',
            'experience' => 'required',
            'location' => 'required',
        ]);

        JobOpening::create($data);
        return redirect()->route('admin.jobs.index')->with('success', 'Job Opening Created!');
    }

    public function edit(JobOpening $job) {
        return view('admin.jobs.edit', compact('job'));
    }

    public function update(Request $request, JobOpening $job) {
        $data = $request->validate([
            'title' => 'required',
            'job_type' => 'required',
            'experience' => 'required',
            'location' => 'required',
            'description' => 'required',
        ]);

        $job->update($data);
        return redirect()->route('admin.jobs.index')->with('success', 'Job Updated!');
    }

    public function toggleStatus($id) {
        $job = JobOpening::findOrFail($id);
        $job->status = !$job->status;
        $job->save();
        return response()->json(['success' => true]);
    }

    public function destroy(JobOpening $job) {
        $job->delete(); // Soft Delete
        return back()->with('success', 'Job moved to Trash!');
    }
}