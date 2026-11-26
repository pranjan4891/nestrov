@extends('admin.layouts.master')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-7">
            
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 fw-bold text-dark">Edit State: <span class="text-primary">{{ $state->name }}</span></h6>
                    <a href="{{ route('admin.states.index') }}" class="btn btn-sm btn-light border">
                        Back to List
                    </a>
                </div>
                
                <div class="card-body p-4">
                    <form action="{{ route('admin.states.update', $state->id) }}" method="POST">
                        @csrf @method('PUT')
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-muted small">Select Country</label>
                            <select name="country_id" class="form-select country-select" required>
                                @foreach($countries as $country)
                                    <option value="{{ $country->id }}" {{ $state->country_id == $country->id ? 'selected' : '' }}>
                                        {{ $country->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-muted small">State Name</label>
                            <input type="text" name="name" class="form-control" value="{{ $state->name }}" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-muted small">Status</label>
                            <select name="is_active" class="form-select" required>
                                <option value="1" {{ $state->is_active == 1 ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ $state->is_active == 0 ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                        
                        <hr class="text-muted mb-4">
                        
                        <button type="submit" class="btn btn-success w-100 py-2 fw-semibold">
                            Update State
                        </button>
                    </form>
                </div>
            </div>
            
        </div>
    </div>
</div>
@endsection
