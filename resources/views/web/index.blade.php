@extends('web.layout.master')

@section('title', 'Home')

@section('content')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>





<style>
  .modal
  {
    opacity: 4;
    z-index: 99999;
  }
  .nav-tabs {
    --bs-nav-tabs-border-color: transparent;
}
  
  </style>
  <!-- Hero Section start-->
<!-- Main Swiper Container -->
<div class="swiper hero-swiper">
    <div class="swiper-wrapper">
        
        <!-- Loop through your Laravel collection -->
        @foreach($heroes as $hero)
            <div class="swiper-slide">
                <!-- Your original section goes inside the slide -->
                <section class="hero-section" 
                         style="background: url('{{ asset('public/storage/heroes/' . basename($hero->background_image)) }}') no-repeat center center/cover;">
                    <div class="hero-overlay"></div>
                    <div class="hero-content">
                        <h1>{!! $hero->title !!}</h1>
                        <p>{!! $hero->description !!}</p>
                    </div>

                    <div class="hero-btn-wrapper">
                         <a href="#" class="hero-btn" onclick="openModal()">Find Property</a>
                    </div>
                </section>
            </div>
        @endforeach
        
    </div>
    
    <!-- Optional: Add Navigation Arrows & Pagination Dots -->
    <div class="swiper-button-next"></div>
    <div class="swiper-button-prev"></div>
    <div class="swiper-pagination"></div>
</div>


 <!-- Hero Section end-->
{{-- 
<section class="elite-section py-5">
  <div class="container">

    <!-- Top Trending -->
    <div class="text-center mb-5">
      <h6 class="elite-trending">Trending <i class="ms-2 fa fa-fire"></i></h6>
    </div>

    <div class="row align-items-start pt-4">

      <!-- LEFT SIDE BIG IMAGE -->
      <div class="col-lg-5">
        <div class="elite-card">
          <img src="https://images.unsplash.com/photo-1618221195710-dd6b41faaea6"
               class="img-fluid" alt="villa">

          <div class="elite-info">
            <h5>The Azure Villa <span>– Beverly Hills, California</span></h5>

            <div class="elite-features">
              <span>Infinity pool</span>
              <span>Chef’s kitchen</span>
              <span>Private gym</span>
              <span>Master suite</span>
              <span>3-car garage</span>
            </div>

            <div class="elite-bottom d-flex justify-content-between align-items-center mt-3">
              <div class="elite-price">AED 1.2 Mn</div>
              <div class="elite-meta">
                <span>6 Beds</span>
                <span>7 Baths</span>
              </div>
            </div>

          </div>
        </div>
      </div>

      <!-- RIGHT SIDE CONTENT -->
      <div class="col-lg-7 d-flex flex-column justify-content-between">

        <!-- Heading -->
        <div>
          <h2 class="elite-title">
            Unlock the Door <br> to Elite Living
          </h2>

          <p class="elite-desc mt-4">
            Step into a world where sophistication meets exclusivity. At Tien, we don’t
            just sell homes—we open doors to a refined lifestyle reserved for the few.
            Our handpicked portfolio features
          </p>
        </div>

        <!-- Bottom Images -->
        <div class="row g-4 mt-4">
          <div class="col-6">
            <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c"
                 class="img-fluid elite-small-img" alt="">
          </div>
          <div class="col-6">
            <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c"
                 class="img-fluid elite-small-img" alt="">
          </div>
        </div>

      </div>

    </div>
  </div>
</section>

<!-- trending section end  --> --}}

@if($trending && $trending->property)
<section class="elite-section py-5">
    <div class="container">

        <div class="text-center mb-5">
            <h6 class="elite-trending">Trending <i class="ms-2 fa fa-fire"></i></h6>
        </div>

        <div class="row align-items-start pt-4">

            <div class="col-lg-5">
                <div class="elite-card">
                    @php
                        // Primary image ya fir pehli image gallery se
                        $mainImage = $trending->property->images->first() 
                                     ? asset('public/storage/' . $trending->property->images->first()->image_path) 
                                     : asset('assets/images/placeholder.jpg');
                    @endphp
                    
                    <a href="{{ route('properties.show', $trending->property->slug) }}">
                        <img src="{{ $mainImage }}" class="img-fluid" alt="{{ $trending->property->title }}">
                    </a>

                    <div class="elite-info">
                        <h5>
                            {{ $trending->property->title }} 
                            <span>– {{ $trending->property->location->name ?? 'Dubai' }}</span>
                        </h5>

                        <div class="elite-features">
                            {{-- Sirf 5 features dikhane ke liye --}}
                            @foreach($trending->property->features->take(5) as $feature)
                                <span>{{ $feature->name }}</span>
                            @endforeach
                        </div>

                        <div class="elite-bottom d-flex justify-content-between align-items-center mt-3">
                            <div class="elite-price">AED {{ number_format($trending->property->price) }} Mn</div>
                            <div class="elite-meta">
                                <span>{{ $trending->property->bedrooms }} Beds</span>
                                <span>{{ $trending->property->bathrooms }} Baths</span>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-lg-7 d-flex flex-column justify-content-between">

                <div>
                    <h2 class="elite-title">
                        {!! nl2br(e($trending->title)) !!}
                    </h2>

                    <p class="elite-desc mt-4">
                        {{ $trending->description }}
                    </p>
                </div>

                <div class="row g-4 mt-4">
                    @foreach($trending->property->images->skip(1)->take(2) as $subImage)
                        <div class="col-6">
                            <img src="{{ asset('public/storage/' . $subImage->image_path) }}"
                                 class="img-fluid elite-small-img" style="height: 200px; object-fit: cover; width: 100%;" alt="Property Detail">
                        </div>
                    @endforeach
                </div>

            </div>

        </div>
    </div>
</section>
@endif



<section class="property-section">
  <h2 class="property-heading text-center">Explore Your Properties</h2>

  @php
      // 1. Apna desired order yahan define karein
      $order = ['Apartment', 'Villa', 'Plot'];
      
      // 2. Collection ko sort karein order ke hisaab se
      $sortedTypes = $propertyTypes->sortBy(function($type) use ($order) {
          $pos = array_search($type->name, $order);
          // Agar order array mein nahi hai (jaise Penthouse), toh use aakhir (999) mein bhej do
          return $pos === false ? 999 : $pos;
      })->values(); // values() lagana zaroori hai taaki keys reset ho jayein (0, 1, 2) aur $key === 0 properly work kare active tab ke liye
  @endphp

  <!-- Tabs -->
  <ul class="nav nav-tabs justify-content-center property-tabs mb-4"
      id="propertyTabs"
      role="tablist">

    <!-- Yahan loop variable ko $sortedTypes kar diya hai -->
    @foreach($sortedTypes as $key => $type)
      <li class="nav-item" role="presentation">
        <button
          class="nav-link {{ $key === 0 ? 'active' : '' }}"
          id="tab-{{ $type->id }}"
          data-bs-toggle="tab"
          data-bs-target="#type-{{ $type->id }}"
          type="button"
          role="tab"
          aria-controls="type-{{ $type->id }}"
          aria-selected="{{ $key === 0 ? 'true' : 'false' }}">
          {{ ucfirst($type->name) }}
        </button>
      </li>
    @endforeach

  </ul>

  <!-- Tab Content -->
  <div class="tab-content" id="propertyTabsContent">

    <!-- Yahan bhi loop variable ko $sortedTypes kar diya hai -->
    @foreach($sortedTypes as $key => $type)
      <div
        class="tab-pane fade {{ $key === 0 ? 'show active' : '' }}"
        id="type-{{ $type->id }}"
        role="tabpanel"
        aria-labelledby="tab-{{ $type->id }}">

        <div class="container">

          <h4 class="recommend-text">Recommend</h4>

          <div class="row">
            @forelse($type->properties as $property)
              <div class="col-md-4 mb-4">
                <div class="property-card">

                  @if($property->primaryImage)
                    <img
                      src="{{ asset('public/storage/'.$property->primaryImage->image_path) }}"
                      class="img-fluid"
                      alt="{{ $property->title }}">
                  @endif

                  <div class="property-overlay">
                    <div class="property-meta">
                      <span>
                        <i class="fa fa-map-marker"></i>
                        {{ $property->location->name ?? '' }}
                      </span>
                      <a href="{{ route('properties.show', $property->slug) }}">
                        <span class="details-btn">See details</span>
                      </a>
                    </div>

                    <h5 class="property-title">{{ $property->title }}</h5>
                    <div class="property-price">
                                @php 
                                    $symbol = $property->country?->currency_symbol ?? 'AED'; 
                                @endphp
                                {{ $symbol }} {{ number_format($property->price) }} @if($symbol == 'AED') Mn @endif
                            </div>

                    <div class="property-info">
                      <span>{{ $property->area }} m²</span>
                      <span>{{ $property->bedrooms }} bedrooms</span>
                      <span>{{ $property->bathrooms }} bathrooms</span>
                    </div>
                  </div>

                </div>
              </div>
            @empty
              <p class="text-center">No properties found.</p>
            @endforelse
          </div>

          <div class="text-center mt-3">
            <a
              href="{{ route('property', ['type' => $type->id]) }}"
              class="see-all-btn text-decoration-none">
              SEE ALL
            </a>
          </div>

        </div>
      </div>
    @endforeach

  </div>
</section>

<!-- your porperty section end  -->
<!-- about us section start  -->
<div class="aboutus-wrapper">
    <a href="#" style="text-decoration:none;">
        <section class="aboutus-section" 
                 style="background: url('{{ !empty($about->background_image) ? asset('public/storage/' .$about->background_image) : asset('images/banner.webp') }}') no-repeat center center/cover;">
            <div class="aboutus-box">
                <h2>{!! $about->title ?? 'About <span>Us</span>' !!}</h2>
                <p>{!! $about->description ?? 'Default description goes here...' !!}</p>
            </div>
        </section>
    </a>
</div>
<!-- about us section end  -->
<!-- milestone section start  -->
  <section class="milestones-section">
    <div class="milestones-left">
        <h2>{{ $milestone->title ?? 'Milestones' }}</h2>
        <p>{{ $milestone->description ?? 'Default milestone description...' }}</p>
    </div>

    <div class="milestones-right">
        <div class="milestone-item">
            <div class="milestone-number">{{ $milestone->number1 ?? '0' }}+</div>
            <div class="milestone-text">{!! nl2br($milestone->text1 ?? '') !!}</div>
        </div>
        <div class="milestone-item">
            <div class="milestone-number">{{ $milestone->number2 ?? '0' }}+</div>
            <div class="milestone-text">{!! nl2br($milestone->text2 ?? '') !!}</div>
        </div>
        <div class="milestone-item">
            <div class="milestone-number">{{ $milestone->number3 ?? '0' }}+</div>
            <div class="milestone-text">{!! nl2br($milestone->text3 ?? '') !!}</div>
        </div>
        @if($milestone->number4 && $milestone->text4)
        <div class="milestone-item">
            <div class="milestone-number">{{ $milestone->number4 ?? '0' }}+</div>
            <div class="milestone-text">{!! nl2br($milestone->text4 ?? '') !!}</div>
        </div>
        @endif
    </div>
