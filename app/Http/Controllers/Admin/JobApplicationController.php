<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use Illuminate\Support\Facades\Storage;

class JobApplicationController extends Controller
{
    public function index() {
        // 'jobOpening' relationship ke saath data mangwayein
        $applications = JobApplication::with('jobOpening')->latest()->get();
        return view('admin.applications.index', compact('applications'));
    }

    public function destroy($id) {
        JobApplication::findOrFail($id)->delete();
        return back()->with('success', 'Application moved to trash!');
    }

    public function download($id) {
        $application = JobApplication::findOrFail($id);
        $path = storage_path('app/public/' . $application->resume);
        
        if (file_exists($path)) {
            return response()->download($path);
        }
        return back()->with('error', 'File not found!');
    }
}