<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PromotionalPropertyEnquiry;

class PromotionalPropertyEnquiryController extends Controller
{
    public function index()
    {
        return view('admin.promotional-properties.enquiries', [
            'enquiries' => PromotionalPropertyEnquiry::latest()->get(),
        ]);
    }
}
