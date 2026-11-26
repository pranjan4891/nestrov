@extends('admin.layouts.master')

@section('content')
<div class="container-fluid px-4 py-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0 text-dark fw-bold">Location Management</h4>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-4 col-md-5 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="m-0 fw-bold text-primary">Add New Location</h6>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('locations.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-muted small">Country</label>
                            <select name="country_id" id="country_id" class="form-select country-select" required>
                                <option value="" disabled selected>-- Select Country --</option>
                                @foreach($countries as $country)
                                    <option value="{{ $country->id }}">{{ $country->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-muted small">State / Emirate</label>
                            <select name="state_id" id="state_id" class="form-select" required>
                                <option value="" disabled selected>-- First Select Country --</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-muted small">Location Name</label>
                            <input type="text" name="name" class="form-control" placeholder="e.g. Downtown, Andheri" required>
                        </div>

                        <input type="hidden" name="is_active" value="1">
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                            Save Location
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8 col-md-7 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="m-0 fw-bold text-dark">All Locations</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="px-4">Name & Details</th>
                                    <th>State</th>
                                    <th>Country</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center" width="20%">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($locations as $location)
                                <tr>
                                    <td class="px-4">
                                        <div class="fw-semibold text-dark">{{ $location->name }}</div>
                                        <small class="text-muted">Slug: {{ $location->slug }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border px-2 py-1">
                                            {{ $location->state->name ?? 'N/A' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark border px-2 py-1">
                                            {{ $location->country->name ?? 'N/A' }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        @if($location->is_active ?? true)
                                            <span class="badge bg-success-subtle text-success px-2 py-1 rounded-pill">Active</span>
                                        @else
                                            <span class="badge bg-danger-subtle text-danger px-2 py-1 rounded-pill">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('locations.edit', $location->id) }}" class="btn btn-sm btn-outline-primary px-3">
                                                Edit
                                            </a>
                                            <form action="{{ route('locations.destroy', $location->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this location?');">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger px-3">
                                                    Trash
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <div class="mb-2">No locations found.</div>
                                        <small>Add a new location using the form to the left.</small>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#country_id').on('change', function() {
            var country_id = this.value;
            $("#state_id").html('<option value="">Loading...</option>');
            
            $.ajax({
                url: "{{ route('get.states') }}", 
                type: "POST",
                data: {
                    country_id: country_id,
                    _token: '{{csrf_token()}}'
                },
                dataType: 'json',
                success: function(result) {
                    $('#state_id').html('<option value="" disabled selected>-- Select State --</option>');
                    $.each(result, function(key, value) {
                        $("#state_id").append('<option value="' + value.id + '">' + value.name + '</option>');
                    });
                }
            });
        });
    });
</script>
@endsection
