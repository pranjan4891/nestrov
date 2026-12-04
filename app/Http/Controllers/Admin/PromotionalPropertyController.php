<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PromotionalProperty;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use App\Models\Country;
use App\Models\Location;
use App\Models\State;
use App\Models\AmenityIcon;
use Illuminate\Support\Facades\Http;

class PromotionalPropertyController extends Controller
{
    public function index()
    {
        return view('admin.promotional-properties.index', ['promotions' => PromotionalProperty::latest()->get()]);
    }

    public function create()
    {
        $promotion = new PromotionalProperty(['brand_name' => 'Akash Infra', 'hero_title' => 'DHOLERA SIR', 'hero_subtitle' => 'By Akash Infra', 'hotline' => '+91 9818880789', 'disclaimer_label' => 'Disclaimer', 'agent_rera_label' => 'Real Estate Agent Name and RERA', 'agent_rera_content' => 'Mr. Amit Bidhuri, UPRERAAGT17591']);
        $countries = Country::where('is_active', true)->orderBy('name')->get();
        $amenityIcons = AmenityIcon::latest()->get();
        $crmProjects = $this->crmProjects();
        return view('admin.promotional-properties.edit', compact('promotion', 'countries', 'amenityIcons', 'crmProjects'));
    }

    public function edit(int $id)
    {
        $promotion = PromotionalProperty::findOrFail($id);
        if (!$promotion->logo_image) {
            $promotion->logo_image = 'public/assets/images/logo.jpg';
            $promotion->save();
        }
        $countries = Country::where('is_active', true)->orderBy('name')->get();
        $amenityIcons = AmenityIcon::latest()->get();
        $crmProjects = $this->crmProjects();
        return view('admin.promotional-properties.edit', compact('promotion', 'countries', 'amenityIcons', 'crmProjects'));
    }

    public function show(int $id)
    {
        return view('admin.promotional-properties.show', ['promotion' => PromotionalProperty::findOrFail($id)]);
    }

    public function storeAmenityIcon(Request $request)
    {
        $validated = $request->validate([
            'icon' => ['required', 'file', 'mimes:svg', 'max:1024'],
            'name' => ['required', 'string', 'max:255'],
        ]);
        $file = $request->file('icon');
        $filename = uniqid('amenity_icon_', true).'.svg';
        $directory = public_path('uploads/amenity-icons');
        File::ensureDirectoryExists($directory);
        $file->move($directory, $filename);
        $icon = AmenityIcon::create(['name' => $validated['name'], 'path' => 'uploads/amenity-icons/'.$filename]);
        return response()->json(['id' => $icon->id, 'name' => $icon->name, 'path' => $icon->path]);
    }

    public function status(Request $request, int $id)
    {
        $promotion = PromotionalProperty::findOrFail($id);
        $promotion->update(['status' => $request->validate(['status' => ['required', 'boolean']])['status']]);
        return back()->with('success', 'Promotional property status updated successfully.');
    }

    public function destroy(int $id)
    {
        PromotionalProperty::findOrFail($id)->delete();
        return back()->with('success', 'Promotional property deleted successfully.');
    }

    public function removeSliderImage(int $id, int $index)
    {
        $promotion = PromotionalProperty::findOrFail($id);
        $sliderImages = $promotion->slider_images ?: [];
        abort_unless(isset($sliderImages[$index]), 404);
        $path = ltrim($sliderImages[$index], '/');
        File::delete(str_starts_with($path, 'public/') ? base_path($path) : public_path($path));
        unset($sliderImages[$index]);
        $promotion->slider_images = array_values($sliderImages);
        $promotion->save();
        return response()->json(['message' => 'Slider image removed successfully.']);
    }

    public function cities(int $countryId)
    {
        return response()->json(Location::where('country_id', $countryId)->where('is_active', true)->orderBy('name')->get(['id', 'name']));
    }

    public function states(int $countryId)
    {
        return response()->json(State::where('country_id', $countryId)->where('is_active', true)->orderBy('name')->get(['id', 'name']));
    }

    public function stateCities(int $stateId)
    {
        return response()->json(Location::where('state_id', $stateId)->where('is_active', true)->orderBy('name')->get(['id', 'name']));
    }

    public function update(Request $request, ?int $id = null)
    {
        $promotion = $id ? PromotionalProperty::findOrFail($id) : new PromotionalProperty();
        $request->validate([
        'theme_colors' => ['nullable', 'array'],
        'theme_colors.global' => ['nullable', 'array'],
        'theme_colors.global.*' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
        'theme_colors.sections' => ['nullable', 'array'],
        'theme_colors.sections.*' => ['nullable', 'array'],
        'theme_colors.sections.*.*' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'country_id' => ['required', 'exists:countries,id'],
            'city' => ['required', 'string', 'max:255'],
            'hotline' => ['required', 'string', 'max:255'],
            'brand_name' => ['required', 'string', 'max:255'],
            'hero_title' => ['required', 'string', 'max:255'],
            'hero_subtitle' => ['required', 'string', 'max:255'],
            'hero_location' => ['required', 'string', 'max:255'],
            'hero_heading' => ['required', 'string', 'max:255'],
            'hero_description' => ['required', 'string'],
            'hero_price' => ['required', 'string', 'max:255'],
            'overview_title' => ['required', 'string', 'max:255'],
            'overview_description' => ['required', 'string'],
        ], [
            '*.required' => 'This field is required.',
        ]);
        $request->validate([
            'crm_project_id' => ['nullable', 'string', 'max:255'],
            'crm_project_name' => ['nullable', 'string', 'max:255'],
            'crm_project_location' => ['nullable', 'string', 'max:255'],
            'favicon' => ['nullable', 'image', 'mimes:ico,png,webp'],
            'logo_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'slider_images.*' => ['nullable', 'image', 'max:20480'],
            'highlight_image' => ['nullable', 'image', 'max:20480'],
            'amenities_background_image' => ['nullable', 'image', 'max:20480'],
            'amenities_background_image_alt' => ['nullable', 'image', 'max:20480'],
            'amenity_images.*' => ['nullable', 'image', 'max:20480'],
            'amenity_icon_file' => ['nullable', 'file', 'mimes:svg', 'max:1024'],
            'amenity_icon_name' => ['nullable', 'string', 'max:255'],
        ]);
        $data = $request->except(['_token', 'logo_image', 'favicon', 'slider_images', 'remove_slider_images', 'state_id', 'city_id', 'country', 'highlight_image', 'highlight_background_image', 'brochure_image', 'privacy_policy_file', 'agent_rera_file', 'developer_background_image', 'amenity_items', 'amenities_type', 'amenity_items_dirty', 'removed_amenity_icons', 'amenity_images', 'amenities_background_image', 'price_items', 'price_background_image', 'floorplan_files', 'floorplan_background_image', 'gallery_files', 'gallery_background_image', 'location_background_image', 'theme_colors']);
        if ($request->boolean('amenity_items_dirty') && $request->has('amenities_type')) {
            $data['amenities_type'] = $request->input('amenities_type') === 'icon' ? 'icon' : 'image';
        }
    $themeColors = $request->input('theme_colors');
    if (is_array($themeColors)) {
        $data['theme_colors'] = array_replace_recursive($promotion->themeColorsWithDefaults(), $themeColors);
    }
        $gallery = [];
        foreach ($request->input('gallery_titles', []) as $index => $title) {
            if (!trim($title) && !$request->hasFile("gallery_files.$index")) continue;
            $item = ['title'=>trim($title)];
            if ($request->hasFile("gallery_files.$index")) $item['image'] = $this->storeImage($request->file("gallery_files.$index"));
            elseif ($request->input("gallery_existing_images.$index")) $item['image'] = $request->input("gallery_existing_images.$index");
            $gallery[] = $item;
        }
        if ($request->has('gallery_titles')) $data['gallery_items'] = $gallery;
        $floorplans = collect($request->input('floorplan_items', []))
            ->filter(fn ($file) => filled($file))
            ->map(fn ($file) => ['file' => $file])->values()->all();
        if ($request->hasFile('floorplan_files')) {
            foreach (array_slice($request->file('floorplan_files'), 0, 3) as $file) {
                if ($file && $file->isValid()) $floorplans[] = ['file' => $this->storeImage($file)];
            }
        }
        $data['floorplan_items'] = array_slice($floorplans, 0, 3);
        if ($request->hasFile('floorplan_background_image')) $data['floorplan_background_image'] = $this->storeImage($request->file('floorplan_background_image'));
        if ($request->hasFile('gallery_background_image')) $data['gallery_background_image'] = $this->storeImage($request->file('gallery_background_image'));
        if ($request->hasFile('location_background_image')) $data['location_background_image'] = $this->storeImage($request->file('location_background_image'));
        if ($request->hasFile('developer_background_image')) $data['developer_background_image'] = $this->storeImage($request->file('developer_background_image'));
        $prices = [];
        foreach ($request->input('price_names', []) as $index => $name) {
            if (!trim($name)) continue;
            $prices[] = ['name'=>trim($name), 'size'=>trim($request->input("price_sizes.$index", '')), 'price'=>trim($request->input("price_values.$index", '')), 'button'=>trim($request->input("price_buttons.$index", 'Price Breakup'))];
        }
        if ($request->has('price_names')) $data['price_items'] = $prices;
        $amenityIndices = collect([
            array_keys($request->input('amenity_titles', [])),
            array_keys($request->input('amenity_types', [])),
            array_keys($request->input('amenity_icons', [])),
            array_keys($request->input('amenity_existing_images', [])),
            array_keys((array) $request->file('amenity_images', [])),
        ])->flatten()->unique()->sort()->values();
        $amenities = [];
        foreach ($amenityIndices as $index) {
            $title = trim((string) $request->input("amenity_titles.$index", ''));
            $type = $request->input("amenity_types.$index") ?: ($request->input("amenity_icons.$index") ? 'icon' : 'image');
            $type = $type === 'icon' ? 'icon' : 'image';
            $icon = trim((string) $request->input("amenity_icons.$index", ''));
            $existingImage = $request->input("amenity_existing_images.$index");
            $hasNewImage = $request->hasFile("amenity_images.$index");
            if ($title === '' && $icon === '' && !$existingImage && !$hasNewImage) continue;
            $item = ['type' => $type, 'title' => $title, 'description' => trim((string) $request->input("amenity_descriptions.$index", ''))];
            if ($type === 'icon') {
                if ($icon === '') continue;
                $item['icon'] = $icon;
            } elseif ($hasNewImage) {
                $item['image'] = $this->storeAmenityImage($request->file("amenity_images.$index"));
            } elseif ($existingImage) {
                $item['image'] = $existingImage;
            } else {
                continue;
            }
            $amenities[] = $item;
        }
        if ($request->boolean('amenity_items_dirty')) {
            // Keep previously saved icon cards unless the admin explicitly removed them.
            // This protects existing cards when a newly added card is submitted with a
            // different dynamic form index.
            $submittedIcons = collect($amenities)->pluck('icon')->filter()->all();
            $removedIcons = $request->input('removed_amenity_icons', []);
            foreach (($promotion->amenity_items ?: []) as $oldItem) {
                $oldIcon = $oldItem['icon'] ?? null;
                if ($request->input('amenities_type') === 'icon' && ($oldItem['type'] ?? null) === 'icon' && $oldIcon && !in_array($oldIcon, $submittedIcons, true) && !in_array($oldIcon, $removedIcons, true)) {
                    $amenities[] = $oldItem;
                }
            }
            $data['amenity_items'] = array_values($amenities);
        }
        foreach (['hero_facts', 'location_advantages'] as $field) {
            $data[$field] = $this->decodeLines($request->input($field));
        }
        foreach (['highlight_image', 'highlight_background_image', 'brochure_image', 'privacy_policy_file', 'agent_rera_file'] as $field) {
            if ($request->hasFile($field)) {
                if ($field === 'highlight_image') {
                    $data[$field] = $this->storeHighlightImage($request->file($field));
                    continue;
                }
                $filename = $request->file($field)->hashName();
                $directory = public_path('storage/promotional-properties');
                File::ensureDirectoryExists($directory);
                $request->file($field)->move($directory, $filename);
                $data[$field] = 'promotional-properties/'.$filename;
            }
        }
        if ($request->hasFile('amenity_icon_file')) {
            $file = $request->file('amenity_icon_file');
            $filename = uniqid('amenity_icon_', true).'.svg';
            $directory = public_path('uploads/amenity-icons');
            File::ensureDirectoryExists($directory);
            $file->move($directory, $filename);
            AmenityIcon::create(['name' => $request->input('amenity_icon_name') ?: pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME), 'path' => 'uploads/amenity-icons/'.$filename]);
        }
        if ($request->hasFile('amenities_background_image')) $data['amenities_background_image'] = $this->storeAmenitiesBackground($request->file('amenities_background_image'));
        if ($request->hasFile('amenities_background_image_alt')) $data['amenities_background_image_alt'] = $this->storeCroppedJpeg($request->file('amenities_background_image_alt'), 1100, 330, 'amenities_alt_bg_', 700);
        if ($request->hasFile('price_background_image')) $data['price_background_image'] = $this->storeImage($request->file('price_background_image'));
        if ($request->hasFile('logo_image')) {
            $data['logo_image'] = $this->storeLogo($request->file('logo_image'));
        }
        if ($request->hasFile('favicon')) {
            $data['favicon'] = $this->storeFavicon($request->file('favicon'));
        }
        $sliderImages = $promotion->slider_images ?: [];
        foreach ($request->input('remove_slider_images', []) as $index) {
            if (isset($sliderImages[$index])) {
                $path = ltrim($sliderImages[$index], '/');
                File::delete(str_starts_with($path, 'public/') ? base_path($path) : public_path($path));
                unset($sliderImages[$index]);
            }
        }
        if ($request->hasFile('slider_images')) {
            foreach ($request->file('slider_images') as $file) {
                $sliderImages[] = $this->storeSliderImage($file);
            }
        }
        $data['slider_images'] = array_values($sliderImages);
        $promotion->fill($data)->save();
        return back()->with('success', 'Promotional property updated successfully.');
    }

    private function decodeLines($value): array
    {
        if (is_array($value)) return collect($value)->map(fn ($line) => trim($line))->filter()->values()->all();
        return collect(preg_split('/\r\n|\r|\n/', (string) $value))
            ->map(fn ($line) => trim($line))->filter()->values()->all();
    }

    private function storeImage($file): string
    {
        $directory = public_path('storage/promotional-properties');
        File::ensureDirectoryExists($directory);
        $filename = $file->hashName();
        $file->move($directory, $filename);
        return 'public/storage/promotional-properties/'.$filename;
    }

    private function storeFavicon($file): string
    {
        $source = imagecreatefromstring((string) file_get_contents($file->getRealPath()));
        $canvas = imagecreatetruecolor(64, 64);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        imagefill($canvas, 0, 0, imagecolorallocatealpha($canvas, 255, 255, 255, 127));
        imagecopyresampled($canvas, $source, 0, 0, 0, 0, 64, 64, imagesx($source), imagesy($source));

        $directory = public_path('storage/promotional-properties');
        File::ensureDirectoryExists($directory);
        $filename = uniqid('favicon_', true).'.png';
        imagepng($canvas, $directory.'/'.$filename, 9);
        imagedestroy($source);
        imagedestroy($canvas);

        return 'public/storage/promotional-properties/'.$filename;
    }

    private function storeLogo($file): string
    {
        $source = imagecreatefromstring((string) file_get_contents($file->getRealPath()));
        $sourceWidth = imagesx($source);
        $sourceHeight = imagesy($source);
        $targetRatio = 165 / 55;
        $sourceRatio = $sourceWidth / $sourceHeight;
        if ($sourceRatio > $targetRatio) {
            $cropHeight = $sourceHeight;
            $cropWidth = (int) round($sourceHeight * $targetRatio);
            $sourceX = (int) (($sourceWidth - $cropWidth) / 2);
            $sourceY = 0;
        } else {
            $cropWidth = $sourceWidth;
            $cropHeight = (int) round($sourceWidth / $targetRatio);
            $sourceX = 0;
            $sourceY = (int) (($sourceHeight - $cropHeight) / 2);
        }
        $canvas = imagecreatetruecolor(165, 55);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        imagefill($canvas, 0, 0, imagecolorallocatealpha($canvas, 255, 255, 255, 127));
        imagecopyresampled($canvas, $source, 0, 0, $sourceX, $sourceY, 165, 55, $cropWidth, $cropHeight);
        $directory = public_path('storage/promotional-properties');
        File::ensureDirectoryExists($directory);
        $filename = uniqid('logo_', true).'.png';
        imagepng($canvas, $directory.'/'.$filename, 9);
        imagedestroy($source);
        imagedestroy($canvas);
        return 'public/storage/promotional-properties/'.$filename;
    }

    private function storeSliderImage($file): string
    {
        $source = imagecreatefromstring((string) file_get_contents($file->getRealPath()));
        $canvas = imagecreatetruecolor(1100, 550);
        $sourceRatio = imagesx($source) / imagesy($source);
        $targetRatio = 1100 / 550;
        if ($sourceRatio > $targetRatio) {
            $cropHeight = imagesy($source);
            $cropWidth = (int) round($cropHeight * $targetRatio);
            $sourceX = (int) ((imagesx($source) - $cropWidth) / 2);
            $sourceY = 0;
        } else {
            $cropWidth = imagesx($source);
            $cropHeight = (int) round($cropWidth / $targetRatio);
            $sourceX = 0;
            $sourceY = (int) ((imagesy($source) - $cropHeight) / 2);
        }
        imagecopyresampled($canvas, $source, 0, 0, $sourceX, $sourceY, 1100, 550, $cropWidth, $cropHeight);
        $directory = public_path('storage/promotional-properties');
        File::ensureDirectoryExists($directory);
        $filename = uniqid('slider_', true).'.jpg';
        $path = $directory.'/'.$filename;
        imagejpeg($canvas, $path, 85);
        foreach ([75, 65, 55, 45, 35] as $quality) {
            if (filesize($path) <= 500 * 1024) break;
            imagejpeg($canvas, $path, $quality);
        }
        imagedestroy($source);
        imagedestroy($canvas);
        return 'public/storage/promotional-properties/'.$filename;
    }

    private function storeHighlightImage($file): string
    {
        $source = imagecreatefromstring((string) file_get_contents($file->getRealPath()));
        $canvas = imagecreatetruecolor(170, 125);
        $sourceRatio = imagesx($source) / imagesy($source);
        $targetRatio = 170 / 125;
        if ($sourceRatio > $targetRatio) {
            $cropHeight = imagesy($source); $cropWidth = (int) round($cropHeight * $targetRatio);
            $sourceX = (int) ((imagesx($source) - $cropWidth) / 2); $sourceY = 0;
        } else {
            $cropWidth = imagesx($source); $cropHeight = (int) round($cropWidth / $targetRatio);
            $sourceX = 0; $sourceY = (int) ((imagesy($source) - $cropHeight) / 2);
        }
        imagecopyresampled($canvas, $source, 0, 0, $sourceX, $sourceY, 170, 125, $cropWidth, $cropHeight);
        $directory = public_path('storage/promotional-properties'); File::ensureDirectoryExists($directory);
        $filename = uniqid('highlight_', true).'.jpg'; $path = $directory.'/'.$filename;
        imagejpeg($canvas, $path, 85);
        foreach ([75, 65, 55, 45, 35] as $quality) { if (filesize($path) <= 500 * 1024) break; imagejpeg($canvas, $path, $quality); }
        imagedestroy($source); imagedestroy($canvas);
        return 'public/storage/promotional-properties/'.$filename;
    }

    private function storeAmenityImage($file): string { return $this->storeCroppedJpeg($file, 360, 240, 'amenity_', 500); }

    private function crmProjects(): array
    {
        try {
            $response = Http::acceptJson()->timeout(10)->get('https://ncapi.ncofficial.com/api/public/projects');
            if (!$response->successful()) return [];
            $projects = $response->json('data', []);
            return is_array($projects) ? $projects : [];
        } catch (\Throwable) {
            return [];
        }
    }
    private function storeAmenitiesBackground($file): string { return $this->storeCroppedJpeg($file, 1100, 660, 'amenities_bg_', 700); }

    private function storeCroppedJpeg($file, int $width, int $height, string $prefix, int $maxKb): string
    {
        $source = imagecreatefromstring((string) file_get_contents($file->getRealPath()));
        $sourceRatio = imagesx($source) / imagesy($source); $targetRatio = $width / $height;
        if ($sourceRatio > $targetRatio) { $cropHeight = imagesy($source); $cropWidth = (int) round($cropHeight * $targetRatio); $sourceX = (int) ((imagesx($source) - $cropWidth) / 2); $sourceY = 0; }
        else { $cropWidth = imagesx($source); $cropHeight = (int) round($cropWidth / $targetRatio); $sourceX = 0; $sourceY = (int) ((imagesy($source) - $cropHeight) / 2); }
        $canvas = imagecreatetruecolor($width, $height); imagecopyresampled($canvas, $source, 0, 0, $sourceX, $sourceY, $width, $height, $cropWidth, $cropHeight);
        $directory = public_path('storage/promotional-properties'); File::ensureDirectoryExists($directory); $filename = uniqid($prefix, true).'.jpg'; $path = $directory.'/'.$filename;
        imagejpeg($canvas, $path, 90);
        foreach ([82, 75, 68, 60, 50, 40, 30] as $quality) { if (filesize($path) <= $maxKb * 1024) break; imagejpeg($canvas, $path, $quality); }
        imagedestroy($source); imagedestroy($canvas); return 'public/storage/promotional-properties/'.$filename;
    }
}
