<?php

namespace App\Http\Controllers;

use App\Models\JobOpening;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use App\Models\CareerSection;

class CareerController extends Controller
{
     public function index(Request $request) {
        $query = JobOpening::where('status', 1);
    
        if ($request->has('search') && $request->search != '') {
            $searchTerm = $request->search;
            
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'like', '%' . $searchTerm . '%')
                  ->orWhere('location', 'like', '%' . $searchTerm . '%')
                  ->orWhere('job_type', 'like', '%' . $searchTerm . '%');
            });
        }
    
        $jobs = $query->latest()->get();
        $career = CareerSection::first();
    
        return view('web.careerpage', compact('jobs', 'career'));
    }

    public function apply(Request $request) {
        $request->validate([
            'job_opening_id' => 'required|exists:job_openings,id',
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'resume' => 'required|mimes:pdf,doc,docx|max:2048', // Max 2MB
        ]);

        $data = $request->all();

        if($request->hasFile('resume')){
            $data['resume'] = $request->file('resume')->store('resumes', 'public');
        }

        JobApplication::create($data);

        return response()->json(['success' => true, 'message' => 'Application submitted successfully!']);
    }
}