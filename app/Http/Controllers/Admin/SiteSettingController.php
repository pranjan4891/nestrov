<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SiteSettingController extends Controller
{
    public function edit()
    {
        $setting = SiteSetting::firstOrCreate(['id' => 1], [
            'social_links' => []
        ]);

        return view('admin.settings.edit', compact('setting'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'header_logo' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
            'footer_logo' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
            'favicon' => 'nullable|image|mimes:ico,png,webp|max:1024',
            'footer_description' => 'nullable|string',
            'social_links' => 'nullable|array',
        ]);

        $setting = SiteSetting::first();

        // Handle Header Logo Upload
        if ($request->hasFile('header_logo')) {
            if ($setting->header_logo) {
                Storage::disk('public')->delete($setting->header_logo);
            }
            $setting->header_logo = $request->file('header_logo')->store('settings', 'public');
        }

        // Handle Footer Logo Upload
        if ($request->hasFile('footer_logo')) {
            if ($setting->footer_logo) {
                Storage::disk('public')->delete($setting->footer_logo);
            }
            $setting->footer_logo = $request->file('footer_logo')->store('settings', 'public');
        }

        // Handle Favicon Upload
        if ($request->hasFile('favicon')) {
            if ($setting->favicon) {
                Storage::disk('public')->delete($setting->favicon);
            }
            $setting->favicon = $request->file('favicon')->store('settings', 'public');
        }

        $setting->footer_description = $request->footer_description;
        
        $socialLinks = array_filter($request->social_links ?? [], function($link) {
            return !is_null($link['platform']) && !is_null($link['url']);
        });
        $setting->social_links = $socialLinks;

        $setting->save();

        return redirect()->back()->with('success', 'Website Settings updated successfully!');
    }
}