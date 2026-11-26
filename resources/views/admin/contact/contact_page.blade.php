@extends('admin.layouts.master')
@section('content')
<div class="container-fluid mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-white"><h5 class="mb-0 text-primary">Manage Contact Page</h5></div>
        <div class="card-body">
              @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}</div>
                    @endif
            <form action="{{ route('admin.contact.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Banner Title</label>
                        <input type="text" name="banner_title" class="form-control" value="{{ $contact->banner_title ?? '' }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Banner Image</label>
                        <input type="file" name="banner_image" class="form-control">

                        @if($contact && $contact->banner_image)
                            <div class="mt-2">
                                <img src="{{ asset('public/storage/'.$contact->banner_image) }}" alt="Banner Image" class="img-fluid">
                            </div>
                        @endif
                    </div>

                    <div class="col-12"><hr><h5>Our Locations</h5></div>
                    <div class="col-md-4 mb-3">
                        <label>City 1 Name</label>
                        <input type="text" name="loc1_name" class="form-control" value="{{ $contact->loc1_name ?? '' }}">
                        <label class="mt-2">Address</label>
                        <textarea name="loc1_address" class="form-control">{{ $contact->loc1_address ?? '' }}</textarea>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>City 2 Name</label>
                        <input type="text" name="loc2_name" class="form-control" value="{{ $contact->loc2_name ?? '' }}">
                        <label class="mt-2">Address</label>
                        <textarea name="loc2_address" class="form-control">{{ $contact->loc2_address ?? '' }}</textarea>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>City 3 Name</label>
                        <input type="text" name="loc3_name" class="form-control" value="{{ $contact->loc3_name ?? '' }}">
                        <label class="mt-2">Address</label>
                        <textarea name="loc3_address" class="form-control">{{ $contact->loc3_address ?? '' }}</textarea>
                    </div>

                    <div class="col-12"><hr><h5>Get In Touch</h5></div>
                    <div class="col-md-12 mb-3">
                        <label>Description</label>
                        <textarea name="touch_desc" class="form-control">{{ $contact->touch_desc ?? '' }}</textarea>
                    </div>
                    <div class="col-md-4 mb-3"><label>Phone</label><input type="text" name="phone" class="form-control" value="{{ $contact->phone ?? '' }}"></div>
                    <div class="col-md-4 mb-3"><label>Email</label><input type="email" name="email" class="form-control" value="{{ $contact->email ?? '' }}"></div>
                    <div class="col-md-4 mb-3"><label>Main Office Address</label><input type="text" name="main_address" class="form-control" value="{{ $contact->main_address ?? '' }}"></div>
                </div>
                <button type="submit" class="btn btn-primary mt-3">Save Changes</button>
            </form>
        </div>
    </div>
</div>
@endsection