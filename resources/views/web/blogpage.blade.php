@extends('web.layout.master')

{{-- Dynamic SEO Tags --}}
@section('title', $blog->meta_title ?? $blog->title)
@push('meta')
    <meta name="description" content="{{ $blog->meta_description }}">
    <meta name="keywords" content="{{ $blog->meta_keywords }}">
@endpush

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
        height: 100%; /* Ensures cards are equal height */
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
        color: #333;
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
    .bannerbottomtext{
        margin-top:250px;
        font-size:40px;
        color:white;
        text-transform: uppercase;
        font-weight: bold;
    }

    /* Section Background */
    .blog-detail-section{
        background:#eeeeee;
        padding:60px 0;
    }

    /* Date Badge */
    .blog-date-badge{
        display:inline-block;
        padding:6px 18px;
        font-size:13px;
        border-radius:25px;
        background:#f7f7f7;
        border:1px solid #ddd;
        color:#666;
        margin-bottom:30px;
    }

    /* Paragraph Styling */
    .blog-detail-text{
        font-size:15px;
        line-height:1.9;
        color:#333;
        margin-bottom:28px;
        max-width:850px;
    }

    /* Image inside Detail Content */
    .blog-detail-text img {
        max-width: 100%;
        height: auto;
        border-radius: 10px;
        margin: 20px 0;
    }

    /* Make text centered container */
    .blog-detail-wrapper{
        max-width:900px;
        margin:auto;
    }
    .newsection{
        background-color:#eeeeee;
    }

    /* Responsive */
    @media(max-width:768px){
        .blog-detail-section{
            padding:40px 20px;
        }
        .bannerbottomtext {
            font-size: 28px;
            margin-top: 150px;
        }
        .blog-detail-text{
            font-size:14px;
        }
    }

    @media (max-width:768px){
        .blog-card{
            margin-bottom:25px;
        }
    }
</style>

<!-- Banner Section -->
<section class="about-hero-section" style="background-image: url('{{ asset('public/storage/'.$blog->image) }}'); background-size: cover; background-position: center; min-height: 500px;">
  <div class="about-hero-overlay"></div>
  <div class="about-hero-content container">
    <p class="bannerbottomtext">{{ $blog->title }}</p>
  </div>
</section>

<!-- Blog Content Section -->
<section class="blog-detail-section">
    <div class="container blog-detail-wrapper">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="blog-date-badge mb-0">
                <i class="fa fa-calendar-alt me-1"></i> {{ $blog->created_at->format('d M Y') }}
            </div>

            <div class="dropdown">
                <button class="btn btn-light btn-sm border rounded-pill px-3 shadow-sm" type="button" id="shareMenu" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-share-alt me-1"></i> Share
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0" aria-labelledby="shareMenu">
                    <li>
                        <a class="dropdown-item" href="https://api.whatsapp.com/send?text={{ urlencode($blog->title . ' ' . route('blog.detail', $blog->slug)) }}" target="_blank">
                            <i class="fab fa-whatsapp text-success me-2"></i> WhatsApp
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('blog.detail', $blog->slug)) }}" target="_blank">
                            <i class="fab fa-facebook text-primary me-2"></i> Facebook
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="https://x.com/intent/post?url={{ urlencode(route('blog.detail', $blog->slug)) }}&text={{ urlencode($blog->title) }}" target="_blank">
                            <i class="fa-brands fa-x-twitter text-dark me-2"></i> X
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item" href="javascript:void(0);" onclick="navigator.clipboard.writeText(window.location.href); alert('Link Copied!')">
                            <i class="fas fa-link text-secondary me-2"></i> Copy Link
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="blog-detail-text">
            {{-- CKEditor content rendering --}}
            {!! $blog->long_description !!}
        </div>
    </div>
</section>

<!-- Related Articles Section -->
<section class="newsection py-5">
    <div class="container">
        <h3 class="text-center pb-5 text-danger fw-bold">Related Articles</h3>
        <div class="row g-4">
            
            @forelse($related_blogs as $related)
                <div class="col-lg-4 col-md-6">
                    <div class="blog-card">
                        <img src="{{ asset('public/storage/'.$related->image) }}" alt="{{ $related->title }}">

                        <div class="blog-title">
                            {{ Str::limit($related->title, 50) }}
                        </div>

                        <div class="blog-desc">
                            {{ Str::limit($related->short_description, 110) }}
                        </div>

                        <div class="blog-footer">
                            <a href="{{ route('blog.detail', $related->slug) }}">
                                <button class="learn-btn">Learn More</button>
                            </a>
                            <div class="blog-date">{{ $related->created_at->format('d M Y') }}</div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p class="text-muted">No related articles found.</p>
                </div>
            @endforelse

        </div>
    </div>
</section>

@endsection
