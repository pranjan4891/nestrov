@extends('admin.layouts.master')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-7">
            
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 fw-bold text-dark">Edit Location: <span class="text-primary">{{ $location->name }}</span></h6>
                    <a href="{{ route('locations.index') }}" class="btn btn-sm btn-light border">
                        Back to List
                    </a>
                </div>
                
                <div class="card-body p-4">
                    <form action="{{ route('locations.update', $location->id) }}" method="POST">
                        @csrf 
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-muted small">Country</label>
                            <select name="country_id" id="country_id" class="form-select country-select" required>
                                <option value="" disabled>-- Select Country --</option>
                                @foreach($countries as $country)
                                    <option value="{{ $country->id }}" {{ $location->country_id == $country->id ? 'selected' : '' }}>
                                        {{ $country->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-muted small">State / Emirate</label>
                            <select name="state_id" id="state_id" class="form-select" required>
                                <option value="" disabled>-- Select State --</option>
                                @foreach($states as $state)
                                    <option value="{{ $state->id }}" {{ $location->state_id == $state->id ? 'selected' : '' }}>
                                        {{ $state->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-muted small">Location Name</label>
                            <input type="text" name="name" class="form-control" value="{{ $location->name }}" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-muted small">Status</label>
                            <select name="is_active" class="form-select" required>
                                <option value="1" {{ $location->is_active == 1 ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ $location->is_active == 0 ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                        
                        <hr class="text-muted mb-4">

                        <button type="submit" class="btn btn-success w-100 py-2 fw-semibold">
                            Update Location
                        </button>
                    </form>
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
