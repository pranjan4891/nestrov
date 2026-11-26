@extends('admin.layouts.master')
@section('content')
<div class="container-fluid mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-white"><h5 class="mb-0 text-primary">Manage About Us Page</h5></div>
        <div class="card-body">
             @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <form action="{{ route('admin.about.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label>About Banner Title</label>
                        <input type="text" name="banner_title" class="form-control" value="{{ $about->banner_title ?? 'About Us' }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Main Banner Image</label>
                        @if(isset($about) && $about->banner_image)
                            <div class="mb-2">
                                <img src="{{ asset('public/storage/'.$about->banner_image) }}" class="d-block mb-1" width="150">
                                <div class="form-check mt-1">
                                    <input class="form-check-input" type="checkbox" name="remove_banner_image" value="1" id="removeBanner">
                                    <label class="form-check-label text-danger" for="removeBanner"><small>Remove Banner Image</small></label>
                                </div>
                            </div>
                        @endif
                        <input type="file" name="banner_image" class="form-control">
                    </div>

                    <div class="col-md-6 mb-3"> 
                        <label>Second Team Image</label>
                        @if(isset($about) && $about->team_image)
                            <div class="mb-2">
                                <img src="{{ asset('public/storage/'.$about->team_image) }}" class="d-block mb-1" width="150">
                                <div class="form-check mt-1">
                                    <input class="form-check-input" type="checkbox" name="remove_team_image" value="1" id="removeTeam">
                                    <label class="form-check-label text-danger" for="removeTeam"><small>Remove Team Image</small></label>
                                </div>
                            </div>
                        @endif
                        <input type="file" name="team_image" class="form-control">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary mt-3">Update About Page</button>
            </form>
        </div>
    </div>
</div>
@endsection