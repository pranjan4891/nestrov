@extends('admin.layouts.master')

@section('content')
<div class="container-fluid mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0 text-success fw-bold"><i class="fas fa-edit me-2"></i>Edit Job Opening</h5>
                    <a href="{{ route('admin.jobs.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fa fa-arrow-left"></i> Back
                    </a>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.jobs.update', $job->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">Job Title</label>
                                <input type="text" name="title" class="form-control" 
                                       value="{{ old('title', $job->title) }}" required>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-bold">Job Description</label>
                                <textarea name="description" id="job_editor" 
                                        class="form-control @error('description') is-invalid @enderror" 
                                        placeholder="Enter details...">{{ old('description', $job->description ?? '') }}</textarea>
                                
                                @error('description') 
                                    <div class="invalid-feedback">{{ $message }}</div> 
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Job Type</label>
                                <select name="job_type" class="form-control" required>
                                    @php $types = ['Full Time', 'Part Time', 'Contract', 'Internship']; @endphp
                                    @foreach($types as $type)
                                        <option value="{{ $type }}" {{ (old('job_type', $job->job_type) == $type) ? 'selected' : '' }}>
                                            {{ $type }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Experience Required</label>
                                <input type="text" name="experience" class="form-control" 
                                       value="{{ old('experience', $job->experience) }}" required>
                            </div>

                            <div class="col-md-12 mb-4">
                                <label class="form-label fw-bold">Location</label>
                                <input type="text" name="location" class="form-control" 
                                       value="{{ old('location', $job->location) }}" required>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-lg fw-bold text-white">Update Job Details</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

<script>
    ClassicEditor
        .create(document.querySelector('#job_editor'), {
            // Optional: Configure toolbar if you want to limit options
            toolbar: [ 'heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', 'undo', 'redo' ]
        })
        .catch(error => {
            console.error(error);
        });
</script>

<style>
    /* Custom height for the editor */
    .ck-editor__editable {
        min-height: 250px;
    }
</style>
@endsection