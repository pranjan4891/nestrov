@extends('admin.layouts.master')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Property Enquiries</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Property Name</th>
                            <th>User Name</th>
                            <th>Email</th>
                            <th>Mobile</th>
                            <th>Message</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($enquiries as $key => $enquiry)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>
                                <strong>{{ $enquiry->property->title ?? 'N/A' }}</strong><br>
                                <small class="text-muted">ID: NESTROV{{ $enquiry->property_id }}</small>
                            </td>
                            <td>{{ $enquiry->name }}</td>
                            <td>{{ $enquiry->email }}</td>
                            <td>{{ trim(($enquiry->country_code ?? '') . ' ' . ($enquiry->mobile_no ?? '')) ?: 'N/A' }}</td>
                            <td>{{ Str::limit($enquiry->message, 50) }}</td>
                            <td>{{ $enquiry->created_at->format('d M, Y h:i A') }}</td>
                            <td>
                                <button type="button" class="btn btn-danger btn-sm" onclick="deleteEnquiry({{ $enquiry->id }})">
                                    <i class="fa fa-trash"></i> Delete
                                </button>

                                <form id="delete-form-{{ $enquiry->id }}" 
                                      action="{{ route('admin.property_enquiries.destroy', $enquiry->id) }}" 
                                      method="POST" style="display: none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">No enquiries found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function deleteEnquiry(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        })
    }

    // Success message display
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Deleted!',
            text: "{{ session('success') }}",
            timer: 3000,
            showConfirmButton: false
        });
    @endif
</script>
@endsection
