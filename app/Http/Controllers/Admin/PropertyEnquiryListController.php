<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PropertyEnquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PropertyEnquiryListController extends Controller
{
    /**
     * Display a listing of the property enquiries.
     */
    public function index()
    {
        // Eager loading 'property' to avoid N+1 query issues
        // latest() se naye enquiries upar dikhengi
        $enquiries = PropertyEnquiry::with('property')->latest()->get();

        return view('admin.property_enquiries.index', compact('enquiries'));
    }

    /**
     * Display the specified enquiry (Optional: For Modal or Detail View).
     */
    public function show($id)
    {
        $enquiry = PropertyEnquiry::with('property')->findOrFail($id);
        
        return response()->json([
            'status' => 'success',
            'data'   => $enquiry
        ]);
    }

    /**
     * Remove the specified enquiry from storage.
     */
    public function destroy($id)
    {
        try {
            $enquiry = PropertyEnquiry::findOrFail($id);
            $enquiry->delete();

            // Redirect back with SweetAlert success message
            return redirect()->back()->with('success', 'Property enquiry has been deleted successfully!');
            
        } catch (\Exception $e) {
            // Log the error for debugging
            Log::error("Enquiry Delete Error: " . $e->getMessage());
            
            return redirect()->back()->with('error', 'Something went wrong while deleting the enquiry.');
        }
    }
}