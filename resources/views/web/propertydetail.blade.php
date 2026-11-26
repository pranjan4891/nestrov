@extends('web.layout.master')

@section('title', 'propertydetail')

@section('content')

@php
    $dialCodeCountries = \App\Models\Country::where('is_active', 1)
        ->whereNotNull('dial_code')
        ->orderBy('name')
        ->get(['name', 'dial_code']);
    $defaultDialCode = old('country_code', '+91');
    $defaultDialCountry = $dialCodeCountries->firstWhere('dial_code', $defaultDialCode);
@endphp

<style>
/* Video Thumbnail Overlay */
.video-thumb {
    position: relative;
    cursor: pointer;
}
.play-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.4);
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: inherit;
    z-index: 2;
}
.play-overlay i {
    color: #fff;
    font-size: 24px;
    text-shadow: 0 2px 4px rgba(0,0,0,0.5);
}

/* Video Modal Styles */
.property-video-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 9999;
    display: none; 
    align-items: center;
    justify-content: center;
}
.property-video-modal.active {
    display: flex;
}
.video-modal-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.85);
    backdrop-filter: blur(5px);
}
.video-modal-content {
    position: relative;
    width: 90%;
    max-width: 900px;
    z-index: 10000;
}
.close-video-btn {
    position: absolute;
    top: -40px;
    right: 0;
    background: transparent;
    border: none;
    color: #fff;
    font-size: 28px;
    cursor: pointer;
    transition: 0.3s;
}
.close-video-btn:hover {
    color: #ff5a00;
}
.video-wrapper {
    position: relative;
    padding-bottom: 56.25%; /* 16:9 Aspect Ratio */
    height: 0;
    background: #000;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.5);
}
.video-wrapper iframe, .video-wrapper video {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
}

/* Amenities Video Overlay Styles */
.amenity-img-wrapper {
    position: relative;
    width: 100%;
    border-radius: 12px;
    overflow: hidden;
}
.play-overlay-small {
    position: absolute;
    top: 0; left: 0; width: 100%; height: 100%;
    background: rgba(0, 0, 0, 0.35);
    display: flex; align-items: center; justify-content: center;
    transition: 0.3s;
}
.play-overlay-small i {
    color: #fff;
    font-size: 20px;
    text-shadow: 0 2px 5px rgba(0,0,0,0.5);
    background: rgba(255,255,255,0.2);
    padding: 12px 14px;
    border-radius: 50%;
    backdrop-filter: blur(4px);
}
.animate-card:hover .play-overlay-small { background: rgba(0, 0, 0, 0.5); }
.animate-card:hover .play-overlay-small i { transform: scale(1.1); }

/* Uniform height for all amenity cards */
.amenities-carousel .amenity-img-wrapper {
    position: relative;
    width: 100%;
    aspect-ratio: 16/9; /* Keeps all cards exactly same size */
    border-radius: 12px;
    overflow: hidden;
    background: #000; /* Black background for videos */
}

.amenities-carousel .amenity-img-wrapper img,
.amenities-carousel .amenity-img-wrapper video,
.amenities-carousel .amenity-img-wrapper iframe {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover; /* Prevents stretching */
    border: none;
}

.phone-row {
    margin-top: 12px;
}

.phone-input-group {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
}

.country-code-picker {
    position: relative;
}

.country-code-trigger {
    width: 100%;
    height: 50px;
    padding: 12px 38px 12px 12px;
    border: 1px solid #e6eef6;
    border-radius: 8px;
    background: #fff;
    color: #111827;
    font-size: 14px;
    text-align: left;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
}

.phone-input-group input[type=tel] {
    height: 50px;
}

.country-code-trigger::after {
    content: "⌄";
    position: absolute;
    right: 14px;
    color: #64748b;
    font-size: 16px;
}

