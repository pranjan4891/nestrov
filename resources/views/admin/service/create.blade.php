@extends('admin.layouts.master')

@section('content')
<div class="container-fluid mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 text-primary">Add New Service</h5>
                    <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fa fa-arrow-left"></i> Back
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="fw-bold">Service Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="col-md-6 mb-3">
            <label class="fw-bold">Subtitle</label>
            <input type="text" name="subtitle" class="form-control" placeholder="e.g. Best Investment Plans">
        </div>

        <div class="col-md-6 mb-3">
            <label class="fw-bold">Main Image</label>
            <input type="file" name="image" class="form-control">
        </div>

        <div class="col-md-6 mb-3">
            <label class="fw-bold">Service Icon / Secondary Image</label>
            <input type="file" name="icon" class="form-control">
        </div>

        <div class="col-md-12 mb-3">
            <label class="fw-bold">Description</label>
            <textarea name="description" class="form-control" rows="4"></textarea>
        </div>
    </div>
    <button type="submit" class="btn btn-primary">Save Service</button>
</form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Live Image Preview Script
    imageInput.onchange = evt => {
        const [file] = imageInput.files
        if (file) {
            preview.src = URL.createObjectURL(file)
            preview.style.display = 'block';
        }
    }
</script>
@endsection