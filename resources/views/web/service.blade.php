@extends('web.layout.master')

@section('title', 'Service')

@section('content')


<!-- Banner Section Start -->
@if(isset($service_banner) && $service_banner->banner_image)
<section class="about-hero-section" style="background-image: url('{{ asset('public/storage/'.$service_banner->banner_image) }}'); background-size: cover; background-position: top center;">
  <div class="about-hero-content">
    <h1>{{ $service_banner->banner_title ?? 'Our Services' }}</h1>
  </div>
</section>
@endif
<!-- Banner Section End -->

<section class="">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="aboutnestrov text-center">

          <h2 class="mb-4">
            {{ $serviceTitle->main_title ?? 'OUR SERVICES' }}
          </h2>

          <h4 class="mb-3">
            {{ $serviceTitle->description ?? '' }}
          </h4>

          <h4 class="highlighted-text">
            {{ $serviceTitle->highlight_text ?? '' }}
          </h4>

        </div>
      </div>
    </div>
  </div>
</section>

<section class="services-section">
  <div class="container pb-5">
    <div class="row g-4">
      
      @foreach($services as $service)
      <div class="col-md-6 col-sm-6 newpaddingforservice">
        <div class="service-card" onclick="openPopup('{{ $service->popup_id }}')">
          <img src="{{ asset('public/storage/'.$service->image) }}" alt="{{ $service->title }}">
          
          <div class="service-overlay">
            <h4>{{ $service->title }}</h4>
          </div>
          
          <div class="service-hover">
            {{-- @if($service->icon)
                <img src="{{ asset('public/storage/'.$service->icon) }}" style="width:40px; margin-bottom:10px;">
            @endif --}}
            <h4>{{ $service->title }}</h4>
            {{-- <p>{{ $service->subtitle }}</p> --}}
            <p>{{ Str::limit($service->description, 60) }}</p>
          </div>
        </div>
      </div>
      @endforeach

    </div>
  </div>
</section>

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

@foreach($services as $service)
<div id="{{ $service->popup_id }}" class="popup-overlay" style="display:none;">
  <div class="popup-card">
    <div class="popup-image-wrapper">
      <img src="{{ asset('public/storage/'.$service->image) }}" alt="{{ $service->title }}">
      <div class="popup-title">{{ strtoupper($service->title) }}</div>
      <div class="popup-close" onclick="closePopup('{{ $service->popup_id }}')">&times;</div>
    </div>
    <div class="popup-content">
      <h5 class="mb-2">{{ $service->subtitle }}</h5>
      <p>{{ $service->description }}</p>
    </div>
  </div>
</div>
@endforeach

<style>
  /* Ensure the overlay covers the entire viewport */
  .popup-overlay {
      position: fixed !important;
      inset: 0 !important; /* Shorthand for top:0, left:0, bottom:0, right:0 */
      width: 100vw !important;
      height: 100vh !important;
      background: rgba(0, 0, 0, 0.75) !important; 
      z-index: 2147483647 !important; /* Maximum z-index */
      margin: 0 !important;
      padding: 0 !important;
  }

  /* Center the card perfectly */
  .popup-card {
      position: absolute !important;
      top: 50% !important;
      left: 50% !important;
      transform: translate(-50%, -50%) !important;
      width: 90% !important;
      max-width: 450px !important; 
      background: #fff;
      border-radius: 8px;
      overflow: hidden;
  }

  /* Manage content spacing and add scrollbar if text is too long */
  .popup-content {
      padding: 15px 20px !important; 
      max-height: 250px !important; 
      overflow-y: auto !important; 
  }

  /* Remove default bottom margin from paragraphs */
  .popup-content p {
      margin-bottom: 0 !important;
      font-size: 15px; 
  }
</style>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Retrieve the 'open' parameter from the URL
        const urlParams = new URLSearchParams(window.location.search);
        const popupToOpen = urlParams.get('open');

        // Execute popup logic if parameter exists
        if (popupToOpen) {
            setTimeout(() => {
                if (typeof openPopup === "function") {
                    openPopup(popupToOpen);
                }
            }, 500); 
        }
    });
</script>
@endsection