.country-code-trigger:focus,
.country-code-picker.open .country-code-trigger {
    border-color: #be1e2d;
    box-shadow: 0 0 0 3px rgba(190, 30, 45, 0.12);
    outline: none;
}

.country-code-menu {
    position: absolute;
    top: calc(100% + 6px);
    left: 0;
    width: 310px;
    max-width: min(310px, 86vw);
    background: #fff;
    border: 1px solid #e6eef6;
    border-radius: 10px;
    box-shadow: 0 18px 45px rgba(15, 23, 42, 0.18);
    padding: 10px;
    z-index: 260;
    display: none;
}

.country-code-picker.open .country-code-menu {
    display: block;
}

.country-code-search {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #e6eef6;
    border-radius: 8px;
    font-size: 13px;
    margin-bottom: 8px;
}

.country-code-options {
    max-height: 220px;
    overflow-y: auto;
}

.country-code-option {
    width: 100%;
    border: 0;
    background: transparent;
    border-radius: 8px;
    padding: 9px 10px;
    color: #1f2937;
    font-size: 13px;
    text-align: left;
    display: flex;
    justify-content: space-between;
    gap: 12px;
}

.country-code-option[hidden] {
    display: none;
}

.country-code-option:hover,
.country-code-option.active {
    background: rgba(190, 30, 45, 0.08);
    color: #be1e2d;
}

.country-code-option span:first-child {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.country-code-option span:last-child {
    flex: 0 0 auto;
    font-weight: 700;
}

.country-code-empty {
    display: none;
    padding: 12px;
    color: #64748b;
    font-size: 13px;
    text-align: center;
}

@media (max-width: 640px) {
    .phone-input-group {
        grid-template-columns: 1fr;
    }

    .country-code-menu {
        width: 100%;
        max-width: 100%;
    }
}
</style>

<section class="hero" role="img" aria-label="{{ $property->title }}">
  <div class="container">
    <div class="row">
      <div class="hero-inner">
        <span class="eyebrow">{{ $property->type->name }} DETAIL</span>

        <h2 class="title text-white">
          {{ $property->title }}
        </h2>

        <div class="meta-row">
          <div class="price-pill">
            @php 
              $symbol = $property->country?->currency_symbol ?? 'AED'; 
            @endphp
            {{ $symbol }} {{ number_format($property->price) }} @if($symbol == 'AED') Mn @endif
          </div>
          <div class="btn enq" id="openEnquiry">
            ENQUIRE NOW ➜
          </div>
        </div>
      </div>

      <div class="gallery" aria-hidden="false">
        
        @foreach($property->images as $key => $image)
          <div class="thumb {{ $key === 0 ? 'active' : '' }}"
               data-src="{{ asset('public/storage/'.$image->image_path) }}">
            <img src="{{ asset('public/storage/'.$image->image_path) }}"
                 alt="thumb {{ $key + 1 }}">
          </div>
        @endforeach

        @if($property->youtube_link || $property->video_file)
          <div class="thumb video-thumb" onclick="openPropertyVideo()">
            <div class="play-overlay">
                <i class="fa fa-play"></i>
            </div>
            <img src="{{ $property->images->first() ? asset('public/storage/'.$property->images->first()->image_path) : asset('public/images/no-image.png') }}"
                 alt="Play Video">
          </div>
        @endif

        <div class="arrow" id="nextBtn" title="Next">
          <svg viewBox="0 0 24 24" fill="none"
               xmlns="http://www.w3.org/2000/svg">
            <path d="M9 6l6 6-6 6"
                  stroke="#fff"
                  stroke-width="1.6"
                  stroke-linecap="round"
                  stroke-linejoin="round"/>
          </svg>
        </div>

      </div>
    </div>
  </div>
</section>

@if($property->youtube_link || $property->video_file)
<div class="property-video-modal" id="propertyVideoModal">
    <div class="video-modal-overlay" onclick="closePropertyVideo()"></div>
    <div class="video-modal-content">
        <button class="close-video-btn" onclick="closePropertyVideo()">
            <i class="fa fa-times"></i>
        </button>
        
        <div class="video-wrapper" id="videoContainer">
            @if($property->youtube_link)
                @php
                    preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $property->youtube_link, $match);
                    $youtubeEmbedUrl = isset($match[1]) ? 'https://www.youtube.com/embed/'.$match[1].'?autoplay=0' : null;
                @endphp
                
                @if($youtubeEmbedUrl)
                    <iframe id="ytPlayer" src="{{ $youtubeEmbedUrl }}" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
                @endif
                
            @elseif($property->video_file)
                <video id="localPlayer" controls>
                    <source src="{{ asset('public/storage/'.$property->video_file) }}" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            @endif
        </div>
    </div>
