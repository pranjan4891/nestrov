@extends('admin.layouts.master')
@section('title', 'Add New Property')

@section('content')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<div class="container-fluid px-4 py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 fw-bold text-primary">Add New Property</h6>
                    <a href="{{ route('admin.properties.index') }}" class="btn btn-sm btn-light border">Back to List</a>
                </div>
                
                <div class="card-body p-4">
                    <form action="{{ route('admin.properties.store') }}" method="POST">
                        @csrf
                        
                        {{-- STEP 1: Country, State, Location Dropdowns --}}
                        <div class="row mb-3">
                            <div class="col-md-3">
                                <label class="form-label fw-semibold text-muted small">Property Type</label>
                                <select name="property_type_id" class="form-select" required>
                                    <option value="">-- Select Type --</option>
                                    @foreach($propertyTypes as $type)
                                        <option value="{{ $type->id }}" {{ old('property_type_id') == $type->id ? 'selected' : '' }}>
                                            {{ $type->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold text-muted small">Country</label>
                                <select id="country_id" name="country_id" class="form-select country-select" required>
                                    <option value="">-- Select Country --</option>
                                    @foreach($countries as $country)
                                        <option value="{{ $country->id }}">{{ $country->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold text-muted small">State</label>
                                <select id="state_id" name="state_id" class="form-select" required>
                                    <option value="">-- First Select Country --</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold text-muted small">Location</label>
                                <select name="location_id" id="location_id" class="form-select" required>
                                    <option value="">-- First Select State --</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-muted small">Title</label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" required>
                            @error('title')
                                <div class="invalid-feedback fw-bold">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-muted small">Description</label>
                            <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-muted small">Price</label>
                                <input type="number" name="price" class="form-control" value="{{ old('price') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-muted small">Listing Status</label>
                                <select name="listing_status" class="form-select" required>
                                    <option value="">-- Select --</option>
                                    <option value="for-sale" {{ old('listing_status') == 'for-sale' ? 'selected' : '' }}>For Sale</option>
                                    <option value="for-rent" {{ old('listing_status') == 'for-rent' ? 'selected' : '' }}>For Rent</option>
                                    <option value="sold" {{ old('listing_status') == 'sold' ? 'selected' : '' }}>Sold</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-muted small">Villa Size (sqft)</label>
                                <input type="text" name="villa_size" class="form-control" value="{{ old('villa_size') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-muted small">Property Size (sqft)</label>
                                <input type="text" name="property_size" class="form-control" value="{{ old('property_size') }}">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-muted small">Bedrooms</label>
                                <input type="number" name="bedrooms" class="form-control" value="{{ old('bedrooms') }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-muted small">Bathrooms</label>
                                <input type="number" name="bathrooms" class="form-control" value="{{ old('bathrooms') }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold text-muted small">Garage Size (sqft)</label>
                                <input type="text" name="garage_size" class="form-control" value="{{ old('garage_size') }}">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-muted small">Year Built</label>
                            <input type="text" name="year_built" id="year_picker" class="form-control bg-white" value="{{ old('year_built') }}" placeholder="Select Year" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-muted small">Address</label>
                            <textarea name="address" class="form-control" rows="2">{{ old('address') }}</textarea>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-muted small">Latitude</label>
                                <input type="text" name="latitude" class="form-control" value="{{ old('latitude') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-muted small">Longitude</label>
                                <input type="text" name="longitude" class="form-control" value="{{ old('longitude') }}">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-muted small">Google Map URL</label>
                            <input type="text" name="map_url" class="form-control" value="{{ old('map_url') }}">
                        </div>

                        <hr class="text-muted mb-4">
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">Save & Proceed to Add Images</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    // Year Picker
    flatpickr("#year_picker", {
        disableMobile: "true",
        dateFormat: "Y",
        onReady: function(selectedDates, dateStr, instance) {
            $(instance.calendarContainer).addClass("year-only");
        }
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
