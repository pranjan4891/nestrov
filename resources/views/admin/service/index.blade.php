@extends('admin.layouts.master')
@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center bg-white">
        <h6 class="mb-0 text-primary">Manage Services</h6>
        <a href="{{ route('admin.services.create') }}" class="btn btn-primary btn-sm">Add New</a>
    </div>
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($services as $s)
                <tr>
                    <td><img src="{{ asset('public/storage/'.$s->image) }}" width="50" class="rounded"></td>
                    <td>{{ $s->title }}</td>
                   <td>
    <button type="button" 
            onclick="toggleStatus({{ $s->id }}, this)" 
            class="btn btn-sm {{ $s->status ? 'btn-success' : 'btn-secondary' }}">
        {{ $s->status ? 'Active' : 'Inactive' }}
    </button>
</td>
                    <td>
                        <a href="{{ route('admin.services.edit', $s->id) }}" class="btn btn-info btn-sm text-white"><i class="fa fa-edit"></i></a>
                        <form action="{{ route('admin.services.destroy', $s->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Move to trash?')"><i class="fa fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection

<script>
function toggleStatus(id, btn) {
    let $btn = $(btn); // Button ko jQuery object mein convert kiya
    const toggleUrl = "{{ route('admin.services.toggle', ['id' => '__ID__']) }}".replace('__ID__', id);

    $.ajax({
        url: toggleUrl,
        type: "POST",
        data: {
            _token: "{{ csrf_token() }}"
        },
        success: function(res) {
            if (res.success) {
                // UI Update: Status toggle check karein
                if ($btn.hasClass('btn-success')) {
                    // Active -> Inactive
                    $btn.removeClass('btn-success').addClass('btn-secondary').text('Inactive');
                } else {
                    // Inactive -> Active
                    $btn.removeClass('btn-secondary').addClass('btn-success').text('Active');
                }

                // Chhota sa premium toast message
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true
                });

                Toast.fire({
                    icon: 'success',
                    title: 'Status updated successfully'
                });
            }
        },
        error: function() {
            Swal.fire('Error!', 'Something went wrong.', 'error');
        }
    });
}
</script>
