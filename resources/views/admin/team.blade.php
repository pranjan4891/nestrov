@extends('admin.layouts.master')
@section('content')
<div class="container">
    <h2>Manage Team Section</h2>
    
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Section Title & Description -->
    <form action="{{ route('admin.team.saveSection') }}" method="POST" class="mb-4">
        @csrf
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $section->title ?? '') }}">
        </div>
        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control">{{ old('description', $section->description ?? '') }}</textarea>
        </div>
        <button class="btn btn-primary">Save Section</button>
    </form>

    <hr>

    <!-- Add / Edit Team Member -->
    <h4>{{ $editMember ? 'Edit Team Member' : 'Add Team Member' }}</h4>
   <form action="{{ $editMember ? route('admin.team.updateMember', $editMember->id) : route('admin.team.saveMember') }}" 
      method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" 
               value="{{ old('name', $editMember->name ?? '') }}" required>
    </div>
    <div class="mb-3">
        <label>Designation</label>
        <input type="text" name="designation" class="form-control" 
               value="{{ old('designation', $editMember->designation ?? '') }}">
    </div>
    <div class="mb-3">
        <label>Image(300 x 300 px)</label>
        <input type="file" name="image" class="form-control" id="imageInput">
        @if($editMember && $editMember->image)
            <img id="imagePreview" src="{{ asset('public/storage/'.$editMember->image) }}" width="100">
        @else
            <img id="imagePreview" style="display:none;" width="100">
        @endif
    </div>
    <button type="submit" class="btn btn-success">
        {{ $editMember ? 'Update Member' : 'Add Member' }}
    </button>
</form>


    <hr>

    <!-- Members Table -->
    <h4>Team Members</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Designation</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($members as $member)
            <tr>
                <td>
                    @if($member->image)
                        <img src="{{ asset('public/storage/'.$member->image) }}" width="80" class="rounded">
                    @endif
                </td>
                <td>{{ $member->name }}</td>
                <td>{{ $member->designation }}</td>
                <td>
                    <a href="{{ route('admin.team.editMember', $member->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('admin.team.deleteMember', $member->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this member?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Image Preview Script -->
<script>
    document.getElementById('imageInput')?.addEventListener('change', function(event) {
        let preview = document.getElementById('previewImage');
        let file = event.target.files[0];
        if (file) {
            let reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection
