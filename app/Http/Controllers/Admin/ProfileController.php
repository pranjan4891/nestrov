<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    // Show profile page
    public function show()
    {
        $admin = Auth::guard('admin')->user();

        // If admin not logged in, redirect to login
        if (!$admin) {
            return redirect()->route('admin.login')->withErrors('Please log in as admin.');
        }

        return view('admin.profile', compact('admin'));
    }

    // Handle profile update
    public function update(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        // Again, check for null to avoid fatal errors
        if (!$admin) {
            return redirect()->route('admin.login')->withErrors('Please log in to update your profile.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $admin->name = $request->name;

        if ($request->filled('password')) {
            $admin->password = Hash::make($request->password);
        }

        $admin->save();

        return back()->with('success', 'Profile updated successfully!');
    }
}
