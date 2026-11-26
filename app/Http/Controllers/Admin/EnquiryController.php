<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    // Enquiries ki list dikhane ke liye
    public function index()
    {
        $enquiries = Enquiry::latest()->get();
        return view('admin.enquiry.index', compact('enquiries'));
    }

    // Purani enquiry delete karne ke liye
    public function destroy($id)
    {
        $enquiry = Enquiry::findOrFail($id);
        $enquiry->delete();

        return redirect()->back()->with('success', 'Enquiry deleted successfully!');
    }
}