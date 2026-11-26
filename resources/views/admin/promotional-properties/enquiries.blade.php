@extends('admin.layouts.master')

@section('content')
<div class="container-fluid mt-4">
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center"><h4 class="mb-0">Promotional Property Enquiries</h4><a href="{{ route('admin.promotional_properties.index') }}" class="btn btn-secondary">Back to Properties</a></div>
        <div class="card-body"><div class="table-responsive"><table class="table table-striped align-middle"><thead><tr><th>#</th><th>Property</th><th>Slug</th><th>User Name</th><th>Phone</th><th>Email</th><th>Date</th></tr></thead><tbody>
        @forelse($enquiries as $enquiry)<tr><td>{{ $loop->iteration }}</td><td>{{ $enquiry->property_name ?: '—' }}</td><td><small>{{ $enquiry->property_slug }}</small></td><td>{{ $enquiry->user_name }}</td><td>{{ $enquiry->phone }}</td><td>{{ $enquiry->email }}</td><td>{{ $enquiry->created_at?->format('d M Y, h:i A') }}</td></tr>@empty<tr><td colspan="7" class="text-center">No enquiries found.</td></tr>@endforelse
        </tbody></table></div></div>
    </div>
</div>
@endsection
