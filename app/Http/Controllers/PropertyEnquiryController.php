<?php

namespace App\Http\Controllers;

namespace App\Http\Controllers;

use App\Models\PropertyEnquiry;
use App\Jobs\SendPropertyEnquiryEmails;
use Illuminate\Http\Request;

class PropertyEnquiryController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'property_id' => 'required',
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'country_code' => 'required|string|max:10',
            'mobile_no' => 'required|string|max:30',
            'message' => 'nullable'
        ]);

        // 1. Database mein save karein
        $enquiry = PropertyEnquiry::create($request->all());

        // 2. Background Job Dispatch karein (Mail ke liye)
        dispatch(new SendPropertyEnquiryEmails($enquiry));

        return response()->json([
            'status' => 'success',
            'message' => 'Thank you! Your enquiry has been submitted successfully.'
        ]);
    }
}
