@extends('admin.layouts.master')
@section('content')
<div class="container">
    <h2>{{ isset($hero) ? 'Edit' : 'Create' }} Hero</h2>

    <form action="{{ isset($hero) ? route('hero.update', $hero->id) : route('hero.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($hero)) @method('PUT') @endif

        <div class="mb-3">
            <label>Title</label>
            <textarea name="title" class="form-control ckeditor">{{ old('title', $hero->title ?? '') }}</textarea>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control ckeditor">{{ old('description', $hero->description ?? '') }}</textarea>
        </div>

        <div class="mb-3">
            <label>Background Image</label>
            <input type="file" name="background_image" class="form-control" id="imgInp">
            <img id="imgPrev" src="{{ isset($hero) ? asset('public/storage/' . $hero->background_image) : '' }}" width="150" class="mt-2">
        </div>

        <button type="submit" class="btn btn-success">Save Hero</button>
    </form>
</div>

<script>
    imgInp.onchange = evt => {
        const [file] = imgInp.files;
        if (file) imgPrev.src = URL.createObjectURL(file);
    }
</script>
@endsection