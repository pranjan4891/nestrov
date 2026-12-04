<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Models\Country;

class PromotionalProperty extends Model
{
    protected $fillable = [
        'slug', 'city', 'country_id', 'crm_project_id', 'crm_project_name', 'crm_project_location', 'meta_title', 'meta_description', 'meta_keywords',
        'google_tag_script', 'conversion_script', 'brand_name', 'hotline', 'logo_image', 'favicon', 'slider_images',
        'hero_title', 'hero_subtitle', 'hero_location', 'hero_facts',
        'hero_heading', 'hero_description', 'hero_price', 'overview_label',
        'overview_title', 'overview_description', 'amenities_title',
        'price_label', 'price_title', 'payment_plan', 'floorplan_title', 'gallery_title',
        'location_title', 'location_description',
        'location_advantages', 'map_url', 'developer_label', 'developer_title', 'amenities_type', 'amenities_background_type', 'amenities_background_color', 'amenities_background_image_alt',
        'developer_description', 'developer_background_image', 'overview_image', 'overview_background_image', 'amenity_items', 'amenities_background_image', 'price_items', 'price_background_image', 'floorplan_label', 'floorplan_items', 'floorplan_background_image', 'gallery_items', 'gallery_background_image', 'location_background_image',
        'highlight_label', 'highlight_title', 'highlight_description', 'highlight_image', 'highlight_background_image', 'theme_colors',
        'brochure_image', 'disclaimer_label', 'disclaimer_content', 'privacy_policy_label', 'privacy_policy_file', 'agent_rera_label', 'agent_rera_content', 'agent_rera_file', 'status',
    ];

    protected $casts = [
        'hero_facts' => 'array', 'location_advantages' => 'array', 'amenity_items' => 'array', 'price_items' => 'array', 'floorplan_items' => 'array', 'gallery_items' => 'array',
        'status' => 'boolean', 'theme_colors' => 'array',
    ];

    public static function defaultThemeColors(): array
    {
        return ['global' => ['primary' => '#0B3153', 'secondary' => '#D9A928', 'heading' => '#111111', 'subheading' => '#444444', 'content' => '#333333', 'accent' => '#F2C94C', 'background' => '#FFFFFF'], 'sections' => ['header' => ['background' => '#FFFFFF', 'text' => '#111111', 'accent' => '#0B3153'], 'banner' => ['background' => '#0B3153', 'text' => '#FFFFFF', 'accent' => '#D9A928'], 'about' => ['background' => '#FFFFFF', 'text' => '#111111', 'accent' => '#D9A928'], 'amenities' => ['background' => '#0B3153', 'text' => '#111111', 'accent' => '#D9A928'], 'rooms' => ['background' => '#FFFFFF', 'text' => '#111111', 'accent' => '#D9A928'], 'gallery' => ['background' => '#FFFFFF', 'text' => '#111111', 'accent' => '#D9A928'], 'footer' => ['background' => '#0B3153', 'text' => '#FFFFFF', 'accent' => '#D9A928']]];
    }

    public function themeColorsWithDefaults(): array
    {
        return array_replace_recursive(self::defaultThemeColors(), $this->theme_colors ?: []);
    }

    protected static function booted(): void
    {
        static::saving(function (self $promotion) {
            $country = $promotion->country_id ? Country::find($promotion->country_id) : null;
            $countryPart = $country?->slug ?: $country?->name ?: 'india';
            $promotion->slug = Str::slug(implode('-', array_filter([$countryPart, $promotion->city, $promotion->hero_title ?: $promotion->brand_name ?: 'property'])));
        });
    }

    public function getSliderImagesAttribute($value): array { return array_values(array_filter(array_map('trim', explode(',', (string) $value)))); }
    public function setSliderImagesAttribute($value): void { $this->attributes['slider_images'] = is_array($value) ? implode(',', $value) : $value; }

    public function countryRelation()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }
}
