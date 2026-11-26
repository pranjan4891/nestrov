@extends('admin.layouts.master')

@section('content')
<div class="container-fluid mt-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 text-primary"><i class="fa fa-briefcase me-2"></i> Manage Career Section</h5>
                    @if($career)
                        <span class="badge bg-success">Update Mode</span>
                    @else
                        <span class="badge bg-info">Initial Setup Mode</span>
                    @endif
                </div>
                
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('admin.career.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-12 mb-4">
                                <label class="fw-bold">Banner Image</label>
                                @if($career && $career->banner_image)
                                    <div class="mb-2">
                                        <img src="{{ asset('public/storage/'.$career->banner_image) }}" alt="Banner Image" class="img-fluid">
                                    </div>
                                @endif
                                <input type="file" name="banner_image" class="form-control">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">Hero Title</label>
                                <input type="text" name="hero_title" class="form-control" value="{{ $career->hero_title ?? 'CAREER' }}" required>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="fw-bold">Button Text</label>
                                <input type="text" name="btn_text" class="form-control" value="{{ $career->btn_text ?? 'JOB OPENING' }}">
                            </div>

                            <div class="col-md-3 mb-3">
                                <label class="fw-bold">Button Link</label>
                                <input type="text" name="btn_link" class="form-control" value="{{ $career->btn_link ?? '#' }}">
                            </div>

                            <div class="col-12"><hr></div>

                            <div class="col-md-12 mb-3">
                                <label class="fw-bold">Team Section Heading (Use &lt;br&gt; for new line)</label>
                                <textarea name="team_title" class="form-control" rows="2">{{ $career->team_title ?? '' }}</textarea>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">Offices Count</label>
                                <input type="text" name="office_count" class="form-control" value="{{ $career->office_count ?? '' }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="fw-bold">Employee Count</label>
                                <input type="text" name="employee_count" class="form-control" value="{{ $career->employee_count ?? '' }}">
                            </div>
                        </div>

                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary px-5">
                                <i class="fa fa-save me-1"></i> Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection