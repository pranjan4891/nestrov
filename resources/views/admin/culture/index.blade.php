@extends('admin.layouts.master')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between mb-4">
        <h4>Culture Images</h4>
        <a href="{{ route('admin.culture.create') }}" class="btn btn-primary">Add New Image</a>
    </div>

    <table class="table table-bordered bg-white">
        <thead>
            <tr>
                <th>Preview</th>
                <th>Title</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cultures as $item)
            <tr>
                <td><img src="{{ asset('public/storage/' . $item->image) }}" width="60" class="rounded" alt="Culture Image"></td>
                <td>{{ $item->title ?? 'N/A' }}</td>
                <td>
                    <form action="{{ route('admin.culture.destroy', $item->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Delete karein?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection