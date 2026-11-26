<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    // List of active messages
    public function index()
    {
        $contacts = Contact::latest()->get(); // Soft-deleted items automatically hide ho jayenge
        return view('admin.contact.index', compact('contacts'));
    }

    // Soft delete message
    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete(); // Ye database se nahi udega, sirf 'deleted_at' fill hoga

        return redirect()->back()->with('success', 'Message moved to trash successfully!');
    }
}