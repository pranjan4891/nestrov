@extends('admin.layouts.master')

@section('content')
<div class="container-fluid mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0 text-primary"><i class="fa fa-image me-2"></i> Manage Blog List Banner</h5>
        </div>
        <div class="card-body">
            
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('admin.blog_banner.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    
                    <div class="col-md-6 mb-3">
                        <label class="fw-bold">Banner Title</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title', $banner->title) }}" required>
                    </div>

                    <div class="col-md-12 mb-4">
                        <label class="fw-bold d-block">Banner Image</label>
                        
                        {{-- Image Preview --}}
                        @if($banner->image)
                            <div class="mb-2">
                                {{-- Aapki required asset style --}}
                                <img src="{{ asset('public/storage/'.$banner->image) }}" class="img-thumbnail" style="max-height: 200px; border-radius: 8px;">
                            </div>
                        @else
                            <div class="mb-2 text-muted small">No banner image uploaded.</div>
                        @endif

                        <input type="file" name="image" class="form-control">
                        <small class="text-muted">Recommended size: 1920x400px. Max: 2MB</small>
                    </div>

                </div>

                <button type="submit" class="btn btn-primary px-4">
                    <i class="fa fa-save me-1"></i> Save Changes
                </button>
            </form>
        </div>
    </div>
</div>
@endsection