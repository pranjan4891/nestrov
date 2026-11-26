@extends('admin.layouts.master')
@section('content')
<div class="container">
    <div class="d-flex justify-content-between mb-3">
        <h2>Hero List</h2>
        <a href="{{ route('hero.create') }}" class="btn btn-primary">Add New</a>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Image</th>
                <th>Title</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($heroes as $hero)
            <tr>
                <td><img src="{{ asset('public/storage/' . $hero->background_image) }}" width="80"></td>
                <td>{!! $hero->title !!}</td>
                <td>
                    <a href="{{ route('hero.status', $hero->id) }}" class="btn btn-sm {{ $hero->status ? 'btn-success' : 'btn-secondary' }}">
                        {{ $hero->status ? 'Active' : 'Inactive' }}
                    </a>
                </td>
                <td>
                    <a href="{{ route('hero.edit', $hero->id) }}" class="btn btn-sm btn-info">Edit</a>
                    <form action="{{ route('hero.destroy', $hero->id) }}" method="POST" style="display:inline-block;">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection