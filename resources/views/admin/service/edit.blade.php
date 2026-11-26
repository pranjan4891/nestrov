@extends('admin.layouts.master')

@section('content')
<div class="container-fluid mt-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 text-success fw-bold"><i class="fa fa-edit me-2"></i>Edit Service</h5>
                    <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fa fa-arrow-left"></i> Back
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.services.update', $service->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Service Title</label>
                                <input type="text" name="title" class="form-control" 
                                       value="{{ old('title', $service->title) }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Subtitle</label>
                                <input type="text" name="subtitle" class="form-control" 
                                       value="{{ old('subtitle', $service->subtitle) }}" placeholder="Catchy subtitle here...">
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Main Background Image</label>
                                <input type="file" name="image" id="imageInputEdit" class="form-control">
                                
                                <div class="row mt-3 p-2 border rounded bg-light mx-0">
                                    <div class="col-6 text-center">
                                        <small class="d-block text-muted mb-2">Current Image:</small>
                                        @if($service->image)
                                            <img src="{{ asset('public/storage/'.$service->image) }}" style="max-width: 120px; border-radius: 8px;" class="shadow-sm">
                                        @else
                                            <span class="text-danger small">No Image</span>
                                        @endif
                                    </div>
                                    <div class="col-6 text-center">
                                        <small class="d-block text-muted mb-2">New Preview:</small>
                                        <img id="previewEdit" src="#" alt="preview" style="display:none; max-width: 120px; border-radius: 8px;">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Service Icon / Secondary Image</label>
                                <input type="file" name="icon" id="iconInputEdit" class="form-control">
                                
                                <div class="row mt-3 p-2 border rounded bg-light mx-0">
                                    <div class="col-6 text-center">
                                        <small class="d-block text-muted mb-2">Current Icon:</small>
                                        @if($service->icon)
                                            <img src="{{ asset('public/storage/'.$service->icon) }}" style="max-width: 80px; border-radius: 8px;" class="shadow-sm">
                                        @else
                                            <span class="text-danger small">No Icon</span>
                                        @endif
                                    </div>
                                    <div class="col-6 text-center">
                                        <small class="d-block text-muted mb-2">New Preview:</small>
                                        <img id="previewIcon" src="#" alt="preview" style="display:none; max-width: 80px; border-radius: 8px;">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4 mt-3">
                            <label class="form-label fw-bold">Description (Hover Content)</label>
                            <textarea name="description" class="form-control" rows="5" required>{{ old('description', $service->description) }}</textarea>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-success btn-lg fw-bold">
                                <i class="fa fa-refresh me-2"></i>Update Service Details
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Preview for Main Image
    imageInputEdit.onchange = evt => {
        const [file] = imageInputEdit.files
        if (file) {
            previewEdit.src = URL.createObjectURL(file)
            previewEdit.style.display = 'inline-block';
        }
    }

    // Preview for Icon/Secondary Image
    iconInputEdit.onchange = evt => {
        const [file] = iconInputEdit.files
        if (file) {
            previewIcon.src = URL.createObjectURL(file)
            previewIcon.style.display = 'inline-block';
        }
    }
</script>
@endsection