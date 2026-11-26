@extends('admin.layouts.master')
@section('title', 'Manage Properties')

@section('content')
<div class="container-fluid px-4 py-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0 text-dark fw-bold">Manage Properties</h4>
        <a href="{{ route('admin.properties.create') }}" class="btn btn-primary fw-semibold">
            <i class="fas fa-plus me-1"></i> Add New Property
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center px-3" width="5%">#</th>
                            <th>Title</th>
                            <th>Listing Status</th>
                            <th>Price</th>
                            <th class="text-center">Visibility</th>
                            <th class="text-center" width="15%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($properties as $property)
                            <tr>
                                <td class="text-center px-3 text-muted">{{ $loop->iteration }}</td>
                                <td class="fw-semibold text-dark">{{ $property->title }}</td>
                                <td>
                                    <span class="badge bg-info text-white px-2 py-1">
                                        {{ strtoupper(str_replace('-', ' ', $property->listing_status)) }}
                                    </span>
                                </td>
                                <td class="text-muted">{{ $property->price ? 'AED '.$property->price : '-' }}</td>
                                <td class="text-center">
                                    <form method="POST" action="{{ route('admin.properties.toggleStatus', $property->id) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-sm {{ $property->is_active ? 'btn-success-subtle text-success' : 'btn-danger-subtle text-danger' }} rounded-pill px-3">
                                            {{ $property->is_active ? 'Active' : 'Inactive' }}
                                        </button>
                                    </form>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('admin.properties.edit', $property->id) }}" class="btn btn-sm btn-outline-primary px-3">
                                            Edit
                                        </a>
                                        <form action="{{ route('admin.properties.delete', $property->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this property?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger px-3">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">No properties found. Click "Add New Property" to get started.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection