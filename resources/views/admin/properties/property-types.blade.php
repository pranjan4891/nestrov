@extends('admin.layouts.master')

@section('content')
<div class="container-fluid">
    <div class="row">

        <!-- FORM -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>{{ $editType ? 'Edit Property Type' : 'Add Property Type' }}</h5>
                </div>

                <form method="POST"
                      action="{{ $editType 
                        ? route('admin.property-types.update', $editType->id) 
                        : route('admin.property-types.store') }}">
                    @csrf

                    <div class="card-body">
                        <div class="form-group">
                            <label>Type Name</label>
                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   value="{{ old('name', $editType->name ?? '') }}"
                                   required>
                        </div>

                        <div class="form-group mt-2">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="1" {{ old('status', $editType->status ?? 1) == 1 ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('status', $editType->status ?? 1) == 0 ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button class="btn btn-primary">
                            {{ $editType ? 'Update' : 'Save' }}
                        </button>

                        @if($editType)
                            <a href="{{ route('admin.property-types.index') }}"
                               class="btn btn-secondary">
                                Cancel
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <!-- LIST -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5>Property Types</h5>
                </div>

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Status</th>
                            <th width="150">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($types as $type)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $type->name }}</td>
                            <td>
                                <span class="badge {{ $type->status ? 'bg-success' : 'bg-danger' }}">
                                    {{ $type->status ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.property-types.index', ['edit' => $type->id]) }}"
                                   class="btn btn-sm btn-info">Edit</a>

                                <form method="POST"
                                      action="{{ route('admin.property-types.destroy', $type->id) }}"
                                      style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger"
                                            onclick="return confirm('Delete this type?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach

                        @if($types->isEmpty())
                        <tr>
                            <td colspan="4" class="text-center">No records found</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection
