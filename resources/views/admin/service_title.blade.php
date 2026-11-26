@extends('admin.layouts.master')

@section('content')
<div class="container-fluid">
    <h4 class="mb-4">Manage Service Section</h4>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.service-title.update') }}" method="POST">
        @csrf

        <div class="card">
            <div class="card-body">

                <div class="mb-3">
                    <label class="form-label">Main Title</label>
                    <input type="text" name="main_title" class="form-control"
                           value="{{ old('main_title', $serviceTitle->main_title) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="4" class="form-control" required>{{ old('description', $serviceTitle->description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Highlight Text</label>
                    <input type="text" name="highlight_text" class="form-control"
                           value="{{ old('highlight_text', $serviceTitle->highlight_text) }}" required>
                </div>

                <button type="submit" class="btn btn-primary">
                    Update Section
                </button>

            </div>
        </div>
    </form>
</div>
@endsection
