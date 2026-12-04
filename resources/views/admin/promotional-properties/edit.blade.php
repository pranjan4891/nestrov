@extends('admin.layouts.master')

@section('content')
<div class="container-fluid mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">{{ $promotion->exists ? 'Edit Promotional Property' : 'Add Promotional Property' }}</h4>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.promotional_properties.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if($errors->any()) <div class="alert alert-danger">Please correct the highlighted fields.</div> @endif
 <form method="POST" action="{{ $promotion->exists ? route('admin.promotional_properties.update', $promotion->id) : route('admin.promotional_properties.store') }}" enctype="multipart/form-data" class="promotional-editor">
@csrf @if($promotion->exists) @method('PUT') @endif
<input type="hidden" name="amenity_items_dirty" id="amenity-items-dirty" value="0">
<div id="removed-amenity-icons"></div>
        @php($theme = $promotion->themeColorsWithDefaults())
        <div class="card shadow-sm mb-4 header-card"><div class="card-header"><h5>Header & Meta</h5></div><div class="card-body">
        <div class="theme-colours-card border rounded p-3 mb-4">
            <h3>Theme colours</h3>
            <p class="text-muted">Choose global and section-wise colours for this promotional property.</p>
            <h5>Global theme colours</h5>
            <div class="row g-3">
                @foreach($theme['global'] as $key => $value)
                    <div class="col-sm-6 col-lg-3">
                        <label class="form-label text-capitalize">{{ str_replace('_', ' ', $key) }}</label>
                        <input type="color" name="theme_colors[global][{{ $key }}]" value="{{ old('theme_colors.global.'.$key, $value) }}" class="form-control form-control-color w-100">
                    </div>
                @endforeach
            </div>
            <h5 class="mt-4">Section-wise colours</h5>
            <div class="row g-3">
                @foreach($theme['sections'] as $section => $colours)
                    <div class="col-md-6 col-xl-3">
                        <div class="border rounded p-3 h-100">
                            <h6 class="text-capitalize">{{ $section }}</h6>
                            <div class="row g-2">
                                @foreach($colours as $key => $value)
                                    <div class="col-4">
                                        <label class="small text-capitalize">{{ $key }}</label>
                                        <input type="color" name="theme_colors[sections][{{ $section }}][{{ $key }}]" value="{{ old('theme_colors.sections.'.$section.'.'.$key, $value) }}" class="form-control form-control-color w-100">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="row g-3">
            <div class="col-md-4"><label class="form-label">CRM Project</label><select name="crm_project_id" id="crm-project" class="form-select"><option value="">-- Search/select CRM project --</option>@foreach($crmProjects as $project)<option value="{{ $project['project_id'] ?? '' }}" data-name="{{ $project['project_name'] ?? '' }}" data-location="{{ $project['location_name'] ?? '' }}" @selected(old('crm_project_id', $promotion->crm_project_id) == ($project['project_id'] ?? ''))>{{ $project['project_name'] ?? 'Unnamed project' }} — {{ $project['location_name'] ?? '—' }}</option>@endforeach</select></div>
            <div class="col-md-4"><label class="form-label">CRM Project Name</label><input type="text" name="crm_project_name" id="crm-project-name" class="form-control" value="{{ old('crm_project_name', $promotion->crm_project_name) }}" readonly></div>
            <div class="col-md-4"><label class="form-label">CRM Project Location</label><input type="text" name="crm_project_location" id="crm-project-location" class="form-control" value="{{ old('crm_project_location', $promotion->crm_project_location) }}" readonly></div>
            <div class="col-md-3"><label class="form-label">Country</label><select name="country_id" id="promotion-country" class="form-select country-select"><option value="">-- Select active country --</option>@foreach($countries as $country)<option value="{{ $country->id }}" @selected(old('country_id', $promotion->country_id) == $country->id)>{{ $country->name }}</option>@endforeach</select></div>
            <div class="col-md-3"><label class="form-label">City</label><input type="text" name="city" class="form-control" value="{{ old('city', $promotion->city) }}" placeholder="Enter city name"></div>
            <div class="col-md-3"><label class="form-label">Hotline</label><input name="hotline" class="form-control" value="{{ old('hotline', $promotion->hotline) }}"></div>
            <div class="col-md-3"><label class="form-label">Logo upload</label><input type="file" name="logo_image" id="logo-image-input" class="form-control" accept="image/*"><small class="text-muted">Crop to 165×55, max 150 KB.</small><div id="logo-preview" class="mt-2">@if($promotion->logo_image)<img src="{{ asset($promotion->logo_image) }}" class="img-thumbnail" style="height:55px;width:165px;object-fit:contain">@endif</div></div>
            <div class="col-md-3"><label class="form-label">Favicon</label><input type="file" name="favicon" id="favicon-input" class="form-control" accept=".ico,.png,.webp,image/png,image/webp"><small class="text-muted">Select an image, crop to 64×64, max 100 KB.</small><div id="favicon-preview">@if($promotion->favicon)<img src="{{ asset($promotion->favicon) }}" class="img-thumbnail mt-2" style="height:70px;width:70px;object-fit:contain">@endif</div></div>
            <div class="col-md-6"><label class="form-label">Meta title</label><input name="meta_title" class="form-control" value="{{ old('meta_title', $promotion->meta_title) }}"></div>
            <div class="col-md-6"><label class="form-label">Meta description</label><textarea name="meta_description" rows="3" class="form-control">{{ old('meta_description', $promotion->meta_description) }}</textarea></div>
            <div class="col-md-6"><label class="form-label">Meta keywords</label><textarea name="meta_keywords" rows="3" class="form-control">{{ old('meta_keywords', $promotion->meta_keywords) }}</textarea></div>
            <div class="col-md-6"><label class="form-label">Google tag script</label><textarea name="google_tag_script" rows="6" class="form-control">{{ old('google_tag_script', $promotion->google_tag_script) }}</textarea></div>
        </div></div></div>
        <div class="card shadow-sm mb-4 highlights-card"><div class="card-header"><h4>Highlights Section</h4></div><div class="card-body row g-3">
            <div class="col-md-4"><label class="form-label">Highlights label</label><input name="highlight_label" class="form-control" value="{{ $promotion->highlight_label ?: 'HIGHLIGHTS' }}"></div>
            <div class="col-md-8"><label class="form-label">Highlights title</label><input name="highlight_title" class="form-control" value="{{ $promotion->highlight_title }}"></div>
            <div class="col-md-8"><label class="form-label">Highlights description</label><textarea name="highlight_description" rows="4" class="form-control">{{ $promotion->highlight_description }}</textarea></div>
            <div class="col-md-4"><label class="form-label">Highlights image</label><input type="file" name="highlight_image" id="highlight-image-input" class="form-control" accept="image/*"><small class="text-muted">Crop ratio 170×125, max 500 KB.</small><div id="highlight-preview">@if($promotion->highlight_image)<img src="{{ asset($promotion->highlight_image) }}" class="img-thumbnail mt-2" style="height:125px;width:170px;object-fit:cover">@endif</div></div>
            <div class="col-md-4"><label class="form-label">Highlights background image</label><input type="file" name="highlight_background_image" class="form-control section-background-input" data-preview="highlight-background-preview" accept="image/*"><small class="text-muted">Crop ratio 110:66, final resize 1100×660, maximum 700 KB.</small><div id="highlight-background-preview">@if($promotion->highlight_background_image)<img src="{{ asset($promotion->highlight_background_image) }}" class="img-thumbnail mt-2" style="height:66px;width:110px;object-fit:cover">@endif</div></div>
        </div></div>
        <div class="card shadow-sm mb-4 hero-card"><div class="card-header"><h4>Hero Section</h4><small class="text-muted">This section appears above Highlights on the landing page.</small></div><div class="card-body"><div class="row g-3">
            <div class="col-md-12"><div class="row g-3">@foreach(['brand_name'=>'Brand name','hero_title'=>'Title','hero_subtitle'=>'Subtitle','hero_location'=>'Location','hero_heading'=>'Heading','hero_description'=>'Description','hero_price'=>'Price'] as $field=>$label)<div class="col-md-3"><label class="form-label">{{ $label }}</label><input name="{{ $field }}" class="form-control" value="{{ old($field, $promotion->$field) }}"></div>@endforeach</div></div>
            <div class="col-md-6"><label class="form-label">Slider images</label><input type="file" name="slider_images[]" id="slider-images-input" class="form-control" accept="image/*" multiple><small class="text-muted">One image at a time or select multiple images together.</small><div id="slider-preview" class="row mt-2">@foreach(($promotion->slider_images ?: []) as $i=>$image)<div class="col-3 mb-2 existing-slider"><img src="{{ asset($image) }}" class="img-thumbnail" style="height:70px;width:100%;object-fit:cover"><button type="button" class="btn btn-sm btn-danger w-100 remove-existing-slider" data-index="{{ $i }}">Remove</button><input type="hidden" name="keep_slider_images[]" value="{{ $image }}"></div>@endforeach</div></div>
            <div class="col-md-6"><label class="form-label">Key points</label><div id="hero-facts">@foreach(($promotion->hero_facts ?: ['']) as $fact)<div class="input-group mb-2"><input name="hero_facts[]" class="form-control" value="{{ $fact }}"><button type="button" class="btn btn-outline-danger remove-fact">×</button></div>@endforeach</div><button type="button" id="add-fact" class="btn btn-sm btn-outline-primary">+ Add key point</button></div>
        </div></div></div>
        <div class="card shadow-sm mb-4 overview-card"><div class="card-header"><h4>Overview Section</h4></div><div class="card-body row g-3">
            <div class="col-md-4"><label class="form-label">Overview label</label><input name="overview_label" class="form-control" value="{{ old('overview_label', $promotion->overview_label) }}"></div>
            <div class="col-md-8"><label class="form-label">Overview title</label><input name="overview_title" class="form-control" value="{{ old('overview_title', $promotion->overview_title) }}"></div>
            <div class="col-md-8"><label class="form-label">Overview description</label><textarea name="overview_description" rows="5" class="form-control">{{ old('overview_description', $promotion->overview_description) }}</textarea></div>
            <div class="col-md-4"><label class="form-label">Brochure (PDF, image or Word)</label><input type="file" name="brochure_image" class="form-control" accept=".pdf,.doc,.docx,image/*">@if($promotion->brochure_image)<small>{{ $promotion->brochure_image }}</small>@endif</div>
        </div></div>
        <div class="card shadow-sm mb-4 amenities-card"><div class="card-header"><h4>Amenities Section</h4></div><div class="card-body">
            <div class="row g-3 mb-3"><div class="col-md-4"><label>Section title</label><input name="amenities_title" class="form-control" value="{{ $promotion->amenities_title }}"></div><div class="col-md-8" id="amenities-background-image-wrap"><label>Section background image</label><input type="file" name="amenities_background_image" id="amenities-background-input" class="form-control" accept="image/*"><small class="text-muted">Crop ratio 110:66, final resize 1100×660, maximum 700 KB.</small>@if($promotion->amenities_background_image)<img src="{{ asset($promotion->amenities_background_image) }}" class="img-thumbnail mt-2" style="height:66px;width:110px;object-fit:cover">@endif</div></div>
            <div class="amenities-config border rounded-3 p-3 mb-3"><div class="row g-3 mb-3"><div class="col-md-4"><label>Amenities type</label><div><label class="me-3"><input type="radio" name="amenities_type" value="image" checked> Image</label><label><input type="radio" name="amenities_type" value="icon"> Icon</label></div></div><div class="col-md-4"><label>Amenities background type</label><div><label class="me-3"><input type="radio" name="amenities_background_type" value="color" @checked(($promotion->amenities_background_type ?: 'color') === 'color')> Color</label><label><input type="radio" name="amenities_background_type" value="image" @checked($promotion->amenities_background_type === 'image')> Image</label></div></div><div class="col-md-4" id="amenities-background-color-wrap" style="{{ $promotion->amenities_background_type === 'image' ? 'display:none' : '' }}"><label>Background color</label><input type="color" name="amenities_background_color" class="form-control form-control-color" value="{{ $promotion->amenities_background_color ?: '#0b3153' }}"></div></div>
            <div id="amenity-icon-library" class="border rounded-3 p-3 mb-3" style="display:none"><div class="d-flex justify-content-between align-items-center mb-2"><label class="mb-0">Select amenity icon</label><input type="file" name="amenity_icon_file" id="amenity-icon-file" class="form-control w-auto" accept=".svg,image/svg+xml"></div><div class="row g-2" id="amenity-icon-grid">@foreach(($amenityIcons ?? []) as $icon)<div class="col-6 col-md-2"><button type="button" class="amenity-icon-option btn btn-light border w-100" data-icon-path="{{ $icon->path }}"><img src="{{ asset('public/'.$icon->path) }}" alt="{{ $icon->name }}" style="height:42px;width:42px;object-fit:contain"><small class="d-block text-truncate">{{ $icon->name }}</small></button></div>@endforeach</div><button type="button" class="btn btn-primary mt-3" id="use-amenity-icon" disabled>Use icon</button></div>
            <div id="amenity-cards">@foreach(($promotion->amenity_items ?: []) as $index=>$item)<div class="card p-3 mb-3 amenity-card" data-icon-path="{{ $item['icon'] ?? '' }}"><div class="row g-2">@if(($item['type'] ?? 'image') === 'icon')<div class="col-md-4 amenity-icon-preview"><img src="{{ asset('public/'.ltrim($item['icon'] ?? '', '/')) }}" alt="Amenity icon" style="height:80px;width:120px;object-fit:contain"><input type="hidden" name="amenity_types[{{ $index }}]" value="icon"><input type="hidden" name="amenity_icons[{{ $index }}]" value="{{ $item['icon'] ?? '' }}"></div>@else<div class="col-md-4 amenity-image-field"><label>Image (360×240, max 500 KB)</label><input type="hidden" name="amenity_types[{{ $index }}]" value="image"><input type="file" name="amenity_images[{{ $index }}]" class="form-control amenity-image-input" accept="image/*">@if(!empty($item['image']))<img src="{{ asset($item['image']) }}" class="img-thumbnail mt-1" style="height:80px;width:120px;object-fit:cover"><input type="hidden" name="amenity_existing_images[{{ $index }}]" value="{{ $item['image'] }}">@endif</div>@endif<div class="col-md-4"><label>Title</label><input name="amenity_titles[{{ $index }}]" class="form-control" value="{{ $item['title'] ?? '' }}"></div><div class="col-md-4 d-flex align-items-end"><button type="button" class="btn btn-danger remove-amenity">Remove</button></div></div></div>@endforeach</div>
            <div id="amenities-background-alt-wrap" style="{{ $promotion->amenities_background_type === 'image' ? '' : 'display:none' }}" class="row g-3 mb-3"><div class="col-md-6"><label>Background image</label><input type="file" name="amenities_background_image_alt" id="amenities-background-alt-input" class="form-control" accept="image/*"><small class="text-muted">Crop ratio 110:33, final resize 1100×330, maximum 700 KB.</small>@if($promotion->amenities_background_image_alt)<img src="{{ asset($promotion->amenities_background_image_alt) }}" class="img-thumbnail mt-2" style="height:33px;width:110px;object-fit:cover">@endif</div></div><div id="add-amenity-wrap"><button type="button" id="add-amenity" class="btn btn-outline-primary">+ Add amenity</button></div></div>
        </div></div>
        <div class="card shadow-sm mb-4 content-card"><div class="card-header"><h4>Developer Section</h4></div><div class="card-body">
            <div class="row g-3">
                @foreach(['developer_label'=>'Section label','developer_title'=>'Developer title'] as $field=>$label)
                    <div class="col-md-4"><label class="form-label">{{ $label }}</label><input name="{{ $field }}" class="form-control" value="{{ old($field, $promotion->$field) }}"></div>
                @endforeach
                @foreach(['developer_description'=>'Developer description'] as $field=>$label)
                    <div class="col-md-6"><label class="form-label">{{ $label }}</label><textarea name="{{ $field }}" rows="3" class="form-control">{{ old($field, $promotion->$field) }}</textarea></div>
                @endforeach
                <div class="col-md-4"><label class="form-label">Developer background image</label><input type="file" name="developer_background_image" id="developer-background-input" class="form-control section-background-input" data-preview="developer-background-preview" accept="image/*"><small class="text-muted">Crop ratio 110:66, final resize 1100×660, maximum 700 KB.</small><div id="developer-background-preview" class="mt-2">@if($promotion->developer_background_image)<img src="{{ asset($promotion->developer_background_image) }}" class="img-thumbnail" style="height:66px;width:110px;object-fit:cover">@endif</div></div>
            </div>
        </div></div>
        <div class="card shadow-sm mb-4 floorplan-card"><div class="card-header"><h4>Floor Plan Section</h4><small class="text-muted">Maximum 3 files: PDF, image or Word document.</small></div><div class="card-body">
            <div class="row g-3"><div class="col-md-4"><label>Section label</label><input name="floorplan_label" class="form-control" value="{{ $promotion->floorplan_label ?: 'FLOOR PLAN' }}"></div><div class="col-md-4"><label>Section title</label><input name="floorplan_title" class="form-control" value="{{ $promotion->floorplan_title }}"></div><div class="col-md-4"><label>Background image</label><input type="file" name="floorplan_background_image" id="floorplan-background-input" class="form-control section-background-input" data-preview="floorplan-background-preview" accept="image/*"><small class="text-muted">Crop ratio 110:66, final resize 1100×660, maximum 700 KB.</small><div id="floorplan-background-preview" class="mt-2">@if($promotion->floorplan_background_image)<img src="{{ asset($promotion->floorplan_background_image) }}" class="img-thumbnail" style="height:66px;width:110px;object-fit:cover">@endif</div></div></div>
            <div class="row g-3 mt-2"><div class="col-md-4"><label>Floor plan file 1</label><input type="file" name="floorplan_files[]" class="form-control floorplan-new-file" accept="image/*,.pdf,.doc,.docx"><div class="floorplan-file-preview mt-2"></div></div><div class="col-md-4"><label>Floor plan file 2</label><input type="file" name="floorplan_files[]" class="form-control floorplan-new-file" accept="image/*,.pdf,.doc,.docx"><div class="floorplan-file-preview mt-2"></div></div><div class="col-md-4"><label>Floor plan file 3</label><input type="file" name="floorplan_files[]" class="form-control floorplan-new-file" accept="image/*,.pdf,.doc,.docx"><div class="floorplan-file-preview mt-2"></div></div></div>
            <div class="row mt-3">@foreach(array_slice($promotion->floorplan_items ?: [], 0, 3) as $index=>$item)<div class="col-md-4 floorplan-existing"><div class="border rounded p-3"><strong class="d-block text-truncate">{{ basename($item['file'] ?? '') }}</strong>@if(!empty($item['file']) && preg_match('/\.(jpg|jpeg|png|webp|gif)$/i',$item['file']))<img src="{{ asset($item['file']) }}" class="img-thumbnail d-block mt-2" style="height:80px;width:100%;object-fit:cover">@else<span class="text-muted d-block mt-2">{{ basename($item['file'] ?? '') }}</span>@endif<input type="hidden" name="floorplan_items[]" value="{{ $item['file'] ?? '' }}"></div></div>@endforeach</div>
        </div></div>
        <div class="card shadow-sm mb-4 price-card-section"><div class="card-header"><h4>Price Section</h4></div><div class="card-body">
            <div class="row g-3 mb-3"><div class="col-md-4"><label>Section label</label><input name="price_label" class="form-control" value="{{ $promotion->price_label }}"></div><div class="col-md-4"><label>Section title</label><input name="price_title" class="form-control" value="{{ $promotion->price_title }}"></div><div class="col-md-4"><label>Payment plan</label><input name="payment_plan" class="form-control" value="{{ $promotion->payment_plan }}"></div><div class="col-md-6"><label>Background image</label><input type="file" name="price_background_image" class="form-control section-background-input" data-preview="price-background-preview" accept="image/*"><small class="text-muted">Crop ratio 110:66, final resize 1100×660, maximum 700 KB.</small><div id="price-background-preview">@if($promotion->price_background_image)<img src="{{ asset($promotion->price_background_image) }}" class="img-thumbnail mt-2" style="height:66px;width:110px;object-fit:cover">@endif</div></div></div>
            <div id="price-cards">@foreach(($promotion->price_items ?: []) as $index=>$item)<div class="card p-3 mb-3 price-card"><div class="row g-2"><div class="col-md-3"><label>Plot name</label><input name="price_names[{{ $index }}]" class="form-control" value="{{ $item['name'] ?? '' }}"></div><div class="col-md-3"><label>Size</label><input name="price_sizes[{{ $index }}]" class="form-control" value="{{ $item['size'] ?? '' }}"></div><div class="col-md-3"><label>Price</label><input name="price_values[{{ $index }}]" class="form-control" value="{{ $item['price'] ?? '' }}"></div><div class="col-md-2"><label>Button</label><input name="price_buttons[{{ $index }}]" class="form-control" value="{{ $item['button'] ?? 'Price Breakup' }}"></div><div class="col-md-1 d-flex align-items-end"><button type="button" class="btn btn-danger remove-price">×</button></div></div></div>@endforeach</div>
            <button type="button" id="add-price" class="btn btn-outline-primary">+ Add plot</button>
        </div></div>
        <div class="card shadow-sm mb-4 gallery-section-card"><div class="card-header"><h4>Gallery Section</h4></div><div class="card-body"><div class="row g-3"><div class="col-md-4"><label>Section title</label><input name="gallery_title" class="form-control" value="{{ $promotion->gallery_title }}"></div><div class="col-md-4"><label>Background image</label><input type="file" name="gallery_background_image" class="form-control section-background-input" data-preview="gallery-background-preview" accept="image/*"><small class="text-muted">Crop ratio 110:66, final resize 1100×660, maximum 700 KB.</small><div id="gallery-background-preview"></div></div></div><div id="gallery-cards" class="row mt-3">@foreach(($promotion->gallery_items ?: []) as $index=>$item)<div class="col-md-6 gallery-card mb-3"><div class="border p-3"><label>Image</label><input type="file" name="gallery_files[{{ $index }}]" class="form-control gallery-image-input" accept="image/*"><small class="text-muted d-block mt-1">Crop ratio 850:450, final resize 850×450.</small><div class="gallery-image-preview">@if(!empty($item['image']))<img src="{{ asset($item['image']) }}" class="img-thumbnail mt-2" style="height:90px;width:170px;object-fit:cover"><input type="hidden" name="gallery_existing_images[{{ $index }}]" value="{{ $item['image'] }}">@endif</div><label class="mt-2">Title</label><input name="gallery_titles[{{ $index }}]" class="form-control" value="{{ $item['title'] ?? '' }}"><button type="button" class="btn btn-danger mt-2 remove-gallery">Remove</button></div></div>@endforeach</div><button type="button" id="add-gallery" class="btn btn-outline-primary">+ Add gallery image</button></div></div>
        <div class="card shadow-sm mb-4 location-section-card"><div class="card-header"><h4>Location Section</h4></div><div class="card-body row g-3"><div class="col-md-4"><label>Location title</label><input name="location_title" class="form-control" value="{{ $promotion->location_title }}"></div><div class="col-md-4"><label>Background image</label><input type="file" name="location_background_image" class="form-control section-background-input" data-preview="location-background-preview" accept="image/*"><small class="text-muted">Crop ratio 110:66, final resize 1100×660, maximum 700 KB.</small><div id="location-background-preview"></div></div><div class="col-md-4"><label>Google map URL</label><input name="map_url" class="form-control" value="{{ $promotion->map_url }}"></div><div class="col-md-8"><label>Location description</label><textarea name="location_description" rows="4" class="form-control">{{ $promotion->location_description }}</textarea></div><div class="col-md-4"><label>Advantages (one per line)</label><textarea name="location_advantages" rows="4" class="form-control">{{ implode("\n", $promotion->location_advantages ?? []) }}</textarea></div></div></div>
        <div class="card shadow-sm mb-4 disclaimer-card"><div class="card-header"><h4>Disclaimer Section</h4></div><div class="card-body"><div class="row g-3">
            <div class="col-md-4"><label class="form-label">Section label</label><input name="disclaimer_label" class="form-control" value="{{ old('disclaimer_label', $promotion->disclaimer_label ?: 'Disclaimer') }}"></div>
            <div class="col-md-8"><label class="form-label">Disclaimer content</label><textarea name="disclaimer_content" rows="4" class="form-control">{{ old('disclaimer_content', $promotion->disclaimer_content) }}</textarea></div>
            <div class="col-md-3"><label class="form-label">Privacy Policy label</label><input name="privacy_policy_label" class="form-control" value="{{ old('privacy_policy_label', $promotion->privacy_policy_label ?: 'Privacy Policy') }}"></div>
            <div class="col-md-3"><label class="form-label">Privacy Policy file</label><input type="file" name="privacy_policy_file" class="form-control" accept=".pdf,.doc,.docx,image/*">@if($promotion->privacy_policy_file)<small class="d-block mt-1 text-muted">{{ basename($promotion->privacy_policy_file) }}</small>@endif</div>
            <div class="col-md-3"><label class="form-label">Agent RERA label</label><input name="agent_rera_label" class="form-control" value="{{ old('agent_rera_label', $promotion->agent_rera_label ?: 'Agent RERA Details') }}"></div>
            <div class="col-md-6"><label class="form-label">Agent RERA content</label><input name="agent_rera_content" class="form-control" value="{{ old('agent_rera_content', $promotion->agent_rera_content ?: 'Mr. Amit Bidhuri, UPRERAAGT17591') }}"></div>
            <div class="col-md-3"><label class="form-label">Agent RERA file</label><input type="file" name="agent_rera_file" class="form-control" accept=".pdf,.doc,.docx,image/*">@if($promotion->agent_rera_file)<small class="d-block mt-1 text-muted">{{ basename($promotion->agent_rera_file) }}</small>@endif</div>
        </div></div></div>
        <div class="card shadow-sm mb-4"><div class="card-header"><h5>Tracking Scripts</h5></div><div class="card-body"><div class="row g-3">
            <div class="col-md-6"><label class="form-label">Conversion script</label><textarea name="conversion_script" rows="6" class="form-control">{{ old('conversion_script', $promotion->conversion_script) }}</textarea></div>
        </div><div class="d-flex gap-2 mt-4"><a href="{{ route('admin.promotional_properties.index') }}" class="btn btn-outline-danger">Cancel</a><button class="btn btn-primary">Save Promotional Property</button></div></div></div>
    </form>
</div>
<div class="modal fade" id="faviconCropModal" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">Crop favicon</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body text-center"><div class="favicon-crop-stage"><canvas id="favicon-crop-canvas" width="320" height="320"></canvas></div><small class="text-muted d-block mt-2">Drag the image and use zoom to position it inside the square.</small><input id="favicon-zoom" class="form-range mt-2" type="range" min="1" max="4" step="0.01" value="1"></div><div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="button" class="btn btn-primary" id="crop-favicon">Crop 64×64</button></div></div></div></div>
<div class="modal fade" id="logoCropModal" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">Crop logo</h5><button type="button" class="btn-close"></button></div><div class="modal-body text-center"><div class="logo-crop-stage"><canvas id="logo-crop-canvas" width="495" height="165"></canvas></div><small class="text-muted d-block mt-2">Drag the image and use zoom to position it in the 165×55 area.</small><input id="logo-zoom" class="form-range mt-2" type="range" min="1" max="4" step="0.01" value="1"></div><div class="modal-footer"><button type="button" class="btn btn-secondary logo-crop-cancel">Cancel</button><button type="button" class="btn btn-primary" id="crop-logo">Crop 165×55</button></div></div></div></div>
<div class="modal fade" id="sliderCropModal" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">Crop slider image</h5><button type="button" class="btn-close"></button></div><div class="modal-body text-center"><div class="slider-crop-stage"><canvas id="slider-crop-canvas" width="550" height="275"></canvas></div><small class="text-muted d-block mt-2">Render ratio 110×55. Drag and zoom the image.</small><input id="slider-zoom" class="form-range mt-2" type="range" min="1" max="4" step="0.01" value="1"></div><div class="modal-footer"><button type="button" class="btn btn-secondary slider-crop-cancel">Cancel</button><button type="button" class="btn btn-primary" id="crop-slider">Crop and continue</button></div></div></div></div>
<div class="modal fade" id="highlightCropModal" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">Crop highlights image</h5><button type="button" class="btn-close"></button></div><div class="modal-body text-center"><div class="highlight-crop-stage"><canvas id="highlight-crop-canvas" width="510" height="375"></canvas></div><small class="text-muted d-block mt-2">Render ratio 170×125. Drag and zoom the image.</small><input id="highlight-zoom" class="form-range mt-2" type="range" min="1" max="4" step="0.01" value="1"></div><div class="modal-footer"><button type="button" class="btn btn-secondary highlight-crop-cancel">Cancel</button><button type="button" class="btn btn-primary" id="crop-highlight">Crop 170×125</button></div></div></div></div>
<div class="modal fade" id="amenityCropModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">Crop amenity image</h5><button type="button" class="btn-close amenity-crop-cancel"></button></div><div class="modal-body text-center"><canvas id="amenity-crop-canvas" width="360" height="240" class="amenity-crop-canvas"></canvas><small class="text-muted d-block">Render 360×240, drag and zoom.</small><input id="amenity-zoom" class="form-range mt-2" type="range" min="1" max="4" step=".01" value="1"></div><div class="modal-footer"><button type="button" class="btn btn-secondary amenity-crop-cancel">Cancel</button><button type="button" class="btn btn-primary" id="crop-amenity">Crop image</button></div></div></div></div>
<div class="modal fade" id="amenitiesBackgroundCropModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">Crop section background image</h5><button type="button" class="btn-close amenities-background-crop-cancel"></button></div><div class="modal-body text-center"><canvas id="amenities-background-crop-canvas" width="550" height="330" class="amenities-background-crop-canvas"></canvas><small class="text-muted d-block">Crop preview 110×66, final resize 1100×660, maximum 700 KB. Drag and zoom.</small><input id="amenities-background-zoom" class="form-range mt-2" type="range" min="1" max="4" step=".01" value="1"></div><div class="modal-footer"><button type="button" class="btn btn-secondary amenities-background-crop-cancel">Cancel</button><button type="button" class="btn btn-primary" id="crop-amenities-background">Crop image</button></div></div></div></div>
<div class="modal fade" id="sectionBackgroundCropModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered modal-lg"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">Crop section background image</h5><button type="button" class="btn-close section-background-crop-cancel"></button></div><div class="modal-body text-center"><canvas id="section-background-crop-canvas" width="550" height="330" class="amenities-background-crop-canvas"></canvas><small class="text-muted d-block">Crop preview 110×66, final resize 1100×660, maximum 700 KB. Drag and zoom.</small><input id="section-background-zoom" class="form-range mt-2" type="range" min="1" max="4" step=".01" value="1"></div><div class="modal-footer"><button type="button" class="btn btn-secondary section-background-crop-cancel">Cancel</button><button type="button" class="btn btn-primary" id="crop-section-background">Crop image</button></div></div></div></div>
<div class="modal fade" id="galleryCropModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered modal-lg"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">Crop gallery image</h5><button type="button" class="btn-close gallery-crop-cancel"></button></div><div class="modal-body text-center"><canvas id="gallery-crop-canvas" width="680" height="360" class="amenities-background-crop-canvas"></canvas><small class="text-muted d-block">Crop preview 850×450. Drag and zoom.</small><input id="gallery-zoom" class="form-range mt-2" type="range" min="1" max="4" step=".01" value="1"></div><div class="modal-footer"><button type="button" class="btn btn-secondary gallery-crop-cancel">Cancel</button><button type="button" class="btn btn-primary" id="crop-gallery-image">Crop image</button></div></div></div></div>
<div class="modal fade" id="amenitiesAltCropModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered modal-xl"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">Crop background image</h5><button type="button" class="btn-close amenities-alt-cancel"></button></div><div class="modal-body text-center"><canvas id="amenities-alt-canvas" width="1100" height="330" class="amenities-alt-crop-canvas"></canvas><small class="text-muted d-block">Crop preview 110×33, final resize 1100×330, maximum 700 KB.</small><input id="amenities-alt-zoom" class="form-range mt-2" type="range" min="1" max="4" step=".01" value="1"></div><div class="modal-footer"><button type="button" class="btn btn-secondary amenities-alt-cancel">Cancel</button><button type="button" class="btn btn-primary" id="crop-amenities-alt">Crop image</button></div></div></div></div>
<style>
.promotional-editor{display:flex;flex-direction:column}.promotional-editor>.card{order:20}.promotional-editor>.header-card{order:1}.promotional-editor>.hero-card{order:2}.promotional-editor>.highlights-card{order:3}.promotional-editor>.overview-card{order:4}.promotional-editor>.amenities-card{order:5}.promotional-editor>.price-card-section{order:6}.promotional-editor>.floorplan-card{order:7}.promotional-editor>.gallery-section-card{order:8}.promotional-editor>.location-section-card{order:9}.promotional-editor>.content-card{order:10}
.required-star{color:#dc3545;margin-left:3px}.field-error{color:#dc3545;display:block;font-size:.8125rem;margin-top:.25rem}.is-invalid{border-color:#dc3545!important}
.favicon-crop-stage{width:320px;height:320px;margin:auto;overflow:hidden;background:#f1f3f5;cursor:move}.favicon-crop-stage canvas{display:block;width:320px;height:320px}.favicon-crop-open{display:block!important;background:rgba(0,0,0,.5)}.favicon-crop-modal{display:none;position:fixed;inset:0;z-index:3000;background:rgba(0,0,0,.5);padding:1rem}.favicon-crop-dialog{background:#fff;border-radius:.5rem;max-width:520px;margin:12vh auto;padding:1.5rem;box-shadow:0 1rem 3rem rgba(0,0,0,.3)}#amenity-icon-grid>div{flex:0 0 25%;max-width:25%}.amenity-icon-option{min-height:82px}
.logo-crop-stage{width:495px;height:165px;max-width:100%;margin:auto;overflow:hidden;background:#f1f3f5;cursor:move}.logo-crop-stage canvas{display:block;width:100%;height:100%}
.slider-crop-stage{width:550px;height:275px;max-width:100%;margin:auto;overflow:hidden;background:#f1f3f5;cursor:move}.slider-crop-stage canvas{display:block;width:100%;height:100%}
.highlight-crop-stage{width:510px;height:375px;max-width:100%;margin:auto;overflow:hidden;background:#f1f3f5;cursor:move}.highlight-crop-stage canvas{display:block;width:100%;height:100%}.amenity-crop-canvas{width:360px;height:240px;max-width:100%;background:#f1f3f5;cursor:move}.amenities-background-crop-canvas{width:550px;height:330px;max-width:100%;background:#f1f3f5;cursor:move;image-rendering:auto}
.amenities-config{background:#fbfcfe}.amenities-config>.row{align-items:start}.amenities-config #amenities-background-alt-wrap{margin:0;padding:0;border:0}.amenities-config #amenities-background-alt-wrap>.col-md-6{flex:0 0 100%;max-width:100%;padding:0}.amenities-config #amenities-background-alt-wrap small{display:block;line-height:1.35}.amenities-config #amenity-cards{clear:both}.amenity-card{border:1px solid #d9dee5!important;background:#fff}.amenity-card .row{align-items:start}.amenity-card .amenity-image-field,.amenity-card .col-md-4{min-height:94px}.amenity-card .row>.col-md-4:last-child{display:block!important;align-self:flex-start!important}.amenity-card .remove-amenity{margin-top:23px;white-space:nowrap}
.amenities-alt-crop-canvas{display:block;width:100%;height:auto;max-height:55vh;object-fit:contain;margin:auto;background:#f1f3f5;cursor:move;image-rendering:auto}
#amenity-icon-grid>div{flex:0 0 16.666667%;max-width:16.666667%}
</style>
<script>
const requiredPromotionFields = {!! json_encode(['country_id', 'city', 'hotline', 'brand_name', 'hero_title', 'hero_subtitle', 'hero_location', 'hero_heading', 'hero_description', 'hero_price', 'overview_title', 'overview_description']) !!};
const promotionErrors = {!! json_encode($errors->toArray()) !!};
requiredPromotionFields.forEach(fieldName => {
    const field = document.querySelector(`[name="${fieldName}"]`);
    if (!field) return;
    field.required = true;
    const label = field.closest('[class*="col-"]')?.querySelector('label');
    if (label && !label.querySelector('.required-star')) label.insertAdjacentHTML('beforeend', '<span class="required-star">*</span>');
});
Object.entries(promotionErrors).forEach(([fieldName, messages]) => {
    const field = document.querySelector(`[name="${fieldName}"], [name="${fieldName}[]"]`);
    if (!field) return;
    field.classList.add('is-invalid');
    field.insertAdjacentHTML('afterend', `<small class="field-error">${messages[0]}</small>`);
});
const promotionCountry = document.getElementById('promotion-country');
const amenitiesTypeRadios = document.querySelectorAll('input[name="amenities_type"]');
const amenitiesConfig = document.querySelector('.amenities-config');
const amenityIconLibrary = document.getElementById('amenity-icon-library');
const amenitiesBackgroundControls = amenitiesConfig.querySelector('.row.g-3.mb-3');
const publicBase = @json(url('public'));
const existingAmenityItems = @json($promotion->amenity_items ?: []);
const savedAmenitiesType = @json($promotion->amenities_type ?: 'image');
const amenityItemsDirty = document.getElementById('amenity-items-dirty');
const markAmenitiesDirty = () => { if (amenityItemsDirty) amenityItemsDirty.value = '1'; };
let selectedAmenityIcons = [];
const amenityIconFile = document.getElementById('amenity-icon-file');
const addAmenityIcon = document.createElement('button');
addAmenityIcon.type = 'button';
addAmenityIcon.className = 'btn btn-outline-primary';
addAmenityIcon.textContent = '+ Add icon';
addAmenityIcon.addEventListener('click', () => iconUploadModal.classList.add('favicon-crop-open', 'show'));
amenityIconFile.classList.add('d-none');
amenityIconFile.parentElement.appendChild(addAmenityIcon);
const amenityIconName = document.createElement('input');
amenityIconName.type = 'text';
amenityIconName.name = 'amenity_icon_name';
amenityIconName.className = 'form-control';
amenityIconName.placeholder = 'Icon title';
amenityIconFile.parentElement.insertBefore(amenityIconName, addAmenityIcon);
amenityIconName.classList.add('d-none');
const iconUploadModal = document.createElement('div');
iconUploadModal.className = 'favicon-crop-modal';
iconUploadModal.innerHTML = '<div class="favicon-crop-dialog"><div class="d-flex justify-content-between align-items-center mb-3"><h5 class="mb-0">Add amenity icon</h5><button type="button" class="btn-close" aria-label="Close"></button></div><label class="form-label">Icon title</label><input type="text" class="form-control mb-3" id="new-amenity-icon-name" placeholder="Enter icon title"><label class="form-label">SVG icon</label><input type="file" class="form-control mb-3" id="new-amenity-icon-file" accept=".svg,image/svg+xml"><div class="text-end"><button type="button" class="btn btn-secondary me-2 icon-upload-cancel">Cancel</button><button type="button" class="btn btn-primary" id="save-amenity-icon">Upload icon</button></div></div>';
document.body.appendChild(iconUploadModal);
const closeIconUploadModal = () => iconUploadModal.classList.remove('favicon-crop-open', 'show');
iconUploadModal.querySelector('.btn-close').addEventListener('click', closeIconUploadModal);
iconUploadModal.querySelector('.icon-upload-cancel').addEventListener('click', closeIconUploadModal);
 const showAmenityToast = message => { const toast = document.createElement('div'); toast.textContent = message; toast.style.cssText = 'position:fixed;right:24px;top:24px;z-index:4000;background:#198754;color:#fff;padding:12px 18px;border-radius:6px;box-shadow:0 4px 12px rgba(0,0,0,.2)'; document.body.appendChild(toast); setTimeout(() => toast.remove(), 2500); };
 iconUploadModal.querySelector('#save-amenity-icon').addEventListener('click', async () => { const file = iconUploadModal.querySelector('#new-amenity-icon-file').files[0]; const title = iconUploadModal.querySelector('#new-amenity-icon-name').value.trim(); if (!file || !title) return; const formData = new FormData(); formData.append('icon', file); formData.append('name', title); const response = await fetch('{{ route('admin.promotional_properties.amenity_icons.store') }}', { method: 'POST', headers: { 'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value, Accept: 'application/json' }, body: formData }); if (!response.ok) { showAmenityToast('Icon save failed. Please try again.'); return; } const icon = await response.json(); const option = document.createElement('div'); option.className = 'col-6 col-md-2'; option.innerHTML = `<button type="button" class="amenity-icon-option btn btn-light border w-100" data-icon-path="${icon.path}"><img src="${publicBase}/${icon.path}" alt="${icon.name}" style="height:42px;width:42px;object-fit:contain"><small class="d-block text-truncate">${icon.name}</small></button>`; document.getElementById('amenity-icon-grid').prepend(option); closeIconUploadModal(); showAmenityToast('Icon saved successfully.'); });
function toggleAmenitiesType() {
 const iconMode = document.querySelector('input[name="amenities_type"]:checked')?.value === 'icon';
 // A mode switch must remove incompatible cards from the submitted form.
 document.querySelectorAll('#amenity-cards .amenity-card').forEach(card => {
  const hasIcon = Boolean(card.dataset.iconPath || card.querySelector('input[name^="amenity_icons["]')?.value);
  const hasImage = Boolean(card.querySelector('.amenity-image-field img, input[name^="amenity_existing_images["]'));
  if ((iconMode && !hasIcon) || (!iconMode && hasIcon && !hasImage)) card.remove();
 });
 [...amenitiesBackgroundControls.children].slice(1).forEach(column => column.style.display = iconMode ? 'none' : '');
 amenityIconLibrary.style.display = iconMode ? '' : 'none';
 document.getElementById('add-amenity-wrap').style.display = iconMode ? 'none' : '';
 document.getElementById('amenity-cards').querySelectorAll('.amenity-image-field').forEach(field => field.style.display = iconMode ? 'none' : '');
 document.querySelectorAll('#amenity-cards .amenity-card').forEach((card, index) => {
  let iconPreview = card.querySelector('.amenity-icon-preview');
  const iconPath = card.dataset.iconPath || existingAmenityItems[index]?.icon;
  card.style.display = iconMode && !iconPath ? 'none' : '';
  if (iconMode && iconPath) {
   if (!iconPreview) { iconPreview = document.createElement('div'); iconPreview.className = 'col-md-4 amenity-icon-preview'; card.querySelector('.row').prepend(iconPreview); }
   iconPreview.innerHTML = `<img src="${publicBase}/${iconPath.replace(/^public\//, '')}" alt="Amenity icon" style="height:80px;width:120px;object-fit:contain">`;
   iconPreview.style.display = '';
  } else if (iconPreview) iconPreview.style.display = 'none';
  if (!iconMode && !card.querySelector('.amenity-image-field')) {
   const imageField = document.createElement('div');
   imageField.className = 'col-md-4 amenity-image-field';
   imageField.innerHTML = `<label>Image (360×240, max 500 KB)</label><input type="file" name="amenity_images[${index}]" class="form-control amenity-image-input" accept="image/*">`;
   card.querySelector('.row').prepend(imageField);
  }
 });
 if (typeof toggleAmenitiesBackground === 'function') toggleAmenitiesBackground();
}
amenitiesTypeRadios.forEach(radio => radio.addEventListener('change', () => { markAmenitiesDirty(); toggleAmenitiesType(); }));
document.getElementById('amenity-icon-grid').addEventListener('click', event => { const option = event.target.closest('.amenity-icon-option'); if (!option) return; markAmenitiesDirty(); const path = option.dataset.iconPath; const name = option.dataset.iconName || option.querySelector('small')?.textContent.trim() || ''; option.classList.toggle('border-primary'); option.classList.toggle('bg-primary-subtle'); selectedAmenityIcons = selectedAmenityIcons.some(item => item.path === path) ? selectedAmenityIcons.filter(item => item.path !== path) : [...selectedAmenityIcons, {path, name}]; document.getElementById('use-amenity-icon').disabled = selectedAmenityIcons.length === 0; });
document.getElementById('use-amenity-icon').addEventListener('click', () => { markAmenitiesDirty(); selectedAmenityIcons.forEach(({path: iconPath, name: iconName}) => { const index = amenityIndex++; const safeName = iconName.replace(/["&<>]/g, ''); document.getElementById('amenity-cards').insertAdjacentHTML('beforeend', `<div class="card p-3 mb-3 amenity-card" data-icon-path="${iconPath}"><div class="row g-2"><div class="col-md-4 amenity-icon-preview"><img src="${publicBase}/${iconPath.replace(/^public\//, '')}" alt="${safeName}" style="height:80px;width:120px;object-fit:contain"><input type="hidden" name="amenity_types[${index}]" value="icon"><input type="hidden" name="amenity_icons[${index}]" value="${iconPath}"></div><div class="col-md-4"><label>Title</label><input name="amenity_titles[${index}]" class="form-control" value="${safeName}"></div><div class="col-md-4"><button type="button" class="btn btn-danger remove-amenity">Remove</button></div></div></div>`); }); selectedAmenityIcons = []; document.querySelectorAll('.amenity-icon-option').forEach(item => item.classList.remove('border-primary', 'bg-primary-subtle')); document.getElementById('use-amenity-icon').disabled = true; });
document.getElementById('add-fact').addEventListener('click',function(){document.getElementById('hero-facts').insertAdjacentHTML('beforeend','<div class="input-group mb-2"><input name="hero_facts[]" class="form-control"><button type="button" class="btn btn-outline-danger remove-fact">×</button></div>')});
document.addEventListener('click',function(e){if(e.target.classList.contains('remove-fact'))e.target.closest('.input-group').remove()});
// Existing cards keep their original indexes; new cards use the next free index.
let amenityIndex = Math.max(0, ...[...document.querySelectorAll('#amenity-cards [name^="amenity_titles["], #amenity-cards [name^="amenity_icons["], #amenity-cards [name^="amenity_types["]')].map(input => Number(input.name.match(/\[(\d+)\]/)?.[1] || 0) + 1));
document.getElementById('add-amenity').addEventListener('click', function(){ markAmenitiesDirty();
 document.getElementById('amenity-cards').insertAdjacentHTML('beforeend', `<div class="card p-3 mb-3 amenity-card"><div class="row g-2"><div class="col-md-4 amenity-image-field"><label>Image (360×240, max 500 KB)</label><input type="hidden" name="amenity_types[${amenityIndex}]" value="image"><input type="file" name="amenity_images[${amenityIndex}]" class="form-control amenity-image-input" accept="image/*"></div><div class="col-md-4"><label>Title</label><input name="amenity_titles[${amenityIndex}]" class="form-control"></div><div class="col-md-4 d-flex align-items-end"><button type="button" class="btn btn-danger remove-amenity">Remove</button></div></div></div>`); amenityIndex++;
});
document.addEventListener('click',function(e){if(e.target.classList.contains('remove-amenity')){markAmenitiesDirty(); const card=e.target.closest('.amenity-card'); const icon=card?.querySelector('input[name^="amenity_icons["]')?.value; if(icon){ const input=document.createElement('input'); input.type='hidden'; input.name='removed_amenity_icons[]'; input.value=icon; document.getElementById('removed-amenity-icons').appendChild(input); } card.remove()}});
document.addEventListener('change', event => { const target = event.target; if (target instanceof Element && target.matches('input[name^="amenity_images"], input[name^="amenity_existing_images"], #amenity-icon-file')) markAmenitiesDirty(); });
document.addEventListener('input', event => { const target = event.target; if (target instanceof Element && target.matches('input[name^="amenity_titles"]')) markAmenitiesDirty(); });
let priceIndex = document.querySelectorAll('.price-card').length;
document.getElementById('add-price').addEventListener('click',function(){document.getElementById('price-cards').insertAdjacentHTML('beforeend', `<div class="card p-3 mb-3 price-card"><div class="row g-2"><div class="col-md-3"><input name="price_names[${priceIndex}]" class="form-control" placeholder="Plot name"></div><div class="col-md-3"><input name="price_sizes[${priceIndex}]" class="form-control" placeholder="Size"></div><div class="col-md-3"><input name="price_values[${priceIndex}]" class="form-control" placeholder="Price"></div><div class="col-md-2"><input name="price_buttons[${priceIndex}]" class="form-control" value="Price Breakup"></div><div class="col-md-1"><button type="button" class="btn btn-danger remove-price">×</button></div></div></div>`);priceIndex++});
document.addEventListener('click',function(e){if(e.target.classList.contains('remove-price'))e.target.closest('.price-card').remove()});
let galleryIndex = document.querySelectorAll('.gallery-card').length;
document.getElementById('add-gallery').addEventListener('click',function(){document.getElementById('gallery-cards').insertAdjacentHTML('beforeend', `<div class="col-md-6 gallery-card mb-3"><div class="border p-3"><label>Image</label><input type="file" name="gallery_files[${galleryIndex}]" class="form-control gallery-image-input" accept="image/*"><small class="text-muted d-block mt-1">Crop ratio 850:450, final resize 850×450.</small><div class="gallery-image-preview"></div><label class="mt-2">Title</label><input name="gallery_titles[${galleryIndex}]" class="form-control"><button type="button" class="btn btn-danger mt-2 remove-gallery">Remove</button></div></div>`);galleryIndex++});
document.addEventListener('click',function(e){if(e.target.classList.contains('remove-gallery'))e.target.closest('.gallery-card').remove()});
document.querySelectorAll('.floorplan-new-file').forEach(input=>input.addEventListener('change',function(){const preview=this.parentElement.querySelector('.floorplan-file-preview');preview.innerHTML='';const file=this.files[0];if(!file)return;if(file.type.startsWith('image/'))preview.innerHTML=`<img src="${URL.createObjectURL(file)}" class="img-thumbnail" style="height:75px;width:100%;object-fit:cover">`;else preview.innerHTML=`<span class="text-muted d-block">${file.name}</span>`;}));
const floorplanBackgroundInput=document.getElementById('floorplan-background-input');
if(floorplanBackgroundInput)floorplanBackgroundInput.addEventListener('change',function(){const file=this.files[0];if(file)document.getElementById('floorplan-background-preview').innerHTML=`<img src="${URL.createObjectURL(file)}" class="img-thumbnail" style="height:75px;width:100%;object-fit:cover">`;});

const logoInput = document.getElementById('logo-image-input');
const logoCanvas = document.getElementById('logo-crop-canvas');
const logoContext = logoCanvas.getContext('2d');
const logoZoom = document.getElementById('logo-zoom');
const logoModalElement = document.getElementById('logoCropModal');
const logoModal = { show() { logoModalElement.classList.add('favicon-crop-open', 'show'); }, hide() { logoModalElement.classList.remove('favicon-crop-open', 'show'); } };
let logoImage; let logoScale = 1; let logoOffsetX = 0; let logoOffsetY = 0; let logoDragging = false; let logoStartX = 0; let logoStartY = 0; let logoCropped = false;
function drawLogoCrop() {
    logoContext.clearRect(0, 0, 495, 165); if (!logoImage) return;
    const scale = Math.max(495 / logoImage.width, 165 / logoImage.height) * logoScale;
    const width = logoImage.width * scale; const height = logoImage.height * scale;
    logoContext.drawImage(logoImage, (495 - width) / 2 + logoOffsetX, (165 - height) / 2 + logoOffsetY, width, height);
}
logoInput.addEventListener('change', function () {
    const file = this.files[0]; if (!file) return; logoCropped = false; logoImage = new Image(); logoModal.show();
    logoImage.onload = function () { logoScale = 1; logoOffsetX = 0; logoOffsetY = 0; logoZoom.value = 1; drawLogoCrop(); };
    logoImage.src = URL.createObjectURL(file);
});
logoZoom.addEventListener('input', function () { logoScale = Number(this.value); drawLogoCrop(); });
logoCanvas.addEventListener('pointerdown', function (event) { logoDragging = true; logoStartX = event.clientX - logoOffsetX; logoStartY = event.clientY - logoOffsetY; logoCanvas.setPointerCapture(event.pointerId); });
logoCanvas.addEventListener('pointermove', function (event) { if (!logoDragging) return; logoOffsetX = event.clientX - logoStartX; logoOffsetY = event.clientY - logoStartY; drawLogoCrop(); });
logoCanvas.addEventListener('pointerup', function () { logoDragging = false; });
logoModalElement.querySelectorAll('.btn-close, .logo-crop-cancel').forEach(button => button.addEventListener('click', () => logoModal.hide()));
document.getElementById('crop-logo').addEventListener('click', function () {
    logoCanvas.toBlob(function (blob) {
        if (!blob) return;
        const file = new File([blob], 'logo.png', { type: 'image/png' }); const files = new DataTransfer(); files.items.add(file); logoInput.files = files.files; logoCropped = true;
        document.getElementById('logo-preview').innerHTML = '<img src="'+URL.createObjectURL(blob)+'" class="img-thumbnail mt-2" style="height:55px;width:165px;object-fit:contain">'; logoModal.hide();
    }, 'image/png', 1);
});

const highlightInput = document.getElementById('highlight-image-input');
const highlightCanvas = document.getElementById('highlight-crop-canvas'); const highlightContext = highlightCanvas.getContext('2d');
const highlightZoom = document.getElementById('highlight-zoom'); const highlightModalElement = document.getElementById('highlightCropModal');
const highlightModal = { show() { highlightModalElement.classList.add('favicon-crop-open', 'show'); }, hide() { highlightModalElement.classList.remove('favicon-crop-open', 'show'); } };
let highlightImage; let highlightScale = 1; let highlightOffsetX = 0; let highlightOffsetY = 0; let highlightDragging = false; let highlightStartX = 0; let highlightStartY = 0; let highlightCropped = false;
function drawHighlightCrop() { highlightContext.clearRect(0, 0, 510, 375); if (!highlightImage) return; const scale = Math.max(510 / highlightImage.width, 375 / highlightImage.height) * highlightScale; const width = highlightImage.width * scale; const height = highlightImage.height * scale; highlightContext.drawImage(highlightImage, (510 - width) / 2 + highlightOffsetX, (375 - height) / 2 + highlightOffsetY, width, height); }
highlightInput.addEventListener('change', function () { const file = this.files[0]; if (!file) return; highlightCropped = false; highlightImage = new Image(); highlightModal.show(); highlightImage.onload = function () { highlightScale = 1; highlightOffsetX = 0; highlightOffsetY = 0; highlightZoom.value = 1; drawHighlightCrop(); }; highlightImage.src = URL.createObjectURL(file); });
highlightZoom.addEventListener('input', function () { highlightScale = Number(this.value); drawHighlightCrop(); });
highlightCanvas.addEventListener('pointerdown', function (event) { highlightDragging = true; highlightStartX = event.clientX - highlightOffsetX; highlightStartY = event.clientY - highlightOffsetY; highlightCanvas.setPointerCapture(event.pointerId); });
highlightCanvas.addEventListener('pointermove', function (event) { if (!highlightDragging) return; highlightOffsetX = event.clientX - highlightStartX; highlightOffsetY = event.clientY - highlightStartY; drawHighlightCrop(); });
highlightCanvas.addEventListener('pointerup', function () { highlightDragging = false; });
highlightModalElement.querySelectorAll('.btn-close, .highlight-crop-cancel').forEach(button => button.addEventListener('click', () => highlightModal.hide()));
document.getElementById('crop-highlight').addEventListener('click', function () { highlightCanvas.toBlob(function (blob) { if (!blob) return; const file = new File([blob], 'highlight.jpg', { type: 'image/jpeg' }); const files = new DataTransfer(); files.items.add(file); highlightInput.files = files.files; highlightCropped = true; document.getElementById('highlight-preview').innerHTML = '<img src="'+URL.createObjectURL(blob)+'" class="img-thumbnail mt-2" style="height:125px;width:170px;object-fit:cover">'; highlightModal.hide(); }, 'image/jpeg', 0.9); });

const faviconInput = document.getElementById('favicon-input');
const faviconCanvas = document.getElementById('favicon-crop-canvas');
const faviconContext = faviconCanvas.getContext('2d');
const faviconZoom = document.getElementById('favicon-zoom');
const faviconModalElement = document.getElementById('faviconCropModal');
const faviconModal = {
    show() { faviconModalElement.classList.add('favicon-crop-open', 'show'); faviconModalElement.setAttribute('aria-hidden', 'false'); },
    hide() { faviconModalElement.classList.remove('favicon-crop-open', 'show'); faviconModalElement.setAttribute('aria-hidden', 'true'); }
};
let faviconImage;
let faviconCropped = false;
let faviconScale = 1;
let faviconOffsetX = 0;
let faviconOffsetY = 0;
let faviconDragging = false;
let faviconStartX = 0;
let faviconStartY = 0;

function drawFaviconCrop() {
    faviconContext.clearRect(0, 0, 320, 320);
    if (!faviconImage) return;
    const scale = Math.max(320 / faviconImage.width, 320 / faviconImage.height) * faviconScale;
    const width = faviconImage.width * scale;
    const height = faviconImage.height * scale;
    faviconContext.drawImage(faviconImage, (320 - width) / 2 + faviconOffsetX, (320 - height) / 2 + faviconOffsetY, width, height);
}

faviconInput.addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;
    faviconCropped = false;
    faviconImage = new Image();
    faviconModal.show();
    faviconImage.onload = function () {
        faviconScale = 1; faviconOffsetX = 0; faviconOffsetY = 0; faviconZoom.value = 1;
        drawFaviconCrop();
    };
    faviconImage.src = URL.createObjectURL(file);
});
faviconZoom.addEventListener('input', function () { faviconScale = Number(this.value); drawFaviconCrop(); });
faviconModalElement.querySelectorAll('[data-bs-dismiss="modal"], .btn-close').forEach(button => button.addEventListener('click', () => faviconModal.hide()));
faviconCanvas.addEventListener('pointerdown', function (event) { faviconDragging = true; faviconStartX = event.clientX - faviconOffsetX; faviconStartY = event.clientY - faviconOffsetY; faviconCanvas.setPointerCapture(event.pointerId); });
faviconCanvas.addEventListener('pointermove', function (event) { if (!faviconDragging) return; faviconOffsetX = event.clientX - faviconStartX; faviconOffsetY = event.clientY - faviconStartY; drawFaviconCrop(); });
faviconCanvas.addEventListener('pointerup', function () { faviconDragging = false; });
document.getElementById('crop-favicon').addEventListener('click', function () {
    faviconCanvas.toBlob(function (blob) {
        if (!blob) return;
        const croppedFile = new File([blob], 'favicon.png', { type: 'image/png' });
        const files = new DataTransfer(); files.items.add(croppedFile); faviconInput.files = files.files;
        faviconCropped = true;
        document.getElementById('favicon-preview').innerHTML = '<img src="'+URL.createObjectURL(blob)+'" class="img-thumbnail mt-2" style="height:70px;width:70px;object-fit:contain">';
        faviconModal.hide();
    }, 'image/png', 1);
});
document.querySelector('.promotional-editor').addEventListener('submit', function (event) {
    if (faviconInput.files.length && !faviconCropped) {
        event.preventDefault();
        faviconModal.show();
    } else if (logoInput.files.length && !logoCropped) {
        event.preventDefault();
        logoModal.show();
    } else if (sliderQueue.length) {
        event.preventDefault();
        sliderModal.show();
    } else if (highlightInput.files.length && !highlightCropped) {
        event.preventDefault();
        highlightModal.show();
    }
});

const sliderInput = document.getElementById('slider-images-input');
const sliderPreview = document.getElementById('slider-preview');
let selectedSliderFiles = new DataTransfer();
const sliderCanvas = document.getElementById('slider-crop-canvas');
const sliderContext = sliderCanvas.getContext('2d');
const sliderZoom = document.getElementById('slider-zoom');
const sliderModalElement = document.getElementById('sliderCropModal');
const sliderModal = { show() { sliderModalElement.classList.add('favicon-crop-open', 'show'); }, hide() { sliderModalElement.classList.remove('favicon-crop-open', 'show'); } };
let sliderQueue = []; let sliderImage; let sliderScale = 1; let sliderOffsetX = 0; let sliderOffsetY = 0; let sliderDragging = false; let sliderStartX = 0; let sliderStartY = 0;
function drawSliderCrop() { sliderContext.clearRect(0, 0, 550, 275); if (!sliderImage) return; const scale = Math.max(550 / sliderImage.width, 275 / sliderImage.height) * sliderScale; const width = sliderImage.width * scale; const height = sliderImage.height * scale; sliderContext.drawImage(sliderImage, (550 - width) / 2 + sliderOffsetX, (275 - height) / 2 + sliderOffsetY, width, height); }
function openNextSliderCrop() { const file = sliderQueue[0]; if (!file) { sliderModal.hide(); renderSliderPreviews(); return; } sliderImage = new Image(); sliderModal.show(); sliderImage.onload = function () { sliderScale = 1; sliderOffsetX = 0; sliderOffsetY = 0; sliderZoom.value = 1; drawSliderCrop(); }; sliderImage.src = URL.createObjectURL(file); }
sliderInput.addEventListener('change', function () { sliderQueue = Array.from(this.files); selectedSliderFiles = new DataTransfer(); openNextSliderCrop(); });
sliderZoom.addEventListener('input', function () { sliderScale = Number(this.value); drawSliderCrop(); });
sliderCanvas.addEventListener('pointerdown', function (event) { sliderDragging = true; sliderStartX = event.clientX - sliderOffsetX; sliderStartY = event.clientY - sliderOffsetY; sliderCanvas.setPointerCapture(event.pointerId); });
sliderCanvas.addEventListener('pointermove', function (event) { if (!sliderDragging) return; sliderOffsetX = event.clientX - sliderStartX; sliderOffsetY = event.clientY - sliderStartY; drawSliderCrop(); });
sliderCanvas.addEventListener('pointerup', function () { sliderDragging = false; });
sliderModalElement.querySelectorAll('.btn-close, .slider-crop-cancel').forEach(button => button.addEventListener('click', () => { sliderQueue = []; sliderModal.hide(); }));
document.getElementById('crop-slider').addEventListener('click', function () { sliderCanvas.toBlob(function (blob) { if (!blob) return; const file = new File([blob], 'slider.jpg', { type: 'image/jpeg' }); selectedSliderFiles.items.add(file); sliderInput.files = selectedSliderFiles.files; sliderQueue.shift(); openNextSliderCrop(); }, 'image/jpeg', 0.9); });
function renderSliderPreviews(){
    document.querySelectorAll('.new-slider').forEach(el => el.remove());
    Array.from(selectedSliderFiles.files).forEach((file, index) => {
        const wrapper = document.createElement('div'); wrapper.className = 'col-3 mb-2 new-slider';
        wrapper.innerHTML = `<img src="${URL.createObjectURL(file)}" class="img-thumbnail" style="height:70px;width:100%;object-fit:cover"><button type="button" class="btn btn-sm btn-danger w-100 remove-new-slider" data-index="${index}">Remove</button>`;
        sliderPreview.appendChild(wrapper);
    });
}
document.addEventListener('click', function(e){
    if(e.target.classList.contains('remove-new-slider')){
        const next = new DataTransfer();
        Array.from(selectedSliderFiles.files).forEach((file, index) => { if(index != e.target.dataset.index) next.items.add(file); });
        selectedSliderFiles = next; sliderInput.files = selectedSliderFiles.files; renderSliderPreviews();
    }
    if(e.target.classList.contains('remove-existing-slider')){
        const wrapper = e.target.closest('.existing-slider');
        const index = e.target.dataset.index;
        fetch('{{ $promotion->exists ? route('admin.promotional_properties.slider_images.destroy', [$promotion->id, '__INDEX__']) : '#' }}'.replace('__INDEX__', index), {
            method: 'DELETE', headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json'}
        }).then(response => { if (!response.ok) throw new Error('Unable to remove image'); return response.json(); }).then(data => {
            wrapper.remove();
            const message = document.createElement('div'); message.className = 'alert alert-success'; message.textContent = data.message;
            document.querySelector('.promotional-editor').before(message); setTimeout(() => message.remove(), 3000);
        }).catch(() => alert('Unable to remove slider image. Please try again.'));
    }
});
const developerBackgroundInput = document.getElementById('developer-background-input');
if (developerBackgroundInput) developerBackgroundInput.addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;
    document.getElementById('developer-background-preview').innerHTML = `<img src="${URL.createObjectURL(file)}" class="img-thumbnail" style="height:90px;width:100%;object-fit:cover">`;
});
function setupAmenityCrop(input, canvas, modal, zoom, outputWidth, outputHeight, done) {
    let image, scale = 1, offsetX = 0, offsetY = 0, dragging = false, startX = 0, startY = 0; const ctx = canvas.getContext('2d');
    const draw = () => { ctx.clearRect(0, 0, canvas.width, canvas.height); if (!image) return; const fit = Math.max(canvas.width / image.width, canvas.height / image.height) * scale; const w = image.width * fit, h = image.height * fit; ctx.drawImage(image, (canvas.width-w)/2+offsetX, (canvas.height-h)/2+offsetY, w, h); };
    input?.addEventListener('change', () => { const file = input.files[0]; if (!file) return; image = new Image(); image.onload = () => { scale = 1; offsetX = offsetY = 0; zoom.value = 1; draw(); modal.classList.add('favicon-crop-open','show'); }; image.src = URL.createObjectURL(file); });
    zoom.addEventListener('input', () => { scale = Number(zoom.value); draw(); });
    canvas.addEventListener('pointerdown', e => { dragging = true; startX = e.clientX-offsetX; startY = e.clientY-offsetY; canvas.setPointerCapture(e.pointerId); });
    canvas.addEventListener('pointermove', e => { if (!dragging) return; offsetX = e.clientX-startX; offsetY = e.clientY-startY; draw(); }); canvas.addEventListener('pointerup', () => dragging = false);
    modal.querySelectorAll('.amenity-crop-cancel,.amenities-background-crop-cancel').forEach(button => button.addEventListener('click', () => modal.classList.remove('favicon-crop-open','show')));
    return () => { const output = document.createElement('canvas'); output.width = outputWidth; output.height = outputHeight; output.getContext('2d').drawImage(canvas, 0, 0, outputWidth, outputHeight); output.toBlob(blob => { const transfer = new DataTransfer(); transfer.items.add(new File([blob], 'cropped.jpg', {type:'image/jpeg'})); input.files = transfer.files; done?.(input); modal.classList.remove('favicon-crop-open','show'); }, 'image/jpeg', .9); };
}
const amenityModal = document.getElementById('amenityCropModal'); const amenityCrop = setupAmenityCrop(null, document.getElementById('amenity-crop-canvas'), amenityModal, document.getElementById('amenity-zoom'), 360, 240);
let activeAmenityInput; document.addEventListener('change', e => { if (!e.target.classList.contains('amenity-image-input')) return; activeAmenityInput = e.target; const file = e.target.files[0]; if (!file) return; amenityCropImage = new Image(); amenityCropImage.onload = () => { amenityCropScale=1; amenityCropX=amenityCropY=0; document.getElementById('amenity-zoom').value=1; drawAmenityCrop(); amenityModal.classList.add('favicon-crop-open','show'); }; amenityCropImage.src = URL.createObjectURL(file); });
document.getElementById('crop-amenity').addEventListener('click', () => { if (!activeAmenityInput) return; const canvas = document.getElementById('amenity-crop-canvas'), out = document.createElement('canvas'); out.width=360; out.height=240; out.getContext('2d').drawImage(canvas,0,0,360,240); out.toBlob(blob => { const dt=new DataTransfer(); dt.items.add(new File([blob],'amenity.jpg',{type:'image/jpeg'})); activeAmenityInput.files=dt.files; const preview=activeAmenityInput.closest('.amenity-image-field').querySelector('img') || document.createElement('img'); preview.src=URL.createObjectURL(blob); preview.className='img-thumbnail mt-1'; preview.style='height:80px;width:120px;object-fit:cover'; activeAmenityInput.closest('.amenity-image-field').appendChild(preview); amenityModal.classList.remove('favicon-crop-open','show'); },'image/jpeg',.9); });
let amenityCropImage, amenityCropScale = 1, amenityCropX = 0, amenityCropY = 0, amenityCropDrag = false, amenityCropStartX = 0, amenityCropStartY = 0;
const amenityCropCanvas = document.getElementById('amenity-crop-canvas'), amenityCropContext = amenityCropCanvas.getContext('2d');
function drawAmenityCrop(){if(!amenityCropImage)return;const fit=Math.max(360/amenityCropImage.width,240/amenityCropImage.height)*amenityCropScale,w=amenityCropImage.width*fit,h=amenityCropImage.height*fit;amenityCropContext.clearRect(0,0,360,240);amenityCropContext.drawImage(amenityCropImage,(360-w)/2+amenityCropX,(240-h)/2+amenityCropY,w,h)}
document.getElementById('amenity-zoom').addEventListener('input',e=>{amenityCropScale=Number(e.target.value);drawAmenityCrop()}); amenityCropCanvas.addEventListener('pointerdown',e=>{amenityCropDrag=true;amenityCropStartX=e.clientX-amenityCropX;amenityCropStartY=e.clientY-amenityCropY;amenityCropCanvas.setPointerCapture(e.pointerId)}); amenityCropCanvas.addEventListener('pointermove',e=>{if(amenityCropDrag){amenityCropX=e.clientX-amenityCropStartX;amenityCropY=e.clientY-amenityCropStartY;drawAmenityCrop()}}); amenityCropCanvas.addEventListener('pointerup',()=>amenityCropDrag=false);
const backgroundInput = document.getElementById('amenities-background-input'), backgroundModal = document.getElementById('amenitiesBackgroundCropModal'), backgroundCanvas = document.getElementById('amenities-background-crop-canvas'), backgroundContext = backgroundCanvas.getContext('2d'); let backgroundImage, backgroundScale=1, backgroundX=0, backgroundY=0, backgroundDrag=false, backgroundStartX=0, backgroundStartY=0;
function drawBackgroundCrop(){if(!backgroundImage)return;const fit=Math.max(550/backgroundImage.width,330/backgroundImage.height)*backgroundScale,w=backgroundImage.width*fit,h=backgroundImage.height*fit;backgroundContext.clearRect(0,0,550,330);backgroundContext.drawImage(backgroundImage,(550-w)/2+backgroundX,(330-h)/2+backgroundY,w,h)}
backgroundInput?.addEventListener('change', () => { const file=backgroundInput.files[0]; if(!file)return; backgroundImage=new Image(); backgroundImage.onload=()=>{backgroundScale=1;backgroundX=backgroundY=0;document.getElementById('amenities-background-zoom').value=1;drawBackgroundCrop();backgroundModal.classList.add('favicon-crop-open','show');}; backgroundImage.src=URL.createObjectURL(file); });
document.getElementById('amenities-background-zoom').addEventListener('input',e=>{backgroundScale=Number(e.target.value);drawBackgroundCrop()}); backgroundCanvas.addEventListener('pointerdown',e=>{backgroundDrag=true;backgroundStartX=e.clientX-backgroundX;backgroundStartY=e.clientY-backgroundY;backgroundCanvas.setPointerCapture(e.pointerId)}); backgroundCanvas.addEventListener('pointermove',e=>{if(backgroundDrag){backgroundX=e.clientX-backgroundStartX;backgroundY=e.clientY-backgroundStartY;drawBackgroundCrop()}}); backgroundCanvas.addEventListener('pointerup',()=>backgroundDrag=false); document.querySelectorAll('.amenities-background-crop-cancel').forEach(button=>button.addEventListener('click',()=>backgroundModal.classList.remove('favicon-crop-open','show')));
document.getElementById('crop-amenities-background').addEventListener('click',()=>{const c=document.getElementById('amenities-background-crop-canvas'),out=document.createElement('canvas');out.width=1100;out.height=660;out.getContext('2d').drawImage(c,0,0,1100,660);out.toBlob(blob=>{const dt=new DataTransfer();dt.items.add(new File([blob],'amenities-background.jpg',{type:'image/jpeg'}));backgroundInput.files=dt.files;const wrapper=document.getElementById('amenities-background-image-wrap');let preview=wrapper.querySelector('.amenities-background-preview');if(!preview){preview=document.createElement('img');preview.className='amenities-background-preview img-thumbnail mt-2';preview.style='height:66px;width:110px;object-fit:cover';wrapper.appendChild(preview)}preview.src=URL.createObjectURL(blob);backgroundModal.classList.remove('favicon-crop-open','show');},'image/jpeg',.9);});
const sectionBackgroundModal=document.getElementById('sectionBackgroundCropModal'), sectionBackgroundCanvas=document.getElementById('section-background-crop-canvas'), sectionBackgroundContext=sectionBackgroundCanvas.getContext('2d'), sectionBackgroundZoom=document.getElementById('section-background-zoom'); let activeSectionBackgroundInput, sectionBackgroundImage, sectionBackgroundScale=1, sectionBackgroundX=0, sectionBackgroundY=0, sectionBackgroundDrag=false, sectionBackgroundStartX=0, sectionBackgroundStartY=0;
function drawSectionBackgroundCrop(){if(!sectionBackgroundImage)return;const fit=Math.max(550/sectionBackgroundImage.width,330/sectionBackgroundImage.height)*sectionBackgroundScale,w=sectionBackgroundImage.width*fit,h=sectionBackgroundImage.height*fit;sectionBackgroundContext.clearRect(0,0,550,330);sectionBackgroundContext.drawImage(sectionBackgroundImage,(550-w)/2+sectionBackgroundX,(330-h)/2+sectionBackgroundY,w,h)}
document.addEventListener('change',e=>{if(!e.target.matches('.section-background-input'))return;const file=e.target.files[0];if(!file)return;activeSectionBackgroundInput=e.target;sectionBackgroundImage=new Image();sectionBackgroundImage.onload=()=>{sectionBackgroundScale=1;sectionBackgroundX=sectionBackgroundY=0;sectionBackgroundZoom.value=1;drawSectionBackgroundCrop();sectionBackgroundModal.classList.add('favicon-crop-open','show')};sectionBackgroundImage.src=URL.createObjectURL(file)});
sectionBackgroundZoom.addEventListener('input',e=>{sectionBackgroundScale=Number(e.target.value);drawSectionBackgroundCrop()}); sectionBackgroundCanvas.addEventListener('pointerdown',e=>{sectionBackgroundDrag=true;const rect=sectionBackgroundCanvas.getBoundingClientRect();sectionBackgroundStartX=e.clientX*(550/rect.width)-sectionBackgroundX;sectionBackgroundStartY=e.clientY*(330/rect.height)-sectionBackgroundY;sectionBackgroundCanvas.setPointerCapture(e.pointerId)}); sectionBackgroundCanvas.addEventListener('pointermove',e=>{if(!sectionBackgroundDrag)return;const rect=sectionBackgroundCanvas.getBoundingClientRect();sectionBackgroundX=e.clientX*(550/rect.width)-sectionBackgroundStartX;sectionBackgroundY=e.clientY*(330/rect.height)-sectionBackgroundStartY;drawSectionBackgroundCrop()}); ['pointerup','pointercancel','pointerleave'].forEach(event=>sectionBackgroundCanvas.addEventListener(event,()=>sectionBackgroundDrag=false)); document.querySelectorAll('.section-background-crop-cancel').forEach(button=>button.addEventListener('click',()=>sectionBackgroundModal.classList.remove('favicon-crop-open','show')));
document.getElementById('crop-section-background').addEventListener('click',()=>{if(!activeSectionBackgroundInput)return;const output=document.createElement('canvas');output.width=1100;output.height=660;output.getContext('2d').drawImage(sectionBackgroundCanvas,0,0,1100,660);const qualities=[.9,.8,.7,.6,.5];const encode=index=>output.toBlob(blob=>{if(!blob)return;if(blob.size>700*1024&&index<qualities.length-1){encode(index+1);return}if(blob.size>700*1024){alert('Cropped image must be 700 KB or less. Please reduce zoom or choose another image.');return}const transfer=new DataTransfer();transfer.items.add(new File([blob],'section-background.jpg',{type:'image/jpeg'}));activeSectionBackgroundInput.files=transfer.files;const preview=document.getElementById(activeSectionBackgroundInput.dataset.preview);if(preview){preview.innerHTML='';const image=document.createElement('img');image.src=URL.createObjectURL(blob);image.className='img-thumbnail mt-2';image.style='height:66px;width:110px;object-fit:cover';preview.appendChild(image)}sectionBackgroundModal.classList.remove('favicon-crop-open','show')},'image/jpeg',qualities[index]);encode(0)});
const galleryModal=document.getElementById('galleryCropModal'),galleryCanvas=document.getElementById('gallery-crop-canvas'),galleryContext=galleryCanvas.getContext('2d'),galleryZoom=document.getElementById('gallery-zoom');let activeGalleryInput,galleryImage,galleryScale=1,galleryX=0,galleryY=0,galleryDrag=false,galleryStartX=0,galleryStartY=0;function drawGalleryCrop(){if(!galleryImage)return;const fit=Math.max(680/galleryImage.width,360/galleryImage.height)*galleryScale,w=galleryImage.width*fit,h=galleryImage.height*fit;galleryContext.clearRect(0,0,680,360);galleryContext.drawImage(galleryImage,(680-w)/2+galleryX,(360-h)/2+galleryY,w,h)}function closeGalleryCrop(){galleryModal.classList.remove('favicon-crop-open','show');galleryModal.style.display='none'}function showGalleryCrop(){galleryModal.classList.add('favicon-crop-open','show');galleryModal.style.display='block'}document.addEventListener('change',e=>{if(!e.target.matches('.gallery-image-input'))return;const file=e.target.files[0];if(!file)return;activeGalleryInput=e.target;galleryImage=new Image();galleryImage.onload=()=>{galleryScale=1;galleryX=galleryY=0;galleryZoom.value=1;drawGalleryCrop();showGalleryCrop()};galleryImage.onerror=()=>alert('Gallery image could not be loaded. Please choose a valid image.');galleryImage.src=URL.createObjectURL(file)});galleryZoom.addEventListener('input',e=>{galleryScale=Number(e.target.value);drawGalleryCrop()});galleryCanvas.addEventListener('pointerdown',e=>{galleryDrag=true;const rect=galleryCanvas.getBoundingClientRect();galleryStartX=e.clientX*(680/rect.width)-galleryX;galleryStartY=e.clientY*(360/rect.height)-galleryY;galleryCanvas.setPointerCapture(e.pointerId)});galleryCanvas.addEventListener('pointermove',e=>{if(!galleryDrag)return;const rect=galleryCanvas.getBoundingClientRect();galleryX=e.clientX*(680/rect.width)-galleryStartX;galleryY=e.clientY*(360/rect.height)-galleryStartY;drawGalleryCrop()});['pointerup','pointercancel','pointerleave'].forEach(event=>galleryCanvas.addEventListener(event,()=>galleryDrag=false));document.querySelectorAll('.gallery-crop-cancel').forEach(button=>button.addEventListener('click',closeGalleryCrop));document.getElementById('crop-gallery-image').addEventListener('click',()=>{if(!activeGalleryInput)return;const output=document.createElement('canvas');output.width=850;output.height=450;output.getContext('2d').drawImage(galleryCanvas,0,0,850,450);output.toBlob(blob=>{if(!blob)return;const transfer=new DataTransfer();transfer.items.add(new File([blob],'gallery.jpg',{type:'image/jpeg'}));activeGalleryInput.files=transfer.files;const preview=activeGalleryInput.closest('.gallery-card').querySelector('.gallery-image-preview');preview.innerHTML='';const image=document.createElement('img');image.src=URL.createObjectURL(blob);image.className='img-thumbnail mt-2';image.style='height:90px;width:170px;object-fit:cover';preview.appendChild(image);closeGalleryCrop()},'image/jpeg',.9)});
const altInput=document.getElementById('amenities-background-alt-input'), altWrap=document.getElementById('amenities-background-alt-wrap'), altModal=document.getElementById('amenitiesAltCropModal'), altCanvas=document.getElementById('amenities-alt-canvas'), altContext=altCanvas.getContext('2d'); let altImage, altScale=1, altX=0, altY=0, altDrag=false, altStartX=0, altStartY=0;
const controlsRow = document.querySelector('.amenities-config > .row'); altWrap.className = 'col-md-4'; controlsRow.append(altWrap);
const toggleAmenitiesBackground = () => { const iconMode = document.querySelector('input[name="amenities_type"]:checked')?.value === 'icon'; const imageSelected = !iconMode && document.querySelector('input[name="amenities_background_type"]:checked')?.value === 'image'; document.getElementById('amenities-background-color-wrap').style.display = imageSelected ? 'none' : iconMode ? 'none' : ''; altWrap.style.display = imageSelected ? '' : 'none'; };
function drawAltCrop(){if(!altImage)return;const fit=Math.max(1100/altImage.width,330/altImage.height)*altScale,w=altImage.width*fit,h=altImage.height*fit;altContext.clearRect(0,0,1100,330);altContext.drawImage(altImage,(1100-w)/2+altX,(330-h)/2+altY,w,h)}
altInput?.addEventListener('change',()=>{const file=altInput.files[0];if(!file)return;altImage=new Image();altImage.onload=()=>{altScale=1;altX=altY=0;document.getElementById('amenities-alt-zoom').value=1;drawAltCrop();altModal.classList.add('favicon-crop-open','show')};altImage.src=URL.createObjectURL(file)});
document.getElementById('amenities-alt-zoom').addEventListener('input',e=>{altScale=Number(e.target.value);drawAltCrop()}); altCanvas.addEventListener('pointerdown',e=>{altDrag=true;const rect=altCanvas.getBoundingClientRect(),scaleX=1100/rect.width,scaleY=330/rect.height;altStartX=e.clientX*scaleX-altX;altStartY=e.clientY*scaleY-altY;altCanvas.setPointerCapture(e.pointerId)}); altCanvas.addEventListener('pointermove',e=>{if(altDrag){const rect=altCanvas.getBoundingClientRect(),scaleX=1100/rect.width,scaleY=330/rect.height;altX=e.clientX*scaleX-altStartX;altY=e.clientY*scaleY-altStartY;drawAltCrop()}}); ['pointerup','pointercancel','pointerleave'].forEach(event=>altCanvas.addEventListener(event,()=>{altDrag=false})); document.querySelectorAll('.amenities-alt-cancel').forEach(b=>b.addEventListener('click',()=>altModal.classList.remove('favicon-crop-open','show')));document.getElementById('crop-amenities-alt').addEventListener('click',()=>{altCanvas.toBlob(blob=>{const dt=new DataTransfer();dt.items.add(new File([blob],'amenities-background-alt.jpg',{type:'image/jpeg'}));altInput.files=dt.files;altModal.classList.remove('favicon-crop-open','show')},'image/jpeg',.9)});
document.querySelectorAll('input[name="amenities_background_type"]').forEach(radio=>radio.addEventListener('change',toggleAmenitiesBackground));
const highlightBackgroundPath = @json($promotion->highlight_background_image);
if (highlightBackgroundPath) {
 const highlightPreview = document.querySelector('#highlight-background-preview img');
 if (highlightPreview) highlightPreview.src = `${publicBase}/${highlightBackgroundPath.replace(/^public\//, '').replace(/^promotional-properties\//, 'storage/promotional-properties/')}`;
}
const syncAmenitiesControls = () => {
 const savedType = savedAmenitiesType;
 const savedRadio = document.querySelector(`input[name="amenities_type"][value="${savedType === 'icon' ? 'icon' : 'image'}"]`);
 if (savedRadio) savedRadio.checked = true;
 document.querySelectorAll('#amenity-cards .amenity-card').forEach(card => {
  if (!card.dataset.iconPath && !card.querySelector('.amenity-image-field img')) card.remove();
 });
 toggleAmenitiesType();
 toggleAmenitiesBackground();
};
syncAmenitiesControls();
window.addEventListener('load', syncAmenitiesControls);
const iconGrid = document.getElementById('amenity-icon-grid');
const iconLibraryHeader = amenityIconLibrary.querySelector('.d-flex');
const iconSearch = document.createElement('input');
iconSearch.type = 'search';
iconSearch.className = 'form-control w-auto';
iconSearch.placeholder = 'Search icon';
iconLibraryHeader.prepend(iconSearch);
const iconPagination = document.createElement('div');
iconPagination.className = 'd-flex justify-content-end align-items-center gap-2 mt-3';
iconLibraryHeader.parentElement.append(iconPagination);
let iconPage = 1;
const iconsPerPage = 18;
const renderIconPage = () => {
 const query = iconSearch.value.trim().toLowerCase();
 const items = [...iconGrid.children].filter(item => item.textContent.toLowerCase().includes(query));
 const pageCount = Math.max(1, Math.ceil(items.length / iconsPerPage));
 iconPage = Math.min(iconPage, pageCount);
 [...iconGrid.children].forEach(item => { item.style.display = 'none'; });
 items.slice((iconPage - 1) * iconsPerPage, iconPage * iconsPerPage).forEach(item => { item.style.display = ''; });
 iconPagination.innerHTML = `<button type="button" class="btn btn-sm btn-outline-primary" ${iconPage === 1 ? 'disabled' : ''}>Previous</button><small>Page ${iconPage} of ${pageCount}</small><button type="button" class="btn btn-sm btn-outline-primary" ${iconPage === pageCount ? 'disabled' : ''}>Next</button>`;
 iconPagination.querySelector('button:first-child').addEventListener('click', () => { iconPage--; renderIconPage(); });
 iconPagination.querySelector('button:last-child').addEventListener('click', () => { iconPage++; renderIconPage(); });
};
iconSearch.addEventListener('input', () => { iconPage = 1; renderIconPage(); });
renderIconPage();
new MutationObserver(renderIconPage).observe(iconGrid, { childList: true });
</script>
@endsection
