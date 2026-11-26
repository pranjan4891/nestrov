<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ContactPageController extends Controller
{
    public function index() {
        $contact = ContactPage::first();
        return view('admin.contact.contact_page', compact('contact'));
    }

    public function store(Request $request) {
        $contact = ContactPage::firstOrNew(['id' => 1]);
        
        $data = $request->except('banner_image');

        if ($request->hasFile('banner_image')) {
            if ($contact->banner_image) { 
                Storage::disk('public')->delete($contact->banner_image); 
            }
            $data['banner_image'] = $request->file('banner_image')->store('contacts', 'public');
        }

        $contact->fill($data)->save();
        return back()->with('success', 'Contact Page updated successfully!');
    }
}