</div>
@endif
<div class="modal" id="enquiryModal" role="dialog">
    <div class="modal-card">
        <button id="closeModal" style="float:right;">✕</button>
        <h3>Request Details for <span style="color: #be1e2d;">{{ $property->title }}</span></h3>
        <p>Get expert insights, latest pricing, and availability — directly from our advisors.</p>

        <form id="propertyEnquiryForm">
            @csrf
            <input type="hidden" name="property_id" value="{{ $property->id }}">
            <div class="form-row">
                <div class="field"><input type="text" name="name" placeholder="Your name" required></div>
                <div class="field"><input type="email" name="email" placeholder="Email" required></div>
            </div>
            <div class="phone-row">
                <div class="phone-input-group">
                    <div class="country-code-picker" id="countryCodePicker">
                        <input type="hidden" name="country_code" id="countryCodeInput" value="{{ $defaultDialCode }}">
                        <button type="button" class="country-code-trigger" id="countryCodeTrigger" aria-haspopup="listbox" aria-expanded="false">
                            <span id="countryCodeLabel">{{ $defaultDialCode }} {{ $defaultDialCountry ? '(' . $defaultDialCountry->name . ')' : '' }}</span>
                        </button>
                        <div class="country-code-menu" id="countryCodeMenu">
                            <input type="text" class="country-code-search" id="countryCodeSearch" placeholder="Search country code">
                            <div class="country-code-options" id="countryCodeOptions" role="listbox">
                                @foreach($dialCodeCountries as $country)
                                    <button type="button"
                                            class="country-code-option {{ $country->dial_code === $defaultDialCode ? 'active' : '' }}"
                                            data-code="{{ $country->dial_code }}"
                                            data-name="{{ $country->name }}"
                                            role="option">
                                        <span>{{ $country->name }}</span>
                                        <span>{{ $country->dial_code }}</span>
                                    </button>
                                @endforeach
                            </div>
                            <div class="country-code-empty" id="countryCodeEmpty">No country code found</div>
                        </div>
                    </div>
                    <div class="field">
                        <input type="tel" name="mobile_no" placeholder="Mobile number" inputmode="tel" required>
                    </div>
                </div>
            </div>
            <div style="margin-top:12px">
                <textarea name="message" rows="4" placeholder="Message (optional)"></textarea>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn secondary" id="cancelBtn">Cancel</button>
                <button type="submit" class="btn enq" id="enquirySubmitBtn">Get Details</button>
            </div>
        </form>
    </div>
</div>

<div class="wrapper">
  <div class="details-cards">
    
    <!-- Card ka div wahi rahega, sirf andar ka content hide hoga -->
    <div class="card card-left">
      @if($property->description)
        <h2>Property Details</h2>
        <p class="villa-text">{{ $property->description }}</p>
      @endif
    </div>

    <div class="card card-right">
      <h2>Listing Details</h2>
      <div class="listing-grid">
        
        <!-- Listing item ka box wahi rahega structure ke liye, but text gayab ho jayega agar data nahi hoga -->
        <div class="listing-item">
          @if($property->id)
            <span class="listing-label">Property ID</span>
            <span class="listing-value">NESTROV{{ $property->id }}</span>
          @endif
        </div>

        <div class="listing-item">
          @if($property->type && $property->villa_size)
            <span class="listing-label">{{ $property->type->name }} Size</span>
            <span class="listing-value">{{ $property->villa_size }} SQFT</span>
          @endif
        </div>

        <div class="listing-item">
          @if($property->price)
            <span class="listing-label">Price</span>
            <span class="listing-value">AED {{ number_format($property->price) }} MN</span>
          @endif
        </div>

        <div class="listing-item">
          @if($property->year_built)
            <span class="listing-label">Year Built</span>
            <span class="listing-value">{{ date('Y', strtotime($property->year_built)) }}</span>
          @endif
        </div>

        <div class="listing-item">
          @if($property->property_size)
            <span class="listing-label">Property Size</span>
            <span class="listing-value">{{ $property->property_size }} SQFT</span>
          @endif
        </div>

         <div class="listing-item">
          @if($property->type && $property->type->name)
            <span class="listing-label">Property Type</span>
            <span class="listing-value">{{ $property->type->name }}</span>
          @endif
        </div>

        <div class="listing-item">
          @if($property->garage_size)
            <span class="listing-label">Garage Size</span>
            <span class="listing-value">{{ $property->garage_size }} SQFT</span>
          @endif
        </div>

         <div class="listing-item">
          @if($property->listing_status)
            <span class="listing-label">Property Status</span>
            <span class="listing-value">{{ ucfirst($property->listing_status) }}</span>
          @endif
        </div>

        <div class="listing-item">
          @if($property->bedrooms)
            <span class="listing-label">Bedrooms</span>
            <span class="listing-value">{{ $property->bedrooms }}</span>
          @endif
        </div>

        <div class="listing-item">
          @if($property->bathrooms)
            <span class="listing-label">Bathrooms</span>
            <span class="listing-value">{{ $property->bathrooms }}</span>
          @endif
        </div>

      </div>
    </div>
  </div>
</div>

<section class="animate-section container">
  <h2>Amenities</h2>
  <!--<p>-->
  <!--  Diam et habitasse tortor cras donec urna eget dolor in turpis venenatis eget-->
  <!--  pulvinar ipsum quisque non arcu nulla-->
  <!--</p>-->

  <ul class="nav nav-pills justify-content-center animate-tabs mb-4" id="pills-tab" role="tablist">
    <li class="nav-item" role="presentation">
      <button class="nav-link active" id="interior-tab" data-bs-toggle="pill" data-bs-target="#interior" type="button" role="tab">
        Interior
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button class="nav-link" id="exterior-tab" data-bs-toggle="pill" data-bs-target="#exterior" type="button" role="tab">
        Exterior
      </button>
    </li>
  </ul>

  <div class="tab-content" id="pills-tabContent">

  <div class="tab-pane fade show active" id="interior" role="tabpanel">
    <div class="amenities-carousel owl-carousel owl-theme">
      @foreach($property->amenities->where('category','interior') as $amenity)
        
        {{-- 1. IMAGE CARD --}}
        @if(!empty($amenity->image_path))
        <div class="animate-card">
          <div class="amenity-img-wrapper">
              <img src="{{ asset('public/storage/'.$amenity->image_path) }}" alt="{{ $amenity->name }}">
          </div>
          <h5>{{ strtoupper($amenity->name) }}</h5>
        </div>
        @endif

        {{-- 2. VIDEO CARD --}}
        @if(!empty($amenity->video_file) || !empty($amenity->youtube_link))
        <div class="animate-card">
          <div class="amenity-img-wrapper">
              @if(!empty($amenity->youtube_link))
                  @php
                      preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $amenity->youtube_link, $match);
                      $ytEmbed = isset($match[1]) ? 'https://www.youtube.com/embed/'.$match[1] : null;
                  @endphp
                  @if($ytEmbed)
                      <iframe src="{{ $ytEmbed }}"></iframe>
                  @endif
              @elseif(!empty($amenity->video_file))
                  <video controls>
                      <source src="{{ asset('public/storage/'.$amenity->video_file) }}" type="video/mp4">
                  </video>
              @endif
          </div>
          <h5>{{ strtoupper($amenity->name) }} <small class="text-muted">(Video)</small></h5>
        </div>
        @endif

      @endforeach
    </div>
  </div>

  <div class="tab-pane fade" id="exterior" role="tabpanel">
    <div class="amenities-carousel owl-carousel owl-theme">
      @foreach($property->amenities->where('category','exterior') as $amenity)
        
        {{-- 1. IMAGE CARD --}}
        @if(!empty($amenity->image_path))
        <div class="animate-card">
          <div class="amenity-img-wrapper">
              <img src="{{ asset('public/storage/'.$amenity->image_path) }}" alt="{{ $amenity->name }}">
          </div>
          <h5>{{ strtoupper($amenity->name) }}</h5>
        </div>
        @endif

        {{-- 2. VIDEO CARD --}}
        @if(!empty($amenity->video_file) || !empty($amenity->youtube_link))
        <div class="animate-card">
          <div class="amenity-img-wrapper">
              @if(!empty($amenity->youtube_link))
                  @php
                      preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $amenity->youtube_link, $match);
                      $ytEmbed = isset($match[1]) ? 'https://www.youtube.com/embed/'.$match[1] : null;
                  @endphp
                  @if($ytEmbed)
                      <iframe src="{{ $ytEmbed }}"></iframe>
                  @endif
              @elseif(!empty($amenity->video_file))
                  <video controls>
                      <source src="{{ asset('public/storage/'.$amenity->video_file) }}" type="video/mp4">
                  </video>
              @endif
          </div>
          <h5>{{ strtoupper($amenity->name) }} <small class="text-muted">(Video)</small></h5>
        </div>
        @endif

      @endforeach
    </div>
  </div>

</div>
</section>
<div class="property-video-modal" id="dynamicVideoModal">
    <div class="video-modal-overlay" onclick="closeDynamicVideo()"></div>
    <div class="video-modal-content">
        <button class="close-video-btn" onclick="closeDynamicVideo()">
            <i class="fa fa-times"></i>
        </button>
        <div class="video-wrapper" id="dynamicVideoContainer">
            </div>
    </div>
</div>

<section class="container amenities-section">
  <div class="row amenities-grid">
   @foreach($property->features as $feature)
  <div class="col-6 col-md-3 amenities-item">
    <div class="amenities-icon">
      
      {{-- If icon class exists, show FontAwesome icon --}}
      @if(!empty($feature->icon_class))
        <i class="{{ $feature->icon_class }}"></i>
      
      {{-- If icon class is empty but icon image exists, show Image --}}
      @elseif(!empty($feature->icon_image))
        <img src="{{ asset('public/storage/' . $feature->icon_image) }}" alt="{{ $feature->name }}" style="max-height: 40px; object-fit: contain;">
      
      {{-- Optional: Fallback icon if both are empty --}}
      @else
        <i class="fa fa-check-circle"></i>
      @endif

    </div>
    <p>{{ strtoupper($feature->name) }}</p>
  </div>
@endforeach
  </div>
</section>
<section class="location-section text-center">
  <div class="container">
    <h2 class="location-title">Location</h2>
    <!--<p class="location-desc">-->
    <!--  Diam et habitasse tortor cras donec urna eget dolor in turpis venenatis eget pulvinar ipsum quisque non arcu nulla-->
    <!--</p>-->

    <div class="location-map-wrapper">
   <iframe
  src="https://maps.google.com/maps?q={{ $property->latitude }},{{ $property->longitude }}&output=embed"
   width="100%" 
        height="400" 
        style="border:0;" 
        allowfullscreen="" 
        loading="lazy">
