@extends('admin.layouts.master')

@section('content')
<div class="container-fluid mt-4">
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Blog update failed:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="col-md-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white"><h5 class="mb-0">Edit Blog: {{ $blog->title }}</h5></div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="fw-bold">Blog Title</label>
                            <input type="text" name="title" class="form-control" value="{{ $blog->title }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="fw-bold">Short Description</label>
                            <textarea name="short_description" class="form-control" rows="3" required>{{ $blog->short_description }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="fw-bold">Long Description</label>
                            <textarea name="long_description" id="editor" class="form-control">{{ $blog->long_description }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white"><h5 class="mb-0">Media & SEO</h5></div>
                    <div class="card-body">
                        <div class="mb-4 text-center">
                            <label class="fw-bold d-block text-start">Current Image</label>
                            <img id="imagePreview" src="{{ $blog->image ? $blog->image_url : '' }}" class="img-fluid rounded border mb-2 {{ $blog->image ? '' : 'd-none' }}" style="max-height: 200px;" alt="{{ $blog->title }}">
                            <input type="file" name="image" id="imageInput" class="form-control mt-2" accept="image/jpeg,image/png,image/jpg,image/webp">
                        </div>

                        <hr>
                        <h6 class="text-primary mt-3">SEO Settings</h6>
                        
                        <div class="mb-2">
                            <label class="small fw-bold">Meta Title</label>
                            <input type="text" name="meta_title" class="form-control form-control-sm" value="{{ $blog->meta_title }}">
                        </div>

                        <div class="mb-2">
                            <label class="small fw-bold">Meta Keywords</label>
                            <input type="text" name="meta_keywords" class="form-control form-control-sm" value="{{ $blog->meta_keywords }}">
                        </div>

                        <div class="mb-2">
                            <label class="small fw-bold">Meta Description</label>
                            <textarea name="meta_description" class="form-control form-control-sm" rows="3">{{ $blog->meta_description }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-info text-white w-100 mt-4">
                            <i class="fa fa-sync me-1"></i> Update Blog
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

        if (!file) return;
        if (!file.type.startsWith('image/')) return;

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
