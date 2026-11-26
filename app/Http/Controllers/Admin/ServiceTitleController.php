<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ServiceTitle;

class ServiceTitleController extends Controller
{
    /**
     * Show edit form
     */
    public function edit()
    {
        // Single record (CMS-style)
        $serviceTitle = ServiceTitle::first();

        // If no record exists, create one
        if (!$serviceTitle) {
            $serviceTitle = ServiceTitle::create([
                'main_title' => 'OUR SERVICES',
                'description' => '',
                'highlight_text' => '',
            ]);
        }

        return view('admin.service_title', compact('serviceTitle'));
    }

    /**
     * Update data
     */
    public function update(Request $request)
    {
        $request->validate([
            'main_title' => 'required|string|max:255',
            'description' => 'required|string',
            'highlight_text' => 'required|string|max:255',
        ]);

        $serviceTitle = ServiceTitle::first();

        $serviceTitle->update([
            'main_title' => $request->main_title,
            'description' => $request->description,
            'highlight_text' => $request->highlight_text,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Service section updated successfully!');
    }
}