</iframe>
    </div>
  </div>
</section>
<section class="location-section text-center">
    <div class="container">
        <h2 class="location-title">Featured Properties</h2>
        <p class="location-desc">Check out these similar properties you might like.</p>

        <div class="row">
            @forelse($featuredProperties->relatedProperties as $fp)
                <div class="col-md-4 mb-4">
                    <div class="property-card">

                        <div class="property-top-tags">
                            <span class="forsale">
                                {{ str_replace('-', ' ', ucwords($fp->listing_status)) }}
                            </span>
                            <span class="wishlist" onclick="toggleWishlist(this)">
                                <i class="fa fa-star"></i>
                            </span>
                        </div>

                        @php
                            $imageObj = $fp->primaryImage ?? $fp->images->first();
                            $imagePath = $imageObj 
                                ? asset('public/storage/properties/' . basename($imageObj->image_path)) 
                                : asset('assets/images/placeholder.jpg');
                        @endphp

                        <div class="property-image-wrapper">
                            <img src="{{ $imagePath }}" class="img-fluid" alt="{{ $fp->title }}">
                        </div>

                        <div class="property-overlay">
                            <div class="property-meta">
                                <span>
                                    <i class="fa fa-map-marker"></i>
                                    {{ $fp->location->name ?? 'Allahabad' }}
                                </span>
                                <a href="{{ route('properties.show', $fp->slug) }}">
                                    <span class="details-btn">See details</span>
                                </a>
                            </div>

                            <h5 class="property-title">{{ $fp->title }}</h5>

                            <div class="property-price">
                                AED {{ number_format($fp->price) }}
                            </div>

                            <div class="property-info">
                                <span><i class="fa fa-expand"></i> {{ $fp->property_size }} sqft</span>
                                <span><i class="fa fa-bed"></i> {{ $fp->bedrooms }}</span>
                                <span><i class="fa fa-bath"></i> {{ $fp->bathrooms }}</span>
                            </div>
                        </div>

                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p class="text-muted">No similar properties found.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
<script>
// Main Property Video Logic
function openPropertyVideo() {
    const modal = document.getElementById('propertyVideoModal');
    if(modal) {
        modal.classList.add('active');
    }
}

function closePropertyVideo() {
    const modal = document.getElementById('propertyVideoModal');
    if(modal) {
        modal.classList.remove('active');
        
        const ytPlayer = document.getElementById('ytPlayer');
        const localPlayer = document.getElementById('localPlayer');
        
        if (ytPlayer) {
            let iframeSrc = ytPlayer.src;
            ytPlayer.src = iframeSrc; 
        }
        if (localPlayer) {
            localPlayer.pause();
            localPlayer.currentTime = 0;
        }
    }
}

// Dynamic Amenities Video Logic
function playDynamicVideo(ytUrl, mp4Url) {
    const modal = document.getElementById('dynamicVideoModal');
    const container = document.getElementById('dynamicVideoContainer');
    
    container.innerHTML = '';

    if (ytUrl) {
        container.innerHTML = `<iframe src="${ytUrl}" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>`;
    } else if (mp4Url) {
        container.innerHTML = `<video controls autoplay><source src="${mp4Url}" type="video/mp4"></video>`;
    }

    if (modal) modal.classList.add('active');
}

function closeDynamicVideo() {
    const modal = document.getElementById('dynamicVideoModal');
    const container = document.getElementById('dynamicVideoContainer');
    
    if (modal) {
        modal.classList.remove('active');
        container.innerHTML = ''; 
    }
}
</script>

<script>
$('.amenities-carousel').owlCarousel({
    loop: false, // <-- Change this to false
    margin: 20,
    nav: true,
    dots: false,
    responsive: {
        0: {
            items: 1
        },
        768: {
            items: 2
        },
        1000: {
            items: 3
        }
    }
});

