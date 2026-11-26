<?php

namespace App\Http\Controllers;

use App\Models\PromotionalProperty;

class PromotionalPropertyController extends Controller
{
    public function show(?string $slug = null)
    {
        $promotion = PromotionalProperty::with('countryRelation')->where('status', true)->when($slug, fn ($query) => $query->where('slug', $slug))->first();
        if (!$promotion) {
            $promotion = PromotionalProperty::firstOrCreate([], [
                'country_id' => null, 'city' => 'Dholera', 'brand_name' => 'Akash Infra',
                'hero_title' => 'DHOLERA SIR', 'hero_subtitle' => 'By Akash Infra',
                'hotline' => '+91 9818880789', 'status' => true,
            ]);
        }
        $promotion->loadMissing('countryRelation');
        return view('promotional-properties.index', compact('promotion'));
    }
}
