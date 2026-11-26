@extends('admin.layouts.master')

@section('content')
<div class="container">
    <h2>Manage Partners</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
@if($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

    <!-- Add New Partner Form -->
    <form action="{{ route('admin.partners.save') }}" method="POST" enctype="multipart/form-data" class="mb-4">
        @csrf

        <div class="mb-3">
            <label>Logo</label>
            <input type="file" name="logo" class="form-control" id="logoInput" required>
        </div>

        <!-- Instant Preview -->
        <div class="mb-3">
            <img id="logoPreview" src="" alt="Logo Preview" width="150" style="display:none; margin-top:10px;">
        </div>

        <div class="mb-3">
            <label>Alt Text</label>
            <input type="text" name="alt_text" class="form-control" placeholder="Enter alt text">
        </div>

        <button type="submit" class="btn btn-primary">Add Partner</button>
    </form>

    <!-- Table of Partners -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Logo</th>
                <th>Alt Text</th>
                <th>Active</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($partners as $partner)
                <tr>
                    <td><img src="{{ asset('public/storage/'.$partner->logo) }}" width="100" alt="{{ $partner->alt_text }}"></td>
                    <td>{{ $partner->alt_text }}</td>
                    <td>
                        <form action="{{ route('admin.partners.toggle', $partner->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-sm {{ $partner->is_active ? 'btn-success' : 'btn-secondary' }}">
                                {{ $partner->is_active ? 'Active' : 'Inactive' }}
                            </button>
                        </form>
                    </td>
                    <td>
                        <form action="{{ route('admin.partners.destroy', $partner->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
    // Instant image preview
    const logoInput = document.getElementById('logoInput');
    const logoPreview = document.getElementById('logoPreview');

    logoInput.addEventListener('change', function(){
        const [file] = this.files;
        if(file){
            logoPreview.src = URL.createObjectURL(file);
            logoPreview.style.display = 'block';
        } else {
            logoPreview.style.display = 'none';
        }
    });
</script>
@endsection
