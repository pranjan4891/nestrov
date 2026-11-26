@extends('admin.layouts.master')

@section('content')
<div class="container">
    <h2>Hero Section</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('hero.save') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Title -->
        <div class="mb-3">
            <label>Title</label>
           
            <textarea name="title" class="form-control ckeditor" 
                      placeholder="Enter hero title using <br> for line breaks">{{ old('title', $hero->title ?? '') }}</textarea>
        </div>

        <!-- Description -->
        <div class="mb-3">
            <label>Description</label>
           
            <textarea name="description" class="form-control ckeditor" 
                      placeholder="Enter description using <br> for line breaks">{{ old('description', $hero->description ?? '') }}</textarea>
        </div>

        <!-- Background Image -->
        <div class="mb-3">
            <label>Background Image</label>
            <input type="file" name="background_image" class="form-control" id="backgroundImageInput">
<div class="mt-2">
    <img id="backgroundImagePreview" 
         src="{{ !empty($hero->background_image) ? asset('public/storage/heroes/' . basename($hero->background_image)) : '' }}" 
         alt="Hero Image" width="200">
</div>

        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-primary">
            {{ $hero ? 'Update' : 'Create' }}
        </button>
    </form>
</div>



<script>
 

    // Instant image preview
  document.getElementById('backgroundImageInput').addEventListener('change', function(event){
    const [file] = event.target.files;
    if(file){
        const preview = document.getElementById('backgroundImagePreview');
        preview.src = URL.createObjectURL(file);
    }
});

</script>

@endsection