// Product detail page banner slider function and popup for enquiry
(function(){
      const hero = document.querySelector('.hero');
      const thumbs = Array.from(document.querySelectorAll('.thumb:not(.video-thumb)')); // Ignore video thumb for slide logic
      const nextBtn = document.getElementById('nextBtn');
      let index = 0;

      function setActive(i, smooth=true){
        if(thumbs.length === 0) return;
        if(i < 0) i = thumbs.length - 1;
        if(i >= thumbs.length) i = 0;
        index = i;
        thumbs.forEach((t,idx)=>{
          t.classList.toggle('active', idx===i);
        });
        const src = thumbs[i].dataset.src;
        if(smooth){
          const overlay = document.createElement('div');
          overlay.style.backgroundImage = `url(${src})`;
          overlay.style.position = 'absolute';
          overlay.style.inset = '0';
          overlay.style.backgroundSize = 'cover';
          overlay.style.backgroundPosition = 'center center';
          overlay.style.zIndex = '1.05';
          overlay.style.opacity = '0';
          overlay.style.transition = 'opacity .45s ease';
          document.querySelector('.hero').appendChild(overlay);
          requestAnimationFrame(()=> overlay.style.opacity = '1');
          setTimeout(()=>{
            hero.style.backgroundImage = `url(${src})`;
            overlay.remove();
          },460);
        } else {
          hero.style.backgroundImage = `url(${src})`;
        }
      }

      thumbs.forEach((t, i)=>{
        t.addEventListener('click', ()=> setActive(i));
      });

      if(nextBtn) {
          nextBtn.addEventListener('click', ()=> setActive(index + 1));
      }

      document.addEventListener('keydown', (e) =>{
        if(e.key === 'ArrowRight') setActive(index+1);
        if(e.key === 'ArrowLeft') setActive(index-1);
      });

      // Enquiry modal
      const openBtn = document.getElementById('openEnquiry');
      const modal = document.getElementById('enquiryModal');
      const closeBtn = document.getElementById('closeModal');
      const cancelBtn = document.getElementById('cancelBtn');
      
      function openModal(){
        if(!modal) return;
        modal.classList.add('open');
        modal.setAttribute('aria-hidden','false');
        setTimeout(()=> {
            let input = modal.querySelector('input[name="name"]');
            if(input) input.focus();
        },80);
      }
      function closeModal(){
        if(!modal) return;
        modal.classList.remove('open');
        modal.setAttribute('aria-hidden','true');
        if(openBtn) openBtn.focus();
      }
      
      if(openBtn) openBtn.addEventListener('click', openModal);
      if(closeBtn) closeBtn.addEventListener('click', closeModal);
      if(cancelBtn) cancelBtn.addEventListener('click', closeModal);
      if(modal) modal.addEventListener('click', (e)=>{ if(e.target === modal) closeModal(); });

      // Swipe logic
      let startX = null;
      const g = document.querySelector('.gallery');
      if(g) {
          g.addEventListener('touchstart', (e)=>{ startX = e.touches[0].clientX; });
          g.addEventListener('touchend', (e)=>{
            if(startX === null) return;
            const dx = e.changedTouches[0].clientX - startX;
            if(Math.abs(dx) > 30){
              setActive(index + (dx < 0 ? 1 : -1));
            }
            startX = null;
          });
      }

      setActive(0,false);
})();
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const codePicker = document.getElementById('countryCodePicker');
    const codeTrigger = document.getElementById('countryCodeTrigger');
    const codeLabel = document.getElementById('countryCodeLabel');
    const codeInput = document.getElementById('countryCodeInput');
    const codeSearch = document.getElementById('countryCodeSearch');
    const codeOptions = Array.from(document.querySelectorAll('.country-code-option'));
    const codeEmpty = document.getElementById('countryCodeEmpty');

    if (!codePicker || !codeTrigger || !codeLabel || !codeInput || !codeSearch) return;

    function filterCodeOptions(term) {
        const query = term.trim().toLowerCase();
        let visible = 0;

        codeOptions.forEach((option) => {
            const haystack = `${option.dataset.name} ${option.dataset.code}`.toLowerCase();
            const match = haystack.includes(query);
            option.hidden = !match;
            if (match) visible++;
        });

        if (codeEmpty) codeEmpty.style.display = visible ? 'none' : 'block';
    }

    function openCodePicker() {
        codePicker.classList.add('open');
        codeTrigger.setAttribute('aria-expanded', 'true');
        codeSearch.value = '';
        filterCodeOptions('');
        window.setTimeout(() => codeSearch.focus(), 40);
    }

    function closeCodePicker() {
        codePicker.classList.remove('open');
        codeTrigger.setAttribute('aria-expanded', 'false');
    }

    codeTrigger.addEventListener('mousedown', function (event) {
        event.preventDefault();
    });

    codeTrigger.addEventListener('click', function (event) {
        event.preventDefault();
        event.stopPropagation();
        codePicker.classList.contains('open') ? closeCodePicker() : openCodePicker();
    });

    codeSearch.addEventListener('input', function (event) {
        filterCodeOptions(event.target.value);
    });

    codePicker.addEventListener('click', function (event) {
        const option = event.target.closest('.country-code-option');
        if (!option) {
            event.stopPropagation();
            return;
        }

        event.preventDefault();
        event.stopPropagation();

        codeOptions.forEach((item) => item.classList.remove('active'));
        option.classList.add('active');
        codeInput.value = option.dataset.code;
        codeLabel.textContent = `${option.dataset.code} (${option.dataset.name})`;
        closeCodePicker();
    });

    document.addEventListener('click', function (event) {
        if (!codePicker.contains(event.target)) closeCodePicker();
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeCodePicker();
    });
});
</script>

