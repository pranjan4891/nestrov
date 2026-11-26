@extends('admin.layouts.master')

@section('content')
<div class="container-fluid mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0 text-primary"><i class="fa fa-image me-2"></i> Manage Services Banner</h5>
            
            {{-- Show Delete Button only if a banner already exists --}}
            @if(isset($banner) && $banner)
                <form action="{{ route('admin.service_banner.destroy', $banner->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this banner?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="fa fa-trash"></i> Delete Banner
                    </button>
                </form>
            @endif
        </div>
        <div class="card-body">
            
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            {{-- Form routes to Update if banner exists, otherwise routes to Store (Create) --}}
            <form action="{{ isset($banner) && $banner ? route('admin.service_banner.update', $banner->id) : route('admin.service_banner.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                @if(isset($banner) && $banner)
                    @method('PUT')
                @endif

                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label for="banner_title" class="form-label">Banner Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="banner_title" name="banner_title" value="{{ old('banner_title', $banner->banner_title ?? '') }}" placeholder="Enter Banner Title" required>
                    </div>

                    <div class="col-md-12 mb-4">
                        <label for="banner_image" class="form-label">Banner Image {{ !isset($banner) ? '*' : '' }}</label>
                        {{-- Make input required only when creating a new banner --}}
                        <input type="file" class="form-control" id="banner_image" name="banner_image" accept="image/*" {{ !isset($banner) ? 'required' : '' }}>
                        
                        {{-- Image Preview if updating --}}
                        @if(isset($banner) && $banner->banner_image)
                            <div class="mt-3">
                                <label class="text-muted mb-2"><small>Current Image:</small></label><br>
                                <img src="{{ asset('public/storage/' . $banner->banner_image) }}" alt="Current Banner" class="img-thumbnail" style="max-width: 300px;">
                            </div>
                        @endif
                    </div>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa {{ isset($banner) && $banner ? 'fa-save' : 'fa-plus' }} me-1"></i> 
                        {{ isset($banner) && $banner ? 'Update Banner' : 'Create Banner' }}
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection