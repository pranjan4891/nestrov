@extends('admin.layouts.master')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0 text-primary fw-bold">Current Openings</h5>
        <a href="{{ route('admin.jobs.create') }}" class="btn btn-primary btn-sm">Add New Job</a>
    </div>
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Job Title</th>
                    <th>Type</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($jobs as $job)
                <tr>
                    <td class="fw-bold">{{ $job->title }}</td>
                    <td>{{ $job->job_type }}</td>
                    <td>{{ $job->location }}</td>
                    <td>
                        <button onclick="toggleJobStatus({{ $job->id }}, this)" 
                                class="btn btn-sm {{ $job->status ? 'btn-success' : 'btn-secondary' }}">
                            {{ $job->status ? 'Active' : 'Inactive' }}
                        </button>
                    </td>
                    <td class="text-center">
                        <a href="{{ route('admin.jobs.edit', $job->id) }}" class="btn btn-info btn-sm text-white"><i class="fa fa-edit"></i></a>
                        <button onclick="deleteJob({{ $job->id }})" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
                        
                        <form id="delete-form-{{ $job->id }}" action="{{ route('admin.jobs.destroy', $job->id) }}" method="POST" style="display:none;">
                            @csrf @method('DELETE')
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function toggleJobStatus(id, btn) {
    const toggleUrl = "{{ route('admin.jobs.toggle', ['id' => '__ID__']) }}".replace('__ID__', id);

    $.post(toggleUrl, {_token: "{{ csrf_token() }}"}, function(res) {
        if(res.success) {
            $(btn).toggleClass('btn-success btn-secondary');
            $(btn).text($(btn).text().trim() == 'Active' ? 'Inactive' : 'Active');
            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Status Updated', showConfirmButton: false, timer: 1500 });
        }
    });
}

function deleteJob(id) {
    Swal.fire({
        title: 'Move to Trash?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, Delete!'
    }).then((result) => {
        if (result.isConfirmed) { document.getElementById('delete-form-' + id).submit(); }
    });
}
</script>
@endsection
