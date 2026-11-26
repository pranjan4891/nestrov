@extends('admin.layouts.master')

@section('content')
<div class="container">
    <h2>Edit Leadership Section</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.leadership.update') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Section Heading -->
        <div class="mb-3">
            <label>Heading</label>
            <input type="text" name="heading" class="form-control" value="{{ old('heading', $leadership->heading ?? '') }}">
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description', $leadership->description ?? '') }}</textarea>
        </div>

        <!-- Leader 1 -->
        <h4>Leader 1</h4>
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name1" class="form-control" value="{{ old('name1', $leadership->name1 ?? '') }}">
        </div>
        <div class="mb-3">
            <label>Designation</label>
            <input type="text" name="designation1" class="form-control" value="{{ old('designation1', $leadership->designation1 ?? '') }}">
        </div>
        <div class="mb-3">
            <label>Image</label>
            <input type="file" name="image1" class="form-control" id="image1Input">
            <div class="mt-2">
                <img id="image1Preview" src="{{ !empty($leadership->image1) ? asset('public/storage/'.$leadership->image1) : '' }}" width="150" alt="Leader 1">
            </div>
        </div>

        <!-- Leader 2 -->
        <h4>Leader 2</h4>
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name2" class="form-control" value="{{ old('name2', $leadership->name2 ?? '') }}">
        </div>
        <div class="mb-3">
            <label>Designation</label>
            <input type="text" name="designation2" class="form-control" value="{{ old('designation2', $leadership->designation2 ?? '') }}">
        </div>
        <div class="mb-3">
            <label>Image</label>
            <input type="file" name="image2" class="form-control" id="image2Input">
            <div class="mt-2">
                <img id="image2Preview" src="{{ !empty($leadership->image2) ? asset('public/storage/'.$leadership->image2) : '' }}" width="150" alt="Leader 2">
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Save</button>
    </form>
</div>


<script>
document.getElementById('image1Input').addEventListener('change', function(e){
    const file = this.files[0];
    if(file){
        document.getElementById('image1Preview').src = URL.createObjectURL(file);
    }
});

document.getElementById('image2Input').addEventListener('change', function(e){
    const file = this.files[0];
    if(file){
        document.getElementById('image2Preview').src = URL.createObjectURL(file);
    }
});
</script>
@endsection

