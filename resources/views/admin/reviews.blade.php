@extends('admin.layouts.master')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Manage Reviews</h1>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Add/Edit Form --}}
    <div class="card mb-4">
        <div class="card-header">{{ $editReview ? 'Edit Review' : 'Add Review' }}</div>
        <div class="card-body">
            <form action="{{ $editReview ? route('admin.reviews.update', $editReview->id) : route('admin.reviews.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @if($editReview)
                    @method('PUT')
                @endif

                <div class="mb-3">
                    <label for="name" class="form-label">Reviewer Name</label>
                    <input type="text" name="name" class="form-control" id="name" value="{{ $editReview->name ?? '' }}" required>
                </div>

                <div class="mb-3">
                    <label for="message" class="form-label">Message</label>
                    <textarea name="message" class="form-control" id="message" rows="3" required>{{ $editReview->message ?? '' }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="rating" class="form-label">Rating</label>
                    <input type="number" name="rating" class="form-control" step="0.1" min="0" max="5" value="{{ $editReview->rating ?? '' }}" required>
                </div>

               <div class="mb-3">
    <label for="avatar" class="form-label">Avatar</label>
    <input type="file" name="avatar" class="form-control" id="avatarInput">
    
    {{-- Show existing avatar if editing --}}
    <img id="avatarPreview" 
         src="{{ isset($editReview) && $editReview->avatar ? asset('public/storage/'.$editReview->avatar) : '' }}" 
         width="80" class="mt-2" 
         style="{{ isset($editReview) && $editReview->avatar ? '' : 'display:none;' }}">
</div>


                <button type="submit" class="btn btn-primary">{{ $editReview ? 'Update Review' : 'Add Review' }}</button>
                @if($editReview)
                    <a href="{{ route('admin.reviews.index') }}" class="btn btn-secondary">Cancel</a>
                @endif
            </form>
        </div>
    </div>

    {{-- Table of Reviews --}}
    <div class="card">
        <div class="card-header">All Reviews</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Message</th>
                        <th>Rating</th>
                        <th>Avatar</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reviews as $review)
                        <tr>
                            <td>{{ $review->name }}</td>
                            <td>{{ $review->message }}</td>
                            <td>{{ $review->rating }}</td>
                            <td>
                                @if($review->avatar)
                                    <img src="{{ asset('public/storage/'.$review->avatar) }}" width="50">
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.reviews.edit', $review->id) }}" class="btn btn-sm btn-info">Edit</a>
                                <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" type="submit" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.getElementById('avatarInput').addEventListener('change', function(event){
    const [file] = event.target.files;
    const preview = document.getElementById('avatarPreview');
    if(file){
        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';
    } else {
        preview.src = '';
        preview.style.display = 'none';
    }
});
</script>

@endsection
