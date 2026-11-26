@extends('admin.layouts.master')

@section('title', 'Dashboard')


@section('content')
    <!-- Dashboard content here -->
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Dashboard</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <!-- Box Examples -->
                  <div class="col-lg-3 col-6">
            <div class="small-box text-bg-primary">
                <div class="inner">
                    <h3>5</h3>
                    <p>Total Enquiries</p>
                </div>
                <a href="#" class="small-box-footer">
                    More info <i class="fa-solid fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

         <div class="col-lg-3 col-6">
            <div class="small-box text-bg-warning">
                <div class="inner">
                    <h3>5</h3>
                    <p>Total Contact Requests</p>
                </div>
                <a href="4" class="small-box-footer">
                    More info <i class="fa-solid fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

         <div class="col-lg-3 col-6">
    <div class="small-box text-bg-success">
        <div class="inner">
            <h3>4</h3>
            <p>Total Subscribers</p>
        </div>
        <a href="#" class="small-box-footer">
            More info <i class="fa-solid fa-arrow-circle-right"></i>
        </a>
    </div>
</div>


         <div class="col-lg-3 col-6">
            <div class="small-box text-bg-danger">
                <div class="inner">
                    <h3>7</h3>
                    <p>Total Business Requests</p>
                </div>
                <a href="" class="small-box-footer">
                    More info <i class="fa-solid fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

     
                <!-- Add other boxes here -->
            </div>
        </div>
    </div>
@endsection
