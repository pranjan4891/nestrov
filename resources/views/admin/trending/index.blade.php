@extends('admin.layouts.master')

@section('content')
<div class="container-fluid mt-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 text-primary">
                        <i class="fa fa-fire me-2"></i> 
                        Manage Trending Section
                    </h5>
                    @if($trending)
                        <span class="badge bg-success text-white">Live on Website</span>
                    @else
                        <span class="badge bg-warning text-dark">Not Configured</span>
                    @endif
                </div>
                
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('admin.trending.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold">Trending Title (Heading)</label>
                            <input type="text" name="title" 
                                   class="form-control @error('title') is-invalid @enderror" 
                                   value="{{ old('title', $trending->title ?? '') }}" 
                                   placeholder="e.g. Unlock the Door to Elite Living" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Description</label>
                            <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                                      rows="4" placeholder="Enter a short catchy description..." 
                                      required>{{ old('description', $trending->description ?? '') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-8 mb-4">
                                <label class="form-label fw-bold">Link to Property</label>
                                <select name="property_id" class="form-control select2 @error('property_id') is-invalid @enderror" required>
                                    <option value="">-- Search & Select Property --</option>
                                    @foreach($properties as $property)
                                        <option value="{{ $property->id }}" 
                                            {{ (old('property_id', $trending->property_id ?? '') == $property->id) ? 'selected' : '' }}>
                                            {{ $property->title }} (AED {{ number_format($property->price) }}) - {{ $property->location }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('property_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between align-items-center">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fa fa-save me-1"></i> 
                                {{ $trending ? 'Update Trending Section' : 'Create Trending Section' }}
                            </button>

                            @if($trending)
                                <button type="button" class="btn btn-outline-danger btn-sm" 
                                        onclick="if(confirm('Reset this section?')) document.getElementById('delete-form').submit();">
                                    <i class="fa fa-refresh"></i> Reset Section
                                </button>
                            @endif
                        </div>
                    </form>

                    @if($trending)
                    <form id="delete-form" action="{{ route('admin.trending.destroy', $trending->id) }}" method="POST" style="display: none;">
                        @csrf
                        @method('DELETE')
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection