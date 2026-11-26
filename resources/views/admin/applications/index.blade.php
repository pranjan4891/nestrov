@extends('admin.layouts.master')

@section('content')
<div class="container-fluid mt-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 text-primary fw-bold"><i class="fas fa-users me-2"></i> Job Applications</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Candidate</th>
                            <th>Applied For</th>
                            <th>Contact</th>
                            <th>Applied On</th>
                            <th>Resume</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($applications as $item)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold">{{ $item->name }}</div>
                                <small class="text-muted">Applied on {{ $item->created_at->format('d M, Y') }}</small>
                            </td>
                            <td>
                                <span class="badge bg-info text-dark">
                                    {{ $item->jobOpening->title ?? 'N/A' }}
                                </span>
                            </td>
                            <td>
                                <div><i class="fa fa-envelope small"></i> {{ $item->email }}</div>
                                <div><i class="fa fa-phone small"></i> {{ $item->phone }}</div>
                            </td>
                            <td>{{ $item->created_at->format('d M, Y h:i A') }}</td>
                            <td>
                                <a href="{{ asset('public/storage/'.$item->resume) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="fa fa-eye"></i> View
                                </a>
                                <a href="{{ route('admin.applications.download', $item->id) }}" class="btn btn-sm btn-outline-success">
                                    <i class="fa fa-download"></i>
                                </a>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-danger btn-sm" onclick="deleteApplication({{ $item->id }})">
                                    <i class="fa fa-trash"></i>
                                </button>
                                <form id="delete-form-{{ $item->id }}" action="{{ route('admin.applications.destroy', $item->id) }}" method="POST" style="display:none;">
                                    @csrf @method('DELETE')
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">No applications received yet.</td>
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
    function deleteApplication(id) {
        Swal.fire({
            title: 'Move to Trash?',
            text: "Candidate's application will be hidden.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Yes, move it!'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        })
    }
</script>
@endsection