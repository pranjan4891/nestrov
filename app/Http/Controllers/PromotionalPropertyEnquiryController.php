<?php

namespace App\Http\Controllers;

use App\Models\PromotionalProperty;
use App\Models\PromotionalPropertyEnquiry;
use Illuminate\Http\Request;

class PromotionalPropertyEnquiryController extends Controller
{
    public function store(Request $request, string $slug)
    {
        $promotion = PromotionalProperty::where('status', true)->where('slug', $slug)->firstOrFail();
        $validated = $request->validate([
            'user_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:190'],
            'marketing_consent' => ['required', 'accepted'],
        ]);
        PromotionalPropertyEnquiry::create(array_merge($validated, [
            'promotional_property_id' => $promotion->id,
            'property_slug' => $promotion->slug,
            'property_name' => $promotion->hero_title ?: $promotion->brand_name,
        ]));
        return response()->json(['message' => 'Thank you! Your enquiry has been submitted.', 'property_name' => $promotion->hero_title ?: $promotion->brand_name]);
    }
}
