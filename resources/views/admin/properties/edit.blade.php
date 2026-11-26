@extends('admin.layouts.master')
@section('title', 'Edit Property')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<div class="container-fluid px-4 py-4">
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 fw-bold text-dark">Edit Property: <span class="text-primary">{{ $editProperty->title }}</span></h6>
            <a href="{{ route('admin.properties.index') }}" class="btn btn-sm btn-light border">Back to List</a>
        </div>

        <div class="card-body p-4">
            {{-- TABS --}}
            <ul class="nav nav-tabs mb-4" id="propertyTabs">
                <li class="nav-item">
                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-property">Details</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#images">Images & Video</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#amenities">Amenities</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#features">Amenities 2</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#related">Features Properties</button>
                </li>
            </ul>

            <div class="tab-content">
                {{-- TAB 1: DETAILS --}}
                <div class="tab-pane fade show active" id="tab-property">
                    <form action="{{ route('admin.properties.update', $editProperty->id) }}" method="POST">
                        @csrf @method('PUT')
                        
                        @php
                            $selectedCountryId = $editProperty->location->country_id ?? '';
                            $selectedStateId = $editProperty->location->state_id ?? '';
                        @endphp

                        {{-- STEP 1: Country, State, Location Dropdowns in Edit --}}
                        <div class="row mb-3">
                            <div class="col-md-3">
                                <label class="form-label fw-semibold text-muted small">Property Type</label>
                                <select name="property_type_id" class="form-select" required>
                                    @foreach($propertyTypes as $type)
                                        <option value="{{ $type->id }}" {{ old('property_type_id', $editProperty->property_type_id) == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold text-muted small">Country</label>
                                <select id="country_id" name="country_id" class="form-select country-select" required>
                                    <option value="">-- Select Country --</option>
                                    @foreach($countries as $country)
                                        <option value="{{ $country->id }}" {{ $selectedCountryId == $country->id ? 'selected' : '' }}>{{ $country->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold text-muted small">State</label>
                                <select id="state_id" name="state_id" class="form-select" required>
                                    <option value="">-- Select State --</option>
                                    @foreach($states as $state)
                                        <option value="{{ $state->id }}" {{ $selectedStateId == $state->id ? 'selected' : '' }}>{{ $state->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold text-muted small">Location</label>
                                <select name="location_id" id="location_id" class="form-select" required>
                                    <option value="">-- Select Location --</option>
                                    @foreach($locations as $location)
                                        <option value="{{ $location->id }}" {{ old('location_id', $editProperty->location_id) == $location->id ? 'selected' : '' }}>{{ $location->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                        <label class="form-label fw-semibold text-muted small">Title</label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $editProperty->title) }}" required>
                        @error('title')
                            <div class="invalid-feedback fw-bold">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-muted small">Description</label>
                            <textarea name="description" class="form-control" rows="4">{{ old('description', $editProperty->description) }}</textarea>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-muted small">Price</label>
                                <input type="number" name="price" class="form-control" value="{{ old('price', $editProperty->price) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-muted small">Listing Status</label>
                                <select name="listing_status" class="form-select" required>
                                    @foreach(['for-sale'=>'For Sale','for-rent'=>'For Rent','sold'=>'Sold'] as $k=>$v)
                                        <option value="{{ $k }}" {{ old('listing_status', $editProperty->listing_status) == $k ? 'selected' : '' }}>{{ $v }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-muted small">Villa Size (sqft)</label>
                                <input type="text" name="villa_size" class="form-control" value="{{ old('villa_size', $editProperty->villa_size) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-muted small">Property Size (sqft)</label>
                                <input type="text" name="property_size" class="form-control" value="{{ old('property_size', $editProperty->property_size) }}">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-muted small">Bedrooms</label>
                                <input type="number" name="bedrooms" class="form-control" value="{{ old('bedrooms', $editProperty->bedrooms) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-muted small">Bathrooms</label>
                                <input type="number" name="bathrooms" class="form-control" value="{{ old('bathrooms', $editProperty->bathrooms) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-muted small">Garage Size (sqft)</label>
                                <input type="text" name="garage_size" class="form-control" value="{{ old('garage_size', $editProperty->garage_size) }}">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-muted small">Year Built</label>
                            <input type="text" name="year_built" id="year_picker" class="form-control bg-white" value="{{ old('year_built', $editProperty->year_built ? $editProperty->year_built->format('Y') : '') }}" placeholder="Select Year" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-muted small">Address</label>
                            <textarea name="address" class="form-control" rows="2">{{ old('address', $editProperty->address) }}</textarea>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-muted small">Latitude</label>
                                <input type="text" name="latitude" class="form-control" value="{{ old('latitude', $editProperty->latitude) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-muted small">Longitude</label>
                                <input type="text" name="longitude" class="form-control" value="{{ old('longitude', $editProperty->longitude) }}">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-muted small">Google Map URL</label>
                            <input type="text" name="map_url" class="form-control" value="{{ old('map_url', $editProperty->map_url) }}">
                        </div>

                        <button type="submit" class="btn btn-success w-100 py-2 fw-semibold">Update Property</button>
                    </form>
                </div>

                {{-- TAB 2: IMAGES & VIDEO --}}
                <div class="tab-pane fade" id="images">
                    <form action="{{ route('admin.property-images.store') }}" method="POST" enctype="multipart/form-data" class="mb-4">
                        @csrf
                        <input type="hidden" name="property_id" value="{{ $editProperty->id }}">
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-muted small">Upload Property Images</label>
                            <input type="file" name="images[]" class="form-control" multiple required>
                        </div>
                        <button class="btn btn-primary">Upload Images</button>
                    </form>

                    <div class="row mb-4">
                        @foreach($editProperty->images as $img)
                            <div class="col-md-3 mb-3">
                                <div class="card position-relative h-100 {{ $img->is_primary ? 'border border-success shadow-sm' : '' }}">
                                    @if($img->is_primary)
                                        <span class="badge bg-success position-absolute top-0 start-0 m-2">Primary</span>
                                    @endif
                                    <img src="{{ !empty($img->image_path) ? asset('public/storage/properties/' . basename($img->image_path)) : '' }}" class="card-img-top" style="height:140px; object-fit:cover;">
                                    <div class="card-body p-2 text-center">
                                        <form action="{{ route('admin.property-images.primary', $img->id) }}" method="POST" class="mb-2">
                                            @csrf
                                            <button type="submit" class="btn btn-sm w-100 {{ $img->is_featured ? 'btn-success text-white' : 'btn-outline-success' }}" {{ $img->is_featured ? 'disabled' : '' }}>
                                                {{ $img->is_featured ? 'Primary Image' : 'Set as Primary' }}
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.property-images.destroy', $img->id) }}" method="POST" onsubmit="return confirm('Delete this image?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger w-100">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- STEP 2: Property Video Section --}}
                    <hr>
                    <div class="card mt-4 border-0 bg-light">
                        <div class="card-header bg-transparent border-bottom py-3">
                            <h6 class="m-0 fw-bold text-dark"><i class="fas fa-video text-primary me-2"></i>Property Video Options</h6>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.properties.update-video', $editProperty->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row align-items-end">
                                    <div class="col-md-5 mb-3">
                                        <label class="form-label small text-muted">Upload Video (MP4, MOV)</label>
                                        <input type="file" name="video_file" class="form-control" accept="video/*">
                                        @if($editProperty->video_file)
                                            <small class="text-success mt-1 d-block"><i class="fas fa-check-circle"></i> Video already uploaded</small>
                                        @endif
                                    </div>
                                    <div class="col-md-5 mb-3">
                                        <label class="form-label small text-muted">Or Add YouTube Link</label>
                                        <input type="url" name="youtube_link" class="form-control" placeholder="https://youtube.com/watch?v=..." value="{{ $editProperty->youtube_link }}">
                                    </div>
                                    <div class="col-md-2 mb-3">
                                        <button type="submit" class="btn btn-primary w-100">Save Video</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- TAB 3: AMENITIES --}}
                <div class="tab-pane fade" id="amenities">
                    <form action="{{ route('admin.amenities.store',$editProperty->id) }}" method="POST" enctype="multipart/form-data" class="card mb-4 border-0 shadow-sm">
                        @csrf
                        <div class="card-body">
                            <div class="row align-items-end mb-3">
                                <div class="col-md-4">
                                    <label class="form-label small text-muted">Amenity Name</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small text-muted">Category</label>
                                    <select name="category" class="form-select" required>
                                        <option value="">Select category</option>
                                        <option value="interior">Interior</option>
                                        <option value="exterior">Exterior</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small text-muted">Icon (Optional)</label>
                                    <input type="file" name="image" class="form-control">
                                </div>
                            </div>
                            
                            {{-- STEP 3: Video / YouTube in Amenities Tab --}}
                            <div class="row align-items-end">
                                <div class="col-md-5">
                                    <label class="form-label small text-muted">Video Upload (Optional)</label>
                                    <input type="file" name="video_file" class="form-control" accept="video/*">
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label small text-muted">YouTube Link (Optional)</label>
                                    <input type="url" name="youtube_link" class="form-control" placeholder="https://youtube.com/watch?v=...">
                                </div>
                                <div class="col-md-2">
                                    <button class="btn btn-success w-100">Add Amenity</button>
                                </div>
                            </div>
                        </div>
                    </form>
                    
                    <div class="row">
                        @foreach(['interior'=>'Interior','exterior'=>'Exterior'] as $key=>$label)
                        <div class="col-md-6">
                            <h6 class="text-primary fw-bold mb-3">{{ $label }} Amenities</h6>
                            @forelse($editProperty->amenities->where('category',$key) as $amenity)
                                <div class="border p-2 mb-2 rounded bg-light d-flex justify-content-between align-items-center">
                                    <strong>{{ $amenity->name }}</strong>
                                    <form action="{{ route('admin.amenities.destroy',[$editProperty->id,$amenity->id]) }}" method="POST" onsubmit="return confirm('Delete this amenity?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            @empty
                                <p class="text-muted small">No {{ strtolower($label) }} amenities</p>
                            @endforelse
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- TAB 4: FEATURES --}}
                <div class="tab-pane fade" id="features">
                    <form action="{{ route('admin.features.store',$editProperty->id) }}" method="POST" enctype="multipart/form-data" class="card border-0 shadow-sm p-4 mb-4">
                        @csrf
                        <div class="row align-items-end">
                            <div class="col-md-4">
                                <label class="form-label small text-muted">Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small text-muted">Icon Class</label>
                                <input type="text" name="icon_class" class="form-control" placeholder="fa-solid fa-bed">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small text-muted">Or Upload Upload</label>
                                <input type="file" name="icon" class="form-control">
                            </div>
                            <div class="col-md-2">
                                <button class="btn btn-success w-100">Add </button>
                            </div>
                        </div>
                    </form>

                    <div class="row">
                        @forelse($editProperty->features as $feature)
                        <div class="col-md-4 mb-3">
                            <div class="card p-3 h-100 shadow-sm border-0 bg-light">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="me-3 text-center" style="width: 40px;">
                                        @if($feature->icon_image)
                                            <img src="{{ asset('public/storage/' . $feature->icon_image) }}" class="img-fluid rounded" style="max-height: 35px; object-fit: contain;">
                                        @elseif($feature->icon_class)
                                            <i class="{{ $feature->icon_class }} fa-2x text-primary"></i>
                                        @else
                                            <i class="fas fa-star text-muted"></i>
                                        @endif
                                    </div>
                                    <strong class="flex-grow-1">{{ $feature->name }}</strong>
                                </div>
                                <form action="{{ route('admin.features.destroy', [$editProperty->id, $feature->id]) }}" method="POST" onsubmit="return confirm('Delete this feature?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger w-100 mt-auto">Delete</button>
                                </form>
                            </div>
                        </div>
                        @empty
                            <div class="col-12 text-center text-muted py-4">No features added.</div>
                        @endforelse
                    </div>
                </div>

                {{-- TAB 5: RELATED --}}
                <div class="tab-pane fade" id="related">
                    <form action="{{ route('admin.properties.update-related', $editProperty->id) }}" method="POST">
                        @csrf
                        <div class="row">
                            @foreach($properties as $p)
                                @if($p->id !== $editProperty->id)
                                <div class="col-md-4 mb-2">
                                    <div class="form-check border p-2 rounded bg-light">
                                        <input class="form-check-input ms-1" type="checkbox" name="related_ids[]" value="{{ $p->id }}" id="rel_{{ $p->id }}" {{ $editProperty->relatedProperties->contains($p->id) ? 'checked' : '' }}>
                                        <label class="form-check-label ms-2" for="rel_{{ $p->id }}">
                                            {{ Str::limit($p->title, 30) }} <small class="text-muted">({{ $p->listing_status }})</small>
                                        </label>
                                    </div>
                                </div>
                                @endif
                            @endforeach
                        </div>
                        <button type="submit" class="btn btn-primary mt-3 w-100 py-2 fw-semibold">Save Similar Properties</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    let backendTab = "{{ session('active_tab') }}";
    
    const storageKey = 'activeTab_property_{{ $editProperty->id }}';

    let activeTabToOpen = backendTab ? backendTab : localStorage.getItem(storageKey);

   
    if (activeTabToOpen) {

        activeTabToOpen = activeTabToOpen.replace('#', '');
        const tabButton = document.querySelector(`[data-bs-target="#${activeTabToOpen}"]`);
        
        if (tabButton) {
            new bootstrap.Tab(tabButton).show();
        }
    }

    const tabElements = document.querySelectorAll('button[data-bs-toggle="tab"]');
    tabElements.forEach(tab => {
        tab.addEventListener('shown.bs.tab', function (event) {
            const target = event.target.getAttribute('data-bs-target').replace('#', '');
            localStorage.setItem(storageKey, target);
        });
    });
});

