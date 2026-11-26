@extends('admin.layouts.master')

@section('content')
<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 text-primary fw-bold">
                        <i class="fa fa-envelope me-2"></i> Contact Messages
                    </h5>
                </div>
                <div class="card-body p-0">
                    
                    @if(session('success'))
                        <div class="alert alert-success m-3 border-0 shadow-sm">{{ session('success') }}</div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Date</th>
                                    <th>Full Name</th>
                                    <th>Email</th>
                                    <th>Message Preview</th>
                                    <th>Time</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($contacts as $item)
                                <tr>
                                    <td class="ps-4 text-muted">{{ $item->created_at->format('d M, Y') }}</td>
                                    <td class="fw-bold">{{ $item->first_name }} {{ $item->last_name }}</td>
                                    <td>{{ $item->email }}</td>
                                    <td><span class="text-truncate d-inline-block" style="max-width: 250px;">{{ $item->message }}</span></td>
                                    <td>{{ $item->created_at->format('h:i A') }}</td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="deleteEnquiry({{ $item->id }})">
                                            <i class="fa fa-trash"></i>
                                        </button>

                                        <form id="delete-form-{{ $item->id }}" 
                                              action="{{ route('admin.contacts.destroy', $item->id) }}" 
                                              method="POST" style="display: none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">No messages found in your inbox.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function deleteEnquiry(id) {
        Swal.fire({
            title: 'Move to Trash?',
            text: "You can restore this message later if needed.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, move to trash!'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        })
    }
</script>
@endsection