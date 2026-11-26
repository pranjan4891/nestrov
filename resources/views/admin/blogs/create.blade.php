@extends('admin.layouts.master')

@section('content')
<div class="container-fluid mt-4">
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Blog creation failed:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-md-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white"><h5 class="mb-0">Create New Blog</h5></div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="fw-bold">Blog Title</label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="fw-bold">Short Description (For Listing Page)</label>
                            <textarea name="short_description" class="form-control" rows="3" required>{{ old('short_description') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="fw-bold">Long Description (Full Content)</label>
                            <textarea name="long_description" id="editor" class="form-control">{{ old('long_description') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white"><h5 class="mb-0">Media & SEO</h5></div>
                    <div class="card-body">
                        <div class="mb-4">
                            <label class="fw-bold">Feature Image</label>
                            <input type="file" name="image" id="imageInput" class="form-control" accept="image/jpeg,image/png,image/jpg,image/webp" required>
                            <img id="imagePreview" class="img-fluid rounded border mt-2 d-none" style="max-height: 200px;" alt="Image preview">
                        </div>

                        <hr>
                        <h6 class="text-primary mt-3">SEO Settings</h6>
                        
                        <div class="mb-2">
                            <label class="small fw-bold">Meta Title</label>
                            <input type="text" name="meta_title" class="form-control form-control-sm" value="{{ old('meta_title') }}">
                        </div>

                        <div class="mb-2">
                            <label class="small fw-bold">Meta Keywords</label>
                            <input type="text" name="meta_keywords" class="form-control form-control-sm" value="{{ old('meta_keywords') }}" placeholder="blog, realestate, dubai">
                        </div>

                        <div class="mb-2">
                            <label class="small fw-bold">Meta Description</label>
                            <textarea name="meta_description" class="form-control form-control-sm" rows="3">{{ old('meta_description') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mt-4">
                            <i class="fa fa-save me-1"></i> Publish Blog
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    document.getElementById('imageInput').addEventListener('change', function (event) {
        const file = event.target.files[0];
        const preview = document.getElementById('imagePreview');

        if (!file || !file.type.startsWith('image/')) return;
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('d-none');
    });
</script>


{{-- CKEditor 5 CDN --}}
<script src="https://cdn.ckeditor.com/ckeditor5/41.1.0/classic/ckeditor.js"></script>
<script>
    ClassicEditor
        .create(document.querySelector('#editor'), {
            toolbar: [ 'heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', 'undo', 'redo' ],
        })
        .catch(error => {
            console.error(error);
        });
</script>
@endsection