// AJAX for Dependent Dropdowns
$(document).ready(function() {
    $('#country_id').on('change', function() {
        var country_id = this.value;
        $("#state_id").html('<option value="">Loading...</option>');
        $("#location_id").html('<option value="">-- Select State First --</option>');
        
        $.ajax({
            url: "{{ route('get.states') }}",
            type: "POST",
            data: { country_id: country_id, _token: '{{csrf_token()}}' },
            dataType: 'json',
            success: function(result) {
                $('#state_id').html('<option value="">-- Select State --</option>');
                $.each(result, function(key, value) {
                    $("#state_id").append('<option value="' + value.id + '">' + value.name + '</option>');
                });
            }
        });
    });

    $('#state_id').on('change', function() {
        var state_id = this.value;
        $("#location_id").html('<option value="">Loading...</option>');
        
        $.ajax({
            url: "{{ route('get.locations') }}",
            type: "POST",
            data: { state_id: state_id, _token: '{{csrf_token()}}' },
            dataType: 'json',
            success: function(result) {
                $('#location_id').html('<option value="">-- Select Location --</option>');
                $.each(result, function(key, value) {
                    $("#location_id").append('<option value="' + value.id + '">' + value.name + '</option>');
                });
            }
        });
    });
});
</script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        flatpickr("#year_picker", {
            disableMobile: "true",
            dateFormat: "Y",
            // Changed to pure JavaScript so it doesn't crash if jQuery is missing
            onReady: function(selectedDates, dateStr, instance) {
                if (instance.calendarContainer) {
                    instance.calendarContainer.classList.add("year-only");
                }
            }
        });
    });
</script>
@endsection