</section>
<!-- milestone section end  -->
<!-- why choose us section start  -->
  <section class="choose-section">
    <div class="choose-inner">
        <h2 class="choose-title">Why You Should Choose Us?</h2>

        @foreach($chooseUsItems as $index => $item)
            <div class="choose-row {{ $index % 2 == 1 ? 'rev' : '' }}">
                <div class="image-frame">
                    <img src="{{ asset('public/storage/'.$item->image) }}" alt="{{ $item->title }}">
                </div>
                <div class="choose-text">
                    <h3 class="choose-heading">
                        {{-- <span class="num">#{{ $index + 1 }}</span>  --}}
                        {!! $item->title !!}
                    </h3>
                    <p class="choose-para">{!! $item->description !!}</p>
                </div>
            </div>
        @endforeach

    </div>
</section>

<!-- why choose us section end  -->
<!-- testimonial section start  -->

  <!-- Testimonial Section Start -->
<section class="testimonial-section">
    <h2>Client Testimonials</h2>
    <div class="owl-carousel owl-theme">
        @foreach($reviews as $review)
            <div class="item" id="review-{{ $review->id }}">
                <div class="testimonial-card">
                    <div class="testimonial-top">
                        @if(!empty($review->avatar))
                        <div class="avatar">
                        <img src="{{ asset('public/storage/'.$review->avatar) }}" alt="{{ $review->name }}" width="50">
                        </div>
                        @endif
                        <div class="name">{{ $review->name }}</div>
                    </div>
                    <p class="message">{{ $review->message }}</p>
                    <div class="testimonial-bottom">
                        <div class="rating">
                            {{ $review->rating }} 
                            <span class="stars">
                                @php
                                    $fullStars = floor($review->rating);
                                    $halfStar = ($review->rating - $fullStars) >= 0.5 ? 1 : 0;
                                    $emptyStars = 5 - $fullStars - $halfStar;
                                @endphp
                                @for($i=0; $i<$fullStars; $i++) &#9733; @endfor
                                @if($halfStar)
                                    <span style="position: relative; display:inline-block; width:1em;">
                                        <span style="overflow:hidden; width:50%; display:inline-block; position:absolute;">&#9733;</span>
                                        <span style="color:#ccc;">&#9733;</span>
                                    </span>
                                @endif
                                @for($i=0; $i<$emptyStars; $i++) <span style="color:#ccc;">&#9733;</span> @endfor
                            </span>
                        </div>

                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
<!-- Testimonial Section End -->

<!-- Reusable Share Modal
<div class="modal fade" id="shareModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-3">
      <div class="modal-header">
        <h5 class="modal-title">Share Review</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center">
        <a id="share-facebook" href="#" target="_blank" class="btn btn-primary m-2">Facebook</a>
        <a id="share-twitter" href="#" target="_blank" class="btn btn-info m-2">Twitter</a>
        <a id="share-whatsapp" href="#" target="_blank" class="btn btn-success m-2">WhatsApp</a>
        <button onclick="copyLink(document.getElementById('share-link').value)" class="btn btn-secondary m-2">Copy Link</button>
        <input type="hidden" id="share-link">
      </div>
    </div>
  </div>
</div> -->

<!-- Highlight Review CSS -->
<style>
    .highlight-review {
        border: 2px solid #007bff;
        padding: 5px;
        transition: 2s;
        border-radius: 8px;
    }
</style>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"></script>



<script>
function openShareModal(url) {
    document.getElementById('share-link').value = url;
    document.getElementById('share-facebook').href = "https://www.facebook.com/sharer/sharer.php?u=" + encodeURIComponent(url);
    document.getElementById('share-twitter').href = "https://twitter.com/intent/tweet?url=" + encodeURIComponent(url);
    document.getElementById('share-whatsapp').href = "https://api.whatsapp.com/send?text=" + encodeURIComponent(url);

    var myModal = new bootstrap.Modal(document.getElementById('shareModal'));
    myModal.show();
}

function copyLink(url) {
    navigator.clipboard.writeText(url)
        .then(() => alert("Link copied: " + url))
        .catch(err => console.error("Copy failed", err));
}

// Scroll to review if query param exists
window.addEventListener('DOMContentLoaded', () => {
    const urlParams = new URLSearchParams(window.location.search);
    const reviewId = urlParams.get('review');
    if(reviewId) {
        const carousel = document.querySelector('.owl-carousel');
        const item = document.querySelector('#review-' + reviewId);
        if(item && carousel) {
            const items = carousel.querySelectorAll('.item');
            const index = Array.from(items).indexOf(item);
            $(carousel).trigger('to.owl.carousel', [index, 500]);

            // Highlight review
            item.classList.add('highlight-review');
            setTimeout(() => item.classList.remove('highlight-review'), 3000);
        }
    }
});
</script>



<!-- testimonial section end  -->

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const swiper = new Swiper('.hero-swiper', {
            // Enable continuous loop
            loop: true,
            
            // Auto-play settings
            autoplay: {
                delay: 5000, // 5 seconds per slide
                disableOnInteraction: false,
            },
            
            // Fade effect (Optional, remove if you want it to slide normally)
            effect: 'fade',
            fadeEffect: {
                crossFade: true
            },

            // Navigation arrows
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },

            // Pagination dots
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
        });
    });
</script>


@endsection
