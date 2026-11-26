@extends('admin.layouts.master')

@section('content')
<style>
    .ck-editor__editable_inline {
    min-height: 200px;
}
</style>
<div class="container">
    <h2>Edit About Section</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.about.update') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control"
                   value="{{ old('title', $about->title ?? '') }}">
        </div>

        <div class="mb-3">
            <label for="para1">Paragraph 1</label>
            <textarea name="para1" id="para1" class="form-control" rows="3">{{ old('para1', $about->para1 ?? '') }}</textarea>
        </div>

        {{-- <div class="mb-3">
            <label>Paragraph 2</label>
            <textarea name="para2" class="form-control" rows="3">{{ old('para2', $about->para2 ?? '') }}</textarea>
        </div>

        <div class="mb-3">
            <label>Paragraph 3</label>
            <textarea name="para3" class="form-control" rows="3">{{ old('para3', $about->para3 ?? '') }}</textarea>
        </div> --}}

        <button type="submit" class="btn btn-primary">Save</button>
    </form>
</div>

<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

<script>
    ClassicEditor
        .create(document.querySelector('#para1'), {
            // Optional: Add configuration here (toolbar, etc.)
        })
        .catch(error => {
            console.error(error);
        });
</script>
@endsection
