@extends('admin.layouts.master')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Milestones Section Settings</h5>
                    <i class="fas fa-flag-checkered"></i>
                </div>
                
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('admin.milestones.save') }}" method="POST">
                        @csrf

                        <div class="row mb-4">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Section Title</label>
                                <input type="text" name="title" class="form-control" placeholder="e.g. Our Achievements"
                                       value="{{ old('title', $milestone->title ?? '') }}">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Section Description</label>
                                <textarea name="description" class="form-control" rows="2" placeholder="Brief intro text...">{{ old('description', $milestone->description ?? '') }}</textarea>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="row g-4">
                            @php
                                $items = [
                                    1 => 'Milestone 1',
                                    2 => 'Milestone 2',
                                    3 => 'Milestone 3',
                                    4 => 'Milestone Optional'
                                ];
                            @endphp

                            @foreach($items as $i => $label)
                            <div class="col-md-6">
                                <div class="p-3 border rounded bg-light">
                                    <h6 class="text-primary mb-3"><i class="fas fa-star me-2"></i>{{ $label }}</h6>
                                    <div class="row g-2">
                                        <div class="col-4">
                                            <label class="small text-muted">Number</label>
                                            <input type="number" name="number{{$i}}" class="form-control" 
                                                   value="{{ old('number'.$i, $milestone->{'number'.$i} ?? '') }}" placeholder="">
                                        </div>
                                        <div class="col-8">
                                            <label class="small text-muted">Label Text</label>
                                            <input type="text" name="text{{$i}}" class="form-control" 
                                                   value="{{ old('text'.$i, $milestone->{'text'.$i} ?? '') }}" placeholder="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <div class="mt-4 pt-3 border-top d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-2"></i> Save All Milestones
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection