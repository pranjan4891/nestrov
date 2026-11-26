@extends('admin.layouts.master')

@section('content')
<div class="container">
    <h2>Manage "Choose Us" Section</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Determine if we are editing --}}
    @php $isEdit = isset($editItem); @endphp

    {{-- Form for create/edit --}}
    <div class="card mb-4 p-3">
        <h4>{{ $isEdit ? 'Edit Item' : 'Add New Item' }}</h4>

        <form action="{{ $isEdit ? route('admin.chooseus.update', $editItem->id) : route('admin.chooseus.store') }}"
              method="POST" enctype="multipart/form-data">
            @csrf
            @if($isEdit)
                @method('POST') {{-- can switch to PUT if you want --}}
            @endif

            <div class="mb-3">
                <label>Title</label>
                <input type="text" name="title" class="form-control"
                       value="{{ old('title', $editItem->title ?? '') }}" required>
            </div>

            <div class="mb-3">
                <label>Description</label>
                <textarea name="description" class="form-control ckeditor">{{ old('description', $editItem->description ?? '') }}</textarea>
            </div>

            <div class="mb-3">
                <label>Image</label>
                <input type="file" name="image" class="form-control" id="imageInput">
                <div class="mt-2">
                    <img id="imagePreview" width="200"
                         src="{{ $isEdit && $editItem->image ? asset('public/storage/'.$editItem->image) : '' }}"
                         style="{{ $isEdit && $editItem->image ? '' : 'display:none;' }}">
                </div>
            </div>

            <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Update' : 'Create' }}</button>
            @if($isEdit)
                <a href="{{ route('admin.chooseus.index') }}" class="btn btn-secondary">Cancel</a>
            @endif
        </form>
    </div>

    {{-- Table listing all items --}}
    <div class="card p-3">
        <h4>All Items</h4>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            @if($item->image)
                                <img src="{{ asset('public/storage/'.$item->image) }}" width="100">
                            @endif
                        </td>
                        <td>{{ $item->title }}</td>
                        <td>{!! nl2br($item->description) !!}</td>
                        <td>
                            <a href="{{ route('admin.chooseus.form', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('admin.chooseus.destroy', $item->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">No items found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>



<script>
    // Initialize CKEditor
    CKEDITOR.replaceAll('ckeditor');

    // Instant image preview
    const input = document.getElementById('imageInput');
    const preview = document.getElementById('imagePreview');

    input.addEventListener('change', function() {
        const file = this.files[0];
        if(file){
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        }
    });
</script>

@endsection
