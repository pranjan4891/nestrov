@extends('admin.layouts.master')
@section('content')
<div class="container-fluid mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-white"><h5 class="mb-0 text-primary">Manage Property Banner</h5></div>
        <div class="card-body">
             @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}</div>
                    @endif
            <form action="{{ route('admin.property_banner.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label>Banner Title</label>
                    <input type="text" name="banner_title" class="form-control" value="{{ $banner->banner_title ?? 'Properties' }}">
                </div>
                <div class="mb-3">
                    <label>Banner Image</label>
                    @if(isset($banner) && $banner->banner_image)
                        <div class="mb-2">
                            <img src="{{ asset('public/storage/'.$banner->banner_image) }}" width="200">
                        </div>
                    @endif
                    <input type="file" name="banner_image" class="form-control">
                </div>
                <button type="submit" class="btn btn-primary">Update Banner</button>
            </form>
        </div>
    </div>
</div>
@endsection