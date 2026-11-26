@extends('web.layout.master')

@section('title', 'Bloglist')

@section('content')
<style>
    /* Breadcrumb */
.blog-breadcrumb{
    text-align:center;
    font-weight:600;
    margin-top:40px;
    margin-bottom:40px;
    letter-spacing:0.5px;
}

.blog-breadcrumb span{
    margin:0 10px;
    color:#777;
}

/* Card Design */
.blog-card{
    background:#fff;
    border-radius:20px;
    padding:18px;
    box-shadow:0 8px 25px rgba(0,0,0,0.08);
    transition:0.3s ease;
}

.blog-card:hover{
    transform:translateY(-5px);
}

.blog-card img{
    width:100%;
    border-radius:18px;
    height:240px;
    object-fit:cover;
}

.blog-title{
    font-weight:700;
    font-size:18px;
    margin-top:15px;
}

.blog-desc{
    font-size:14px;
    color:#777;
    margin-top:10px;
    line-height:1.6;
}

/* Footer Section */
.blog-footer{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-top:15px;
}

/* Button Style */
.learn-btn{
    border:1.5px solid red;
    color:red;
    padding:6px 18px;
    border-radius:25px;
    font-weight:600;
    font-size:14px;
    background:transparent;
    transition:0.3s;
}

.learn-btn:hover{
    background:red;
    color:#fff;
}

.blog-date{
    font-size:13px;
    color:#888;
}

/* Responsive */
@media (max-width:768px){
    .blog-card{
        margin-bottom:25px;
    }
}
</style>
<!-- banner section start  -->
<section class="about-hero-section" 
         @if($banner && $banner->image) 
            style="background-image: url('{{ asset('public/storage/'.$banner->image) }}'); background-size: cover; background-position: center; min-height: 400px; position: relative;"
         @else
            style="background-color: #333; min-height: 400px; position: relative;" 
         @endif>
         
  <div class="about-hero-overlay"></div>
  
  <div class="about-hero-content container text-center">
    <h1>{{ $banner->title ?? 'BLOGS' }}</h1>
  </div>
</section>
<!-- banner section end  -->
<!-- first section start  -->
<div class="container">

    <!-- Breadcrumb -->
    <div class="blog-breadcrumb">
        Home <span>></span> Blog
    </div>

    <div class="row g-4 pb-5">
    @foreach($blogs as $item)
    <div class="col-lg-4 col-md-6">
        <div class="blog-card">
            <img src="{{ asset('public/storage/'.$item->image) }}" alt="{{ $item->title }}">
            <div class="blog-title">{{ $item->title }}</div>
            <div class="blog-desc">{{ Str::limit($item->short_description, 120) }}</div>
            <div class="blog-footer">
                <a href="{{ route('blog.detail', $item->slug) }}">
                    <button class="learn-btn">Learn More</button>
                </a>
                <div class="blog-date">{{ $item->created_at->format('d M Y') }}</div>
            </div>
        </div>
    </div>
    @endforeach
</div>

    {{-- <div class="row g-4 pb-5" >

        <!-- Card 1 -->
        <div class="col-lg-4 col-md-6">
            <div class="blog-card">
                <img src="https://images.unsplash.com/photo-1568605114967-8130f3a36994" alt="Building">

                <div class="blog-title">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit
                </div>

                <div class="blog-desc">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Lorem ipsum dolor sit amet consectetur adipiscing elit.
                </div>

                <div class="blog-footer">
                    <a href="{{ route('blog.index') }}"><button class="learn-btn">Learn More</button></a>
                    <div class="blog-date">12 Jan 2026</div>
                </div>

            </div>
        </div>

        <!-- Card 2 -->
        <div class="col-lg-4 col-md-6">
            <div class="blog-card">
                <img src="https://images.unsplash.com/photo-1568605114967-8130f3a36994" alt="Building">

                <div class="blog-title">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit
                </div>

                <div class="blog-desc">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Lorem ipsum dolor sit amet consectetur adipiscing elit.
                </div>

                <div class="blog-footer">
                    <button class="learn-btn">Learn More</button>
                    <div class="blog-date">12 Jan 2026</div>
                </div>

            </div>
        </div>

        <!-- Card 3 -->
        <div class="col-lg-4 col-md-6">
            <div class="blog-card">
                <img src="https://images.unsplash.com/photo-1568605114967-8130f3a36994" alt="Building">

                <div class="blog-title">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit
                </div>

                <div class="blog-desc">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Lorem ipsum dolor sit amet consectetur adipiscing elit.
                </div>

                <div class="blog-footer">
                    <button class="learn-btn">Learn More</button>
                    <div class="blog-date">12 Jan 2026</div>
                </div>

            </div>
        </div>

        <!-- Card 1 -->
        <div class="col-lg-4 col-md-6">
            <div class="blog-card">
                <img src="https://images.unsplash.com/photo-1568605114967-8130f3a36994" alt="Building">

                <div class="blog-title">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit
                </div>

                <div class="blog-desc">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Lorem ipsum dolor sit amet consectetur adipiscing elit.
                </div>

                <div class="blog-footer">
                    <button class="learn-btn">Learn More</button>
                    <div class="blog-date">12 Jan 2026</div>
                </div>

            </div>
        </div>

        <!-- Card 2 -->
        <div class="col-lg-4 col-md-6">
            <div class="blog-card">
                <img src="https://images.unsplash.com/photo-1568605114967-8130f3a36994" alt="Building">

                <div class="blog-title">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit
                </div>

                <div class="blog-desc">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Lorem ipsum dolor sit amet consectetur adipiscing elit.
                </div>

                <div class="blog-footer">
                    <button class="learn-btn">Learn More</button>
                    <div class="blog-date">12 Jan 2026</div>
                </div>

            </div>
        </div>

        <!-- Card 3 -->
        <div class="col-lg-4 col-md-6">
            <div class="blog-card">
                <img src="https://images.unsplash.com/photo-1568605114967-8130f3a36994" alt="Building">

                <div class="blog-title">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit
                </div>

                <div class="blog-desc">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Lorem ipsum dolor sit amet consectetur adipiscing elit.
                </div>

                <div class="blog-footer">
                    <button class="learn-btn">Learn More</button>
                    <div class="blog-date">12 Jan 2026</div>
                </div>

            </div>
        </div>

    </div> --}}
</div>
<!-- first section end  -->
@endsection