<script>
// Enquiry AJAX Setup
$('#propertyEnquiryForm').on('submit', function(e) {
    e.preventDefault();
    
    let formData = new FormData(this);
    let btn = $('#enquirySubmitBtn');
    
    btn.prop('disabled', true).text('Sending...');

    $.ajax({
        url: "{{ route('property.enquiry.store') }}",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function(res) {
            Swal.fire({
                title: 'Success!',
                text: res.message,
                icon: 'success',
                confirmButtonColor: '#be1e2d'
            });
            $('#enquiryModal').removeClass('open'); 
            $('#propertyEnquiryForm')[0].reset();
        },
        error: function(xhr) {
            let errorMsg = 'Something went wrong. Please try again.';
            if(xhr.status === 422) {
                errorMsg = "Please fill all required fields correctly.";
            }
            Swal.fire('Error!', errorMsg, 'error');
        },
        complete: function() {
            btn.prop('disabled', false).text('Get Details');
        }
    });
});
</script>

<script>
$(document).ready(function(){
    var interiorCount = {{ $property->amenities->where('category','interior')->count() }};
    var exteriorCount = {{ $property->amenities->where('category','exterior')->count() }};

    $('#interior .amenities-carousel').owlCarousel({
        loop: interiorCount > 3, // Only loop if items are more than 3
        margin: 20,
        nav: true,
        dots: false,
        responsive: {
            0: { items: 1, loop: interiorCount > 1 },
            768: { items: 2, loop: interiorCount > 2 },
            1000: { items: 3, loop: interiorCount > 3 }
        }
    });

    $('#exterior .amenities-carousel').owlCarousel({
        loop: exteriorCount > 3, // Only loop if items are more than 3
        margin: 20,
        nav: true,
        dots: false,
        responsive: {
            0: { items: 1, loop: exteriorCount > 1 },
            768: { items: 2, loop: exteriorCount > 2 },
            1000: { items: 3, loop: exteriorCount > 3 }
        }
    });
});
</script>
@endsection
