@extends('admin.layouts.master')

@section('content')
<div class="container">
    <h2>About Us Section</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.aboutus.save') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Title</label>
            <textarea name="title" class="form-control ckeditor">{{ old('title', $about->title ?? '') }}</textarea>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control ckeditor">{{ old('description', $about->description ?? '') }}</textarea>
        </div>

        <div class="mb-3">
            <label>Background Image</label>
            <input type="file" name="background_image" class="form-control" id="aboutImageInput">
            <div class="mt-2">
                <img id="aboutImagePreview" 
                     src="{{ !empty($about->background_image) ? asset('public/storage/'.$about->background_image) : '' }}" 
                     alt="About Us Image" width="200">
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Save</button>
    </form>
</div>


<script>

  

    // Instant image preview
    const input = document.getElementById('aboutImageInput');
    const preview = document.getElementById('aboutImagePreview');

    input.addEventListener('change', function() {
        const file = this.files[0];
        if(file){
            preview.src = URL.createObjectURL(file);
        }
    });
</script>


@endsection
